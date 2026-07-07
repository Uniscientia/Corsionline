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

{if !$valid_php}
<div class="alert alert-danger">
    {l s='ALERT' mod='einvoice'}! {l s='Invalid php version. Please use php version 7.1.x or 7.2.x to use this plugin!' mod='einvoice'}
</div>
{/if}

{if !$imap_exist}
<div class="alert alert-warning">
    {l s='WARNING' mod='einvoice'}! {l s='IMAP functions are not available. Please enable it in your hosting panel.' mod='einvoice'}
</div>
{/if}

<div class="einvoice">
    <h1><img src="{$ei_module_dir|escape:'html':'UTF-8'}einvoice/logo.gif" />
    {l s='Electronic Invoice' mod='einvoice'} - v.{$version|escape:'html':'UTF-8'}</h1>

    {html_entity_decode(($tab.info|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}
    {html_entity_decode(($tab.invoice_data|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}
    {html_entity_decode(($tab.settings|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}
</div>
