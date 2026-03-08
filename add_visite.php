<?php
include("connexion.php");
$res_patients = mysqli_query($connexion, "SELECT * FROM patient");
$res_docteurs = mysqli_query($connexion, "SELECT * FROM docteur");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEDICAL - Ajouter une Visite</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div>

    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-primary fw-bold"> Ajouter une nouvelle Visite</h4>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Visite ajoutée avec succès !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Une erreur est survenue. Veuillez réessayer.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulaire d'ajout -->
        <form action="tr_add_visite.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="date_visite" class="form-label fw-bold">Date de la Visite</label>
                <input type="date" class="form-control" name="date_visite" id="date_visite" placeholder="Ex: 2023-10-15" required>
            </div>
            <div class="mb-3">
                <label for="prix" class="form-label fw-bold">Prix</label>
                <input type="number" class="form-control" name="prix" id="prix" placeholder="Ex: 10000" required>
            </div>
            <div class="mb-3">
                <label for="patient_id" class="form-label fw-bold">Patient</label>
                <select name="patient_id" class="form-select" required>
                    <option value="">-- Choisissez un patient --</option>
                    <?php while($patient = mysqli_fetch_assoc($res_patients)): ?>
                        <option value="<?php echo $patient['id_patient']; ?>">
                            <?php echo htmlspecialchars($patient['nom']) . " " . htmlspecialchars($patient['prenom']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="docteur_id" class="form-label fw-bold">Docteur</label>
                <select name="docteur_id"  class="form-select" required>
                    <option value="">-- Choisissez un docteur --</option>
                    <?php while($docteur = mysqli_fetch_assoc($res_docteurs)): ?>
                        <option value="<?php echo $docteur['id_docteur']; ?>">
                            <?php echo htmlspecialchars($docteur['nom']) . " " . htmlspecialchars($docteur['prenom']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary" name="submit">
                    Ajouter la visite
                </button>
            </div>
        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>