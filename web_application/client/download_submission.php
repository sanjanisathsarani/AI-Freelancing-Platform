<?php
require_once '../config/db.php';
if (!isset($_SESSION['role'], $_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
$submissionId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("
    SELECT ps.OriginalFileName, ps.FilePath, pr.FreelancerID, p.ClientID
    FROM project_submission ps
    JOIN assignment a ON ps.AssignmentID = a.AssignmentID
    JOIN proposal pr ON a.ProposalID = pr.ProposalID
    JOIN project p ON pr.ProjectID = p.ProjectID
    WHERE ps.SubmissionID = ?
");
$stmt->execute([$submissionId]);
$row = $stmt->fetch();
$authorized = $row && (
    ($_SESSION['role'] === 'client' && (int)$row['ClientID'] === (int)$_SESSION['user_id']) ||
    ($_SESSION['role'] === 'freelancer' && (int)$row['FreelancerID'] === (int)$_SESSION['user_id'])
);
if (!$authorized) {
    http_response_code(403);
    exit('Access denied.');
}
$base = realpath(__DIR__ . '/../');
$file = realpath($base . '/' . $row['FilePath']);
$uploadBase = realpath($base . '/uploads/deliveries');
if (!$file || !$uploadBase || strpos($file, $uploadBase . DIRECTORY_SEPARATOR) !== 0 || !is_file($file)) {
    http_response_code(404);
    exit('File not found.');
}
$name = str_replace(["\r","\n",'"'], '', basename($row['OriginalFileName']));
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $name . '"');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;
