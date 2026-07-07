<?php
class OrderPayment extends OrderPaymentCore
{
    /*
    * module: ba_prestashop_invoice
    * date: 2021-09-27 16:02:54
    * version: 1.1.23
    */
    public function __construct($id = null, $id_lang = null, $id_shop = null)
    {
        self::$definition['fields']['order_reference']['size'] = 32;
        parent::__construct($id, $id_lang, $id_shop);
    }
}
