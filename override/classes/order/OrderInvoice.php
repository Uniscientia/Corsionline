<?php
class OrderInvoice extends OrderInvoiceCore
{
    /*
    * module: ba_prestashop_invoice
    * date: 2021-09-27 16:02:54
    * version: 1.1.23
    */
    public function getInvoiceNumberFormatted($id_lang, $id_shop = null)
    {
        require_once(_PS_MODULE_DIR_ . "ba_prestashop_invoice/includes/helper.php");
        $helper = new BAInvoiceHelper();
        $setting = Configuration::get("invoice_customnumber_setting", null, null, $id_shop);
        $setting = Tools::jsonDecode($setting, true);
        if ($helper->isEnabledCustomNumber('INVOICE') == true) {
            return $helper->formatInvoicebyNumber($this->number, $this->date_add, $id_lang, $id_shop);
        } else {
            return '#'.Configuration::get('PS_INVOICE_PREFIX', $id_lang, null, $id_shop).sprintf('%06d', $this->number);
        }
    }
    /*
    * module: ba_prestashop_invoice
    * date: 2021-09-27 16:02:54
    * version: 1.1.23
    */
    public function getDeliveryNumberFormatted($id_lang, $id_shop = null)
    {
        require_once(_PS_MODULE_DIR_ . "ba_prestashop_invoice/includes/helper.php");
        $helper = new BAInvoiceHelper();
        if ($helper->isEnabledCustomNumber('DELIVERY') == true) {
            return $helper->formatDeliverybyNumber($this->delivery_number, $this->delivery_date, $id_lang, $id_shop);
        } else {
            $pre = Configuration::get('PS_DELIVERY_PREFIX', $id_lang, null, $id_shop);
            return '#'.$pre.sprintf("%06d", $this->delivery_number);
        }
    }
}
