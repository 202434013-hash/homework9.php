<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Process GET</title>
</head>
<body>
  <h2>GET Result</h2>
  <?php
    $name = $_GET['name'];
    $age = $_GET['age'];
    echo "<p>Hello, <strong>$name</strong>! You are <strong>$age</strong> years old.</p>";
  ?>
  <p><strong>Notice:</strong> Your data appears in the URL bar!</p>
</body>
</html>