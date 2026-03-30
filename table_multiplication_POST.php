<?php
$nombre = $_POST["nombre"];
echo "<h1>Table de multiplication de $nombre</h1>";
for ($i = 1; $i <= 10; $i +=1) {
    $resultat = $nombre * $i;
    echo "$nombre x $i = $resultat <br>";  
}   
?>