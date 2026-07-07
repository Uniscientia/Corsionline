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

<fieldset id="ei_info">
    <legend><i class="fa fa-info"></i> {l s='Informations' mod='einvoice'}</legend>

    <div class="form-wrapper">
        <div class="block-info">
            {l s='Author' mod='einvoice'} <strong>Ruggiero Marco - by PrestaBiz</strong><br>
            {l s='Read the' mod='einvoice'}&nbsp;
            <a href="{$ei_module_dir|escape:'html':'UTF-8'}einvoice/readme_{$suffix|escape:'html':'UTF-8'}.pdf" target="_blank" download="readme_{$suffix|escape:'html':'UTF-8'}.pdf">
                <img src="{$ei_module_dir|escape:'html':'UTF-8'}einvoice/views/img/pdf.gif"> {l s='Installation guide' mod='einvoice'}
            </a>
            <br/>{l s='If you have any questions about this module, please contact me using' mod='einvoice'} <a href="https://addons.prestashop.com/{$suffix|escape:'html':'UTF-8'}/contact-form.php?id_product=44285" target="_blank">{l s='Addons contact form' mod='einvoice'}</a>
            <br/>{l s='If you bought this module on Addons and you like it, help me to improve it by giving 5 stars in your' mod='einvoice'} 
            <a href="http://addons.prestashop.com/{$suffix|escape:'html':'UTF-8'}/ratings.php" target="_blank">
                {l s='Addons account' mod='einvoice'} > <i class="fa fa-star orange"></i> {l s='RATE MODULE' mod='einvoice'}
            </a>
        </div>
        <div class="block-info">
            {l s='Configure the following cron string to be executed at least each 5 minutes:' mod='einvoice'}<br/>
            &nbsp;&nbsp;&nbsp;
            <font color="#00B015"><strong>{$cron_string|escape:'html':'UTF-8'}</strong></font>
        </div>
        <div class="block-info" style="display:none;">
            <span>{l s='Webservice access' mod='einvoice'}:</span>
            {if !$api_status}
                <span class="invalid">{l s='Invalid' mod='einvoice'}</span>
            {else}
                <span class="valid">{l s='Valid' mod='einvoice'}</span>
            {/if}
        </div>
        {if $hook_status !== false}
        <div class="block-info hook">
            <span>{l s='Hook status' mod='einvoice'}:</span>
            <div class="invalid" style="display:{if $hook_status === 0}inline-block{else}none{/if}">
                {l s='Not installed' mod='einvoice'}.
                <a id="fixhook" href="{$hooklink|escape:'html':'UTF-8'}">{l s='Click here' mod='einvoice'}</a> <span>{l s='to try to fix or read the manual to implement the code manually.' mod='einvoice'}</span>
            </div>
            <div class="valid" style="display:{if $hook_status === 1}inline-block{else}none{/if}">
                {l s='Installed' mod='einvoice'}
            </div>
            <div class="trying" style="display:none">
                {l s='Installing...' mod='einvoice'}
            </div>
        </div>
        {/if}
    </div>
</fieldset>
