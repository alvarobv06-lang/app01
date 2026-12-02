<?php
function procesarEdad($edad) 
{
    try {
        if (!is_numeric($edad)) {
            throw new Exception("Error: Debes introducir un número, no letras.");
        }
        $edad = (int)$edad;
        if ($edad < 0) {
            throw new Exception("Error: La edad no puede ser negativa.");
        }
        if ($edad > 130) {
            throw new Exception("Error: La edad no puede ser mayor a 130 años.");
        }
        
        if ($edad >= 18) {
            return ['exito' => true, 'mensaje' => "Eres mayor de edad.", 'mayor' => true];
        } else {
            return ['exito' => true, 'mensaje' => "Eres menor de edad.", 'mayor' => false];
        }
    } 
    catch (Exception $e) 
    {
        return ['exito' => false, 'error' => $e->getMessage()];
    }
}
?>