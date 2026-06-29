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

HTMLHelper::_('behavior.formvalidator');
HTMLHelper::_('behavior.keepalive');

$renderStatus = function (string $fieldsetName): void {
    $status = match ($fieldsetName) {
        'llms_txt' => $this->llmsTxtFileStatus,
        'llms_full_txt' => $this->llmsFullTxtFileStatus,
        default => [],
    };

    if ($status === []) {
        return;
    }

    $state = $status['state'] ?? 'missing';
    $alertClass = match ($state) {
        'in_sync' => 'alert-success',
        'different' => 'alert-warning',
        'unreadable' => 'alert-danger',
        default => 'alert-info',
    };
    $messageKey = match ($state) {
        'in_sync' => 'COM_WTLLMS_ROOT_FILE_STATUS_IN_SYNC',
        'different' => 'COM_WTLLMS_ROOT_FILE_STATUS_DIFFERENT',
        'unreadable' => 'COM_WTLLMS_ROOT_FILE_STATUS_UNREADABLE',
        default => 'COM_WTLLMS_ROOT_FILE_STATUS_MISSING',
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
    <?php
};

$renderFieldset = function (string $fieldsetName) use ($renderStatus): void {
    $fieldset = $this->form->getFieldsets()[$fieldsetName] ?? null;

    if ($fieldset === null) {
        return;
    }
    ?>
    <fieldset class="options-form">
        <legend><?php echo $this->escape(Text::_($fieldset->label)); ?></legend>
        <?php $renderStatus($fieldsetName); ?>
        <?php foreach ($this->form->getFieldset($fieldsetName) as $field) : ?>
            <?php echo $field->renderField(); ?>
        <?php endforeach; ?>
    </fieldset>
    <?php
};

$viewInfo = [
    'llmstxt' => [
        'COM_WTLLMS_VIEWINFO_LLMS_TXT_TITLE',
        'COM_WTLLMS_VIEWINFO_LLMS_TXT_DESC',
    ],
    'llmsfull' => [
        'COM_WTLLMS_VIEWINFO_LLMS_FULL_TITLE',
        'COM_WTLLMS_VIEWINFO_LLMS_FULL_DESC',
    ],
    'llmsjson' => [
        'COM_WTLLMS_VIEWINFO_LLMS_JSON_TITLE',
        'COM_WTLLMS_VIEWINFO_LLMS_JSON_DESC',
    ],
][$this->activeView] ?? null;
?>
<?php if ($viewInfo !== null) : ?>
    <div class="alert alert-info wtllms-view-info" role="note">
        <h2 class="h5"><?php echo Text::_($viewInfo[0]); ?></h2>
        <p><?php echo Text::_($viewInfo[1]); ?></p>
    </div>
<?php endif; ?>
<form action="<?php echo Route::_('index.php?option=com_wtllms&view=' . $this->activeView . '&layout=edit&id=' . (int) $this->item->id); ?>"
      method="post"
      name="adminForm"
      id="adminForm"
      class="form-validate">
    <div class="row">
        <div class="col-lg-9">
            <?php foreach ($this->mainFieldsets as $fieldsetName) : ?>
                <?php $renderFieldset($fieldsetName); ?>
            <?php endforeach; ?>
        </div>
        <div class="col-lg-3">
            <?php foreach ($this->sideFieldsets as $fieldsetName) : ?>
                <?php $renderFieldset($fieldsetName); ?>
            <?php endforeach; ?>
        </div>
    </div>
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
