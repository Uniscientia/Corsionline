{*
* 2007-2023 PrestaShop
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
*  @copyright 2007-2023 PrestaShop SA
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}

<form method="POST" class="defaultForm form-horizontal" action="" enctype="multipart/form-data">
  <input type="hidden" name="submitNewCommentRule" value="1">
  <div class="panel" id="fieldset_0">
    <div class="panel-heading">
      <i class="icon-gear"></i>{l s='Add/Edit Review Rule' mod='aireviewgenerator'}
    </div>
    <div class="form-wrapper">
      <div class="form-group">
        <label class="control-label col-lg-3 required">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="" data-original-title="Invalid characters: <>;=#{}">{l s='Title' mod='aireviewgenerator'} </span>
        </label>
        <div class="col-lg-9">
          <input required="required" type="text" name="title" id="title" value="{if isset($title) && $title}{$title|escape:'htmlall':'UTF-8'}{/if}" class="">
          <p class="help-block">{l s='For back office use only.' mod='aireviewgenerator'}</p>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-lg-3 required">{l s='Status' mod='aireviewgenerator'}</label>
        <div class="col-lg-9">
          <span class="switch prestashop-switch fixed-width-lg">
            <input type="radio" name="active" id="active_on" value="1" {if isset($active) AND $active == 1}checked="checked"{/if}
>
            <label for="active_on">Yes</label>
            <input type="radio" name="active" id="active_off" value="0" {if isset($active) AND $active == 0}checked="checked"{/if}
