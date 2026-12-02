<?php
function procesarNumeros($limite) 
{
    $limite = (int)$limite;
    $ascendente = "";
    for ($i = 1; $i <= $limite; $i++) { $ascendente .= $i . " "; }
    
    $descendente = "";
    for ($i = $limite; $i >= 1; $i--) { $descendente .= $i . " "; }

    return 
    [
        'asc' => $ascendente,
        'desc' => $descendente
    ];
}
?>