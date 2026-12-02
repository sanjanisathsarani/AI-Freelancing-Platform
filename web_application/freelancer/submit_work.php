<?php
require_once '../config/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../login.php");
    exit;
}

$assignmentId = (int)($_GET['assignment_id'] ?? $_POST['assignment_id'] ?? 0);
$stmt = $pdo->prepare("
    SELECT a.AssignmentID, a.Status AS AssignmentStatus, p.ProjectID, p.ProjectTitle,
           p.Description, p.Budget, c.ClientName, c.OrganizationName
    FROM assignment a
    JOIN proposal pr ON a.ProposalID = pr.ProposalID
    JOIN project p ON pr.ProjectID = p.ProjectID
    JOIN client c ON p.ClientID = c.ClientID
    WHERE a.AssignmentID = ? AND pr.FreelancerID = ?
");
$stmt->execute([$assignmentId, $_SESSION['user_id']]);
$assignment = $stmt->fetch();
if (!$assignment) {
    http_response_code(404);
    require_once '../includes/header.php';
    echo "<div class='card'><h2>Assignment not found</h2><p>This assignment does not belong to your account.</p></div>";
    require_once '../includes/footer.php';
    exit;
}

$msg = '';
$latestStmt = $pdo->prepare("SELECT * FROM project_submission WHERE AssignmentID = ? ORDER BY SubmissionID DESC LIMIT 1");
$latestStmt->execute([$assignmentId]);
$latest = $latestStmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_delivery'])) {
    $message = trim($_POST['submission_message'] ?? '');
    $file = $_FILES['delivery_file'] ?? null;
    $allowed = ['zip','pdf','doc','docx','ppt','pptx','xls','xlsx','csv','txt','png','jpg','jpeg','gif','mp4'];
    $maxBytes = 25 * 1024 * 1024;

    if ($assignment['AssignmentStatus'] !== 'Active') {
        $msg = "<div class='alert-error'>This assignment is not active.</div>";
    } elseif ($latest && $latest['Status'] === 'Accepted') {
        $msg = "<div class='alert-error'>The client has already accepted this project.</div>";
    } elseif (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $msg = "<div class='alert-error'>Please select a file to upload.</div>";
    } elseif ($file['size'] <= 0 || $file['size'] > $maxBytes) {
        $msg = "<div class='alert-error'>File must be smaller than 25 MB.</div>";
    } else {
        $originalName = basename($file['name']);
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($extension, $allowed, true)) {
            $msg = "<div class='alert-error'>This file type is not allowed. Upload a ZIP, PDF, document, image, or supported project file.</div>";
        } else {
            $uploadDir = dirname(__DIR__) . '/uploads/deliveries/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $safeName = bin2hex(random_bytes(16)) . '.' . $extension;
            $destination = $uploadDir . $safeName;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $relativePath = 'uploads/deliveries/' . $safeName;
                $insert = $pdo->prepare("INSERT INTO project_submission (AssignmentID, FreelancerID, OriginalFileName, FilePath, SubmissionMessage, Status, SubmittedAt) VALUES (?, ?, ?, ?, ?, 'Pending Review', NOW())");
                $insert->execute([$assignmentId, $_SESSION['user_id'], $originalName, $relativePath, $message]);
                header("Location: submit_work.php?assignment_id=" . $assignmentId . "&submitted=1");
                exit;
            } else {
                $msg = "<div class='alert-error'>The upload could not be saved. Check the server's uploads folder permissions.</div>";
            }
        }
    }
}

if (isset($_GET['submitted'])) {
    $msg = "<div class='alert-success'>Your completed work has been submitted to the client for review.</div>";
}
$latestStmt->execute([$assignmentId]);
$latest = $latestStmt->fetch();
?>
<?php require_once '../includes/header.php'; ?>
<div class="card">
    <h2>Submit Completed Project</h2>
    <h3><?= htmlspecialchars($assignment['ProjectTitle']) ?></h3>
    <p><strong>Client:</strong> <?= htmlspecialchars($assignment['OrganizationName'] ?: $assignment['ClientName']) ?></p>
    <p><strong>Project requirements:</strong><br><?= nl2br(htmlspecialchars($assignment['Description'])) ?></p>
</div>
<?= $msg ?>
<?php if ($latest): ?>
<div class="card">
    <h3>Latest Delivery</h3>
    <p><strong>File:</strong> <?= htmlspecialchars($latest['OriginalFileName']) ?></p>
    <p><strong>Submitted:</strong> <?= htmlspecialchars($latest['SubmittedAt']) ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars($latest['Status']) ?></p>
    <?php if (!empty($latest['ClientFeedback'])): ?>
        <p><strong>Client feedback:</strong> <?= nl2br(htmlspecialchars($latest['ClientFeedback'])) ?></p>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php if ($assignment['AssignmentStatus'] === 'Active' && (!$latest || $latest['Status'] !== 'Accepted')): ?>
<div class="card form-box">
    <h3><?= ($latest && $latest['Status'] === 'Revision Requested') ? 'Submit Revised Work' : 'Upload Your Delivery' ?></h3>
    <p>For multiple deliverables, please combine them into a ZIP file. Maximum file size: 25 MB.</p>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="assignment_id" value="<?= $assignmentId ?>">
        <div class="form-group">
            <label>Completed project file</label>
            <input type="file" name="delivery_file" required accept=".zip,.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.csv,.txt,.png,.jpg,.jpeg,.gif,.mp4">
        </div>
        <div class="form-group">
            <label>Submission message</label>
            <textarea name="submission_message" rows="4" placeholder="Describe what you completed and any instructions for the client."></textarea>
        </div>
        <button type="submit" name="submit_delivery" class="btn">Submit for Client Review</button>
    </form>
</div>
<?php endif; ?>
<?php require_once '../includes/footer.php'; ?>
