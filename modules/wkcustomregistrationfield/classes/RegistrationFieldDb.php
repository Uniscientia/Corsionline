<?php
/**
* 2010-2021 Webkul.
*
* NOTICE OF LICENSE
*
* All right is reserved,
* Please go through LICENSE.txt file inside our module
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade this module to newer
* versions in the future. If you wish to customize this module for your
* needs please refer to CustomizationPolicy.txt file inside our module for more information.
*
* @author Webkul IN
* @copyright 2010-2021 Webkul IN
* @license LICENSE.txt
*/

class RegistrationFieldDb
{
    public function getModuleSql()
    {
        return array(
            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."wk_registration_custom_field_type` (
                `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                `field_type` varchar(255) character set utf8 NOT NULL,
                `active` tinyint(1) unsigned NOT NULL DEFAULT '1',
                PRIMARY KEY (`id`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",
            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."wk_registration_custom_field` (
                `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                `inputtype` int(11) unsigned NOT NULL DEFAULT 0,
                -- `label_name` varchar(255) character set utf8 NOT NULL,
                `attribute_name` varchar(255) character set utf8 NOT NULL,
                `validation_type` int(11) unsigned NOT NULL DEFAULT 0,
                `char_limit` varchar(255) character set utf8 NOT NULL,
                `multiple` tinyint(1) unsigned NOT NULL DEFAULT '0',
                `file_type` varchar(255) character set utf8 NOT NULL DEFAULT '0',
                -- `default_value` varchar(255) character set utf8,
                `asplaceholder` tinyint(1) unsigned NOT NULL DEFAULT '0',
                `field_req` tinyint(1) unsigned NOT NULL DEFAULT '1',
                `show_in_ac_info` tinyint(1) unsigned NOT NULL DEFAULT '0',
                `active` tinyint(1) unsigned NOT NULL DEFAULT '0',
                PRIMARY KEY (`id`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",
            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."wk_registration_custom_field_lang` (
                `id` int(11) unsigned NOT NULL,
                `id_lang` int(11) unsigned NOT NULL,
                `label_name` varchar(255) character set utf8 NOT NULL,
                `default_value` varchar(255) character set utf8 NOT NULL,
                PRIMARY KEY (`id`, `id_lang`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",
            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."wk_registration_custom_field_validation` (
                `validation_id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                `validation_type` varchar(255) character set utf8 NOT NULL,
                PRIMARY KEY (`validation_id`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",
            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."wk_registration_custom_field_options` (
                `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                `inputtype_id` int(11) unsigned NOT NULL DEFAULT 0,
                -- `left_value` varchar(255) character set utf8 NOT NULL,
                -- `right_value` varchar(255) character set utf8 NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",
            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."wk_registration_custom_field_options_lang` (
                `id` int(11) unsigned NOT NULL,
                `id_lang` int(11) unsigned NOT NULL,
                `left_value` varchar(255) character set utf8 NOT NULL,
                `right_value` varchar(255) character set utf8 NOT NULL,
                PRIMARY KEY (`id`, `id_lang`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",
            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."wk_registration_custom_multiple_options` (
                `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                `inputtype_id` int(11) unsigned NOT NULL DEFAULT 0,
                -- `display_value` varchar(255) character set utf8 NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",
            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."wk_registration_custom_multiple_options_lang` (
                `id` int(11) unsigned NOT NULL,
                `id_lang` int(11) unsigned NOT NULL,
                `display_value` varchar(255) character set utf8 NOT NULL,
                PRIMARY KEY (`id`, `id_lang`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",
            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."wk_registration_custom_field_values` (
                `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
                `cust_id` int(11) unsigned NOT NULL DEFAULT 0,
                `inputtype_id` int(11) unsigned NOT NULL DEFAULT 0,
                `field_id` int(11) unsigned NOT NULL DEFAULT 0,
                `field_value` varchar(255) character set utf8 NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;"
        );
    }

    public function createTables()
    {
        if ($sql = $this->getModuleSql()) {
            $objDb = Db::getInstance();
            foreach ($sql as $query) {
                if ($query) {
                    if (!$objDb->execute(trim($query))) {
                        return false;
                    }
                }
            }
        }
        return true;
    }

    public function dropTables()
    {
        return Db::getInstance()->execute(
            'DROP TABLE IF EXISTS
            `'._DB_PREFIX_.'wk_registration_custom_field_type`,
            `'._DB_PREFIX_.'wk_registration_custom_field`,
            `'._DB_PREFIX_.'wk_registration_custom_field_lang`,
            `'._DB_PREFIX_.'wk_registration_custom_field_validation`,
            `'._DB_PREFIX_.'wk_registration_custom_field_options`,
            `'._DB_PREFIX_.'wk_registration_custom_field_options_lang`,
            `'._DB_PREFIX_.'wk_registration_custom_multiple_options`,
            `'._DB_PREFIX_.'wk_registration_custom_multiple_options_lang`,
            `'._DB_PREFIX_.'wk_registration_custom_field_values`'
        );
    }
}
