/**
* 2010-2021 Webkul.
*
* NOTICE OF LICENSE
*
* All right is reserved,
* Please go through LICENSE.txt file inside our module
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade this module to newer
* versions in the future. If you wish to customize this module for your
* needs please refer to CustomizationPolicy.txt file inside our module for more information.
*
* @author Webkul IN
* @copyright 2010-2021 Webkul IN
* @license LICENSE.txt
*/

"use strict";
$(document).ready(function () {
    $("#customer-form").attr("enctype", "multipart/form-data");
    $("#customer-form").attr("enctype", "multipart/form-data");
    $('#customer-form input[type="number"]').attr("type", "text");

    if (typeof fileField !== typeof undefined) {
        $.each(fileField, function (key, value) {
            if (typeof value !== typeof undefined) {
                var $download = $("input[name=wkdownload_" + value + "]");
                var $delete = $("input[name=wkdelete_" + value + "]");
                $download.attr("download-id", value);
                $delete.attr("delete-id", value);
                $download
                    .parent()
                    .parent()
                    .attr({
                        class: "form-group"
                    });

                $download.parent().attr({
                    style: "width:150px"
                });

                $download.attr({
                    class: "btn btn-default"
                });

                $delete.attr({
                    class: "btn btn-default"
                });
                $delete.parent().attr({
                    class: ""
                });
                $delete
                    .parent()
                    .prev()
                    .remove();
                $download
                    .parent()
                    .next()
                    .remove();
            }
            $($download).on("click", function (e) {
                e.preventDefault();
                var downloadId = $(this).attr("download-id");
                if (typeof downloadId !== typeof undefined) {
                    window.location = mediaLink + "&id_attachment=" + downloadId;
                }
            });

            $($delete).on("click", function (e) {
                e.preventDefault();
                var deleteId = $(this).attr("delete-id");
                if (typeof deleteId !== typeof undefined) {
                    $.ajax({
                        url: mediaLink,
                        cache: false,
                        type: "POST",
                        data: {
                            id_delete: deleteId
                        },
                        success: function (data) {
                            if (data) {
                                location.reload(true);
                            }
                        }
                    });
                }
            });
        });
    }

    if (typeof checkBoxFieldId !== typeof undefined) {
        $.each(checkBoxFieldId, function (key, value) {
            if (typeof key !== typeof undefined) {
                var $checkboxFieldName = $("input[name=wkcheckbox_" + key + "]");
                $checkboxFieldName
                    .parent()
                    .parent()
                    .next()
                    .css("margin-top", "-16px");
                $checkboxFieldName.remove();
                /*$checkboxFieldName.parent().next().remove();
				$checkboxFieldName.parent().remove();*/
                if (typeof value !== typeof undefined) {
                    $.each(value, function (k, v) {
                        var $fieldName = $checkboxFieldName.val();
                        var $checkboxField = $("input[name=" + $fieldName + "_" + v + "]");
                        $checkboxField.attr("checked", "checked");
                    });
                }
            }
        });
    }

    if (typeof multipleSelect !== typeof undefined) {
        $.each(multipleSelect, function (key, value) {
            if (typeof key !== typeof undefined) {
                var $selectField = $("select[name='" + key + "[]']");
                $selectField.attr("class", "form-control");
                $selectField.css("overflow", "auto");
                $selectField.attr("multiple", "multiple");
                if (typeof multiSelectValue !== typeof undefined) {
                    $('select[name="' + key + '[]"] option').attr("selected", false);
                    $.each(multiSelectValue, function (k, v) {
                        $('select[name="' + key + '[]"] option[value=' + v + "]").attr(
                            "selected",
                            true
                        );
                    });
                }
            }
        });
    }
    //to resolve error when file size is greater than max upload limit
    $('input[type="file"]').on("change", function (e) {
        if (typeof this.files[0] != "undefined") {
            if (this.files[0].size > maxSizeAllowed * 1000000) {
                $(this).siblings('.wk-custom-append').remove();
                $(this).siblings('.form-control-comment').hide();
                $(this).after('<span class="wk-custom-append" style="color:red">' + largefileerror + '</span>')
                $(this).focus();
                $("form").submit(function (e) {
                    e.preventDefault();
                });
            } else {
                $('form').unbind('submit');
                $(this).siblings('.form-control-comment').show();
                $(this).siblings('.wk-custom-append').remove();
            }
        }
    });

});