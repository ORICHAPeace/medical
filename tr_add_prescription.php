<?php
include 'connexion.php';

if (isset($_POST['submit'])) {

    $posologie = mysqli_real_escape_string($connexion, trim($_POST['posologie']));
    $visite = mysqli_real_escape_string($connexion, trim($_POST['visite']));
    $medicament= mysqli_real_escape_string($connexion, trim($_POST['medicament']));

    if(!empty($posologie) && !empty($visite) && !empty($medicament)) {

        $req = "INSERT INTO prescription (posologie, visite, medicament)
                VALUES ('$posologie', '$visite', '$medicament')";

        $execution = mysqli_query($connexion, $req);

        if ($execution) {
            header("Location: add_prescription.php?success=1");
        } else {
            header("Location: add_prescription.php?error=1");
        }

    } else {
        header("Location: add_prescription.php?error=1");
    }

} else {
    header("Location: add_prescription.php");
}
?>