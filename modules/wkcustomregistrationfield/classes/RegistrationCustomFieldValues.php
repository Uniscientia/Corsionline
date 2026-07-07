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

class RegistrationCustomFieldValues extends ObjectModel
{
    public $id;
    public $cust_id;
    public $inputtype_id;
    public $field_id;
    public $field_value;

    public static $definition = array(
        'table' => 'wk_registration_custom_field_values',
        'primary' => 'id',
        'fields' => array(
            'cust_id' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),
            'inputtype_id' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),
            'field_id' => array('type' => self::TYPE_INT, 'validate' => 'isInt'),
            'field_value' => array('type' => self::TYPE_STRING),
        ),
    );
    /**
     * [insertCustomFieldValue ->storing all the values into database filled by user from front side].
     *
     * @param [type] $cust_id      [customer id]
     * @param [type] $inputtype_id [input id]
     * @param [type] $field_id     [field id]
     * @param [type] $field_value  [values filled by user]
     *
     * @return [type] [true on success otherwise false]
     */
    public function insertCustomFieldValue($cust_id, $inputtype_id, $field_id, $field_value)
    {
        $is_insert = Db::getInstance()->insert('wk_registration_custom_field_values', array(
            'cust_id' => (int) $cust_id,
            'inputtype_id' => (int) $inputtype_id,
            'field_id' => (int) $field_id,
            'field_value' => pSQL($field_value),
        ));
        if ($is_insert) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * [getCustomFieldValueBasedOnCustomer -> fetching all the data based on customer id].
     *
     * @param [type] $cust_id [customer id]
     *
     * @return [type] [array containing table values]
     */
    public function getCustomFieldValueBasedOnCustomer($cust_id)
    {
        $custom_field_values = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field_values`
            WHERE `cust_id` = '.(int) $cust_id
        );
        if (empty($custom_field_values)) {
            return false;
        } else {
            return $custom_field_values;
        }
    }

    /**
     * [getCustomFieldValueBasedOnId -> fetching all the data based on id matched in the table].
     *
     * @param [type] $cust_id [customer id]
     *
     * @return [type] [array containing table values]
     */
    public function getCustomFieldValueBasedOnId($cust_id)
    {
        $custom_field_values = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field_values` WHERE `id` = '. (int)$cust_id
        );
        if (empty($custom_field_values)) {
            return false;
        } else {
            return $custom_field_values;
        }
    }

    /**
     * [getDownloadData -> fetching all the data based on table id].
     *
     * @param [type] $download_id [image/doc id]
     *
     * @return [type] [array containing data where id matched]
     */
    public function getDownloadData($download_id)
    {
        $download_data = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field_values` WHERE `id` = '.(int) $download_id
        );
        if (empty($download_data)) {
            return false;
        } else {
            return $download_data;
        }
    }

    /**
     * [deleteDownloadData -> update field value with 0 means image has deleted].
     *
     * @param [type] $download_id [image/doc id]
     *
     * @return [type] [array containing data where id matched]
     */
    public function deleteDownloadData($download_id)
    {
        $download_data = Db::getInstance()->update(
            'wk_registration_custom_field_values',
            array('field_value' => '0'),
            'id='.(int) $download_id
        );

        if (empty($download_data)) {
            return false;
        } else {
            return true;
        }
    }

    /**
     * [updateCustomFieldValue -> update custom field value entered by customer].
     *
     * @param [type] $id_customer [customer id]
     * @param [type] $inputtype   [input type]
     * @param [type] $field_id    [field id]
     * @param [type] $field_value [value of custom field]
     *
     * @return [type] [return true on success]
     */
    public function updateCustomFieldValue($id_customer, $inputtype, $field_id, $field_value)
    {
        $customFieldValueId = Db::getInstance()->getValue(
            'SELECT `id` FROM `'._DB_PREFIX_.'wk_registration_custom_field_values`
			WHERE `cust_id` ='.(int) $id_customer.'
			AND `field_id` ='.(int) $field_id.'
			AND `inputtype_id` ='.(int) $inputtype
        );
        if ($customFieldValueId) {
            $objCustomFieldValue = new self($customFieldValueId);
        } else {
            $objCustomFieldValue = new self();
        }

        $objCustomFieldValue->field_value = $field_value;
        $objCustomFieldValue->cust_id = $id_customer;
        $objCustomFieldValue->inputtype_id = $inputtype;
        $objCustomFieldValue->field_id = $field_id;
        $objCustomFieldValue->save();
    }

    public function getFileCustomFieldValueBasedOnCustomer($cust_id)
    {
        $custom_field_values = Db::getInstance()->executeS(
            'SELECT * FROM `'._DB_PREFIX_.'wk_registration_custom_field_values`
			    WHERE `cust_id` = '.(int) $cust_id.' AND `inputtype_id` = 5'
        );
        if (empty($custom_field_values)) {
            return false;
        } else {
            return $custom_field_values;
        }
    }

    public function deleteCustomerData($idCustomer)
    {
        if ($this->getFileCustomFieldValueBasedOnCustomer($idCustomer)) {
            foreach ($this->getFileCustomFieldValueBasedOnCustomer($idCustomer) as $data) {
                if ($data) {
                    $file_path = _PS_MODULE_DIR_.'wkcustomregistrationfield/views/img/'.$data['field_value'];
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            }
        }
        if (Db::getInstance()->delete(
            'wk_registration_custom_field_values',
            '`cust_id` = '.(int) $idCustomer
        )) {
            return true;
        }
        return false;
    }
}
