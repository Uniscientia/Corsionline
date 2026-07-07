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

class RegistrationCustomFieldValidation extends ObjectModel
{
    public $validation_id;
    public $validation_type;
    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'wk_registration_custom_field_validation',
        'primary' => 'validation_id',
        'fields' => array(
            'validation_type' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),
        ),
    );
    /**
     * [getCustomFieldValidation -> selecting all validation type for display in validation type field].
     *
     * @return [type] [array containg validation type data]
     */
    public function getCustomFieldValidation()
    {
        $custom_fields_type = Db::getInstance()->executeS(
            'SELECT * FROM '._DB_PREFIX_.'wk_registration_custom_field_validation'
        );

        if (empty($custom_fields_type)) {
            return false;
        } else {
            return $custom_fields_type;
        }
    }
}
