<?php
/**
 * E-Invoice
 *
 * @author    Ruggiero Marco
 * @copyright Copyright (c) 2019, PrestaBiz.com
 * @license   End User License Agreement (EULA)
 * @link      http://www.prestabiz.com
 * @email     info@prestabiz.com
 *
 * E' vietata la vendita, la distribuzione e la modifica anche parziale del codice sorgente
 * senza il consenso scritto del produttore.
 */

class EIProductOptions extends ObjectModel
{
    /** @var integer id_product*/
    public $id_product;

    /** @var string exemption_nature */
    public $exemption_nature;

    /** @var integer no_breakdown */
    public $no_breakdown;

    /** @var integer medical_type */
    public $medical_type;

    /** @var string medical_ref */
    public $medical_ref;

    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'einvoice_product_options',
        'primary' => 'id_product',
        'multilang' => false,
        'fields' => array(
            'id_product' =>         array('type' => self::TYPE_INT, 'validate' => 'isunsignedInt', 'required' => true),
            'exemption_nature' =>   array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'no_breakdown' =>       array('type' => self::TYPE_INT, 'validate' => 'isunsignedInt'),
            'medical_type' =>       array('type' => self::TYPE_INT, 'validate' => 'isunsignedInt'),
            'medical_ref' =>        array('type' => self::TYPE_STRING, 'validate' => 'isString'),
        ),
    );

    public static function getProductOptions($id_product = null)
    {
        if (!$id_product) {
            return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
                SELECT `id_product`, `exemption_nature`, `no_breakdown`, `medical_type`, `medical_ref`
                FROM `'._DB_PREFIX_.'einvoice_product_options` 
                ORDER BY `id_product`');
        } else {
            return Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
                SELECT `exemption_nature`, `no_breakdown`, `medical_type`, `medical_ref`
                FROM `'._DB_PREFIX_.'einvoice_product_options` 
                WHERE `id_product` = '.(int)$id_product);
        }
    }

    public static function existsProductOptions($id_product)
    {
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
            SELECT COUNT(*) AS count 
            FROM `'._DB_PREFIX_.'einvoice_product_options` 
            WHERE `id_product` = '.$id_product);
    }

    public function delete()
    {
        if (parent::delete()) {
            Db::getInstance()->execute('DELETE FROM `'._DB_PREFIX_.'einvoice_product_options` WHERE `id_product` = '.(int)$this->id);
            return true;
        }
        return false;
    }
}
