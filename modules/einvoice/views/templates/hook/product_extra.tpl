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

{if $id_product == 0}
    <div class="alert alert-warning">
        <button class="close" data-dismiss="alert" type="button">×</button>
        {l s='There is 1 alert' mod='einvoice'}
        <ul id="seeMore" style="display:block;">
            <li>{l s='You must save this product before adding custom options.' mod='einvoice'}</li>
        </ul>
    </div>
{else}
    <div id="product-einvoice-custom-parameter" class="panel product-tab">
        <h3 class="tab">
            {l s='Custom product parameters' mod='einvoice'}
        </h3>
        <div class="container-fluid">
            <div class="form-group row">
                <label class="control-label col-sm-5 col-md-4 col-lg-3">{l s='Exemption nature' mod='einvoice'}</label>
                <select name="ei_exemption_nature" class="col-sm-5 col-md-4 custom-select select2">
                {foreach from=$tax_nature item=value}
                    <option value="{$value['id']|escape:'htmlall':'UTF-8'}" {if $ei_options['exemption_nature'] == $value['id']}selected{/if}>{$value['name']|escape:'htmlall':'UTF-8'}</option>
                {/foreach}
                </select>
            </div>
            <div class="clear"></div>
            <div class="form-group row">
                <label class="control-label col-sm-5 col-md-4 col-lg-3">{l s='Disable Breakdown' mod='einvoice'}</label>
                <div class="checkbox">
                    <input name="ei_no_breakdown" type="checkbox" value="1" {if $ei_options['no_breakdown'] == 1}checked{/if}>
                </div>
            </div>
            <div class="clear"></div>
            <div class="form-group row">
                <label class="control-label col-sm-5 col-md-4 col-lg-3">{l s='Medical device type' mod='einvoice'}</label>
                <select name="ei_medical_type" class="col-sm-5 col-md-4 custom-select select2">
                    <option value="0">&nbsp;</option>
                    <option value="1" {if $ei_options['medical_type'] == 1}selected{/if}>{l s="DM1 - Dispositivo medico o Dispositivo diagnostico in vitro" mod='einvoice'}</option>
                    <option value="2" {if $ei_options['medical_type'] == 2}selected{/if}>{l s="DM2 - Sistema o kit assemblato" mod='einvoice'}</option>
                </select>
            </div>
            <div class="clear"></div>
            <div class="form-group row">
                <label class="control-label col-sm-5 col-md-4 col-lg-3">{l s='Medical device reference' mod='einvoice'}</label>
                <input name="ei_medical_ref" type="text" class="form-control col-sm-5 col-md-4 col-lg-3" value="{$ei_options['medical_ref']|escape:'htmlall':'UTF-8'}">
            </div>
            <div class="clear"></div>
        </div>
    </div>
{/if}
