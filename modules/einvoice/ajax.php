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

require_once(dirname(__FILE__).'/../../config/config.inc.php');
require_once(dirname(__FILE__).'/../../init.php');

$ei = Module::getInstanceByName('einvoice');
if ($ei->active) {
    $action = (string)Tools::getValue('action');
    $token = (string)Tools::getValue('token');
    $eitoken = (string)Tools::getAdminToken('einvoice');

    if ($token == $eitoken) {
        if ($action == 'testmail') {
            $ret = $ei->testMail();
        } elseif ($action == 'states') {
            $ret = $ei->getStates();
        } elseif ($action == 'getdata') {
            $ret = $ei->getDocumentData();
        } elseif ($action == 'getlist') {
            $ret = $ei->getDocumentList();
        } elseif ($action == 'checkmail') {
            $ret = $ei->checkMail();
        } elseif ($action == 'setstatus') {
            $ret = $ei->setInvoiceStatus();
        } elseif ($action == 'clearprogress') {
            $ret = $ei->clearProgress();
        } elseif ($action == 'exportinvoices') {
            $ret = $ei->exportInvoices();
        } elseif ($action == 'sendmail') {
            $id_order = (int)Tools::getValue('id_order');
            $document_type = (string)Tools::getValue('document_type');
            $ret = $ei->sendMail($id_order, $document_type);
        } elseif ($action == 'uploadfile') {
            $ret = $ei->uploadSignedFile();
        } elseif ($action == 'getmailresults') {
            $ret = $ei->getMailResults();
        } elseif ($action == 'deletemessage') {
            $ret = $ei->deleteMessage();
        } elseif ($action == 'editdocumenttype') {
            $ret = $ei->changeDocumentType();
        } elseif ($action == 'editinvoicenumber') {
            $ret = $ei->changeInvoiceNumber();
        } elseif ($action == 'editinvoicedate') {
            $ret = $ei->changeInvoiceDate();
        } elseif ($action == 'getinvoice') {
            $ret = $ei->getInvoice();
        } elseif ($action == 'showinvoice') {
            $ret = $ei->showInvoice();
        } elseif ($action == 'saveadditionalenote') {
            $ret = $ei->saveadditionalenote();
        } elseif ($action == 'regenerateinvoice') {
            $ret = $ei->regenerateInvoice();
        } elseif ($action == 'generatecreditnote') {
            $ret = $ei->generateCreditNote();
        } elseif ($action == 'removeinvoice') {
            $ret = $ei->removeInvoice();
        } elseif ($action == 'fixhook') {
            $ret = array('success' => true);
        } elseif ($action == 'clearlog') {
            $ret = $ei->clearLogs(Tools::getValue('logfile'));
        } else {
            $ret = array('success' => false);
        }
    } else {
        $ret = array('success' => false, 'text' => 'Invalid Token');
    }
    die(Tools::jsonEncode($ret));
} else {
    die('Module is not active');
}
exit;
