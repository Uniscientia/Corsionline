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

$(document).ready(function () {
  addContent();
});

function hideAdd() {
  $(document).find(".ajax_add_to_cart_quantity").hide();
  $(document).find(".quantity-container").hide();
  $(document).find(".ajax_add_to_cart_button").hide();
  $(document).find("#quantity_wanted").hide();
}

function setAnimAdd() {
  $(".ajax_add_to_cart_quantity").hover(
      function () {
        $(this).addClass("zoomadd");
      },
      function () {
        $(this).removeClass("zoomadd");
      }
  );
}

function hideAdd() {
  $(".right-block").each(function (index, element) {
    if ($(element).find(".block-attributes").children().length > 0) {
      $(element).find(".quantity-container").hide();
      $(element).find(".ajax_add_to_cart_quantity").hide();
    }
  });
}

function showOnHover() {
  $(".block-attributes").hide();
  $(".product-container").each(function (index, element) {
    // element == this
    $(element).hover(
        function () {
          $(element).find(".block-attributes").show();
        },
        function () {
          $(element).find(".block-attributes").hide();
        }
    );
  });
}

/* add to cart button */
$(document).on("click", ".ajax_add_to_cart_quantity", function (e) {
  e.preventDefault();
  var isDisabled = $(this).is(":disabled");
  var idProduct = parseInt($(this).data("id-product"));
  var qty = $(this).prev("input").val();
  if (config_fields["show_attributes"] == 1) {
    var listCom = findCombinations($(this));
    var combinations = products[idProduct]["info"]["combinations"];
    var idProductAttribute = 0;
    for (var key in combinations) {
      if (combinations[key]["liste"] == listCom.toString()) {
        idProductAttribute = key;
      }
    }
  } else {
    var idProductAttribute = parseInt($(this).data("id-product-attribute"));
  }
  if (window.ajaxCart != undefined) {
    if (isDisabled == false) {
      var qtyContainer = $(this)
          .parents(".button-container")
          .children()
          .first();
      var qty = qtyContainer.children().first().val();
      ajaxCart.add(idProduct, idProductAttribute, false, this, qty);
    }
  }
});

$(document).on("click", ".color-quantity .color_pick", function (e) {
  e.preventDefault();
  $(this).closest("ul").find("li a.color_pick").removeClass("selected");
  $(this).addClass("selected");
  refreshCombination($(this));
});
$(document).on("click", "input.input-radio", function () {
  $(this).closest("ul").find(".radio span").removeClass("checked");
  $(this).closest("ul").find("input.input-radio").removeClass("checked");
  $(this).parent().addClass("checked");
  refreshCombination($(this));
});
$(document).on("change", "select.attribute_select", function () {
  refreshCombination($(this));
});

/* get the combinations of the selected elements */
function findCombinations(elm) {
  var list = [];
  var parent = elm.closest(".product-container");
  parent.find(".attribute_list .attribute_select").each(function () {
    list.push(parseInt($(this).val()));
  });
  parent.find(".attribute_list .color-quantity a.selected").each(function () {
    list.push(parseInt($(this).attr("id")));
  });
  parent.find(".attribute_list span.checked .input-radio").each(function () {
    list.push(parseInt($(this).val()));
  });
  return list;
}

