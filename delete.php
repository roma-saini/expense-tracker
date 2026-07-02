<?php
include "db.php";

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("DELETE FROM expenses WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>
        alert('Expense Deleted Successfully');
        window.location.href='view.php';
    </script>";
} else {
    echo "Error deleting record: " . $conn->error;
}
?>