<?php
require_once '../includes/header.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit;
}

$clientId = $_SESSION['user_id'];
$msg = '';

// 1. Save a new Client Payment Method (Card, PayPal, or Bank)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_account'])) {
    $method = $_POST['payment_method'];
    $initialBalance = floatval($_POST['initial_balance']);
    $details = '';

    if ($method === 'Credit/Debit Card') {
        $cardNum = preg_replace('/\D/', '', $_POST['card_number'] ?? '');
        $last4 = substr($cardNum, -4) ?: 'XXXX';
        $expiry = trim($_POST['card_expiry'] ?? '');
        $details = "Card ****" . $last4 . " (Exp: " . $expiry . ")";
    } elseif ($method === 'PayPal') {
        $details = "PayPal: " . trim($_POST['paypal_email'] ?? '');
    } else {
        $details = trim($_POST['bank_name'] ?? '') . " (Acc: " . trim($_POST['bank_acc'] ?? '') . ")";
    }

    $stmt = $pdo->prepare("INSERT INTO client_payment_account (ClientID, PaymentMethod, AccountDetails, Balance) VALUES (?, ?, ?, ?)");
    $stmt->execute([$clientId, $method, $details, $initialBalance]);
    $msg = "<div class='alert-success'>Payment method saved with $" . number_format($initialBalance, 2) . " available balance!</div>";
}

// 2. Process Payment: Deduct from Client's Saved Account -> Credit Freelancer's Wallet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_payment'])) {
    $assignmentId = $_POST['assignment_id'];
    $freelancerId = $_POST['freelancer_id'];
    $accountId = $_POST['account_id'];
    $amount = floatval($_POST['amount']);

    $accStmt = $pdo->prepare("SELECT * FROM client_payment_account WHERE AccountID = ? AND ClientID = ?");
    $accStmt->execute([$accountId, $clientId]);
    $account = $accStmt->fetch();

    if (!$account) {
        $msg = "<div class='alert-error'>Please add and select a valid payment method first.</div>";
    } elseif ($account['Balance'] < $amount) {
        $msg = "<div class='alert-error'>Insufficient balance in " . htmlspecialchars($account['AccountDetails']) . " (Available: $" . number_format($account['Balance'], 2) . ").</div>";
    } else {
        $pdo->beginTransaction();
        try {
            $deduct = $pdo->prepare("UPDATE client_payment_account SET Balance = Balance - ? WHERE AccountID = ?");
            $deduct->execute([$amount, $accountId]);

            $credit = $pdo->prepare("UPDATE freelancer SET WalletBalance = WalletBalance + ? WHERE FreelancerID = ?");
            $credit->execute([$amount, $freelancerId]);

            $pay = $pdo->prepare("INSERT INTO payment (AssignmentID, Amount, PaymentMethod, PaymentDetails, PaymentDate, PaymentStatus) VALUES (?, ?, ?, ?, CURDATE(), 'Completed')");
            $pay->execute([$assignmentId, $amount, $account['PaymentMethod'], $account['AccountDetails']]);

            $pdo->commit();
            $msg = "<div class='alert-success'>Paid $" . number_format($amount, 2) . " from " . htmlspecialchars($account['AccountDetails']) . ". Funds credited to freelancer!</div>";
        } catch (Exception $e) {
            $pdo->rollBack();
            $msg = "<div class='alert-error'>Payment failed: " . $e->getMessage() . "</div>";
        }
    }
}

// 3. Submit Review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_review'])) {
    $assignmentId = $_POST['assignment_id'];
    $rating = $_POST['rating'];
    $comment = trim($_POST['comment']);
    $stmt = $pdo->prepare("INSERT INTO review (AssignmentID, Rating, Comment, ReviewType, ReviewDate) VALUES (?, ?, ?, 'Client to Freelancer', CURDATE())");
    $stmt->execute([$assignmentId, $rating, $comment]);
    $msg = "<div class='alert-success'>Review submitted successfully!</div>";
}

// Fetch saved payment accounts
$accountsStmt = $pdo->prepare("SELECT * FROM client_payment_account WHERE ClientID = ?");
$accountsStmt->execute([$clientId]);
$savedAccounts = $accountsStmt->fetchAll();

