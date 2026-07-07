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

class CustomFormModel extends ObjectModel
{
    public $id_form;
    public $field_type;
    public $active;
    public $field_required;
    public $field_name;
    public $id_lang;
    public $id_shop;
    public $position;

    public static $definition = array(
        'table' => 'fmm_dynamic_form',
        'primary' => 'id_form',
        'multilang_shop' => true,
        'multilang' => true,
        'fields' => array(
            'id_form' => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'field_type' => array('type' => self::TYPE_STRING, 'required' => true),
            'active' => array('type' => self::TYPE_BOOL, 'validate' => 'isBool'),
            'field_required' => array('type' => self::TYPE_BOOL, 'validate' => 'isBool'),
            'position' => array('type' => self::TYPE_INT),
            'field_name' => array('type' => self::TYPE_STRING, 'lang' => true, 'required' => true),
        ),
    );

    public static function getAllFieldsData($id_lang)
    {
        //** Function to get values from Database and display the values in backoffice
        $sql = new DbQuery();
        $sql->select('df.*, dfl.*');
        $sql->from('fmm_dynamic_form', 'df');
        $sql->innerjoin('fmm_dynamic_form_lang', 'dfl', 'df.id_form=dfl.id_form');
        $sql->where('dfl.id_lang = ' . (int) $id_lang);
        $sql->orderBy('df.position');
        $row = Db::getInstance()->executeS($sql);
        return $row;
    }

    public static function deleteCustomFieldsData($id_product_contact)
    {
        return Db::getInstance()->delete(
            'fmm_dynamic_contact_product_data',
            'id_contacts' . ' = ' . (int) $id_product_contact
        );
    }

    //Positions

    public static function positionOccupied($position)
    {
        if (!$position) {
            return false;
        }

        $sql = 'SELECT * FROM `' . _DB_PREFIX_ . 'fmm_dynamic_form` WHERE position = ' . (int) $position;
        return (bool) DB::getInstance()->getRow($sql);
    }

    public static function getHigherPosition()
    {
        $sql = 'SELECT MAX(`position`) FROM `' . _DB_PREFIX_ . 'fmm_dynamic_form`';
        $position = DB::getInstance()->getValue($sql);
        return (is_numeric($position)) ? $position : -1;
    }

    public function updatePosition($way, $position)
    {
        if (!$res = Db::getInstance()->executeS(
            'SELECT `id_form`, `position`
            FROM `' . _DB_PREFIX_ . 'fmm_dynamic_form`
            WHERE id_form = ' . (int) Tools::getValue('id') . '
            ORDER BY `position` ASC'
        )) {
            return false;
        }

        foreach ($res as $field) {
            if ((int) $field['id_form'] == (int) $this->id) {
                $moved_field = $field;
            }
        }

        if (!isset($moved_field) || !isset($position)) {
            return false;
        }

        // < and > statements rather than BETWEEN operator
        // since BETWEEN is treated differently according to databases
        return Db::getInstance()->execute('
            UPDATE `' . _DB_PREFIX_ . 'fmm_dynamic_form`
            SET `position`= `position` ' . ($way ? '- 1' : '+ 1') . '
            WHERE `position`
            ' . ($way
            ? '> ' . (int) $moved_field['position'] . ' AND `position` <= ' . (int) $position
            : '< ' . (int) $moved_field['position'] . ' AND `position` >= ' . (int) $position))
        && Db::getInstance()->execute('
            UPDATE `' . _DB_PREFIX_ . 'fmm_dynamic_form`
            SET `position` = ' . (int) $position . '
            WHERE `id_form` = ' . (int) $moved_field['id_form']);
    }

    // Module upgrade functions

    public static function upgradeProductContact()
    {
        $return = true;
        if (self::columnExists('quick_request', 'contact_product')) {
            $return = true;
        } else {
            $return = Db::getInstance()->execute('
                ALTER TABLE `' . _DB_PREFIX_ . 'contact_product`
                ADD `quick_request` int(10)
           ');
        }
        if (self::columnExists('files', 'contact_product')) {
            $return = true;
        } else {
            $return = Db::getInstance()->execute('
                ALTER TABLE `' . _DB_PREFIX_ . 'contact_product`
                ADD `files` text
            ');
        }
        if (self::columnExists('field_required', 'fmm_dynamic_form')) {
            $return = true;
        } else {
            $return = Db::getInstance()->execute('
                ALTER TABLE `' . _DB_PREFIX_ . 'fmm_dynamic_form`
                ADD `field_required`   tinyint(1) default 0
            ');
        }
        $return &= Configuration::updateValue('product_contact_registered_users', false);
        $return &= Configuration::updateValue('product_contact_hooks', 0);
        $return &= Configuration::updateValue('PRODUCTCONTACT_FIRST_ENABLE_DISABLE', true);
        $return &= Configuration::updateValue('PRODUCTCONTACT_LAST_ENABLE_DISABLE', true);
        $return &= Configuration::updateValue('PRODUCTCONTACT_EMAIL_ENABLE_DISABLE', true);
        $return &= Configuration::updateValue('PRODUCTCONTACT_PHONE_ENABLE_DISABLE', true);
        $return &= Configuration::updateValue('PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE', true);
        $return &= Configuration::updateValue('PRODUCTCONTACT_FILE_ENABLE_DISABLE', true);
        $return &= Configuration::updateValue('PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE', false);
        $return &= Configuration::updateValue('PRODUCTCONTACT_MAX_FILE_SIZE', 2);
        $return &= Configuration::updateValue('PRODUCTCONTACT_ACCEPTED_FILE_TYPES', 'jpg,gif,png');
        return $return;
    }

    public static function columnExists($column_name, $table_name)
    {
        $columns = Db::getInstance()->ExecuteS('SELECT COLUMN_NAME FROM information_schema.columns
            WHERE table_schema = "' . _DB_NAME_ . '" AND table_name = "' . _DB_PREFIX_ . pSQL($table_name) . '"');
        if (isset($columns) && $columns) {
            foreach ($columns as $column) {
                if ($column['COLUMN_NAME'] == $column_name) {
                    return true;
                }
            }
        }
        return false;
    }
}
