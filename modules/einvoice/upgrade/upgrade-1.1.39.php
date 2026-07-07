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

function upgrade_module_1_1_39($object)
{
    $shops = Shop::getShops(false);
    if (isset($shops) && count($shops) > 0) {
        foreach ($shops as $shop) {
            Configuration::updateValue('EI_REA_SOLE_SHAREHOLDER', 'SU', false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_REA_LIQUIDATION', 'LN', false, null, (int)$shop['id_shop']);
        }
    }

    Db::getInstance()->Execute('ALTER TABLE `'._DB_PREFIX_.'einvoice_product_options` 
        ADD COLUMN `medical_type` INT(1) NOT NULL DEFAULT 0 AFTER `no_breakdown`,
        ADD COLUMN `medical_ref` VARCHAR(16) NOT NULL DEFAULT \'\' AFTER `medical_type`');

    return true;
}
