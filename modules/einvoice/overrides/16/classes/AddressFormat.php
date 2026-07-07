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
}
