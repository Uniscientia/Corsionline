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

function upgrade_module_1_1_6($object)
{
    Configuration::updateValue('EI_MAIL_LOGS', 0);
    Configuration::updateValue('EI_PEC_USE_SMTP', 1);
    Configuration::updateValue('EI_TAX_AS_SERVICE', 0);
    Configuration::updateValue('EI_TAX_AS_SERVICE_ZONES', '');

    return true;
}
