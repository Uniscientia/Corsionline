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

{* START E-INVOICE FILEDS BLOCK *}
{if $field_name eq 'eicustomertype'}
<div class="cleafix eicustomertype-line">
    <label>{l s='Customer type' mod='einvoice'}</label>
    <br>
    <div class="radio-inline">
        <label for="eicustomertype0" class="top">
            <input type="radio" name="eicustomertype" id="eicustomertype0" value="0" checked />
            {l s='Private' mod='einvoice'}
        </label>
    </div>
    <div class="radio-inline">
        <label for="eicustomertype1" class="top">
            <input type="radio" name="eicustomertype" id="eicustomertype1" value="1" />
            {l s='Company' mod='einvoice'}
        </label>
    </div>
</div>
{/if}
{if $field_name eq 'eipec'}
<p class="{if $ei_pec_required}required{/if} text eipec{if $inv}_invoice{/if}">
    <label for="eipec{if $inv}_invoice{/if}">{l s='PEC Email' mod='einvoice'} {if $ei_pec_required}<sup>*</sup>{/if}</label>
    <input type="email" name="eipec{if $inv}_invoice{/if}" id="eipec{if $inv}_invoice{/if}" value="{if isset($smarty.post.eipec)}{$smarty.post.eipec|escape:'html':'UTF-8'}{else}{if isset($address->eipec)}{$address->eipec|escape:'html':'UTF-8'}{/if}{/if}" />
</p>
{/if}
{if $field_name eq 'eisdi'}
<p class="{if $ei_sdi_required}required{/if} text eisdi{if $inv}_invoice{/if}">
    <label for="eisdi{if $inv}_invoice{/if}">{l s='SDI Code' mod='einvoice'} {if $ei_sdi_required}<sup>*</sup>{/if}</label>
    <input type="text" name="eisdi{if $inv}_invoice{/if}" id="eisdi{if $inv}_invoice{/if}" value="{if isset($smarty.post.eisdi)}{$smarty.post.eisdi|escape:'html':'UTF-8'}{else}{if isset($address->eisdi)}{$address->eisdi|escape:'html':'UTF-8'}{/if}{/if}" />
</p>
{/if}
{if $field_name eq 'eipa'}
<p class="checkbox">
    <label for="eipa{if $inv}_invoice{/if}">
    <input type="checkbox" name="eipa{if $inv}_invoice{/if}" id="eipa{if $inv}_invoice{/if}" value="1" {if isset($smarty.post.eipa) && $smarty.post.eipa == '1'}checked="checked"{/if} />
    {l s='Public Administration' mod='einvoice'}</label>
</p>
{/if}
{* END E-INVOICE FILEDS BLOCK *}
