<?php
include 'auth.php';
include 'db.php';

$stmt=$conn->prepare("INSERT INTO student(name,department,semester,email) VALUES(?,?,?,?)");
$stmt->bind_param("ssis",$_POST['name'],$_POST['dept'],$_POST['sem'],$_POST['email']);
$stmt->execute();

header("Location:/sims/view.php");
?>