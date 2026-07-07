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

class RegistrationCustomField extends ObjectModel
{
    public $id;
    public $inputtype;
    public $attribute_name;
    public $validation_type;
    public $char_limit;
    public $multiple;
    public $file_type;
    public $asplaceholder;
    public $field_req;
    public $show_in_ac_info;
    public $active;
    /* Lang fields */
    public $label_name;
    public $default_value;

    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'wk_registration_custom_field',
        'primary' => 'id',
        'multilang' => true,
        'fields' => array(
            'inputtype' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),
            'attribute_name' => array('type' => self::TYPE_STRING),
            'validation_type' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),
            'char_limit' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),
            'multiple' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),
            'file_type' => array('type' => self::TYPE_STRING),
            'asplaceholder' => array('type' => self::TYPE_INT,'validate' => 'isInt'),
            'field_req' => array('type' => self::TYPE_INT,'validate' => 'isInt'),
            'show_in_ac_info' => array('type' => self::TYPE_INT,'validate' => 'isInt'),
            'active' => array('type' => self::TYPE_BOOL,'validate' => 'isBool'),
            /* Lang fields */
            'label_name' => array('type' => self::TYPE_STRING, 'lang' => true, 'required' => true),
            'default_value' => array('type' => self::TYPE_STRING, 'lang' => true,),
        ),
    );

    /**
     * [getCustomFieldData -> selecting all data of custom field added by admin].
     *
     * @return [type] [array containg custom field data]
     */
    public function getExistAttrName($attr_name)
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field`
            WHERE attribute_name = "'.pSQL($attr_name).'"'
        );
        if (empty($custom_fields)) {
            return false;
        } else {
            return $custom_fields;
        }
    }

    /**
     * [getCustomFieldData -> selecting all data of custom field added by admin].
     *
     * @return [type] [array containg custom field data]
     */
    public function getCustomFieldData($idLang)
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field` wkrcf
            JOIN `'._DB_PREFIX_.'wk_registration_custom_field_lang` wkrcfl ON (wkrcf.`id` = wkrcfl.`id`)
            WHERE wkrcf.`active` = 1
            AND wkrcfl.`id_lang` =' .(int)$idLang
        );
        if (empty($custom_fields)) {
            return false;
        } else {
            return $custom_fields;
        }
    }

    public function getCustomFieldDataByInputType($inputtype)
    {
        return Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field`
            WHERE `active` = 1
            AND `inputtype` ='.(int)$inputtype
        );
    }

    /**
     * [getCustomFieldData -> selecting all data of custom field where show in account info is activated].
     *
     * @return [type] [array containg custom field data]
     */
    public function getCustomFieldDataShowInAccount()
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field`
            WHERE `show_in_ac_info` = 1 AND `active` = 1 '
        );

        if (empty($custom_fields)) {
            return false;
        } else {
            return $custom_fields;
        }
    }

    /**
     * [getCustomFieldRequiredData -> selecting only active custom field added by admin].
     *
     * @return [type] [array containing active custom field data]
     */
    public function getCustomFieldRequiredData($idLang)
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT wrcf.*, wrcfl.* FROM `'._DB_PREFIX_.'wk_registration_custom_field` AS wrcf
            JOIN `'._DB_PREFIX_.'wk_registration_custom_field_lang` AS wrcfl
                ON (wrcfl.`id` = wrcf.`id` AND wrcfl.`id_lang` = '.(int)$idLang .')
            JOIN `'._DB_PREFIX_.'wk_registration_custom_field_validation` AS wrcfv
                ON (wrcf.`validation_type` = wrcfv.`validation_id`)
            WHERE  wrcf.active = 1
            AND wrcf.field_req = 1'
        );

        if (empty($custom_fields)) {
            return false;
        } else {
            return $custom_fields;
        }
    }

    /**
     * [getCustomFieldShowInAcInfoData -> selecting only active custom and show in a/c info field added by admin].
     *
     * @return [type] [array containing active custom field data]
     */
    public function getCustomFieldShowInAcInfoData($idLang)
    {
        $custom_fields = Db::getInstance()->executeS(
            'SELECT wrcf.*, wrcfl.* FROM `'._DB_PREFIX_.'wk_registration_custom_field` AS wrcf
            JOIN `'._DB_PREFIX_.'wk_registration_custom_field_lang` AS wrcfl
            ON (wrcfl.`id` = wrcf.`id` AND wrcfl.`id_lang` = '.(int)$idLang .')
			JOIN `'._DB_PREFIX_.'wk_registration_custom_field_validation` AS wrcfv
            WHERE (wrcf.validation_type = wrcfv.validation_id )
            AND wrcf.active=1 AND wrcf.field_req=1 AND wrcf.show_in_ac_info=1'
        );
        if (empty($custom_fields)) {
            return false;
        } else {
            return $custom_fields;
        }
    }

    /**
     * [getValidationType -> selecting all validate type for textbox field].
     *
     * @param [type] $vid [field_id]
     *
     * @return [type] [array containing validation type data]
     */
    public function getValidationType($vid)
    {
        $validation_type = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field_validation`
            WHERE validation_id = '.(int) $vid
        );
        if (empty($validation_type)) {
            return false;
        } else {
            return $validation_type;
        }
    }

    /**
     * [getCustomFieldDetails -> selecting all field information to display on customer details in admin side].
     *
     * @param [type] $field_id will contain field id
     *
     * @return [type] [array containing field information data]
     */
    public function getCustomFieldDetails($field_id, $idLang, $showAccount = 1)
    {
        $sql = 'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field` wkrcf
        JOIN `'._DB_PREFIX_.'wk_registration_custom_field_lang` wkrcfl ON (wkrcf.`id` = wkrcfl.`id`)
        WHERE  wkrcf.`id` = '.(int) $field_id.'
        AND active = 1
        AND wkrcfl.`id_lang` = '.(int)$idLang;
        if ($showAccount) {
            $sql .= '  AND show_in_ac_info = 1';
        }
        $field_information = Db::getInstance()->executeS($sql);

        if (empty($field_information)) {
            return false;
        } else {
            return $field_information;
        }
    }
}
