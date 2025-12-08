<?php include 'db.php'; ?>
<?php
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Student</title>
  <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="edit">
  <h2>Edit Student</h2>
  <div class="container">
    <form method="POST">
      <label>Full Name</label>
      <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

      <label>Phone</label>
      <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>

      <label>Course</label>
      <input type="text" name="course" value="<?php echo $row['course']; ?>" required>

      <input type="submit" name="update" value="Update Student">
    </form>

    <a href="index.php" class="back-link">← Back to Home</a>

    <?php
    if (isset($_POST['update'])) {
      $name = $_POST['name'];
      $email = $_POST['email'];
      $phone = $_POST['phone'];
      $course = $_POST['course'];

      $update = "UPDATE students SET name='$name', email='$email', phone='$phone', course='$course' WHERE id=$id";
      if (mysqli_query($conn, $update)) {
        echo "<p class='message success'>Student Updated Successfully!</p>";
      } else {
        echo "<p class='message error'>Error: " . mysqli_error($conn) . "</p>";
      }
    }
    ?>
  </div>
</body>
</html>
