<?php
<<<<<<< HEAD
function procesarEdad($edad) 
{
    try {
        if (!is_numeric($edad)) {
=======
require_once __DIR__ . '/includes/calculadora.php';

if (isset($_POST['edad'])) 
    {
    $edad = $_POST['edad'];
    guardarLog("Cálculo de Edad", "edad=$edad");

    try 
        {
        if (!is_numeric($edad)) 
            {
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
            throw new Exception("Error: Debes introducir un número, no letras.");
        }
        $edad = (int)$edad;
        if ($edad < 0) {
            throw new Exception("Error: La edad no puede ser negativa.");
        }
        if ($edad > 130) {
            throw new Exception("Error: La edad no puede ser mayor a 130 años.");
<<<<<<< HEAD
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
=======
            }
        if ($edad >= 18) 
            {
            echo "Eres mayor de edad.";
            }
            else 
                {
                echo "Eres menor de edad.";
                }
        } 
        catch (Exception $excepcion) 
            {
            echo $excepcion->getMessage();
            }
    } 
else 
    {
    echo "Introduce datos por favor.";
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
    }
}
?>