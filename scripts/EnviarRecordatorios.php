<?php
declare(strict_types=1);

use App\Models\Pago;

require __DIR__ . "/../vendor/autoload.php";

/* Desactivamos el límite de tiempo, solo por si acaso */
set_time_limit(0);
date_default_timezone_set('America/Bogota');

// Se carga la configuracion del .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/..");
$dotenv->load();

$c = new \DI\Container(require __DIR__ . "/../config/ContainerBindings.php");
$app = \DI\Bridge\Slim\Bridge::create($c);

$pagosModel = $c->get(Pago::class);
$pagosVencidos = $pagosModel->getPagosVencidos();

// Con esto pretendo evitar el envío del mismo correo al usuario varias veces seguidas.
$toSend = array_filter($pagosVencidos, function ($pago) {
    return in_array((int) $pago['dias_vencimiento'], [-1, -15, -30, -60, -100, -150]);
});

foreach ($toSend as $userInfo) {
    echo "Enviar Correo a: ". $userInfo['email']. PHP_EOL;
}
