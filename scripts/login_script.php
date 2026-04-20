<?php
session_start();
include('../includes/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $user_type = $_POST['user_type'];

    if ($user_type == 'patient') {
        $sql = "SELECT * FROM Patient WHERE email_pat='$email' AND mot_passe_pat='$password'";
    } else {
        $sql = "SELECT * FROM Médecin WHERE email_med='$email' AND mot_passe_med='$password'";
    }

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_role'] = $row['role'];

        if ($user_type == 'patient') {
            $_SESSION['user_id'] = $row['idpatient'];

            header("Location: ../pages/patient_dashboard.php");
        } else {
            $_SESSION['user_id'] = $row['idmedecin'];

            header("Location: ../pages/medecin_dashboard.php");
        }
    } else {
        echo "Identifiants invalides.";
    }
}

$conn->close();
