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

header('Expires: Sun, 01 Jan 2014 00:00:00 GMT');
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!defined('_PS_VERSION_')) {
    exit;
}

class EinvoiceGetxmlinvoiceModuleFrontController extends ModuleFrontController
{
    public function __construct()
    {
        if (!isset($this->context)) {
            $this->context = Context::getContext();
        }

        parent::__construct();

        $action = (string)Tools::getValue('action');

        if ((string)$action == 'download') {
            $this->downloadInvoice();
        } elseif ((string)$action == 'make_download') {
            $this->downloadInvoice(true);
        } else {
            die;
        }

//        // --------------------------------------------------------------
//        // Notice
//        // --------------------------------------------------------------
//
//        // Create notice
//        $notice = new EsitoCommittente();
//
//        // Set some values from invoice, second body
//        $notice->setValuesFromInvoice($invoice, 2);
//
//        // Set values
//        $notice->setValue('IdentificativoSdI', 1234567);
//        $notice->setValue('Esito', EsitoCommittente::EC01);
//
//        // Set filename from invoice
//        $notice->setFilenameFromInvoice($invoice, '_EC_001');
//
//        // Save notice
//        // $notice->save();
//
//        // XML
//        $xml = $notice->asXML();
//
//        //dump($invoice);
//        die;
    }

    public function downloadInvoice($make = false)
    {
        $id_order = (int)Tools::getValue('id_order');
        $document_type = (string)Tools::getValue('document_type');

        $order = new Order((int)$id_order);
        if (!$order->id) {
            return $this->setError('Invalid order');
        }

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        }

        $filepath = '';
        $eiclass = new EIClass();
        $eiclass = $eiclass->getByIDOrder((int)$order->id, $is_slip);
        if ($eiclass->id) {
            $filename = (string)$eiclass->filename;
            if (!$is_slip) {
                $filepath = _PS_MODULE_DIR_.'einvoice/invoices/'.(string)date('Y', strtotime($order->date_add)).'/'.(string)$filename;
            } else {
                $filepath = _PS_MODULE_DIR_.'einvoice/invoices/'.(string)date('Y', strtotime($order->date_add)).'/credit_note/'.(string)$filename;
            }
            if (!file_exists($filepath)) {
                $make = true;
            }
        } else {
            $make = true;
        }

        if ($make) {
            $invoice = $eiclass->makeInvoice($order->id, $is_slip);
            if (!is_object($invoice)) {
                return $this->setError($invoice);
            }
            $filename = (string)$invoice->getFilename();
            //$xml = $invoice->asXML();

            sleep(2000);
        } else {
            //$xml = Tools::file_get_contents((string)$filepath);
        }
        unset($eiclass);

        //ob_start();
        //ob_clean();
        header('Content-Description: File Transfer');
        header('Content-Type: text/xml; charset=utf-8; Connection: close');
        header('Content-Disposition: attachment; filename="'.basename($filename).'"');
        header('Content-Length: '.filesize($filepath));
        readfile($filepath);
        //echo $xml.PHP_EOL;
        exit;
    }

    private function setError($str)
    {
        echo (string)$str;
        die;
//        $xml = '<error>';
//        $xml .= '<description>'.(string)$str.'</description>';
//        $xml .= '</error>';
//
//        return $xml;
    }
}
