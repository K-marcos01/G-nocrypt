<?php include('../Include/Header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proccess</title>
    <link rel="stylesheet" href="/Processus/Process.css">
</head>
<body>
    <div class="container">
    <h2 style="color: black;">Création de compte</h2>
     <form method="POST">
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" required>
        </div>
        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">S'inscrire</button>
    </form>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $mdp = $_POST['password'];

        $has_maj = preg_match('/[A-Z]/', $mdp);
        $has_at = strpos($mdp, '@') !== false;

        if (strlen($mdp) < 8 || !$has_maj || !$has_at) {
            echo "<div class='msg error'> Le mot de passe doit faire 8 caractères, inclure une Majuscule et un '@'.</div>";
        } 
        else {
            // Cryptographie : hachage du mot de passe
            $mdp_hache = password_hash($mdp, PASSWORD_DEFAULT);
            echo "<div class='msg success'> Inscription réussie pour $prenom $nom ! (Mot de passe sécurisé).</div>";
            echo "<script>setTimeout(() => window.location.href = '../Acide aminé/Accueil.php', 2000);</script>";
            }
    }
    ?>
</div>
    
</body>
</html>


<?php include('../Include/Footer.php'); ?>