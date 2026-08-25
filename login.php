<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body {font-family: Arial; background: linear-gradient(135deg,#667eea,#764ba2);}
.box {width:300px;margin:100px auto;background:white;padding:25px;border-radius:10px;}
input,button{width:100%;padding:10px;margin-top:10px;}
button{background:#667eea;color:white;border:none;}
</style>
</head>

<body>
<div class="box">
<h3>Login</h3>

<form action="/sims/login_process.php" method="POST">
<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button>Login</button>
</form>

<?php if(isset($_GET['error'])) echo "<p style='color:red'>Invalid login</p>"; ?>
</div>
</body>
</html>