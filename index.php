<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
  <title>CRUD Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>CRUD</h2>

<!-- Create Form -->
<form action="index.php" method="POST">
  <input type="text" name="name" placeholder="Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <button type="submit" name="submit">Add User</button>
</form>

<?php
// Handle form submission
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("INSERT INTO users (name, email) VALUES ('$name', '$email')");
    header("Location: index.php");
    exit();
}
?>

<!-- Display Table -->
<table>
  <tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
  </tr>
  <?php
  $result = $conn->query("SELECT * FROM users");
  while ($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['id']}</td>
              <td>{$row['name']}</td>
              <td>{$row['email']}</td>
              <td>
                <a href='edit.php?id={$row['id']}'>Edit</a> |
                <a href='delete.php?id={$row['id']}'>Delete</a>
              </td>
            </tr>";
  }
  ?>
</table>

</body>
</html>