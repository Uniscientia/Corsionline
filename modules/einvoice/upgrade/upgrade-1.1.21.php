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

function upgrade_module_1_1_21($object)
{
    if ($object->copyOverrideFolder()) {
        if ($object->uninstallOverrides()) {
            $object->installOverrides();
        }
    }

    Db::getInstance()->Execute('UPDATE `'._DB_PREFIX_.'address_format` 
        SET `format` = REPLACE(`format`, \'ei_sdi\', \'eisdi\')');
    Db::getInstance()->Execute('UPDATE `'._DB_PREFIX_.'address_format` 
        SET `format` = REPLACE(`format`, \'ei_pec\', \'eipec\')');
    Db::getInstance()->Execute('UPDATE `'._DB_PREFIX_.'address_format` 
        SET `format` = REPLACE(`format`, \'ei_pa\', \'eipa\')');

    return true;
}
