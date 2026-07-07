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

if (!defined('_PS_VERSION_')) {
    exit;
}

class AdminEinvoiceController extends ModuleAdminController
{
    public $instant_search;
    public $ajax_search;

    public function __construct()
    {
        $this->bootstrap = true;
        $this->table = 'einvoice';
        $this->className = 'EIClass';
        $this->lang = false;
        $this->explicitSelect = true;

        parent::__construct();

        $this->allow_export = false;
        $this->deleted = false;

        $this->context = Context::getContext();

        $this->default_form_language = $this->context->language->id;
        $id_shop = (int)$this->context->shop->id;

        $this->_select = ' o.id_order, a.id_invoice, a.id_shop, a.id_invoice AS id_einvoice,
            a.status AS invoice_status, a.date_sent AS invoice_sent, o.id_order AS actions, a.type, a.archived,
            o.invoice_number AS orig_invoice_number, a.invoice_number_formatted, 
            a.slip_number, a.slip_number_formatted, a.invoice_date ';
        $this->_join = 'LEFT JOIN '._DB_PREFIX_.'orders o ON o.id_order = a.id_order';
        if (Shop::isFeatureActive()) {
            $this->_where = 'AND a.id_shop = '.(int)$id_shop;
        }
        $this->_defaultOrderBy = 'a.id_invoice';
        $this->_defaultOrderWay = 'DESC';
        $this->_use_found_rows = true;

        $this->fields_list = array(
            'reference' => array(
                'title' => $this->l('Order ref.'),
                'type' => 'text',
                'orderby' => true,
                'havingFilter' => true,
                'callback' => 'setRowID',
                'remove_onclick' => true,
                'class' => 'ei_reference text-nowrap'
            ),
            'document_type' => array(
                'title' => $this->l('Type'),
                'type' => 'text',
                'havingFilter' => true,
                'callback' => 'setDocumentType',
                'remove_onclick' => true,
                'class' => 'ei_document_type'
            ),
            'orig_invoice_number' => array(
                'title' => $this->l('PS Doc. number'),
                'type' => 'text',
                'orderby' => true,
                'havingFilter' => true,
                'callback' => 'setPSInvoiceNumber',
                'remove_onclick' => true,
                'class' => 'ei_ps_invoice_number'
            ),
            'invoice_number_formatted' => array(
                'title' => $this->l('Doc. number'),
                'type' => 'text',
                'orderby' => true,
                'havingFilter' => true,
                'callback' => 'setDocumentNumber',
                'remove_onclick' => true,
                'class' => 'ei_invoice_number'
            ),
            'type' => array(
                'title' => $this->l('Customer type'),
                'type' => 'text',
                'orderby' => true,
                'havingFilter' => true,
                'callback' => 'setInvoiceType',
                'remove_onclick' => true,
                'class' => 'ei_type'
            ),
            'total_paid' => array(
                'title' => $this->l('Total'),
                'type' => 'text',
                'class' => 'fixed-width-sm',
                'align' => 'text-right',
                'orderby' => true,
                'havingFilter' => true,
                'callback' => 'setOrderCurrency',
                'remove_onclick' => true,
                'class' => 'ei_total_paid'
            ),
            'invoice_status' => array(
                'title' => $this->l('Status'),
                'type' => 'text',
                'align' => 'text-right invoice-status',
                'orderby' => true,
                'havingFilter' => true,
                'callback' => 'setInvoiceStatus',
                'remove_onclick' => true,
                'class' => 'ei_invoice_status'
            ),
            'invoice_date' => array(
                'title' => $this->l('Invoice Date'),
                'type' => 'datetime',
                'align' => 'text-right',
                'remove_onclick' => true,
                'class' => 'ei_invoice_date',
                'filter_key' => 'o!invoice_date',
            ),
            'invoice_sent' => array(
                'title' => $this->l('Sent'),
                'type' => 'datetime',
                'align' => 'text-right',
                'remove_onclick' => true,
                'class' => 'ei_invoice_sent',
                'filter_key' => 'a!date_sent',
            ),
            'id_order' => array(
                'title' => $this->l('XML Invoice'),
                'align' => 'text-center',
                'callback' => 'getXMLIcons',
                'orderby' => false,
                'search' => false,
                'remove_onclick' => true,
                'class' => 'ei_id_order'
            ),
            'actions' => array(
                'title' => $this->l('Actions'),
                'align' => 'text-right',
                'callback' => 'getActions',
                'orderby' => false,
                'search' => false,
                'remove_onclick' => true,
                'class' => 'ei_actions'
            ),
        );
    }

