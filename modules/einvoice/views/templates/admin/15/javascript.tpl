{**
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
*}

<script type="text/javascript">
    var ei_module_dir = '{$ei_module_dir|escape:'htmlall':'UTF-8'}';
    var id_shop = '{$id_shop|intval}';
    var eitoken = '{$eitoken|escape:'htmlall':'UTF-8'}';
    var ei_disable_ps_number = '{l s='WARNING!! If you disable this option, you cannot re-enable it again in future. Are you sure ?' mod='einvoice' js=1}';
    var ei_yes_confirm = '{l s='Yes, I confirm!' mod='einvoice' js=1}';
    var ei_edit_document_type = '{l s='Edit document type' mod='einvoice' js=1}';
    var ei_edit_invoice_number = '{l s='Edit document number' mod='einvoice' js=1}';
    var ei_edit_invoice_date = '{l s='Edit document date' mod='einvoice' js=1}';
    var ei_download_xml = '{l s='Download XML' mod='einvoice' js=1}';
    var ei_download_pdf = '{l s='Download PDF' mod='einvoice' js=1}';
    var ei_remove_invoice = '{l s='Do you want to remove this document ?' mod='einvoice' js=1}';
    var ei_generate_invoice = '{l s='Generate invoice' mod='einvoice' js=1}';
    var ei_generate = '{l s='Generate' mod='einvoice' js=1}';
    var ei_check_email = '{l s='Check email' mod='einvoice' js=1}';
    var ei_send_invoice = '{l s='Send invoice' mod='einvoice' js=1}';
    var ei_send_invoice_ready = '{l s='Invoice ready to be sent.' mod='einvoice' js=1}';
    var ei_send_invoice_sending = '{l s='Sending in progress...' mod='einvoice' js=1}';
    var ei_send_slip = '{l s='Send invoice' mod='einvoice' js=1}';
    var ei_send_slip_ready = '{l s='Invoice ready to be sent.' mod='einvoice' js=1}';
    var ei_send_now = '{l s='Send now' mod='einvoice' js=1}';
    var ei_upload_signed_file = '{l s='Upload signed document' mod='einvoice' js=1}';
    var ei_upload = '{l s='Upload' mod='einvoice' js=1}';
    var ei_select_file = '{l s='Select file' mod='einvoice' js=1}';
    var ei_mail_messages = '{l s='Mail messages' mod='einvoice' js=1}';
    var ei_delete = '{l s='Delete' mod='einvoice' js=1}';
    var ei_delete_message = '{l s='Delete message' mod='einvoice' js=1}';
    var ei_delete_message_id = '{l s='Do you want to delete message id' mod='einvoice' js=1}';
    var ei_change_status = '{l s='Change document status' mod='einvoice' js=1}';
    var ei_change_status_delivery_text = '{l s='Are you sure to change the status as DELIVERED ?' mod='einvoice' js=1}';
    var ei_change_status_ready_text = '{l s='Are you sure to change the status as READY ?' mod='einvoice' js=1}';
    var ei_action_irreversible = '{l s='WARNING !! This action is irreversible.' mod='einvoice' js=1}';
    var ei_change = '{l s='Change' mod='einvoice' js=1}';
    var ei_invoice_export = '{l s='Export Invoices' mod='einvoice' js=1}';
    var ei_export = '{l s='Export' mod='einvoice' js=1}';
    var ei_partial_refund_alert_messages = '{l s='Alert! SDI do not allow partial refunds of an order. Please refund the total order instead and than make a new invoice.' mod='einvoice' js=1}';
    var ei_standard_refund_alert_messages = '{l s='Alert! SDI do not allow to edit a valid electronic invoice and not support partial refunds. Please be sure to select all product, shipping included, before generate the credit slip.' mod='einvoice' js=1}';
    var ei_remove = '{l s='Remove' mod='einvoice' js=1}';
    var ei_error = '{l s='Error' mod='einvoice' js=1}';
    var ei_close = '{l s='Close' mod='einvoice' js=1}';
    var ei_no = '{l s='No' mod='einvoice' js=1}';
    var ei_log_deleted = '{l s='Log deleted' mod='einvoice' js=1}';
    var ei_err_del_log = '{l s='Error deleting log' mod='einvoice' js=1}';
</script>
