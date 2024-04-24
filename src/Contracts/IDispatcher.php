<?php

declare(strict_types=1);

namespace DMX\ShortMessageService\Contracts;

interface IDispatcher
{
    public function send(string $recipient, string $text, ?string $from = null, int $validity = 24): bool;
}
