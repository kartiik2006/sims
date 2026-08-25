<?php
include 'auth.php';
include 'db.php';

$msg="";
if($_POST){
$stmt=$conn->prepare("SELECT password FROM users WHERE username=?");
$stmt->bind_param("s",$_SESSION['user']);
$stmt->execute();
$res=$stmt->get_result()->fetch_assoc();

if(password_verify($_POST['old'],$res['password'])){
$new=password_hash($_POST['new'],PASSWORD_DEFAULT);
$stmt=$conn->prepare("UPDATE users SET password=? WHERE username=?");
$stmt->bind_param("ss",$new,$_SESSION['user']);
$stmt->execute();
$msg="Password changed";
}else $msg="Wrong old password";
}
?>

<form method="POST">
<input name="old" placeholder="Old password" required>
<input name="new" placeholder="New password" required>
<button>Change</button>
</form>
<p><?php echo $msg;?></p>
<a href="/sims/index.php">Back</a>