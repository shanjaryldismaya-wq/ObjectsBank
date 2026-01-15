<?php
require_once "classes/Account.php";
require_once "classes/Customer.php";

$accounts = [
    new Account(20489446, "Checking", -20),
    new Account(20148896, "Savings", 380),
    new Account(30991234, "Payroll", 1200),
    new Account(44567890, "Time Deposit", 5000)
];

$customer = new Customer("Ivy", "Stone", $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Neo Bank</title>
    <style>
        body {
            background-color: #0d2a45;
            font-family: Arial, sans-serif;
            color: white;
        }
        .card {
            width: 420px;
            margin: 50px auto;
            padding: 20px;
            background: #102f4f;
            border-radius: 8px;
        }
        h2 {
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            border-bottom: 1px solid #ccc;
        }
        .credit {
            color: white;
        }
        .overdrawn {
            color: orange;
        }
    </style>
</head>
<body>

<div class="card">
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
                    <td class="credit">₱<?php echo number_format($account->balance, 2); ?></td>
                <?php else: ?>
                    <td class="overdrawn">₱<?php echo number_format($account->balance, 2); ?></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
