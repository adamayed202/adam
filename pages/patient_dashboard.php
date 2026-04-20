<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'patient') {
    header("Location: ../login.php"); // Redirect to login page if not logged in or not a patient
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord patient</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h1>Tableau de bord patient</h1>
        <?php
        session_start();
        include('../includes/db.php');

        // Fetch patient data from database
        $id_pat = $_SESSION['user_id'];
        $sql = "SELECT nom_pat, prenom_pat FROM Patient WHERE idpatient='$id_pat'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $nom_pat = $row['nom_pat'];
            $prenom_pat = $row['prenom_pat'];
            echo "<h3>Bienvenue, $prenom_pat $nom_pat!</h3>";
        } else {
            echo "Erreur: Patient introuvable.";
        }

        $conn->close();
        ?>
        <ul>
            <li><a href="my_appointments.php">Mes rendez-vous</a></li>
            <li><a href="edit_profile.php">Modifier mon profil</a></li>
            <li><a href="add_rdv.php">Prendre un rendez-vous</a></li>
            <li><a href="logout.php">Déconnexion</a></li>
        </ul>
    </div>
</body>

</html>