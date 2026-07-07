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

<div class="einvoice">
{if $data}
    <div class="form-horizontal">
        {if $data->FatturaElettronicaHeader}
        <section class="header">
            <div class="row">
                <div class="col-sm-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">{l s='Lender' mod='einvoice'}</div>
                        <div class="panel-body">
                            
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">{l s='Customer' mod='einvoice'}</div>
                        <div class="panel-body">
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {/if}
        {if $data->FatturaElettronicaBody}
        
        {/if}
    </div>
{/if}
