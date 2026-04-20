<?php
session_start();
include('../includes/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_rdv = $_POST['id_rdv'];
    $etat_rdv = $_POST['etat_rdv'];

    // Update the appointment status in the database
    $sql = "UPDATE RDV SET etat_rdv='$etat_rdv' WHERE id_rdv='$id_rdv'";
    if ($conn->query($sql) === TRUE) {
        echo "Rendez-vous $etat_rdv avec succès.";
    } else {
        echo "Erreur: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}

$conn->close();
