{*
* Do not edit the file if you want to upgrade the module in future.
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright 2015 GreenWeb Team
* @link	     http://www.globosoftware.net
* @license   please read license in file license.txt
*/
*}

{if isset($multi) && $multi}
    {if $labelpos == 0 || $labelpos == 3}
        <div class="form-group multifileupload_box">
        	{if $labelpos == 0}
        	<label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
            {/if}
            {literal}
            {if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && $formval['{/literal}{$name}{literal}']}
                <div class="file_box_wp">
                    {foreach $formval['{/literal}{$name}{literal}'] as $file}
                    <div class="panel panel_download">
                        <p class="choose_old_files">
                            <input autocomplete="false" type="checkbox" name="{/literal}{$name}{literal}_old[]" value="{$file.name}" checked="checked" />
                        </p>
                        <a href="{$requestdownload}download={$file.name}" class="btn btn-default  form_download_link" title="{l s='Click to download' mod='g_customfields'}">
                            {if $file.isImage}
                                <img class="image_view_form" src="{$base_uri}upload/{$file.name}" alt="" />
                            {/if}
            					<i class="icon-cloud-download"></i>{$file.name}</a>
                        
                     </div>
                    {/foreach}
               </div>
            {/if}
            {/literal}
            {literal}
            {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
             {else}
            {/literal}
        	<input  data-no-uniform="true"  multiple type="file" name="{$name}[]" id="{$idatt}" class="form-control {$classatt} filestyle multifileupload" data-buttonName="btn-primary"  data-buttonText="{literal}{if isset($button_upload_text)}{$button_upload_text}{else}{l s='Choose file' mod='g_customfields'}{/if}{/literal}" />
            {if $description!=''}<p class="help-block">{$description}</p>{/if}
            {literal}
                {/if}
                {/literal}
         </div>
    {else}
        <div class="form-group multifileupload_box">
            <div class="row">
                {if $labelpos == 1}
                <div class="col-xs-12 col-md-4">
            	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
                </div>  
                {/if} 
                <div class="col-xs-12 col-md-8">
                    {literal}
                    {if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && $formval['{/literal}{$name}{literal}']}
                        <div class="file_box_wp">
                            {foreach $formval['{/literal}{$name}{literal}'] as $file}
                                <div class="panel panel_download">
                                    <p class="choose_old_files">
                                        <input autocomplete="false" type="checkbox" name="{/literal}{$name}{literal}_old[]" value="{$file.name}" checked="checked" />
                                    </p>
                                    <a href="{$requestdownload}download={$file.name}" class="btn btn-default form_download_link" title="{l s='Click to download' mod='g_customfields'}">
                                        {if $file.isImage}
                                            <img class="image_view_form" src="{$base_uri}upload/{$file.name}" alt="" />
                                        {/if}
                        					<i class="icon-cloud-download"></i>{$file.name}</a>
                                    
                                </div>
                            {/foreach}
                        </div>
                    {/if}
                    {/literal}
                    {literal}
                    {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
                     {else}
                    {/literal}
                    <input data-no-uniform="true" multiple type="file" name="{$name}[]" id="{$idatt}" class="form-control {$classatt} filestyle multifileupload" data-buttonName="btn-primary"  data-buttonText="{literal}{if isset($button_upload_text)}{$button_upload_text}{else}{l s='Choose file' mod='g_customfields'}{/if}{/literal}" />
        	       {if $description!=''}<p class="help-block">{$description}</p>{/if}
                   {literal}
                {/if}
                {/literal}
                </div>
                {if $labelpos == 2}
                <div class="col-xs-12 col-md-4">
            	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
                </div>  
                {/if}
            </div>
        </div>
    {/if}
{else}
    {if $labelpos == 0 || $labelpos == 3}
        <div class="form-group fileupload_box">
        	{if $labelpos == 0}
        	<label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
            {/if}
            {literal}
            {if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && $formval['{/literal}{$name}{literal}']}
                <div class="file_box_wp">
                    {foreach $formval['{/literal}{$name}{literal}'] as $file}
                        <div class="panel panel_download">
                            <p class="choose_old_files">
                                <input autocomplete="false" type="checkbox" name="{/literal}{$name}{literal}_old" value="{$file.name}" checked="checked" />
                            </p>
                            <a href="{$requestdownload}download={$file.name}" class="btn btn-default form_download_link" title="{l s='Click to download' mod='g_customfields'}">
                                {if $file.isImage}
                                    <img class="image_view_form" src="{$base_uri}upload/{$file.name}" alt="" />
                                {/if}
                					<i class="icon-cloud-download"></i>{$file.name}</a>
                            
                        </div>
                    {/foreach}
                </div>
            {/if}
            {/literal}
            {literal}
            {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
             {else}
            {/literal}
        	<input type="file" name="{$name}" id="{$idatt}" class="form-control {$classatt} filestyle" data-buttonName="btn-primary"  data-buttonText="{literal}{if isset($button_upload_text)}{$button_upload_text}{else}{l s='Choose file' mod='g_customfields'}{/if}{/literal}" />
            {if $description!=''}<p class="help-block">{$description}</p>{/if}
            {literal}
            {/if}
            {/literal}
         </div>
    {else}
        <div class="form-group fileupload_box">
            <div class="row">
                {if $labelpos == 1}
                <div class="col-xs-12 col-md-4">
            	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
                </div>  
                {/if}
                <div class="col-xs-12 col-md-8">
                    {literal}
                        {if isset($formval) && isset($formval['{/literal}{$name}{literal}']) && $formval['{/literal}{$name}{literal}']}
                            <div class="file_box_wp">
                            {foreach $formval['{/literal}{$name}{literal}'] as $file}
                                <div class="panel panel_download">
                                    <p class="choose_old_files">
                                        <input autocomplete="false" type="checkbox" name="{/literal}{$name}{literal}_old" value="{$file.name}" checked="checked" />
                                    </p>
                                    <a href="{$requestdownload}download={$file.name}" class="btn btn-default form_download_link" title="{l s='Click to download' mod='g_customfields'}">
                                        {if $file.isImage}
                                            <img class="image_view_form" src="{$base_uri}upload/{$file.name}" alt="" />
                                        {/if}
                        					<i class="icon-cloud-download"></i>{$file.name}</a>
                                    
                                </div>
                            {/foreach}
                            </div>
                        {/if}
                        {/literal}
                        {literal}
                        {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
                         {else}
                        {/literal}
                    <input type="file" name="{$name}" id="{$idatt}" class="form-control {$classatt} filestyle" data-buttonName="btn-primary"  data-buttonText="{literal}{if isset($button_upload_text)}{$button_upload_text}{else}{l s='Choose file' mod='g_customfields'}{/if}{/literal}" />
        	       {if $description!=''}<p class="help-block">{$description}</p>{/if}
                   {literal}
                {/if}
                {/literal}
                </div>
                {if $labelpos == 2}
                <div class="col-xs-12 col-md-4">
            	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
                </div>  
                {/if}
            </div>
        </div>
    {/if}
{/if}
{*}
{literal}
<script type="text/javascript">
    if($('.fileupload_box').length > 0)
        $('.fileupload_box').parents('form').attr('enctype','multipart/form-data');
    
    if($('.multifileupload_box').length > 0)
        $('.multifileupload_box').parents('form').attr('enctype','multipart/form-data');
    
</script>
{/literal}
{*}