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

header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

include(dirname(__FILE__).'/../../config/config.inc.php');
include(dirname(__FILE__).'/../../init.php');

/* Check to security token */
if (!Module::isInstalled('einvoice')) {
    die('Module not installed');
}

$ei = Module::getInstanceByName('einvoice');

/* Check if the module is enabled */
if ($ei->active) {
    if (Tools::getIsset('secure_key')) {
        if (Tools::getIsset('id_shop')) {
            Shop::setContext(Shop::CONTEXT_SHOP, (int)Tools::getValue('id_shop'));
        } else {
            Shop::setContext(Shop::CONTEXT_SHOP, (int)Configuration::get('PS_SHOP_DEFAULT'));
        }
        $context = Context::getContext();
        $id_shop = (int)$context->shop->id;
        $secure_key = Configuration::get('EI_SECURE_KEY', null, null, $id_shop);
        if (!empty($secure_key) && $secure_key == Tools::getValue('secure_key')) {
            $res = $ei->cronTask();
            if ($res['success'] == true) {
                echo 'SEND INVOICE: '.($res['send_invoice'] != 0 ? 'YES' : 'NO').'<br>';
                echo 'CHECK MAIL: '.($res['check_mail'] != 0 ? 'YES' : 'NO').'<br>';
                die('OK');
            }
            die('Error');
        } else {
            die('Wrong security key');
        }
    } else {
        die('Security key missing');
    }
} else {
    die('Module is not active');
}
