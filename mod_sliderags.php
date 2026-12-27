<?php
/**
 * @copyright	Copyright (c) 2023 . All rights reserved.
 * @author		alvin gil saldaña
 * @license		http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 */

defined('_JEXEC') or die;
use Joomla\CMS\Helper\ModuleHelper;
$images = $params->get("images", '');
$arr = is_array($images) ? $images : ((!empty($images) ? (array) $images : []));
require ModuleHelper::getLayoutPath('mod_sliderags', $params->get('layout', 'default'));
