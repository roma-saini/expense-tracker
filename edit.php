<?php
include "db.php";

// Get ID
$id = $_GET['id'] ?? 0;

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM expenses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// If record not found
if (!$data) {
    die("Expense not found");
}

// UPDATE LOGIC
if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $expense_date = $_POST['expense_date'];
    $description = $_POST['description'];

    $update = $conn->prepare("
        UPDATE expenses 
        SET title=?, amount=?, category=?, expense_date=?, description=? 
        WHERE id=?
    ");

    $update->bind_param(
        "sdsssi",
        $title,
        $amount,
        $category,
        $expense_date,
        $description,
        $id
    );

    if ($update->execute()) {
        echo "<script>
            alert('Expense Updated Successfully');
            window.location.href='view.php';
        </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Edit Expense</h2>

<form method="POST">
    Title:
    <input type="text" name="title" value="<?= $data['title'] ?>" required><br><br>

    Amount:
    <input type="number" step="0.01" name="amount" value="<?= $data['amount'] ?>" required><br><br>

    Category:
    <select name="category">
        <option <?= $data['category']=="Food"?"selected":"" ?>>Food</option>
        <option <?= $data['category']=="Travel"?"selected":"" ?>>Travel</option>
        <option <?= $data['category']=="Rent"?"selected":"" ?>>Rent</option>
        <option <?= $data['category']=="Shopping"?"selected":"" ?>>Shopping</option>
        <option <?= $data['category']=="Other"?"selected":"" ?>>Other</option>
    </select><br><br>

    Date:
    <input type="date" name="expense_date" value="<?= $data['expense_date'] ?>" required><br><br>

    Description:
    <textarea name="description"><?= $data['description'] ?></textarea><br><br>

    <button type="submit" name="update">Update Expense</button>
</form>