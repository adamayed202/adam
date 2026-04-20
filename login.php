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
    <title>Connexion</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h1>Connexion</h1>
        <form action="scripts/login_script.php" method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <select name="user_type" required>
                <option value="patient">Patient</option>
                <option value="medecin">Médecin</option>
            </select>
            <button type="submit">Se connecter</button>
        </form>
        <a href="./">Page d'accueil</a>
    </div>
</body>

</html>