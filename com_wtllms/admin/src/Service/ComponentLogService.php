<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Service;

defined('_JEXEC') or die;

use Joomla\CMS\Log\Log;

final class ComponentLogService
{
    private const CATEGORY = 'com_wtllms';

    private static bool $configured = false;

    public function info(string $message, array $context = []): void
    {
        $this->write($message, Log::INFO, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->write($message, Log::WARNING, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->write($message, Log::ERROR, $context);
    }

    private function write(string $message, int $priority, array $context): void
    {
        $this->configure();

        if ($context !== []) {
            $encoded = json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            $message .= ' ' . (is_string($encoded) ? $encoded : '');
        }

        Log::add($message, $priority, self::CATEGORY);
    }

    private function configure(): void
    {
        if (self::$configured) {
            return;
        }

        Log::addLogger(
            [
                'text_file' => 'com_wtllms.php',
                'text_entry_format' => '{DATETIME} {PRIORITY} {MESSAGE}',
            ],
            Log::ALL,
            [self::CATEGORY]
        );

        self::$configured = true;
    }
}
