<?php
include "db.php";

$result = $conn->query("SELECT * FROM expenses ORDER BY expense_date DESC");
?>

<h2>All Expenses</h2>

<a href="add.php">+ Add New Expense</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Amount</th>
        <th>Category</th>
        <th>Date</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['title'] ?></td>
            <td><?= $row['amount'] ?></td>
            <td><?= $row['category'] ?></td>
            <td><?= $row['expense_date'] ?></td>
            <td><?= $row['description'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this expense?')">Delete</a>
            </td>
        </tr>
    <?php } ?>

</table>