<?php
include "db.php";

// Total Expenses
$total = $conn->query("SELECT SUM(amount) AS total FROM expenses")->fetch_assoc();

// This Month Expenses
$month = $conn->query("
    SELECT SUM(amount) AS month_total 
    FROM expenses 
    WHERE MONTH(expense_date) = MONTH(CURDATE())
    AND YEAR(expense_date) = YEAR(CURDATE())
")->fetch_assoc();

// Today Expenses
$today = $conn->query("
    SELECT SUM(amount) AS today_total 
    FROM expenses 
    WHERE DATE(expense_date) = CURDATE()
")->fetch_assoc();

$lastMonth = $conn->query("
    SELECT SUM(amount) AS last_month_total
    FROM expenses
    WHERE MONTH(expense_date) = MONTH(CURDATE()) - 1
    AND YEAR(expense_date) = YEAR(CURDATE())
")->fetch_assoc();

// Highest Expense
$highest = $conn->query("
    SELECT MAX(amount) AS max_expense 
    FROM expenses
")->fetch_assoc();
?>

<h1>💰 Expense Tracker Dashboard</h1>

<div style="display:flex; gap:20px; flex-wrap:wrap;">

    <div style="padding:20px; border:1px solid #ccc; width:200px;">
        <h3>Total Expenses</h3>
        <h2>₹ <?= $total['total'] ?? 0 ?></h2>
    </div>

    <div style="padding:20px; border:1px solid #ccc; width:200px;">
        <h3>This Month</h3>
        <h2>₹ <?= $month['month_total'] ?? 0 ?></h2>
    </div>

    <div style="padding:20px; border:1px solid #ccc; width:200px;">
        <h3>Today</h3>
        <h2>₹ <?= $today['today_total'] ?? 0 ?></h2>
    </div>

    <div style="padding:20px; border:1px solid #ccc; width:200px;"> 
        <h3>Last Month</h3>
        <h2>₹ <?= $lastMonth['last_month_total'] ?? 0 ?></h2>
    </div>

    <div style="padding:20px; border:1px solid #ccc; width:200px;">
        <h3>Highest Expense</h3>
        <h2>₹ <?= $highest['max_expense'] ?? 0 ?></h2>
    </div>

</div>

<br><br>

<a href="add.php">➕ Add Expense</a> |
<a href="view.php">📄 View All Expenses</a>