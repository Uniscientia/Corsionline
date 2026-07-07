/**
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 * We offer the best and most useful modules PrestaShop and modifications for your online store.
 *
 * @author    knowband.com <support@knowband.com>
 * @copyright 2018 Knowband
 * @license   see file: LICENSE.txt
 * @category  PrestaShop Module
 *
 *
*/
$(document).ready(function(){

    $("[name='kb_fb_messenger_settings']").on('click', function(e) {
        
        $('.kb_error').remove();
        e.preventDefault();
        
        var error = 0;

        var fb_app_id_val = velovalidation.isNumeric($('input[name="fb_app_id"]'));
        if (fb_app_id_val == true) {
            //nothing has to be done here
        } else {
            var alert_notify = '<div class="kb_error">';
            alert_notify = alert_notify + err_numeric +'</div>'
            $('input[name="fb_app_id"]').parent().append(alert_notify);
            $("[name='fb_app_id']").closest('.form-group').show();
            error = 1;
        }

        var fb_page_id_val = velovalidation.isNumeric($('input[name="fb_page_id"]'));
        if (fb_page_id_val == true) {
            //nothing has to be done here
        } else {
            var alert_notify = '<div class="kb_error">';
            alert_notify = alert_notify + err_numeric +'</div>'
            $('input[name="fb_page_id"]').parent().append(alert_notify);
            $("[name='fb_page_id']").closest('.form-group').show();
            error = 1;
        }

        if ($('input[name="greeting_message_delay"]').val() != '') {
            var greeting_message_delay_val = velovalidation.isNumeric($('input[name="greeting_message_delay"]'));
            if (greeting_message_delay_val == true) {
                //nothing has to be done here
            } else {
                var alert_notify = '<div class="kb_error">';
                alert_notify = alert_notify + err_numeric +'</div>'
                $('input[name="greeting_message_delay"]').parent().append(alert_notify);
                $("[name='greeting_message_delay']").closest('.form-group').show();
                error = 1;
            }
        }

        if (error == 0) {
            $("#configuration_form").submit();
        }
    });
})