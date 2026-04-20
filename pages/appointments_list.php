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
    <title>Liste des rendez-vous</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .rdv_form_action {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 0;
        }

        .rdv_form_action>* {
            margin-bottom: 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Liste des rendez-vous</h1>
        <?php
        session_start();
        include('../includes/db.php');

        $id_med = $_SESSION['user_id'];
        $sql = "SELECT RDV.*, Patient.nom_pat, Patient.prenom_pat FROM RDV 
                INNER JOIN Patient ON RDV.id_pat = Patient.idpatient 
                WHERE RDV.id_med='$id_med'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>Date</th><th>Heure</th><th>Nom du patient</th><th>État</th><th>Action</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['date_RDV'] . "</td>";
                echo "<td>" . $row['heure_RDV'] . "</td>";
                echo "<td>" . $row['nom_pat'] . " " . $row['prenom_pat'] . "</td>";
                echo "<td>" . $row['etat_rdv'] . "</td>";
                if ($row['etat_rdv'] === "en attente") {
                    echo "<td>";
                    echo "<form class='rdv_form_action' action='../scripts/update_rdv_status.php' method='post'>";
                    echo "<input type='hidden' name='id_rdv' value='" . $row['id_rdv'] . "'>";
                    echo "<select name='etat_rdv'>";
                    echo "<option value='accepte'>Accepter</option>";
                    echo "<option value='refuse'>Refuser</option>";
                    echo "</select>";
                    echo "<button type='submit'>Valider</button>";
                    echo "</form>";
                    echo "</td>";
                } else {
                    echo "<td>-</td>";
                }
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