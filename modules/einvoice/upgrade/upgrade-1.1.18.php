<?php
/**
 * E-Invoice
 *
 * @author    Ruggiero Marco
 * @copyright Copyright (c) 2019, PrestaBiz.com
 * @license   End User License Agreement (EULA)
 * @link      http://www.prestabiz.com
 * @email     info@prestabiz.com
 *
 * E' vietata la vendita, la distribuzione e la modifica anche parziale del codice sorgente
 * senza il consenso scritto del produttore.
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_1_18($object)
{
    if (version_compare(_PS_VERSION_, '1.5.6.0', '>=') && version_compare(_PS_VERSION_, '1.6', '<')) {
        $object->unregisterHook('displayBackOfficeOrderActions');
        $object->registerHook('displayAdminOrder');
    }

    $number = (int)Db::getInstance()->getValue('
        SELECT MAX(`id_order_slip`) AS number
        FROM `'._DB_PREFIX_.'order_slip`');

    $shops = Shop::getShops(false);
    if (isset($shops) && count($shops) > 0) {
        foreach ($shops as $shop) {
            Configuration::updateValue('EI_SLIP_RESET', 0, false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_SLIP_USE_YEAR', 0, false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_SLIP_PREFIX', '', false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_SLIP_NUMBER', $number + 1, false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_SLIP_LENGTH', 6, false, null, (int)$shop['id_shop']);
        }
    }

    Db::getInstance()->Execute('ALTER TABLE `'._DB_PREFIX_.'einvoice_results` 
        CHANGE COLUMN `id_message` `id_message` INT(16) UNSIGNED NOT NULL');

    Db::getInstance()->Execute('ALTER TABLE `'._DB_PREFIX_.'einvoice` 
        ADD COLUMN `slip_number` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `invoice_number_formatted`,
        ADD COLUMN `slip_number_formatted` VARCHAR(45) NULL AFTER `slip_number`,
        ADD COLUMN `archived` INT(1) UNSIGNED NOT NULL DEFAULT 0 AFTER `status`');

    return true;
}
