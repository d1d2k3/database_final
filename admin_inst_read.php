<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <title> 33007 Final </title>
   <link rel="stylesheet" href="db.css">
</head>

<body>

<p>
<a href="admin.php"> back to main admin </a>
<br>
</p>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kent_classes";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
  die("Could not connect. " . $e->getMessage());
}

try {
  $sql = "select * from instructor";
  $conn->exec($sql);
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}


$conn = null;
?>


</body>

</html>