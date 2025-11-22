<?php
$conn = new mysqli('localhost','root','','tp_contact');
if ($conn->connect_error) die('DB error');
$nom = $conn->real_escape_string($_POST['nom']);
$prenom = $conn->real_escape_string($_POST['prenom']);
$conn->query("INSERT INTO test (nom,prenom) VALUES ('$nom','$prenom')");
header('Location: list.php');