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

$(document).ready(function() {
  $("#inputtype").on("change", function() {
    var val = this.value;
    if (this.value == "" || this.value == null) {
      $("#radio_info").hide();
      $("#check_info").hide();
      $("#file_info").hide();
      $("#validationtype").hide();
      $("#req_field").hide();
      $("#show_on_account").hide();
      $("#status_info").hide();
      $("#char_limit").hide();
      $("#multiple_option").hide();
      $("#dropdown_label_info,.CustomDropDown").hide();
      $("#check_info,.CustomCheckBox").hide();
      $("#default_value").show();
      return false;
    }
    fieldManage(val);
  });

  // remove checkbox label
  $(document).on("click", ".remove_checkboxlabel", function(e) {
    e.preventDefault();
    $(this)
      .closest("div.form-group")
      .remove();
  });

  $(document).on("click", "#optin_on", function() {
    $("input#optin_on").attr("checked", "checked");
    $("input#optin_off").removeAttr("checked");
  });

  $(document).on("click", "#optin_off", function() {
    $("input#optin_off").attr("checked", "checked");
    $("input#optin_on").removeAttr("checked");
  });

  $(document).on("click", "#newsletter_on", function() {
    $("input#newsletter_on").attr("checked", "checked");
    $("input#newsletter_off").removeAttr("checked");
  });

  $(document).on("click", "#newsletter_off", function() {
    $("input#newsletter_off").attr("checked", "checked");
    $("input#newsletter_on").removeAttr("checked");
  });

  $(document).on("click", "#show_prices_on", function() {
    $("input#show_prices_on").attr("checked", "checked");
    $("input#show_prices_off").removeAttr("checked");
  });

  $(document).on("click", "#show_prices_off", function() {
    $("input#show_prices_off").attr("checked", "checked");
    $("input#show_prices_on").removeAttr("checked");
  });

  $(document).on("click", "#multicheck_on", function() {
    $("input#multicheck_on").attr("checked", "checked");
    $("input#multicheck_off").removeAttr("checked");
  });

  $(document).on("click", "#multicheck_off", function() {
    $("input#multicheck_off").attr("checked", "checked");
    $("input#multicheck_on").removeAttr("checked");
  });

  $("#account-creation_form").attr("enctype", "multipart/form-data");
  // for error check which filed was selected when error occurs
  if ($("#inputtype option:selected").val()) {
    var inputtype_selected_val = $("#inputtype option:selected").val();
    fieldManage(inputtype_selected_val);
  }

  var i = 1;
  var count_options = $("#count_options").val();
  count_options = parseInt(count_options);
  if (count_options > 0) {
    i = count_options;
  } else {
    i = 1;
  }

  $(document).on("click", "#add_another_dropdownvalue", function(e) {
    e.preventDefault();
    var max_options = $("#max_options").val();
    i = i + 1;
    var data =
      '<div class="form-group"><span class="col-lg-3"></span><div class="col-lg-3">';
    $.each(languages, function(key, language) {
      data +=
        '<input type="text" id="default_value_' +
        i +
        "_" +
        language.id_lang +
        '" name="display_value_' +
        i +
        "_" +
        language.id_lang +
        '" class="display_value1 dropdown_value_all dropdown_value_' +
        language.id_lang +
        '"  placeholder="' +
        displayValue +
        '" value=""';

      if (current_lang.id_lang != language.id_lang) {
        data += ' style="display:none;"';
      }
      data += "/>";
    });
    data += "</div>";

    data +=
      '<div class="col-lg-1"><a href="#" class="remove_dropdownvalue btn btn-default" data-remove-id="' +
      i +
      '">' +
      remove +
      "</a></div></div>";
    $("#dropdown_label_info").after(data);
    max_options += "," + i;
    $("#max_options").val(max_options);
  });

  // remove dropdown value option
  $(document).on("click", ".remove_dropdownvalue", function(e) {
    e.preventDefault();
    remove_id = $(this).attr("data-remove-id");
    unique_id = $(this).data('remove-unique');
    var is_set = $("#set").val();
    // remove entry
    $('#wk_custom_value_'+unique_id).remove();
    if (is_set == 0) {
      var is_optionid = $(this).attr("is_optionid");
      if (typeof is_optionid == "undefined") {
        //nothing to do
      } else {
        var remove_option_id = $("#remove_option_id").val();
        if (remove_option_id == "")
          $("#remove_option_id").attr("value", is_optionid);
        else {
          remove_option_id = remove_option_id + "," + is_optionid;
          $("#remove_option_id").attr("value", remove_option_id);
        }
      }
    }
    $(this)
      .parent()
      .parent()
      .remove();
    var max_options = $("#max_options").val();
    var new_max_options = "1";
    var remove_option = max_options.split(",");
    $.each(remove_option, function(key, value) {
      if (value != remove_id && value != "1") {
        new_max_options += "," + value;
      }
    });
    var max_options = $("#max_options").val(new_max_options);
    $('#wk_custom_value_'+unique_id).remove();
  });

  $(document).on("click", "#add_another_checkboxlabel", function(e) {
    e.preventDefault();
    var max_options = $("#max_options").val();
    i = i + 1;
    var data =
      '<div class="form-group"><span class="col-lg-3"></span><div class="col-lg-3">';
    $.each(languages, function(key, language) {
      data +=
        '<input type="text" name="mp_check_val_' +
        i +
        "_" +
        language.id_lang +
        '" class="checkbox_value_all checkbox_value_' +
        language.id_lang +
        '"  placeholder="' +
        displayValue +
        '" value=""';

      if (current_lang.id_lang != language.id_lang) {
        data += ' style="display:none;"';
      }
      data += "/>";
    });
    data += "</div>";

    data +=
      '<div class="col-lg-1"><a href="#" class="remove_checkbox btn btn-default" data-remove-id="' +
      i +
      '">' +
      remove +
      "</a></div></div>";
    $("#check_info").after(data);
    max_options += "," + i;
    $("#max_options").val(max_options);
  });

  // remove checkbox value option
  $(document).on("click", ".remove_checkbox", function(e) {
    e.preventDefault();
    remove_id = $(this).attr("data-remove-id");
    unique_id = $(this).data('remove-unique');
    var is_set = $("#set").val();
    if (is_set == 0) {
      var is_optionid = $(this).attr("is_optionid");
      if (typeof is_optionid == "undefined") {
        //nothing to do
      } else {
        var remove_option_id = $("#remove_option_id").val();
        if (remove_option_id == "")
          $("#remove_option_id").attr("value", is_optionid);
        else {
          remove_option_id = remove_option_id + "," + is_optionid;
          $("#remove_option_id").attr("value", remove_option_id);
        }
      }
    }
    $(this)
      .parent()
      .parent()
      .remove();
    var max_options = $("#max_options").val();
    var new_max_options = "1";
    var remove_option = max_options.split(",");
    $.each(remove_option, function(key, value) {
      if (value != remove_id && value != "1") {
        new_max_options += "," + value;
      }
    });
    var max_options = $("#max_options").val(new_max_options);
    // remove entry
    $('#wk_custom_value_'+unique_id).remove();
  });
});

