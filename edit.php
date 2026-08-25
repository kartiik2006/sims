<?php include 'auth.php'; include 'db.php';
$r=$conn->query("SELECT * FROM student WHERE student_id=".$_GET['id'])->fetch_assoc(); ?>

<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?php echo $r['student_id'];?>">
<input name="name" value="<?php echo $r['name'];?>">
<input name="dept" value="<?php echo $r['department'];?>">
<input name="sem" value="<?php echo $r['semester'];?>">
<button>Update</button>
</form>