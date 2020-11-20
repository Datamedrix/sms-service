<?php
/**
 * ----------------------------------------------------------------------------
 * This code is part of an application or library developed by Datamedrix and
 * is subject to the provisions of your License Agreement with
 * Datamedrix GmbH.
 *
 * @copyright (c) 2020 Datamedrix GmbH
 * ----------------------------------------------------------------------------
 * @author        Christian Graf <c.graf@datamedrix.com>
 */

declare(strict_types=1);

namespace DMX\ShortMessageService\Contracts;

use Illuminate\Contracts\Support\Jsonable;

interface IGatewayResponse extends Jsonable, \JsonSerializable
{
    /**
     * @return string
     */
    public function getStatus(): string;

    /**
     * @return mixed|null
     */
    public function getData();

    /**
     * @return array|string[]
     */
    public function getMessages(): array;
}
