<?php
$nombres = [3, 2, 5]; 

foreach ($nombres as $nombres) {
    echo "<h3>Table de multiplication de $nombres</h3>";
    
    for ($i = 1; $i <= 10; $i +=1) {
    $resultat = $nombres * $i;
    echo "$nombres x $i = $resultat <br>";  
    }   
}
?>