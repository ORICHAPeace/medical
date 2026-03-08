<?php
include 'connexion.php';

if (isset($_POST['submit'])) {

    $date_visite = mysqli_real_escape_string($connexion, trim($_POST['date_visite']));
    $prix = mysqli_real_escape_string($connexion, trim($_POST['prix']));
    $docteur_id = mysqli_real_escape_string($connexion, trim($_POST['docteur_id']));
    $patient_id = mysqli_real_escape_string($connexion, trim($_POST['patient_id']));

    if(!empty($date_visite) && !empty($prix) && !empty($docteur_id) && !empty($patient_id)) {

        $req = "INSERT INTO visite (dateVisite, prix, docteur, patient)
                VALUES ('$date_visite', '$prix', '$docteur_id', '$patient_id')";

        $execution = mysqli_query($connexion, $req);

        if ($execution) {
            header("Location: add_visite.php?success=1");
        } else {
            header("Location: add_visite.php?error=1");
        }

    } else {
        header("Location: add_visite.php?error=1");
    }

} else {
    header("Location: add_visite.php");
}
?>