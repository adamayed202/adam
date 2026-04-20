<?php
session_start();
include('../includes/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_pat = $_SESSION['user_id'];
    $id_med = $_POST['medecin'];
    $date_RDV = $_POST['date_RDV'];
    $heure_RDV = $_POST['heure_RDV'];
    $etat_rdv = 'en attente'; // initial state

    $sql = "INSERT INTO RDV (id_pat, id_med, date_RDV, heure_RDV, etat_rdv) 
            VALUES ('$id_pat', '$id_med', '$date_RDV', '$heure_RDV', '$etat_rdv')";


    if ($conn->query($sql) === TRUE) {
        echo "Rendez-vous ajouté avec succès.";
    } else {
        echo "Erreur: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
