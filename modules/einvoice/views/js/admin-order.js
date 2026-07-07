/**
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
 */

$(document).ready(function() {

    $('body').on('click', '#desc-order-partial_refund', function(e) {
        var html = "<div class='ei_partial_refund_alert alert alert-warning' style='margin-bottom:10px;'>" + ei_partial_refund_alert_messages + "</div>";
        var btn = $("button[name='partialRefund']");
        
        if (!$('.ei_partial_refund_alert').length) {
            $(html).insertBefore(btn);
        }
        btn.prop('disabled', true);
    });

    $('body').on('click', '#desc-order-standard_refund', function(e) {
        var html = "<div class='ei_standard_refund_alert alert alert-warning' style='margin-bottom:10px;'>" + ei_standard_refund_alert_messages + "</div>";

        if (!$('.ei_standard_refund_alert').length) {
            $(html).insertBefore("input[name='cancelProduct']");
        }

        var lines = $('#orderProducts tbody tr.product-line-row');
        $.each(lines, function(i, v) {
            var cell = $(this).find("td.standard_refund_fields input[id^='id_order_detail']");
            var qty = $('#totalQty', this).val();
            cell.prop('checked', true);
            setCancelQuantity(cell, cell.val(), qty);
        });

        $('#generateCreditSlip').prop('checked', true);
        $('#spanShippingBack').show();
        $('#shippingBack').prop('checked', true);
    });

});

