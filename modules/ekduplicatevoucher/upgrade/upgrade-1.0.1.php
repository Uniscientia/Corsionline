<?php
/**
 * We offer the best and most useful modules PrestaShop and modifications for your online store.
 *
 * We are experts and professionals in PrestaShop
 *
 * @author    eKumba <hola@ekumba.es>
 * @copyright 2011-2017 eKumba
 * @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 */

function upgrade_module_1_1_0($module)
{
    $module->uninstallOverrides();
    $module->installOverrides();
    return true;
}
