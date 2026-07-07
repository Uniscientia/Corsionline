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

function upgrade_module_1_1_3($object)
{
    $object->registerHook('actionOrderSlipAdd');

    Db::getInstance()->Execute('ALTER TABLE `'._DB_PREFIX_.'einvoice` 
        ADD COLUMN `document_type` ENUM(\'TD01\', \'TD04\') NOT NULL DEFAULT \'TD01\' AFTER `type`');

    Db::getInstance()->Execute('ALTER TABLE `'._DB_PREFIX_.'einvoice`
        DROP COLUMN `id_invoice`,
        DROP PRIMARY KEY');

    Db::getInstance()->Execute('ALTER TABLE `'._DB_PREFIX_.'einvoice`
        ADD COLUMN `id_invoice` INT UNSIGNED NOT NULL AUTO_INCREMENT FIRST,
        ADD PRIMARY KEY (`id_invoice`),
        ADD UNIQUE INDEX `id_invoice_UNIQUE` (`id_invoice` ASC)');

    Db::getInstance()->Execute('TRUNCATE TABLE `'._DB_PREFIX_.'einvoice_results`');

    Configuration::updateValue('EI_EXEMPTION_NATURE', 'N2');

    return true;
}
