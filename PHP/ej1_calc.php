<?php
require_once __DIR__ . '/includes/calculadora.php';

<<<<<<< HEAD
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
=======
if (isset($_POST['num1']) && isset($_POST['num2'])) 
    {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    guardarLog("Calculadora Básica", "num1=$num1, num2=$num2");

    try 
        {
        $calc = new Calculadora($num1, $num2);
        echo "Suma: " . $calc->sumar() . "<br>";
        echo "Resta: " . $calc->restar() . "<br>";
        echo "Multiplicación: " . $calc->multiplicar() . "<br>";
        echo "División: " . $calc->dividir() . "<br>";
        } 
    catch (Exception $excepcion) 
        {
        echo "Error: " . $excepcion->getMessage();
        }
    }    
    else 
        {
        echo "Faltan datos.";
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
        }
}
?>