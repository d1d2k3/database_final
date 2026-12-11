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

$dn = $bn = $budget = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $dn = trim($_POST["dn"]);
  $bn = trim($_POST["bn"]);
  $budget = trim($_POST["budget"]);
}

try {
  $sql = "INSERT INTO department
  VALUES ('$dn', '$bn', $budget)";
  $conn->exec($sql);
  echo "New record created successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}


$conn = null;
?>




</body>

</html>