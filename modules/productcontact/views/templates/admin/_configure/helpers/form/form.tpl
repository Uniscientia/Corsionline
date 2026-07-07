{*
* Product Contact
*
* NOTICE OF LICENSE
*
* This source file is subject to the Open Software License (OSL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/osl-3.0.php
*
* @category  FMM Modules
* @package   productcontact
* @author    FMM Modules
* @copyright Copyright 2016 © FMM Modules
* @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*}
{extends file="helpers/form/form.tpl"}
{block name="input"}

 {if $input.type == 'captcha'}
    <div class="col-lg-9">
        <input id="product_contact_captcha_sitekey" type="text" value="{if isset($product_captcha) AND $product_captcha}{$product_captcha|escape:'htmlall':'UTF-8'}{/if}" name="product_captcha" />
        <a href="https://www.google.com/recaptcha/intro/index.html" target="_blank">{l s='click here to get your key' mod='productcontact'}...</a> 
    </div>
    {elseif $input.type == 'product'}
        {if $product_method == 0}
            {foreach $all_products as $all_product}
                <input type="hidden" name="related_product[]" value="{$all_product['id_product']|escape:'htmlall':'UTF-8'}">
            {/foreach}
        {/if}      
    {elseif $input.type == 'products'}
            <div class="col-lg-12 {if $ps_17 <= 0} ps_16_specific{/if}" id="selected_prod">
                <div class="col-lg-12 placeholder_holder">
                    <input type="text" class="contro-label col-lg-9" placeholder="Example: Blue XL shirt" onkeyup="getRelProducts(this);" />
                    <div id="rel_holder"></div>
                    <div id="rel_holder_temp">
                        <ul>
                            {if (!empty($product))}
                            {foreach from=$product item=products}
                                {if !empty($products)}
                                    <li id="row_{$products|escape:'htmlall':'UTF-8'}" class="media"><div class="media-left"><img src="{$objs->getProductImg($products)|escape:'htmlall':'UTF-8'}" class="media-object image"></div><div class="media-body media-middle"><span class="label">{Product::getProductName($products|escape:'htmlall':'UTF-8')}&nbsp;(ID:{$products|escape:'htmlall':'UTF-8'})</span><i onclick="relDropThis(this);" class="material-icons delete">clear</i></div><input type="hidden" value="{$products|escape:'htmlall':'UTF-8'}" name="related_products[]"></li>
                                {/if}
                            {/foreach}
                            {/if}
                            
                        </ul>
                    </div>
                </div>
                
            </div>
    {elseif $input.type == 'product_contact_hooks'}
        <div class="col-lg-12">
            <div class="col-lg-12" style="margin-left:-2%;">
                <select name="product_contact_hooks" class="form-control" id="product_contact_hooks">
					<option value="1" {if !empty($selected_hook) && $selected_hook == 1} selected {/if}>{l s='displayProductButtons' mod='productcontact'}</option>	
					<option value="2" {if !empty($selected_hook) && $selected_hook == 2} selected {/if}>{l s='displayFooterProduct' mod='productcontact'}</option>
					<option value="3" {if !empty($selected_hook) && $selected_hook == 3} selected {/if}>{l s='displayLeftColumnProduct' mod='productcontact'}</option>
					<option value="4" {if !empty($selected_hook) && $selected_hook == 4} selected {/if}>{l s='displayRightColumnProduct' mod='productcontact'}</option>
					<option value="5" {if !empty($selected_hook) && $selected_hook == 5} selected {/if}>{l s='displayCustomProductContact (Custom Hook)' mod='productcontact'}</option>
				</select>
            </div>
            
        </div>
<script>

var mod_url = "{$action_url}{literal}";
var product_method = "{/literal}{$product_method|escape:'htmlall':'UTF-8'}{literal}";
function getRelProducts(e) {
	var search_q_val = $(e).val();
	//controller_url = controller_url+'&q='+search_q_val;
	if (typeof search_q_val !== 'undefined' && search_q_val) {
		$.ajax({
			type: 'GET',
			dataType: 'json',
			url: mod_url + '&q=' + search_q_val,
			success: function(data)
			{
				var quicklink_list ='<li class="rel_breaker" onclick="relClearData();"><i class="material-icons">&#xE14C;</i></li>';
				$.each(data, function(index,value){
					if (typeof data[index]['id'] !== 'undefined')
						quicklink_list += '<li onclick="relSelectThis('+data[index]['id']+','+data[index]['id_product_attribute']+',\''+data[index]['name']+'\',\''+data[index]['image']+'\');"><img src="' + data[index]['image'] + '" width="60"> ' + data[index]['name'] + '</li>';
				});
				if (data.length == 0) {
					quicklink_list = '';
				}
				$('#rel_holder').html('<ul>'+quicklink_list+'</ul>');
			},
			error : function(XMLHttpRequest, textStatus, errorThrown) {
				console.log(textStatus);
			}
		});
	}
	else {
		$('#rel_holder').html('');
	}
}
function relSelectThis(id, ipa, name, img) {
	if ($('#row_' + id + '_' + ipa).length > 0) {
		showErrorMessage(error_msg);
	} else {
	  var draw_html = '<li id="row_' + id + '" class="media"><div class="media-left"><img src="'+img+'" class="media-object image"></div><div class="media-body media-middle"><span class="label">'+name+'&nbsp;(ID:'+id+')</span><i onclick="relDropThis(this);" class="material-icons delete">clear</i></div><input type="hidden" value="'+id+'" name="related_products[]"></li>'
	  $('#rel_holder_temp ul').append(draw_html);
	}
}
function relClearData() {
    $('#rel_holder').html('');
}
function relDropThis(e) {
    $(e).parent().parent().remove();
}
$( document ).ready(function() {
        $('#selected_prod').hide();
        if(product_method == 1) {
            $('#selected_prod').show();
        }
        $("#product_ba").click(function() {
           var a=$('#product_ba').val();
           if(a == 1) {
               $('#selected_prod').show();
           }
           else {
               $('#selected_prod').hide();
           }
        });
        $("#product_ab").click(function(){
            $('#selected_prod').hide();
        })
    });
</script>{/literal}


{else}
    {$smarty.block.parent}
{/if}

{literal}
<style type="text/css">
.rcg_max_height { max-height: 600px; overflow-y: scroll}
.help-block b { color: red;}
#rel_holder ul { position: absolute; left: 12px; border-radius: 4px; top: 40px; margin: 0px 0 20%; padding: 0; background: #fff;
border: 1px solid #BBCDD2; z-index: 999}
#rel_holder ul li { list-style: none; padding: 5px 10px; display: block; margin: 0px}
#rel_holder ul li:hover { cursor: pointer; background: #25B9D7}
#rel_holder ul li.rel_breaker { padding: 0px; margin: -1px -22px 0 0; background: #fff; float: right;border: 1px solid #BBCDD2;
 border-left: 0px; height: 24px;}
