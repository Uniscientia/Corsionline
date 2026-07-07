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

{* START E-INVOICE CART BLOCK *}
{if $checkout_alert}
<div class="einvoice-panel">
    <p>{$checkout_text|escape:'htmlall':'UTF-8'}</p>
</div>
{/if}
{* END E-INVOICE CART BLOCK *}
