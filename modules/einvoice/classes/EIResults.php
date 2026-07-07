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

class EIResults extends ObjectModel
{
    /** @var int id */
    public $id;

    /** @var int id_invoice */
    public $id_invoice;

    /** @var int id_sdi */
    public $id_sdi;

    /** @var int id_message */
    public $id_message;

    /** @var string reply_to */
    public $reply_to;

    /** @var string filename */
    public $filename;

    /** @var string recipient */
    public $recipient;

    /** @var string error_list */
    public $error_list;

    /** @var datetime date_receipt */
    public $date_receipt;

    /** @var datetime date_disposed */
    public $date_disposed;

    /** @var datetime date_delivery */
    public $date_delivery;

    /** @var int deleted */
    public $deleted;

    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'einvoice_results',
        'primary' => 'id_einvoice_result',
        'fields' => array(
            'id_invoice'    => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt', 'required' => true),
            'id_sdi'        => array('type' => self::TYPE_INT, 'validate' => 'isInt', 'required' => true),
            'id_message'    => array('type' => self::TYPE_INT, 'validate' => 'isInt', 'required' => true),
            'reply_to'      => array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'filename'      => array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'recipient'     => array('type' => self::TYPE_STRING, 'validate' => 'isString', 'allow_null' => true),
            'error_list'    => array('type' => self::TYPE_STRING, 'validate' => 'isString', 'allow_null' => true),
            'date_receipt'  => array('type' => self::TYPE_DATE, 'validate' => 'isDate', 'allow_null' => true),
            'date_disposed' => array('type' => self::TYPE_DATE, 'validate' => 'isDate', 'allow_null' => true),
            'date_delivery' => array('type' => self::TYPE_DATE, 'validate' => 'isDate', 'allow_null' => true),
            'deleted'       => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'),
        ),
    );

    public function getByIDInvoice($id_invoice)
    {
        $this->id =  (int)Db::getInstance()->getValue('
            SELECT `id_einvoice_result`
            FROM `'._DB_PREFIX_.'einvoice_results`
            WHERE `id_invoice` = '.(int)$id_invoice);

        return new EIResults((int)$this->id);
    }

    public static function existMessage($id_sdi)
    {
        return (int)Db::getInstance()->getValue('
            SELECT `id_einvoice_result`
            FROM `'._DB_PREFIX_.'einvoice_results`
            WHERE `id_sdi` = '.(int)$id_sdi);
    }

    public static function getResults()
    {
        $context = Context::getContext();
        $id_shop = (int)$context->shop->id;

        $sql = 'SELECT e.`id_invoice`, e.`type`, e.`document_type`, e.`id_order`, e.`progressive`, e.`filename`, e.`status`, 
            er.`id_sdi`, er.`id_message`, er.`reply_to`, er.`recipient`, er.`error_list`, 
            e.`date_sent`, er.`date_receipt`, er.`date_disposed`, er.`date_delivery`, er.`deleted`
            FROM `'._DB_PREFIX_.'einvoice` e
            INNER JOIN `'._DB_PREFIX_.'einvoice_results` er ON er.`id_invoice` = e.`id_invoice`
            WHERE e.`id_shop` = '.(int)$id_shop.' AND e.`status` IN (\'SENT\', \'DISPOSED\', \'DELIVERY\', \'ERROR\') AND er.`deleted` = 0
            ORDER BY e.`id_invoice`, er.`date_receipt` DESC';

        $result = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);

        return isset($result) ? $result : false;
    }

    public static function getMailResults($id_invoice)
    {
        $context = Context::getContext();
        $id_shop = (int)$context->shop->id;

        $sql = 'SELECT e.`id_invoice`, e.`document_type`, e.`id_order`, e.`progressive`, e.`filename`, e.`status`, 
            er.`id_sdi`, er.`id_message`, er.`reply_to`, er.`recipient`, er.`error_list`, 
            e.`date_sent`, er.`date_receipt`, er.`date_disposed`, er.`date_delivery`, er.`deleted`
            FROM `'._DB_PREFIX_.'einvoice` e
            INNER JOIN `'._DB_PREFIX_.'einvoice_results` er ON er.`id_invoice` = e.`id_invoice`
            WHERE e.`id_shop` = '.(int)$id_shop.' AND er.`deleted` = 0 ';
        if (isset($id_invoice) && $id_invoice > 0) {
            $sql .= 'AND e.`id_invoice` = '.(int)$id_invoice;
        }

        $result = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);

        return isset($result) ? $result : false;
    }

    public static function deleteMessagesByIDInvoice($id_invoice)
    {
        $sql = 'UPDATE `'._DB_PREFIX_.'einvoice_results`
            SET `deleted` = 1
            WHERE `id_invoice` = '.(int)$id_invoice;

        return Db::getInstance(_PS_USE_SQL_SLAVE_)->execute($sql);
    }

    public static function deleteMessage($id_sdi)
    {
        $sql = 'UPDATE `'._DB_PREFIX_.'einvoice_results`
            SET `deleted` = 1
            WHERE `id_sdi` = \''.(string)$id_sdi.'\'';

        return Db::getInstance(_PS_USE_SQL_SLAVE_)->execute($sql);
    }
}
