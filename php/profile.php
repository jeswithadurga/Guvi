<?php
$manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");
$bulk = new MongoDB\Driver\BulkWrite;
$email = $_POST['email'];
$age = $_POST['age'];
$dob = $_POST['dob'];
$contact = $_POST['contact'];
$bulk->update(
  ['email' => $email],
  ['$set' => ['age' => $age, 'dob' => $dob, 'contact' => $contact]],
  ['upsert' => true]
);
$manager->executeBulkWrite('testdb.profiles', $bulk);
echo "Profile updated successfully!";
?>