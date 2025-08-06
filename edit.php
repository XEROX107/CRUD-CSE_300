<?php include "config.php";

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("UPDATE users SET name='$name', email='$email' WHERE id=$id");
    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM users WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form method="POST">
  <input type="text" name="name" value="<?= $row['name'] ?>" required>
  <input type="email" name="email" value="<?= $row['email'] ?>" required>
  <button type="submit" name="update">Update</button>
</form>

</body>
</html>
