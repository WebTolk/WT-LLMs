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

/** @var \Webtolk\Component\Wtllms\Administrator\View\Pages\HtmlView $this */
\defined('_JEXEC') or die;

?>
<div class="alert alert-info wtllms-view-info" role="note">
    <h2 class="h5"><?php echo Text::_('COM_WTLLMS_VIEWINFO_PAGES_TITLE'); ?></h2>
    <p><?php echo Text::_('COM_WTLLMS_VIEWINFO_PAGES_DESC'); ?></p>
</div>
<form action="<?php echo Route::_('index.php?option=com_wtllms&view=pages'); ?>" method="post" name="adminForm" id="adminForm">
    <div class="main-card">
        <table class="table">
            <thead>
                <tr>
                    <th class="w-1 text-center"><?php echo HTMLHelper::_('grid.checkall'); ?></th>
                    <th><?php echo Text::_('COM_WTLLMS_FIELD_PAGE_TITLE_LABEL'); ?></th>
                    <th><?php echo Text::_('COM_WTLLMS_FIELD_PAGE_KEY_LABEL'); ?></th>
                    <th><?php echo Text::_('COM_WTLLMS_FIELD_PAGE_URL_LABEL'); ?></th>
                    <th><?php echo Text::_('COM_WTLLMS_FIELD_PAGE_TYPE_LABEL'); ?></th>
                    <th><?php echo Text::_('COM_WTLLMS_FIELD_PRIORITY_LABEL'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->items as $i => $item) : ?>
                    <tr>
                        <td class="text-center"><?php echo HTMLHelper::_('grid.id', $i, (int) $item->id); ?></td>
                        <td><a href="<?php echo Route::_('index.php?option=com_wtllms&task=page.edit&id=' . (int) $item->id); ?>"><?php echo $this->escape($item->title); ?></a></td>
                        <td><?php echo $this->escape($item->page_key); ?></td>
                        <td><?php echo (int) $item->use_menu_item === 1 ? Text::_('COM_WTLLMS_OPTION_MENU_ITEM') . ' #' . (int) $item->menu_item_id : $this->escape($item->url); ?></td>
                        <td><?php echo $this->escape($item->page_type); ?></td>
                        <td><?php echo $this->escape($item->priority); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php echo $this->pagination->getListFooter(); ?>
    </div>
    <input type="hidden" name="task" value="">
    <input type="hidden" name="boxchecked" value="0">
    <?php echo HTMLHelper::_('form.token'); ?>
</form>
