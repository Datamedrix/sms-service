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

namespace DMX\ShortMessageService\Console\Commands;

use Illuminate\Console\Command;
use DMX\ShortMessageService\Dispatcher;
use Symfony\Component\Console\Output\OutputInterface;
use Illuminate\Contracts\Config\Repository as ConfigRepository;

class SendCommand extends Command
{
    /**
     * {@inheritdoc}
     */
    protected $signature = 'sms:send
        {to}
        {text}
    ';

    /**
     * {@inheritdoc}
     */
    protected $description = null;

    /**
     * @var Dispatcher
     */
    private Dispatcher $dispatcher;

    /**
     * @var ConfigRepository
     */
    private ConfigRepository $config;

    /**
     * SendCommand constructor.
     *
     * {@inheritdoc}
     *
     * @param Dispatcher $dispatcher
     */
    public function __construct(Dispatcher $dispatcher, ConfigRepository $config)
    {
        parent::__construct();

        $this->dispatcher = $dispatcher;
        $this->config = $config;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $to = $this->argument('to');
        $text = $this->argument('text');

        if (empty($to)) {
            $this->error('Missing phone number of the participant.');

            return 1;
        }
        $to = preg_replace(
            '/[^0-9]+/',
            '',
            trim($to)
        );

        if (empty($text)) {
            $this->error('Missing message text.');

            return 1;
        }

        try {
            $sent = $this->dispatcher->send($to, $text, $this->config->get('sms-service.options.from', null));
            if (!$sent) {
                $this->error('Your sms was unable to send correctly. Please look into the sms log table for more information.');

                return 1;
            }

            $this->comment('To: ' . $to, OutputInterface::VERBOSITY_DEBUG);
            $this->comment('Text: ' . $text, OutputInterface::VERBOSITY_DEBUG);
            $this->info('SMS sent successfully!');
        } catch (\Throwable $throwable) {
            $this->error($throwable->getCode());
            $this->error($throwable->getMessage());

            return 2;
        }

        return 0;
    }
}
