<?php include('../Include/Header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Options Génétiques</title>
    <link rel="stylesheet" href="/Acide aminé/Accueil.css">
</head>
<body>
    <div class="container">
    <h2>Accueil - Options Génétiques</h2>
    
    <div class="search-box">
        <p>Entrez un codon pour déterminer son acide aminé :</p>
        <form method="POST">
            <input type="text" name="codon" maxlength="3" placeholder="Ex: AUG" style="width: 100px; text-align: center; font-size: 1.2em; text-transform: uppercase;" required>
            <button type="submit" style="width: auto; margin-left: 10px; background-color: #3498db; color: white; border: none; padding: 5px 10px; border-radius: 5px;">Décoder</button>
        </form>

        <?php
        if (isset($_POST['codon'])) {
            $c = strtoupper($_POST['codon']);
            $codons = [

    // Phénylalanine
    "UUU" => "Phénylalanine",
    "UUC" => "Phénylalanine",

    // Leucine
    "UUA" => "Leucine",
    "UUG" => "Leucine",
    "CUU" => "Leucine",
    "CUC" => "Leucine",
    "CUA" => "Leucine",
    "CUG" => "Leucine",

    // Isoleucine
    "AUU" => "Isoleucine",
    "AUC" => "Isoleucine",
    "AUA" => "Isoleucine",

    // Méthionine (Start)
    "AUG" => "Méthionine (Start)",

    // Valine
    "GUU" => "Valine",
    "GUC" => "Valine",
    "GUA" => "Valine",
    "GUG" => "Valine",

    // Sérine
    "UCU" => "Sérine",
    "UCC" => "Sérine",
    "UCA" => "Sérine",
    "UCG" => "Sérine",
    "AGU" => "Sérine",
    "AGC" => "Sérine",

    // Proline
    "CCU" => "Proline",
    "CCC" => "Proline",
    "CCA" => "Proline",
    "CCG" => "Proline",

    // Thréonine
    "ACU" => "Thréonine",
    "ACC" => "Thréonine",
    "ACA" => "Thréonine",
    "ACG" => "Thréonine",

    // Alanine
    "GCU" => "Alanine",
    "GCC" => "Alanine",
    "GCA" => "Alanine",
    "GCG" => "Alanine",

    // Tyrosine
    "UAU" => "Tyrosine",
    "UAC" => "Tyrosine",

    // STOP
    "UAA" => "STOP",
    "UAG" => "STOP",
    "UGA" => "STOP",

    // Histidine
    "CAU" => "Histidine",
    "CAC" => "Histidine",

    // Glutamine
    "CAA" => "Glutamine",
    "CAG" => "Glutamine",

    // Asparagine
    "AAU" => "Asparagine",
    "AAC" => "Asparagine",

    // Lysine
    "AAA" => "Lysine",
    "AAG" => "Lysine",

    // Acide aspartique
    "GAU" => "Acide aspartique",
    "GAC" => "Acide aspartique",

    // Acide glutamique
    "GAA" => "Acide glutamique",
    "GAG" => "Acide glutamique",

    // Cystéine
    "UGU" => "Cystéine",
    "UGC" => "Cystéine",

    // Tryptophane
    "UGG" => "Tryptophane",

    // Arginine
    "CGU" => "Arginine",
    "CGC" => "Arginine",
    "CGA" => "Arginine",
    "CGG" => "Arginine",
    "AGA" => "Arginine",
    "AGG" => "Arginine",

    // Glycine
    "GGU" => "Glycine",
    "GGC" => "Glycine",
    "GGA" => "Glycine",
    "GGG" => "Glycine"

];

            $res = $codons[$c] ?? "Codon inconnu";
            echo "<div class='resultat'>Résultat : $res</div>";
        }
        ?>
    </div> 

    <div class="menu-options">
        <h3>Options :</h3>
        <a href="../Recherche/Dico.php">Consulter le dictionnaire complet</a>
        <a href="../Recherche/Dico.php">En savoir plus sur la génétique</a>
        <a href="#"> Paramètres de cryptographie</a>
    </div>
</div>
</body>
</html>

<?php include('../Include/Footer.php'); ?>