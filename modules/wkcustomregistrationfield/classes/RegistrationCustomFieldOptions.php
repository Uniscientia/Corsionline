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

class RegistrationCustomFieldOptions extends ObjectModel
{
    public $id;
    public $inputtype_id;
    /* Lang fields */
    public $left_value;
    public $right_value;
    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'wk_registration_custom_field_options',
        'primary' => 'id',
        'multilang' => true,
        'fields' => array(
            'inputtype_id' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),

            /* Lang fields */
            'left_value' => array('type' => self::TYPE_STRING, 'lang' => true),
            'right_value' => array('type' => self::TYPE_STRING, 'lang' => true),
        ),
    );
    /**
     * [getCustomFieldOptions -> seleting values of values of radiobutton and checkbox].
     *
     * @param [type] $radiotype_id [field_id]
     *
     * @return [type] [array containing checkbox and radiobutton values]
     */
    public function getCustomFieldOptions($radiotype_id)
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field_options`
			WHERE inputtype_id = '.(int) $radiotype_id
        );

        if (empty($custom_fields)) {
            return false;
        } else {
            foreach ($custom_fields as $key => $field) {
                $options = Db::getInstance()->executeS(
                    'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field_options_lang`
                    WHERE id = '.(int) $field['id']
                );

                if ($options) {
                    foreach ($options as $option) {
                        $custom_fields[$key]['left_value'][$option['id_lang']] = $option['left_value'];
                        $custom_fields[$key]['right_value'][$option['id_lang']] = $option['right_value'];
                    }
                }
            }
            return $custom_fields;
        }
    }

    public function getCustomFieldOptionWithIdLang($radiotype_id, $idLang)
    {
        return Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field_options` wkrcfo
            JOIN `'._DB_PREFIX_.'wk_registration_custom_field_options_lang` wkrcfol ON (wkrcfo.`id` = wkrcfol.`id`)
            WHERE wkrcfo.`inputtype_id` = '.(int) $radiotype_id.'
            AND wkrcfol.`id_lang` = '.(int)$idLang
        );
    }

    public function getCustomFieldRadioOptions($extrafield_id, $idLang)
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field_options` wkrcfo
            LEFT JOIN '._DB_PREFIX_.'wk_registration_custom_field_options_lang as wkrcfol
                ON (wkrcfol.`id`=wkrcfo.`id` AND wkrcfol.id_lang = '.(int) $idLang.')
            WHERE inputtype_id = '.(int) $extrafield_id
        );

        if (empty($custom_fields)) {
            return false;
        } else {
            return $custom_fields;
        }
    }

    public function getCustomFieldOptionsJoin($radiotype_id)
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field` AS wrcf
			JOIN `'._DB_PREFIX_.'wk_registration_custom_field_options` AS wrcfo ON wrcf.id = wrcfo.inputtype_id
            WHERE inputtype_id = '.(int) $radiotype_id
        );
        if (empty($custom_fields)) {
            return false;
        } else {
            return $custom_fields;
        }
    }

    public function getCustomFieldOptionIdByCustomFieldId($customFieldId)
    {
        return Db::getInstance()->getValue(
            'SELECT `id` FROM `'._DB_PREFIX_.'wk_registration_custom_field_options`
            WHERE `inputtype_id` = '.(int)$customFieldId
        );
    }

    /**
     * [updateCustomFieldOptions -> updating radiobutton and checkbox value].
     *
     * @param [type] $radiotype_id [field_id]
     * @param [type] $left_value   [first value]
     * @param [type] $right_value  [second value]
     *
     * @return [type] [true , false]
     */
    public function updateCustomFieldOptions($radiotype_id, $left_value, $right_value)
    {
        $custom_update_fields = Db::getInstance()->execute(
            'UPDATE `'._DB_PREFIX_.'wk_registration_custom_field_options`
            SET `left_value` = "'.pSQL($left_value).'", `right_value` = "'.pSQL($right_value).'"
            WHERE inputtype_id = '.(int)$radiotype_id
        );
        if (empty($custom_update_fields)) {
            return false;
        } else {
            return $custom_update_fields;
        }
    }
}
