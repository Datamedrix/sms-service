<?php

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
