<?php
require_once __DIR__ . '/includes/calculadora.php';

<<<<<<< HEAD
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
=======
if (isset($_POST['num1']) && isset($_POST['num2'])) 
    {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    guardarLog("Calculadora Científica", "num1=$num1, num2=$num2");

    try 
        {
        $calc = new CalculadoraCientifica($num1, $num2);
        echo "Suma: " . $calc->sumar() . "<br>";
        echo "Resta: " . $calc->restar() . "<br>";
        echo "Multiplicación: " . $calc->multiplicar() . "<br>";
        echo "División: " . $calc->dividir() . "<br>";
        echo "Potencia (n1^n2): " . $calc->potencia() . "<br>";
        echo "Raíz cuadrada de n1: " . $calc->raiz() . "<br>";
        } 
    catch (Exception $excepcion) 
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
        {
        return ['exito' => false, 'error' => $e->getMessage()];
    }
}
?>