>
            <label for="active_off">No</label>
            <a class="slide-button btn"></a>
          </span>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-lg-3">{l s='Select Rule' mod='aireviewgenerator'}</label>
        <div class="col-lg-6">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th></th>
                <th>
                  <span class="title_box">{l s='Rule Type' mod='aireviewgenerator'} </span>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <input required="required" type="radio" name="comment_rule_type" value="product" {if isset($comment_rule_type) AND $comment_rule_type=='product' } checked="true" {/if} onclick="selectState(this);" />
                </td>
                <td> {l s='Has Product' mod='aireviewgenerator'} </td>
              </tr>
              <tr>
                <td>
                  <input required="required" type="radio" name="comment_rule_type" value="category" {if isset($comment_rule_type) AND $comment_rule_type=='category' } checked="true" {/if} onclick="selectState(this);" />
                </td>
                <td> {l s='Has Category' mod='aireviewgenerator'} </td>
              </tr>
              
            </tbody>
          </table>
        </div>
      </div>

      <div class="form-group" id="comment_rule_value" style="display: none">
      <label class="control-label col-lg-3 required">{l s='Rule Value' mod='aireviewgenerator'}</label>
      <div class="col-lg-6">
         <input type="text" name="comment_rule_value" value="{if isset($comment_rule_value)}{$comment_rule_value|escape:'htmlall':'UTF-8'}{/if}" />
      </div>
      <div class="col-lg-9 col-lg-offset-3">
      </div>
      </div>

      <div class="form-group" id="comments_rule_product_list" {if isset($comment_rule_type) AND $comment_rule_type=='product' } style="display: block;" {else} style="display: none" {/if}>
        <br />
        <label class="control-label col-lg-3">{l s='Find Product' mod='aireviewgenerator'}</label>
        <div class="col-lg-9">
          <div class="col-lg-8 placeholder_holder">
            <input type="text" placeholder="Example: Blue XL shirt" onkeyup="searchProducts(this);" />
            <div id="first_div"></div>
            <div id="second_div">
              <ul> {if (!empty($selected_products))} {foreach from=$selected_products item=product} <li id="row_{$product->id|escape:'htmlall':'UTF-8'}" class="media">
                  <div class="media-left">
                    <img src="{$link->getImageLink($product->link_rewrite, $product->id_image, 'home_default')|escape:'htmlall':'UTF-8'}" class="media-object image">
                  </div>
                  <div class="media-body media-middle">
                    <span class="label">{$product->name|escape:'htmlall':'UTF-8'}&nbsp;(ID:{$product->id|escape:'htmlall':'UTF-8'})</span>
                    <i onclick="removeProduct(this);" class="material-icons delete">clear</i>
                  </div>
                  <input type="hidden" value="{$product->id|escape:'htmlall':'UTF-8'}" name="related_products[]">
                </li> {/foreach} {/if} </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group" id="comments_rule_category_list"{if isset($comment_rule_type) AND $comment_rule_type == 'category'}  style="display: block;"{else} style="display: none"{/if}>
      <label class="control-label col-lg-3">{l s='Categories' mod='aireviewgenerator'}</label>
      <div class="col-lg-9">
         <div class="col-lg-8">
         <table class="table table-bordered">
            <thead>
               <tr>
                  <th> </th>
                  <th>
                     <span class="title_box">
                        {l s='ID' mod='aireviewgenerator'}
                     </span>
                  </th>
                  <th>
                     <span class="title_box">
                        {l s='Name' mod='aireviewgenerator'}
                     </span>
                  </th>
               </tr>
            </thead>
            <tbody>
               {if !isset($all_categories) || empty($all_categories)}
               <tr>
                  <td>{l s='No brands found.' mod='aireviewgenerator'}</td>
               </tr>
               {else}
               {foreach from=$all_categories item=category}
                  <tr>
                  <td>
                     <input type="checkbox" name="category[]" {if isset($selected_cat) && in_array($category.id_category, $selected_cat)} checked="checked"{/if}  value="{$category.id_category|escape:'htmlall':'UTF-8'}"/>
                  </td>
                  <td>
                     {$category.id_category|escape:'htmlall':'UTF-8'}
                  </td>
                  <td>
                     {$category.name|escape:'htmlall':'UTF-8'}
                  </td>
                  </tr>
               {/foreach}
               {/if}
            </tbody>
         </table>
         </div>
      </div>
   </div>



      <div class="form-group">
        <label class="control-label col-lg-3">{l s='Minimum Rating' mod='aireviewgenerator'}</label>
        <div class="col-lg-9" style="display: flex;">

        	<select class="form-control fixed-width-xxl " name="min_rate" id="min_rate">
            <option value="1" {if isset($min_rate) AND $min_rate == 1}selected="selected"{/if}>{l s='1 Star' mod='aireviewgenerator'}</option>
            <option value="2" {if isset($min_rate) AND $min_rate == 2}selected="selected"{/if}>{l s='2 Star' mod='aireviewgenerator'}</option>
            <option value="3" {if isset($min_rate) AND $min_rate == 3}selected="selected"{/if}>{l s='3 Star' mod='aireviewgenerator'}</option>
            <option value="4" {if isset($min_rate) AND $min_rate == 4}selected="selected"{/if}>{l s='4 Star' mod='aireviewgenerator'}</option>
            <option value="5" {if isset($min_rate) AND $min_rate == 5}selected="selected"{/if}>{l s='5 Star' mod='aireviewgenerator'}</option>
         	</select>
        </div>
      </div>

       <div class="form-group">
        <label class="control-label col-lg-3">{l s='Maximum Rating' mod='aireviewgenerator'}</label>
        <div class="col-lg-9" style="display: flex;">

        	<select class="form-control fixed-width-xxl " name="max_rate" id="max_rate">
            <option value="1" {if isset($max_rate) AND $max_rate == 1}selected="selected"{/if}>{l s='1 Star' mod='aireviewgenerator'}</option>
            <option value="2" {if isset($max_rate) AND $max_rate == 2}selected="selected"{/if}>{l s='2 Star' mod='aireviewgenerator'}</option>
            <option value="3" {if isset($max_rate) AND $max_rate == 3}selected="selected"{/if}>{l s='3 Star' mod='aireviewgenerator'}</option>
            <option value="4" {if isset($max_rate) AND $max_rate == 4}selected="selected"{/if}>{l s='4 Star' mod='aireviewgenerator'}</option>
            <option value="5" {if isset($max_rate) AND $max_rate == 5}selected="selected"{/if}>{l s='5 Star' mod='aireviewgenerator'}</option>
         </select>
        </div>
      </div>


      <div class="form-group">
        <label class="control-label col-lg-3">{l s='Customer Restriction' mod='aireviewgenerator'}</label>
        <div class="col-lg-9" style="display: flex;">
      <select class="form-control fixed-width-xxl " name="customer_only" id="customer_only">
            <!-- <option value="1" {if isset($customer_only) AND $customer_only == 1}selected="selected"{/if}
>{l s='Customer Only' mod='aireviewgenerator'}</option> -->
            <option value="2" {if isset($customer_only) AND $customer_only == 2}selected="selected"{/if}
>{l s='Guest Only' mod='aireviewgenerator'}</option>
            <!-- <option value="3" {if isset($customer_only) AND $customer_only == 3}selected="selected"{/if}
