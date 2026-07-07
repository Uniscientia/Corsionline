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

function upgrade_module_1_1_36($object)
{
    ClearOverrides::clear($object->name);

    if ($object->copyOverrideFolder()) {
        if ($object->uninstallOverrides()) {
            $object->installOverrides();
        }
    }

    if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
        $object->registerHook('actionGetAdminOrderButtons');
        $object->registerHook('displayAdminOrderMain');
        $object->registerHook('actionCustomerAddressFormBuilderModifier');
        $object->registerHook('additionalCustomerAddressFields');
        $object->registerHook('actionSubmitCustomerAddressForm');
        $object->registerHook('actionAfterUpdateCustomerAddressFormHandler');
        $object->registerHook('actionAfterCreateCustomerAddressFormHandler');
    }

    $shops = Shop::getShops(false);
    if (isset($shops) && count($shops) > 0) {
        foreach ($shops as $shop) {
            $pass = Configuration::get('EI_EXEMPTION_NATURE', null, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_EXEMPTION_NATURE_NO_IT', $pass, false, null, (int)$shop['id_shop']);
        }
    }

    return true;
}
