<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

/** @var \Webtolk\Component\Wtllms\Administrator\View\Main\HtmlView $this */
\defined('_JEXEC') or die;

?>
<div class="container-fluid">
    <div class="row g-4">
        <div class="col-12">
            <form action="<?php echo Route::_('index.php?option=com_wtllms&task=main.generate'); ?>"
                  method="post">
                <button type="submit"
                        class="btn btn-success text-start d-flex align-items-center gap-3 py-3 px-4"
                        <?php echo $this->canGenerate ? '' : 'disabled'; ?>>
                    <span class="icon-refresh fs-2" aria-hidden="true"></span>
                    <span class="d-flex flex-column">
                        <span><?php echo Text::_('COM_WTLLMS_MAIN_GENERATE_TITLE'); ?></span>
                        <small><?php echo Text::_('COM_WTLLMS_MAIN_GENERATE_SUBTITLE'); ?></small>
                    </span>
                </button>
                <?php echo HTMLHelper::_('form.token'); ?>
            </form>
        </div>
        <div class="col-12">
            <div class="row g-4 align-items-stretch">
                <?php foreach ($this->files as $file) : ?>
                    <div class="col-12 col-md-4">
                        <?php if ($file['is_ready']) : ?>
                            <a class="card rounded-0 shadow-sm h-100 text-reset text-decoration-none"
                               href="<?php echo $this->escape((string) $file['url']); ?>"
                               target="_blank"
                               rel="noopener noreferrer">
                        <?php else : ?>
                            <div class="card rounded-0 shadow-sm h-100<?php echo $file['note_label'] !== '' ? ' opacity-50' : ''; ?>">
                        <?php endif; ?>
                                <div class="card-body d-flex flex-column gap-3 p-4">
                                <span class="<?php echo $file['title'] === 'llms.json' ? 'icon-code' : 'icon-file-alt'; ?> fs-2" aria-hidden="true"></span>
                                <span class="h4 mb-0"><?php echo $this->escape((string) $file['title']); ?></span>
                                <?php if ($file['note_label'] !== '') : ?>
                                    <p class="small text-muted mb-0 mt-auto">
                                        <?php echo $this->escape((string) $file['note_label']); ?>
                                    </p>
                                <?php else : ?>
                                    <span class="small text-muted"><?php echo Text::_('COM_WTLLMS_MAIN_OPEN_FILE'); ?></span>
                                    <div class="d-flex flex-wrap gap-2 mt-auto">
                                        <span class="badge text-bg-light"><?php echo $this->escape((string) $file['generated_label']); ?></span>
                                        <span class="badge text-bg-light"><?php echo $this->escape((string) $file['size_label']); ?></span>
                                        <?php if ($file['status_label'] !== '') : ?>
                                            <span class="badge <?php echo $file['status'] === 'unreadable' ? 'text-bg-danger' : 'text-bg-secondary'; ?>">
                                                <?php echo $this->escape((string) $file['status_label']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($file['is_ready']) : ?>
                                    <span class="fw-semibold mt-auto">
                                        <span class="icon-eye me-1" aria-hidden="true"></span><?php echo Text::_('COM_WTLLMS_TOOLBAR_PREVIEW'); ?>
                                    </span>
                                <?php endif; ?>
                                </div>
                        <?php if ($file['is_ready']) : ?>
                            </a>
                        <?php else : ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if ($this->agentPrompt !== '') : ?>
            <div class="col-12">
                <details class="border p-3 overflow-auto" style="max-height: min(70vh, 38rem);">
                    <summary class="fw-semibold">
                        <?php echo Text::_('COM_WTLLMS_MAIN_AGENT_PROMPT_SUMMARY'); ?>
                    </summary>
                    <p class="small text-muted mt-3 mb-3">
                        <?php echo Text::_('COM_WTLLMS_MAIN_AGENT_PROMPT_HINT'); ?>
                    </p>
                    <div class="d-flex justify-content-end mb-2">
                        <button type="button"
                                class="btn btn-sm btn-outline-primary"
                                data-wtllms-copy-prompt
                                data-copy-target="wtllms-agent-prompt"
                                data-copy-done-label="<?php echo $this->escape(Text::_('COM_WTLLMS_MAIN_AGENT_PROMPT_COPIED')); ?>"
                                data-copy-failed-label="<?php echo $this->escape(Text::_('COM_WTLLMS_MAIN_AGENT_PROMPT_COPY_FAILED')); ?>">
                            <span class="icon-copy me-1" aria-hidden="true"></span>
                            <span data-copy-label><?php echo Text::_('COM_WTLLMS_MAIN_AGENT_PROMPT_COPY'); ?></span>
                        </button>
                    </div>
                    <pre id="wtllms-agent-prompt" class="border bg-body-tertiary p-3 mb-2 text-break" style="white-space: pre-wrap;"><?php echo $this->escape($this->agentPrompt); ?></pre>
                    <div class="d-flex justify-content-end">
                        <button type="button"
                                class="btn btn-sm btn-outline-primary"
                                data-wtllms-copy-prompt
                                data-copy-target="wtllms-agent-prompt"
                                data-copy-done-label="<?php echo $this->escape(Text::_('COM_WTLLMS_MAIN_AGENT_PROMPT_COPIED')); ?>"
                                data-copy-failed-label="<?php echo $this->escape(Text::_('COM_WTLLMS_MAIN_AGENT_PROMPT_COPY_FAILED')); ?>">
                            <span class="icon-copy me-1" aria-hidden="true"></span>
                            <span data-copy-label><?php echo Text::_('COM_WTLLMS_MAIN_AGENT_PROMPT_COPY'); ?></span>
                        </button>
                    </div>
                </details>
            </div>
        <?php endif; ?>
    </div>
    <p class="small text-muted mt-4 mb-0">
        <?php echo Text::_('COM_WTLLMS_MAIN_NOTE'); ?>
    </p>
</div>
