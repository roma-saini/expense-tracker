<?php
include "db.php";

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $expense_date = $_POST['expense_date'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO expenses (title, amount, category, expense_date, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsss", $title, $amount, $category, $expense_date, $description);

    if ($stmt->execute()) {
        echo "<script>alert('Expense Added Successfully'); window.location.href='view.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Add Expense</h2>

<form method="POST">
    Title: <input type="text" name="title" required><br><br>
    Amount: <input type="number" step="0.01" name="amount" required><br><br>
    Category: 
    <select name="category">
        <option>Food</option>
        <option>Travel</option>
        <option>Rent</option>
        <option>Shopping</option>
        <option>Other</option>
    </select><br><br>

    Date: <input type="date" name="expense_date" required><br><br>
    Description: <textarea name="description"></textarea><br><br>

    <button type="submit" name="submit">Add Expense</button>
</form>