<?php include('../Include/Header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dictionnaire des Acides Aminés</title>
    <link rel="stylesheet" href="/Recherche/Dico.css">
</head>
<body>
    <div class="container">
    <h2>Dictionnaire des Acides Aminés</h2>
    
    <table>
        <tr>
            <th>Codon</th>
            <th>Acide Aminé</th>
            <th>Rôle</th>
        </tr>
        <tr>
            <td>AUG</td>
            <td>Méthionine</td>
            <td>Démarre la synthèse</td></tr>
        <tr>
            <td>UUU / UUC</td>
            <td>Phénylalanine</td>
            <td>Acide aminé essentiel</td>
        </tr>
        <tr>
            <td>UAA / UAG / UGA</td>
            <td>AUCUN</td>
            <td>Signal d'arrêt (STOP)</td>
        </tr>
    </table>

    <h2>Informations Génétiques</h2>
    <div class="info-card">
        <strong>Génotype :</strong> La constitution génétique d'un individu (le "code").
    </div>
    <div class="info-card">
        <strong>Phénotype :</strong> L'ensemble des traits observables (le résultat visible).
    </div>
    <div class="info-card">
        <strong>Cryptographie Bio :</strong> Le code génétique est un système de stockage d'information complexe utilisant 4 bases (A, T, C, G).
    </div>
</div>
</body>
</html>


<?php include('../Include/Footer.php'); ?>