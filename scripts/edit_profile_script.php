<?php
session_start();
include('../includes/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pat = $_SESSION['user_id'];
    $nom_pat = $_POST['nom_pat'];
    $prenom_pat = $_POST['prenom_pat'];
    $sexe = $_POST['sexe'];
    $tel_pat = $_POST['tel_pat'];
    $email_pat = $_POST['email_pat'];
    $date_nais = $_POST['date_nais'];

    $sql = "UPDATE Patient 
            SET nom_pat='$nom_pat', prenom_pat='$prenom_pat', sexe='$sexe', tel_pat='$tel_pat', email_pat='$email_pat', date_nais='$date_nais' 
            WHERE idpatient='$id_pat'";

    if ($conn->query($sql) === TRUE) {
        echo "Profil mis à jour avec succès.";
    } else {
        echo "Erreur: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
