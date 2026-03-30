<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exo5</title>
</head>
<body>
    <?php
        $nombre1 = $_GET['nombre1'];
        $nombre2 = $_GET['nombre2'];
        $op=$_GET['op'];

        if ($op == "somme") {
            $resultat = $nombre1 + $nombre2;
            echo "<H1>Addition de 2 nombres</H1>";
            echo "$nombre1 + $nombre2 = $resultat";
        };
        if ($op == "soustraction") {
            $resultat = $nombre1 - $nombre2;
            echo "<H1>Soustraction de 2 nombres</H1>";
            echo " $nombre1 - $nombre2 = $resultat";
        };
        if ($op == "multiplication") {
            $resultat = $nombre1 * $nombre2;
            echo "$nombre1 x $nombre2 = $resultat";
        };
        if ($op == "division") {
            $resultat = $nombre1 / $nombre2;
            echo "$nombre1 /$nombre2 =$resultat";
        };
    ?>      
</body>