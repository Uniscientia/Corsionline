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

function upgrade_module_1_1_26($object)
{
    $shops = Shop::getShops(false);
    if (isset($shops) && count($shops) > 0) {
        foreach ($shops as $shop) {
            $pass = (string)urlencode(Configuration::get('EI_PEC_AUTH_PASSWORD', null, null, (int)$shop['id_shop']));
            Configuration::updateValue('EI_PEC_AUTH_PASSWORD', $pass, false, null, (int)$shop['id_shop']);
        }
    }

    $object->registerHook('addWebserviceResources');

    return true;
}