/* refresh all items after selecting attributes */
function refreshCombination(elm) {
  var listCom = findCombinations(elm);
  var parent = elm.closest(".product-container");
  var idProduct = parent
      .find(".ajax_add_to_cart_quantity")
      .attr("data-id-product");
  var combinations = products[idProduct]["info"]["combinations"];
  var allow_oosp = parent.find("input[name=allow_oosp]").val();
  parent.find(".ajax_add_to_cart_quantity").removeClass("disabled");
  /* set product availability */
  for (var key in combinations) {
    if (combinations[key]["liste"] == listCom.toString()) {
      parent
          .find(".ajax_add_to_cart_quantity")
          .attr("data-id-product-attribute", key);
      parent
          .find("#quantity_wanted")
          .val(products[idProduct][key]["minimal_quantity"]);
      if (products[idProduct]["total_qte"] == 0) {
        if (allow_oosp != 1) {
          parent.find(".ajax_add_to_cart_quantity").addClass("disabled");
          elm
              .closest(".product-container")
              .find(".availability")
              .css("display", "none");
          $(
              '<span class="availability"><span class="label-danger">' +
              error_stock +
              "</span></span>"
          ).insertAfter(
              elm.closest(".product-container").find(".button-container")
          );
        }
      } else if (products[idProduct][key]["quantity"] == 0) {
        if (allow_oosp != 1) {
          parent.find(".ajax_add_to_cart_quantity").addClass("disabled");
          elm
              .closest(".product-container")
              .find(".availability")
              .css("display", "none");
          $(
              '<span class="availability"><span class="label-warning">' +
              error_combination +
              "</span></span>"
          ).insertAfter(
              elm.closest(".product-container").find(".button-container")
          );
        }
      } else {
        if (allow_oosp != 1) {
          elm
              .closest(".product-container")
              .find(".availability")
              .css("display", "none");
          $(
              '<span class="availability"><span class="label-success">En stock</span></span>'
          ).insertAfter(
              elm.closest(".product-container").find(".button-container")
          );
        }
      }
    }
  }

  var idProductAttribute = parent
      .find(".ajax_add_to_cart_quantity")
      .attr("data-id-product-attribute");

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
      parent.find('.product-price').text(res.price)
    }
  });
}

function addContent() {
  $(".ajax_add_to_cart_button").each(function () {
    $(this)
        .removeClass("ajax_add_to_cart_button")
        .addClass("ajax_add_to_cart_quantity");
  });
  $(".button-container").each(function () {
    if ($(this).find(".ajax_add_to_cart_quantity").length > 0) {
      var id_product = $(this)
          .find("a.ajax_add_to_cart_quantity")
          .attr("data-id-product");
      var minimal_quantity = $(this)
          .find("a.ajax_add_to_cart_quantity")
          .attr("data-minimal_quantity");
      // if default combination is out of stock get id product from link view
      if (typeof id_product === "undefined") {
        var href = $(this).find(".lnk_view").attr("href");
        href = href.split("/");
        var last = href.pop();
        var id_product = last.split("-");
        id_product = id_product[0];
        $(this)
            .find(".ajax_add_to_cart_quantity")
            .attr("data-id-product", id_product);
      }
      if (minimal_quantity) {
        var qte = minimal_quantity;
      } else {
        var qte = 1;
      }

      if (config_fields["show_quantity"] == 1) {
        var content =
            '<div class="input-group bootstrap-touchspin quantity-container"><input type="number" min="' +
            qte +
            '" name="qty_' +
            id_product +
            '" id="quantity_wanted" data_id_product ="' +
            id_product +
            '" class="qty_' +
            id_product +
            ' text number-quantity input-group" value="' +
            qte +
            '" >						<span class="input-group-btn-vertical"><a href="#" data-field-qty="qty_' +
            id_product +
            '" class="btn btn-default button-plus product_quantity_up"><span><i class="icon-plus"></i></span></a>						<a href="#" data-field-qty="qty_' +
            id_product +
            '" class="btn btn-default button-minus product_quantity_down1"><span><i class="icon-minus"></i></span></a></span></div>';
        $(this).prepend(content);
      }
    }
  });
  if (config_fields["show_add"] == 0) {
    hideAdd();
  }
  if (config_fields["animation_toggle_zoom"] == 1) {
    setAnimAdd();
  }
  if (config_fields["show_only_attribute"] == 1) {
    hideAdd();
  }
  if (config_fields["show_hover"] == 1) {
    showOnHover();
  }
}

$(document).ajaxComplete(function (event, request, settings) {
  if (document.getElementById("quantity_wanted") == null) {
    addContent();
  }

  if (config_fields["show_hover"] == 1) {
    showOnHover();
  }
});

/** click action on button to down quantity **/
$(document).on("click", ".product_quantity_down1", function (e) {
  e.preventDefault();
  var currentVal = 1;
  fieldName = $(this).data("field-qty");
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
  quantityAvailableT = 100000000;
  if (!isNaN(currentVal) && currentVal < quantityAvailableT)
    $("input." + fieldName + "")
        .val(currentVal + 1)
        .trigger("keyup");
  else $("input." + fieldName + "").val(quantityAvailableT);
});
