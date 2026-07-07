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

{* Generate HTML code for get actions icons with link *}
<div class="text-nowrap">
    <span class="btn-group-action action-regenerate {if !$enable_regenerate}d-none{/if}">
        <span class="btn-group">
            <button class="btn btn-default ei_regenerateinvoice" 
                title="{if $tr['document_type'] == 'TD01'}{l s='Re-generate invoice' mod='einvoice'}{elseif $tr['document_type'] == 'TD04'}{l s='Re-generate credit note' mod='einvoice'}{/if}">
                <i class="icon-rotate-right"></i>
            </button>
        </span>
    </span>
    <span class="btn-group-action action-upload {if !$enable_upload}d-none{/if}">
        <span class="btn-group">
            <button class="btn btn-default ei_uploadinvoice" {if !$action_upload}disabled{/if}
                title="{if $tr['document_type'] == 'TD01'}{l s='Upload signed invoice' mod='einvoice'}{elseif $tr['document_type'] == 'TD04'}{l s='Upload signed credit note' mod='einvoice'}{/if}">
                <i class="icon-upload"></i>
            </button>
        </span>
    </span>
    <span class="btn-group-action action-send {if !$enable_sendinvoice}d-none{/if}">
        <span class="btn-group">
            <button class="btn btn-default ei_sendinvoice" {if !$action_send}disabled{/if}
                title="{if $tr['document_type'] == 'TD01'}{l s='Send invoice to SDI' mod='einvoice'}{elseif $tr['document_type'] == 'TD04'}{l s='Send credit note to SDI' mod='einvoice'}{/if}">
                <i class="icon-send"></i>
            </button>
        </span>
    </span>
</div>
