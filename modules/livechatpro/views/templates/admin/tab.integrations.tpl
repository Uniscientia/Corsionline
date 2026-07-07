{assign var=template value="`$smarty.current_dir`\\`$smarty.template`"}
<div id="tabs-integrations" class="tab-content" style="display: none;">
	<div class="row lcp panel-head border-bottom">
		{lang s='Integrations'}&nbsp;<span style="color: red">{lang s='(After you configure the integrations, you can add them in the chat menu item)'}</span>
	</div>

	<form class="form-horizontal">
		<br>
		<div class="form-group" id="">
			<label for="enable_standalone_integration"  class="col-sm-3 control-label">{lang s='Enable standalone integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/livechatpro-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_standalone_integration" id="enable_standalone_integration_y" value="Y">
					<label class="radioCheck" for="enable_standalone_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_standalone_integration" id="enable_standalone_integration_n" value="N">
					<label class="radioCheck" for="enable_standalone_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<p class="help-block">{lang s='Standalone ajax chat built into the module with embeded features.'}</p>
				<span id="enable_standalone_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>	

		<div id="tabs-standalone-integration">
			<ul>
				<li><a id="tabs-standalone-integration-settings-a" href="#tabs-standalone-integration-settings"><span class="fa fa-gear"></span> {lang s='Settings'}</a></li>
				<li><a id="tabs-chatbox-design-a" href="#tabs-chatbox-design"><span class="fa fa-square"></span> {lang s='Chat Box design'} <span id="chatbox_design_ajax_load_span" style="margin: 0px 5px;"></span></a></li>
				<li><a id="tabs-im-design-a" href="#tabs-im-design"><span class="fa fa-comments"></span> {lang s='IM design'}</a></li>
				<li><a id="tabs-departments-a" href="#tabs-departments"><span class="fa fa-support"></span> {lang s='Departments'}</a></li>
				<li><a id="tabs-staff-profiles-a" href="#tabs-staff-profiles"><span class="fa fa-user"></span> {lang s='Staff Profiles'}</a></li>
				<li><a id="tabs-predefined-messages-a" href="#tabs-predefined-messages"><span class="fa fa-envelope"></span> {lang s='Predefined Messages'}</a></li>
				<li><a id="tabs-autoreply-messages-a" href="#tabs-autoreply-messages"><span class="fa fa-envelope-square"></span> {lang s='Autoreply Messages'}</a></li>
				<!-- <li><a id="tabs-triggers-a" href="#tabs-triggers"><span class="fa fa-bolt"></span> {lang s='Triggers'}</a></li> -->
				<li><a id="tabs-clear-database-a"  href="#tabs-clear-database"><span class="fa fa-database"></span> {lang s='Clean-up'}</a></li>
			</ul>
			<div style="background: WhiteSmoke; border-radius: 10px;">
				{include file="$module_templates_back_dir/tab.standalone_integration_settings.tpl"}
				{include file="$module_templates_back_dir/tab.chatbox_design.tpl"}
				{include file="$module_templates_back_dir/tab.im_design.tpl"}
				{include file="$module_templates_back_dir/tab.departments.tpl"}
				{include file="$module_templates_back_dir/tab.staff_profiles.tpl"}
				{include file="$module_templates_back_dir/tab.predefined_messages.tpl"}
				{include file="$module_templates_back_dir/tab.autoreply_messages.tpl"}
				{* include file="$module_templates_back_dir/tab.triggers.tpl" *}
				{include file="$module_templates_back_dir/tab.clean_database.tpl"}
			</div>
		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_tawkto_integration" class="col-sm-3 control-label">{lang s='Tawk.to integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/tawkto-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_tawkto_integration" id="enable_tawkto_integration_y" value="Y">
					<label class="radioCheck" for="enable_tawkto_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_tawkto_integration" id="enable_tawkto_integration_n" value="N">
					<label class="radioCheck" for="enable_tawkto_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_tawkto_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>	

		<div id="tawkto-integration-details">

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Site ID:'}</label>
				<div class="col-sm-9">
					<div class="pull-left">
					{foreach from=$languages key=key item=value}
						<input type="text" placeholder="5e26d9c18e78b86ed8aa56ac" class="form-control fixed-width-xxl lcp formfield" name="tawkto_site_id_{$value.iso_code|escape:'quotes':'UTF-8'}" id="tawkto_site_id_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
					{/foreach}
					</div>
					<div class="pull-left" style="margin: 0px 5px;">
					<select name="tawkto_site_id_languages" id="tawkto_site_id_languages" class="form-control lcp formfield">
						{foreach from=$languages key=key item=value}
							<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
						{/foreach}
					</select>
					<span id="tawkto_site_id_languages_ajax_load_span" style="margin: 0px 5px;"></span>
					</div>
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Widget name:'}</label>
				<div class="col-sm-9">
					<div class="pull-left">
					{foreach from=$languages key=key item=value}
						<input type="text" placeholder="default" class="form-control fixed-width-xxl lcp formfield" name="tawkto_widget_{$value.iso_code|escape:'quotes':'UTF-8'}" id="tawkto_widget_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
					{/foreach}
					</div>
					<div class="pull-left" style="margin: 0px 5px;">
					<select name="tawkto_widget_languages" id="tawkto_widget_languages" class="form-control lcp formfield">
						{foreach from=$languages key=key item=value}
							<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
						{/foreach}
					</select>
					<span id="tawkto_widget_languages_ajax_load_span" style="margin: 0px 5px;"></span>
					</div>
				</div>
			</div>

			<div class="form-group" id="">
				<label for="send_customer_info_to_tawkto" class="col-sm-3 control-label">{lang s='Send customer info to Tawk.to'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="send_customer_info_to_tawkto" id="send_customer_info_to_tawkto_y" value="Y">
						<label class="radioCheck" for="send_customer_info_to_tawkto_y">{lang s='Yes'}</label>
						<input type="radio" name="send_customer_info_to_tawkto" id="send_customer_info_to_tawkto_n" value="N">
						<label class="radioCheck" for="send_customer_info_to_tawkto_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>	

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_tawkto_settings" id="save_tawkto_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_tawkto_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_facebookmessenger_integration" class="col-sm-3 control-label">{lang s='Facebook messenger integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/facebook-messenger-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_facebookmessenger_integration" id="enable_facebookmessenger_integration_y" value="Y">
					<label class="radioCheck" for="enable_facebookmessenger_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_facebookmessenger_integration" id="enable_facebookmessenger_integration_n" value="N">
					<label class="radioCheck" for="enable_facebookmessenger_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_facebookmessenger_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>	

		<div id="facebookmessenger-integration-details">

			<div class="form-group" id="">
				<label for="facebook_page_id" class="col-sm-3 control-label">{lang s='Facebook page id:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="facebook_page_id" id="facebook_page_id" placeholder="247409325304786">
					<br><br>
					<p class="help-block">
					{lang s='To find your ID use this site:'} <a target="_blank" href="https://findmyfbid.com/">https://findmyfbid.com/</a><br>
					{lang s='Make sure you have these settings on your facebook page:'} <a target="_blank" href="{$module_path|escape:'quotes':'UTF-8'}views/img/fb-page-instructions.png">{$module_path|escape:'quotes':'UTF-8'}views/img/fb-page-instructions.png</a>
					</p>
				</div>
			</div>

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Language:'}</label>
				<div class="col-sm-9">
					<div class="pull-left">
					{foreach from=$languages key=key item=value}
						<input placeholder="en_US" type="text" class="form-control fixed-width-xxl lcp formfield" name="facebook_language_{$value.iso_code|escape:'quotes':'UTF-8'}" id="facebook_language_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
					{/foreach}
					</div>
					<div class="pull-left" style="margin: 0px 5px;">
					<select name="facebook_language_languages" id="facebook_language_languages" class="form-control lcp formfield">
						{foreach from=$languages key=key item=value}
							<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
						{/foreach}
					</select>
					<span id="facebook_language_languages_ajax_load_span" style="margin: 0px 5px;"></span>
					</div>
					<br><br>
					<p class="help-block">{lang s='For English use: en_US, for other check this URL:'} <a target="_blank" href="https://developers.facebook.com/docs/messenger-platform/messenger-profile/supported-locales/">https://developers.facebook.com/docs/messenger-platform/messenger-profile/supported-locales/</a></p>
				</div>
			</div>

			<div class="form-group" id="">
				<label for="facebook_color_scheme" class="col-sm-3 control-label">{lang s='Color scheme:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="facebook_color_scheme" id="facebook_color_scheme" placeholder="000000">
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_facebookmessenger_settings" id="save_facebookmessenger_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_facebookmessenger_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>
		
		<hr>

		<div class="form-group" id="">
			<label for="enable_smartsupp_integration" class="col-sm-3 control-label">{lang s='Smartsupp integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/smartsupp-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_smartsupp_integration" id="enable_smartsupp_integration_y" value="Y">
					<label class="radioCheck" for="enable_smartsupp_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_smartsupp_integration" id="enable_smartsupp_integration_n" value="N">
					<label class="radioCheck" for="enable_smartsupp_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_smartsupp_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="smartsupp-integration-details">

			<div class="form-group" id="">
				<label for="smartsupp_key" class="col-sm-3 control-label">{lang s='Smartsupp key:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="smartsupp_key" id="smartsupp_key" placeholder="7f5282d5eff90a0a6053298366f553e1780b6eb8">
				</div>
			</div>	

			<div class="form-group" id="">
				<label for="send_customer_info_to_smartsupp" class="col-sm-3 control-label">{lang s='Send customer info to Smartsupp'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="send_customer_info_to_smartsupp" id="send_customer_info_to_smartsupp_y" value="Y">
						<label class="radioCheck" for="send_customer_info_to_smartsupp_y">{lang s='Yes'}</label>
						<input type="radio" name="send_customer_info_to_smartsupp" id="send_customer_info_to_smartsupp_n" value="N">
						<label class="radioCheck" for="send_customer_info_to_smartsupp_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>	

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_smartsupp_settings" id="save_smartsupp_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_smartsupp_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_crisp_integration" class="col-sm-3 control-label">{lang s='Crisp integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/crisp-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_crisp_integration" id="enable_crisp_integration_y" value="Y">
					<label class="radioCheck" for="enable_crisp_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_crisp_integration" id="enable_crisp_integration_n" value="N">
					<label class="radioCheck" for="enable_crisp_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_crisp_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>	

		<div id="crisp-integration-details">
			
			<div class="form-group" id="">
				<label for="crisp_site_id" class="col-sm-3 control-label">{lang s='Site ID:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="crisp_site_id" id="crisp_site_id" placeholder="a9ace73a-cdbb-44fa-84cd-2a39ac90dba1">
				</div>
			</div>	

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_crisp_settings" id="save_crisp_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_crisp_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_intercom_integration" class="col-sm-3 control-label">{lang s='Intercom integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/intercom-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_intercom_integration" id="enable_intercom_integration_y" value="Y">
					<label class="radioCheck" for="enable_intercom_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_intercom_integration" id="enable_intercom_integration_n" value="N">
					<label class="radioCheck" for="enable_intercom_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_intercom_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>	

		<div id="intercom-integration-details">
			
			<div class="form-group" id="">
				<label for="intercom_app_id" class="col-sm-3 control-label">{lang s='App ID:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="intercom_app_id" id="intercom_app_id" placeholder="m76vxz73">
				</div>
			</div>	

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_intercom_settings" id="save_intercom_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_intercom_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_vk_integration" class="col-sm-3 control-label">{lang s='VK integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/vk-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_vk_integration" id="enable_vk_integration_y" value="Y">
					<label class="radioCheck" for="enable_vk_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_vk_integration" id="enable_vk_integration_n" value="N">
					<label class="radioCheck" for="enable_vk_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_vk_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>	

		<div id="vk-integration-details">
			
			<div class="form-group" id="">
				<label for="vk_page_id" class="col-sm-3 control-label">{lang s='Page ID:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="vk_page_id" id="vk_page_id" placeholder="">
				</div>
			</div>	

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_vk_settings" id="save_vk_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_vk_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_zendesk_integration" class="col-sm-3 control-label">{lang s='Zendesk integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/zendesk-logo.jpg"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_zendesk_integration" id="enable_zendesk_integration_y" value="Y">
					<label class="radioCheck" for="enable_zendesk_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_zendesk_integration" id="enable_zendesk_integration_n" value="N">
					<label class="radioCheck" for="enable_zendesk_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_zendesk_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>	

		<div id="zendesk-integration-details">
			
			<div class="form-group" id="">
				<label for="zendesk_widget_id" class="col-sm-3 control-label">{lang s='Widget ID:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="zendesk_widget_id" id="zendesk_widget_id" placeholder="">
				</div>
			</div>	

			<div class="form-group" id="">
				<label for="send_customer_info_to_zendesk" class="col-sm-3 control-label">{lang s='Send customer info to Zendesk'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="send_customer_info_to_zendesk" id="send_customer_info_to_zendesk_y" value="Y">
						<label class="radioCheck" for="send_customer_info_to_zendesk_y">{lang s='Yes'}</label>
						<input type="radio" name="send_customer_info_to_zendesk" id="send_customer_info_to_zendesk_n" value="N">
						<label class="radioCheck" for="send_customer_info_to_zendesk_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>	

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_zendesk_settings" id="save_zendesk_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_zendesk_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_skype_integration" class="col-sm-3 control-label">{lang s='Skype integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/skype-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_skype_integration" id="enable_skype_integration_y" value="Y">
					<label class="radioCheck" for="enable_skype_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_skype_integration" id="enable_skype_integration_n" value="N">
					<label class="radioCheck" for="enable_skype_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_skype_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>	

		<div id="skype-integration-details">

			<div class="form-group" id="">
				<label for="skype_id" class="col-sm-3 control-label">{lang s='Skype ID (nickname) / Microsoft App ID :'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="skype_id" id="skype_id" placeholder="andreislim">
				</div>
			</div>	

			<div class="form-group" id="">
				<label for="skype_message_color" class="col-sm-3 control-label">{lang s='Message color:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-sm lcp color formfield" name="skype_message_color" id="skype_message_color" placeholder="000000">
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_skype_settings" id="save_skype_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_skype_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_zalo_integration" class="col-sm-3 control-label">{lang s='Zalo integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/zalo-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_zalo_integration" id="enable_zalo_integration_y" value="Y">
					<label class="radioCheck" for="enable_zalo_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_zalo_integration" id="enable_zalo_integration_n" value="N">
					<label class="radioCheck" for="enable_zalo_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_zalo_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>	

		<div id="zalo-integration-details">

			<div class="form-group" id="">
				<label for="zalo_account_id" class="col-sm-3 control-label">{lang s='Zalo account ID:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="zalo_account_id" id="zalo_account_id" placeholder="">
				</div>
			</div>	

			<div class="form-group" id="">
				<label class="col-sm-3 control-label">{lang s='Welcome message:'}</label>
				<div class="col-sm-9">
					<div class="pull-left">
					{foreach from=$languages key=key item=value}
						<input type="text" class="form-control fixed-width-xxl lcp formfield" name="zalo_welcome_message_{$value.iso_code|escape:'quotes':'UTF-8'}" id="zalo_welcome_message_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
					{/foreach}
					</div>
					<div class="pull-left" style="margin: 0px 5px;">
					<select name="zalo_welcome_message_languages" id="zalo_welcome_message_languages" class="form-control lcp formfield">
						{foreach from=$languages key=key item=value}
							<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
						{/foreach}
					</select>
					<span id="zalo_welcome_message_languages_ajax_load_span" style="margin: 0px 5px;"></span>
					</div>
				</div>
			</div>

			<div class="form-group" id="">
				<label for="zalo_width" class="col-sm-3 control-label">{lang s='Chat width:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="zalo_width" id="zalo_width" placeholder="350">&nbsp;pixels
				</div>
			</div>

			<div class="form-group" id="">
				<label for="zalo_height" class="col-sm-3 control-label">{lang s='Chat height:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="zalo_height" id="zalo_height" placeholder="420">&nbsp;pixels
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_zalo_settings" id="save_zalo_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_zalo_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_livehelper_integration" class="col-sm-3 control-label">{lang s='Live helper integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/live-helper-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_livehelper_integration" id="enable_livehelper_integration_y" value="Y">
					<label class="radioCheck" for="enable_livehelper_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_livehelper_integration" id="enable_livehelper_integration_n" value="N">
					<label class="radioCheck" for="enable_livehelper_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_livehelper_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>	

		<div id="livehelper-integration-details">

			<div class="form-group" id="">
				<label for="livehelper_installation_url" class="col-sm-3 control-label">{lang s='Installation URL:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="livehelper_installation_url" id="livehelper_installation_url" placeholder="">
				</div>
			</div>	

			<div class="form-group" id="">
				<label for="livehelper_width" class="col-sm-3 control-label">{lang s='Chat width:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="livehelper_width" id="livehelper_width" placeholder="300">&nbsp;pixels
				</div>
			</div>

			<div class="form-group" id="">
				<label for="livehelper_height" class="col-sm-3 control-label">{lang s='Chat height:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="livehelper_height" id="livehelper_height" placeholder="190">&nbsp;pixels
				</div>
			</div>

			<div class="form-group" id="">
				<label for="livehelper_popup_width" class="col-sm-3 control-label">{lang s='Popup width:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="livehelper_popup_width" id="livehelper_popup_width" placeholder="500">&nbsp;pixels
				</div>
			</div>

			<div class="form-group" id="">
				<label for="livehelper_popup_height" class="col-sm-3 control-label">{lang s='Popup height:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="livehelper_popup_height" id="livehelper_popup_height" placeholder="500">&nbsp;pixels
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_livehelper_settings" id="save_livehelper_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_livehelper_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>


		<div class="form-group" id="">
			<label for="enable_livechat_integration" class="col-sm-3 control-label">{lang s='Livechat integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/live-chat-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_livechat_integration" id="enable_livechat_integration_y" value="Y">
					<label class="radioCheck" for="enable_livechat_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_livechat_integration" id="enable_livechat_integration_n" value="N">
					<label class="radioCheck" for="enable_livechat_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_livechat_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="livechat-integration-details">

			<div class="form-group" id="">
				<label for="livechat_license_id" class="col-sm-3 control-label">{lang s='License ID:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="livechat_license_id" id="livechat_license_id" placeholder="">
				</div>
			</div>

			<div class="form-group" id="">
				<label for="send_customer_info_to_livechat" class="col-sm-3 control-label">{lang s='Send customer info to LiveChat'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="send_customer_info_to_livechat" id="send_customer_info_to_livechat_y" value="Y">
						<label class="radioCheck" for="send_customer_info_to_livechat_y">{lang s='Yes'}</label>
						<input type="radio" name="send_customer_info_to_livechat" id="send_customer_info_to_livechat_n" value="N">
						<label class="radioCheck" for="send_customer_info_to_livechat_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>	

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_livechat_settings" id="save_livechat_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_livechat_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_tidio_integration" class="col-sm-3 control-label">{lang s='Tidio integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/tidio-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_tidio_integration" id="enable_tidio_integration_y" value="Y">
					<label class="radioCheck" for="enable_tidio_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_tidio_integration" id="enable_tidio_integration_n" value="N">
					<label class="radioCheck" for="enable_tidio_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_tidio_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="tidio-integration-details">

			<div class="form-group" id="">
				<label for="tidio_public_key" class="col-sm-3 control-label">{lang s='Public key:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="tidio_public_key" id="tidio_public_key" placeholder="pdixlqwlzv9zslqimx612l7c8cbhotfy">
				</div>
			</div>

			<div class="form-group" id="">
				<label for="send_customer_info_to_tidio" class="col-sm-3 control-label">{lang s='Send customer info to Tidio:'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="send_customer_info_to_tidio" id="send_customer_info_to_tidio_y" value="Y">
						<label class="radioCheck" for="send_customer_info_to_tidio_y">{lang s='Yes'}</label>
						<input type="radio" name="send_customer_info_to_tidio" id="send_customer_info_to_tidio_n" value="N">
						<label class="radioCheck" for="send_customer_info_to_tidio_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_tidio_settings" id="save_tidio_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_tidio_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>


		<hr>

		<div class="form-group" id="">
			<label for="enable_livezilla_integration" class="col-sm-3 control-label">{lang s='Livezilla integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/livezilla-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_livezilla_integration" id="enable_livezilla_integration_y" value="Y">
					<label class="radioCheck" for="enable_livezilla_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_livezilla_integration" id="enable_livezilla_integration_n" value="N">
					<label class="radioCheck" for="enable_livezilla_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_livezilla_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="livezilla-integration-details">

			<div class="form-group" id="">
				<label for="livezilla_script_url" class="col-sm-3 control-label">{lang s='Script URL:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="livezilla_script_url" id="livezilla_script_url" placeholder="">
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_livezilla_settings" id="save_livezilla_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_livezilla_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_jivosite_integration" class="col-sm-3 control-label">{lang s='JivoSite integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/jivosite-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_jivosite_integration" id="enable_jivosite_integration_y" value="Y">
					<label class="radioCheck" for="enable_jivosite_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_jivosite_integration" id="enable_jivosite_integration_n" value="N">
					<label class="radioCheck" for="enable_jivosite_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_jivosite_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="jivosite-integration-details">

			<div class="form-group" id="">
				<label for="jivosite_id" class="col-sm-3 control-label">{lang s='JivoSite ID:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="jivosite_id" id="jivosite_id" placeholder="">
				</div>
			</div>

			<div class="form-group" id="">
				<label for="send_customer_info_to_jivosite" class="col-sm-3 control-label">{lang s='Send customer info to JivoSite:'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="send_customer_info_to_jivosite" id="send_customer_info_to_jivosite_y" value="Y">
						<label class="radioCheck" for="send_customer_info_to_jivosite_y">{lang s='Yes'}</label>
						<input type="radio" name="send_customer_info_to_jivosite" id="send_customer_info_to_jivosite_n" value="N">
						<label class="radioCheck" for="send_customer_info_to_jivosite_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_jivosite_settings" id="save_jivosite_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_jivosite_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>


		<hr>


		<div class="form-group" id="">
			<label for="enable_zoho_integration" class="col-sm-3 control-label">{lang s='Zoho SalesIQ integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/zoho-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_zoho_integration" id="enable_zoho_integration_y" value="Y">
					<label class="radioCheck" for="enable_zoho_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_zoho_integration" id="enable_zoho_integration_n" value="N">
					<label class="radioCheck" for="enable_zoho_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_zoho_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="zoho-integration-details">

			<div class="form-group" id="">
				<label for="zoho_widget_id" class="col-sm-3 control-label">{lang s='Zoho widget ID:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="zoho_widget_id" id="zoho_widget_id" placeholder="">
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_zoho_settings" id="save_zoho_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_zoho_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>


		<hr>


		<div class="form-group" id="">
			<label for="enable_freshchat_integration" class="col-sm-3 control-label">{lang s='FreshChat integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/freshchat-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_freshchat_integration" id="enable_freshchat_integration_y" value="Y">
					<label class="radioCheck" for="enable_freshchat_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_freshchat_integration" id="enable_freshchat_integration_n" value="N">
					<label class="radioCheck" for="enable_freshchat_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_freshchat_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="freshchat-integration-details">

			<div class="form-group" id="">
				<label for="freshchat_token" class="col-sm-3 control-label">{lang s='FreshChat token:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="freshchat_token" id="freshchat_token" placeholder="">
				</div>
			</div>

			<div class="form-group" id="">
				<label for="freshchat_host" class="col-sm-3 control-label">{lang s='FreshChat host:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="freshchat_host" id="freshchat_host" placeholder="">
				</div>
			</div>


			<div class="form-group" id="">
				<label for="send_customer_info_to_freshchat" class="col-sm-3 control-label">{lang s='Send customer info to FreshChat:'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="send_customer_info_to_freshchat" id="send_customer_info_to_freshchat_y" value="Y">
						<label class="radioCheck" for="send_customer_info_to_freshchat_y">{lang s='Yes'}</label>
						<input type="radio" name="send_customer_info_to_freshchat" id="send_customer_info_to_freshchat_n" value="N">
						<label class="radioCheck" for="send_customer_info_to_freshchat_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_freshchat_settings" id="save_freshchat_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_freshchat_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>


		<hr>


		<div class="form-group" id="">
			<label for="enable_phplive_integration" class="col-sm-3 control-label">{lang s='PHPLive integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/phplive-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_phplive_integration" id="enable_phplive_integration_y" value="Y">
					<label class="radioCheck" for="enable_phplive_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_phplive_integration" id="enable_phplive_integration_n" value="N">
					<label class="radioCheck" for="enable_phplive_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_phplive_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="phplive-integration-details">

			<div class="form-group" id="">
				<label for="phplive_widget_url" class="col-sm-3 control-label">{lang s='Phplive widget URL:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="phplive_widget_url" id="phplive_widget_url" placeholder="">
				</div>
			</div>


			<div class="form-group" id="">
				<label for="send_customer_info_to_phplive" class="col-sm-3 control-label">{lang s='Send customer info to PhpLive:'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="send_customer_info_to_phplive" id="send_customer_info_to_phplive_y" value="Y">
						<label class="radioCheck" for="send_customer_info_to_phplive_y">{lang s='Yes'}</label>
						<input type="radio" name="send_customer_info_to_phplive" id="send_customer_info_to_phplive_n" value="N">
						<label class="radioCheck" for="send_customer_info_to_phplive_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_phplive_settings" id="save_phplive_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_phplive_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_paldesk_integration" class="col-sm-3 control-label">{lang s='PalDesk integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/paldesk-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_paldesk_integration" id="enable_paldesk_integration_y" value="Y">
					<label class="radioCheck" for="enable_paldesk_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_paldesk_integration" id="enable_paldesk_integration_n" value="N">
					<label class="radioCheck" for="enable_paldesk_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_paldesk_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="paldesk-integration-details">

			<div class="form-group" id="">
				<label for="paldesk_api_key" class="col-sm-3 control-label">{lang s='PalDesk API Key:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="paldesk_api_key" id="paldesk_api_key" placeholder="">
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_paldesk_settings" id="save_paldesk_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_paldesk_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>

		<div class="form-group" id="">
			<label for="enable_hubspot_integration" class="col-sm-3 control-label">{lang s='HubSpot integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/hubspot-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_hubspot_integration" id="enable_hubspot_integration_y" value="Y">
					<label class="radioCheck" for="enable_hubspot_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_hubspot_integration" id="enable_hubspot_integration_n" value="N">
					<label class="radioCheck" for="enable_hubspot_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_hubspot_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="hubspot-integration-details">

			<div class="form-group" id="">
				<label for="hubspot_id" class="col-sm-3 control-label">{lang s='Hubspot ID:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="hubspot_id" id="hubspot_id" placeholder="">
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_hubspot_settings" id="save_hubspot_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_hubspot_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>

		<hr>


		<div class="form-group" id="">
			<label for="enable_socialintents_integration" class="col-sm-3 control-label">{lang s='SocialIntents integration:'}</label>
			<div class="col-sm-9">
				<img id="" height="50" src="{$module_path|escape:'quotes':'UTF-8'}views/img/integrations_logos/socialintents-logo.png"><br><br>
				<span class="switch prestashop-switch fixed-width-lg">
					<input type="radio" name="enable_socialintents_integration" id="enable_socialintents_integration_y" value="Y">
					<label class="radioCheck" for="enable_socialintents_integration_y">{lang s='Yes'}</label>
					<input type="radio" name="enable_socialintents_integration" id="enable_socialintents_integration_n" value="N">
					<label class="radioCheck" for="enable_socialintents_integration_n">{lang s='No'}</label>
					<a class="slide-button btn"></a>
				</span>
				<span id="enable_socialintents_integration_ajax_load_span" style="margin: 0px 5px;"></span>
			</div>
		</div>

		<div id="socialintents-integration-details">

			<div class="form-group" id="">
				<label for="socialintents_id" class="col-sm-3 control-label">{lang s='SocialIntents ID:'}</label>
				<div class="col-sm-9">
					<input type="text" class="form-control fixed-width-xxl pull-left lcp formfield" name="socialintents_id" id="socialintents_id" placeholder="">
				</div>
			</div>


			<div class="form-group" id="">
				<label for="send_customer_info_to_socialintents" class="col-sm-3 control-label">{lang s='Send customer info to SocialIntents:'}</label>
				<div class="col-sm-9">
					<span class="switch prestashop-switch fixed-width-lg">
						<input type="radio" name="send_customer_info_to_socialintents" id="send_customer_info_to_socialintents_y" value="Y">
						<label class="radioCheck" for="send_customer_info_to_socialintents_y">{lang s='Yes'}</label>
						<input type="radio" name="send_customer_info_to_socialintents" id="send_customer_info_to_socialintents_n" value="N">
						<label class="radioCheck" for="send_customer_info_to_socialintents_n">{lang s='No'}</label>
						<a class="slide-button btn"></a>
					</span>
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6 col-sm-offset-3">
					<a href="javascript:{}" name="save_socialintents_settings" id="save_socialintents_settings" style="display: inline-block;" class="lcp button" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_socialintents_settings_ajax_load_span" style="margin: 0px 5px;"></span>
				</div>
			</div>

		</div>


		<br>
	</form>

</div>

<script type="text/javascript">
/*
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
*/
{literal}
$(document).ready(function()
{
	$("#tabs-standalone-integration").tabs();

	//-----------------------------------------------------------------------------------------------------

	$("#save_tawkto_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var tawkto_site_id = {}, 
			tawkto_widget = {}, 
			iso_code = null;

		$('input[id^="tawkto_site_id"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[3];
			tawkto_site_id[iso_code] = $(this).val();
		});

		$('input[id^="tawkto_widget"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[2];
			tawkto_widget[iso_code] = $(this).val();
		});

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'tawkto_site_id': JSON.stringify(tawkto_site_id),
					'tawkto_widget': JSON.stringify(tawkto_widget),
					'send_customer_info_to_tawkto': $('input[name=send_customer_info_to_tawkto]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_tawkto_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});

	//-----------------------------------------------------------------------------------------------------

	$("#save_facebookmessenger_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var facebook_language = {}, 
			iso_code = null;

		$('input[id^="facebook_language"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[2];
			facebook_language[iso_code] = $(this).val();
		});

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'facebook_page_id': $('#facebook_page_id').val(),
					'facebook_language': JSON.stringify(facebook_language),
					'facebook_color_scheme': $('#facebook_color_scheme').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_facebookmessenger_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});

	//-----------------------------------------------------------------------------------------------------

	$("#save_smartsupp_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'smartsupp_key': $('#smartsupp_key').val(),
					'send_customer_info_to_smartsupp': $('input[name=send_customer_info_to_smartsupp]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_smartsupp_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});

	//-----------------------------------------------------------------------------------------------------

	$("#save_crisp_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'crisp_site_id': $('#crisp_site_id').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_crisp_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});

	//-----------------------------------------------------------------------------------------------------

	$("#save_intercom_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'intercom_app_id': $('#intercom_app_id').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_intercom_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});

	//-----------------------------------------------------------------------------------------------------

	$("#save_vk_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'vk_page_id': $('#vk_page_id').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_vk_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});

	//-----------------------------------------------------------------------------------------------------

	$("#save_zendesk_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'zendesk_widget_id': $('#zendesk_widget_id').val(),
					'send_customer_info_to_zendesk': $('input[name=send_customer_info_to_zendesk]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_zendesk_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});

	//-----------------------------------------------------------------------------------------------------

	$("#save_skype_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'skype_id': $('#skype_id').val(),
					'skype_message_color': $('#skype_message_color').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_skype_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});


	//-----------------------------------------------------------------------------------------------------

	$("#save_zalo_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;
		
		var zalo_welcome_message = {}, 
			iso_code = null;

		$('input[id^="zalo_welcome_message"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[3];
			zalo_welcome_message[iso_code] = $(this).val();
		});

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'zalo_account_id': $('#zalo_account_id').val(),
					'zalo_welcome_message': JSON.stringify(zalo_welcome_message),
					'zalo_width': $('#zalo_width').val(),
					'zalo_height': $('#zalo_height').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_zalo_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});

		//-----------------------------------------------------------------------------------------------------

	$("#save_livehelper_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'livehelper_installation_url': $('#livehelper_installation_url').val(),
					'livehelper_width': $('#livehelper_width').val(),
					'livehelper_height': $('#livehelper_height').val(),
					'livehelper_popup_width': $('#livehelper_popup_width').val(),
					'livehelper_popup_height': $('#livehelper_popup_height').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_livehelper_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});



	//-----------------------------------------------------------------------------------------------------

	$("#save_livechat_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'livechat_license_id': $('#livechat_license_id').val(),
					'send_customer_info_to_livechat': $('input[name=send_customer_info_to_livechat]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_livechat_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});


	//-----------------------------------------------------------------------------------------------------

	$("#save_tidio_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'tidio_public_key': $('#tidio_public_key').val(),
					'send_customer_info_to_tidio': $('input[name=send_customer_info_to_tidio]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_tidio_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});
	
	
	//-----------------------------------------------------------------------------------------------------

	$("#save_livezilla_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'livezilla_script_url': $('#livezilla_script_url').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_livezilla_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});



	
	//-----------------------------------------------------------------------------------------------------

	$("#save_jivosite_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'jivosite_id': $('#jivosite_id').val(),
					'send_customer_info_to_jivosite': $('input[name=send_customer_info_to_jivosite]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_jivosite_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});


	//-----------------------------------------------------------------------------------------------------

	$("#save_zoho_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'zoho_widget_id': $('#zoho_widget_id').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_zoho_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});


	//-----------------------------------------------------------------------------------------------------

	$("#save_freshchat_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'freshchat_token': $('#freshchat_token').val(),
					'freshchat_host': $('#freshchat_host').val(),
					'send_customer_info_to_freshchat': $('input[name=send_customer_info_to_freshchat]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_freshchat_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});

	//-----------------------------------------------------------------------------------------------------

	$("#save_phplive_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'phplive_widget_url': $('#phplive_widget_url').val(),
					'send_customer_info_to_phplive': $('input[name=send_customer_info_to_phplive]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_phplive_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});

	//-----------------------------------------------------------------------------------------------------

	$("#save_paldesk_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'paldesk_api_key': $('#paldesk_api_key').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_paldesk_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});


	//-----------------------------------------------------------------------------------------------------

	$("#save_hubspot_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'hubspot_id': $('#hubspot_id').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_hubspot_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});


	//-----------------------------------------------------------------------------------------------------

	$("#save_socialintents_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') 
			return false;

		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': {
					'socialintents_id': $('#socialintents_id').val(),
					'send_customer_info_to_socialintents': $('input[name=send_customer_info_to_socialintents]:checked').val(),
				},
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_socialintents_settings_ajax_load_span',
				},
				'type': 2,
				'style': 3,
			}
		};
		lcp.ajaxController(params, function(result)
		{
			var res = JSON.parse(result);
			if (res.success == true)
			{
				alert(lcp.l('The settings save was successful!'));
				location.reload();
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
		});
	});



	//-----------------------------------------------------------------------------------------------------



	var data = {
		'type': 'all',
	};

	var params = {
		'load': 'getIntegrationsSettings',
		'divs': null,
		'params':
		{
			'data': data,
		},
		'preloader':
		{
			'divs':
			{
				0: 'integrations_ajax_load_span',
			},
			'type': 2,
			'style': 3,
		}
	};
	lcp.ajaxController(params, function(result)
	{
		var res = JSON.parse(result);
		// settings: SELF INTEGRATION
		//$('input[type=radio][name=host_type]').val([res.host_type]).filter('[value=' + res.host_type + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=browser_notifications_on_new_chat]').val([res.browser_notifications_on_new_chat]).filter('[value=' + res.browser_notifications_on_new_chat + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=browser_notifications_on_new_message]').val([res.browser_notifications_on_new_message]).filter('[value=' + res.browser_notifications_on_new_message + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=send_emails_method]').val([res.send_emails_method]).filter('[value=' + res.send_emails_method + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=send_email_to_admin_on_first_message]').val([res.send_email_to_admin_on_first_message]).filter('[value=' + res.send_email_to_admin_on_first_message + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=show_captcha]').val([res.show_captcha]).filter('[value=' + res.show_captcha + ']').prop('checked', true).trigger('change');
		$("#gogole_maps_api_key").val(res.gogole_maps_api_key);
		( (res.offline_messages_go_to_shop_email == 'Y') ? $("#offline_messages_go_to_shop_email").prop('checked', true) : $("#offline_messages_go_to_shop_email").prop('checked', false) );
		( (res.offline_messages_go_to_all_employees == 'Y') ? $("#offline_messages_go_to_all_employees").prop('checked', true) : $("#offline_messages_go_to_all_employees").prop('checked', false) );
		( (res.offline_messages_go_to_custom_emails == 'Y') ? $("#offline_messages_go_to_custom_emails").prop('checked', true) : $("#offline_messages_go_to_custom_emails").prop('checked', false) );
		$("#offline_messages_go_to").val(res.offline_messages_go_to);
		$("#end_inactive_chat_session_after").val(res.end_inactive_chat_session_after);
		$('input[type=radio][name=force_online]').val([res.force_online]).filter('[value=' + res.force_online + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=display_on_dashboard_only]').val([res.display_on_dashboard_only]).filter('[value=' + res.display_on_dashboard_only + ']').prop('checked', true).trigger('change');
		$('#lcp_sync_chat_interval_backend').val(res.sync_chat_interval_backend);
		$('#lcp_sync_chat_interval_frontend').val(res.sync_chat_interval_frontend);
		$("#new_chat_sound").val(res.new_chat_sound).trigger('change');
		$("#new_message_sound").val(res.new_message_sound).trigger('change');
		$('input[type=radio][name=sound_in_frontend]').val([res.sound_in_frontend]).filter('[value=' + res.sound_in_frontend + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=sound_in_backend]').val([res.sound_in_backend]).filter('[value=' + res.sound_in_backend + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=new_chat_rings_to]').val([res.new_chat_rings_to]).filter('[value=' + res.new_chat_rings_to + ']').prop('checked', true).trigger('change');
		
		// chatbox design
		$('input[type=radio][name=name_field_online]').val([res.name_field_online]).filter('[value=' + res.name_field_online + ']').prop('checked', true).trigger('change');
		$('input[name=name_field_online_mandatory]').val([res.name_field_online_mandatory]).filter('[value=' + res.name_field_online_mandatory + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=name_field_offline]').val([res.name_field_offline]).filter('[value=' + res.name_field_offline + ']').prop('checked', true).trigger('change');
		$('input[name=name_field_offline_mandatory]').val([res.name_field_offline_mandatory]).filter('[value=' + res.name_field_offline_mandatory + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=email_field_online]').val([res.email_field_online]).filter('[value=' + res.email_field_online + ']').prop('checked', true).trigger('change');
		$('input[name=email_field_online_mandatory]').val([res.email_field_online_mandatory]).filter('[value=' + res.email_field_online_mandatory + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=email_field_offline]').val([res.email_field_offline]).filter('[value=' + res.email_field_offline + ']').prop('checked', true).trigger('change');
		$('input[name=email_field_offline_mandatory]').val([res.email_field_offline_mandatory]).filter('[value=' + res.email_field_offline_mandatory + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=phone_field_online]').val([res.phone_field_online]).filter('[value=' + res.phone_field_online + ']').prop('checked', true).trigger('change');
		$('input[name=phone_field_online_mandatory]').val([res.phone_field_online_mandatory]).filter('[value=' + res.phone_field_online_mandatory + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=phone_field_offline]').val([res.phone_field_offline]).filter('[value=' + res.phone_field_offline + ']').prop('checked', true).trigger('change');
		$('input[name=phone_field_offline_mandatory]').val([res.phone_field_offline_mandatory]).filter('[value=' + res.phone_field_offline_mandatory + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=department_field_online]').val([res.department_field_online]).filter('[value=' + res.department_field_online + ']').prop('checked', true).trigger('change');
		$('input[name=department_field_online_mandatory]').val([res.department_field_online_mandatory]).filter('[value=' + res.department_field_online_mandatory + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=department_field_offline]').val([res.department_field_offline]).filter('[value=' + res.department_field_offline + ']').prop('checked', true).trigger('change');
		$('input[name=department_field_offline_mandatory]').val([res.department_field_offline_mandatory]).filter('[value=' + res.department_field_offline_mandatory + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=question_field_online]').val([res.question_field_online]).filter('[value=' + res.question_field_online + ']').prop('checked', true).trigger('change');
		$('input[name=question_field_online_mandatory]').val([res.question_field_online_mandatory]).filter('[value=' + res.question_field_online_mandatory + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=question_field_offline]').val([res.question_field_offline]).filter('[value=' + res.question_field_offline + ']').prop('checked', true).trigger('change');
		$('input[name=question_field_offline_mandatory]').val([res.question_field_offline_mandatory]).filter('[value=' + res.question_field_offline_mandatory + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=chat_type]').val([res.chat_type]).filter('[value=' + res.chat_type + ']').prop('checked', true).trigger('change');	
		$('input[type=radio][name=display_shop_info_in_frontend]').val([res.display_shop_info_in_frontend]).filter('[value=' + res.display_shop_info_in_frontend + ']').prop('checked', true).trigger('change');
		for (var k in res.shop_name) $("#shop_name_" + k).val(res.shop_name[k]).trigger('change');
		$('#shop_avatar_img').attr('src', lcp_module_path+'views/img/avatars/'+res.shop_avatar).data('shop_avatar', res.shop_avatar);
		$("#shop_avatar_select").val(res.shop_avatar).trigger('change');
		$('input[type=radio][name=display_avatar_on_top_of_chatbox]').val([res.display_avatar_on_top_of_chatbox]).filter('[value=' + res.display_avatar_on_top_of_chatbox + ']').prop('checked', true).trigger('change');
		$("#avatar_image_type_frontend").val(res.avatar_image_type_frontend).trigger('change');
		$('input[type=radio][name=allow_customer_to_update_his_contact]').val([res.allow_customer_to_update_his_contact]).filter('[value=' + res.allow_customer_to_update_his_contact + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=allow_customer_to_close_the_chatbox]').val([res.allow_customer_to_close_the_chatbox]).filter('[value=' + res.allow_customer_to_close_the_chatbox + ']').prop('checked', true).trigger('change');
		//$('input[type=radio][name=allow_customer_to_minimize_maximize_the_chatbox]').val([res.allow_customer_to_minimize_maximize_the_chatbox]).filter('[value=' + res.allow_customer_to_minimize_maximize_the_chatbox + ']').prop('checked', true).trigger('change');
		$("#chat_width").val(res.width).trigger('change');
		$("#chat_height").val(res.height).trigger('change');
		$("#corners_radius").val(res.corners_radius).trigger('change');
		$('input[type=radio][name=chat_box_border]').val([res.chat_box_border]).filter('[value=' + res.chat_box_border + ']').prop('checked', true).trigger('change');
		$("#chat_box_border_width").val(res.chat_box_border_width).trigger('change');
		$("#chat_box_background_image").val(res.chat_box_background_image).trigger('change');
		$("#chat_box_border_color").val(res.chat_box_border_color).trigger('focus').trigger('blur').trigger('change');
		$("#chat_box_background").val(res.chat_box_background).trigger('focus').trigger('blur').trigger('change');
		$("#chat_box_foreground").val(res.chat_box_foreground).trigger('focus').trigger('blur').trigger('change');
		$("#chat_bubble_staff_background").val(res.chat_bubble_staff_background).trigger('focus').trigger('blur').trigger('change');
		$("#chat_bubble_staff_foreground").val(res.chat_bubble_staff_foreground).trigger('focus').trigger('blur').trigger('change');
		$("#chat_bubble_client_background").val(res.chat_bubble_client_background).trigger('focus').trigger('blur').trigger('change');
		$("#chat_bubble_client_foreground").val(res.chat_bubble_client_foreground).trigger('focus').trigger('blur').trigger('change');
		if (res.header_offline_background == 'transparent') {
			$("#header_offline_background").val('').trigger('focus').trigger('change');
			$("#header_offline_background_transparent").prop('checked', true).trigger('change');
		} else {
			$("#header_offline_background").val(res.header_offline_background).trigger('focus').trigger('change');
			$("#header_offline_background_transparent").prop('checked', false).trigger('change');
		}
		if (res.header_online_background == 'transparent') {
			$("#header_online_background").val('').trigger('focus').trigger('change');
			$("#header_online_background_transparent").prop('checked', true).trigger('change');
		} else {
			$("#header_online_background").val(res.header_online_background).trigger('focus').trigger('change');
			$("#header_online_background_transparent").prop('checked', false).trigger('change');
		}
		$("#header_offline_foreground").val(res.header_offline_foreground).trigger('focus').trigger('blur').trigger('change');
		$("#header_online_foreground").val(res.header_online_foreground).trigger('focus').trigger('change');
		if (res.subheader_background == 'transparent') {
			$("#subheader_background").val('').trigger('focus').trigger('change');
			$("#subheader_background_transparent").prop('checked', true).trigger('change');
		} else {
			$("#subheader_background").val(res.subheader_background).trigger('focus').trigger('change');
			$("#subheader_background_transparent").prop('checked', false).trigger('change');
		}
		$("#subheader_foreground").val(res.subheader_foreground).trigger('focus').trigger('change');
		$("#textfields_background").val(res.textfields_background).trigger('focus').trigger('change');
		$("#textfields_foreground").val(res.textfields_foreground).trigger('focus').trigger('change');
		$("#submit_button_background").val(res.submit_button_background).trigger('focus').trigger('blur').trigger('change');
		$("#submit_button_foreground").val(res.submit_button_foreground).trigger('focus').trigger('blur').trigger('change');
		for (var k in res.button_label_when_chatting) $("#button_label_when_chatting_" + k).val(res.button_label_when_chatting[k]).trigger('change');
		for (var k in res.button_label_when_online) $("#button_label_when_online_" + k).val(res.button_label_when_online[k]).trigger('change');
		for (var k in res.button_label_when_offline) $("#button_label_when_offline_" + k).val(res.button_label_when_offline[k]).trigger('change');
		for (var k in res.offline_header_message) $("#offline_header_" + k).val(res.offline_header_message[k]).trigger('change');
		for (var k in res.online_header_message) $("#online_header_" + k).val(res.online_header_message[k]).trigger('change');
		for (var k in res.offline_welcome_message) $("#offline_welcome_message_" + k).val(res.offline_welcome_message[k]).trigger('change');
		for (var k in res.online_welcome_message) $("#online_welcome_message_" + k).val(res.online_welcome_message[k]).trigger('change');
		
		// IM design
		( (res.display_message_statuses_sent == 'Y') ? $("#display_message_statuses_sent").prop('checked', true) : $("#display_message_statuses_sent").prop('checked', false) );
		( (res.display_message_statuses_delivered == 'Y') ? $("#display_message_statuses_delivered").prop('checked', true) : $("#display_message_statuses_delivered").prop('checked', false) );
		( (res.display_message_statuses_seen == 'Y') ? $("#display_message_statuses_seen").prop('checked', true) : $("#display_message_statuses_seen").prop('checked', false) );
		( (res.display_message_statuses_writing == 'Y') ? $("#display_message_statuses_writing").prop('checked', true) : $("#display_message_statuses_writing").prop('checked', false) );
		$('input[type=radio][name=display_shop_name_instead_of_employee_name]').val([res.display_shop_name_instead_of_employee_name]).filter('[value=' + res.display_shop_name_instead_of_employee_name + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=display_message_time]').val([res.display_message_time]).filter('[value=' + res.display_message_time + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=display_contact_form_link]').val([res.display_contact_form_link]).filter('[value=' + res.display_contact_form_link + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=send_message_trough_email]').val([res.send_message_trough_email]).filter('[value=' + res.send_message_trough_email + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=display_send_button]').val([res.display_send_button]).filter('[value=' + res.display_send_button + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=press_enter_to_send]').val([res.press_enter_to_send]).filter('[value=' + res.press_enter_to_send + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=staff_qualification]').val([res.staff_qualification]).filter('[value=' + res.staff_qualification + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=show_emoticons]').val([res.show_emoticons]).filter('[value=' + res.show_emoticons + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=show_names]').val([res.show_names]).filter('[value=' + res.show_names + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=show_avatars]').val([res.show_avatars]).filter('[value=' + res.show_avatars + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=visitors_can_upload_files]').val([res.visitors_can_upload_files]).filter('[value=' + res.visitors_can_upload_files + ']').prop('checked', true).trigger('change');
		
		// autoreply messages	
		$('input[type=radio][name=autoreply_messages]').val([res.autoreply_messages]).filter('[value=' + res.autoreply_messages + ']').prop('checked', true).trigger('change');
		$('input[type=radio][name=autoreply_only_on_force_online]').val([res.autoreply_only_on_force_online]).filter('[value=' + res.autoreply_only_on_force_online + ']').prop('checked', true).trigger('change');		

		// ----------------------------------------------------------------------------------------------------
		// settings: TAWK.TO
		for (var k in res.tawkto_site_id) $("#tawkto_site_id_" + k).val(res.tawkto_site_id[k]).trigger('change');
		for (var k in res.tawkto_widget) $("#tawkto_widget_" + k).val(res.tawkto_widget[k]).trigger('change');
		$('input[type=radio][name=send_customer_info_to_tawkto]').val([res.send_customer_info_to_tawkto]).filter('[value=' + res.send_customer_info_to_tawkto + ']').prop('checked', true).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: FACEBOOK MESSENGER
		$("#facebook_page_id").val(res.facebook_page_id).trigger('change');
		for (var k in res.facebook_language) $("#facebook_language_" + k).val(res.facebook_language[k]).trigger('change');
		$("#facebook_color_scheme").val(res.facebook_color_scheme).trigger('focus').trigger('blur').trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: SMARTSUPP
		$("#smartsupp_key").val(res.smartsupp_key).trigger('change');
		$('input[type=radio][name=send_customer_info_to_smartsupp]').val([res.send_customer_info_to_smartsupp]).filter('[value=' + res.send_customer_info_to_smartsupp + ']').prop('checked', true).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: CRISP
		$("#crisp_site_id").val(res.crisp_site_id).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: INTERCOM
		$("#intercom_app_id").val(res.intercom_app_id).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: VK
		$("#vk_page_id").val(res.vk_page_id).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: ZENDESK
		$("#zendesk_widget_id").val(res.zendesk_widget_id).trigger('change');
		$('input[type=radio][name=send_customer_info_to_zendesk]').val([res.send_customer_info_to_zendesk]).filter('[value=' + res.send_customer_info_to_zendesk + ']').prop('checked', true).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: SKYPE
		$("#skype_id").val(res.skype_id).trigger('change');
		$("#skype_message_color").val(res.skype_message_color).trigger('focus').trigger('blur').trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: ZALO
		$("#zalo_account_id").val(res.zalo_account_id).trigger('change');
		for (var k in res.zalo_welcome_message) $("#zalo_welcome_message_" + k).val(res.zalo_welcome_message[k]).trigger('change');
		$("#zalo_width").val(res.zalo_width).trigger('change');
		$("#zalo_height").val(res.zalo_height).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: LIVE HELPER
		$("#livehelper_installation_url").val(res.livehelper_installation_url).trigger('change');
		$("#livehelper_width").val(res.livehelper_width).trigger('change');
		$("#livehelper_height").val(res.livehelper_height).trigger('change');
		$("#livehelper_popup_width").val(res.livehelper_popup_width).trigger('change');
		$("#livehelper_popup_height").val(res.livehelper_popup_height).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: LIVE CHAT
		$("#livechat_license_id").val(res.livechat_license_id).trigger('change');
		$('input[type=radio][name=send_customer_info_to_livechat]').val([res.send_customer_info_to_livechat]).filter('[value=' + res.send_customer_info_to_livechat + ']').prop('checked', true).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: TIDIO
		$("#tidio_public_key").val(res.tidio_public_key).trigger('change');
		$('input[type=radio][name=send_customer_info_to_tidio]').val([res.send_customer_info_to_tidio]).filter('[value=' + res.send_customer_info_to_tidio + ']').prop('checked', true).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: LIVEZILLA
		$("#livezilla_script_url").val(res.livezilla_script_url).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: JIVOSITE
		$("#jivosite_id").val(res.jivosite_id).trigger('change');
		$('input[type=radio][name=send_customer_info_to_jivosite]').val([res.send_customer_info_to_jivosite]).filter('[value=' + res.send_customer_info_to_jivosite + ']').prop('checked', true).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: ZOHO
		$("#zoho_widget_id").val(res.zoho_widget_id).trigger('change');

		// ----------------------------------------------------------------------------------------------------
		// settings: FRESHCHAT
		$("#freshchat_token").val(res.freshchat_token).trigger('change');
		$("#freshchat_host").val(res.freshchat_host).trigger('change');
		$('input[type=radio][name=send_customer_info_to_freshchat]').val([res.send_customer_info_to_freshchat]).filter('[value=' + res.send_customer_info_to_freshchat + ']').prop('checked', true).trigger('change');

		// settings: PHPLIVE
		$("#phplive_widget_url").val(res.phplive_widget_url).trigger('change');
		$('input[type=radio][name=send_customer_info_to_phplive]').val([res.send_customer_info_to_phplive]).filter('[value=' + res.send_customer_info_to_phplive + ']').prop('checked', true).trigger('change');

		// settings: PALDESK
		$("#paldesk_api_key").val(res.paldesk_api_key).trigger('change');

		// settings: HUBSPOT
		$("#hubspot_id").val(res.hubspot_id).trigger('change');

		// settings: SOCIALINTENTS
		$("#socialintents_id").val(res.socialintents_id).trigger('change');
		$('input[type=radio][name=send_customer_info_to_socialintents]').val([res.send_customer_info_to_socialintents]).filter('[value=' + res.send_customer_info_to_socialintents + ']').prop('checked', true).trigger('change');



		$('[id$="_languages"]').each(function() {
			$(this).val($(this).find('option:first').val()).trigger('change');
		});
	});




	$('input[type=radio][name=enable_standalone_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_standalone_integration': $('input[name=enable_standalone_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_standalone_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#tabs-standalone-integration').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'standalone', }, },
				'preloader': { 'divs': { 0: 'enable_standalone_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#tabs-standalone-integration').hide();
		}
	});
	
	$('input[type=radio][name=enable_tawkto_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_tawkto_integration': $('input[name=enable_tawkto_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_tawkto_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#tawkto-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'tawkto', }, },
				'preloader': { 'divs': { 0: 'enable_tawkto_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#tawkto-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_facebookmessenger_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_facebookmessenger_integration': $('input[name=enable_facebookmessenger_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_facebookmessenger_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#facebookmessenger-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'facebookmessenger', }, },
				'preloader': { 'divs': { 0: 'enable_facebookmessenger_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#facebookmessenger-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_smartsupp_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_smartsupp_integration': $('input[name=enable_smartsupp_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_smartsupp_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#smartsupp-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'smartsupp', }, },
				'preloader': { 'divs': { 0: 'enable_smartsupp_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#smartsupp-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_crisp_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_crisp_integration': $('input[name=enable_crisp_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_crisp_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#crisp-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'crisp', }, },
				'preloader': { 'divs': { 0: 'enable_crisp_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#crisp-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_intercom_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_intercom_integration': $('input[name=enable_intercom_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_intercom_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#intercom-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'intercom', }, },
				'preloader': { 'divs': { 0: 'enable_intercom_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#intercom-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_vk_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_vk_integration': $('input[name=enable_vk_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_vk_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#vk-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'vk', }, },
				'preloader': { 'divs': { 0: 'enable_vk_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#vk-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_zendesk_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_zendesk_integration': $('input[name=enable_zendesk_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_zendesk_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#zendesk-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'zendesk', }, },
				'preloader': { 'divs': { 0: 'enable_zendesk_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#zendesk-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_skype_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_skype_integration': $('input[name=enable_skype_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_skype_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#skype-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'skype', }, },
				'preloader': { 'divs': { 0: 'enable_skype_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#skype-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_zalo_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_zalo_integration': $('input[name=enable_zalo_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_zalo_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#zalo-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'zalo', }, },
				'preloader': { 'divs': { 0: 'enable_zalo_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#zalo-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_livehelper_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_livehelper_integration': $('input[name=enable_livehelper_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_livehelper_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#livehelper-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'livehelper', }, },
				'preloader': { 'divs': { 0: 'enable_livehelper_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#livehelper-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_livechat_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_livechat_integration': $('input[name=enable_livechat_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_livechat_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#livechat-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'livechat', }, },
				'preloader': { 'divs': { 0: 'enable_livechat_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#livechat-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_tidio_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_tidio_integration': $('input[name=enable_tidio_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_tidio_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#tidio-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'tidio', }, },
				'preloader': { 'divs': { 0: 'enable_tidio_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#tidio-integration-details').hide();
		}
	});

	$('input[type=radio][name=enable_livezilla_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_livezilla_integration': $('input[name=enable_livezilla_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_livezilla_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#livezilla-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'livezilla', }, },
				'preloader': { 'divs': { 0: 'enable_livezilla_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#livezilla-integration-details').hide();
		}
	});



	$('input[type=radio][name=enable_jivosite_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_jivosite_integration': $('input[name=enable_jivosite_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_jivosite_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#jivosite-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'jivosite', }, },
				'preloader': { 'divs': { 0: 'enable_jivosite_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#jivosite-integration-details').hide();
		}
	});


	$('input[type=radio][name=enable_zoho_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_zoho_integration': $('input[name=enable_zoho_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_zoho_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#zoho-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'zoho', }, },
				'preloader': { 'divs': { 0: 'enable_zoho_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#zoho-integration-details').hide();
		}
	});



	$('input[type=radio][name=enable_freshchat_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_freshchat_integration': $('input[name=enable_freshchat_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_freshchat_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#freshchat-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'freshchat', }, },
				'preloader': { 'divs': { 0: 'enable_freshchat_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#freshchat-integration-details').hide();
		}
	});



	$('input[type=radio][name=enable_phplive_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_phplive_integration': $('input[name=enable_phplive_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_phplive_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#phplive-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'phplive', }, },
				'preloader': { 'divs': { 0: 'enable_phplive_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#phplive-integration-details').hide();
		}
	});



	$('input[type=radio][name=enable_paldesk_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_paldesk_integration': $('input[name=enable_paldesk_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_paldesk_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#paldesk-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'paldesk', }, },
				'preloader': { 'divs': { 0: 'enable_paldesk_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#paldesk-integration-details').hide();
		}
	});



	$('input[type=radio][name=enable_hubspot_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_hubspot_integration': $('input[name=enable_hubspot_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_hubspot_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#hubspot-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'hubspot', }, },
				'preloader': { 'divs': { 0: 'enable_hubspot_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#hubspot-integration-details').hide();
		}
	});



	$('input[type=radio][name=enable_socialintents_integration]').on('change', function()
	{
		if ($('#tabs-integrations').is(':visible'))
		{
			var params = {
				'load': 'saveSettings',
				'divs': null,
				'params': { 'data': { 'enable_socialintents_integration': $('input[name=enable_socialintents_integration]:checked').val(), }, },
				'preloader': { 'divs': { 0: 'enable_socialintents_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });
		}

		if ($(this).val() == 'Y')
			$('#socialintents-integration-details').show();
		else
		{
			var params = {
				'load': 'removeMenuItemByIntegration',
				'divs': {
					0: 'menu_items_list',
				},
				'params': { 'data': { 'integration_name': 'socialintents', }, },
				'preloader': { 'divs': { 0: 'enable_socialintents_integration_ajax_load_span', }, 'type': 2, 'style': 3, }
			};
			lcp.ajaxController(params, function(result) { });

			$('#socialintents-integration-details').hide();
		}
	});



});
{/literal}
</script>