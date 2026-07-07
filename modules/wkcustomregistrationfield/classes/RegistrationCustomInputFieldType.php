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

class RegistrationCustomInputFieldType extends ObjectModel
{
    public $id;
    public $field_type;
    public $active;
    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'wk_registration_custom_field',
        'primary' => 'id',
        'fields' => array(
            'field_type' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),
            'active' => array('type' => self::TYPE_BOOL,'validate' => 'isBool'),
        ),
    );
    /**
     * [getCustomInputTypeField -> selecting all input field type from table which was stored by default].
     *
     * @return [type] [array containg input field type data]
     */
    public function getCustomInputTypeField()
    {
        $custom_fields_type = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field_type`
            WHERE active = 1'
        );

        if (empty($custom_fields_type)) {
            return false;
        } else {
            return $custom_fields_type;
        }
    }
}
