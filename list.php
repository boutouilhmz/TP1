<?php
$conn = new mysqli('localhost','root','','tp_contact');
$res = $conn->query('SELECT * FROM messages ORDER BY id DESC');
$res1 = $conn->query('SELECT * FROM test ORDER BY id DESC');
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8">
<title>Messages</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Messages</h3>
<table class="table">
<thead>
<tr>
<th>Nom</th>
<th>Prenom</th>
<th>Email</th>
<th>Message</th></tr></thead><tbody>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r['nom']) ?></td>
<td><?= htmlspecialchars($r['prenom']) ?></td>
<td><?= htmlspecialchars($r['email']) ?></td>
<td><?= htmlspecialchars($r['message']) ?></td></tr>
<?php endwhile; ?>
</tbody></table><a href="index.html" class="btn btn-secondary">Retouracceuil</a></div>
<div class="container mt-5"> 
<h3>hamid</h3>

<table class="table">
<thead>
<tr>
<th>Nom</th>
<th>Prenom</th>
</tr></thead><tbody>
<?php while($r1=$res1->fetch_assoc()): ?>
<tr>
<td><?= htmlspecialchars($r1['nom']) ?></td>
<td><?= htmlspecialchars($r1['prenom']) ?></td>
<?php endwhile; ?>
</tbody></table><a href="hamid.html" class="btn btn-secondary">Retourhamid</a></div></body></html>
