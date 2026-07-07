/**

 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 */

var psitau = psitau || { };

$(document).ready(function(){
    if (window.location.hash) {
        var refresh_params = false;
        for (var anchor in psitau.product_urls) {
            if (anchor === window.location.hash) {
                console.log(anchor);
                if (!psitau.product_urls.hasOwnProperty(anchor)) {
                    continue;
                }
                refresh_params = psitau.product_urls[anchor];
            }
        }

        if (refresh_params) {
            for (var i in refresh_params) {
                if (!refresh_params.hasOwnProperty(i)) {
                    continue;
                }
                var param_group = refresh_params[i].group;
                var param_value = refresh_params[i].value;
                var name_selector = 'group['+param_group+']';

                var input_type = $('input[name=\''+name_selector+'\']').attr('type');
                if (input_type === undefined) {
                    input_type = 'select';
                }

                if (input_type === 'select') {
                    $('#group_'+param_group).val(param_value);
                }

                if (input_type === 'radio') {
                    $('input[name=\''+name_selector+'\']').prop('checked', '');
                    $('input[name=\''+name_selector+'\'][value=\''+param_value+'\']').prop('checked', 'checked');
                }
            }

            prestashop.emit('updateProduct', { eventType: 'updatedProductCombination', event: null });
        }
    }
});
