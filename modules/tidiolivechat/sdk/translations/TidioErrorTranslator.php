<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

interface TidioErrorTranslator
{
    public function translate(string $errorCode): string;
}
