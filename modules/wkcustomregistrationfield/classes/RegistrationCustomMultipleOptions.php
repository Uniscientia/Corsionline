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

class RegistrationCustomMultipleOptions extends ObjectModel
{
    public $id;
    public $inputtype_id;

    /* Lang fields */
    public $display_value;

    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'wk_registration_custom_multiple_options',
        'primary' => 'id',
        'multilang' => true,
        'fields' => array(
            'inputtype_id' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),

            /* Lang fields */
            'display_value' => array('type' => self::TYPE_STRING, 'lang' => true),
            ),
        );
    /**
     * [getCustomDropdownOptions -> selecting dropdown values].
     *
     * @param [type] $radiotype_id [field_id]
     *
     * @return [type] [array containing all values of dropdown list]
     */
    public function getCustomDropdownOptions($radiotype_id)
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_multiple_options`
			WHERE inputtype_id = '.(int) $radiotype_id
        );

        if (empty($custom_fields)) {
            return false;
        } else {
            foreach ($custom_fields as $key => $field) {
                $options = Db::getInstance()->executeS(
                    'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_multiple_options_lang`
                    WHERE id = '.(int) $field['id']
                );

                if ($options) {
                    foreach ($options as $option) {
                        $custom_fields[$key]['display_value'][$option['id_lang']] = $option['display_value'];
                    }
                }
            }
            return $custom_fields;
        }
    }

    public function getCustomDropdownOptionsWithLang($radiotype_id, $idLang)
    {
        return Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_multiple_options` wkrcmo
            JOIN `'._DB_PREFIX_.'wk_registration_custom_multiple_options_lang` wkrcmol ON (wkrcmo.`id` = wkrcmol.`id`)
            WHERE wkrcmo.`inputtype_id` = '. (int) $radiotype_id.'
            AND wkrcmol.`id_lang` = '.(int)$idLang
        );
    }

    public function getCustomFieldOptionByInputId($extraFieldId, $idLang)
    {
        $extrafieldoptions = Db::getInstance()->executeS(
            'SELECT * FROM '._DB_PREFIX_.'wk_registration_custom_multiple_options wkrcmo
            LEFT JOIN '._DB_PREFIX_.'wk_registration_custom_multiple_options_lang as wkrcmol
                ON (wkrcmol.`id`=wkrcmo.`id` AND wkrcmol.`id_lang` = '.(int) $idLang.')
            where wkrcmo.`inputtype_id` ='.(int) $extraFieldId
        );

        if (empty($extrafieldoptions)) {
            return false;
        } else {
            return $extrafieldoptions;
        }
    }

    /**
     * [deleteCustomDropDownField -> deleting custom field add by admin in dropdown field].
     *
     * @param [type] $radiotype_id [Field_id]
     *
     * @return [type] [true,false]
     */
    public function deleteCustomDropDownField($radiotype_id, $exclude = array())
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT * from `'._DB_PREFIX_.'wk_registration_custom_multiple_options`
			WHERE inputtype_id = '.(int) $radiotype_id
        );
        if ($custom_fields) {
            foreach ($custom_fields as $option) {
                if (!in_array($option['id'], $exclude)) {
                    $delete = Db::getInstance()->delete(
                        'wk_registration_custom_multiple_options_lang',
                        'id = '.(int) $option['id']
                    );
                    $delete = Db::getInstance()->delete(
                        'wk_registration_custom_multiple_options',
                        'id = '.(int) $option['id']
                    );
                    if ($delete) {
                        return true;
                    }
                }
            }
        }
        return false;
    }

    public function deleteCustomDropDownFieldById($radiotype_id)
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT * from `'._DB_PREFIX_.'wk_registration_custom_multiple_options`
			WHERE inputtype_id = '.(int) $radiotype_id
        );

        if ($custom_fields) {
            foreach ($custom_fields as $option) {
                $delete = Db::getInstance()->delete(
                    'wk_registration_custom_multiple_options_lang',
                    'id = '.(int) $option['id']
                );
            }
            $delete = Db::getInstance()->delete(
                'wk_registration_custom_multiple_options',
                'inputtype_id = '.(int) $radiotype_id
            );
            if ($delete) {
                return true;
            }
        }
        return false;
    }

    /**
     * [insertCustomDropDownField -> inserting dropdown values into table].
     *
     * @param [type] $radiotype_id   [Field_id]
     * @param [type] $dropdown_value [dropdown_values which will appear in dropdown list]
     *
     * @return [type] [true,false]
     */
    public function insertCustomDropDownField($radiotype_id, $dropdown_value)
    {
        $custom_fields = Db::getInstance()->execute(
            'INSERT INTO `'._DB_PREFIX_.'wk_registration_custom_multiple_options`
            (inputtype_id, display_value) VALUES ("'.(int)$radiotype_id.'", "'.pSQL($dropdown_value).'")'
        );
        if (empty($custom_fields)) {
            return false;
        } else {
            return $custom_fields;
        }
    }

    public static function updateDropdownOptionValue($id, $idLang, $val)
    {
        $sql = 'UPDATE `'._DB_PREFIX_.'wk_registration_custom_multiple_options_lang`
        SET `display_value` = \''.pSQL($val)
        .'\' WHERE `id` = '.(int)$id.' AND `id_lang` = '.(int)$idLang;
        return Db::getInstance()->execute($sql);
    }
}
