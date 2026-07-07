<?php
class Mail extends MailCore
{
    /*
    * module: ba_prestashop_invoice
    * date: 2021-09-27 16:02:55
    * version: 1.1.23
    */
    public static function Send($id_lang, $template, $subject, $template_vars, $to, $to_name = null, $from = null, $from_name = null, $file_attachment = null, $mode_smtp = null, $template_path = _PS_MAIL_DIR_, $die = false, $id_shop = null, $bcc = null, $replyTo = null)
    {
        if (Module::isEnabled('ba_prestashop_invoice') == false) {
            return parent::Send($id_lang, $template, $subject, $template_vars, $to, $to_name, $from, $from_name, $file_attachment, $mode_smtp, $template_path, $die, $id_shop, $bcc);
        }
        $replyTo;
        $inv_prefix = Configuration::get('PS_INVOICE_PREFIX', $id_lang, null, $id_shop);
        require_once(_PS_MODULE_DIR_ . "ba_prestashop_invoice/includes/helper.php");
        $invHelper = new BAInvoiceHelper();
        if (isset($file_attachment['name'])) {
            if (strpos($file_attachment['name'], $inv_prefix) === 0) {
                $pdf_name = $invHelper->formatInvoiceByFilename($file_attachment['name'], $id_lang, $id_shop);
                $file_attachment['name'] = $pdf_name;
            }
        }
        if (isset($file_attachment['invoice']) && isset($file_attachment['invoice']['name'])) {
            require_once(_PS_MODULE_DIR_ . "ba_prestashop_invoice/includes/helper.php");
            $name = $file_attachment['invoice']['name'];
            $pdf_name = $invHelper->formatInvoiceByFilename($name, $id_lang, $id_shop);
            $file_attachment['invoice']['name'] = $pdf_name;
        }
        if (isset($file_attachment['delivery']) && isset($file_attachment['delivery']['name'])) {
            $name = $file_attachment['delivery']['name'];
            $pdf_name = $invHelper->formatDeliveryByFilename($name, $id_lang, $id_shop);
            $file_attachment['delivery']['name'] = $pdf_name;
        }
        return parent::Send($id_lang, $template, $subject, $template_vars, $to, $to_name, $from, $from_name, $file_attachment, $mode_smtp, $template_path, $die, $id_shop, $bcc);
    }
}
