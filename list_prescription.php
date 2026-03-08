<?php
include('connexion.php');

$req = "SELECT *
        FROM prescription p
        LEFT JOIN visite v ON p.visite = v.id_visite
        LEFT JOIN medicaments m ON p.medicament = m.id_medicament
        ORDER BY v.dateVisite DESC";

$execution = mysqli_query($connexion, $req);
echo mysqli_error($connexion);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MEDICAL - Liste des Prescriptions</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="fixed-top mb-3">
    <?php include('menu.php'); ?>
</div>

<div class="container mt-5 pt-5">
    <h4 class="pt-3 mb-3 text-primary fw-bold">
        Liste de toutes les prescriptions
    </h4>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération effectuée avec succès !</div>
    <?php endif; ?>
    <table class="table table-bordered table-hover mt-3">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Symptômes</th>
                <th>Nom du medicament</th>
                <th>Posologie</th>
            </tr>
        </thead>

        <tbody>
        <?php if (mysqli_num_rows($execution) > 0): ?>
            <?php while ($prescription = mysqli_fetch_assoc($execution)): ?>
                <tr>
                    <td><?= $prescription['id_prescription']; ?></td>

                    <td><?= htmlspecialchars($prescription['symptome']); ?></td>

                    <td><?= htmlspecialchars($prescription['nom']); ?></td>

                    <td><?= htmlspecialchars($prescription['posologie']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center text-muted">
                    Aucune prescription enregistrée.
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
    <div class="d-flex justify-content-between">
        <a href="add_prescription.php" class="btn btn-primary" name="submit">
            Ajouter la prescription
        </a>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>