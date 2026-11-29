<?php
require_once '../includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../login.php");
    exit;
}

$freelancerId = $_SESSION['user_id'];
$msg = '';

// 1. Handle Bank Withdrawal Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['withdraw_funds'])) {
    $withdrawAmount = floatval($_POST['withdraw_amount']);
    $bankName = trim($_POST['bank_name']);
    $accHolder = trim($_POST['account_holder']);
    $accNumber = trim($_POST['account_number']);
    $branchCode = trim($_POST['branch_code']);

    $balStmt = $pdo->prepare("SELECT WalletBalance FROM freelancer WHERE FreelancerID = ?");
    $balStmt->execute([$freelancerId]);
    $currentBalance = floatval($balStmt->fetchColumn());

    if ($withdrawAmount <= 0 || $withdrawAmount > $currentBalance) {
        $msg = "<div class='alert-error'>Invalid withdrawal amount. Available wallet balance: $" . number_format($currentBalance, 2) . "</div>";
    } else {
        $pdo->beginTransaction();
        try {
            $upd = $pdo->prepare("UPDATE freelancer SET WalletBalance = WalletBalance - ? WHERE FreelancerID = ?");
            $upd->execute([$withdrawAmount, $freelancerId]);

            $ins = $pdo->prepare("INSERT INTO freelancer_withdrawal (FreelancerID, Amount, BankName, AccountHolder, AccountNumber, BranchCode, WithdrawalDate, Status) VALUES (?, ?, ?, ?, ?, ?, CURDATE(), 'Processed')");
            $ins->execute([$freelancerId, $withdrawAmount, $bankName, $accHolder, $accNumber, $branchCode]);

            $pdo->commit();
            $msg = "<div class='alert-success'>Withdrawal of $" . number_format($withdrawAmount, 2) . " to " . htmlspecialchars($bankName) . " (" . htmlspecialchars($accNumber) . ") processed!</div>";
        } catch (Exception $e) {
            $pdo->rollBack();
            $msg = "<div class='alert-error'>Withdrawal failed: " . $e->getMessage() . "</div>";
        }
    }
}

// 2. Complete Assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_assignment'])) {
    $assignmentId = $_POST['assignment_id'];
    $projectId = $_POST['project_id'];
    $pdo->prepare("UPDATE assignment SET Status = 'Completed', EndDate = CURDATE() WHERE AssignmentID = ?")->execute([$assignmentId]);
    $pdo->prepare("UPDATE project SET Status = 'Completed' WHERE ProjectID = ?")->execute([$projectId]);
    $msg = "<div class='alert-success'>Project marked as Completed!</div>";
}

// 3. Submit Review to Client
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rate_client'])) {
    $assignmentId = $_POST['assignment_id'];
    $rating = $_POST['rating'];
    $comment = trim($_POST['comment']);
    $stmt = $pdo->prepare("INSERT INTO review (AssignmentID, Rating, Comment, ReviewType, ReviewDate) VALUES (?, ?, ?, 'Freelancer to Client', CURDATE())");
    $stmt->execute([$assignmentId, $rating, $comment]);
    $msg = "<div class='alert-success'>Review submitted for the client!</div>";
}

// Fetch current freelancer wallet balance
$walletStmt = $pdo->prepare("SELECT WalletBalance FROM freelancer WHERE FreelancerID = ?");
$walletStmt->execute([$freelancerId]);
$walletBalance = floatval($walletStmt->fetchColumn());

