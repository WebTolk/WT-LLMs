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

/** @var \Webtolk\Component\Wtllms\Administrator\View\Intent\HtmlView $this */
\defined('_JEXEC') or die;

?>
<div class="alert alert-info wtllms-view-info" role="note">
    <h2 class="h5"><?php echo Text::_('COM_WTLLMS_VIEWINFO_INTENT_TITLE'); ?></h2>
    <p><?php echo Text::_('COM_WTLLMS_VIEWINFO_INTENT_DESC'); ?></p>
</div>
<form action="<?php echo Route::_('index.php?option=com_wtllms&view=intent&layout=edit&id=' . (int) ($this->item->id ?? 0)); ?>" method="post" name="adminForm" id="adminForm" class="form-validate">
    <fieldset class="options-form">
        <legend><?php echo Text::_('COM_WTLLMS_FIELDSET_DETAILS'); ?></legend>
        <?php foreach ($this->form->getFieldset('details') as $field) : ?>
            <?php echo $field->renderField(); ?>
        <?php endforeach; ?>
    </fieldset>
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
