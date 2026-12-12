<?php
<<<<<<< HEAD
function procesarNumeros($limite) 
{
    $limite = (int)$limite;
=======
require_once __DIR__ . '/includes/calculadora.php';

if (isset($_POST['limite'])) 
    {
    $limite = (int)$_POST['limite'];
    guardarLog("Lista de Números", "limite=$limite");
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
    $ascendente = "";
    for ($i = 1; $i <= $limite; $i++) 
        { 
        $ascendente .= $i . " "; 
        }
    $descendente = "";
<<<<<<< HEAD
    for ($i = $limite; $i >= 1; $i--) { $descendente .= $i . " "; }

    return [
        'asc' => $ascendente,
        'desc' => $descendente
    ];
}
=======
    for ($i = $limite; $i >= 1; $i--) 
        { 
        $descendente .= $i . " "; 
        }
    echo "<strong>Ascendente:</strong> " . $ascendente . "<br>";
    echo "<strong>Descendente:</strong> " . $descendente . "<br>";
    } 
    else 
        {
        echo "Faltan datos.";
        }
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
?>