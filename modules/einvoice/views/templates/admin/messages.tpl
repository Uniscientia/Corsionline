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

<table class="table" width="100%">
    <thead>
        <tr>
            <th>{l s='Date' mod='einvoice'}</th>
            <th>{l s='SDI ID' mod='einvoice'}</th>
            <th>{l s='Errors' mod='einvoice'}</th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
    {if $results}
        {foreach from=$results item=result}
        <tr data-message="{$result['id_sdi']|escape:'htmlall':'UTF-8'}">
            <td style="vertical-align:top;width:5%;">{$result['date_receipt']|escape:'htmlall':'UTF-8'}</td>
            <td style="vertical-align:top;width:5%;">{$result['id_sdi']|escape:'htmlall':'UTF-8'}</td>
            {if isset($result.error_list)}
            <td>
                <table cellpadding="0" cellspacing="0" border="0" width="100%">
                    <thead>
                        <tr>
                            <th>{l s='Code' mod='einvoice'}</th>
                            <th>{l s='Description' mod='einvoice'}</th>
                            <th>{l s='Suggestion' mod='einvoice'}</th>
                        </tr>
                    </thead>
                    <tbody>
                    {foreach from=$result.error_list item=message}
                        <tr>
                            <td style="vertical-align:top;width:5%;">{$message->Codice|escape:'htmlall':'UTF-8'}</td>
                            <td style="vertical-align:top;width:45%;">{$message->Descrizione|escape:'htmlall':'UTF-8'}</td>
                            <td style="vertical-align:top;width:50%;">{$message->Suggerimento|escape:'htmlall':'UTF-8'}</td>
                        </tr>
                    {/foreach}
                    </tbody>
                </table>
            </td>
            <td style="vertical-align:top;width:5%;">
                <a href="#" class="delete_message" data-message="{$result['id_sdi']|escape:'htmlall':'UTF-8'}">
                    <i class="icon-trash"> </i>
                </a>
            </td>
            {else}
            <td class="text-center"><span>{l s='No errors found' mod='einvoice'}</span></td>
            {/if}
        </tr>
        {/foreach}
    {else}
        <tr>
            <td class="text-center" colspan="4"><span>{l s='No messages found' mod='einvoice'}</span></td>
        </tr>
    {/if}
    </tbody>
</table>

{if $current_status != 'DELIVERY'}
<hr>
{*
<div class="col-sm-offset-9 col-sm-3">
    <div class="form-group">
        <label class="control-label">{l s='Set status:' mod='einvoice'}</label>
        <select name="status" class="form-control">
        {foreach from=$statuses key=key item=status}
            <option value="{$key|escape:'htmlall':'UTF-8'}" {if $current_status == $key}selected{/if}>{$status|escape:'htmlall':'UTF-8'}</option>
        {/foreach}
        </select>
    </div>
</div>
*}
<div class="form-group">
    <button id="setDelivery" type="button" class="btn btn-warning einvoice_set_status" data-action="delivery" data-from="table" data-id="{$id_invoice|intval}">
        <span>{l s='Force invoice as delivered' mod='einvoice'}</span>
    </button>
    {if $current_status == 'SENT'}
    <button id="setReady" type="button" class="btn btn-warning einvoice_set_status" data-action="ready" data-from="table" data-id="{$id_invoice|intval}">
        <span>{l s='Force invoice as ready' mod='einvoice'}</span>
    </button>
    {/if}
</div>
{/if}