function fieldManage(val) {
  // for error check which filed was selected when error occurs
  if (val == "1") {
    $("#char_limit").show();
    $("#validationtype").show();
    $("#req_field").show();
    $("#show_on_account").show();
    $("#status_info").show();
    $("#default_value").show();
    $("#radio_info").hide();
    $("#check_info").hide();
    $("#file_info").hide();
    $("#dropdown_label_info,.CustomDropDown").hide();
    $("#multiple_option").hide();
    $("#char250").show();
    $("#char1000").hide();
    $("#check_info,.CustomCheckBox").hide();
  } else if (val == "2") {
    $("#char_limit").show();
    $("#validationtype").hide();
    $("#req_field").show();
    $("#show_on_account").show();
    $("#status_info").show();
    $("#default_value").show();
    $("#radio_info").hide();
    $("#check_info").hide();
    $("#file_info").hide();
    $("#dropdown_label_info,.CustomDropDown").hide();
    $("#multiple_option").hide();
    $("#char250").hide();
    $("#char1000").show();
    $("#check_info,.CustomCheckBox").hide();
  } else if (val == "3") {
    $("#default_value").hide();
    $("#char_limit").hide();
    $("#validationtype").hide();
    $("#req_field").show();
    $("#show_on_account").show();
    $("#status_info").show();
    $("#radio_info").show();
    $("#check_info").hide();
    $("#file_info").hide();
    $("#dropdown_label_info,.CustomDropDown").hide();
    $("#placeholder").hide();
    $("#multiple_option").hide();
    $("#check_info,.CustomCheckBox").hide();
  } else if (val == "4") {
    $("#char_limit").hide();
    $("#radio_info").hide();
    $("#validationtype").hide();
    $("#req_field").show();
    $("#show_on_account").show();
    $("#status_info").show();
    $("#file_info").hide();
    $("#dropdown_label_info,.CustomDropDown").hide();
    $("#default_value").hide();
    $("#placeholder").hide();
    $("#multiple_option").hide();
    $("#check_info").show();
  } else if (val == "5") {
    $("#char_limit").hide();
    $("#radio_info").hide();
    $("#validationtype").hide();
    $("#req_field").show();
    $("#show_on_account").show();
    $("#status_info").show();
    $("#check_info").hide();
    $("#dropdown_label_info,.CustomDropDown").hide();
    $("#default_value").hide();
    $("#placeholder").hide();
    $("#multiple_option").hide();
    $("#file_info").show();
    $("#check_info,.CustomCheckBox").hide();
  } else if (val == "6") {
    $("#char_limit").hide();
    $("#radio_info").hide();
    $("#validationtype").hide();
    $("#req_field").show();
    $("#show_on_account").show();
    $("#status_info").show();
    $("#check_info").hide();
    $("#file_info").hide();
    $("#default_value").hide();
    $("#placeholder").hide();
    $("#dropdown_label_info").show();
    $("#multiple_option").show();
    $("#check_info,.CustomCheckBox").hide();
  }
}

