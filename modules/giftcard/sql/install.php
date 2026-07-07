<?php
/**
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 *  @author    FMM Modules
 *  @copyright 2021 FMM Modules
 *  @license   FMM Modules
 */

$sql = [];

$sql[] = 'CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'gift_card`(
        `id_gift_card`          INT(10) unsigned NOT NULL auto_increment,
        `id_product`            INT(10) unsigned NOT NULL,
        `id_discount_product`   INT(10) unsigned NOT NULL,
        `id_attribute`          INT(10)  unsigned NOT NULL,
        `card_name`             TEXT,
        `qty`                   INT(10),
        `status`                INT(2),
        `length`                INT(10),
        `free_shipping`         INT(2),
        `partial_use`           INT(2),
        `from`                  DATE,
        `to`                    DATE,
        `value_type`            TEXT,
        `card_value`            TEXT,
        `vcode_type`            TEXT,
        `reduction_type`        TEXT,
        `reduction_amount`      TEXT,
        `reduction_currency`    INT(10),
        `reduction_tax`         INT(2),
        `validity_period`       INT(10) NOT NULL DEFAULT 0,
        `validity_type`         VARCHAR(64) NOT NULL DEFAULT \'days\',
        PRIMARY KEY             (`id_gift_card`))
        ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8';

$sql[] = 'CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'gift_card_customer`(
        `id_cart_rule`          INT(10) unsigned NOT NULL,
        `id_customer`           INT(10) unsigned NOT NULL,
        `id_cart`               INT(10) unsigned,
        `id_order`              INT(10) unsigned,
        `id_product`            INT(10) unsigned,
        `link_rewrite`          TEXT,
        `id_image`              INT(10) unsigned,
        PRIMARY KEY             (`id_cart_rule`, `id_customer`))
        ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8';

$sql[] = 'CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'ordered_gift_cards`(
        `id_cart`               INT(10) unsigned NOT NULL,
        `id_order`              INT(10) unsigned NOT NULL,
        `id_gift_card_template` INT(10) unsigned NOT NULL DEFAULT 0,
        `id_product`            INT(10),
        `id_customer`           INT(10) DEFAULT 0,
        `reference_product`     INT(10),
        `has_voucher`           TINYINT(2) DEFAULT 0,
        `gift_type`             VARCHAR(20) NOT NULL DEFAULT \'home\',
        `friend_name`           VARCHAR(100),
        `friend_email`          VARCHAR(100),
        `gift_message`          TEXT,
        `specific_date`         DATE,
        PRIMARY KEY             (`id_cart`, `id_product`))
        ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8';

$sql[] = 'CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'gift_card_shop`(
        `id_gift_card`          INT(10) unsigned NOT NULL,
        `id_shop`               INT(10) unsigned NOT NULL,
        PRIMARY KEY             (`id_gift_card`, `id_shop`))
        ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8';

$sql[] = 'CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'gift_card_template`(
        `id_gift_card_template`         INT(10) unsigned NOT NULL auto_increment,
        `template_name`                 VARCHAR(250),
        `status`                        INT(2),
        `date_add`                      DATE,
        `date_upd`                      DATE,
        PRIMARY KEY                     (`id_gift_card_template`))
        ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8';

$sql[] = 'CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'gift_card_template_lang`(
        `id_gift_card_template`         INT(10) unsigned NOT NULL,
        `id_lang`                       INT(10) unsigned NOT NULL,
        `content`                       TEXT,
        PRIMARY KEY                     (`id_gift_card_template`, `id_lang`))
        ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8';

$sql[] = 'CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'gift_card_template_shop`(
        `id_gift_card_template`         INT(10) unsigned NOT NULL,
        `id_shop`                       INT(10) unsigned NOT NULL,
        PRIMARY KEY                     (`id_gift_card_template`, `id_shop`))
        ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8';

foreach ($sql as $query) {
    if (Db::getInstance()->execute($query) == false) {
        return false;
    }
}