>{l s='Random' mod='aireviewgenerator'}</option> -->
         </select>
         </div>
      </div>
      <div class="form-group">
        <label class="required control-label col-lg-3">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true" title="" data-original-title="Invalid characters: <>;=#{}">{l s='Keywords for Review Content' mod='aireviewgenerator'} </span>
        </label>
        <div class="col-lg-9">
          <input  required="required" type="text" name="keywords" id="keywords" value="{if isset($keywords) && $keywords}{$keywords|escape:'htmlall':'UTF-8'}{/if}" class="">
          <p class="help-block">{l s='Add Keywords for Review Content, example: Good Product, Fast Shipping, Excellent Price, Damaged Product etc.' mod='aireviewgenerator'}</p>
        </div>
      </div>


     

        <div class="form-group">
        <label class="required control-label col-lg-3">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true">{l s='OpenAI Prompts' mod='aireviewgenerator'}  </span>
        </label>


        <div class="col-lg-9">
          <textarea required="required" type="text" name="prompt" id="prompt"> {if isset($prompt) && $prompt}{$prompt|escape:'htmlall':'UTF-8'}{else} I would like to write a good review for product [product_name] which I get price of [product_price].{/if} </textarea>
          <p class="help-block"> {l s='An instruction or discussion topic provides for the ChatGPT AI model to respond:' mod='aireviewgenerator'}
            <br>
            <span>
              {l s='We can use different built-in variables like:' mod='aireviewgenerator'}
            </span>
            <br>
            <span style="color: #2eacce;">
              [product_name], [description_short], [product_price], [product_category], [product_reference]
            </span>
          </p>
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-lg-3">{l s='Review Language' mod='aireviewgenerator'}</label>
        <div class="col-lg-9" style="display: flex;">
          <select class="form-control fixed-width-xxl " name="review_lang" id="review_lang">
            
              
              {foreach from=$languages item=language}
                {if $languages|count > 1}
                  <option value="{$language.id_lang|escape:'htmlall':'UTF-8'}" {if isset($review_lang) AND $review_lang ==$language.id_lang}selected="selected"{/if}>{$language.name|escape:'htmlall':'UTF-8'}</option>

                {/if}
              {/foreach}

            </select>
          </div>
        </div>

      <div class="form-group">
        <label class="control-label col-lg-3">{l s='Review Minimum Words' mod='aireviewgenerator'}</label>
        <div class="col-lg-3" style="display: flex;">

          <select class="form-control fixed-width-xxl " name="min_word" id="min_word">
            <option value="10" {if isset($min_word) AND $min_word == 10}selected="selected"{/if}>{l s='10' mod='aireviewgenerator'}</option>
            <option value="15" {if isset($min_word) AND $min_word == 15}selected="selected"{/if}>{l s='15' mod='aireviewgenerator'}</option>
            <option value="20" {if isset($min_word) AND $min_word == 20}selected="selected"{/if}>{l s='20' mod='aireviewgenerator'}</option>
            <option value="25" {if isset($min_word) AND $min_word == 25}selected="selected"{/if}>{l s='25' mod='aireviewgenerator'}</option>
            <option value="30" {if isset($min_word) AND $min_word == 30}selected="selected"{/if}>{l s='30' mod='aireviewgenerator'}</option>

            <option value="35" {if isset($min_word) AND $min_word == 35}selected="selected"{/if}>{l s='35' mod='aireviewgenerator'}</option>
            <option value="40" {if isset($min_word) AND $min_word == 40}selected="selected"{/if}>{l s='40' mod='aireviewgenerator'}</option>
            <option value="45" {if isset($min_word) AND $min_word == 45}selected="selected"{/if}>{l s='45' mod='aireviewgenerator'}</option>
            <option value="50" {if isset($min_word) AND $min_word == 50}selected="selected"{/if}>{l s='50' mod='aireviewgenerator'}</option>
         </select>
        </div>
        <label class="control-label col-lg-2">{l s='Review Maximum Words' mod='aireviewgenerator'}</label>

        <div class="col-lg-4" style="display: flex;">
          <select class="form-control fixed-width-xxl " name="max_word" id="max_word">
            <option value="10" {if isset($max_word) AND $max_word == 10}selected="selected"{/if}>{l s='10' mod='aireviewgenerator'}</option>
            <option value="15" {if isset($max_word) AND $max_word == 15}selected="selected"{/if}>{l s='15' mod='aireviewgenerator'}</option>
            <option value="20" {if isset($max_word) AND $max_word == 20}selected="selected"{/if}>{l s='20' mod='aireviewgenerator'}</option>
            <option value="25" {if isset($max_word) AND $max_word == 25}selected="selected"{/if}>{l s='25' mod='aireviewgenerator'}</option>
            <option value="30" {if isset($max_word) AND $max_word == 30}selected="selected"{/if}>{l s='30' mod='aireviewgenerator'}</option>

            <option value="35" {if isset($max_word) AND $max_word == 35}selected="selected"{/if}>{l s='35' mod='aireviewgenerator'}</option>
            <option value="40" {if isset($max_word) AND $max_word == 40}selected="selected"{/if}>{l s='40' mod='aireviewgenerator'}</option>
            <option value="45" {if isset($max_word) AND $max_word == 45}selected="selected"{/if}>{l s='45' mod='aireviewgenerator'}</option>
            <option value="50" {if isset($max_word) AND $max_word == 50}selected="selected"{/if}>{l s='50' mod='aireviewgenerator'}</option>

         </select>

        </div>

      </div>

      <div class="form-group">
        <label class="required control-label col-lg-3">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true">{l s='Start Date' mod='aireviewgenerator'} </span>
        </label>
        <div class="input-group col-lg-4">
            <input required="required" id="start_date" type="text" data-hex="true" class="datetimepicker hasDatepicker" name="start_date" value="{if isset($start_date) && $start_date}{$start_date|escape:'htmlall':'UTF-8'}{/if}">
            <span class="input-group-addon">
              <i class="icon-calendar-empty"></i>
            </span>
          </div>
      </div>

      <div class="form-group">
        <label class="required control-label col-lg-3">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true">{l s='End Date' mod='aireviewgenerator'} </span>
        </label>
          <div class="input-group col-lg-4">
            <input required="required" id="end_date" type="text" data-hex="true" class="datetimepicker hasDatepicker" name="end_date" value="{if isset($end_date) && $end_date}{$end_date|escape:'htmlall':'UTF-8'}{/if}">
            <span class="input-group-addon">
              <i class="icon-calendar-empty"></i>
            </span>
          </div>
      </div>

      <div class="form-group">
        <label class="required control-label col-lg-3">
          <span class= "label-tooltip" data-toggle="tooltip" data-html="true">{l s='Total No of Reviews' mod='aireviewgenerator'} </span>
        </label>
        <div class="input-group col-lg-4">
            <input required="required" id="total_review" type="text" data-hex="true" name="total_review" value="{if isset($total_review) && $total_review}{$total_review|escape:'htmlall':'UTF-8'}{/if}">
          </div>
      </div>



    </div>
    <input type="hidden" name="id_aireviewgenerator_rule" value="{if isset($id_aireviewgenerator_rule) && $id_aireviewgenerator_rule}{$id_aireviewgenerator_rule|escape:'htmlall':'UTF-8'}{/if}">
    <div class="clearfix"></div>
    <div class="panel-footer">
      <button type="submit" value="1" name="submitAddrestrictcustomergroup" class="btn btn-default pull-right">
        <i class="process-icon-save"></i> {l s='Save' mod='aireviewgenerator'} </button>
      <a class="btn btn-default" onclick="javascript:window.history.back();">
        <i class="process-icon-cancel"></i> {l s='Cancel' mod='aireviewgenerator'} </a>
    </div>
  </div>
