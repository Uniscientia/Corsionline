{*
* Do not edit the file if you want to upgrade the module in future.
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright 2015 GreenWeb Team
* @link	     http://www.globosoftware.net
* @license   please read license in file license.txt
*/
*}

<div class="hidden_box">
    <input type="hidden" value="{literal}{if isset($formval) && isset($formval['{/literal}{$name}{literal}'])}{$formval['{/literal}{$name}{literal}']}{else}{/literal}{if $extra !=''}{literal}{${/literal}{$extra}{literal}}{/literal}{else}{$value}{/if}{literal}{/if}{/literal}" name="{$name}" id="{$idatt}" class="{$classatt}" />
</div>