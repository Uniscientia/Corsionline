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

<div class="alert alert-danger ei_alert_invoice_date" style="display:none;">
    <span></span>
</div>
<div class="form-group">
    <span class="col-sm-3 text-right">{l s='Change invoice date' mod='einvoice'}</span>
    <div class="col-sm-9">
        <div class="input-group col-lg-8">
            <input id="ei_date" name="ei_date"
                type="text"
                data-hex="true"
                class="datetimepicker"
                value="{$current_date|escape:'htmlall':'UTF-8'}" />
            <span class="input-group-addon">
                <i class="icon-calendar-empty"></i>
            </span>
        </div>
    </div>
</div>

<script type='text/javascript'>
    $('.datetimepicker').datetimepicker({
        prevText: '',
        nextText: '',
        dateFormat: 'dd/mm/yy',
        currentText: "{l s='Now' mod='einvoice' js=1}",
        closeText: "{l s='Done' mod='einvoice' js=1}",
        ampm: false,
        amNames: ['AM', 'A'],
        pmNames: ['PM', 'P'],
        timeFormat: 'hh:mm:ss tt',
        timeSuffix: '',
        timeOnlyTitle: "{l s='Choose' mod='einvoice' js=1}",
        timeText: "{l s='Time' mod='einvoice' js=1}",
        hourText: "{l s='Hour' mod='einvoice' js=1}",
        minuteText: "{l s='Minute' mod='einvoice' js=1}"
    });
</script>