// Fetch proposals and assignments
$stmt = $pdo->prepare("
    SELECT pr.*, p.ProjectID, p.ProjectTitle, p.Budget, c.ClientName, c.OrganizationName,
           a.AssignmentID, a.Status AS AssignmentStatus, a.StartDate
    FROM proposal pr
    JOIN project p ON pr.ProjectID = p.ProjectID
    JOIN client c ON p.ClientID = c.ClientID
    LEFT JOIN assignment a ON pr.ProposalID = a.ProposalID
    WHERE pr.FreelancerID = ?
    ORDER BY pr.ProposalDate DESC
");
$stmt->execute([$freelancerId]);
$myProposals = $stmt->fetchAll();

// Fetch received payments
$receivedStmt = $pdo->prepare("
    SELECT pay.*, p.ProjectTitle, c.ClientName
    FROM payment pay
    JOIN assignment a ON pay.AssignmentID = a.AssignmentID
    JOIN proposal pr ON a.ProposalID = pr.ProposalID
    JOIN project p ON pr.ProjectID = p.ProjectID
    JOIN client c ON p.ClientID = c.ClientID
    WHERE pr.FreelancerID = ?
    ORDER BY pay.PaymentDate DESC, pay.PaymentID DESC
");
$receivedStmt->execute([$freelancerId]);
$receivedPayments = $receivedStmt->fetchAll();

// Fetch withdrawal history
$withStmt = $pdo->prepare("SELECT * FROM freelancer_withdrawal WHERE FreelancerID = ? ORDER BY WithdrawalDate DESC, WithdrawalID DESC");
$withStmt->execute([$freelancerId]);
$withdrawals = $withStmt->fetchAll();
?>
<div class="card" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Freelancer Dashboard</h2>
        <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></p>
    </div>
    <div>
        <a href="profile.php" class="btn">Manage Skills & Services</a>
        <a href="../index.php" class="btn" style="background: #0f766e; margin-left: 0.5rem;">Find Projects</a>
    </div>
</div>

<?= $msg ?>

<div class="card">
    <h3>My Earnings Wallet & Bank Withdrawal</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
        <div>
            <p style="font-size: 1.1rem;">Available Wallet Balance:</p>
            <h1 style="color: #15803d; margin: 0.5rem 0;">$<?= number_format($walletBalance, 2) ?></h1>
            <p style="color: #64748b; font-size: 0.9rem;">Client payments are credited directly to your wallet and can be withdrawn to your bank account below.</p>
        </div>

        <form method="POST">
            <h4>Withdraw Funds to Bank Account</h4>
            <div class="form-group"><label>Withdrawal Amount ($ USD)</label><input type="number" step="0.01" min="1" max="<?= $walletBalance ?>" name="withdraw_amount" required></div>
            <div class="form-group"><label>Bank Name</label><input type="text" name="bank_name" placeholder="e.g., Bank of Ceylon / Commercial Bank" required></div>
            <div class="form-group"><label>Account Holder Name</label><input type="text" name="account_holder" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" required></div>
            <div class="form-group"><label>Bank Account Number</label><input type="text" name="account_number" placeholder="e.g., 8009876543" required></div>
            <div class="form-group"><label>Branch Name / SWIFT Code</label><input type="text" name="branch_code" placeholder="e.g., Homagama Branch"></div>
            <button type="submit" name="withdraw_funds" class="btn">Withdraw to Bank</button>
        </form>
    </div>
</div>

<div class="card">
    <h3>My Proposals & Active Projects</h3>
    <table>
        <thead><tr><th>Project</th><th>Client</th><th>My Bid</th><th>Proposal Status</th><th>Assignment Status</th></tr></thead>
        <tbody>
            <?php foreach ($myProposals as $row): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($row['ProjectTitle']) ?></strong></td>
                    <td><?= htmlspecialchars($row['OrganizationName'] ?: $row['ClientName']) ?></td>
                    <td>$<?= number_format($row['ProposalAmount'], 2) ?></td>
                    <td><?= htmlspecialchars($row['Status']) ?></td>
                    <td><?= htmlspecialchars($row['AssignmentStatus'] ?: '—') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php foreach ($myProposals as $row): ?>
    <?php if ($row['AssignmentID']): ?>
        <div class="card">
            <h4>Assignment: <?= htmlspecialchars($row['ProjectTitle']) ?> (Status: <?= htmlspecialchars($row['AssignmentStatus']) ?>)</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
                <?php if ($row['AssignmentStatus'] === 'Active'): ?>
                    <form method="POST">
                        <input type="hidden" name="assignment_id" value="<?= $row['AssignmentID'] ?>">
                        <input type="hidden" name="project_id" value="<?= $row['ProjectID'] ?>">
                        <p style="margin-bottom: 0.8rem;">Finished all deliverables for this AI project?</p>
                        <button type="submit" name="complete_assignment" class="btn">Mark Project Completed</button>
                    </form>
                <?php else: ?>
                    <p><strong>Project Completed!</strong></p>
                <?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="assignment_id" value="<?= $row['AssignmentID'] ?>">
                    <div class="form-group">
                        <label>Rate Client (1–5)</label>
                        <select name="rating" required><option value="5">5 - Excellent</option><option value="4">4 - Good</option><option value="3">3 - Average</option><option value="2">2 - Below Average</option><option value="1">1 - Poor</option></select>
                    </div>
                    <div class="form-group"><label>Review Comment</label><input type="text" name="comment" required></div>
                    <button type="submit" name="rate_client" class="btn">Submit Client Review</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

<div class="card">
    <h3>Received Client Payments</h3>
    <table>
        <thead><tr><th>Project</th><th>Client</th><th>Amount</th><th>Method</th><th>Details</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
            <?php if (empty($receivedPayments)): ?>
                <tr><td colspan="7">No payments received yet.</td></tr>
            <?php else: ?>
                <?php foreach ($receivedPayments as $rp): ?>
                    <tr>
                        <td><?= htmlspecialchars($rp['ProjectTitle']) ?></td>
                        <td><?= htmlspecialchars($rp['ClientName']) ?></td>
                        <td><strong>$<?= number_format($rp['Amount'], 2) ?></strong></td>
                        <td><?= htmlspecialchars($rp['PaymentMethod']) ?></td>
                        <td><?= htmlspecialchars($rp['PaymentDetails'] ?: '—') ?></td>
                        <td><?= htmlspecialchars($rp['PaymentDate']) ?></td>
                        <td><?= htmlspecialchars($rp['PaymentStatus']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Bank Withdrawal History</h3>
    <table>
        <thead><tr><th>Date</th><th>Bank Name</th><th>Account Holder</th><th>Account Number</th><th>Branch</th><th>Amount Withdrawn</th><th>Status</th></tr></thead>
        <tbody>
            <?php if (empty($withdrawals)): ?>
                <tr><td colspan="7">No bank withdrawals made yet.</td></tr>
            <?php else: ?>
                <?php foreach ($withdrawals as $w): ?>
                    <tr>
                        <td><?= htmlspecialchars($w['WithdrawalDate']) ?></td>
                        <td><?= htmlspecialchars($w['BankName']) ?></td>
                        <td><?= htmlspecialchars($w['AccountHolder']) ?></td>
                        <td><?= htmlspecialchars($w['AccountNumber']) ?></td>
                        <td><?= htmlspecialchars($w['BranchCode'] ?: '—') ?></td>
                        <td><strong>$<?= number_format($w['Amount'], 2) ?></strong></td>
                        <td><?= htmlspecialchars($w['Status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
