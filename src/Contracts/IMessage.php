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

interface IMessage
{
    /**
     * @return string
     */
    public function getRecipient(): string;

    /**
     * @return string
     */
    public function getText(): string;

    /**
     * @return string|null
     */
    public function getFrom(): ?string;

    /**
     * @return int
     */
    public function getValidity(): int;

    /**
     * @param bool|null $requestDeliveryStatus
     *
     * @return bool
     */
    public function requestDeliveryStatus(?bool $requestDeliveryStatus = null): bool;
}
