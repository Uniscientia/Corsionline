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

{* START E-INVOICE ORDER ACTION *}
<hr>
<div id="einvoice" class="einvoice">
    <div class="panel">
        <div class="panel-heading">
            <img src="{$ei_module_dir|escape:'html':'UTF-8'}einvoice/logo.gif" />
            {l s='Electronic Invoice' mod='einvoice'}
        </div>
        {if Configuration::get('PS_INVOICE')}
        <div style="padding:0px;" class="panel-body">
            {if $enabled}
            <div class="ei_panel_invoice form-horizontal {if !$invoice_exist}hidden{/if}" data-id="{$invoice_id|intval}" data-type="{$document_type|escape:'html':'UTF-8'}" data-order-id="{$order->id|intval}">
                <div class="col-md-6">
                    <div class="form-group">
                        <span class="col-sm-4 text-right">{l s='Document type' mod='einvoice'}:</span>
                        <div class="col-sm-8">
                            <span class="ei_invoice_type">
                                {if $document_type == 'TD01'}
                                    {l s='TD01 Invoice' mod='einvoice'}
                                {elseif $document_type == 'TD24'}
                                    {l s='TD24 Deferred Invoice - art. 21, comma 4, lett. a' mod='einvoice'}
                                {elseif $document_type == 'TD25'}
                                    {l s='TD25 Deferred Invoice - art. 21, comma 4, lett. b' mod='einvoice'}
                                {elseif $document_type == 'TD04'}
                                    {l s='TD04 Credit Note' mod='einvoice'}
                                {/if}
                            </span>&nbsp;
                            <a class="ei_edit_document_type {if !$can_edit || $document_type == 'TD04'}hidden{/if}" href="#" title="{l s='Edit document type' mod='einvoice'}">
                                <i class="icon-pencil"></i>&nbsp;{l s='Edit' mod='einvoice'}
                            </a>
                        </div>
                    </div>
                    <div class="form-group">
                        <span class="col-sm-4 text-right">{l s='Status' mod='einvoice'}:</span>
                        <div class="col-sm-8">
                            <span class="ei_invoice_status">{html_entity_decode(($invoice_status|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <span class="col-sm-4 text-right">{l s='Number' mod='einvoice'}:</span>
                        <div class="col-sm-8">
                            <span class="ei_invoice_number_formatted">{$invoice_number_formatted|escape:'htmlall':'UTF-8'}</span>&nbsp;
                            <a class="ei_edit_invoice_number {if !$can_edit}hidden{/if}" href="#" title="{l s='Edit invoice number' mod='einvoice'}">
                                <i class="icon-pencil"></i>&nbsp;{l s='Edit' mod='einvoice'}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <span class="col-sm-4 text-right">{l s='Date' mod='einvoice'}:</span>
                        <div class="col-sm-8">
                            <span class="ei_invoice_date">{$invoice_date|escape:'htmlall':'UTF-8'}</span>
                            <a class="ei_edit_invoice_date {if !$can_edit}hidden{/if}" href="#" title="{l s='Edit invoice date' mod='einvoice'}">
                                <i class="icon-pencil"></i>&nbsp;{l s='Edit' mod='einvoice'}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <span class="col-sm-4 text-right">{l s='Date sent' mod='einvoice'}:</span>
                        <div class="col-sm-8">
                            <span class="ei_invoice_date_sent">{$invoice_date_sent|escape:'htmlall':'UTF-8'}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <span class="col-sm-2 text-right">{l s='Additional note' mod='einvoice'}:</span>
                        <div class="col-sm-10">
                            <textarea id="ei_additional_note" name="ei_additional_note" required="required" cols="30" rows="3" class="form-control">{$invoice_additional_notes|escape:'html':'UTF-8'}</textarea>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <button class="btn btn-primary ei_saveadditionalenote pull-right" title="{l s='Save note' mod='einvoice'}">
                        {l s='Save note' mod='einvoice'}
                    </button>
                </div>
            </div>
            <div class="ei_panel_no_invoice col-sm-12 text-center {if $invoice_exist}hidden{/if}">
                <span>{l s='Click the button below to generate electronic invoice' mod='einvoice'}</span>
                <br>
                <div style="margin-top: 10px;">
                    <button class="btn btn-primary ei_generateinvoice" data-type="TD01" title="{l s='Generate the XML invoice' mod='einvoice'}">
                        <img src="{$ei_module_dir|escape:'html':'UTF-8'}einvoice/views/img/xml-file16.png" />
                        {l s='Generate' mod='einvoice'}
                    </button>
                </div>
            </div>
            {else}
            <div class="ei_panel_no_vat_number col-sm-12 text-center">
                <div style="margin-top: 10px;">
                    <span>{l s='You can make invoice only for company with vat number' mod='einvoice'}</span>
                </div>
            </div>
            {/if}
        </div>
        <div class="panel-footer ei_panel_invoice {if !$invoice_exist}hidden{/if}" style="height: auto;">
            {if $enabled}
            <div class="ei_actions text-right">
                <button class="btn btn-danger ei_removeinvoice pull-left" {if !$action_remove}disabled{/if}
                    title="{l s='Remove' mod='einvoice'}">
                    <i class="icon-trash"></i>
                    {l s='Remove' mod='einvoice'}
                </button>
                <button class="btn btn-default ei_regenerateinvoice {if !$enable_regenerate}hidden{/if}" title="{l s='Re-generate' mod='einvoice'}">
                    <i class="icon-rotate-right"></i>
                    {l s='Re-generate' mod='einvoice'}
                </button>
                <button class="btn btn-default ei_uploadinvoice {if !$enable_upload}hidden{/if}" {if !$action_upload}disabled{/if}
                    title="{l s='Upload signed file' mod='einvoice'}">
                    <i class="icon-upload"></i>
                    {l s='Upload signed file' mod='einvoice'}
                </button>
                <button class="btn btn-success ei_generateinvoice {if !$enable_generate}hidden{/if}" data-type="TD01" title="{l s='Generate new invoice' mod='einvoice'}">
                    <img src="{$ei_module_dir|escape:'html':'UTF-8'}einvoice/views/img/xml-file16.png" />
                    {l s='Generate new invoice' mod='einvoice'}
                </button>
                <button class="btn btn-warning ei_creditnote {if !$enable_creditnote}hidden{/if}" title="{l s='Generate credit note' mod='einvoice'}">
                    <i class="icon-money"></i>
                    {l s='Generate credit note' mod='einvoice'}
                </button>
                <button class="btn btn-default ei_viewinvoice" title="{l s='View the invoice' mod='einvoice'}">
                    <i class="icon-eye"></i>
                    {l s='View' mod='einvoice'}
                </button>
                <button class="btn btn-primary ei_sendinvoice {if !$enable_sendinvoice}hidden{/if}" {if !$action_send}disabled{/if}
                    title="{l s='Send to SDI' mod='einvoice'}">
                    <i class="icon-send"></i>
                    {l s='Send' mod='einvoice'}
                </button>
            </div>
            {/if}
        </div>
        {else}
        <div class="panel-body">
            <div class="alert alert-warning"><p>{l s='You have to enable Prestashop Invoices to make Electronic Invoices' mod='einvoice'}</p></div>
        </div>
        {/if}
    </div>
</div>
{* END E-INVOICE ORDER ACTION *}
