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

{if $eiresults}
<div id="ei_documentlist" class="row">
    <table class="table table-striped">
        <thead>
            <tr>
                <th class="text-center">{l s='Type' mod='einvoice'}</th>
                <th class="text-center">{l s='Number' mod='einvoice'}</th>
                <th class="text-center">{l s='Date' mod='einvoice'}</th>
                <th class="text-center">&nbsp;</th>
            </tr>
        </thead>
        <tbody>
            {foreach from=$eiresults item=eiresult}
            <tr>
                <td class="text-center">{$eiresult['type']|escape:'htmlall':'UTF-8'}</td>
                <td class="text-center">{$eiresult['number']|escape:'htmlall':'UTF-8'}</td>
                <td class="text-center">{$eiresult['date']|escape:'htmlall':'UTF-8'}</td>
                <td class="text-center">
                    <a href="#" class="ei_viewinvoice" data-from="history"
                       data-id="{$eiresult['id_invoice']|intval}"
                       data-type="{$eiresult['document_type']|escape:'html':'UTF-8'}"
                       data-order-id="{$eiresult['id_order']|intval}">
                        {l s='Show' mod='einvoice'}
                    </a>
                </td>
            </tr>
            {/foreach}
        </tbody>
    </table>
</div>
{/if}
