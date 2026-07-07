<?php

/**
 * Copyright (c) 2020 Nexi Payments S.p.A.
 *
 * @author      iPlusService S.r.l.
 * @copyright   Copyright (c) 2020 Nexi Payments S.p.A. (https://ecommerce.nexi.it)
 * @license     GNU General Public License v3.0
 *
 * @category    Payment Module
 *
 * @version     7.2.0
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_7_1_10($module)
{
    if ($module->name == XPAY_MODULE_NAME) {
        $sql = [];

        $sql[] = '  CREATE INDEX `idCart`
                    ON `' . _DB_PREFIX_ . 'xpay_payments_info` (idCart);';

        foreach ($sql as $query) {
            if (Db::getInstance()->execute($query) === false) {
                return false;
            }
        }

        return true;
    }

    return false;
}
