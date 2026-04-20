<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'medecin') {
    header("Location: ../login.php"); // Redirect to login page if not logged in or not a médecin
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord médecin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h1>Tableau de bord médecin</h1>
        <?php
        session_start();
        include('../includes/db.php');

        // Fetch doctor data from database
        $id_med = $_SESSION['user_id'];
        $sql = "SELECT nom_med FROM Médecin WHERE idmedecin='$id_med'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $nom_med = $row['nom_med'];
            echo "<h3>Bienvenue, Dr. $nom_med!</h3>";
        } else {
            echo "Erreur: Médecin introuvable.";
        }

        $conn->close();
        ?>
        <ul>
            <li><a href="patients_list.php">Liste des patients</a></li>
            <li><a href="appointments_list.php">Liste des rendez-vous</a></li>
            <li><a href="logout.php">Déconnexion</a></li>
        </ul>
    </div>
</body>

</html>