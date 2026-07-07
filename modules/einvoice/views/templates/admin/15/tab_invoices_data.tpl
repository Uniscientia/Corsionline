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

<fieldset id="ei_invoices_data">
    <legend><i class="fa fa-file"></i> {l s='Invoices Data' mod='einvoice'}</legend>

    <input id="tab_sdiaccess" type="radio" name="tabs" checked>
    <label for="tab_sdiaccess"><i class="fa fa-key"></i> {l s='SDI Access' mod='einvoice'}</label>

    <input id="tab_lender" type="radio" name="tabs">
    <label for="tab_lender"><i class="fa fa-user"></i> {l s='Lender' mod='einvoice'}</label>

    <input id="tab_fiscal_agent" type="radio" name="tabs">
    <label for="tab_fiscal_agent"><i class="fa fa-suitcase"></i> {l s='Fiscal Agent' mod='einvoice'}</label>
{*
    <input id="tab_transferee" type="radio" name="tabs">
    <label for="tab_transferee"><i class="fa fa-users"></i> {l s='Transferee' mod='einvoice'}</label>
*}
    <input id="tab_intermediate" type="radio" name="tabs">
    <label for="tab_intermediate"><i class="fa fa-building"></i> {l s='Intermediate Third Party' mod='einvoice'}</label>

    <input id="tab_payments" type="radio" name="tabs">
    <label for="tab_payments"><i class="fa fa-money"></i> {l s='Payment methods' mod='einvoice'}</label>

    <input id="tab_extra" type="radio" name="tabs">
    <label for="tab_extra"><i class="fa fa-cogs"></i> {l s='Extra' mod='einvoice'}</label>

    <section id="content_sdiaccess">{html_entity_decode(($tab2.sdiaccess|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</section>
    <section id="content_lender">{html_entity_decode(($tab2.lender|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</section>
    <section id="content_fiscal_agent">{html_entity_decode(($tab2.fiscal_agent|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</section>
    <section id="content_intermediate">{html_entity_decode(($tab2.intermediate|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</section>
    <section id="content_payments">{html_entity_decode(($tab2.payments|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</section>
    <section id="content_extra">{html_entity_decode(($tab2.extra|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</section>
</fieldset>

