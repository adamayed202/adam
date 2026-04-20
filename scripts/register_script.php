<?php
session_start();
include('../includes/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_pat = $_POST['nom_pat'];
    $prenom_pat = $_POST['prenom_pat'];
    $sexe = $_POST['sexe'];
    $tel_pat = $_POST['tel_pat'];
    $email_pat = $_POST['email_pat'];
    $mot_passe_pat = $_POST['mot_passe_pat'];
    $date_nais = $_POST['date_nais'];

    $sql = "INSERT INTO Patient (nom_pat, prenom_pat, sexe, tel_pat, email_pat, mot_passe_pat, date_nais, role) 
            VALUES ('$nom_pat', '$prenom_pat', '$sexe', '$tel_pat', '$email_pat', '$mot_passe_pat', '$date_nais', 'patient')";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../login.php");
    } else {
        echo "Erreur: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
