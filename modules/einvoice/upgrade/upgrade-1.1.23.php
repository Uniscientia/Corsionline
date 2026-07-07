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

function upgrade_module_1_1_23($object)
{
    $shops = Shop::getShops(false);
    if (isset($shops) && count($shops) > 0) {
        foreach ($shops as $shop) {
            $sdi_pec = (string)Configuration::get('EI_SDI_PEC', null, null, (int)$shop['id_shop']);
            if (!empty($sdi_pec)) {
                $arr = explode('@', $sdi_pec);
                Configuration::updateValue('EI_SDI_PEC', (string)$arr[0], false, null, (int)$shop['id_shop']);
            }
            Configuration::updateValue('EI_DUMMY_PEC', 'dummy@pec.it', false, null, (int)$shop['id_shop']);
        }
    }

    return true;
}