    public function initPageHeaderToolbar()
    {
        if (empty($this->display)) {
            $this->page_header_toolbar_btn['ei_check_mail'] = array(
                'href' => '#',
                'desc' => $this->l('Check Mail', null, null, false),
                'icon' => 'process-icon-refresh'
            );
            $this->page_header_toolbar_btn['einvoice-export'] = array(
                'href' => '#',
                'desc' => $this->l('Export Invoices', null, null, false),
                'icon' => 'process-icon-export'
            );
        }

        parent::initPageHeaderToolbar();
    }

    public function initToolbar()
    {
        if (version_compare(_PS_VERSION_, '1.6', '<')) {
            if (empty($this->display)) {
                $this->toolbar_btn['ei_check_mail'] = array(
                    'href' => '#',
                    'desc' => $this->l('Check Mail', null, null, false),
                );
                $this->toolbar_btn['einvoice-export'] = array(
                    'href' => '#',
                    'desc' => $this->l('Export Invoices', null, null, false),
                );
            }
        }
        parent::initToolbar();
        unset($this->toolbar_btn['new']);
    }

    public function setMedia($isNewTheme = false)
    {
        if (version_compare(_PS_VERSION_, '1.7', '<')) {
            parent::setMedia();
        } else {
            parent::setMedia($isNewTheme);
        }

        $this->addJqueryPlugin('datepicker');
        if (version_compare(_PS_VERSION_, '1.5.6.0', '>=') && version_compare(_PS_VERSION_, '1.6', '<')) {
            $this->addCSS(_MODULE_DIR_.'einvoice/views/css/bootstrap/ei-bootstrap.css');
            $this->addCSS(_MODULE_DIR_.'einvoice/views/css/font-awesome.min.css');
        }
        $this->addCSS(_MODULE_DIR_.'einvoice/views/css/jquery-confirm.min.css');
        $this->addJS(_MODULE_DIR_.'einvoice/views/js/jquery-confirm.js');
    }

    public function renderList()
    {
        $this->display = null;

        //$this->displayInformation('');
        //$this->displayWarning('');

        $this->context->smarty->assign(array(
            'ei_module_dir' => _MODULE_DIR_,
            //'eitoken' => Tools::getAdminTokenLite('AdminModules'),
        ));

        return parent::renderList();
    }

    public function setRowID($reference, $tr)
    {
        $id_order = (int)$tr['id_order'];

        if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
            $link = $this->context->link->getAdminLink('AdminOrders', true, array('action' => 'vieworder', 'id_order' => $id_order));
        } else {
            $link = $this->context->link->getAdminLink('AdminOrders', true).'&id_order='.(int)$id_order.'&vieworder';
        }

