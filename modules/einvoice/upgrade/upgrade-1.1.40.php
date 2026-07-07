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

function upgrade_module_1_1_40($object)
{
    if ($object->copyOverrideFolder()) {
        if ($object->uninstallOverrides()) {
            $object->installOverrides();
        }
    }

    Db::getInstance()->Execute('CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'einvoice_numbers` (
        `id_shop` INT UNSIGNED NOT NULL,
        `year` INT UNSIGNED NOT NULL,
        `invoice` INT NOT NULL DEFAULT 1,
        `slip` INT NOT NULL DEFAULT 1,
        PRIMARY KEY (`id_shop`, `year`)
        ) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8');

    if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
        $object->registerHook('actionOrderGridQueryBuilderModifier');
        $object->registerHook('actionOrderGridDefinitionModifier');
        $object->unregisterHook('actionAdminOrdersListingFieldsModifier');
    }

    $shops = Shop::getShops(false);
    if (isset($shops) && count($shops) > 0) {
        foreach ($shops as $shop) {
            Db::getInstance()->Execute('INSERT INTO `'._DB_PREFIX_.'einvoice_numbers` (`id_shop`, `year`, `invoice`, `slip`)
                SELECT `id_shop`, YEAR(`invoice_date`) AS year, (MAX(`invoice_number`) + 1) AS invoice, (MAX(`slip_number`) + 1) AS slip
                FROM `'._DB_PREFIX_.'einvoice`
                WHERE `id_shop` = '.(int)$shop['id_shop'].' AND `invoice_date` IS NOT NULL
                GROUP BY YEAR(`invoice_date`)
                ORDER BY `year` ASC');

            $invoice_number = (int)Configuration::get('EI_INVOICE_NUMBER', null, null, (int)$shop['id_shop']);
            $slip_number = (int)Configuration::get('EI_SLIP_NUMBER', null, null, (int)$shop['id_shop']);

            EIClass::setNumbers($invoice_number, 'invoice', null, (int)$shop['id_shop']);
            EIClass::setNumbers($slip_number, 'slip', null, (int)$shop['id_shop']);
        }
    }

    return true;
}
