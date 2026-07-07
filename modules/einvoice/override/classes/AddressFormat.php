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

class AddressFormat extends AddressFormatCore
{
    public static function getFormattedAddressFieldsValues($address, $addressFormat, $id_lang = null)
    {
        $tab = parent::getFormattedAddressFieldsValues($address, $addressFormat, $id_lang);

        $einvoice = Module::getInstanceByName('einvoice');
        if (isset($einvoice) && isset($einvoice->active) && $einvoice->active) {
            if (isset($tab['eipa'])) {
                if ((int)$tab['eipa'] == 1) {
                    $tab['eipa'] = $einvoice->l('Public Administration');
                } else {
                    $tab['eipa'] = '';
                }
            }
            if (isset($tab['eisdi'])) {
                if (in_array((string)$tab['eisdi'], array('000000', '0000000', 'XXXXXX', 'XXXXXXX'))) {
                    $tab['eisdi'] = '';
                }
            }
        }

        return $tab;
    }

    public static function getFieldsRequired()
    {
        if (version_compare(_PS_VERSION_, '1.7.0.0', '>=') && version_compare(_PS_VERSION_, '1.7.2.8', '<')) {
            $address = new Address();
        } elseif (version_compare(_PS_VERSION_, '1.7.2.8', '>=')) {
            $address = new CustomerAddress();
        }

        $ei = Module::getInstanceByName('einvoice');
        if ($ei->active) {
            $id_shop = (int)Context::getContext()->shop->id;
            if ((int)Configuration::get('EI_PEC_REQUIRED', null, null, $id_shop)) {
                AddressFormat::$requireFormFieldsList[] = 'eipec';
            }
            if ((int)Configuration::get('EI_SDI_REQUIRED', null, null, $id_shop)) {
                AddressFormat::$requireFormFieldsList[] = 'eisdi';
            }
        }

        return array_unique(array_merge($address->getFieldsRequiredDB(), AddressFormat::$requireFormFieldsList));
    }
}
