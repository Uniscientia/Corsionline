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

{if $errors}
	{foreach from=$errors item=error}
		{$error|escape:'htmlall':'UTF-8'}
	{/foreach}
{/if}

{*if !$valid_php}
<div class="alert alert-danger">
    {l s='ALERT' mod='einvoice'}! {l s='Invalid php version. Please use php version 7.1.x or 7.4.x to use this plugin!' mod='einvoice'}
</div>
{/if*}

{if !$imap_exist}
<div class="alert alert-warning">
    {l s='WARNING' mod='einvoice'}! {l s='IMAP functions are not available. Please enable it in your hosting panel.' mod='einvoice'}
</div>
{/if}

{if $module_exist}
    {if isset($module_exist['supercheckout'])}
    <div class="alert alert-warning">
        {l s='WARNING' mod='einvoice'}! {l s='Module %s is installed. Configure by clicking button' sprintf=['%s' => $module_exist['supercheckout']['name']] mod='einvoice'}
        <a class="btn btn-default" href="{$module_exist['supercheckout']['link']|escape:'html':'UTF-8'}">{l s='Configure now' mod='einvoice'}</a>
    </div>
    {elseif isset($module_exist['spstepcheckout'])}
    <div class="alert alert-warning">
        {l s='WARNING' mod='einvoice'}! {l s='Module %s is installed. Configure by clicking button' sprintf=['%s' => $module_exist['spstepcheckout']['name']] mod='einvoice'}
        <a class="btn btn-default" href="{$module_exist['spstepcheckout']['link']|escape:'html':'UTF-8'}">{l s='Configure now' mod='einvoice'}</a>
    </div>
    {/if}
{/if}

{if !$order_return}
<div class="alert alert-warning">
    {l s='WARNING' mod='einvoice'}! {l s='By default, prestashop have the order return disabled. To make the credit slips available you have to enable this setting' mod='einvoice'}
    <a href="{$order_return_link|escape:'html':'UTF-8'}">{l s='click here' mod='einvoice'}</a>
</div>
{/if}

<div class="einvoice panel panel-default">
    <div class="panel-heading">
        <img src="{$ei_module_dir|escape:'html':'UTF-8'}einvoice/logo.gif" />
        {l s='Electronic Invoice' mod='einvoice'} - v.{$version|escape:'html':'UTF-8'}
    </div>
    <div style="padding:0px;" class="panel-body">
        <div class="col-md-2">
            <ul class="menu1 nav nav-pills nav-stacked">
                <li role="presentation" class="active"><a href="#info" aria-controls="info" role="tab" data-toggle="tab">
                    <i class="icon-info"></i> {l s='INFORMATIONS' mod='einvoice'}</a>
                </li>
                <li role="presentation"><a href="#invoice_data" aria-controls="invoice_data" role="tab" data-toggle="tab">
                    <i class="icon-file"></i> {l s='INVOICE DATA' mod='einvoice'}</a>
                </li>
                <li role="presentation"><a href="#settings" aria-controls="settings" role="tab" data-toggle="tab">
                    <i class="icon-cogs"></i> {l s='SETTINGS' mod='einvoice'}</a>
                </li>
                <li role="presentation">
                    <a href="http://addons.prestashop.com/{$suffix|escape:'html':'UTF-8'}/ratings.php" target="_blank">
                        <i class="icon-star yellow"></i>
                        {l s='RATE MODULE' mod='einvoice'}
                    </a>
                </li>
            </ul>
        </div>
        <div class="col-md-10">
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane fade in active" id="info">{html_entity_decode(($tab.info|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</div>
                <div role="tabpanel" class="tab-pane fade" id="invoice_data">{html_entity_decode(($tab.invoice_data|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</div>
                <div role="tabpanel" class="tab-pane fade" id="settings">{html_entity_decode(($tab.settings|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</div>
            </div>
        </div>
    </div>
</div>
