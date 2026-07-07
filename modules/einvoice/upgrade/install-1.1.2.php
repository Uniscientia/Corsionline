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

function upgrade_module_1_1_2($object)
{
    /* Update hooks */
    $object->registerHook('displayTop');
    $object->registerHook('displayLeftColumn');
    $object->registerHook('displayRightColumn');
    $object->registerHook('shoppingCartExtra');
    $object->registerHook('displayShoppingCart');
    $object->registerHook('displayCheckoutSummaryTop');

    Configuration::updateValue('EI_CHECKOUT_HOOK', 'top');

    return true;
}
