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

class RegistrationCustomFieldFileAssociation extends ObjectModel
{
    public $id;
    public $inputtype_id;
    public $file_type;
    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'wk_registration_custom_file_association',
        'primary' => 'id',
        'fields' => array(
            'inputtype_id' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),
            'file_type' => array('type' => self::TYPE_STRING),
        ),
    );
}
