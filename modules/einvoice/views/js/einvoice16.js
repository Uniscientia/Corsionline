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

$.urlParam = function(str, name){
    var results = new RegExp('[\?&]' + name + '=([^&#]*)').exec(str);
    if (results == null) {
        return null;
    }
    return decodeURI(results[1]) || 0;
}

$(document).ready(function() {
    $('body').on('click', "table tbody td a[href*='pdf-invoice']", function(e) {
        e.preventDefault();

        var url_pdf = $(this).attr('href');
        var id_order = $.urlParam(url_pdf, 'id_order');

        $.confirm({
            title: null,
            animation: 'zoom',
            closeIcon: true,
            columnClass: 'col-xs-12 col-sm-offset-4 offset-sm-4 col-sm-4',
            useBootstrap: true,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            content: function() {
                return `<h3>${ei_select_invoice_type}</h3>`;
            },
            buttons: {
                pdf: {
                    text: ei_pdf,
                    action: function() {
                        const a = document.createElement('a');
                        a.style = 'display: none';
                        document.body.appendChild(a);
                        a.href = url_pdf;
                        a.click();
                        URL.revokeObjectURL(url_pdf);
                    }
                },
                xml: {
                    text: ei_xml,
                    action: function() {
                        $.ajax({
                            type: 'POST',
                            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                            cache: false,
                            async: false,
                            dataType: 'json',
                            data: {
                                ajax: 1,
                                token: eitoken,
                                id_order: id_order,
                                action: 'getinvoice',
                                download: 1,
                                pdf: 1
                            },
                            traditional: true,
                            success: function(res) {
                                if (res.success) {
                                    const a = document.createElement('a');
                                    a.style = 'display: none';
                                    document.body.appendChild(a);

                                    var data = new Blob([base64ToArrayBuffer(res.content)]);
                                    console.log(data)
                                    const url = URL.createObjectURL(data);

                                    a.href = url;
                                    a.download = res.filename;
                                    a.click();
                                    URL.revokeObjectURL(url);
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                    }
                }
            }
        });
    });

    if (ei_customer_type) {
        toggleCustomerType(1);

        $('body').on('change', 'input[name=eicustomertype]', function(e) {
            e.preventDefault();
            toggleCustomerType(0);
        });
    }
});

$(document).ajaxSuccess(function() {
    if (ei_customer_type) {
        setTimeout(function() {
            $('input[name=eicustomertype]:first').val(0);
            $('input[name=eicustomertype]:last').val(1);

            toggleCustomerType(0);
        }, 100);
    }
});

function toggleCustomerType(firstload)
{
    var chk = $('input[name=eicustomertype]:checked').val();

    if (typeof chk !== 'undefined') {
        var obj_company = $('input[name=company]');
        var obj_vat_number = $('input[name=vat_number]');
        var obj_eisdi = $('input[name=eisdi]');
        var obj_eipec = $('input[name=eipec]');
        var obj_eipa = $('input[name=eipa]');

        if (chk == 0 && (obj_company.val().length > 0 || obj_vat_number.val().length > 0)) {
             if (!firstload) {
                obj_company.val('');
                obj_vat_number.val('');
                obj_eisdi.val('');
                obj_eipec.val('');

                chk = 0;
                $('input[name=eicustomertype]').filter('[value=0]').prop('checked', true);
            } else {
                chk = 1;
                $('input[name=eicustomertype]').filter('[value=1]').prop('checked', true);
            }

            if (typeof $.uniform !== 'undefined') {
                $.uniform.update();
            }
        }

        if (typeof chk !== 'undefined') {
            if (chk == 1) {
                if (obj_company.length) {
                    obj_company.parent().show(100);
                    obj_company.prop('required', true);
                    if (!obj_company.parent().find('label > sup').length) {
                        obj_company.parent().find('label > sup').append('<sup>*</sup>');
                    }
                    //obj_company.parent().find('div.form-control-comment').html('');
                }
                if (obj_vat_number.length) {
                    obj_vat_number.parent().show(100);
                    obj_vat_number.prop('required', true);
                    if (!obj_vat_number.parent().find('label > sup').length) {
                        obj_vat_number.parent().find('label > sup').append('<sup>*</sup>');
                    }
                    //obj_vat_number.parent().find('div.form-control-comment').html('');
                }
                if (obj_eisdi.length) {
                    obj_eisdi.parent().show(100);
                    if (ei_sdi_required) {
                        obj_eisdi.prop('required', true);
                        if (!obj_eisdi.parent().find('label > sup').length) {
                            obj_eisdi.parent().find('label > sup').append('<sup>*</sup>');
                        }
                        //obj_eisdi.parent().find('div.form-control-comment').html('');
                    }
                }
                if (obj_eipec.length) {
                    obj_eipec.parent().show(100);
                    if (ei_pec_required) {
                        obj_eipec.prop('required', true);
                        if (!obj_eipec.parent().find('label > sup').length) {
                            obj_eipec.parent().find('label > sup').append('<sup>*</sup>');
                        }
                        //obj_eipec.parent().find('div.form-control-comment').html('');
                    }
                }
                obj_eipa.length ? obj_eipa.parent().parent().parent().parent().show(100) : null;
            } else {
                if (obj_company.length) {
                    obj_company.parent().hide(100);
                    obj_company.prop('required', false);
                    if (obj_company.parent().find('label > sup').length) {
                        obj_company.parent().find('label > sup').remove();
                    }
                }
                if (obj_vat_number.length) {
                    obj_vat_number.parent().hide(100);
                    obj_vat_number.prop('required', false);
                    if (obj_vat_number.parent().find('label > sup').length) {
                        obj_vat_number.parent().find('label > sup').remove();
                    }
                }
                if (obj_eisdi.length) {
                    obj_eisdi.parent().hide(100);
                    if (ei_sdi_required) {
                        obj_eisdi.prop('required', false);
                        if (obj_eisdi.parent().find('label > sup').length) {
                            obj_eisdi.parent().find('label > sup').remove();
                        }
                    }
                }
                if (obj_eipec.length) {
                    obj_eipec.parent().hide(100);
                    if (ei_pec_required) {
                        obj_eipec.prop('required', false);
                        if (obj_eipec.parent().find('label > sup').length) {
                            obj_eipec.parent().find('label > sup').remove();
                        }
                    }
                }
                obj_eipa.length ? obj_eipa.parent().parent().parent().parent().hide(100) : null;
            }
        }
    }
}

function base64ToArrayBuffer(base64)
{
    var raw = window.atob(base64);
    var rawLength = raw.length;
    var array = new Uint8Array(new ArrayBuffer(rawLength));

    for (i = 0; i < rawLength; i++) {
        array[i] = raw.charCodeAt(i);
    }
    return (array.buffer);
}