</form>

<input type="hidden" name="action_url" id="action_url" value="{$action_url|escape:'htmlall':'UTF-8'}">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.js"></script>


<script type="text/javascript">

  var input = document.getElementById('total_review');

  input.addEventListener('input', function() {
    var value = input.value;
    var numericValue = value.replace(/[^0-9]/g, ''); // Remove non-numeric characters

    if (value !== numericValue) {
      input.value = numericValue;
    }
  });

  document.addEventListener('DOMContentLoaded', function() {
    flatpickr('#end_date', {
      minDate: 'today',
    });
    flatpickr('#start_date', {
      minDate: 'today',
    });
  });
  
  function selectState(_e) {
  var e_val = jQuery(_e).val();
  if (e_val === 'new' || e_val === 'bestseller' || e_val === 'outofstock') {
    jQuery('#comment_rule_value').hide();
    jQuery('#comments_rule_product_list').hide();
    jQuery('#comments_rule_category_list').hide();
  }
  if (e_val === 'category') {
    jQuery('#comment_rule_value').hide();
    jQuery('#comment_rule_value input').attr('disabled','disabled');
    jQuery('#comments_rule_product_list').hide();
    jQuery('#comments_rule_category_list').show();
  } else if (e_val === 'product') {
    jQuery('#comment_rule_value').hide();
    jQuery('#comment_rule_value input').attr('disabled','disabled');
    jQuery('#comments_rule_category_list').hide();
    jQuery('#comments_rule_product_list').show();
  }
  console.log(e_val);
}


