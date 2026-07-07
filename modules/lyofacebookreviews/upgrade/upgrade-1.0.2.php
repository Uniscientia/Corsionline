<?php
/**
* 2011-2020 JUML69
*
*  @author    JUML69 <contact@lyondev.fr>
*  @copyright 2011-2020 JUML69
*  @license   One Domain Licence
*  @version   Release:1.0.0
*/

if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_0_2($module) {

        if (! $module->installSql_1_0_2()) {
            return false;
        }
        return true;
}