function showExtraLangField(lang_iso_code, id_lang) {
  $("#label_lang_btn").html(lang_iso_code + ' <span class="caret"></span>');
  $("#default_value_lang_btn").html(
    lang_iso_code + ' <span class="caret"></span>'
  );
  $(".dropdown_value_lang_btn").html(
    lang_iso_code + ' <span class="caret"></span>'
  );
  $(".checkbox_value_lang_btn").html(
    lang_iso_code + ' <span class="caret"></span>'
  );
  $(".radio1_value_lang_btn").html(
    lang_iso_code + ' <span class="caret"></span>'
  );
  $(".radio2_value_lang_btn").html(
    lang_iso_code + ' <span class="caret"></span>'
  );

  $(".label_name_all").hide();
  $("#label_name_" + id_lang).show();
  $(".default_value_all").hide();
  $("#default_value_" + id_lang).show();
  $(".dropdown_value_all").hide();
  $(".checkbox_value_all").hide();
  $(".radio1_value_all").hide();
  $(".radio2_value_all").hide();

  $(".dropdown_value_" + id_lang).show();
  $(".checkbox_value_" + id_lang).show();
  $(".radio1_value_" + id_lang).show();
  $(".radio2_value_" + id_lang).show();
}
$(document).on("focusout", '.wk_multple_val_option', function() {
  var inputId = $(this).data('input_id');
  var optionId = $(this).data('input_option_id');
  var langId = $(this).data('input_lang');
  var option = $(this).val();
  if (typeof (optionId) !== 'undefined') {
    $.ajax({
      url: custom_field_controller,
      type: "post",
      async: true,
      dataType: "json",
      data: {
          ajax: true,
          action: "changeOptionValue",
          inputId: inputId,
          optionId: optionId,
          langId: langId,
          option: option
      },
      success: function (response) {
        if (response.success) {
            //showSuccessMessage('Value updated');
        }
      }
    })
  }
})