// Fetch client's projects
$stmt = $pdo->prepare("
    SELECT p.*, COUNT(pr.ProposalID) AS ProposalCount,
           a.AssignmentID, f.FreelancerID, f.Name AS AssignedFreelancer
    FROM project p
    LEFT JOIN proposal pr ON p.ProjectID = pr.ProjectID
    LEFT JOIN assignment a ON pr.ProposalID = a.ProposalID AND pr.Status = 'Accepted'
    LEFT JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
    WHERE p.ClientID = ?
    GROUP BY p.ProjectID
    ORDER BY p.CreatedAt DESC
");
$stmt->execute([$clientId]);
$myProjects = $stmt->fetchAll();

// Fetch payment history
$payStmt = $pdo->prepare("
    SELECT pay.*, p.ProjectTitle, f.Name AS FreelancerName
    FROM payment pay
    JOIN assignment a ON pay.AssignmentID = a.AssignmentID
    JOIN proposal pr ON a.ProposalID = pr.ProposalID
    JOIN project p ON pr.ProjectID = p.ProjectID
    JOIN freelancer f ON pr.FreelancerID = f.FreelancerID
    WHERE p.ClientID = ?
    ORDER BY pay.PaymentDate DESC, pay.PaymentID DESC
");
$payStmt->execute([$clientId]);
$payments = $payStmt->fetchAll();
?>
<div class="card" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Client Dashboard</h2>
        <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></p>
    </div>
    <a href="post_project.php" class="btn">+ Post New AI Project</a>
</div>

<?= $msg ?>

<div class="card">
    <h3>My Payment Methods & Balances</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
        <div>
            <h4>Saved Payment Accounts</h4>
            <?php if (empty($savedAccounts)): ?>
                <p style="color: #64748b; margin-top: 0.5rem;">No payment methods saved yet. Add a Card, PayPal, or Bank account to pay freelancers.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr><th>Method</th><th>Account Details</th><th>Available Balance</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($savedAccounts as $acc): ?>
                            <tr>
                                <td><?= htmlspecialchars($acc['PaymentMethod']) ?></td>
                                <td><?= htmlspecialchars($acc['AccountDetails']) ?></td>
                                <td><strong>$<?= number_format($acc['Balance'], 2) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <form method="POST">
            <h4>Add Payment Method</h4>
            <div class="form-group">
                <label>Payment Type</label>
                <select name="payment_method" id="newMethodSelect" onchange="toggleNewAccountFields()" required>
                    <option value="Credit/Debit Card">Credit / Debit Card</option>
                    <option value="PayPal">PayPal</option>
                    <option value="Bank Transfer">Bank Account</option>
                </select>
            </div>
            <div id="new_card_fields">
                <div class="form-group"><label>Card Number</label><input type="text" name="card_number" maxlength="19" placeholder="4532 1234 5678 9010"></div>
                <div class="form-group"><label>Expiry & CVV</label><div style="display:flex;gap:0.5rem;"><input type="text" name="card_expiry" maxlength="5" placeholder="08/28"><input type="password" name="card_cvv" maxlength="4" placeholder="123"></div></div>
            </div>
            <div id="new_paypal_fields" style="display:none;">
                <div class="form-group"><label>PayPal Email</label><input type="email" name="paypal_email" placeholder="client@paypal.com"></div>
            </div>
            <div id="new_bank_fields" style="display:none;">
                <div class="form-group"><label>Bank Name</label><input type="text" name="bank_name" placeholder="Commercial Bank"></div>
                <div class="form-group"><label>Account Number</label><input type="text" name="bank_acc" placeholder="8001234567"></div>
            </div>
            <div class="form-group"><label>Available Balance ($)</label><input type="number" step="0.01" min="10" name="initial_balance" value="5000.00" required></div>
            <button type="submit" name="save_account" class="btn">Save Payment Method</button>
        </form>
    </div>
</div>

<div class="card">
    <h3>My Posted AI Projects</h3>
    <table>
        <thead><tr><th>Project Title</th><th>Budget</th><th>Status</th><th>Proposals</th><th>Assigned Freelancer</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($myProjects as $proj): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($proj['ProjectTitle']) ?></strong></td>
                    <td>$<?= number_format($proj['Budget'], 2) ?></td>
                    <td><?= htmlspecialchars($proj['Status']) ?></td>
                    <td><?= $proj['ProposalCount'] ?></td>
                    <td><?= htmlspecialchars($proj['AssignedFreelancer'] ?: 'Not Assigned') ?></td>
                    <td><a href="view_proposals.php?project_id=<?= $proj['ProjectID'] ?>" class="btn" style="padding:0.4rem 0.8rem;font-size:0.85rem;">View Proposals</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php foreach ($myProjects as $proj): ?>
    <?php if ($proj['AssignmentID']): ?>
        <div class="card">
            <h4>Manage Active Assignment: <?= htmlspecialchars($proj['ProjectTitle']) ?> (Freelancer: <?= htmlspecialchars($proj['AssignedFreelancer']) ?>)</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
                <form method="POST">
                    <input type="hidden" name="assignment_id" value="<?= $proj['AssignmentID'] ?>">
                    <input type="hidden" name="freelancer_id" value="<?= $proj['FreelancerID'] ?>">
                    <div class="form-group">
                        <label>Deduct From Payment Account</label>
                        <select name="account_id" required>
                            <?php if (empty($savedAccounts)): ?>
                                <option value="">-- Add a Payment Method Above First --</option>
                            <?php else: ?>
                                <?php foreach ($savedAccounts as $acc): ?>
                                    <option value="<?= $acc['AccountID'] ?>"><?= htmlspecialchars($acc['PaymentMethod']) ?> - <?= htmlspecialchars($acc['AccountDetails']) ?> (Bal: $<?= number_format($acc['Balance'], 2) ?>)</option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group"><label>Payment Amount ($)</label><input type="number" step="0.01" min="1" name="amount" required></div>
                    <button type="submit" name="add_payment" class="btn">Pay Freelancer</button>
                </form>

                <form method="POST">
                    <input type="hidden" name="assignment_id" value="<?= $proj['AssignmentID'] ?>">
                    <div class="form-group">
                        <label>Rate Freelancer (1–5)</label>
                        <select name="rating" required><option value="5">5 - Excellent</option><option value="4">4 - Good</option><option value="3">3 - Average</option><option value="2">2 - Below Average</option><option value="1">1 - Poor</option></select>
                    </div>
                    <div class="form-group"><label>Review Comment</label><input type="text" name="comment" required></div>
                    <button type="submit" name="add_review" class="btn">Submit Review</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

<div class="card">
    <h3>Payment Transaction History</h3>
    <table>
        <thead><tr><th>Project</th><th>Freelancer</th><th>Amount</th><th>Method</th><th>Account Deducted</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
            <?php if (empty($payments)): ?>
                <tr><td colspan="7">No payments recorded yet.</td></tr>
            <?php else: ?>
                <?php foreach ($payments as $pay): ?>
                    <tr>
                        <td><?= htmlspecialchars($pay['ProjectTitle']) ?></td>
                        <td><?= htmlspecialchars($pay['FreelancerName']) ?></td>
                        <td><strong>$<?= number_format($pay['Amount'], 2) ?></strong></td>
                        <td><?= htmlspecialchars($pay['PaymentMethod']) ?></td>
                        <td><?= htmlspecialchars($pay['PaymentDetails'] ?: '—') ?></td>
                        <td><?= htmlspecialchars($pay['PaymentDate']) ?></td>
                        <td><?= htmlspecialchars($pay['PaymentStatus']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function toggleNewAccountFields() {
    const method = document.getElementById('newMethodSelect').value;
    document.getElementById('new_card_fields').style.display = (method === 'Credit/Debit Card') ? 'block' : 'none';
    document.getElementById('new_paypal_fields').style.display = (method === 'PayPal') ? 'block' : 'none';
    document.getElementById('new_bank_fields').style.display = (method === 'Bank Transfer') ? 'block' : 'none';
}
</script>
<?php require_once '../includes/footer.php'; ?>
