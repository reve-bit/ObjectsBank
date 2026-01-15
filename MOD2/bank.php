<?php
include "classes/Account.php";
include "classes/Customer.php";

$accounts = [
    new Account("2026-001", "Savings Account", 15000.75),
    new Account("2026-002", "Checking Account", -2500.50),
    new Account("2026-003", "Payroll Account", 8200.00),
    new Account("2026-004", "Time Deposit Account", 50000.00)
];

$customer = new Customer("Justine Lee", "Larioza", $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bank Account Summary</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<?php include 'includes/header.php'; ?>
<section>
    <h2>Customer Information</h2>
    <p class="important">
        <?php echo $customer->getFullName(); ?>
    </p>

    <h2>Account Details</h2>
    <table>
        <tr>
            <th>Account Number</th>
            <th>Account Type</th>
            <th>Balance</th>
        </tr>

        <?php foreach ($customer->getAccounts() as $account): ?>
        <tr>
            <td class="account-number"><?php echo $account->getAccountNumber(); ?></td>
            <td class="account-type"><?php echo $account->getAccountType(); ?></td>
            <?php if ($account->getBalance() >= 0): ?>
                <td class="credit">₱<?php echo number_format($account->getBalance(), 2); ?></td>
            <?php else: ?>
                <td class="overdrawn">₱<?php echo number_format($account->getBalance(), 2); ?></td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
</section>
<?php include 'includes/footer.php'; ?>
</body>
</html>
