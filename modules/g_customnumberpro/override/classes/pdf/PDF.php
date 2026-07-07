<?php
/**
* This file will override class PDFCore. Do not modify this file if you want to upgrade the module in future
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright 2017 Globo ., Jsc
* @license   please read license in file license.txt
* @link      http://www.globosoftware.net
*/

class PDF extends PDFCore
{
    public function render($display = true)
    {
        if(Module::isInstalled('g_customnumberpro') && Module::isEnabled('g_customnumberpro')){
        $render = false;
        $this->pdf_renderer->setFontForLang(Context::getContext()->language->iso_code);
        foreach ($this->objects as $object) {
            $this->pdf_renderer->startPageGroup();
            $template = $this->getTemplateObject($object);
            if (!$template) {
                continue;
            }

            if (empty($this->filename)) {
                if (count($this->objects) > 1) {
                    $this->filename = $template->getBulkFilename();
                }else{
                    if(Module::isInstalled('g_customnumberpro') && Module::isEnabled('g_customnumberpro') && get_class($object) == 'OrderInvoice'){
    			         $invoiceObj = Module::getInstanceByName('g_customnumberpro');
                         $templatetype =  get_class($template);
                         if($templatetype == 'HTMLTemplateInvoice'){
                            $title = $invoiceObj->formatNumber('I',$template->order_invoice->number,$template->order_invoice);
                            $template->title = $title;
                            $this->filename = preg_replace('/[^A-Za-z0-9\-\.]/', '-', $title. '.pdf');
                         }elseif($templatetype == 'HTMLTemplateDeliverySlip'){
                            $title = $invoiceObj->formatNumber('D',$template->order_invoice->delivery_number,$template->order_invoice);
                            $template->title = $title;
                            $this->filename = preg_replace('/[^A-Za-z0-9\-\.]/', '-', $title. '.pdf');
                         }
    			    }else
    				    $this->filename = $template->getFilename();
                }
            }
            $template->assignHookData($object);

            $this->pdf_renderer->createHeader($template->getHeader());
            $this->pdf_renderer->createFooter($template->getFooter());
            $this->pdf_renderer->createPagination($template->getPagination());
            $this->pdf_renderer->createContent($template->getContent());
            $this->pdf_renderer->writePage();
            $render = true;

            unset($template);
        }

        if ($render) {
            // clean the output buffer
            if (ob_get_level() && ob_get_length() > 0) {
                ob_clean();
            }
            return $this->pdf_renderer->render($this->filename, $display);
        }
        }else{
            return parent::render($display);
        }
    }
}
?>