        return (string)$id_order.' - <a href="'.(string)$link.'" data-from="table" data-id="'.(int)$tr['id_invoice'].'" data-type="'.(string)$tr['document_type'].'" data-order-id="'.(int)$id_order.'" target="_blank"><span>'.(string)$reference.'</span></a>';
    }

    public function setDocumentType($type)
    {
        if ($type == 'TD01') {
            $desc = $this->l('TD01 Invoice');
        } elseif ($type == 'TD24') {
            $desc = $this->l('TD24 Deferred Invoice - art. 21, comma 4, lett. a');
        } elseif ($type == 'TD25') {
            $desc = $this->l('TD25 Deferred Invoice - art. 21, comma 4, lett. b');
        } elseif ($type == 'TD04') {
            $desc = $this->l('TD04 Credit Note');
        }
        return $desc;
    }

    public function setPSInvoiceNumber($number, $tr)
    {
        $id_lang = (int)Configuration::get('PS_LANG_DEFAULT', null, null, $this->context->shop->id);

        if (in_array((string)$tr['document_type'], array('TD01', 'TD24', 'TD25'))) {
            $order_invoice = EIClass::getInvoiceByOrder((int)$tr['id_order'], (string)$tr['invoice_date']);

            return $order_invoice->getInvoiceNumberFormatted((int)$id_lang);
        } elseif ((string)$tr['document_type'] == 'TD04') {
            return EIClass::getCreditSlipByNumber((int)$number, (string)$tr['invoice_date']);
        }
    }

    public function setDocumentNumber($number, $tr)
    {
        if (in_array((string)$tr['document_type'], array('TD01', 'TD24', 'TD25'))) {
            if (!(int)Configuration::get('EI_INVOICE_PS_FORMAT', null, null, (int)$tr['id_shop'])) {
                return !empty($tr['invoice_number_formatted']) ? (string)$tr['invoice_number_formatted'] : '--';
            } else {
                return !empty($number) ? $number : '--';
            }
        } elseif ((string)$tr['document_type'] == 'TD04') {
            return !empty($tr['slip_number_formatted']) ? (string)$tr['slip_number_formatted'] : '--';
        }
    }

    public function setInvoiceType($type)
    {
        if ($type == 'FPA12') {
            $desc = $this->l('Public Administration');
        } elseif ($type == 'FPR12') {
            $desc = $this->l('Private / Company');
        }
        return $desc;
    }

    public function setOrderCurrency($price, $tr)
    {
        $order = new Order($tr['id_order']);

        if (in_array((string)$tr['document_type'], array('TD01', 'TD24', 'TD25'))) {
            return Tools::displayPrice($price, (int)$order->id_currency);
        } elseif ((string)$tr['document_type'] == 'TD04') {
            return Tools::displayPrice(-$price, (int)$order->id_currency);
        }
    }

    public function setInvoiceStatus($status)
    {
        return EIClass::getStatus($status);
    }

    public function getXMLIcons($id_order, $tr)
    {
        static $valid_order_state = array();

        $order = new Order($id_order);
        if (!Validate::isLoadedObject($order)) {
            return '';
        }

        if (!isset($valid_order_state[$order->current_state])) {
            $valid_order_state[$order->current_state] = Validate::isLoadedObject($order->getCurrentOrderState());
        }

        if (!$valid_order_state[$order->current_state]) {
            return '';
        }

        $id_shop = (int)$this->context->shop->id;

        $ei_invoice_in_table = (int)Configuration::get('EI_INVOICE_BUTTON_TABLE', null, null, $id_shop);

        $this->context->smarty->assign(array(
            'ei_module_dir' => _MODULE_DIR_,
            'ei_invoice_in_table' => (int)$ei_invoice_in_table,
            'order' => $order,
            'tr' => $tr,
        ));

        if (version_compare(_PS_VERSION_, '1.6', '<')) {
            return $this->context->smarty->fetch(dirname(__FILE__).'/../../views/templates/admin/15/_get_xml_icon.tpl');
        } else {
            return $this->context->smarty->fetch(dirname(__FILE__).'/../../views/templates/admin/_get_xml_icon.tpl');
        }
    }

    public function getActions($id_order, $tr)
    {
        $invoice = new EIClass();
        $invoice = $invoice->getByIDOrder((int)$id_order);

        $is_slip = false;
        if ((string)$invoice->document_type == 'TD04') {
            $is_slip = true;
        }

        $actions = EIClass::getActionsByStatus((string)$tr['invoice_status'], (string)$invoice->type, $is_slip);

        if ((int)$tr['archived'] == 1) {
            $actions['enable_regenerate'] = false;
            $actions['enable_upload'] = false;
            $actions['enable_sendinvoice'] = false;
            $actions['action_upload'] = false;
            $actions['action_send'] = false;
        }

        $this->context->smarty->assign(array(
            'enable_regenerate' => (bool)$actions['enable_regenerate'],
            'enable_upload' => (bool)$actions['enable_upload'],
            'enable_sendinvoice' => (bool)$actions['enable_sendinvoice'],
            'action_upload' => (bool)$actions['action_upload'],
            'action_send' => (bool)$actions['action_send'],
            'id_order' => (int)$id_order,
            'tr' => $tr,
        ));

        if (version_compare(_PS_VERSION_, '1.5.6.0', '>=') && version_compare(_PS_VERSION_, '1.6', '<')) {
            return $this->context->smarty->fetch(dirname(__FILE__).'/../../views/templates/admin/15/_get_action_icons.tpl');
        } else {
            return $this->context->smarty->fetch(dirname(__FILE__).'/../../views/templates/admin/_get_action_icons.tpl');
        }
    }
}
