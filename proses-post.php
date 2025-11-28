<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Process POST</title>
</head>
<body>
  <h2>POST Result</h2>
  <?php
    $name = $_POST['name'];
    $age = $_POST['age'];
    echo "<p>Hello, <strong>$name</strong>! You are <strong>$age</strong> years old.</p>";
  ?>
  <p><strong>Notice:</strong> Your data does NOT appear in the URL.</p>
</body>
</html>