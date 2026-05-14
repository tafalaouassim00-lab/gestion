<?php require_once '../models/stagiaire.php'; 
      $stagiaires = getStagiaires(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestion Ecole</title>
    <!-- Hna kandiru CSS bach yji dakchi m3awed -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Liste des Stagiaires</h2>
    <table class="table">
        <tr> <th>Nom</th> <th>Prénom</th> </tr>
        <?php foreach($stagiaires as $s): ?>
        <tr>
            <td><?php echo $s['nom']; ?></td>
            <td><?php echo $s['prenom']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>