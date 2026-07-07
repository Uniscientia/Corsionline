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

class EIAddress extends ObjectModel
{
    /** @var int id_address */
    public $id_address;

    /** @var string pec_email */
    public $pec_email;

    /** @var string sdi_code */
    public $sdi_code;

    /** @var int is_pa */
    public $is_pa;

    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'einvoice_address',
        'primary' => 'id_address',
        'fields' => array(
            'id_address'    => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'),
            'pec_email'     => array('type' => self::TYPE_STRING, 'validate' => 'isEmail'),
            'sdi_code'      => array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'is_pa'         => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'),
        ),
    );
}
