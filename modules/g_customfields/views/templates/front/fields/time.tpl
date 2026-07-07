{*
* Do not edit the file if you want to upgrade the module in future.
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright 2015 GreenWeb Team
* @link	     http://www.globosoftware.net
* @license   please read license in file license.txt
*/
*}

{if $labelpos == 0 || $labelpos == 3}
    <div class="form-group time_box">
    	{if $labelpos == 0}
    	<label for="{$idatt}"  class="{if $required} required_label{/if} toplabel">{$label}</label>
        {/if}
        {literal}
            {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
            <p>{if isset($formval) && isset($formval['{/literal}{$name}{literal}_old'])}{$formval['{/literal}{$name}{literal}_old']}{/if}</p>
        {else}
        {/literal}
        <input type="hidden" name="{$name}" id="{$idatt}" class="time_input {$classatt}" />
    	<select  autocomplete="off" rel="{$name}" class="form-control time_select {$name}_hour" name="{$name}-hour">
            {if $extra}
                {for $i=0 to 12}
                    <option 
                    {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'][0]) && {/literal}"{$i}"{literal}== $formval['{/literal}{$name}{literal}'][0]} selected="selected" {/if}{/literal}
                    value="{$i}">{$i}</option>
                {/for}
            {else}
                {for $i=0 to 23}
                    <option 
                    {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'][0]) && {/literal}"{$i}"{literal}== $formval['{/literal}{$name}{literal}'][0]} selected="selected" {/if}{/literal}
                    value="{$i}">{$i}</option>
                {/for}
            {/if}
        </select>
        <select  autocomplete="off" rel="{$name}" class="form-control time_select {$name}_minute" name="{$name}-minute">
            {for $i=0 to 11}
                <option
                {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'][1]) && {/literal}"{if $i < 2}0{/if}{$i*5}"{literal}== $formval['{/literal}{$name}{literal}'][1]} selected="selected" {/if}{/literal}
                 value="{if $i < 2}0{/if}{$i*5}">{if $i < 2}0{/if}{$i*5}</option>
            {/for}
        </select>
        {if $extra}
            <select  autocomplete="off" rel="{$name}" class="form-control time_select {$name}_apm" name="{$name}-apm">
                <option 
                {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'][2]) && {/literal}"{l s='AM' mod='g_customfields'}"{literal}== $formval['{/literal}{$name}{literal}'][2]} selected="selected" {/if}{/literal}
                value="{l s='AM' mod='g_customfields'}">{l s='AM' mod='g_customfields'}</option>
                <option
                {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'][2]) && {/literal}"{l s='PM' mod='g_customfields'}"{literal}== $formval['{/literal}{$name}{literal}'][2]} selected="selected" {/if}{/literal}
                 value="{l s='PM' mod='g_customfields'}">{l s='PM' mod='g_customfields'}</option>
            </select>
        {/if}
        {if $description!=''}<p class="help-block">{$description}</p>{/if}
        {literal}
        {/if}
        {/literal}
     </div>
{else}
    <div class="form-group time_box">
        <div class="row">
            {if $labelpos == 1}
            <div class="col-xs-12 col-md-4">
        	   <label for="{$idatt}" {if $required} class="required_label"{/if}>{$label}</label>
            </div>  
            {/if}
            <div class="col-xs-12 col-md-8">
            {literal}
                {if $is_backend != '1' && isset($id_g_customrequest) && $id_g_customrequest > 0 && (!isset($usercanedit) || $usercanedit[{/literal}"{$name}"{literal}] != '1')}
                <p>{if isset($formval) && isset($formval['{/literal}{$name}{literal}_old'])}{$formval['{/literal}{$name}{literal}_old']}{/if}</p>
            {else}
            {/literal}
                <input type="hidden" name="{$name}" id="{$idatt}" class="time_input {$classatt}" />
            	<select  autocomplete="off" rel="{$name}" class="form-control time_select {$name}_hour" name="{$name}-hour">
                    {if $extra}
                        {for $i=0 to 12}
                            <option 
                            {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'][0]) && {/literal}"{$i}"{literal}== $formval['{/literal}{$name}{literal}'][0]} selected="selected" {/if}{/literal}
                            value="{$i}">{$i}</option>
                        {/for}
                    {else}
                        {for $i=0 to 23}
                            <option 
                            {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'][0]) && {/literal}"{$i}"{literal}== $formval['{/literal}{$name}{literal}'][0]} selected="selected" {/if}{/literal}
                            value="{$i}">{$i}</option>
                        {/for}
                    {/if}
                </select>
                <select  autocomplete="off" rel="{$name}" class="form-control time_select {$name}_minute" name="{$name}-minute">
                    {for $i=0 to 11}
                        <option 
                        {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'][1]) && {/literal}"{if $i < 2}0{/if}{$i*5}"{literal}== $formval['{/literal}{$name}{literal}'][1]} selected="selected" {/if}{/literal}
                        value="{if $i < 2}0{/if}{$i*5}">{if $i < 2}0{/if}{$i*5}</option>
                    {/for}
                </select>
                {if $extra}
                    <select  autocomplete="off" rel="{$name}" class="form-control time_select {$name}_apm" name="{$name}-apm">
                        <option
                        {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'][2]) && {/literal}"{l s='AM' mod='g_customfields'}"{literal}== $formval['{/literal}{$name}{literal}'][2]} selected="selected" {/if}{/literal}
                         value="{l s='AM' mod='g_customfields'}">{l s='AM' mod='g_customfields'}</option>
                        <option 
                        {literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'][2]) && {/literal}"{l s='PM' mod='g_customfields'}"{literal}== $formval['{/literal}{$name}{literal}'][2]} selected="selected" {/if}{/literal}
                        value="{l s='PM' mod='g_customfields'}">{l s='PM' mod='g_customfields'}</option>
                    </select>
                {/if}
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