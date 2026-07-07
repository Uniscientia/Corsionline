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

function upgrade_module_1_1_37($object)
{
    if ($object->copyOverrideFolder()) {
        if ($object->uninstallOverrides()) {
            $object->installOverrides();
        }
    }

    $object->registerHook('actionValidateCustomerAddressForm');

    $shops = Shop::getShops(false);
    if (isset($shops) && count($shops) > 0) {
        foreach ($shops as $shop) {
            Configuration::updateValue('EI_INVOICE_YEAR', (int)date('Y', time()), false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_SLIP_YEAR', (int)date('Y', time()), false, null, (int)$shop['id_shop']);
        }
    }

    return true;
}
