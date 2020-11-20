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

namespace DMX\ShortMessageService\Gateways;

use DMX\ShortMessageService\Contracts\IGateway;
use DMX\ShortMessageService\Contracts\IMessage;
use DMX\ShortMessageService\Helpers\GatewayManager;
use DMX\ShortMessageService\Contracts\IGatewayResponse;

abstract class AbstractGateway implements IGateway
{
    /**
     * @var string
     */
    protected string $name = '';

    /**
     * @var array
     */
    protected array $config = [];

    /**
     * @var array
     */
    protected array $options = [];

    /**
     * AbstractGateway constructor.
     *
     * @param array|null $config
     * @param array      $options
     */
    public function __construct(array $config = [], array $options = [])
    {
        $this->setConfig($config);
        $this->setOptions($options);
    }

    /**
     * {@inheritdoc}
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param array $config
     *
     * @return $this
     */
    protected function setConfig(array $config): self
    {
        $this->config = array_merge(GatewayManager::getDefaultConfig(), $config);

        return $this;
    }

    /**
     * @param array $options
     *
     * @return $this
     */
    protected function setOptions(array $options): self
    {
        $this->options = $options;

        return $this;
    }

    /**
     * @param string $recipient
     *
     * @return string
     */
    protected function parseRecipient(string $recipient): string
    {
        return (string) preg_replace(
            '/[^0-9]+/',
            '',
            trim($recipient)
        );
    }

    /**
     * @param string $from
     *
     * @return string
     */
    protected function parseFromLabel(string $from): string
    {
        $from = (string) preg_replace(
            '/[^a-zA-Z0-9]+/',
            '',
            trim($from)
        );

        if (strlen($from) > 11) {
            return substr($from, 0, 11);
        }

        return $from;
    }

    /**
     * {@inheritdoc}
     */
    abstract public function send(IMessage $sms): IGatewayResponse;
}
