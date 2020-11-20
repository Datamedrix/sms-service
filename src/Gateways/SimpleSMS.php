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

use Illuminate\Support\Str;
use GuzzleHttp\Client as HttpClient;
use DMX\ShortMessageService\GatewayResponse;
use DMX\ShortMessageService\Contracts\IMessage;
use DMX\ShortMessageService\Helpers\GatewayManager;
use DMX\ShortMessageService\Contracts\IGatewayResponse;

class SimpleSMS extends AbstractGateway
{
    /**
     * {@inheritdoc}
     */
    protected string $name = 'SimpleSMS';

    /**
     * {@inheritdoc}
     */
    public function send(IMessage $sms): IGatewayResponse
    {
        if (empty($this->config)
            || empty($this->config['api'])
            || empty($this->config['api']['uri'])
            || empty($this->config['api']['api_id'])
            || empty($this->config['api']['user'])
        ) {
            // $this->error('No configuration found for sms gateway "simplesms"!');
            throw new \RuntimeException('Unable to send the designated sms! Missing some essential configuration settings.');
        }

        $apiUri = $this->config['api']['uri'];
        $apiId = $this->config['api']['api_id'];
        $user = $this->config['api']['user'];
        $pwd = $this->config['api']['password'] ?? null;

        $from = $sms->getFrom();
        if (!empty($from)) {
            $from = $this->parseFromLabel($from);
        }

        $queryOptions = [
            'api_id' => $apiId,
            'api_user' => $user,
            'api_pwd' => $pwd,
            'from' => $from,
            'to' => $this->parseRecipient($sms->getRecipient()),
            'text' => $sms->getText(),
            'valid' => $sms->getValidity(),
            'delivery_ack' => $sms->requestDeliveryStatus(),
        ];

        $httpClient = new HttpClient([
            'base_url' => $apiUri,
            'protocols' => ['https'],
            'allow_redirects' => false,
        ]);

        try {
            $response = $httpClient->get(
                $apiUri,
                [
                    'query' => $queryOptions,
                ]
            );

            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->isReadable() ? trim($response->getBody()->getContents()) : null;
            switch ($statusCode) {
                case 200:
                case 201:
                case 202:
                case 204:
                    if (!empty($body)) {
                        if (Str::contains($body, 'ERROR:')) {
                            return new GatewayResponse(GatewayManager::RESPONSE_STATUS_FAILED, $body);
                        }

                        if (Str::contains($body, 'SUCCESS:')) {
                            return new GatewayResponse(GatewayManager::RESPONSE_STATUS_SENT, $body);
                        }
                    }

                    return new GatewayResponse(GatewayManager::RESPONSE_STATUS_SENT, $body);
                    break;
                case 500:
                    return new GatewayResponse(GatewayManager::RESPONSE_STATUS_FAILED, $body, ['An "Internal Server Error" has occurred on the sms gateway!']);
                case 503:
                case 504:
                    return new GatewayResponse(GatewayManager::RESPONSE_STATUS_FAILED, $body, ['The sms gateway could not be reached!']);
                    break;
                default:
                    return new GatewayResponse(
                        GatewayManager::RESPONSE_STATUS_UNKNOWN,
                        $body,
                        [
                            'Unable to determine the response status',
                            'Response status code ' . (string) $statusCode,
                        ]
                    );
                    break;
            }
        } catch (\Exception $exception) {
            return new GatewayResponse(
                GatewayManager::RESPONSE_STATUS_ERROR,
                null,
                [
                    'An unknown error has occurred!',
                    'Exception code ' . $exception->getCode(),
                    $exception->getMessage(),
                ]
            );
        }
    }
}
