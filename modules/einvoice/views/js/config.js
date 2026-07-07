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

var percent = 0;
var jd = null;
var t;

$(document).ready(function() {

    $.ajaxSetup({
        timeout: 7200000,
    });

    toggleInvoiceParams();
    toggleInvoiceNumber();

    $('.menu1 a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
        localStorage.setItem('lastTab1', $(this).attr('href'));
    });

    $('.menu2 a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
        localStorage.setItem('lastTab2', $(this).attr('href'));
    });

    var lastTab1 = localStorage.getItem('lastTab1');
    var lastTab2 = localStorage.getItem('lastTab2');
    if (lastTab1) {
        $('[href="' + lastTab1 + '"]').tab('show');
    }
    if (lastTab2) {
        $('[href="' + lastTab2 + '"]').tab('show');
    }

    if ($('.ei_actions').length > 0 && $('.ei_actions').is(":visible")) {
        loadList();
    }

    changeAutoInvoice($('input[name=EI_AUTO_INVOICE]:checked'));
    $('input[name=EI_AUTO_INVOICE]').on('change', function() { changeAutoInvoice($(this)); });

    $('.einvoice #openlogs').on('click', function(e) {
        e.preventDefault();
        var file = $('select[name=EI_LOGS]').val();
        $('#modal_log .modal-body').html('');
        $.ajax({
            url: module_dir + 'einvoice/logs/' + file + '?' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            success: function(data) {
                $('#modal_log').modal('show');
                $('#modal_log span.file_name').html(file);
                $('#modal_log .modal-body').html(data);
            }
        });
    });

    $('.einvoice #clear_log').on('click', function(e) {
        e.preventDefault();
        var file = $('select[name=EI_LOGS]');
        $.ajax({
            type: 'POST',
            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            async: true,
            dataType: 'json',
            data: {
                ajax: 1,
                token: eitoken,
                logfile: file.val(),
                action: 'clearlog',
            },
            traditional: true,
            success: function(data) {
                $('#modal_log').modal('hide');
                showSuccessMessage(ei_log_deleted);
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                showErrorMessage(ei_err_del_log + '<br><br>' + textStatus + ': ' + errorThrown);
            }
        });
    });

    $('body').on('click', 'a#fixhook', function(e) {
        e.preventDefault();

        $.ajax({
            type: 'POST',
            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            async: true,
            dataType: 'json',
            data: {
                ajax: 1,
                token: eitoken,
                action: 'FixHook',
            },
            traditional: true,
            beforeSend: function() {
                $('div.invalid').css('display', 'none');
                $('div.valid').css('display', 'none');
                $('div.trying').css('display', 'inline-block');
            },
            success: function(data) {
                $('div.trying').css('display', 'none');
                if (data.success) {
                    $('div.invalid').css('display', 'none');
                    $('div.valid').css('display', 'inline-block');
                    showSuccessMessage(data.text);
                } else {
                    $('div.invalid').css('display', 'inline-block');
                    $('div.valid').css('display', 'none');
                    showErrorMessage(data.text);
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                showErrorMessage(textStatus + ': ' + errorThrown);
            }
        });
    });

    $('body').on('change', '#EI_SHOP_COUNTRY_ID', function(e) {
        e.preventDefault();

        getEIStates();
    });

    $('body').on('click', '#EI_PEC_TEST', function(e) {
        e.preventDefault();

        var obj = $(this);
        var objResult = $('.EI_PEC_TEST-result');

        var pec_address = $('input#EI_PEC_ADDRESS').val();
        var pop_host = $('input#EI_PEC_HOST').val();
        var pop_port = $('input#EI_PEC_PORT').val();
        var smtp_host = $('input#EI_PEC_SMTP_HOST').val();
        var smtp_port = $('input#EI_PEC_SMTP_PORT').val();
        var protocol = $('select#EI_PEC_PROTOCOL option:selected').val();
        var user = $('input#EI_PEC_AUTH_USERNAME').val();
        var pass = $('input#EI_PEC_AUTH_PASSWORD').val();
        var security = $('select#EI_PEC_AUTH_SECURITY option:selected').val();
        var folder = $('input#EI_PEC_INBOXFOLDER').val();

        $.ajax({
            type: 'POST',
            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            async: false,
            dataType: 'json',
            data: {
                ajax: 1,
                token: eitoken,
                action: 'testmail',
                pec_address: pec_address,
                pop_host: pop_host,
                pop_port: pop_port,
                smtp_host: smtp_host,
                smtp_port: smtp_port,
                protocol: protocol,
                user: user,
                pass: pass,
                security: security,
                folder: folder
            },
            traditional: true,
            beforeSend: function() {
                obj.addClass('disabled');
                $('#EI_PEC_TEST i.icon-refresh').removeClass('hidden');
                objResult.html('<span class="row">Testing...</span>');
            },
            success: function(data) {
                var message = '';
                if (data.success) {
                    if (typeof data.result.isArray !== 'undefined') {
                        $.each(data.result, function(i, v) {
                            message += v + "<br />";
                        });
                    } else {
                        message = data.result;
                    }
                } else {
                    message = data.text;
                }
                objResult.html(message);
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                objResult.html('<span class="row">System error!</span>');
                showErrorMessage(textStatus + ': ' + errorThrown);
            }
        });

        obj.removeClass('disabled');
        $('#EI_PEC_TEST i.icon-refresh').addClass('hidden');
    });

    $('body').on('change', 'input[name=EI_INVOICE_PS_FORMAT]', function(e) {
        e.preventDefault();

        if ($(this).val() == 0) {
            $.confirm({
                title: null,
                animation: 'zoom',
                closeIcon: true,
                closeAnimation: 'scale',
                columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
                useBootstrap: true,
                bootstrapClasses: {
                    container: 'bootstrap',
                },
                content: function() {
                    return '<h2>' + ei_disable_ps_number + '</h2>';
                },
                buttons: {
                    close: {
                        text: ei_no,
                        action: function() {
                            $('#EI_INVOICE_PS_FORMAT_on').attr('checked', 'checked');
                        }
                    },
                    yes: {
                        text: ei_yes_confirm,
                        btnClass: 'btn-success',
                        action: function() {
                            toggleInvoiceParams();
                        }
                    }
                }
            });
        } else {
            toggleInvoiceParams();
        }
    });

    $('body').on('change', 'input[name=EI_INVOICE_USE_ID]', function(e) {
        e.preventDefault();

        if ($(this).val() == 0) {
            $.confirm({
                title: null,
                animation: 'zoom',
                closeIcon: true,
                closeAnimation: 'scale',
                columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
                useBootstrap: true,
                bootstrapClasses: {
                    container: 'bootstrap',
                },
                content: function() {
                    return '<h2>' + ei_disable_ps_number + '</h2>';
                },
                buttons: {
                    close: {
                        text: ei_no,
                        action: function() {
                            $('#EI_INVOICE_USE_ID_on').attr('checked', 'checked');
                        }
                    },
                    yes: {
                        text: ei_yes_confirm,
                        btnClass: 'btn-success',
                        action: function() {
                            toggleInvoiceNumber();
                        }
                    }
                }
            });
        } else {
            toggleInvoiceNumber();
        }
    });

    $('body').on('click', 'a[id*=ei_check_mail]', function(e) {
        e.preventDefault();

        $.ajax({
            type: 'POST',
            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            async: true,
            dataType: 'json',
            data: {
                ajax: 1,
                token: eitoken,
                action: 'checkmail',
            },
            traditional: true,
            beforeSend: function() {
                percent = 0;

                jd = $.dialog({
                    title: ei_check_email,
                    closeIcon: false,
                    onOpenBefore: function() {
                        $('.jconfirm').addClass('bootstrap');
                    },
                    onContentReady: function() {
                        checkProcess();
                    },
                    content: ''
                });
            },
            success: function(data) {
                if (data.success) {
                    if (data.result) {
                        $.each(data.result, function(i, v) {
                            var row = $('table.einvoice tbody tr > td.ei_reference a[data-id=' + v.id_invoice + '][data-type=' + v.document_type + ']').parent().parent();
                            row.find('td.ei_invoice_status').html(v.status_html);
                            row.find('td.ei_invoice_sent').html(v.date_sent);

                            var actions = row.find('td.ei_actions');
                            if (v.status == 'ERROR') {
                                actions.find('.action-regenerate').removeClass('hidden');

                                actions.find('.ei_regenerateinvoice').prop('disabled', false);
                                if (v.type == 'FPA12') {
                                    actions.find('.action-upload').removeClass('hidden');
                                    actions.find('.ei_uploadinvoice').prop('disabled', false);
                                } else {
                                    if (!actions.find('.action-upload').hasClass('hidden')) {
                                        actions.find('.action-upload').addClass('hidden');
                                    }
                                    actions.find('.ei_uploadinvoice').prop('disabled', true);
                                }
                                actions.find('.ei_sendinvoice').prop('disabled', false);
                            } else if (v.status == 'SENT' || v.status == 'DELIVERY' || v.status == 'DISPOSED') {
                                actions.find('.action-regenerate').addClass('hidden');
                                actions.find('.action-upload').addClass('hidden');

                                actions.find('.ei_regenerateinvoice').prop('disabled', true);
                                actions.find('.ei_uploadinvoice').prop('disabled', true);
                                actions.find('.ei_sendinvoice').prop('disabled', true);
                            }
                        });
                    }
                    showSuccessMessage(data.text);
                } else {
                    showErrorMessage(data.text);
                }
                closeProgress();
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                showErrorMessage(textStatus + ': ' + errorThrown);
                closeProgress();
            }
        });
    });

    $('body').on('click', 'a[id*=einvoice-export]', function(e) {
        e.preventDefault();

        $.confirm({
            title: ei_invoice_export,
            animation: 'zoom',
            closeIcon: true,
            closeAnimation: 'scale',
            columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
            useBootstrap: true,
            draggable: false,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            onContentReady: function () {
                $('.datepicker').datepicker({
                    prevText: '',
                    nextText: '',
                    dateFormat: 'yy-mm-dd',
                    beforeShow: function(input) {
                        $(input).css({
                            "z-index": 999999999
                        });
                    }
                });
            },
            content: function() {
                var html = '';

                $.ajax({
                    type: 'POST',
                    url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                    cache: false,
                    async: false,
                    dataType: 'json',
                    data: {
                        ajax: 1,
                        token: eitoken,
                        action: 'exportinvoices',
                    },
                    traditional: true,
                    success: function(res) {
                        html = res;
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                    }
                });

                return html;
            },
            buttons: {
                close: {
                    text: ei_close,
                },
                export: {
                    text: ei_export,
                    btnClass: 'btn-primary',
                    keys: ['enter'],
                    action: function() {
                        var date_from = $('#date_from').val();
                        var date_to = $('#date_to').val();

                        $.ajax({
                            type: 'POST',
                            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                            cache: false,
                            async: false,
                            dataType: 'json',
                            data: {
                                ajax: 1,
                                token: eitoken,
                                action: 'exportinvoices',
                                export: 1,
                                date_from: date_from,
                                date_to: date_to
                            },
                            traditional: true,
                            success: function(res) {
                                if (res.success) {
                                    const a = document.createElement('a');
                                    a.style = 'display: none';
                                    document.body.appendChild(a);

                                    const url = res.filepath;
                                    a.href = url;
                                    a.download = res.filename;
                                    a.click();
                                    URL.revokeObjectURL(url);
                                } else {
                                    $.alert({
                                        title: ei_invoice_export,
                                        columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
                                        useBootstrap: true,
                                        bootstrapClasses: {
                                            container: 'bootstrap',
                                        },
                                        content: function() {
                                            return '<h3>' + res.text + '</h3>';
                                        }
                                    });
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                    }
                },
            }
        });
    });

    $('body').on('click', '.ei_invoice_status', function(e) {
        e.preventDefault();

        var obj;
        if ($('table.table.einvoice').length > 0) {
            obj = $(this).parent().find('.ei_reference a');
        } else {
            obj = $('.ei_panel_invoice');
        }

        var id_invoice = obj.data('id');
        var document_type = obj.data('type');

        $.confirm({
            title: ei_mail_messages,
            animation: 'zoom',
            closeIcon: true,
            closeAnimation: 'scale',
            columnClass: 'col-xs-12 col-sm-offset-2 col-sm-8',
            useBootstrap: true,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            content: function() {
                var html = '';

                $.ajax({
                    type: 'POST',
                    url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                    cache: false,
                    async: false,
                    dataType: 'json',
                    data: {
                        ajax: 1,
                        token: eitoken,
                        action: 'getmailresults',
                        id_invoice: id_invoice,
                        document_type: document_type
                    },
                    traditional: true,
                    success: function(res) {
                        html = res;
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                    }
                });

                return html;
            },
            buttons: {
                close: {
                    text: ei_close,
                },
            }
        });
    });

    $('body').on('click', 'table a.delete_message', function(e) {
        e.preventDefault();

        var id_message = $(this).data('message');

        var jc = $.confirm({
            title: ei_delete_message,
            animation: 'zoom',
            closeIcon: true,
            closeAnimation: 'scale',
            columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
            useBootstrap: true,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            content: function() {
                return '<center><span>' + ei_delete_message_id + ': ' + id_message + ' ?</span></center>';
            },
            buttons: {
                close: {
                    text: ei_close,
                },
                delete: {
                    text: ei_delete,
                    btnClass: 'btn-danger',
                    keys: ['enter'],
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
                                action: 'deletemessage',
                                id_message: id_message,
                            },
                            traditional: true,
                            success: function(data) {
                                if (data.success) {
                                    showSuccessMessage(data.text);
                                    $('table tr[data-message="' + id_message + '"]').hide();
                                    jc.close();
                                } else {
                                    showErrorMessage(data.text);
                                    return false;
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

    $('body').on('click', '.ei_edit_document_type', function(e) {
        e.preventDefault();

        var obj = $('.ei_panel_invoice');
        var id_order = obj.data('order-id');
        var document_type = obj.data('type');

        var jc = $.confirm({
            title: ei_edit_document_type,
            animation: 'zoom',
            closeIcon: true,
            closeAnimation: 'scale',
            columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
            useBootstrap: true,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            content: function() {
                var html = null;

                $.ajax({
                    type: 'POST',
                    url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                    cache: false,
                    async: false,
                    dataType: 'json',
                    data: {
                        ajax: 1,
                        token: eitoken,
                        action: 'editdocumenttype',
                        id_order: id_order,
                        document_type: document_type,
                        edit: 0
                    },
                    traditional: true,
                    success: function(data) {
                        if (data.success) {
                            html = data.html;
                        } else {
                            showErrorMessage(data.text);
                        }
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        showErrorMessage(textStatus + ': ' + errorThrown);
                    }
                });

                return html;
            },
            buttons: {
                close: {
                    text: ei_close,
                },
                change: {
                    text: ei_change,
                    btnClass: 'btn-primary',
                    keys: ['enter'],
                    action: function() {
                        var new_type = $('#ei_document_type').val();

                        $.ajax({
                            type: 'POST',
                            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                            cache: false,
                            async: false,
                            dataType: 'json',
                            data: {
                                ajax: 1,
                                token: eitoken,
                                action: 'editdocumenttype',
                                id_order: id_order,
                                document_type: document_type,
                                new_type: new_type,
                                edit: 1
                            },
                            traditional: true,
                            success: function(data) {
                                if (data.success) {
                                    updateInvoice(obj);

                                    showSuccessMessage(data.text);

                                    jc.close();
                                } else {
                                    showErrorMessage(data.text);
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                        return false;
                    }
                }
            }
        });
    });

    $('body').on('click', '.ei_edit_invoice_number', function(e) {
        e.preventDefault();

        var obj = $('.ei_panel_invoice');
        var id_order = obj.data('order-id');
        var document_type = obj.data('type');

        var jc = $.confirm({
            title: ei_edit_invoice_number,
            animation: 'zoom',
            closeIcon: true,
            closeAnimation: 'scale',
            columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
            useBootstrap: true,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            content: function() {
                var html = null;

                $.ajax({
                    type: 'POST',
                    url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                    cache: false,
                    async: false,
                    dataType: 'json',
                    data: {
                        ajax: 1,
                        token: eitoken,
                        action: 'editinvoicenumber',
                        id_order: id_order,
                        document_type: document_type,
                        edit: 0
                    },
                    traditional: true,
                    success: function(data) {
                        if (data.success) {
                            html = data.html;
                        } else {
                            showErrorMessage(data.text);
                        }
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        showErrorMessage(textStatus + ': ' + errorThrown);
                    }
                });

                return html;
            },
            buttons: {
                close: {
                    text: ei_close,
                },
                change: {
                    text: ei_change,
                    btnClass: 'btn-primary',
                    keys: ['enter'],
                    action: function() {
                        var new_number = $('#ei_number').val();

                        $.ajax({
                            type: 'POST',
                            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                            cache: false,
                            async: false,
                            dataType: 'json',
                            data: {
                                ajax: 1,
                                token: eitoken,
                                action: 'editinvoicenumber',
                                id_order: id_order,
                                document_type: document_type,
                                new_number: new_number,
                                edit: 1
                            },
                            traditional: true,
                            success: function(data) {
                                if (data.success) {
                                    updateInvoice(obj);

                                    showSuccessMessage(data.text);

                                    jc.close();
                                } else {
                                    $('.ei_alert_invoice_number span').html(data.text);
                                    $('.ei_alert_invoice_number').show();
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                        return false;
                    }
                }
            }
        });
    });

    $('body').on('click', '.ei_edit_invoice_date', function(e) {
        e.preventDefault();

        var obj = $('.ei_panel_invoice');
        var id_order = obj.data('order-id');
        var document_type = obj.data('type');

        var jc = $.confirm({
            title: ei_edit_invoice_date,
            animation: 'zoom',
            closeIcon: true,
            closeAnimation: 'scale',
            columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
            useBootstrap: true,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            content: function() {
                var html = null;

                $.ajax({
                    type: 'POST',
                    url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                    cache: false,
                    async: false,
                    dataType: 'json',
                    data: {
                        ajax: 1,
                        token: eitoken,
                        action: 'editinvoicedate',
                        id_order: id_order,
                        document_type: document_type,
                        edit: 0
                    },
                    traditional: true,
                    success: function(data) {
                        if (data.success) {
                            html = data.html;
                        } else {
                            showErrorMessage(data.text);
                        }
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        showErrorMessage(textStatus + ': ' + errorThrown);
                    }
                });

                return html;
            },
            buttons: {
                close: {
                    text: ei_close,
                },
                change: {
                    text: ei_change,
                    btnClass: 'btn-primary',
                    keys: ['enter'],
                    action: function() {
                        var new_date = $('#ei_date').val();

                        $.ajax({
                            type: 'POST',
                            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                            cache: false,
                            async: false,
                            dataType: 'json',
                            data: {
                                ajax: 1,
                                token: eitoken,
                                action: 'editinvoicedate',
                                id_order: id_order,
                                document_type: document_type,
                                new_date: new_date,
                                edit: 1
                            },
                            traditional: true,
                            success: function(data) {
                                if (data.success) {
                                    updateInvoice(obj);

                                    showSuccessMessage(data.text);

                                    jc.close();
                                } else {
                                    $('.ei_alert_invoice_date span').html(data.text);
                                    $('.ei_alert_invoice_date').show();
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                        return false;
                    }
                }
            }
        });
    });

    $('body').on('click', '.ei_removeinvoice', function(e) {
        e.preventDefault();

        var obj = $('.ei_panel_invoice');
        var id_order = obj.data('order-id');
        var document_type = obj.data('type');

        $.confirm({
            title: null,
            animation: 'zoom',
            closeIcon: true,
            closeAnimation: 'scale',
            columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
            useBootstrap: true,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            content: function() {
                return '<h2>' + ei_remove_invoice + '</h2>';
            },
            buttons: {
                close: {
                    text: ei_close,
                },
                remove: {
                    text: ei_remove,
                    btnClass: 'btn-danger',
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
                                document_type: document_type,
                                action: 'removeinvoice',
                            },
                            traditional: true,
                            success: function(data) {
                                if (data.success) {
                                    updateInvoice(obj);

                                    showSuccessMessage(data.text);
                                } else {
                                    showErrorMessage(data.text);
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                    }
                },
            }
        });
    });

    $('body').on('click', '.ei_generateinvoice', function(e) {
        e.preventDefault();

        var obj = $('.ei_panel_invoice');
        var id_order = obj.data('order-id');
        var document_type = $(this).data('type');

        $.ajax({
            type: 'POST',
            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            async: false,
            dataType: 'json',
            data: {
                ajax: 1,
                token: eitoken,
                action: 'regenerateinvoice',
                id_order: id_order,
                document_type: document_type
            },
            traditional: true,
            success: function(data) {
                if (data.success) {
                    updateInvoice(obj);
                } else {
                    showErrorMessage(data.text);
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                showErrorMessage(textStatus + ': ' + errorThrown);
            }
        });
    });

    $('body').on('click', '.ei_saveadditionalenote', function(e) {
        e.preventDefault();

        var obj = $('.ei_panel_invoice');
        var id_order = obj.data('order-id');
        var document_type = obj.data('type');
        var additional_note = $('textarea[name="ei_additional_note"').val();

        $.ajax({
            type: 'POST',
            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            async: false,
            dataType: 'json',
            data: {
                ajax: 1,
                token: eitoken,
                action: 'saveadditionalenote',
                id_order: id_order,
                document_type: document_type,
                additional_note: JSON.stringify(additional_note)
            },
            traditional: true,
            success: function(data) {
                if (data.success) {
                    showSuccessMessage(data.text);
                } else {
                    showErrorMessage(data.text);
                }

                updateInvoice(obj);
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                showErrorMessage(textStatus + ': ' + errorThrown);
            }
        });
    });

    $('body').on('click', '.ei_regenerateinvoice', function(e) {
        e.preventDefault();

        var obj;
        if ($('table.table.einvoice').length > 0) {
            obj = $(this).parent().parent().parent().parent().parent().find('.ei_reference a');
        } else {
            obj = $('.ei_panel_invoice');
        }

        var id_order = obj.data('order-id');
        var document_type = obj.data('type');

        $.ajax({
            type: 'POST',
            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            async: false,
            dataType: 'json',
            data: {
                ajax: 1,
                token: eitoken,
                action: 'regenerateinvoice',
                id_order: id_order,
                document_type: document_type
            },
            traditional: true,
            success: function(data) {
                if (data.success) {
                    showSuccessMessage(data.text);
                } else {
                    showErrorMessage(data.text);
                }

                updateInvoice(obj);
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                showErrorMessage(textStatus + ': ' + errorThrown);
            }
        });
    });

    $('body').on('click', '.ei_creditnote', function(e) {
        e.preventDefault();

        var obj = $('.ei_panel_invoice');
        var id_order = obj.data('order-id');

        $.ajax({
            type: 'POST',
            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            async: false,
            dataType: 'json',
            data: {
                ajax: 1,
                token: eitoken,
                action: 'generatecreditnote',
                id_order: id_order,
            },
            traditional: true,
            success: function(data) {
                if (data.success) {
                    updateInvoice(obj);

                    showSuccessMessage(data.text);
                } else {
                    showErrorMessage(data.text);
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                showErrorMessage(textStatus + ': ' + errorThrown);
            }
        });
    });

    $('body').on('click', 'a.action-download, .action-download a', function(e) {
        e.preventDefault();

        var obj;
        if ($('table.table.einvoice').length > 0) {
            obj = $(this).parent().parent().parent().parent().find('.ei_reference a');
        } else {
            obj = $('.ei_panel_invoice');
        }

        var id_order = obj.data('order-id');
        var document_type = obj.data('type');
        var id_invoice = obj.data('id');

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
                document_type: document_type,
                id_invoice: id_invoice,
                action: 'getinvoice',
                download: 1,
            },
            traditional: true,
            success: function(res) {
                if (res.success) {
                    const a = document.createElement('a');
                    a.style = 'display: none';
                    document.body.appendChild(a);

                    const url = res.filepath;
                    a.href = url;
                    a.download = res.filename;
                    a.click();
                    URL.revokeObjectURL(url);
                } else {
                    $.alert({
                        title: ei_generate_invoice,
                        columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
                        useBootstrap: true,
                        bootstrapClasses: {
                            container: 'bootstrap',
                        },
                        content: function() {
                            return '<h3>' + res.text + '</h3>';
                        }
                    });
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
            }
        });
    });

    $('body').on('click', 'a.action-view, .action-view a, .ei_viewinvoice', function(e) {
        e.preventDefault();

        var obj;
        if ($('table.table.einvoice').length > 0) {
            obj = $(this).parent().parent().parent().parent().find('.ei_reference a');
        } else {
            if ($(this).data('from') == 'history') {
                obj = $(this);
            } else {
                obj = $('.ei_panel_invoice');
            }
        }

        var id_order = obj.data('order-id');
        var document_type = obj.data('type');
        var id_invoice = obj.data('id');

        $.confirm({
            title: null,
            animation: 'zoom',
            closeIcon: true,
            closeAnimation: 'scale',
            columnClass: 'col-xs-12 col-sm-offset-2 col-sm-8',
            useBootstrap: true,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            content: function() {
                var html = '';

                $.ajax({
                    type: 'POST',
                    url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                    cache: false,
                    async: false,
                    dataType: 'json',
                    data: {
                        ajax: 1,
                        token: eitoken,
                        action: 'showinvoice',
                        id_order: id_order,
                        document_type: document_type,
                        id_invoice: id_invoice
                    },
                    traditional: true,
                    success: function(res) {
                        html = res;
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                    }
                });

                return html;
            },
            buttons: {
                download_pdf: {
                    text: ei_download_pdf,
                    btnClass: 'btn-primary',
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
                                document_type: document_type,
                                id_invoice: id_invoice,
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
                                    const url = URL.createObjectURL(data);

                                    a.href = url;
                                    a.download = res.filename;
                                    a.click();
                                    URL.revokeObjectURL(url);
                                } else {
                                    $.alert({
                                        title: ei_generate_invoice,
                                        columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
                                        useBootstrap: true,
                                        bootstrapClasses: {
                                            container: 'bootstrap',
                                        },
                                        content: function() {
                                            return '<h3>' + res.text + '</h3>';
                                        }
                                    });
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                    }
                },
                download_xml: {
                    text: ei_download_xml,
                    btnClass: 'btn-primary',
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
                                document_type: document_type,
                                id_invoice: id_invoice,
                                action: 'getinvoice',
                                download: 1,
                                pdf: 0
                            },
                            traditional: true,
                            success: function(res) {
                                if (res.success) {
                                    const a = document.createElement('a');
                                    a.style = 'display: none';
                                    document.body.appendChild(a);

                                    const url = res.filepath;
                                    a.href = url;
                                    a.download = res.filename;
                                    a.click();
                                    URL.revokeObjectURL(url);
                                } else {
                                    $.alert({
                                        title: ei_generate_invoice,
                                        columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
                                        useBootstrap: true,
                                        bootstrapClasses: {
                                            container: 'bootstrap',
                                        },
                                        content: function() {
                                            return '<h3>' + res.text + '</h3>';
                                        }
                                    });
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                    }
                },
                close: {
                    text: ei_close,
                },
            }
        });
    });

    $('body').on('click', '#signedfile-name, #signedfile-selectbutton', function(e) {
        $('#signedfile').trigger('click');
    });

    $('body').on('change', '#signedfile', function(e) {
        var filename = e.target.files[0].name;
        $('#signedfile-name').val(filename);
    });

    $('body').on('click', '.ei_uploadinvoice', function(e) {
        e.preventDefault();

        var obj;
        if ($('table.table.einvoice').length > 0) {
            obj = $(this).parent().parent().parent().parent().parent().find('.ei_reference a');
        } else {
            obj = $('.ei_panel_invoice');
        }

        var id_order = obj.data('order-id');
        var document_type = obj.data('type');

        var jc = $.confirm({
            title: ei_upload_signed_file + ' (.xml, .p7m)',
            animation: 'zoom',
            closeIcon: true,
            closeAnimation: 'scale',
            columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
            useBootstrap: true,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            content: function() {
                var html = "<div id='signedfile-error' class='alert alert-danger hidden' role='alert'></div>";
                html += "<input id='signedfile' name='signedfile' type='file' accept='.xml, .p7m' class='hide'>";
                html += "<div class='dummyfile input-group'>";
                html += "<span class='input-group-addon'><i class='icon-file'></i></span>";
                html += "<input id='signedfile-name' name='signedfile-name' type='text' readonly=''>";
                html += "<span class='input-group-btn'>";
                html += "<button id='signedfile-selectbutton' name='signedfile' type='button' class='btn btn-default'>";
                html += "<i class='icon-folder-open'></i> " + ei_select_file;
                html += "</button></span></div>";

                return html;
            },
            buttons: {
                close: {
                    text: ei_close,
                },
                upload: {
                    text: ei_upload,
                    btnClass: 'btn-primary',
                    keys: ['enter'],
                    action: function() {
                        var self = this;
                        var file_data = $('#signedfile').prop('files')[0];   
                        var form_data = new FormData();                  
                        form_data.append('file', file_data);

                        $.ajax({
                            type: 'POST',
                            url: ei_module_dir + 'einvoice/ajax.php?action=uploadfile&id_order=' + id_order + '&id_shop=' + id_shop + '&document_type=' + document_type + '&token=' + eitoken + '&rand=' + new Date().getTime(),
                            cache: false,
                            async: false,
                            dataType: 'json',
                            contentType: false,
                            processData: false,
                            data: form_data,
                            success: function(data) {
                                if (data.success) {
                                    updateInvoice(obj);

                                    showSuccessMessage(data.text);

                                    jc.close();
                                } else {
                                    var error = $('#signedfile-error');
                                    error.html("<span>" + data.text + "</span>");
                                    error.removeClass('hidden');
                                    //jc.setContent(data.text);
                                    return false;
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                            }
                        });
                        return false;
                    }
                },
            }
        });
    });

    $('body').on('click', '.ei_sendinvoice', function(e) {
        e.preventDefault();

        var obj;
        if ($('table.table.einvoice').length > 0) {
            obj = $(this).parent().parent().parent().parent().parent().find('.ei_reference a');
        } else {
            obj = $('.ei_panel_invoice');
        }

        var id_order = obj.data('order-id');
        var document_type = obj.data('type');

        $.confirm({
            title: document_type == 'TD04' ? ei_send_slip : ei_send_invoice,
            animation: 'zoom',
            closeIcon: true,
            closeAnimation: 'scale',
            columnClass: 'col-xs-12 col-sm-offset-2 col-sm-8',
            useBootstrap: true,
            bootstrapClasses: {
                container: 'bootstrap',
            },
            content: function() {
                var html = '';

                $.ajax({
                    type: 'POST',
                    url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                    cache: false,
                    async: false,
                    dataType: 'json',
                    data: {
                        ajax: 1,
                        token: eitoken,
                        action: 'showinvoice',
                        id_order: id_order,
                        document_type: document_type
                    },
                    traditional: true,
                    success: function(res) {
                        html = res;
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                    }
                });

                return html;
            },
            buttons: {
                close: {
                    text: ei_close,
                },
                send: {
                    text: ei_send_now,
                    btnClass: 'btn-primary',
                    keys: ['enter'],
                    action: function() {
                        var self = this;

                        $.ajax({
                            type: 'POST',
                            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                            cache: false,
                            async: true,
                            dataType: 'json',
                            data: {
                                ajax: 1,
                                token: eitoken,
                                action: 'sendmail',
                                id_order: id_order,
                                document_type: document_type
                            },
                            traditional: true,
                            beforeSend: function() {
                                self.$$send.prop('disabled', true);
                                self.setContent("<span class='h4'>" + ei_send_invoice_sending + "</span>");
                            },
                            success: function(data) {
                                if (data.success) {
                                    updateInvoice(obj);

                                    self.setContentAppend("<br><span class='h4'>" + data.text + "</span>");
                                } else {
                                    self.setContentAppend("<br><span class='h4'><strong>" + ei_error + ":</strong> " + data.text + "</span>");
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                self.setContentAppend("<br><span class='h4'><strong>" + ei_error + ":</strong> " + textStatus + ': ' + errorThrown + "</span>");
                            }
                        });
                        return false;
                    }
                },
            }
        });
    });

    $('body').on('click', '.einvoice_set_status', function(e) {
        e.preventDefault();

        var obj = $(this);
        var id_invoice = obj.data('id');

        var status;
        var status_text = "";
        if (obj.data('action') == 'delivery') {
            status = 'DELIVERY';
            status_text = ei_change_status_delivery_text;
        } else if (obj.data('action') == 'ready') {
            status = 'READY';
            status_text = ei_change_status_ready_text;
        }

        if (status) {
            var jc = $.confirm({
                title: ei_change_status,
                animation: 'zoom',
                closeIcon: true,
                closeAnimation: 'scale',
                columnClass: 'col-xs-12 col-sm-offset-4 col-sm-4',
                useBootstrap: true,
                bootstrapClasses: {
                    container: 'bootstrap',
                },
                content: function() {
                    var html = "<span class='h3 text-danger'>" + status_text + "<span><br/>";
                    html += "<span class='h3 text-danger'>" + ei_action_irreversible + "</span>";
                    return html;
                },
                buttons: {
                    close: {
                        text: ei_close,
                    },
                    change: {
                        text: ei_change,
                        btnClass: 'btn-danger',
                        keys: ['enter'],
                        action: function() {
                            var self = this;

                            $.ajax({
                                type: 'POST',
                                url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
                                cache: false,
                                async: true,
                                dataType: 'json',
                                data: {
                                    ajax: 1,
                                    token: eitoken,
                                    action: 'setstatus',
                                    id_invoice: id_invoice,
                                    status: status
                                },
                                traditional: true,
                                success: function(data) {
                                    if (data.success) {
                                        var row;
                                        if ($('table.table.einvoice').length > 0) {
                                            row = $('table.einvoice tbody tr > td span[data-id=' + data.id_invoice + '][data-type=' + data.document_type + ']').parent().parent().parent();
                                        } else {
                                            row = $('.ei_panel_invoice');
                                        }

                                        updateInvoice(row);

//                                        row.find('.ei_invoice_status').html(data.status_html);

//                                        var actions = row.find('.ei_actions');
//                                        actions.find('.action-upload').addClass('hidden');
//                                        actions.find('.ei_uploadinvoice').prop('disabled', true);

                                        if (status == 'DELIVERY') {
//                                            actions.find('.action-regenerate').addClass('hidden');
//                                            actions.find('.ei_removeinvoice').prop('disabled', true);
//                                            actions.find('.ei_regenerateinvoice').prop('disabled', true);
//                                            actions.find('.ei_sendinvoice').prop('disabled', true);

                                            $('#setDelivery').hide();
                                        } else if (status == 'READY') {
//                                            actions.find('.action-regenerate').removeClass('hidden');
//                                            actions.find('.ei_removeinvoice').prop('disabled', false);
//                                            actions.find('.ei_regenerateinvoice').prop('disabled', false);
//                                            actions.find('.ei_sendinvoice').prop('disabled', false);

                                            $('#setReady').hide();
                                        }

                                        showSuccessMessage(data.text);
                                    } else {
                                        showErrorMessage(data.text);
                                    }
                                    jc.close();
                                },
                                error: function(XMLHttpRequest, textStatus, errorThrown) {
                                    showErrorMessage('Error: ' + textStatus + ': ' + errorThrown);
                                }
                            });
                            return false;
                        }
                    },
                }
            });
        }
    });

    function updateInvoice(obj)
    {
        var id_order = obj.data('order-id');
        var document_type = obj.data('type');

        if (typeof document_type == 'undefined') {
            document_type = null;
        }

        $.ajax({
            type: 'POST',
            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            async: false,
            dataType: 'json',
            data: {
                ajax: 1,
                token: eitoken,
                action: 'getdata',
                id_order: id_order,
                document_type: document_type
            },
            traditional: true,
            success: function(data) {
                var row;
                if (data.success) {
                    if (obj.data('from') == 'table') {
                        row = $('table.einvoice tbody tr > td.ei_reference a[data-id=' + data.id_invoice + '][data-type=' + data.document_type + ']').parent().parent();
                    } else if (obj.data('from') == 'order' || $('body').hasClass('adminorders')) {
                        row = $('.ei_panel_invoice');

                        if (data.is_last) {
                            if (!row.hasClass('hidden')) {
                                row.addClass('hidden');
                            }
                            if ($('.ei_panel_no_invoice').hasClass('hidden')) {
                                $('.ei_panel_no_invoice').removeClass('hidden');
                            }
                        } else {
                            if (!$('.ei_panel_no_invoice').hasClass('hidden')) {
                                $('.ei_panel_no_invoice').addClass('hidden');
                            }
                            if (row.hasClass('hidden')) {
                                row.removeClass('hidden');
                            }
                        }

                        if (data.can_edit) {
                            if (data.document_type != 'TD04') {
                                $('.ei_edit_document_type').removeClass('hidden');
                            }
                            $('.ei_edit_invoice_number').removeClass('hidden');
                            $('.ei_edit_invoice_date').removeClass('hidden');
                        } else {
                            if (!$('.ei_edit_document_type').hasClass('hidden')) {
                                $('.ei_edit_document_type').addClass('hidden');
                            }
                            if (!$('.ei_edit_invoice_number').hasClass('hidden')) {
                                $('.ei_edit_invoice_number').addClass('hidden');
                            }
                            if (!$('.ei_edit_invoice_date').hasClass('hidden')) {
                                $('.ei_edit_invoice_date').addClass('hidden');
                            }
                        }

                        $('input#ei_invoice_number').val(data.number);
                        $('.ei_panel_invoice').data('id', data.id_invoice).data('type', data.document_type).data('order-id', id_order);
                    }

                    row.find('.ei_invoice_type').html(data.document_desc);
                    row.find('.ei_invoice_number').html(data.number_formatted);
                    row.find('.ei_invoice_number_formatted').html(data.number_formatted);
                    row.find('.ei_invoice_status').html(data.status_html);
                    row.find('.ei_invoice_date').html(data.date_add);
                    row.find('.ei_invoice_date_sent').html(data.date_sent);

                    var actions = row.find('.ei_actions');

                    if (data.action_remove) {
                        actions.find('.ei_removeinvoice').prop('disabled', false);
                    } else {
                        actions.find('.ei_removeinvoice').prop('disabled', true);
                    }

                    if (data.enable_generate) {
                        actions.find('.ei_generateinvoice').removeClass('hidden');
                    } else {
                        if (!actions.find('.ei_generateinvoice').hasClass('hidden')) {
                            actions.find('.ei_generateinvoice').addClass('hidden');
                        }
                    }

                    if (data.enable_regenerate) {
                        actions.find('.action-regenerate').removeClass('hidden');
                        actions.find('.ei_regenerateinvoice').removeClass('hidden');
                    } else {
                        if (!actions.find('.action-regenerate').hasClass('hidden')) {
                            actions.find('.action-regenerate').addClass('hidden');
                        }
                        if (!actions.find('.ei_regenerateinvoice').hasClass('hidden')) {
                            actions.find('.ei_regenerateinvoice').addClass('hidden');
                        }
                    }

                    if (data.enable_upload) {
                        actions.find('.action-upload').removeClass('hidden');
                    } else {
                        if (!actions.find('.action-upload').hasClass('hidden')) {
                            actions.find('.action-upload').addClass('hidden');
                        }
                    }
                    if (data.action_upload) {
                        actions.find('.ei_uploadinvoice').prop('disabled', false);
                    } else {
                        actions.find('.ei_uploadinvoice').prop('disabled', true);
                    }

                    if (data.enable_creditnote) {
                        actions.find('.ei_creditnote').removeClass('hidden');
                    } else {
                        if (!actions.find('.ei_creditnote').hasClass('hidden')) {
                            actions.find('.ei_creditnote').addClass('hidden');
                        }
                    }

                    if (data.enable_sendinvoice) {
                        actions.find('.action-send').removeClass('hidden');
                    } else {
                        if (!actions.find('.action-send').hasClass('hidden')) {
                            actions.find('.action-send').addClass('hidden');
                        }
                    }
                    if (data.action_send) {
                        actions.find('.ei_sendinvoice').prop('disabled', false);
                    } else {
                        actions.find('.ei_sendinvoice').prop('disabled', true);
                    }

                    loadList();
                } else {
                    if (obj.data('from') == 'table') {
                        row = obj.parent().parent().parent().parent().parent();
                    } else if (obj.data('from') == 'order' || $('body').hasClass('adminorders')) {
                        row = $('.ei_panel_invoice');
                    }
                    row.find('.ei_invoice_status').html(data.status_html);

                    var actions = row.find('.ei_actions');
                    actions.find('.ei_sendinvoice').prop('disabled', true);
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                showErrorMessage(textStatus + ': ' + errorThrown);
            }
        });
    }
});

function changeAutoInvoice(obj)
{
    $('input[name=EI_AUTO_SEND_INVOICE]').removeAttr('disabled');
    if (obj.val() == 0) {
        $('input[name=EI_AUTO_SEND_INVOICE]').attr('disabled', 'disabled');
        $('input[name=EI_AUTO_SEND_INVOICE][value=0]').attr('checked', true);
    }
}

function loadList()
{
    var id_order = $('.ei_panel_invoice').data('order-id');

    if (typeof id_order !== 'undefined') {
        $.ajax({
            type: 'POST',
            url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
            cache: false,
            async: true,
            dataType: 'json',
            data: {
                ajax: 1,
                token: eitoken,
                action: 'getlist',
                id_order: id_order,
            },
            traditional: true,
            success: function(data) {
                if (data.success) {
                    $('#ei_documentlist').remove();
                    $(data.html).appendTo('.ei_actions');
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                showErrorMessage(textStatus + ': ' + errorThrown);
            }
        });
    }
}

function getEIStates()
{
    var id_country = $('#EI_SHOP_COUNTRY_ID').val();

    $.ajax({
        type: 'POST',
        url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
        cache: false,
        async: true,
        dataType: 'json',
        data: {
            ajax: 1,
            token: eitoken,
            action: 'states',
            country: id_country,
        },
        traditional: true,
        success: function(data) {
            var states = $('#EI_SHOP_STATE_ID');
            if (data.success) {
                $(states).empty();
                if (data.states) {
                    $.each(data.states, function(i, v) {
                        $('<option />', {
                            val: v.id,
                            text: v.name
                        }).appendTo(states);
                    });
                }
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            showErrorMessage(textStatus + ': ' + errorThrown);
        }
    });
}

function toggleInvoiceParams()
{
    var value = $('input[name=EI_INVOICE_PS_FORMAT]:checked').val();

    if (typeof value !== 'undefined' && value != 0) {
        $('input[name=EI_INVOICE_USE_ID]').parent().parent().parent().hide(200);
        $('input[name=EI_INVOICE_RESET]').parent().parent().parent().hide(200);
        $('input[name=EI_INVOICE_USE_YEAR]').parent().parent().parent().hide(200);
        $('input[name=EI_INVOICE_PREFIX]').parent().parent().hide(200);
        $('input[name=EI_INVOICE_NUMBER]').parent().parent().hide(200);
        $('input[name=EI_INVOICE_LENGTH]').parent().parent().hide(200);
    } else {
        $('input[name=EI_INVOICE_USE_ID]').parent().parent().parent().show(200);
        $('input[name=EI_INVOICE_RESET]').parent().parent().parent().show(200);
        $('input[name=EI_INVOICE_USE_YEAR]').parent().parent().parent().show(200);
        $('input[name=EI_INVOICE_PREFIX]').parent().parent().show(200);
        $('input[name=EI_INVOICE_NUMBER]').parent().parent().show(200);
        $('input[name=EI_INVOICE_LENGTH]').parent().parent().show(200);

        toggleInvoiceNumber();
    }
}

function toggleInvoiceNumber()
{
    var value = $('input[name=EI_INVOICE_USE_ID]:checked').val();

    if (typeof value !== 'undefined' && value != 0) {
        $('input[name=EI_INVOICE_NUMBER]').parent().parent().hide(200);
    } else {
        $('input[name=EI_INVOICE_NUMBER]').parent().parent().show(200);
    }
}

function checkProcess()
{
    if (percent >= 100) {
        percent = 100;
        return closeProgress();
    } else {
        $.ajax({
            cache: false,
            success: function(data) {
                if (percent <= 100) {
                    percent = data.percent;
                }
                if (jd) {
                    var html = '<div class="progress">';
                    html += '<div class="progress-bar" role="progressbar" aria-valuenow="' + parseInt(percent) + '" aria-valuemin="0" aria-valuemax="100" style="width: ' + parseInt(percent) + '%">';
                    html += parseInt(percent) + '%';
                    html += '</div></div>';

                    jd.setContent(html);
                }
            },
            url: ei_module_dir + 'einvoice/progress' + id_shop + '.json?' + new Date().getTime() + '&id_shop=' + id_shop,
        });
        t = setTimeout("checkProcess();", 250);
    }
}

function closeProgress()
{
    clearInterval(t);

    $.ajax({
        type: 'POST',
        url: ei_module_dir + 'einvoice/ajax.php?rand=' + new Date().getTime() + '&id_shop=' + id_shop,
        cache: false,
        async: false,
        data: {
            ajax: 1,
            token: eitoken,
            action: 'clearprogress',
        },
        success: function() {
            if (jd) {
                jd.close();
            }
            return true;
        }
    });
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