function searchProducts(e) {
  var mod_url = $("#action_url").val();
  var search_q_val = $(e).val();
  //controller_url = controller_url+'&q='+search_q_val;
  if (typeof search_q_val !== 'undefined' && search_q_val) {
    $.ajax({
      type: 'GET',
      dataType: 'json',
      url: mod_url + '&q=' + search_q_val+'&action=searchProducts',
      success: function(data)
      {

        var quicklink_list ='<li class="sepratr" onclick="deleteRecord();"><i class="material-icons">&#xE14C;</i></li>';
        $.each(data, function(index,value){
          data[index]['name'] = data[index]['name'].replace('"',' ');
          data[index]['name'] = data[index]['name'].replace("'"," ");
          if (typeof data[index]['id'] !== 'undefined')
            quicklink_list += '<li onclick="addDatapro('+data[index]['id']+','+data[index]['id_product_attribute']+',\''+data[index]['name']+'\',\''+data[index]['image']+'\');"><img src="' + data[index]['image'] + '" width="60"> ' + data[index]['name'] + '</li>';
        });
        if (data.length == 0) {
          quicklink_list = '';
        }
        $('#first_div').html('<ul>'+quicklink_list+'</ul>');
      },
      error : function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(textStatus);
      }
    });
  }
  else {
    $('#first_div').html('');
  }
}
function deleteRecord() {
    $('#first_div').html('');
}

function addDatapro(id, ipa, name, img) {
  if ($('#row_' + id + '_' + ipa).length > 0) {
    showErrorMessage(error_msg);
  } else {
    var draw_html = '<li id="row_' + id + '" class="media"><div class="media-left"><img src="'+img+'" class="media-object image"></div><div class="media-body media-middle"><span class="label">'+name+'&nbsp;(ID:'+id+')</span><i onclick="removeProduct(this);" class="material-icons delete">clear</i></div><input type="hidden" value="'+id+'" name="related_products[]"></li>'
    $('#second_div ul').append(draw_html);
  }
}

function removeProduct(e) {
    $(e).parent().parent().remove();
}



</script>

<style type="text/css">
#wrapper_img div.child_div.selected {
  background: #ff00ea;
}
#wrapper_img div.child_gap {
  clear: both;
}
#wrapper_img div.child_div {
  margin: 2px;
  float: left;
  cursor: alias;
  width: 25px;
  height: 25px;
  border: 1px solid #000;
}
#wrapper_img div.child_div:hover {
  background: #e15fef;
  border-color: #ff00ea;
}
#first_div ul {
  position: absolute;
  left: 12px;
  border-radius: 4px;
  top: 40px;
  margin: 0px 0 20%;
  padding: 0;
  background: #fff;
  border: 1px solid #bbcdd2;
  z-index: 999;
}
#first_div ul li {
  list-style: none;
  padding: 5px 10px;
  display: block;
  margin: 0px;
}
#first_div ul li:hover {
  cursor: pointer;
  background: #25b9d7;
}
#first_div ul li.sepratr {
  padding: 0px;
  margin: -1px -22px 0 0;
  background: #fff;
  float: right;
  border: 1px solid #bbcdd2;
  border-left: 0px;
  height: 24px;
}
#second_div {
  clear: both;
  padding: 10px 0;
}
#second_div ul {
  padding: 0;
  margin: 0;
}
#second_div ul li {
  list-style: none;
  padding: 3px 5px;
  border-radius: 5px;
  margin: 6px 0;
  border: 1px solid #e5e5e5;
  display: block;
}
#second_div ul li div {
  display: inline-block;
  vertical-align: middle;
}
#second_div ul li .media-left {
  width: 8%;
}
#second_div ul li .media-left img {
  max-width: 100%;
}
#second_div ul li .media-body {
  width: 86%;
  margin-left: 5%;
}
#second_div ul li .media-body span {
  float: left;
  font-size: 13px;
  color: #6c868e;
  font-weight: normal;
  white-space: normal !important;
  text-align: left;
  width: 92%;
}
#second_div ul li .media-body i {
  float: right;
  cursor: pointer;
}

</style>