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

/** @var \Webtolk\Component\Wtllms\Administrator\View\Llmstxt\HtmlView $this */
\defined('_JEXEC') or die;

$status = $this->fileStatus ?? [];
?>
<div class="alert alert-info wtllms-view-info" role="note">
    <h2 class="h5"><?php echo Text::_('COM_WTLLMS_VIEWINFO_LLMS_TXT_TITLE'); ?></h2>
    <p><?php echo Text::_('COM_WTLLMS_VIEWINFO_LLMS_TXT_DESC'); ?></p>
</div>

<?php if ($status !== []) : ?>
    <?php
    $state      = $status['state'] ?? 'missing';
    $alertClass = match ($state) {
        'ok'         => 'alert-success',
        'stale'      => 'alert-warning',
        'unreadable' => 'alert-danger',
        default      => 'alert-info',
    };
    $messageKey = match ($state) {
        'ok'         => 'COM_WTLLMS_ROOT_FILE_STATUS_IN_SYNC',
        'stale'      => 'COM_WTLLMS_ROOT_FILE_STATUS_DIFFERENT',
        'unreadable' => 'COM_WTLLMS_ROOT_FILE_STATUS_UNREADABLE',
        default      => 'COM_WTLLMS_ROOT_FILE_STATUS_MISSING',
    };
    ?>
    <div class="alert <?php echo $alertClass; ?>" role="status">
        <span class="icon-info-circle" aria-hidden="true"></span>
        <?php echo Text::sprintf(
            $messageKey,
            $this->escape((string) ($status['path'] ?? '')),
            (int) ($status['database_bytes'] ?? 0),
            (int) ($status['file_bytes'] ?? 0)
        ); ?>
    </div>
<?php endif; ?>

<form action="<?php echo Route::_('index.php?option=com_wtllms&view=llmstxt&id=' . (int) $this->item->id); ?>"
      method="post"
      name="adminForm"
      id="adminForm"
      class="form-validate">
    <?php $fieldset = $this->form->getFieldsets()['llms_txt'] ?? null; ?>
    <?php if ($fieldset !== null) : ?>
        <fieldset class="options-form">
            <legend><?php echo $this->escape(Text::_($fieldset->label)); ?></legend>
            <?php foreach ($this->form->getFieldset('llms_txt') as $field) : ?>
                <?php echo $field->renderField(); ?>
            <?php endforeach; ?>
        </fieldset>
    <?php endif; ?>
    <input type="hidden" name="jform[id]" value="1">
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>