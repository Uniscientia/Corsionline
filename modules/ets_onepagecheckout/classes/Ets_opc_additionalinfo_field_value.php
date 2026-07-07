<?php
/**
 * 2007-2021 ETS-Soft
 *
 * NOTICE OF LICENSE
 *
 * This file is not open source! Each license that you purchased is only available for 1 wesite only.
 * If you want to use this file on more websites (or projects), you need to purchase additional licenses. 
 * You are not allowed to redistribute, resell, lease, license, sub-license or offer our resources to any third party.
 * 
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please contact us for extra customization service at an affordable price
 *
 *  @author ETS-Soft <etssoft.jsc@gmail.com>
 *  @copyright  2007-2021 ETS-Soft
 *  @license    Valid for 1 website (or project) for each purchase of license
 *  International Registered Trademark & Property of ETS-Soft
 */

if (!defined('_PS_VERSION_'))
	exit;
class Ets_opc_additionalinfo_field_value extends ObjectModel
{
    public $id_ets_opc_additionalinfo_field;
    public $id_cart;
    public $value;
    public $file_name;
    public static $definition = array(
		'table' => 'ets_opc_additionalinfo_field_value',
		'primary' => 'id_ets_opc_additionalinfo_field_value',
		'multilang' => false,
		'fields' => array(
            'id_ets_opc_additionalinfo_field' => array('type'=> self::TYPE_INT),
            'id_cart' => array('type'=> self::TYPE_INT),
            'value' => array('type' => self::TYPE_STRING),
            'file_name' => array('type'=>self::TYPE_STRING)
        )
	);
    public	function __construct($id_item = null, $id_lang = null, $id_shop = null)
	{
		parent::__construct($id_item, $id_lang, $id_shop);
        $this->context= Context::getContext();
	}
    public function delete()
    {
        if(parent::delete())
        {
            if($this->value && file_exists(_PS_ETS_OPC_UPLOAD_DIR_.$this->value))
            {
                $field = new Ets_opc_additionalinfo_field($this->id_ets_opc_additionalinfo_field);
                if($field->type=='file')
                    @unlink(_PS_ETS_OPC_UPLOAD_DIR_.$this->value);
                
            }
        }
    }
    public static function getIdByField($id_field,$id_cart)
    {
        return Db::getInstance()->getValue('SELECT id_ets_opc_additionalinfo_field_value FROM `'._DB_PREFIX_.'ets_opc_additionalinfo_field_value` WHERE id_cart="'.(int)$id_cart.'"'.($id_field ? ' AND id_ets_opc_additionalinfo_field="'.(int)$id_field.'"':''));
    }
 }