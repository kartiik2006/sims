<?php
include 'auth.php';
include 'db.php';

// 🔥 IMPORTANT: Latest students first
$result = $conn->query("SELECT * FROM student ORDER BY student_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>

    <style>
        body {
            font-family: Arial;
            background: #f5f7fa;
        }

        .container {
            width: 85%;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #667eea;
            color: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        a {
            text-decoration: none;
            color: #667eea;
            font-weight: bold;
        }

        .delete {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

<div class="top-bar">
    <a href="/sims/index.php">← Back</a>
    <div>
        <a href="/sims/change_password.php">Change Password</a> |
        <a href="/sims/logout.php">Logout</a>
    </div>
</div>

<h2>Student List</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Department</th>
    <th>Semester</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['student_id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['department']; ?></td>
    <td><?php echo $row['semester']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>
        <a href="/sims/edit.php?id=<?php echo $row['student_id']; ?>">Edit</a> |
        <a class="delete" href="/sims/delete.php?id=<?php echo $row['student_id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>