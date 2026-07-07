/**
 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 */

var psitau = psitau || { };
psitau.hash = '';

$(document).ready(function(){
    psitau.anchor = window.location.hash;
    if (psitau.anchor) {
        var refresh_url = false;
        for (var anchor in psitau.product_urls) {
            if (anchor == psitau.anchor) {
                if (!psitau.product_urls.hasOwnProperty(anchor)) {
                    continue;
                }
                refresh_url = psitau.product_urls[anchor];
            }
        }

        if (refresh_url) {
            prestashop.emit('updateProduct', { reason: { productUrl: refresh_url }});
        }
    }
});
