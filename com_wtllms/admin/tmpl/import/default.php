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
use Joomla\CMS\Uri\Uri;

/** @var \Webtolk\Component\Wtllms\Administrator\View\Import\HtmlView $this */
\defined('_JEXEC') or die;

$schemaUrl = Uri::root() . 'api/index.php/v1/wtllms/llmsjson/schema';
?>
<div class="alert alert-info wtllms-view-info" role="note">
    <h2 class="h5"><?php echo Text::_('COM_WTLLMS_VIEWINFO_IMPORT_TITLE'); ?></h2>
    <p><?php echo Text::sprintf('COM_WTLLMS_VIEWINFO_IMPORT_DESC', htmlspecialchars($schemaUrl, ENT_QUOTES, 'UTF-8')); ?></p>
</div>
<form action="<?php echo Route::_('index.php?option=com_wtllms&view=import&id=1'); ?>" method="post" name="adminForm" id="adminForm" class="form-validate">
    <fieldset class="options-form">
        <legend><?php echo Text::_('COM_WTLLMS_FIELDSET_IMPORT'); ?></legend>
        <?php foreach ($this->form->getFieldset('import') as $field) : ?>
            <?php echo $field->renderField(); ?>
        <?php endforeach; ?>
    </fieldset>
    <input type="hidden" name="jform[id]" value="1">
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
