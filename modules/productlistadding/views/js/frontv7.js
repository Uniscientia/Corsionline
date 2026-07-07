/*
 * 2007-2021 PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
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
 *  @author PrestaShop SA <contact@prestashop.com>
 *  @copyright  2007-2021 PrestaShop SA
 *  @license    http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
 *  International Registered Trademark & Property of PrestaShop SA
 */

var showModal =
    prestashop.blockcart.showModal ||
    function (modal) {
      var $body = $("body");
      $body.append(modal);
      $body.one("click", "#blockcart-modal", function (event) {
        if (event.target.id === "blockcart-modal") {
          $(event.target).remove();
        }
      });
    };
$(document).ready(function () {
  if (config_fields["show_add"] == 1 && config_fields["show_hover"] == 0) {
    addSizeDescription();
  }
  $(document).on("change", "select.attribute_select", function (e) {
    refreshCombination($(this));
  });

  if (
      config_fields["show_attributes"] == 1 &&
      config_fields["show_hover"] == 0
  ) {
    getAttributes();
  }

  if (config_fields["show_hover"] == 1) {
    showOnHover();
  } else if (
      config_fields["show_hover"] == 0 &&
      config_fields["show_attributes"] == 1
  ) {
    $(".thumbnail-container").addClass("no-hover");
  }
});

if (config_fields["show_attributes"] == 1) {
  $(document).ajaxComplete(function () {
    getAttributes();
  });
}

if (config_fields["show_hover"] == 1) {
  $(document).ajaxComplete(function () {
    showOnHover();
  });
} else if (
    config_fields["show_hover"] == 0 &&
    config_fields["show_attributes"] == 1
) {
  $(document).ajaxComplete(function () {
    $(".thumbnail-container").addClass("no-hover");
  });
}

function getAttributes() {
  $(document)
      .find(".product-description")
      .each(function (index) {
        if ($(this).outerHeight() < 200) {
          switch ($(this).find(".attribute_list").length) {
            case 0:
              $(this).attr("style", "height: 160px !important");
              break;
            case 1:
              $(this).attr("style", "height: 185px !important");
              break;
          }
        }
      });
}

function addSizeDescription() {
  $(".product-description").height(120);
}

function showOnHover() {
  $(".product-miniature").each(function (index, element) {
    if (config_fields["show_add"] == 1) {
      $(element).find(".product-description").height(70);
    }
    $(element).hover(
        function () {
          $(element).find(".quant_add_att").removeClass("dis-none");
          $(element).find(".product-description").addClass("bg-white-60");
          if (config_fields["show_add"] == 1) {
            $(element).find(".product-description").height(120);
          }
        },
        function () {
          $(element).find(".quant_add_att").addClass("dis-none");
          $(element).find(".product-description").removeClass("bg-white-60");
          if (config_fields["show_add"] == 1) {
            $(element).find(".product-description").height(70);
          }
        }
    );
  });
}

/* add to cart event */
$(document).on("click", ".add_to_cart_quantity", function (e) {
  e.preventDefault();
  var id_product = $(this)
      .closest(".product-miniature")
      .attr("data-id-product");
  var id_product_attribute = $(this)
      .closest(".product-miniature")
      .attr("data-id-product-attribute");

  if (config_fields["show_quantity"] == 1) {
    var qty = $(this)
        .closest(".product-miniature")
        .find("input[name=qty]")
        .val();
  } else {
    var minimal_quantity =
        products[id_product][id_product_attribute]["minimal_quantity"];
    var qty = minimal_quantity;
  }
  var groups = findCombinations($(this));
  $.post(
      page,
      "token=" +
      static_token +
      "&id_product=" +
      id_product +
      "&id_customization=0&id_product_attribute=" +
      id_product_attribute +
      "&qty=" +
      qty +
      "&add=1&action=update",
      null,
      "json"
  ).then(function (resp) {
    if (resp.hasError) {
      $.fancybox.open(
          [
            {
              type: "inline",
              autoScale: true,
              minHeight: 30,
              content: '<p class="fancybox-error">' + resp.errors + "</p>",
            },
          ],
          {
            padding: 0,
          }
      );
    } else {
      prestashop.emit("updateCart", {
        reason: {
          idProduct: resp.id_product,
          idProductAttribute: resp.id_product_attribute,
          linkAction: "add-to-cart",
          cart: resp.cart,
        },
        resp: resp,
      });
    }
  });
});
$(document).on("change", "input.number-quantity", function (e) {
  var id_product = $(this)
      .parents(".product-miniature")
      .attr("data-id-product");
  var id_product_attribute = $(this)
      .parents(".product-miniature")
      .attr("data-id-product-attribute");
  var quabtity_wanted = parseInt($(this).val());
  var quantity = parseInt(
      products[id_product][id_product_attribute]["quantity"]
  );
  var allow_order = $(this).attr("data_allow_order");
  if (quabtity_wanted > quantity && allow_order != 1) {
    $(this).val("1");
    $.fancybox.open(
        [
          {
            type: "inline",
            autoScale: true,
            minHeight: 30,
            content: '<p class="fancybox-error">' + error_stock + "</p>",
          },
        ],
        {
          padding: 0,
        }
    );
  } else {
    $(this).next().attr("disabled", false);
  }
});
/* if display attributes, adjust the position of quick view*/
if (config_fields["show_attributes"] == 1) {
  $(document).on("mouseenter", ".product-miniature a", function () {
    $(this)
        .parents(".product-miniature")
        .find(".quick-view")
        .css({display: "block", top: "-400px", left: "22%"});
  });
  $(document).on("mouseleave", ".product-miniature a", function () {
    $(this)
        .parents(".product-miniature")
        .find(".quick-view")
        .css({display: "none"});
  });
  if (config_fields["show_hover"] == 0) {
    getAttributes();
  }
}
$("body").on("change", ".quantity-color input.input-color", function () {
  $(this).closest("ul").find("li .input-color").removeClass("checked");
  $(this).prop("checked", false);
  $(this).addClass("checked");
  refreshCombination($(this));
});
$("body").on("change", ".quantity-radio input.input-radio", function () {
  $(this).closest("ul").find("li .input-radio").removeClass("checked");
  $(this).addClass("checked");
  refreshCombination($(this));
});

