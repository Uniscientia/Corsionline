/**
 * 2007-2020 PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License (AFL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/afl-3.0.php
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 *  @author    PrestaShop SA <contact@prestashop.com>
 *  @copyright 2007-2020 PrestaShop SA
 *  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 *  International Registered Trademark & Property of PrestaShop SA
 *
 * Don't forget to prefix your containers with your own identifier
 * to avoid any conflicts with others containers.
 */

$('document').ready(function() {
    $('#contact_products').on('click', function(event) {
        var id_product = $('#id_product').val();
        var id_module = $('#id_module').val();
        event.preventDefault();
        $.fancybox.open({
            'width': 900,
            //'height': 300,
            'autoSize': false,
            beforeLoad: function() {
                if (site_key != '' && site_key)
                    $('#submit_cont').hide();
            },
            closeClick: false, // prevents closing when clicking INSIDE fancybox 
            href: controller_link,
            type: "ajax",
            openEffect: 'none',
            closeEffect: 'none',
            helpers: {
                overlay: { closeClick: false } // prevents closing when clicking OUTSIDE fancybox 
            },
            ajax: {
                type: "POST",
                dataType: "json",
                data: {
                    ajax: true,
                    action: 'openThemeOneForm',
                    id_product: id_product,
                    id_module: id_module,
                }
            }
        });
    });
});

$(document).on('submit', 'form#formproductcontact', function(e) {
    e.preventDefault();
    var flag = false;
    var fname = $('#first_name').val();
    var lname = $('#last_name').val();
    var email = $('#email').val();
    var phone = $('#phone').val();
    var comment = $('#comment').val();
    //console.dir(fileName);
    if ((!fname || !validate_isName(fname)) && (enable_first)) {
        $('#send_request_form_error').text(fname_error).slideDown();
    } else if ((!lname || !validate_isName(lname)) && enable_last) {
        $('#send_request_form_error').text(lname_error).slideDown();
    } else if ((!email || !validate_isEmail(email)) && (enable_email)) {
        $('#send_request_form_error').text(email_error).slideDown();
    } else if ((enable_phone) && (phone == "" && !isPhoneNumber(phone))) {
        $('#send_request_form_error').text(phn_error).slideDown();
    } else if ((!comment || !validate_isMessage(comment)) && (enable_message)) {
        $('#send_request_form_error').text(msg_error).slideDown();
    } else {
        flag = true;
    }
    if (flag == true) {
        var post_url = $(this).attr("action"); //get form action url
        var request_method = $(this).attr("method"); //get form GET/POST method
        var form_data = new FormData(this); //Creates new FormData object
        $('.contact_loader').show();
        $.ajax({
            url: post_url,
            type: request_method,
            dataType: "json",
            data: form_data,
            contentType: false,
            cache: false,
            processData: false
        }).done(function(result) {
            (result);
            $('.contact_loader').hide();
            var ok = '<div class="alert alert-success success">' + submit_success + '</div>';
            var notOk = '<div class="alert alert-danger error">' + submit_error + '</div>';
            var msg = result ? ok : notOk;
            if (result.res == true) {
                fancyCloseBox(msg);
            }
            if (result.res == false && result.error == 'not_supported') {
                $('.contact_loader').hide();
                $('#send_request_form_error').text(not_supported).slideDown();
            } else if (result.res == false && result.error == 'file_size') {
                $('.contact_loader').hide();
                $('#send_request_form_error').text(file_size + '' + result.values + 'MB').slideDown();
            } else {
                $('.contact_loader').hide();
                var msg = '<div class="alert alert-success success">' + mail_error + '</div>';
                if (result.res == false) {
                    fancyCloseBox(msg);
                }
            }
        });
    }
});

function isPhoneNumber(phone) {
    var phoneno = /^\(?([0-9]{2,3})\)?[-. ]?([0-9]{2,3})[-. ]?([0-9]{4,10})$/;
    if (phone.match(phoneno))
        return true;
    else
        return false;
}

function VerifyCallback(response) {
    $('#submit_cont').slideDown();
}

var onloadCallback = function() {
    grecaptcha.render('Gcaptcha', {
        'sitekey': site_key,
        'callback': VerifyCallback
    });
}

function fancyCloseBox(html) {
    var ok_btn = '<p style="text-align:right; padding-bottom: 0" class="submit"><input type="button" onclick="closeBox();" value="' + ok_label + '" class="button btn btn-warning" id="ok-btn"></p>'
    $('.fancybox-inner #contact_product').html(html);
    $.fancybox({ content: html + ok_btn });
}

function closeBox() {
    $.fancybox.close();
    location.reload();
}

function loadThemePlaceHolders() {
    // Theme2 for place holders
    if (form_theme == 1) {
        $('input[placeholder]').placeholderLabel();
        $('textarea[placeholder]').placeholderLabel();
        $('input[placeholder]').placeholderLabel({
            placeholderColor: "#898989", // Color placeholder
            labelColor: "#4AA2CC", // Color label (after the focus)
            labelSize: "14px", // Size of label (after the focus)
            useBorderColor: true, // If true a border input is altered after focus
            inInput: true, // If true the label is actually in half vertically
            timeMove: 200, // Time effect move after focus
        });
        var fnames = $('#first_name').val();
        var lnames = $('#last_name').val();
        var ee = $('#email').val();
        if (ee != '' || fnames != '' || lnames != '') {
            $('.ff').css('padding', '.5rem 7rem');
        }
    }
}