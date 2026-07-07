<?php
/**
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * @author    FMM Modules
 * @copyright Copyright 2018 © FMM Modules
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * @category  FMM Modules
 * @package   productcontact
 */

class ProductContactModel extends ObjectModel
{
    public $id_contact;
    public $id_customer = 0;
    public $id_guest = 0;
    public $id_shop = 0;
    public $id_product;
    public $fname;
    public $lname;
    public $email;
    public $comment;
    public $reply;
    public $phone;
    public $status;
    public $req_date;
    public $reply_date;
    public $quick_request;
    public $files;

    public static $definition = array(
        'table' => 'contact_product',
        'primary' => 'id_contact',
        'multilang_shop' => true,
        'fields' => array(
            'id_contact' => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'id_customer' => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'id_guest' => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'id_product' => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'required' => true),
            'status' => array('type' => self::TYPE_BOOL, 'validate' => 'isBool'),
            'fname' => array('type' => self::TYPE_STRING, 'validate' => 'isName'),
            'lname' => array('type' => self::TYPE_STRING, 'validate' => 'isName'),
            'email' => array('type' => self::TYPE_STRING, 'validate' => 'isEmail'),
            'comment' => array('type' => self::TYPE_STRING, 'validate' => 'isMessage'),
            'reply' => array('type' => self::TYPE_HTML, 'validate' => 'isCleanHtml'),
            'phone' => array('type' => self::TYPE_INT, 'validate' => 'isPhoneNumber'),
            'req_date' => array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'reply_date' => array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'quick_request' => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'files' => array('type' => self::TYPE_STRING),
        ),
    );

    public static function createTable()
    {
        $sql = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'contact_product`(
            `id_contact`        int(10) unsigned auto_increment,
            `id_customer`       int(10) DEFAULT 0,
            `id_guest`          int(10) DEFAULT 0,
            `id_product`        int(10) DEFAULT 0,
            `fname`             varchar(30),
            `lname`             varchar(30),
            `email`             varchar(32),
            `comment`           varchar(500),
            `phone`             varchar(15),
            `reply`             text,
            `status`            varchar(30),
            `req_date`          text,
            `reply_date`        text,
            `quick_request`     int(10),
            `files`             text,
            PRIMARY KEY         (`id_contact`))';
        Db::getInstance()->execute($sql);

        $sql = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'contact_product_shop`(
            `id_contact`        int(10),
            `id_shop`           int(10),
            PRIMARY KEY         (`id_contact`, `id_shop`))';
        Db::getInstance()->execute($sql);

        $sql = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_form`(
            `id_form`        int(10) unsigned auto_increment,
            `field_type`     varchar(50),
            `active`   tinyint(1) default 1,
            `field_required`   tinyint(1) default 0,
            `position` tinyint(4) default 0,
            PRIMARY KEY         (`id_form`))';
        Db::getInstance()->execute($sql);

        $sql = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_form_lang`(
            `id_form`        int(10) unsigned auto_increment,
            `field_name`          varchar(50),
            `id_lang`             int(50),
            `id_shop`             int(50),
            PRIMARY KEY         (`id_form`, `id_lang`))';
        Db::getInstance()->execute($sql);

        $sql = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_form_shop`(
            `id_form`        int(10),
            `id_shop`        int(50),
            PRIMARY KEY      (`id_form`, `id_shop`))';
        Db::getInstance()->execute($sql);

        $sql = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_contact_product`(
            `id_contacts`       int(10) unsigned auto_increment,
            `id_customer`       int(10) DEFAULT 0,
            `id_guest`          int(10) DEFAULT 0,
            `id_product`        int(10) DEFAULT 0,
            `status`            varchar(30),
            `email`             varchar(32),
            `reply`             text,
            `req_date`          text,
            `reply_date`        text,
            PRIMARY KEY         (`id_contacts`))';

        Db::getInstance()->execute($sql);

        $sql = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_contact_product_data`(
            `id_field`        int(10) unsigned auto_increment,
            `id_contacts`        int(10) unsigned,
            `field_values`       varchar(250),
            `label_values`       varchar(250),
            PRIMARY KEY         (`id_field`, `id_contacts`))';

        Db::getInstance()->execute($sql);

        $sql = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'fmm_dynamic_contact_product_shop`(
            `id_contacts`        int(10),
            `id_shop`           int(10),
            PRIMARY KEY         (`id_contacts`, `id_shop`))';
        Db::getInstance()->execute($sql);

        return true;
    }

    public static function dropTable()
    {
        Db::getInstance()->execute('DROP TABLE`' . _DB_PREFIX_ . 'contact_product`');
        Db::getInstance()->execute('DROP TABLE`' . _DB_PREFIX_ . 'contact_product_shop`');
        Db::getInstance()->execute('DROP TABLE`' . _DB_PREFIX_ . 'fmm_dynamic_contact_product`');
        Db::getInstance()->execute('DROP TABLE`' . _DB_PREFIX_ . 'fmm_dynamic_contact_product_data`');
        Db::getInstance()->execute('DROP TABLE`' . _DB_PREFIX_ . 'fmm_dynamic_contact_product_shop`');
        Db::getInstance()->execute('DROP TABLE`' . _DB_PREFIX_ . 'fmm_dynamic_form`');
        Db::getInstance()->execute('DROP TABLE`' . _DB_PREFIX_ . 'fmm_dynamic_form_lang`');
        Db::getInstance()->execute('DROP TABLE`' . _DB_PREFIX_ . 'fmm_dynamic_form_shop`');
        return true;
    }

    public function add($autodate = true, $null_values = false)
    {
        if (!parent::add($autodate, $null_values)) {
            return false;
        }
        return true;
    }

    public function update($null_values = false)
    {
        if (parent::update($null_values)) {
            return true;
        }
        return false;
    }

    public function delete()
    {
        if (parent::delete()) {
            return true;
        }
        return false;
    }

    public static function getGroupName($id_group, $id_lang)
    {
        return Db::getInstance()->getValue(
            'SELECT `name` FROM `' . _DB_PREFIX_ . 'group_lang` WHERE id_group = ' .
            (int) $id_group . ' AND id_lang = ' . (int) $id_lang
        );
    }

    public static function getrecDetails($id_contact)
    {
        $sql = 'SELECT * FROM `' . _DB_PREFIX_ . 'contact_product`
        WHERE `id_contact` = ' . (int) $id_contact;
        return DB::getInstance()->executeS($sql);
    }

    public static function updaterec($reply, $id_contact)
    {
        $sql = 'UPDATE `' . _DB_PREFIX_ . 'contact_product`
            SET `reply` = "' . pSQL($reply) . '"
            WHERE `id_contact` = ' . (int) $id_contact;
        return DB::getInstance()->execute($sql);
    }

    public function getProductImg($id)
    {
        $id_image = Product::getCover($id);
        // get Image by id
        $image = new Image($id_image['id_image']);
        // get image full URL
        $image_url = _PS_BASE_URL_ . _THEME_PROD_DIR_ . $image->getExistingImgPath() . ".jpg";
        return $image_url;
    }

    public static function getProductsCollection()
    {
        $sql = new DbQuery();
        $sql->select('`id_product`');
        $sql->from('product');
        return Db::getInstance()->executeS($sql);
    }

    public function getFieldValues($id_contact)
    {
        //** Function to get values from Database and display the values in backoffice
        $sql = new DbQuery();
        $sql->select('f.*');
        $sql->from('fmm_dynamic_contact_product_data', 'f');
        $sql->where('f.id_contacts = ' . (int) $id_contact);
        $row = Db::getInstance()->executeS($sql);
        return $row;
    }
}
