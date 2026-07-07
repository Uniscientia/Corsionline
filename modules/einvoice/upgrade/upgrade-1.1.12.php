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

function upgrade_module_1_1_12($object)
{
    $shops = Shop::getShops(false);
    if (isset($shops) && count($shops) > 0) {
        foreach ($shops as $shop) {
            Configuration::updateValue('EI_SHOP_ADDR', Configuration::get('PS_SHOP_ADDR1', null, null, (int)$shop['id_shop']), false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_SHOP_ZIPCODE', Configuration::get('PS_SHOP_CODE', null, null, (int)$shop['id_shop']), false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_SHOP_CITY', Configuration::get('PS_SHOP_CITY', null, null, (int)$shop['id_shop']), false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_SHOP_COUNTRY_ID', Configuration::get('PS_SHOP_COUNTRY_ID', null, null, (int)$shop['id_shop']), false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_SHOP_STATE_ID', Configuration::get('PS_SHOP_STATE_ID', null, null, (int)$shop['id_shop']), false, null, (int)$shop['id_shop']);
        }
    }

    return true;
}
