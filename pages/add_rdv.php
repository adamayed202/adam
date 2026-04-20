<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'patient') {
    header("Location: ../login.php"); // Redirect to login page if not logged in or not a patient
    exit;
}

include('../includes/db.php');

// Fetch list of médecins from database
$sql = "SELECT idmedecin, nom_med FROM Médecin";
$result = $conn->query($sql);

$medecins = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $medecins[] = array('id' => $row['idmedecin'], 'nom' => $row['nom_med']);
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter rendez-vous</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h1>Ajouter rendez-vous</h1>
        <form action="../scripts/add_rdv_script.php" method="POST">
            <label for="medecin">Sélectionnez un médecin :</label>
            <select name="medecin" id="medecin">
                <?php foreach ($medecins as $medecin) : ?>
                    <option value="<?php echo $medecin['id']; ?>"><?php echo $medecin['nom']; ?></option>
                <?php endforeach; ?>
            </select>
            <label for="date">Date :</label>
            <input type="date" id="date_RDV" name="date_RDV" required>
            <label for="heure">Heure :</label>
            <input type="time" id="heure_RDV" name="heure_RDV" required>
            <input type="submit" value="Prendre rendez-vous">
        </form>
    </div>
</body>

</html>