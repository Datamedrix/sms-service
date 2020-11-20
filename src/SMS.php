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

namespace DMX\ShortMessageService;

use DMX\ShortMessageService\Contracts\IMessage;

class SMS implements IMessage, \JsonSerializable
{
    /**
     * @var string
     */
    protected string $recipient;

    /**
     * @var string
     */
    protected string $text;

    /**
     * @var string|null
     */
    protected ?string $from = null;

    /**
     * @var int
     */
    protected int $validity = 24;

    /**
     * @var bool
     */
    protected bool $requestDeliveryStatus = true;

    /**
     * SMS constructor.
     *
     * @param string      $recipient
     * @param string      $text
     * @param string|null $from
     * @param int         $validity
     */
    public function __construct(string $recipient, string $text, ?string $from = null, int $validity = 24)
    {
        $this->recipient = trim($recipient);
        $this->text = str_replace('\n', "\n", trim($text));
        $this->from = !empty($from) ? trim($from) : null;
        $this->validity = $validity ? $validity : 24;
    }

    /**
     * {@inheritdoc}
     */
    public function getRecipient(): string
    {
        return $this->recipient;
    }

    /**
     * {@inheritdoc}
     */
    public function getText(): string
    {
        return $this->text;
    }

    /**
     * {@inheritdoc}
     */
    public function getFrom(): ?string
    {
        return $this->from;
    }

    /**
     * {@inheritdoc}
     */
    public function getValidity(): int
    {
        return $this->validity;
    }

    /**
     * {@inheritdoc}
     */
    public function requestDeliveryStatus(?bool $requestDeliveryStatus = null): bool
    {
        if ($requestDeliveryStatus !== null) {
            $this->requestDeliveryStatus = $requestDeliveryStatus;
        }

        return $this->requestDeliveryStatus;
    }

    /**
     * {@inheritdoc}
     */
    public function jsonSerialize()
    {
        return [
            'from' => $this->getFrom(),
            'recipient' => $this->getRecipient(),
            'text' => $this->getText(),
            'validity' => $this->getValidity(),
            'options' => [
                'requestDeliveryStatus' => $this->requestDeliveryStatus(),
            ],
        ];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return "to={$this->getRecipient()} / text={$this->getText()}";
    }
}
