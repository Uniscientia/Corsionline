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

<div class="panel">
    <div class="panel-heading">
        <i class="icon-file"></i> {l s='Invoices Data' mod='einvoice'}
    </div>
    <div class="form-wrapper">
        <ul class="menu2 nav nav-tabs">
            <li role="presentation" class="active"><a href="#sdiaccess" aria-controls="sdiaccess" role="tab" data-toggle="tab">
                <i class="icon-key"></i> {l s='SDI Access' mod='einvoice'}</a>
            </li>
            <li role="presentation"><a href="#lender" aria-controls="lender" role="tab" data-toggle="tab">
                <i class="icon-user"></i> {l s='Lender' mod='einvoice'}</a>
            </li>
            <li role="presentation"><a href="#fiscal_agent" aria-controls="fiscal_agent" role="tab" data-toggle="tab">
                <i class="icon-suitcase"></i> {l s='Fiscal Agent' mod='einvoice'}</a>
            </li>
            {*
            <li role="presentation"><a href="#transferee" aria-controls="transferee" role="tab" data-toggle="tab">
                <i class="icon-users"></i> {l s='Transferee' mod='einvoice'}</a>
            </li>
            *}
            <li role="presentation"><a href="#intermediate" aria-controls="intermediate" role="tab" data-toggle="tab">
                <i class="icon-building"></i> {l s='Intermediate Third Party' mod='einvoice'}</a>
            </li>
            <li role="presentation"><a href="#payments" aria-controls="payments" role="tab" data-toggle="tab">
                <i class="icon-money"></i> {l s='Payment methods' mod='einvoice'}</a>
            </li>
            <li role="presentation"><a href="#extra" aria-controls="extra" role="tab" data-toggle="tab">
                <i class="icon-cogs"></i> {l s='Extra' mod='einvoice'}</a>
            </li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane fade in active" id="sdiaccess">{html_entity_decode(($tab2.sdiaccess|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</div>
            <div role="tabpanel" class="tab-pane fade" id="lender">{html_entity_decode(($tab2.lender|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</div>
            <div role="tabpanel" class="tab-pane fade" id="fiscal_agent">{html_entity_decode(($tab2.fiscal_agent|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</div>
            <div role="tabpanel" class="tab-pane fade" id="intermediate">{html_entity_decode(($tab2.intermediate|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</div>
            <div role="tabpanel" class="tab-pane fade" id="payments">{html_entity_decode(($tab2.payments|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</div>
            <div role="tabpanel" class="tab-pane fade" id="extra">{html_entity_decode(($tab2.extra|escape:'htmlall':'UTF-8'), $smarty.const.ENT_QUOTES)}</div>
        </div>
    </div>
</div>
