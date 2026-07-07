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

{* Generate HTML code for get XML Invoice Icon with link *}
{if Configuration::get('PS_INVOICE') && $order->invoice_number}
<div style="display: inline-block;width: 90px;">
    {if $ei_invoice_in_table}
	<span class="btn-group action-download">
		<a class="btn btn-default _blank" href="#"
            title="{if $tr['document_type'] == 'TD04'}{l s='Get the XML credit note' mod='einvoice'}{else}{l s='Get the XML invoice' mod='einvoice'}{/if}">
            <img src="{$ei_module_dir|escape:'html':'UTF-8'}einvoice/views/img/xml-file16.png" />
		</a>
	</span>
    {/if}
    <span class="btn-group action-view">
        <a class="btn btn-default" href="#"
            title="{if $tr['document_type'] == 'TD04'}{l s='View the credit note' mod='einvoice'}{else}{l s='View the invoice' mod='einvoice'}{/if}">
            <i class="fa fa-eye"></i>
		</a>
    </span>
</div>
{/if}
