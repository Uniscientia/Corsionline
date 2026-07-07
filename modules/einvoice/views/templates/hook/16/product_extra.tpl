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
            <div class="form-group">
                <label class="control-label col-lg-3">{l s='Exemption nature' mod='einvoice'}</label>
                <div class="col-lg-5">
                    <select name="ei_exemption_nature" class="custom-select select2">
                    {foreach from=$tax_nature item=value}
                        <option value="{$value['id']|escape:'htmlall':'UTF-8'}" {if $ei_options['exemption_nature'] == $value['id']}selected{/if}>{$value['name']|escape:'htmlall':'UTF-8'}</option>
                    {/foreach}
                    </select>
                </div>
            </div>
            <div class="clear"></div>
            <div class="form-group">
                <label class="control-label col-lg-3">{l s='Disable Breakdown' mod='einvoice'}</label>
                <div class="col-lg-5">
                    <input name="ei_no_breakdown" type="checkbox" value="1" {if $ei_options['no_breakdown'] == 1}checked{/if}>
                </div>
            </div>
            <div class="clear"></div>
            <div class="form-group">
                <label class="control-label col-lg-3">{l s='Medical device type' mod='einvoice'}</label>
                <div class="col-lg-5">
                    <select name="ei_medical_type" class="custom-select select2">
                        <option value="0">&nbsp;</option>
                        <option value="1" {if $ei_options['medical_type'] == 1}selected{/if}>{l s="DM1 - Dispositivo medico o Dispositivo diagnostico in vitro" mod='einvoice'}</option>
                        <option value="2" {if $ei_options['medical_type'] == 2}selected{/if}>{l s="DM2 - Sistema o kit assemblato" mod='einvoice'}</option>
                    </select>
                </div>
            </div>
            <div class="clear"></div>
            <div class="form-group">
                <label class="control-label col-lg-3">{l s='Medical device reference' mod='einvoice'}</label>
                <div class="col-lg-5">
                    <input name="ei_medical_ref" type="text" class="form-control" value="{$ei_options['medical_ref']|escape:'htmlall':'UTF-8'}">
                </div>
            </div>
            <div class="clear"></div>
        </div>
        <div class="panel-footer">
            <a href="{$ei_back_link|escape:'html':'UTF-8'}" class="btn btn-default"><i class="process-icon-cancel"></i> {l s='Cancel' mod='einvoice'}</a>
            <button type="submit" name="submitAddproduct" class="btn btn-default pull-right"><i class="process-icon-save"></i> {l s='Save' mod='einvoice'}</button>
            <button type="submit" name="submitAddproductAndStay" class="btn btn-default pull-right"><i class="process-icon-save"></i> {l s='Save and stay' mod='einvoice'}</button>
        </div>
    </div>
{/if}