/* get the combinations of the selected elements */
function findCombinations(elm) {
  var list = [];
  var parent = elm.closest(".product-description");
  parent.find(".attribute_select").each(function () {
    var val = parseInt($(this).val());
    list.push(val);
  });
  parent.find(".quantity-color .input-color.checked").each(function () {
    var val = parseInt($(this).attr("value"));
    list.push(val);
  });
  parent.find(".quantity-radio .input-radio.checked").each(function () {
    var val = parseInt($(this).attr("value"));
    list.push(val);
  });
  return list;
}

function compareTwoLists(listOne, listTwo) {
  for (let index = 0; index < listOne.length; index++) {
    if (!listTwo.includes(listOne[index])) {
      return false
    }
  }
  return true
}

/* refresh all items after selecting attributes */
function refreshCombination(elm) {
  var listCom = findCombinations(elm);
  var idProduct = elm.attr("data-id-product");
  if (products[idProduct] != undefined) {
    var combinations = products[idProduct]["info"]["combinations"];
    var parent = elm.closest(".product-miniature");
    var allow_oosp = parent.find("input[name=allow_oosp]").val();

    parent.find(".add_to_cart_quantity").removeAttr("disabled");
    parent.find(".error-quantity").empty();

    for (var key in combinations) {
      let array_combination = $.map($(combinations[key]["liste"].split(',')), Number);
      if (compareTwoLists(listCom, array_combination)) {
        elm
            .closest(".product-miniature")
            .attr("data-id-product-attribute", key);
        parent
            .find("input.number-quantity")
            .val(products[idProduct][key]["minimal_quantity"]);
        if (products[idProduct]["total_qte"] == 0) {
          if (allow_oosp != 1) {
            parent.find(".add_to_cart_quantity").prop("disabled", true);
            parent.find(".error-quantity").append(error_stock);
          }
        } else if (
            products[idProduct][key]["quantity"] == 0 &&
            allow_oosp != 1
        ) {
          parent.find(".add_to_cart_quantity").prop("disabled", true);
          parent.find(".error-quantity").append(error_combination);
        }
      }
    }
  }
  var idProductAttribute = elm.closest(".product-miniature").attr("data-id-product-attribute");

  $.ajax({
    url: api_url_listadding,
    async: true,
    cache: true,
    data: {
      "action": "findPrice",
      "ajax": true,
      "id_product": idProduct,
      "id_product_attribute": idProductAttribute
    },
    success: function (resp) {
      var res = JSON.parse(resp);
      var productMiniature = elm.closest('.product-miniature')
      elm.closest('.product-miniature').find('span.price').text(res.price)
    }
  });
}

/** click action on button to down quantity **/
$(document).on("click", ".product_quantity_down1", function (e) {
  e.preventDefault();
  var currentVal = 1;
  var fieldName = $(this).data("field-qty");
  currentVal = parseInt($("input." + fieldName + "").val());
  if (!isNaN(currentVal) && currentVal > 1)
    $("input." + fieldName + "")
        .val(currentVal - 1)
        .trigger("keyup");
  else $("input." + fieldName + "").val(1);
});

/** click action on button to up quantity **/
$(document).on("click", ".product_quantity_up", function (e) {
  e.preventDefault();
  var currentVal = 1;
  fieldName = $(this).data("field-qty");
  currentVal = parseInt($("input." + fieldName + "").val());
  var quantityAvailableT = 100000000;
  if (!isNaN(currentVal) && currentVal < quantityAvailableT)
    $("input." + fieldName + "")
        .val(currentVal + 1)
        .trigger("keyup");
  else $("input." + fieldName + "").val(quantityAvailableT);
});