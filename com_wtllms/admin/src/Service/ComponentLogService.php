<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Service;

use Joomla\CMS\Log\Log;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Component Log service.
 *
 * @since  1.0.0
 */
final class ComponentLogService
{
    /**
     * The component log category.
     *
     * @var    string
     * @since  1.0.0
     */
    private const CATEGORY = 'com_wtllms';

    /**
     * The configured.
     *
     * @var    bool
     * @since  1.0.0
     */
    private static bool $configured = false;

    /**
     * Info.
     *
     * @param   string  $message           The log message.
     * @param   array   $context           The operation context.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function info(string $message, array $context = []): void
    {
        $this->write($message, Log::INFO, $context);
    }

    /**
     * Warning.
     *
     * @param   string  $message           The log message.
     * @param   array   $context           The operation context.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function warning(string $message, array $context = []): void
    {
        $this->write($message, Log::WARNING, $context);
    }

    /**
     * Error.
     *
     * @param   string  $message           The log message.
     * @param   array   $context           The operation context.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function error(string $message, array $context = []): void
    {
        $this->write($message, Log::ERROR, $context);
    }

    /**
     * Write.
     *
     * @param   string   $message           The log message.
     * @param   integer  $priority          The log priority.
     * @param   array    $context           The operation context.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function write(string $message, int $priority, array $context): void
    {
        $this->configure();

        if ($context !== []) {
            $encoded = json_encode($context, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            $message .= ' ' . (is_string($encoded) ? $encoded : '');
        }

        Log::add($message, $priority, self::CATEGORY);
    }

    /**
     * Configure.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function configure(): void
    {
        if (self::$configured) {
            return;
        }

        Log::addLogger(
            [
                'text_file'         => 'com_wtllms.php',
                'text_entry_format' => '{DATETIME} {PRIORITY} {MESSAGE}',
            ],
            Log::ALL,
            [self::CATEGORY]
        );

        self::$configured = true;
    }
}
