<?php

declare(strict_types=1);

namespace App;

class MessageTemplates
{
    public function __construct(
        public readonly Views $views,
    ) {
        $messageFolder = $this->views->getTemplatePath() . 'messages/';
        $this->views->setTemplatePath($messageFolder);
    }

    public function getTemplate(string $templateName, array $data = []): string
    {
        return $this->views->fetch($templateName, $data);
    }
}