#rel_holder ul li.rel_breaker:hover { background: #fff;}
.rel_breaker i {font-size: 22px; color: #E50B70; cursor: pointer}
#rel_holder_temp { clear: both; padding: 10px 0}
#rel_holder_temp ul { padding: 0; margin: 0}
#rel_holder_temp ul li { list-style: none; padding: 3px 5px; border-radius: 5px; margin: 6px 0; border: 1px solid #E5E5E5;
display: block}
#rel_holder_temp ul li div { display: inline-block; vertical-align: middle}
#rel_holder_temp ul li .media-left { width: 8%}
#rel_holder_temp ul li .media-left img { max-width: 100%}
#rel_holder_temp ul li .media-body { width: 86%; margin-left: 5%}
#rel_holder_temp ul li .media-body span { float: left; font-size: 13px; color: #6c868e; font-weight: normal; white-space: normal !important;
text-align: left; width: 92%}
#rel_holder_temp ul li .media-body i { float: right; cursor: pointer}
.placeholder_holder { position: relative}
.ps_16_specific .material-icons {font-size: 1px;display:block;color: #fff;}
.ps_16_specific .material-icons::before {content: "\f00d"; font-family: "FontAwesome"; font-size: 25px;text-align: center;
color: red;font-style: normal; text-indent: -9999px; font-weight: normal; line-height: 20px;}
</style>{/literal}

{/block}

