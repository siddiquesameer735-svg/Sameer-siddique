<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Delete Student</title>
  <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="delete">
  <h2>Delete Student</h2>
  <div class="container">
    <?php
    if (isset($_GET['id'])) {
      $id = $_GET['id'];
      $delete = "DELETE FROM students WHERE id=$id";

      if (mysqli_query($conn, $delete)) {
        echo "<p class='message success'>Record Deleted Successfully!</p>";
      } else {
        echo "<p class='message error'>Error: " . mysqli_error($conn) . "</p>";
      }
    }
    ?>
    <a href="index.php" class="back-link">← Back to Home</a>
  </div>
</body>
</html>
