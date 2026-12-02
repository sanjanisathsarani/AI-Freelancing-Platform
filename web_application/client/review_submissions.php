<?php
require_once '../config/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit;
}
$assignmentId = (int)($_GET['assignment_id'] ?? $_POST['assignment_id'] ?? 0);

$assignmentStmt = $pdo->prepare("
    SELECT a.AssignmentID, a.Status AS AssignmentStatus, p.ProjectID, p.ProjectTitle,
           p.ClientID, f.Name AS FreelancerName
    FROM assignment a
    JOIN proposal pr ON a.ProposalID = pr.ProposalID
    JOIN project p ON pr.ProjectID = p.ProjectID
    JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
    WHERE a.AssignmentID = ? AND p.ClientID = ?
");
$assignmentStmt->execute([$assignmentId, $_SESSION['user_id']]);
$assignment = $assignmentStmt->fetch();
if (!$assignment) {
    http_response_code(404);
    require_once '../includes/header.php';
    echo "<div class='card'><h2>Assignment not found</h2><p>This assignment does not belong to your account.</p></div>";
    require_once '../includes/footer.php';
    exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['accept_delivery']) || isset($_POST['request_revision']))) {
    $submissionId = (int)($_POST['submission_id'] ?? 0);
    $latestStmt = $pdo->prepare("SELECT SubmissionID, Status FROM project_submission WHERE AssignmentID = ? ORDER BY SubmissionID DESC LIMIT 1");
    $latestStmt->execute([$assignmentId]);
    $latest = $latestStmt->fetch();

    if (!$latest || $latest['SubmissionID'] !== $submissionId || $latest['Status'] !== 'Pending Review') {
        $msg = "<div class='alert-error'>Only the latest pending submission can be reviewed.</div>";
    } elseif (isset($_POST['accept_delivery'])) {
        $pdo->beginTransaction();
        try {
            $pdo->prepare("UPDATE project_submission SET Status = 'Accepted', ClientFeedback = NULL WHERE SubmissionID = ? AND AssignmentID = ?")
                ->execute([$submissionId, $assignmentId]);
            $pdo->prepare("UPDATE assignment SET Status = 'Completed', EndDate = CURDATE() WHERE AssignmentID = ?")
                ->execute([$assignmentId]);
            $pdo->prepare("UPDATE project SET Status = 'Completed' WHERE ProjectID = ?")
                ->execute([$assignment['ProjectID']]);
            $pdo->commit();
            header("Location: review_submissions.php?assignment_id=" . $assignmentId . "&accepted=1");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $msg = "<div class='alert-error'>Could not approve the delivery. Please try again.</div>";
        }
    } else {
        $feedback = trim($_POST['client_feedback'] ?? '');
        if ($feedback === '') {
            $msg = "<div class='alert-error'>Please explain what needs to be revised.</div>";
        } else {
            $pdo->prepare("UPDATE project_submission SET Status = 'Revision Requested', ClientFeedback = ? WHERE SubmissionID = ? AND AssignmentID = ?")
                ->execute([$feedback, $submissionId, $assignmentId]);
            header("Location: review_submissions.php?assignment_id=" . $assignmentId . "&revision=1");
            exit;
        }
    }
}
if (isset($_GET['accepted'])) $msg = "<div class='alert-success'>Delivery accepted. The assignment and project are now marked Completed.</div>";
if (isset($_GET['revision'])) $msg = "<div class='alert-success'>Revision requested. The freelancer can upload a revised delivery.</div>";

$subStmt = $pdo->prepare("SELECT * FROM project_submission WHERE AssignmentID = ? ORDER BY SubmissionID DESC");
$subStmt->execute([$assignmentId]);
$submissions = $subStmt->fetchAll();
$latestSubmissionId = $submissions ? (int)$submissions[0]['SubmissionID'] : 0;
?>
<?php require_once '../includes/header.php'; ?>
<div class="card">
    <h2>Review Project Delivery</h2>
    <h3><?= htmlspecialchars($assignment['ProjectTitle']) ?></h3>
    <p><strong>Freelancer:</strong> <?= htmlspecialchars($assignment['FreelancerName']) ?></p>
    <p><strong>Assignment status:</strong> <?= htmlspecialchars($assignment['AssignmentStatus']) ?></p>
</div>
<?= $msg ?>
<div class="card">
    <h3>Submitted Deliveries</h3>
    <?php if (!$submissions): ?>
        <p>The freelancer has not submitted any files yet.</p>
    <?php else: ?>
        <?php foreach ($submissions as $sub): ?>
            <div class="card" style="border:1px solid #e2e8f0;box-shadow:none;">
                <h4>Delivery #<?= (int)$sub['SubmissionID'] ?> — <?= htmlspecialchars($sub['Status']) ?></h4>
                <p><strong>File:</strong> <?= htmlspecialchars($sub['OriginalFileName']) ?></p>
                <p><strong>Submitted:</strong> <?= htmlspecialchars($sub['SubmittedAt']) ?></p>
                <p><strong>Message:</strong><br><?= nl2br(htmlspecialchars($sub['SubmissionMessage'] ?: 'No message provided.')) ?></p>
                <?php if (!empty($sub['ClientFeedback'])): ?>
                    <p><strong>Previous feedback:</strong><br><?= nl2br(htmlspecialchars($sub['ClientFeedback'])) ?></p>
                <?php endif; ?>
                <a class="btn" href="download_submission.php?id=<?= (int)$sub['SubmissionID'] ?>">Download Submitted File</a>
                <?php if ((int)$sub['SubmissionID'] === $latestSubmissionId && $sub['Status'] === 'Pending Review' && $assignment['AssignmentStatus'] === 'Active'): ?>
                    <form method="POST" style="margin-top:1rem;">
                        <input type="hidden" name="assignment_id" value="<?= $assignmentId ?>">
                        <input type="hidden" name="submission_id" value="<?= (int)$sub['SubmissionID'] ?>">
                        <button type="submit" name="accept_delivery" class="btn" onclick="return confirm('Accept this delivery and mark the project completed?');">Accept Work & Complete Project</button>
                    </form>
                    <form method="POST" style="margin-top:1rem;">
                        <input type="hidden" name="assignment_id" value="<?= $assignmentId ?>">
                        <input type="hidden" name="submission_id" value="<?= (int)$sub['SubmissionID'] ?>">
                        <div class="form-group">
                            <label>Revision feedback (required)</label>
                            <textarea name="client_feedback" rows="3" required placeholder="Explain what needs to be changed or improved."></textarea>
                        </div>
                        <button type="submit" name="request_revision" class="btn" style="background:#d97706;">Request Revision</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php require_once '../includes/footer.php'; ?>
