<?php
require_once __DIR__ . '/includes/calculadora.php';

function procesarCalculadoraBasica($n1, $n2) 
{
    try {
        $calc = new Calculadora($n1, $n2);
        return [
            'exito' => true,
            'suma' => $calc->sumar(),
            'resta' => $calc->restar(),
            'mult' => $calc->multiplicar(),
            'div' => $calc->dividir()
        ];
    } 
    catch (Exception $e) {
        return ['exito' => false, 'error' => $e->getMessage()];
        }
}
?>