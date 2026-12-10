<?php

/*
Creare una pagina in PHP che simuli l'andamento dei tuoi risparmi mese per mese, mostrando ad ogni passaggio quanto sei riuscito a mettere da parte
nel singolo mese e il totale accumulato fino a quel momento. Al termine dei 6 mesi, il programma dovrà dirti se sei riuscito a raggiungere il tuo obiettivo,
indicando quanti soldi ti avanzano oppure quanti te ne mancano ancora.
*/

$mese = [10, 20, 30, 40, 50, 58];
$obiettivo = 89;
$totale = 0;

for($i = 0; $i < count($mese); $i++){
    $totale += $mese[$i];
    echo "Nel mese " . ($i + 1) . " hai raggiunto " . $mese[$i] . " Euro<br>";
    echo "Totale nel mese: " . $totale . "<br><br>";
}

if($totale >= $obiettivo){
    echo "Obiettivo Raggiunto. Ti sono rimasti " . ($totale - $obiettivo) . " Euro";
}else{
    echo "Non hai raggiunto l'obiettico, ti mancano " . ($obiettivo - $totale) . " Euro";
}