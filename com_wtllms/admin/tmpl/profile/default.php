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

/** @var \Webtolk\Component\Wtllms\Administrator\View\Profile\HtmlView $this */
\defined('_JEXEC') or die;

$fieldsetNames      = ['profile', 'geo', 'contacts', 'ai_rules'];
$fieldsets          = $this->form->getFieldsets();
$availableFieldsets = array_values(array_filter(
    $fieldsetNames,
    static fn (string $fieldsetName): bool => isset($fieldsets[$fieldsetName])
));
?>
<div class="alert alert-info wtllms-view-info" role="note">
    <h2 class="h5"><?php echo Text::_('COM_WTLLMS_VIEWINFO_PROFILE_TITLE'); ?></h2>
    <p><?php echo Text::_('COM_WTLLMS_VIEWINFO_PROFILE_DESC'); ?></p>
</div>
<form action="<?php echo Route::_('index.php?option=com_wtllms&view=profile&id=1'); ?>" method="post" name="adminForm" id="adminForm" class="form-validate">
    <?php if ($availableFieldsets !== []) : ?>
        <?php echo HTMLHelper::_('uitab.startTabSet', 'wtllms-profile-tabs', ['active' => $availableFieldsets[0], 'recall' => true, 'breakpoint' => 768]); ?>
        <?php foreach ($availableFieldsets as $fieldsetName) : ?>
            <?php $fieldset = $fieldsets[$fieldsetName]; ?>
            <?php echo HTMLHelper::_('uitab.addTab', 'wtllms-profile-tabs', $fieldsetName, Text::_($fieldset->label)); ?>
            <fieldset class="options-form">
                <legend><?php echo $this->escape(Text::_($fieldset->label)); ?></legend>
                <?php foreach ($this->form->getFieldset($fieldsetName) as $field) : ?>
                    <?php echo $field->renderField(); ?>
                <?php endforeach; ?>
            </fieldset>
            <?php echo HTMLHelper::_('uitab.endTab'); ?>
        <?php endforeach; ?>
        <?php echo HTMLHelper::_('uitab.endTabSet'); ?>
    <?php endif; ?>
    <input type="hidden" name="jform[id]" value="1">
    <input type="hidden" name="task" value="">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
