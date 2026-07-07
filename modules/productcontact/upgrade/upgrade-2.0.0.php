<?php
/**
 * Upsells
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 *  @author    FME Modules
 *  @copyright 2019 fmemodules All right reserved
 *  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 *  @category  FMM Modules
 *  @package   Product Contact
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_2_0_0()
{
    Db::getInstance()->execute('
        CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_form`(
            `id_form`        int(10) unsigned auto_increment,
            `field_type`     varchar(50),
            `active`   tinyint(1) default 1,
            `position` tinyint(4) default 0,
            PRIMARY KEY         (`id_form`))
        ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8');

    Db::getInstance()->execute('
        CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_form_lang`(
            `id_form`        int(10) unsigned auto_increment,
            `field_name`          varchar(50),
            `id_lang`             int(50),
            `id_shop`             int(50),
            PRIMARY KEY         (`id_form`, `id_lang`))
        ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8');

    Db::getInstance()->execute('
            CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_form_shop`(
            `id_form`        int(10),
            `id_shop`        int(50),
            PRIMARY KEY      (`id_form`, `id_shop`))
        ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8');

    Db::getInstance()->execute('
        CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_contact_product`(
            `id_contacts`       int(10) unsigned auto_increment,
            `id_customer`       int(10) DEFAULT 0,
            `id_guest`          int(10) DEFAULT 0,
            `id_product`        int(10) DEFAULT 0,
            `status`            varchar(30),
            `email`             varchar(32),
            `reply`             text,
            `req_date`          text,
            `reply_date`        text,
            PRIMARY KEY         (`id_contacts`))
        ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8');

    Db::getInstance()->execute('
        CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_contact_product_data`(
            `id_field`        int(10) unsigned auto_increment,
            `id_contacts`        int(10) unsigned,
            `field_values`       varchar(250),
            `label_values`       varchar(250),
            PRIMARY KEY         (`id_field`, `id_contacts`))
        ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8');

    Db::getInstance()->execute('
        CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_contact_product_shop`(
            `id_contacts`        int(10),
            `id_shop`           int(10),
            PRIMARY KEY         (`id_contacts`, `id_shop`))
        ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8');

    $subtab = new Tab();
    $subtab->class_name = 'AdminCustomForm';
    $subtab->id_parent = Tab::getIdFromClassName('AdminProductContacts');
    $subtab->module = 'productcontact';
    $subtab->name[(int) (Configuration::get('PS_LANG_DEFAULT'))] = 'Custom Form';
    $subtab->add();
    return true;
}
