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

function upgrade_module_1_1_30($object)
{
    if (version_compare(_PS_VERSION_, '1.6', '>=')) {
        $object->registerHook('actionAdminOrdersListingFieldsModifier');
        $object->registerHook('actionAdminAddressesFormModifier');

        if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
            $object->registerHook('actionGetAdminOrderButtons');
        } else {
            $object->registerHook('displayBackOfficeOrderActions');
        }
    }

    $object->registerHook('displayPDFInvoice');
    $object->registerHook('displayInvoiceLegalFreeText');
    $object->registerHook('actionInvoiceNumberFormatted');

    $legal_text = array(
        'it' => "Fattura di cortesia"
    );

    $text = array();
    foreach (Language::getLanguages(false) as $lang) {
        if (!isset($legal_text[$lang['iso_code']])) {
            $legal_text[$lang['iso_code']] = $legal_text['it'];
        }
        $text[(int)$lang['id_lang']] = (string)$legal_text[$lang['iso_code']];
    }

    $shops = Shop::getShops(false);
    if (isset($shops) && count($shops) > 0) {
        foreach ($shops as $shop) {
            Configuration::updateValue('EI_TAX_AS_SERVICE_EXEMPTION_NATURE', (string)Configuration::get('EI_TAX_AS_SERVICE', null, null, (int)$shop['id_shop']), false, null, (int)$shop['id_shop']);
            Configuration::updateValue('EI_INVOICE_LEGAL_FREE_TEXT', $text, false, null, (int)$shop['id_shop']);
        }
    }

    return true;
}
