<?php
$mysqli = new mysqli("localhost", "root", "", "testdb");
if ($mysqli->connect_error) {
  die("Connection failed: " . $mysqli->connect_error);
}
$email = $_POST['email'];
$password = $_POST['password'];
$stmt = $mysqli->prepare("SELECT password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($hashed_password);
if($stmt->fetch()){
  if(password_verify($password, $hashed_password)){
    echo "success";
  } else {
    echo "Invalid credentials";
  }
} else {
  echo "User not found";
}
$stmt->close();
$mysqli->close();
?>