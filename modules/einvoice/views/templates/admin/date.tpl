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

<div class="form-wrapper">
    <div class="form-group">
        <label class="control-label col-sm-3 required">
            {l s='From' mod='einvoice'}
        </label>
        <div class="col-sm-9">
            <div class="row">
                <div class="input-group col-sm-6">
                    <input id="date_from" type="text" class="form-control datepicker" name="date_from" value="{$date_from|escape:'htmlall':'UTF-8'}">
                    <span class="input-group-addon">
                        <i class="icon-calendar-empty"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3 required">
            {l s='To' mod='einvoice'}
        </label>
        <div class="col-sm-9">
            <div class="row">
                <div class="input-group col-sm-6">
                    <input id="date_to" type="text" class="form-control datepicker" name="date_to" value="{$date_to|escape:'htmlall':'UTF-8'}">
                    <span class="input-group-addon">
                        <i class="icon-calendar-empty"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
