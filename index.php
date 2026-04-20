<?php
session_start();
if (isset($_SESSION['user_id'])) {
    // User is already logged in, redirect based on role
    if ($_SESSION['user_role'] == 'patient') {
        header("Location: pages/patient_dashboard.php");
    } elseif ($_SESSION['user_role'] == 'medecin') {
        header("Location: pages/medecin_dashboard.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Prise de rendez-vous</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h1>Prise de rendez-vous</h1>
        <a href="register.php">S'inscrire</a> | <a href="login.php">Se connecter</a>
    </div>
</body>

</html>