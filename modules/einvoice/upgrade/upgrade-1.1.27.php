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

function upgrade_module_1_1_27($object)
{
    if ($object->copyOverrideFolder()) {
        if ($object->uninstallOverrides()) {
            $object->installOverrides();
        }
    }

    $object->registerHook('actionProductUpdate');
    $object->registerHook('displayAdminProductsExtra');

    Configuration::updateValue('EI_DOCUMENT_REFERENCE', 0);

    Db::getInstance()->Execute('CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'einvoice_product_options` (
        `id_product` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `exemption_nature` VARCHAR(16) NOT NULL,
        `no_breakdown` INT(1) UNSIGNED NOT NULL DEFAULT 0,
        PRIMARY KEY (`id_product`),
        UNIQUE INDEX `id_product_UNIQUE` (`id_product` ASC)
        ) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8');

    return true;
}
