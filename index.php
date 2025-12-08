<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Student Management System</title>
  <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="home">
  <h2>Student Management System</h2>
  <div class="container">
    <a href="add.php" class="add-btn">+ Add Student</a>

    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Course</th>
        <th>Action</th>
      </tr>

      <?php
      $result = mysqli_query($conn, "SELECT * FROM students");
      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['name']}</td>
                      <td>{$row['email']}</td>
                      <td>{$row['phone']}</td>
                      <td>{$row['course']}</td>
                      <td>
                          <a href='edit.php?id={$row['id']}'>Edit</a> |
                          <a href='delete.php?id={$row['id']}' onclick='return confirm(\"Delete this record?\")'>Delete</a>
                      </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='6'>No students found</td></tr>";
      }
      ?>
    </table>
  </div>
</body>
</html>
