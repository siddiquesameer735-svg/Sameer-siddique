<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add New Student</title>
  <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="add">
  <h2>Add New Student</h2>

  <div class="container">
    <div class="form-box">
      <form method="POST" action="">
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Enter full name" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter email address" required>

        <label>Phone</label>
        <input type="text" name="phone" placeholder="Enter phone number" required>

        <label>Course</label>
        <input type="text" name="course" placeholder="Enter course name" required>

        <input type="submit" name="save" value="Save Student" class="submit-btn">
      </form>

      <a href="index.php" class="back-link">← Back to Home</a>
    </div>

    <?php
    if (isset($_POST['save'])) {
      $name = $_POST['name'];
      $email = $_POST['email'];
      $phone = $_POST['phone'];
      $course = $_POST['course'];

      $query = "INSERT INTO students (name, email, phone, course)
                VALUES ('$name', '$email', '$phone', '$course')";
      if (mysqli_query($conn, $query)) {
        echo "<p class='message success'>Student Added Successfully!</p>";
      } else {
        echo "<p class='message error'>❌ Error: " . mysqli_error($conn) . "</p>";
      }
    }
    ?>
  </div>
</body>
</html>
