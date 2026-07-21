<?php

declare (strict_types=1);

namespace App\Services;

use App\Config;
use App\DataObjects\NuevaCitaMsg;
use Psr\Log\LoggerInterface;
use UltraMsg\WhatsAppApi;

class MessageSenderService
{
    private string $metaEndpoint;
    private string $metaApiToken;
    private string $emailEndpoint;

    public function __construct(
        public readonly LoggerInterface $logger,
        public readonly WhatsAppApi $whatsapp,
        public readonly Config $config
    ) {
        $endpoint = $this->config->get('email.endpoint', null);
        $metaToken = $this->config->get('wp.meta_token', null);
        $metaEndpoint = $this->config->get('wp.meta_endpoint', null);

        if (!$endpoint) throw new \Exception("Email endpoint not loaded");
        if (!$metaToken) throw new \Exception("Meta token is not valid");
        if (!$metaEndpoint) throw new \Exception("Meta endpoint not loaded");


        $this->emailEndpoint = $endpoint;
        $this->metaApiToken  = $metaToken;
        $this->metaEndpoint  = $metaEndpoint;
    }

    /**
     * Envia un mensaje via WhatsApp.
     */
    public function sendMessage(string | int $to, string $message, int $priority = 3): self
    {
        if ($this->config->get('app.env') !== 'prod') {
            $to = "3209353216";
        }
        $this->whatsapp->sendChatMessage($to, $message, $priority);

        return $this;
    }

    /**
     * Realiza el envío de mensajes de WhatsApp utilizando el API de META
     * @param array $params Array con las variables utilizadas por la plantilla
     *          en el orden correspondiente.
     * @param array $components Componentes extra par el mensaje. Por ejemplo, el
     *          boton de copiar código en mensaje de recuperación.
     */
    public function sendWpMessage(
        string|int $to,
        string $template,
        array $params = [],
        array $components = []
    ): self {
        if ($this->config->get('app.env') !== 'prod') {
            $to = "3209353216";
        }

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->metaEndpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($this->buildWpTemplate($to, $template, $params, $components)),
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $this->metaApiToken,
                "Content-Type: application/json"
            ],
        ]);

        $response = curl_exec($curl);

        if ($this->config->get('app.env') !== 'prod') {
            $this->logger->info("Mensaje Whatsapp", json_decode($response, true));
        }

        return $this;
    }

    /** Pues eso, envia un mensaje por correo electrónico  */
    public function sendEmail(string $to, string $subject, string $body): self
    {
        if ($this->config->get('app.env') !== 'prod') {
            $to = "anjart24@gmail.com";
        }

        $data = [
            "to" => $to,
            "subject" => $subject,
            "body" => $body
        ];

        $ch = curl_init($this->emailEndpoint);

        // Configuración de cURL
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Accept: application/json"
        ]);

        curl_exec($ch);

        return $this;
    }

    public static function msgNewFidelizado(string $pageUrl): string
    {
        return <<<EOF
        ¡Bienvenido al Programa de Fidelización Asotrauma!🌟 \n
        No olvides registrar a tus beneficiarios desde nuestra página: $pageUrl. \n
        Si tu usuario fue creado *durante el proceso de pago* recuerda que tu usuario y contraseña son tu documento de identidad. \n
        Gracias por ser parte de nuestra familia y por tu continuo apoyo. ¡Estamos aquí para cuidarte! 🏥💙✌
        EOF;
    }

    public static function msgCertificasdoNoAtencion($correo): string
    {
        return <<<EOF
        Hola 👋, ¡Hemos recibido tu pago! \n
        En los próximos minutos te llegará un mensaje con el archivo de tu certificado a tu número de WhatsApp y al correo que tienes registrado ($correo). Recuerda revisar la carpeta de spam.
        EOF;
    }

    public static function msgCertificasdoNoAtencionError(int $orderId): string
    {
        return <<<EOF
        Alerta! Error al generar el Certificado de no atención \n
        Revisar. El id de la orden es: $orderId
        EOF;
    }

    public static function msgNuevaCita(NuevaCitaMsg $data): string
    {
        return <<<EOF
        *Solicitud de Citas*
        Tu cita ha sido *pre*-agendada correctamente con los siguientes datos:

        - *Fecha:* $data->fecha
        - *Hora:* $data->hora
        - *Paciente:* $data->documento | $data->nombre
        - *Especialidad:* $data->especialidad

        Por favor, espera la confirmación de tu cita por parte de nuestro personal. ¡Gracias por confiar en nosotros! 🏥💙✌
        EOF;
    }


    private function buildWpTemplate(
        string|int $to,
        string $template,
        array $params = [],
        array $components = []
    ): array {
        $variables = array_map(fn($value) => [
            "type" => "text", "text" => $value
        ], array_values($params));

        $bodyComponents = [
            [
                "type" => "body",
                "parameters" => $variables
            ]
        ];

        foreach ($components as $c) {
            $bodyComponents[] = $c;
        }

        return [
            "messaging_product" => "whatsapp",
            "to" => "57" . $to,
            "type" => "template",
            "template" => [
                "name" => $template,
                "language" => [ "code" => "es_CO" ],
                "components" => $bodyComponents            ]
        ];
    }
}
