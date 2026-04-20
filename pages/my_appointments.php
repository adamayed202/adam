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
    <title>Mes rendez-vous</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h1>Mes rendez-vous</h1>
        <?php
        session_start();
        include('../includes/db.php');

        $id_pat = $_SESSION['user_id'];
        $sql = "SELECT r.id_rdv, r.date_RDV, r.heure_RDV, r.etat_rdv, m.nom_med 
        FROM RDV r 
        JOIN Médecin m ON r.id_med = m.idmedecin 
        WHERE r.id_pat = $id_pat";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>Médecin</th><th>Date</th><th>Heure</th><th>État</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['nom_med'] . "</td>";
                echo "<td>" . $row['date_RDV'] . "</td>";
                echo "<td>" . $row['heure_RDV'] . "</td>";
                echo "<td>" . $row['etat_rdv'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "Aucun rendez-vous trouvé.";
        }

        $conn->close();
        ?>
    </div>
</body>

</html>