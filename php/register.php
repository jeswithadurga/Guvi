<?php
$mysqli = new mysqli("localhost", "root", "", "testdb");
if ($mysqli->connect_error) {
  die("Connection failed: " . $mysqli->connect_error);
}
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);
$stmt = $mysqli->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
$stmt->bind_param("ss", $email, $password);
if($stmt->execute()){
  echo "Registration successful!";
} else {
  echo "Error: " . $stmt->error;
}
$stmt->close();
$mysqli->close();
?>