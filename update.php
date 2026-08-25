<?php include 'auth.php'; include 'db.php';

$stmt=$conn->prepare("UPDATE student SET name=?,department=?,semester=? WHERE student_id=?");
$stmt->bind_param("ssii",$_POST['name'],$_POST['dept'],$_POST['sem'],$_POST['id']);
$stmt->execute();

header("Location:view.php");
?>