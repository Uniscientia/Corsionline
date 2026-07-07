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
	<table class="table table-striped table-hover" width="100%">
		<tr>
			<td align="center"><b>{lang s='ID'}</b></td>
			<td align="center"><b>{lang s='Time'}</b></td>
			<td align="center"><b>{lang s='Duration'}</b></td>
			<td><b>{lang s='URL'} </b></td>
			<td><b>{lang s='Referrer'}</b></td>
		</tr>
		<tbody id="visited_pages_history_tbody">
		{if !empty($visited_pages)}
		{foreach from=$visited_pages key=key item=value}
		<tr>
			<td align="center">{$value.id_visitedpage|escape:'quotes':'UTF-8'}</td>
			<td align="center">{$value.date_add|escape:'quotes':'UTF-8'}</td>
			<td align="center">{$value.duration|escape:'quotes':'UTF-8'}</td>
			<td>{$value.url|escape:'quotes':'UTF-8'}</td>
			<td>{$value.referrer|escape:'quotes':'UTF-8'}</td>
		</tr>
		{/foreach}
		{/if}
		</tbody>
	</table>
</div>