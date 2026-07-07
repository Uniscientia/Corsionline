/**
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Software License Agreement
 * that is bundled with this package in the file LICENSE.txt.
 *
 *  @author    Peter Sliacky (Zelarg)
 *  @license   http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 */

checkoutPaymentParser.ps_checkout = {


    init_once: function (content, triggerElementName) {


    },

    container: function (element) {

    },

    all_hooks_content: function (content) {

    },

    form: function (element) {


    },

    additionalInformation: function (element) {

        var originalContent = element.html();
        if ('undefined' !== typeof originalContent) {
            var newContent = element.html().replace(/\sconst /g, ' var ');
            element.html(newContent);
        }

    }

}