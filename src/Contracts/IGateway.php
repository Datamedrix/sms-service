<?php

declare(strict_types=1);

namespace DMX\ShortMessageService\Contracts;

interface IGateway
{
    /**
     * @return string
     */
    public function getName(): string;

    /**
     * @param IMessage $sms
     *
     * @return IGatewayResponse
     */
    public function send(IMessage $sms): IGatewayResponse;
}
