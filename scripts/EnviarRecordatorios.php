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
$messageTemplates = $c->get(App\MessageTemplates::class);
$messageSender = $c->get(App\Services\MessageSenderService::class);

// Con esto pretendo evitar el envío del mismo correo al usuario varias veces seguidas.
$toSend = array_filter(
    $pagosModel->getPagosVencidos(),
    fn($pago) => in_array((int) $pago['dias_vencimiento'], [-15, -30, -45])
);

foreach ($toSend as $userInfo) {
    $HMTL = $messageTemplates->getTemplate('fidelizacion-vencido.html.php', $userInfo);
    $TXT = $messageTemplates->getTemplate('fidelizacion-vencido.txt.php', $userInfo);
    $nombre = trim($userInfo['usuario_nombre'] . ' ' . $userInfo['usuario_apellido']);

    $messageSender
        ->sendWpMessage($userInfo['telefono'], 'fidelizacion_recordar_vencimiento ', [$nombre])
        ->sendEmail($userInfo['email'], 'Recordatorio de vencimiento | Fidelización', $HMTL)
    ;

    echo "Enviando Correo y WhatsApp a: $userInfo[email], $userInfo[telefono]". PHP_EOL;
}
