<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Service;

use Joomla\CMS\Date\Date;
use Joomla\CMS\Event\GenericEvent;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;
use RuntimeException;
use Webtolk\Component\Wtllms\Administrator\Table\LlmstxtTable;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Generation service.
 *
 * @since  1.0.0
 */
final class GenerationService
{
    /**
     * Initialise the object.
     *
     * @param   DatabaseInterface     $db                The database driver.
     * @param   ?ComponentLogService  $logger            The logger.
     *
     * @since   1.0.0
     */
    public function __construct(
        private readonly DatabaseInterface $db,
        private readonly ?ComponentLogService $logger = null
    ) {
    }

    /**
     * Generate.
     *
     * @param   integer  $id                The record identifier.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function generate(int $id = 1): array
    {
        $table = new LlmstxtTable($this->db, Factory::getApplication()->getDispatcher());

        if (!$table->load($id)) {
            throw new RuntimeException(Text::_('COM_WTLLMS_ERROR_LLMSTXT_NOT_FOUND'), 404);
        }

        $logger           = $this->logger ?? new ComponentLogService();
        $publicUrlService = new PublicUrlService();
        $txtBuilder       = new TxtBuilderService($this->db, $publicUrlService);
        $jsonBuilder      = new JsonBuilderService($this->db, $logger, $publicUrlService);

        $llmsTxtPath  = JPATH_ROOT . '/llms.txt';
        $llmsJsonPath = JPATH_ROOT . '/llms.json';

        $this->writeTextFile($llmsTxtPath, $txtBuilder->buildLlmsTxt($table));
        $this->writeTextFile($llmsJsonPath, $jsonBuilder->encode($jsonBuilder->buildDocument($table)));

        $table->last_generated_at = (new Date())->toSql();

        if (!$table->store()) {
            throw new RuntimeException($table->getError() ?: Text::_('JLIB_DATABASE_ERROR_STORE_FAILED'), 500);
        }

        $publicUrls = $publicUrlService->buildGeneratedFilesUrls();
        $logger->info(Text::_('COM_WTLLMS_LOG_REST_LLMS_TXT_GENERATED'), $publicUrls);

        Factory::getApplication()->getDispatcher()->dispatch(
            'onWtllmsAfterGenerateJson',
            new GenericEvent('onWtllmsAfterGenerateJson', ['context' => 'com_wtllms.llmsjson', 'llmstxt' => $table, 'result' => $publicUrls])
        );

        return $publicUrls;
    }

    /**
     * Write Text File.
     *
     * @param   string  $path              The target path.
     * @param   string  $content           The content.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function writeTextFile(string $path, string $content): void
    {
        if (file_put_contents($path, $content) === false) {
            throw new RuntimeException(Text::sprintf('COM_WTLLMS_ERROR_WRITE_FILE_FAILED', $path), 500);
        }
    }
}
