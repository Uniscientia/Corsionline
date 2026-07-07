{*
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

{literal}
<script type="text/javascript">
$(document).ready(function() {
    $('.language_flags').addClass('well').css('display','inline-block').hide();
   //define template
    var template = $('#sections .section:first').clone();
    //define counter
    var sectionsCount = 1;
    $('#add_more').on('click', function() {
        sectionsCount++;
        //loop through each input
        var section = template.clone().find(':input').each(function(){
            //$(".form_eq").attr('for', sectionsCount); 
            var newId =  this.id + sectionsCount ;
            $(this).prev().attr('for', newId);
            this.id = newId;

            var newName =  this.name + sectionsCount ;
            $(this).prev().attr('for', newName);
            this.name = newName;

            var inc=$('#finalInc').val(sectionsCount);
        }).end()
        //inject new section
        .appendTo('#sections');   
        return false;
       
    });
});
function hideOtherLanguage(id)
{
    $('.translatable-field').hide();
    $('.lang-' + id).show();

    var id_old_language = id_language;
    id_language = id;

    if (id_old_language != id)
        changeEmployeeLanguage();
    updateCurrentText();
}

function changeEmployeeLanguage()
{
    if (typeof allowEmployeeFormLang !== 'undefined' && allowEmployeeFormLang)
        $.post("index.php", {
            action: 'formLanguage',
            tab: 'AdminEmployees',
            ajax: 1,
            token: employee_token,
            form_language_id: id_language
        });
}
function Delete_this_field(id_form)
    {
    	if(confirm("Are you sure to delete this field?"))
    	{
    		var dataString = "id_form=" + id_form +"&action=delete_this_field";
        
            var id_form = "{/literal}{$field_data.id_form|escape:'htmlall':'UTF-8'}{literal}";
            //var id_form = id_form;
            var token="{/literal}{$token|escape:'htmlall':'UTF-8'}{literal}";
            var uu="index.php/?controller=AdminCustomForm&id_form="+id_form+"&token="+token+" ";
          
            $.ajax({  
    			type: "POST",
    			url: "index.php/?controller=AdminCustomForm&id_form="+id_form+"&token="+token+" ",  
    			data: dataString,
    			success: function(response)
    			{
    				location.reload();
    			}
    		});
    	}
    	return false;
    }
</script>
{/literal}
<form class="form-horizontal" method="post" id="configuration_form" action="{$action_url|escape:'htmlall':'UTF-8'}">
    <input type="hidden" name="finalIncrement" value="1" id="finalInc"><div class="panel">
        <div class="panel-heading">
            <i class="icon-cogs"></i> {l s='Add Fields For Custom Form ' mod='productcontact'}
            <span style="float:right"><button class="btn btn-primary" id="add_more"><i class="material-icons">add_circle</i>&nbsp;{l s='Add More' mod='productcontact'}</button></span>    
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Field Name</th>
                    <th>Field Type</th>
                    <th>Enabled</th>
                    <th>Action</th>
                </tr>
            </thead>
            {* {if $field_data} *}
                <span style="display:none">{$data|escape:'htmlall':'UTF-8'}</span>
                {foreach $field_data as $f_data}
                    <span style="display:none">{$data++|escape:'htmlall':'UTF-8'}<span>
                   <tbody id="sections">
                    <tr class="section">
                            <div class="row">
                                <div class="col-lg-12">
                                    <td>{$data|escape:'htmlall':'UTF-8'}</td>
                                    <input type="hidden" name="id_form" value="{$f_data.id_form|escape:'htmlall':'UTF-8'}">
                                    <td>
                                        {foreach from=$languages item=language}
                                            {if $languages|count > 1}
                                            <div class="translatable-field row lang-{$language.id_lang|escape:'htmlall':'UTF-8'}" {if $language.id_lang != $defaultFormLanguage}style="display:none"{/if}>
                                                <div class="col-lg-6">
                                            {/if}   
                                            <input type="text" class="form-control" name="field_name_{$language.id_lang|escape:'htmlall':'UTF-8'}" value="{if isset($f_data.field_name)}{$f_data.field_name|escape:'htmlall':'UTF-8'}{/if}" />
                                            {* {$currentTab->getFieldValue($f_data, 'field_name', $language.id_lang)|escape:'html':'UTF-8'} *}
                                            {if $language|count > 1}
                                                </div>
                                                <div class="col-lg-2">
                                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" tabindex="-1">
                                                        {$language.iso_code|escape:'htmlall':'UTF-8'}
                                                        <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        {foreach from=$languages item=language}
                                                        <li>
                                                            <a href="javascript:hideOtherLanguage({$language.id_lang|escape:'htmlall':'UTF-8'});">{$language.name|escape:'htmlall':'UTF-8'}</a>
                                                        </li>
                                                        {/foreach}
                                                    </ul>
                                                </div>
                                            </div>
                                            {/if}
                                        {/foreach}
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <div class="col-lg-11">
                                                <select name="field_type" id="field_type">
                                                    <option selected="selected">{l s='Select Type' mod='productcontact'}</option>
                                                    <option value="text" {if isset($f_data.field_type) AND $f_data.field_type == 'text'}selected{/if}>text</option>
                                                    <option value="textarea" {if isset($f_data.field_type) AND $f_data.field_type == 'textarea'}selected{/if}>textarea</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <div class="col-lg-8">
                                                <span class="switch prestashop-switch fixed-width-lg ">
                                                    <input class="form_eq" type="radio" name="active" id="active_on_{$data|escape:'htmlall':'UTF-8'}" value="1" {if isset($f_data.field_status) AND $f_data.field_status == 1}checked="checked"{/if}/>
                                                <label class="t" for="active_on_{$data|escape:'htmlall':'UTF-8'}">{if $version < 1.6}<img src="../img/admin/enabled.gif" alt="Enabled" title="Enabled" />{else}{l s='Yes' mod='productcontact'}{/if}</label>
                                                    <input class="form_eq" type="radio" name="active" id="active_off_{$data|escape:'htmlall':'UTF-8'}" value="0" {if isset($f_data.field_status) AND $f_data.field_status == 0}checked="checked"{/if}/>
                                                <label class="t" for="active_off_{$data|escape:'htmlall':'UTF-8'}">{if $version < 1.6}<img src="../img/admin/disabled.gif" alt="Disabled" title="Disabled" />{else}{l s='No' mod='productcontact'}{/if}</label>
                                                    <a class="slide-button btn"></a>
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td id="fid">
                                        <div class="col-lg-4">
                                            <a href='javascript:;' onclick='Delete_this_field({$f_data.id_form});' style='color:red;  text-decoration:none; float:right;' id='delet'> <i id='delete' class=material-icons> clear </i></a>
                                        </div>
                                    </td>
                                </div>
                            </div>
                        </tr>
                    </tbody>
                {/foreach}
                    <input type="text" name="active_length" value="{$data|escape:'htmlall':'UTF-8'}">
        </table>
         <div class="panel-footer">
            <button class="btn btn-default pull-right" name="submitAddfme_form" value="Save" type="submit" style=""><i class="process-icon-save"></i>{l s='Save' mod='productcontact'} </button>
        </div>
               
    </div>
</form>      