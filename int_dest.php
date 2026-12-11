<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <title> 33007 Final </title>
   <link rel="stylesheet" href="db.css">
</head>

<body>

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $i_id = trim($_POST["id"]);
}

try {
  $sql = "DELETE FROM instructor 
  where instructor_id = $i_id";
  $conn->exec($sql);
  echo "Deleted successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}
  


$conn = null;
?>




</body>

</html>