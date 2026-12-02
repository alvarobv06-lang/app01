<?php
require_once __DIR__ . '/includes/calculadora.php';

function procesarCalculadoraCientifica($n1, $n2) 
{
    try {
        $calc = new CalculadoraCientifica($n1, $n2);
        return [
            'exito' => true,
            'suma' => $calc->sumar(),
            'resta' => $calc->restar(),
            'mult' => $calc->multiplicar(),
            'div' => $calc->dividir(),
            'pot' => $calc->potencia(),
            'raiz' => $calc->raiz()
        ];
    }
    catch (Exception $e) 
        {
        return ['exito' => false, 'error' => $e->getMessage()];
    }
}
?>