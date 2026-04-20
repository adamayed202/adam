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
    <title>Modifier profil</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h1>Modifier profil</h1>
        <?php
        session_start();
        include('../includes/db.php');

        $id_pat = $_SESSION['user_id'];
        $sql = "SELECT * FROM Patient WHERE idpatient='$id_pat'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
        ?>
            <form action="scripts/edit_profile_script.php" method="post">
                <input type="text" name="nom_pat" placeholder="Nom" value="<?php echo $row['nom_pat']; ?>" required>
                <input type="text" name="prenom_pat" placeholder="Prénom" value="<?php echo $row['prenom_pat']; ?>" required>
                <select name="sexe" required>
                    <option value="M" <?php if ($row['sexe'] == 'M') echo 'selected'; ?>>Homme</option>
                    <option value="F" <?php if ($row['sexe'] == 'F') echo 'selected'; ?>>Femme</option>
                </select>
                <input type="tel" name="tel_pat" placeholder="Télephone" value="<?php echo $row['tel_pat']; ?>" required>
                <input type="email" name="email_pat" placeholder="Email" value="<?php echo $row['email_pat']; ?>" required>
                <input type="date" name="date_nais" placeholder="Date de naissance" value="<?php echo $row['date_nais']; ?>" required>
                <button type="submit">Modifier profil</button>
            </form>
        <?php
        } else {
            echo "Profil introuvable.";
        }

        $conn->close();
        ?>
    </div>
</body>

</html>