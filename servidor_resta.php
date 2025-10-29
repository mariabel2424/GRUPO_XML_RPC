<?php
require __DIR__ . '/vendor/autoload.php';

use PhpXmlRpc\Server;
use PhpXmlRpc\Response;
use PhpXmlRpc\Value;

// Función de resta
function restar($params)
{
    $a = $params->getParam(0)->scalarval();
    $b = $params->getParam(1)->scalarval();
    $resultado = $a - $b;
    return new Response(new Value($resultado, "int"));
}

// Crear el servidor con la función registrada
$servidor = new Server([
    "restar" => [
        "function" => "restar"
    ]
]);

// Limpiar buffers antes de enviar XML
ob_clean();

// Ejecutar el servicio
$servidor->service();
