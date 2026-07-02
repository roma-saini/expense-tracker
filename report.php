<?php
include "db.php";

// Filters
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$category = $_GET['category'] ?? '';

// Base query
$query = "SELECT * FROM expenses WHERE 1=1";

if (!empty($from) && !empty($to)) {
    $query .= " AND expense_date BETWEEN '$from' AND '$to'";
}

if (!empty($category)) {
    $query .= " AND category = '$category'";
}

$query .= " ORDER BY expense_date DESC";

$result = $conn->query($query);

// Total
$totalQuery = "SELECT SUM(amount) AS total FROM expenses WHERE 1=1";

if (!empty($from) && !empty($to)) {
    $totalQuery .= " AND expense_date BETWEEN '$from' AND '$to'";
}

if (!empty($category)) {
    $totalQuery .= " AND category = '$category'";
}

$total = $conn->query($totalQuery)->fetch_assoc();
?>

<h1>📊 Expense Reports</h1>

<form method="GET">
    From: <input type="date" name="from" value="<?= $from ?>">
    To: <input type="date" name="to" value="<?= $to ?>">

    Category:
    <select name="category">
        <option value="">All</option>
        <option value="Food">Food</option>
        <option value="Travel">Travel</option>
        <option value="Rent">Rent</option>
        <option value="Shopping">Shopping</option>
        <option value="Other">Other</option>
    </select>

    <button type="submit">Filter</button>
</form>

<h3>Total Expense: ₹ <?= $total['total'] ?? 0 ?></h3>

<br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Amount</th>
        <th>Category</th>
        <th>Date</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['title'] ?></td>
            <td>₹ <?= $row['amount'] ?></td>
            <td><?= $row['category'] ?></td>
            <td><?= $row['expense_date'] ?></td>
        </tr>
    <?php } ?>
</table>