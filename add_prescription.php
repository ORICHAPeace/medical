-<?php
include("connexion.php");
$res_medicament = mysqli_query($connexion, "SELECT * FROM medicaments");
$res_visite = mysqli_query($connexion, "SELECT * FROM visite");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEDICAL - Ajouter une prescription</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div>

    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-primary fw-bold"> Ajouter une nouvelle Prescription</h4>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Prescription ajoutée avec succès !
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
        <form action="tr_add_prescription.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="posologie" class="form-label fw-bold">Posologie</label>
                <input type="text" class="form-control" name="posologie" id="posologie" placeholder="Ex: 2 fois par jour" required>
            </div>
            <div class="mb-3">
                <label for="visite" class="form-label fw-bold">Visite</label>
                <select name="visite" class="form-select" required>
                    <option value="">-- Choisissez une visite --</option>
                    <?php while($visite = mysqli_fetch_assoc($res_visite)): ?>
                        <option value="<?php echo $visite['id_visite']; ?>">
                            <?php echo htmlspecialchars($visite['id_visite'])."->" . htmlspecialchars($visite['dateVisite']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="medicament" class="form-label fw-bold">Médicament</label>
                <select name="medicament" class="form-select" required>
                    <option value="">-- Choisissez un médicament --</option>
                    <?php while($medicament = mysqli_fetch_assoc($res_medicament)): ?>
                        <option value="<?php echo $medicament['id_medicament']; ?>">
                            <?php echo htmlspecialchars($medicament['nom'])."->" . htmlspecialchars($medicament['forme']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary" name="submit">
                    Ajouter la prescription
                </button>
            </div>
        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>