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

class HTMLTemplateOrderSlip extends HTMLTemplateOrderSlipCore
{
    public function __construct(OrderSlip $order_slip, $smarty)
    {
        parent::__construct($order_slip, $smarty);

        $module = Module::getInstanceByName('einvoice');
        if (isset($module) && $module->active) {
            $einvoice = new EIClass();
            $invoice = $einvoice->getByIDOrder((int)$this->order->id);
            if (isset($invoice) && $invoice->id) {
                $this->date = Tools::displayDate($invoice->invoice_date);
                $this->order->invoice_date = $invoice->invoice_date;
            }
        }
    }

    public function getFilename()
    {
        $module = Module::getInstanceByName('einvoice');
        if (isset($module) && $module->active) {
            $einvoice = new EIClass();
            $invoice = $einvoice->getByIDOrder((int)$this->order->id, true);
            if (isset($invoice) && $invoice->id) {
                return preg_replace('/_+/', '_', preg_replace('/(?![A-Za-z0-9-_])./', '_', (string)$invoice->slip_number_formatted)).'.pdf';
            } else {
                return parent::getFilename();
            }
        } else {
            return parent::getFilename();
        }
    }
}
