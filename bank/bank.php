<?php
include 'classes/Account.php';
include 'classes/Customer.php';


$accounts = [
    new Account(20489446, "Checking", -2000),
    new Account(20148896, "Savings", 38000),
    new Account(30991123, "Payroll", 15000),
    new Account(44871290, "Emergency Fund", -500)
];


$customer = new Customer("Charlie", "Kirk", $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Neo Bank</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <img src="images/logo.png" alt="Bank Logo" class="logo">


    <h2>NAME: <?php echo $customer->getFullName(); ?></h2>

    <table>
        <tr>
            <th>ACCOUNT NUMBER</th>
            <th>ACCOUNT TYPE</th>
            <th>BALANCE</th>
        </tr>

        <?php foreach ($customer->accounts as $account): ?>
        <tr>
            <td><?php echo $account->accountNumber; ?></td>
            <td><?php echo $account->accountType; ?></td>

            <?php if ($account->balance >= 0): ?>
                <td class="credit">₱ <?php echo number_format($account->balance, 2); ?></td>
            <?php else: ?>
                <td class="overdrawn">₱ <?php echo number_format($account->balance, 2); ?></td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>
