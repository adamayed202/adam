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
    <title>Liste des patients</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h1>Liste des patients</h1>
        <?php
        session_start();
        include('../includes/db.php');

        $id_med = $_SESSION['user_id'];
        $sql = "SELECT DISTINCT Patient.* FROM Patient
                INNER JOIN RDV ON Patient.idpatient = RDV.id_pat
                WHERE RDV.id_med='$id_med'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>Nom</th><th>Prénom</th><th>Téléphone</th><th>Email</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['nom_pat'] . "</td>";
                echo "<td>" . $row['prenom_pat'] . "</td>";
                echo "<td>" . $row['tel_pat'] . "</td>";
                echo "<td>" . $row['email_pat'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "Aucun patient trouvé.";
        }

        $conn->close();
        ?>
    </div>
</body>

</html>