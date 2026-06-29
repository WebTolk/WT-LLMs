<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

?>
<div class="container-fluid">
    <div class="row g-4">
        <div class="col-12">
            <form action="<?php echo Route::_('index.php?option=com_wtllms&task=main.generate'); ?>"
                  method="post">
                <button type="submit"
                        class="btn btn-success w-100 text-start d-flex align-items-center gap-3 py-3 px-4"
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
                    <div class="col-12 col-md">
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
    </div>
    <p class="small text-muted mt-4 mb-0">
        <?php echo Text::_('COM_WTLLMS_MAIN_NOTE'); ?>
    </p>
</div>
