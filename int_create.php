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

$i_id = $fn = $ln = $dn = $sal = $email = $pdigit = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $i_id = trim($_POST["id"]);
  $fn = trim($_POST["fn"]);
  $ln = trim($_POST["ln"]);
  $dn = trim($_POST["dn"]);
  $sal = trim($_POST["sal"]);
  $email = trim($_POST["email"]);
  $pdigit = trim($_POST["pdigit"]);
}

try {
  $sql = "INSERT INTO instructor
  VALUES ($i_id, '$fn', '$ln', '$dn', $sal, '$email', $pdigit)";
  $conn->exec($sql);
  echo "New record created successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}


$conn = null;
?>




</body>

</html>