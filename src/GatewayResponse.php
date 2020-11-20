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

use DMX\ShortMessageService\Helpers\GatewayManager;
use DMX\ShortMessageService\Contracts\IGatewayResponse;

class GatewayResponse implements IGatewayResponse
{
    /**
     * @var string
     */
    protected string $status = GatewayManager::RESPONSE_STATUS_UNKNOWN;

    /**
     * @var mixed|null
     */
    protected $data = null;

    /**
     * @var array|string[]
     */
    protected array $messages = [];

    /**
     * GatewayResponse constructor.
     *
     * @param string     $status
     * @param mixed|null $data
     * @param array      $messages
     */
    public function __construct(string $status, $data = null, array $messages = [])
    {
        $this->status = $status;
        $this->data = $data;
        $this->messages = $messages;
    }

    /**
     * {@inheritdoc}
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * {@inheritdoc}
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * {@inheritdoc}
     */
    public function getMessages(): array
    {
        return $this->messages;
    }

    /**
     * {@inheritdoc}
     */
    public function jsonSerialize()
    {
        return [
            'status' => $this->getStatus(),
            'data' => $this->getData(),
            'messages' => $this->getMessages(),
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function toJson($options = 0)
    {
        return json_encode($this->jsonSerialize(), $options);
    }
}
