<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

interface TidioLogger
{
    public function info(string $message, array $data = []): void;

    public function error(string $message, array $data = []): void;
}
