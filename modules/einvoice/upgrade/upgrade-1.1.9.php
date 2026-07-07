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

function upgrade_module_1_1_9($object)
{
    Configuration::updateValue('EI_INVOICE_PS_FORMAT', 1);
    Configuration::updateValue('EI_INVOICE_USE_ID', 1);
    Configuration::updateValue('EI_INVOICE_RESET', 1);
    Configuration::updateValue('EI_INVOICE_USE_YEAR', 1);
    Configuration::updateValue('EI_INVOICE_PREFIX', '');
    Configuration::updateValue('EI_INVOICE_NUMBER', 1);
    Configuration::updateValue('EI_INVOICE_LENGTH', 6);
    Configuration::updateValue('EI_INVOICE_YEAR', (int)date('Y', time()));
    Configuration::updateValue('EI_PRIVATE_DNI_FAKE', 0);

    Db::getInstance()->Execute('ALTER TABLE `'._DB_PREFIX_.'einvoice` 
        ADD COLUMN `invoice_number` INT UNSIGNED NOT NULL DEFAULT 0 AFTER `progressive`');

    return true;
}
