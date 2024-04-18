<?php

declare(strict_types=1);

namespace DMX\ShortMessageService;

use Throwable;
use DMX\ShortMessageService\Models\SmsLog;
use DMX\ShortMessageService\Contracts\IGateway;
use DMX\ShortMessageService\Helpers\GatewayManager;
use DMX\ShortMessageService\Contracts\IDispatcher;

class Dispatcher implements IDispatcher
{
    /**
     * @var IGateway
     */
    private IGateway $gateway;

    /**
     * @var array
     */
    protected array $options = [];

    /**
     * Dispatcher constructor.
     *
     * @param IGateway $gateway
     * @param array    $options
     */
    public function __construct(IGateway $gateway, array $options = [])
    {
        $this->gateway = $gateway;
        $this->options = $options;
    }

    /**
     * @param string      $recipient
     * @param string      $text
     * @param string|null $from
     * @param int         $validity
     *
     * @return bool
     *
     * @throws Throwable Thrown when no sms log entry could be saved to the database.
     */
    public function send(string $recipient, string $text, ?string $from = null, int $validity = 24): bool
    {
        $sms = new SMS($recipient, $text, $from, $validity);
        $response = $this->gateway->send($sms);

        $log = new SmsLog([
            'gateway' => $this->gateway->getName(),
            'from' => $sms->getFrom(),
            'recipient' => $sms->getRecipient(),
            'text' => $sms->getText(),
            'status' => $response->getStatus(),
            'gateway_response' => $response->jsonSerialize(),
            'messages' => null,
        ]);
        $log->saveOrFail();

        return $response->getStatus() === GatewayManager::RESPONSE_STATUS_SENT;
    }
}
