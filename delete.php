<?php include 'auth.php'; include 'db.php';
$conn->query("DELETE FROM student WHERE student_id=".$_GET['id']);
header("Location:view.php");
?>