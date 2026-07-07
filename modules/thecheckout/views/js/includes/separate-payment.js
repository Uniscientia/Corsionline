/**
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Software License Agreement
 * that is bundled with this package in the file LICENSE.txt.
 *
 *  @author    Peter Sliacky (Zelarg)
 *  @license   http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 */

$('#x-checkout-edit').on('click', function() {
   location.href = $(this).attr('data-href');
});

var contentRowContainer = $('#checkout-payment-step').closest('.row');

if (contentRowContainer.length) {
   contentRowContainer.before($('#separate-payment-order-review'));
}