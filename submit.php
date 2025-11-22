<?php
$conn = new mysqli('localhost','root','','tp_contact');
if ($conn->connect_error) die('DB error');
$nom = $conn->real_escape_string($_POST['nom']);
$prenom = $conn->real_escape_string($_POST['prenom']);
$email = $conn->real_escape_string($_POST['email']);
$msg = $conn->real_escape_string($_POST['message']);
$conn->query("INSERT INTO messages (nom,prenom,email,message) VALUES ('$nom','$prenom','$email','$msg')");
header('Location: list.php');
