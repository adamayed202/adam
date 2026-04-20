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
    <title>Inscription</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h1>Inscription</h1>
        <form action="scripts/register_script.php" method="post">
            <input type="text" name="nom_pat" placeholder="Nom" required>
            <input type="text" name="prenom_pat" placeholder="Prénom" required>
            <select name="sexe" required>
                <option value="M">Homme</option>
                <option value="F">Femme</option>
            </select>
            <input type="tel" name="tel_pat" placeholder="Téléphone" required>
            <input type="email" name="email_pat" placeholder="Email" required>
            <input type="password" name="mot_passe_pat" placeholder="Mot de passe" required>
            <input type="date" name="date_nais" placeholder="Date de naissance" required>
            <button type="submit">S'inscrire</button>
        </form>
        <a href="./">Page d'accueil</a>
    </div>
</body>

</html>