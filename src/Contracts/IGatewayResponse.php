<?php

declare(strict_types=1);

namespace DMX\ShortMessageService\Contracts;

use JsonSerializable;
use Illuminate\Contracts\Support\Jsonable;

interface IGatewayResponse extends Jsonable, JsonSerializable
{
    /**
     * @return string
     */
    public function getStatus(): string;

    /**
     * @return mixed|null
     */
    public function getData(): mixed;

    /**
     * @return array|string[]
     */
    public function getMessages(): array;
}
