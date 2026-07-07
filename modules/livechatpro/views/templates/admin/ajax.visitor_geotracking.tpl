{*
* ProQuality (c) All rights reserved.
*
* DISCLAIMER
*
* Do not edit, modify or copy this file.
* If you wish to customize it, contact us at addons4prestashop@gmail.com.
*
* @author    Andrei Cimpean (ProQuality) <addons4prestashop@gmail.com>
* @copyright 2015-2019 ProQuality
* @license   Do not edit, modify or copy this file
*}
{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}

<div style="">
	{lang s='This user is located in:'} <b>{lang s='City:'} {$tracking_info.city|escape:'quotes':'UTF-8'|default:'unknown'}, {lang s='Country:'} {$tracking_info.country|escape:'quotes':'UTF-8'|default:'unknown'}</b>
	<div id="gmap_canvas2" style="overflow:hidden;height:100%;width:100%;"></div>
</div>

<script type="text/javascript">


try {
	if( typeof google === 'object' && typeof google.maps === 'object' )
	{

	}
	else
	{
		var tracking_info_json = JSON.parse({$tracking_info_json|escape:'quotes':'UTF-8'|default:'unknown' nofilter});
		lcp.initGoogleMap("gmap_canvas2", tracking_info_json);
	}
} catch(e) { }

{literal}
$(document).ready(function()
{





});
{/literal}
</script>