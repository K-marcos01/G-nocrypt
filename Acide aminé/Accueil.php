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
                'AUG' => 'Méthionine (START)', 
                'UUU' => 'Phénylalanine', 
                'UUC' => 'Phénylalanine',
                //Stop
                'UAA' => 'STOP', 
                'UAG' => 'STOP', 
                'UGA' => 'STOP',  
                'UGG' => 'Tryptophane',
                //Leucine
                'UUA' => 'Leucine',
                'UUG' => 'Leucine',
                'CUU' => 'Leucine',
                'CUC' => 'Leucine',
                'CUG' => 'Leucine',
                //Isoleucine
                'AUU' => 'Isoleucine',
                'AUC' => 'Isoleucine',
                'AUA' => 'Isoleucine',
                //Alanine
                'GCU' => 'Alanine',
                'GCC' => 'Alanine',
                'GCG' => 'Alanine',
                'GCA' => 'Alanine',
                //Cystéine
                'UGU' => 'Cystéine',
                'UGC' => 'Cystéine',
                //Arginine
                'CGU' => 'Arginine',
                'CGC' => 'Arginine',
                'CGA' => 'Arginine',
                'CGG' => 'Arginine',
                'AGA' => 'Arginine',
                'AGG' => 'Arginine',
                //Asparagine
                'AAU' => 'Asparagine',
                'AAC' => 'Asparagine',
                //Acide aspartique
                'GAU' => 'Acide aspartique',
                'GAC' => 'Acide aspartique',
                //Glutamine
                'CAA' => 'Glutamine',
                'CAG' => 'Glutamine',
                //Acide glutamique
                'GAA' => 'Acide Glutamique',
                'GAG' => 'Acide Glutamique',
                //Glycine
                'GGU' => 'Glycine',
                'GGC' => 'Glycine',
                'GGA' => 'Glycine',
                'GGG' => 'Glycine',
                //Histidine
                'CAU' => 'Histidine',
                'CAC' => 'Histidine',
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