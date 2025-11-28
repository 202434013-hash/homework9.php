<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GET Example</title>
</head>
<body>
  <h2>Send Data Using GET</h2>
  <form action="process-get.php" method="get">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name"><br><br>

    <label for="age">Age:</label>
    <input type="number" id="age" name="age"><br><br>

    <input type="submit" value="Send via GET">
  </form>
</body>
</html>