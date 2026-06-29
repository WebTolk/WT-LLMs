<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

?>
<div class="alert alert-info wtllms-view-info" role="note">
    <h2 class="h5"><?php echo Text::_('COM_WTLLMS_VIEWINFO_LLMS_FULL_TITLE'); ?></h2>
    <p><?php echo Text::_('COM_WTLLMS_VIEWINFO_LLMS_FULL_DESC'); ?></p>
</div>

<div class="alert alert-warning" role="status">
    <h3 class="h5"><?php echo Text::_($this->stubTitleKey); ?></h3>
    <p><?php echo Text::_($this->stubDescriptionKey); ?></p>
</div>
