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
<div id="tabs-chatbox-design" class="">
		
		<div class="row">
			<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8 lcp border-right" id="settings_ajax_div">
				
				<div class="row lcp panel-head border-bottom">
					{lang s='Offline Configuration'}
				</div>

				
					<br>
					
					<div class="form-group">
						<label class="col-sm-3 control-label" style="line-height: 40px; vertical-align: middle;">{lang s='Name field offline:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							<div style="text-align: center;">{lang s='Display:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="name_field_offline" id="name_field_offline_y" value="Y">
					    		<label class="radioCheck" for="name_field_offline_y">{lang s='Yes'}</label>
					    		<input type="radio" name="name_field_offline" id="name_field_offline_n" value="N">
					    		<label class="radioCheck" for="name_field_offline_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
							<div class="pull-left" style="margin: 0px 10px;">
							<div style="text-align: center;">{lang s='Mandatory:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="name_field_offline_mandatory" id="name_field_offline_mandatory_y" value="Y">
					    		<label class="radioCheck" for="name_field_offline_mandatory_y">{lang s='Yes'}</label>
					    		<input type="radio" name="name_field_offline_mandatory" id="name_field_offline_mandatory_n" value="N">
					    		<label class="radioCheck" for="name_field_offline_mandatory_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-3 control-label" style="line-height: 40px; vertical-align: middle;">{lang s='Email field offline:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							<div style="text-align: center;">{lang s='Display:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="email_field_offline" id="email_field_offline_y" value="Y">
					    		<label class="radioCheck" for="email_field_offline_y">{lang s='Yes'}</label>
					    		<input type="radio" name="email_field_offline" id="email_field_offline_n" value="N">
					    		<label class="radioCheck" for="email_field_offline_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
							<div class="pull-left" style="margin: 0px 10px;">
							<div style="text-align: center;">{lang s='Mandatory:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="email_field_offline_mandatory" id="email_field_offline_mandatory_y" value="Y">
					    		<label class="radioCheck" for="email_field_offline_mandatory_y">{lang s='Yes'}</label>
					    		<input type="radio" name="email_field_offline_mandatory" id="email_field_offline_mandatory_n" value="N">
					    		<label class="radioCheck" for="email_field_offline_mandatory_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-3 control-label" style="line-height: 40px; vertical-align: middle;">{lang s='Phone field offline:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							<div style="text-align: center;">{lang s='Display:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="phone_field_offline" id="phone_field_offline_y" value="Y">
					    		<label class="radioCheck" for="phone_field_offline_y">{lang s='Yes'}</label>
					    		<input type="radio" name="phone_field_offline" id="phone_field_offline_n" value="N">
					    		<label class="radioCheck" for="phone_field_offline_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
							<div class="pull-left" style="margin: 0px 10px;">
							<div style="text-align: center;">{lang s='Mandatory:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="phone_field_offline_mandatory" id="phone_field_offline_mandatory_y" value="Y">
					    		<label class="radioCheck" for="phone_field_offline_mandatory_y">{lang s='Yes'}</label>
					    		<input type="radio" name="phone_field_offline_mandatory" id="phone_field_offline_mandatory_n" value="N">
					    		<label class="radioCheck" for="phone_field_offline_mandatory_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-3 control-label" style="line-height: 40px; vertical-align: middle;">{lang s='Department field offline:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							<div style="text-align: center;">{lang s='Display:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="department_field_offline" id="department_field_offline_y" value="Y">
					    		<label class="radioCheck" for="department_field_offline_y">{lang s='Yes'}</label>
					    		<input type="radio" name="department_field_offline" id="department_field_offline_n" value="N">
					    		<label class="radioCheck" for="department_field_offline_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
							<div class="pull-left" style="margin: 0px 10px;">
							<div style="text-align: center;">{lang s='Mandatory:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="department_field_offline_mandatory" id="department_field_offline_mandatory_y" value="Y">
					    		<label class="radioCheck" for="department_field_offline_mandatory_y">{lang s='Yes'}</label>
					    		<input type="radio" name="department_field_offline_mandatory" id="department_field_offline_mandatory_n" value="N">
					    		<label class="radioCheck" for="department_field_offline_mandatory_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-3 control-label" style="line-height: 40px; vertical-align: middle;">{lang s='Question field offline:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							<div style="text-align: center;">{lang s='Display:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="question_field_offline" id="question_field_offline_y" value="Y">
					    		<label class="radioCheck" for="question_field_offline_y">{lang s='Yes'}</label>
					    		<input type="radio" name="question_field_offline" id="question_field_offline_n" value="N">
					    		<label class="radioCheck" for="question_field_offline_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
							<div class="pull-left" style="margin: 0px 10px;">
							<div style="text-align: center;">{lang s='Mandatory:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="question_field_offline_mandatory" id="question_field_offline_mandatory_y" value="Y">
					    		<label class="radioCheck" for="question_field_offline_mandatory_y">{lang s='Yes'}</label>
					    		<input type="radio" name="question_field_offline_mandatory" id="question_field_offline_mandatory_n" value="N">
					    		<label class="radioCheck" for="question_field_offline_mandatory_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
						</div>
					</div>


					<br>
					<div class="row lcp panel-head border-bottom">
						{lang s='Online Configuration'}
					</div>
					<br>
					

					<div class="form-group">
						<label class="col-sm-3 control-label" style="line-height: 40px; vertical-align: middle;">{lang s='Name field online:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							<div style="text-align: center;">{lang s='Display:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="name_field_online" id="name_field_online_y" value="Y">
					    		<label class="radioCheck" for="name_field_online_y">{lang s='Yes'}</label>
					    		<input type="radio" name="name_field_online" id="name_field_online_n" value="N">
					    		<label class="radioCheck" for="name_field_online_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
							<div class="pull-left" style="margin: 0px 10px;">
							<div style="text-align: center;">{lang s='Mandatory:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="name_field_online_mandatory" id="name_field_online_mandatory_y" value="Y">
					    		<label class="radioCheck" for="name_field_online_mandatory_y">{lang s='Yes'}</label>
					    		<input type="radio" name="name_field_online_mandatory" id="name_field_online_mandatory_n" value="N">
					    		<label class="radioCheck" for="name_field_online_mandatory_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
						</div>
					</div>
					
					<div class="form-group">
						<label class="col-sm-3 control-label" style="line-height: 40px; vertical-align: middle;">{lang s='Email field online:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							<div style="text-align: center;">{lang s='Display:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="email_field_online" id="email_field_online_y" value="Y">
					    		<label class="radioCheck" for="email_field_online_y">{lang s='Yes'}</label>
					    		<input type="radio" name="email_field_online" id="email_field_online_n" value="N">
					    		<label class="radioCheck" for="email_field_online_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
							<div class="pull-left" style="margin: 0px 10px;">
							<div style="text-align: center;">{lang s='Mandatory:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="email_field_online_mandatory" id="email_field_online_mandatory_y" value="Y">
					    		<label class="radioCheck" for="email_field_online_mandatory_y">{lang s='Yes'}</label>
					    		<input type="radio" name="email_field_online_mandatory" id="email_field_online_mandatory_n" value="N">
					    		<label class="radioCheck" for="email_field_online_mandatory_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
						</div>
					</div>

					<div class="form-group">
						<label class="col-sm-3 control-label" style="line-height: 40px; vertical-align: middle;">{lang s='Phone field online:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							<div style="text-align: center;">{lang s='Display:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="phone_field_online" id="phone_field_online_y" value="Y">
					    		<label class="radioCheck" for="phone_field_online_y">{lang s='Yes'}</label>
					    		<input type="radio" name="phone_field_online" id="phone_field_online_n" value="N">
					    		<label class="radioCheck" for="phone_field_online_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
							<div class="pull-left" style="margin: 0px 10px;">
							<div style="text-align: center;">{lang s='Mandatory:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="phone_field_online_mandatory" id="phone_field_online_mandatory_y" value="Y">
					    		<label class="radioCheck" for="phone_field_online_mandatory_y">{lang s='Yes'}</label>
					    		<input type="radio" name="phone_field_online_mandatory" id="phone_field_online_mandatory_n" value="N">
					    		<label class="radioCheck" for="phone_field_online_mandatory_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
						</div>
					</div>

				
					<div class="form-group">
						<label class="col-sm-3 control-label" style="line-height: 40px; vertical-align: middle;">{lang s='Department field online:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							<div style="text-align: center;">{lang s='Display:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="department_field_online" id="department_field_online_y" value="Y">
					    		<label class="radioCheck" for="department_field_online_y">{lang s='Yes'}</label>
					    		<input type="radio" name="department_field_online" id="department_field_online_n" value="N">
					    		<label class="radioCheck" for="department_field_online_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
							<div class="pull-left" style="margin: 0px 10px;">
							<div style="text-align: center;">{lang s='Mandatory:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="department_field_online_mandatory" id="department_field_online_mandatory_y" value="Y">
					    		<label class="radioCheck" for="department_field_online_mandatory_y">{lang s='Yes'}</label>
					    		<input type="radio" name="department_field_online_mandatory" id="department_field_online_mandatory_n" value="N">
					    		<label class="radioCheck" for="department_field_online_mandatory_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
						</div>
					</div>

				
					<div class="form-group">
						<label class="col-sm-3 control-label" style="line-height: 40px; vertical-align: middle;">{lang s='Question field online:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							<div style="text-align: center;">{lang s='Display:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="question_field_online" id="question_field_online_y" value="Y">
					    		<label class="radioCheck" for="question_field_online_y">{lang s='Yes'}</label>
					    		<input type="radio" name="question_field_online" id="question_field_online_n" value="N">
					    		<label class="radioCheck" for="question_field_online_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
							<div class="pull-left" style="margin: 0px 10px;">
							<div style="text-align: center;">{lang s='Mandatory:'}</div>
							<span class="switch prestashop-switch fixed-width-lg">
								<input type="radio" name="question_field_online_mandatory" id="question_field_online_mandatory_y" value="Y">
					    		<label class="radioCheck" for="question_field_online_mandatory_y">{lang s='Yes'}</label>
					    		<input type="radio" name="question_field_online_mandatory" id="question_field_online_mandatory_n" value="N">
					    		<label class="radioCheck" for="question_field_online_mandatory_n">{lang s='No'}</label>
					    		<a class="slide-button btn"></a>
							</span>
							</div>
						</div>
					</div>

					<hr>
					
<!--
					<div class="form-group">
						<label for="chat_type" class="col-sm-3 control-label">{lang s='Chat type frontend:'}</label>
						<div class="col-sm-9">
							<span class="switch prestashop-switch fixed-width-lg">
					    		<input type="radio" name="chat_type" id="chat_type_slide" value="Slide">
					    		<label class="radioCheck" for="chat_type_slide">{lang s='Slide'}</label>
					    		<input type="radio" name="chat_type" id="chat_type_popup" value="Popup">
					    		<label class="radioCheck" for="chat_type_popup">{lang s='Popup'}</label>
								<a class="slide-button btn"></a>
					    	</span>
					    	<p class="help-block">{lang s='If you choose the "Slide" chat type, the chat box is fixed (follows scroll) and is located in the bottom of the screen. If you select "Popup" chat type you can customize a button which you can click to open the chat window. You can place the button everywhere on the site.'}</p>
					    </div>
					</div>
-->
									

				

					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Display shop name & info in frontend:'}</label>
						<div class="col-sm-9">
							<span class="switch prestashop-switch fixed-width-lg">
					    		<input type="radio" name="display_shop_info_in_frontend" id="display_shop_info_in_frontend_y" value="Y">
					    		<label class="radioCheck" for="display_shop_info_in_frontend_y">{lang s='Yes'}</label>
					    		<input type="radio" name="display_shop_info_in_frontend" id="display_shop_info_in_frontend_n" value="N">
					    		<label class="radioCheck" for="display_shop_info_in_frontend_n">{lang s='No'}</label>
								<a class="slide-button btn"></a>
					    	</span>
					    </div>
					</div>
					
					<!-- <div class="form-group">
						<label for="shop_name" class="col-sm-3 control-label">{lang s='Shop name & info:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-xxl lcp formfield" name="shop_name" id="shop_name" placeholder="Your shop name">
							<p class="help-block pull-left">{lang s='You can insert HTML tags here like:'} &lt;b&gt;, &lt;br&gt;, &lt;i&gt;, etc...</p>
						</div>
					</div> -->
					
					
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Shop name & info:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							{foreach from=$languages key=key item=value}
								<input type="text" class="form-control fixed-width-xxl lcp formfield" name="shop_name_{$value.iso_code|escape:'quotes':'UTF-8'}" id="shop_name_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
							{/foreach}
							</div>
							<div class="pull-left" style="margin: 0px 5px;">
							<select name="shop_name_languages" id="shop_name_languages" class="form-control lcp formfield">
								{foreach from=$languages key=key item=value}
									<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
							<span id="shop_name_languages_ajax_load_span" style="margin: 0px 5px;"></span>
							</div>
							<br><br><br>
							<p class="help-block pull-left">{lang s='You can insert HTML tags here like:'} &lt;b&gt;, &lt;br&gt;, &lt;i&gt;, etc...</p>
						</div>
					</div>
					
					
					
					
					<div class="form-group">
						<label for="shop_avatar" class="col-sm-3 control-label">{lang s='Shop avatar:'}</label>
						<div class="col-sm-9">
							<img id="shop_avatar_img" src="{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/sample-40x40.png"><br><br>
							<select name="shop_avatar_select" id="shop_avatar_select" class="form-control fixed-width-md lcp formfield">
							<option value="none">{lang s='--no image--'}</option>
								{foreach from=$avatars key=key item=value}
									<option value="{$value|escape:'quotes':'UTF-8'}">{$value|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
							{lang s='OR'}
							<br>
							<input type="file" id="shop_avatar_upload" name="shop_avatar_upload" />
							<br><br>
							<p class="help-block pull-left">{lang s='You can checkout sample avatars we setup for you at this folder:'}<br>{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/</p>
						</div>
					</div>
					
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Display avatar on top of chatbox:'}</label>
						<div class="col-sm-9">
							<span class="switch prestashop-switch fixed-width-lg">
					    		<input type="radio" name="display_avatar_on_top_of_chatbox" id="display_avatar_on_top_of_chatbox_y" value="Y">
					    		<label class="radioCheck" for="display_avatar_on_top_of_chatbox_y">{lang s='Yes'}</label>
					    		<input type="radio" name="display_avatar_on_top_of_chatbox" id="display_avatar_on_top_of_chatbox_n" value="N">
					    		<label class="radioCheck" for="display_avatar_on_top_of_chatbox_n">{lang s='No'}</label>
								<a class="slide-button btn"></a>
					    	</span>
					    </div>
					</div>
					
					<div class="form-group">
						<label for="avatar_image_type_frontend" class="col-sm-3 control-label">{lang s='Avatar image type front-end'}</label>
						<div class="col-sm-9">
							<select name="avatar_image_type_frontend" id="avatar_image_type_frontend" class="form-control fixed-width-md lcp formfield">
								<option value="rounded">{lang s='Rounded'}</option>
								<option value="square">{lang s='Square'}</option>
							</select>
						</div>
					</div>

					<!--
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Allow customer to upload his contact in middle of chatting:'}</label>
						<div class="col-sm-9">
							<span class="switch prestashop-switch fixed-width-lg">
					    		<input type="radio" name="allow_customer_to_update_his_contact" id="allow_customer_to_update_his_contact_y" value="Y">
					    		<label class="radioCheck" for="allow_customer_to_update_his_contact_y">{lang s='Yes'}</label>
					    		<input type="radio" name="allow_customer_to_update_his_contact" id="allow_customer_to_update_his_contact_n" value="N">
					    		<label class="radioCheck" for="allow_customer_to_update_his_contact_n">{lang s='No'}</label>
								<a class="slide-button btn"></a>
					    	</span>
					    </div>
					</div>
					-->
					
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Allow customer to close the chat box:'}</label>
						<div class="col-sm-9">
							<span class="switch prestashop-switch fixed-width-lg">
					    		<input type="radio" name="allow_customer_to_close_the_chatbox" id="allow_customer_to_close_the_chatbox_y" value="Y">
					    		<label class="radioCheck" for="allow_customer_to_close_the_chatbox_y">{lang s='Yes'}</label>
					    		<input type="radio" name="allow_customer_to_close_the_chatbox" id="allow_customer_to_close_the_chatbox_n" value="N">
					    		<label class="radioCheck" for="allow_customer_to_close_the_chatbox_n">{lang s='No'}</label>
								<a class="slide-button btn"></a>
					    	</span>
					    </div>
					</div>
					<!--
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Allow customer minimize / maximize the chat box:'}</label>
						<div class="col-sm-9">
							<span class="switch prestashop-switch fixed-width-lg">
					    		<input type="radio" name="allow_customer_to_minimize_maximize_the_chatbox" id="allow_customer_to_minimize_maximize_the_chatbox_y" value="Y">
					    		<label class="radioCheck" for="allow_customer_to_minimize_maximize_the_chatbox_y">{lang s='Yes'}</label>
					    		<input type="radio" name="allow_customer_to_minimize_maximize_the_chatbox" id="allow_customer_to_minimize_maximize_the_chatbox_n" value="N">
					    		<label class="radioCheck" for="allow_customer_to_minimize_maximize_the_chatbox_n">{lang s='No'}</label>
								<a class="slide-button btn"></a>
					    	</span>
					    </div>
					</div>
					-->

					<br>
	
					<div class="row lcp panel-head border-bottom">
						{lang s='Theme settings'}
					</div>
					<br>
					
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Width:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="chat_width" id="chat_width" placeholder="300">&nbsp;px
						</div>
					</div>

					<div class="form-group" id="chat_height_form_group">
						<label class="col-sm-3 control-label">{lang s='Height (when chatting):'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="chat_height" id="chat_height" placeholder="380">&nbsp;px
						</div>
					</div>
					
					<div class="form-group" id="corners_radius_tr">
						<label class="col-sm-3 control-label">{lang s='Corners Radius:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="corners_radius" id="corners_radius" placeholder="5">&nbsp;px
						</div>
					</div>

					<div class="form-group" id="chat_box_border_tr">
						<label class="col-sm-3 control-label">{lang s='Chat Box Border:'}</label>
						<div class="col-sm-9">
							<span class="switch prestashop-switch fixed-width-lg">
					    		<input type="radio" name="chat_box_border" id="chat_box_border_y" value="Y">
					    		<label class="radioCheck" for="chat_box_border_y">{lang s='Yes'}</label>
					    		<input type="radio" name="chat_box_border" id="chat_box_border_n" value="N">
					    		<label class="radioCheck" for="chat_box_border_n">{lang s='No'}</label>
								<a class="slide-button btn"></a>
					    	</span>
					    </div>
					</div>
					
					<div class="form-group" id="chat_box_border_width_tr">
						<label class="col-sm-3 control-label">{lang s='Chat Box Border Width:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-xs pull-left lcp formfield" name="chat_box_border_width" id="chat_box_border_width" placeholder="1">&nbsp;px
						</div>
					</div>
					
					<div class="form-group">
						<label for="chat_box_background_image" class="col-sm-3 control-label">{lang s='Chat Box Background Image:'}</label>
						<div class="col-sm-9">
							<select name="chat_box_background_image" id="chat_box_background_image" class="form-control fixed-width-md lcp formfield">
								<option value="none">{lang s='--no image--'}</option>
								{foreach from=$chatbox_background_images key=key item=value}
									<option value="{$value|escape:'quotes':'UTF-8'}">{$value|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
							<p class="help-block pull-left">{lang s='You can add your own backgrounds by copying them in this folder:'}<br>{$module_path|escape:'quotes':'UTF-8'}views/img/backgrounds/</p>
						</div>
					</div>

					<div class="form-group" id="chat_box_border_color_tr">
						<label class="col-sm-3 control-label">{lang s='Chat Box Border Color:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="chat_box_border_color" id="chat_box_border_color" placeholder="cccccc">
						</div>
					</div>

					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Chat Box Background:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="chat_box_background" id="chat_box_background" placeholder="ffffff">
						</div>
					</div>

					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Chat Box Foreground:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="chat_box_foreground" id="chat_box_foreground" placeholder="222222">
						</div>
					</div>

					<div class="form-group" id="chat_bubble_staff_background_form_group">
						<label class="col-sm-3 control-label">{lang s='Chat Bubble Staff Background (when chatting):'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="chat_bubble_staff_background" id="chat_bubble_staff_background" placeholder="cccbd1">
						</div>
					</div>
					
					<div class="form-group" id="chat_bubble_staff_foreground_form_group">
						<label class="col-sm-3 control-label">{lang s='Chat Bubble Staff Foreground (when chatting):'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="chat_bubble_staff_foreground" id="chat_bubble_staff_foreground" placeholder="222222">
						</div>
					</div>
					
						
					<div class="form-group" id="chat_bubble_client_background_form_group">
						<label class="col-sm-3 control-label">{lang s='Chat Bubble Client Background (when chatting):'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="chat_bubble_client_background" id="chat_bubble_client_background" placeholder="e0e3e7">
						</div>
					</div>
					
					<div class="form-group" id="chat_bubble_client_foreground_form_group">
						<label class="col-sm-3 control-label">{lang s='Chat Bubble Client Foreground (when chatting):'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="chat_bubble_client_foreground" id="chat_bubble_client_foreground" placeholder="222222">
						</div>
					</div>

					<div class="form-group" id="header_offline_background_form_group">
						<label class="col-sm-3 control-label">{lang s='Header offline background:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="header_offline_background" id="header_offline_background" placeholder="bf3723">
							<div class="pull-left" style="cursor: hand; cursor: pointer;" id="header_offline_background_transparent_div">&nbsp;<input type="checkbox" name="header_offline_background_transparent" id="header_offline_background_transparent" value="Y">&nbsp;{lang s='transparent'}</div>
						</div>
					</div>

					<div class="form-group" id="header_online_background_form_group">
						<label class="col-sm-3 control-label">{lang s='Header online background:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="header_online_background" id="header_online_background" placeholder="3a99d1">
							<div class="pull-left" style="cursor: hand; cursor: pointer;" id="header_online_background_transparent_div">&nbsp;<input type="checkbox" name="header_online_background_transparent" id="header_online_background_transparent" value="Y">&nbsp;{lang s='transparent'}</div>
						</div>
					</div>

					<div class="form-group" id="header_offline_foreground_form_group">
						<label class="col-sm-3 control-label">{lang s='Header offline foreground:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="header_offline_foreground" id="header_offline_foreground" placeholder="ffffff">
						</div>
					</div>

					<div class="form-group" id="header_online_foreground_form_group">
						<label class="col-sm-3 control-label">{lang s='Header online foreground:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="header_online_foreground" id="header_online_foreground" placeholder="ffffff">
						</div>
					</div>
					
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Subheader background:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="subheader_background" id="subheader_background" placeholder="dfe2e6">
							<div class="pull-left" style="cursor: hand; cursor: pointer;" id="subheader_background_transparent_div">&nbsp;<input type="checkbox" name="subheader_background_transparent" id="subheader_background_transparent" value="Y">&nbsp;{lang s='transparent'}</div>
						</div>
					</div>
					
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Subheader foreground:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="subheader_foreground" id="subheader_foreground" placeholder="3A99D1">
						</div>
					</div>
					
					<div class="form-group" id="textfields_background_form_group">
						<label class="col-sm-3 control-label">{lang s='Textfields background:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="textfields_background" id="textfields_background" placeholder="FFFFFF">
						</div>
					</div>
					
					<div class="form-group" id="textfields_foreground_form_group">
						<label class="col-sm-3 control-label">{lang s='Textfields foreground:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="textfields_foreground" id="textfields_foreground" placeholder="565656">
						</div>
					</div>
					
					

					<div class="form-group" id="submit_button_background_form_group">
						<label class="col-sm-3 control-label">{lang s='Submit / send button background:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="submit_button_background" id="submit_button_background" placeholder="3a99d1">
						</div>
					</div>

					<div class="form-group" id="submit_button_foreground_form_group">
						<label class="col-sm-3 control-label">{lang s='Submit / send button foreground:'}</label>
						<div class="col-sm-9">
							<input type="text" class="form-control fixed-width-sm lcp color formfield" name="submit_button_foreground" id="submit_button_foreground" placeholder="ffffff">
						</div>
					</div>

					
					<br>
					<div class="row lcp panel-head border-bottom">
						{lang s='Messages settings'}
					</div>
					<br>
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Button label when chatting:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							{foreach from=$languages key=key item=value}
								<input type="text" class="form-control fixed-width-xxl lcp formfield" name="button_label_when_chatting_{$value.iso_code|escape:'quotes':'UTF-8'}" id="button_label_when_chatting_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
							{/foreach}
							</div>
							<div class="pull-left" style="margin: 0px 5px;">
							<select name="button_label_when_chatting_languages" id="button_label_when_chatting_languages" class="form-control lcp formfield">
								{foreach from=$languages key=key item=value}
									<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
							<span id="button_label_when_chatting_languages_ajax_load_span" style="margin: 0px 5px;"></span>
							</div>
						</div>
					</div>
					
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Button label when offline:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							{foreach from=$languages key=key item=value}
								<input type="text" class="form-control fixed-width-xxl lcp formfield" name="button_label_when_offline_{$value.iso_code|escape:'quotes':'UTF-8'}" id="button_label_when_offline_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
							{/foreach}
							</div>
							<div class="pull-left" style="margin: 0px 5px;">
							<select name="button_label_when_offline_languages" id="button_label_when_offline_languages" class="form-control lcp formfield">
								{foreach from=$languages key=key item=value}
									<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
							<span id="button_label_when_offline_languages_ajax_load_span" style="margin: 0px 5px;"></span>
							</div>
						</div>
					</div>
					
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Button label when online:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							{foreach from=$languages key=key item=value}
								<input type="text" class="form-control fixed-width-xxl lcp formfield" name="button_label_when_online_{$value.iso_code|escape:'quotes':'UTF-8'}" id="button_label_when_online_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
							{/foreach}
							</div>
							<div class="pull-left" style="margin: 0px 5px;">
							<select name="button_label_when_online_languages" id="button_label_when_online_languages" class="form-control lcp formfield">
								{foreach from=$languages key=key item=value}
									<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
							<span id="button_label_when_online_languages_ajax_load_span" style="margin: 0px 5px;"></span>
							</div>
						</div>
					</div>
					
					
					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Offline header message:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							{foreach from=$languages key=key item=value}
								<input type="text" class="form-control fixed-width-xxl lcp formfield" name="offline_header_{$value.iso_code|escape:'quotes':'UTF-8'}" id="offline_header_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
							{/foreach}
							</div>
							<div class="pull-left" style="margin: 0px 5px;">
							<select name="offline_header_languages" id="offline_header_languages" class="form-control lcp formfield">
								{foreach from=$languages key=key item=value}
									<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
							<span id="offline_header_languages_ajax_load_span" style="margin: 0px 5px;"></span>
							</div>
						</div>
					</div>

					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Online header message:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							{foreach from=$languages key=key item=value}
								<input type="text" class="form-control fixed-width-xxl lcp formfield" name="online_header_{$value.iso_code|escape:'quotes':'UTF-8'}" id="online_header_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}" value="">
							{/foreach}
							</div>
							<div class="pull-left" style="margin: 0px 5px;">
							<select name="online_header_languages" id="online_header_languages" class="form-control lcp formfield">
								{foreach from=$languages key=key item=value}
									<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
							<span id="online_header_languages_ajax_load_span" style="margin: 0px 5px;"></span>
							</div>
						</div>
					</div>

					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Offline welcome message:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							{foreach from=$languages key=key item=value}
								<textarea class="form-control fixed-width-xxl lcp formfield" rows="3" name="offline_welcome_message_{$value.iso_code|escape:'quotes':'UTF-8'}" id="offline_welcome_message_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}"></textarea>
							{/foreach}
							</div>
							<div class="pull-left" style="margin: 0px 5px;">
							<select name="offline_welcome_message_languages" id="offline_welcome_message_languages" class="form-control lcp formfield">
								{foreach from=$languages key=key item=value}
									<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
							<span id="offline_welcome_message_languages_ajax_load_span" style="margin: 0px 5px;"></span>
							</div>
						</div>
					</div>

					<div class="form-group" id="">
						<label class="col-sm-3 control-label">{lang s='Online welcome message:'}</label>
						<div class="col-sm-9">
							<div class="pull-left">
							{foreach from=$languages key=key item=value}
								<textarea class="form-control fixed-width-xxl lcp formfield" rows="3" name="online_welcome_message_{$value.iso_code|escape:'quotes':'UTF-8'}" id="online_welcome_message_{$value.iso_code|escape:'quotes':'UTF-8'}" style="{if $value.id_lang != '1'}display: none;{/if}"></textarea>
							{/foreach}
							</div>
							<div class="pull-left" style="margin: 0px 5px;">
							<select name="online_welcome_message_languages" id="online_welcome_message_languages" class="form-control lcp formfield">
								{foreach from=$languages key=key item=value}
									<option value="{$value.id_lang|escape:'quotes':'UTF-8'}">{$value.iso_code|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
							<span id="online_welcome_message_languages_ajax_load_span" style="margin: 0px 5px;"></span>
							</div>
						</div>
					</div>

					<hr>

					<div class="row">
					<div class="col-sm-6 col-sm-offset-3">
						<a href="javascript:{}" name="save_chatbox_settings" id="save_chatbox_settings" class="lcp button" style="display: inline-block;" title="Save above settings"><span class="icon-save fa fa-save fa-3x"></span><br>{lang s='Save above settings'}</a><span id="save_chatbox_settings_ajax_load_span" style="margin: 0px 5px;"></span>
					</div>
					</div>
				
					<br>
			
				

			</div>

			<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
				{include file="$module_templates_back_dir/section.preview.tpl"}
			</div>
			
		</div>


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

	$('input[type=radio][name=name_field_offline]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('input[name=name_field_offline_mandatory]').prop('disabled', false);
			$("#preview_offline_name_field").show();
			$("#popup_preview_offline_name_field").show();
		}
		else
		{
			$('input[name=name_field_offline_mandatory]').prop('disabled', true).val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
			$("#preview_offline_name_field").hide();
			$("#popup_preview_offline_name_field").hide();
		}
	});
	
	$('input[name=name_field_offline_mandatory]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			lcp_placeholder = '*' + $('#preview_offline_name_field input[type=text]').attr('placeholder');
			$('#preview_offline_name_field input[type=text], #popup_preview_offline_name_field input[type=text]').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#preview_offline_name_field input[type=text]').attr('placeholder').replace('*', '');
			$('#preview_offline_name_field input[type=text], #popup_preview_offline_name_field input[type=text]').attr('placeholder', lcp_placeholder );
		}
	});
	
	$('input[type=radio][name=name_field_online]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('input[name=name_field_online_mandatory]').prop('disabled', false);
			$("#preview_online_name_field").show();
			$("#popup_preview_online_name_field").show();
		}
		else
		{
			$('input[name=name_field_online_mandatory]').prop('disabled', true).val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
			$("#preview_online_name_field").hide();
			$("#popup_preview_online_name_field").hide();
		}
	});
	
	$('input[name=name_field_online_mandatory]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			lcp_placeholder = '*' + $('#preview_online_name_field input[type=text]').attr('placeholder');
			$('#preview_online_name_field input[type=text], #popup_preview_online_name_field input[type=text]').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#preview_online_name_field input[type=text]').attr('placeholder').replace('*', '');
			$('#preview_online_name_field input[type=text], #popup_preview_online_name_field input[type=text]').attr('placeholder', lcp_placeholder );
		}
	});

	$('input[type=radio][name=email_field_offline]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('input[name=email_field_offline_mandatory]').prop('disabled', false);
			$("#preview_offline_email_field").show();
			$("#popup_preview_offline_email_field").show();
		}
		else
		{
			$('input[name=email_field_offline_mandatory]').prop('disabled', true).val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
			$("#preview_offline_email_field").hide();
			$("#popup_preview_offline_email_field").hide();
		}
	});
	
	$('input[name=email_field_offline_mandatory]').on('change', function()
	{
		//console.log($(this).val());
		if ($(this).val() == 'Y')
		{
			lcp_placeholder = '*' + $('#preview_offline_email_field input[type=text]').attr('placeholder');
			$('#preview_offline_email_field input[type=text], #popup_preview_offline_email_field input[type=text]').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#preview_offline_email_field input[type=text]').attr('placeholder').replace('*', '');
			$('#preview_offline_email_field input[type=text], #popup_preview_offline_email_field input[type=text]').attr('placeholder', lcp_placeholder );
		}
	});
	
	$('input[type=radio][name=email_field_online]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('input[name=email_field_online_mandatory]').prop('disabled', false);
			$("#preview_online_email_field").show();
			$("#popup_preview_online_email_field").show();
		}
		else
		{
			$('input[name=email_field_online_mandatory]').prop('disabled', true).val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
			$("#preview_online_email_field").hide();
			$("#popup_preview_online_email_field").hide();
		}
	});
	
	$('input[name=email_field_online_mandatory]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			lcp_placeholder = '*' + $('#preview_online_email_field input[type=text]').attr('placeholder');
			$('#preview_online_email_field input[type=text], #popup_preview_online_email_field input[type=text]').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#preview_online_email_field input[type=text]').attr('placeholder').replace('*', '');
			$('#preview_online_email_field input[type=text], #popup_preview_online_email_field input[type=text]').attr('placeholder', lcp_placeholder );
		}
	});
	
	$('input[type=radio][name=phone_field_offline]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('input[name=phone_field_offline_mandatory]').prop('disabled', false);
			$("#preview_offline_phone_field").show();
			$("#popup_preview_offline_phone_field").show();
		}
		else
		{
			$('input[name=phone_field_offline_mandatory]').prop('disabled', true).val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
			$("#preview_offline_phone_field").hide();
			$("#popup_preview_offline_phone_field").hide();
		}
	});
	
	$('input[name=phone_field_offline_mandatory]').on('change', function()
	{
		//console.log($(this).val());
		if ($(this).val() == 'Y')
		{
			lcp_placeholder = '*' + $('#preview_offline_phone_field input[type=text]').attr('placeholder');
			$('#preview_offline_phone_field input[type=text], #popup_preview_offline_phone_field input[type=text]').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#preview_offline_phone_field input[type=text]').attr('placeholder').replace('*', '');
			$('#preview_offline_phone_field input[type=text], #popup_preview_offline_phone_field input[type=text]').attr('placeholder', lcp_placeholder );
		}
	});
	
	$('input[type=radio][name=phone_field_online]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('input[name=phone_field_online_mandatory]').prop('disabled', false);
			$("#preview_online_phone_field").show();
			$("#popup_preview_online_phone_field").show();
		}
		else
		{
			$('input[name=phone_field_online_mandatory]').prop('disabled', true).val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
			$("#preview_online_phone_field").hide();
			$("#popup_preview_online_phone_field").hide();
		}
	});
	
	$('input[name=phone_field_online_mandatory]').on('change', function()
	{
		//console.log($(this).val());
		if ($(this).val() == 'Y')
		{
			lcp_placeholder = '*' + $('#preview_online_phone_field input[type=text]').attr('placeholder');
			$('#preview_online_phone_field input[type=text], #popup_preview_online_phone_field input[type=text]').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#preview_online_phone_field input[type=text]').attr('placeholder').replace('*', '');
			$('#preview_online_phone_field input[type=text], #popup_preview_online_phone_field input[type=text]').attr('placeholder', lcp_placeholder );
		}
	});
	
	$('input[type=radio][name=department_field_offline]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('input[name=department_field_offline_mandatory]').prop('disabled', false);
			$("#preview_offline_department_field").show();
			$("#popup_preview_offline_department_field").show();
		}
		else
		{
			$('input[name=department_field_offline_mandatory]').prop('disabled', true).val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
			$("#preview_offline_department_field").hide();
			$("#popup_preview_offline_department_field").hide();
		}
	});
	
	$('input[name=department_field_offline_mandatory]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			lcp_placeholder = '*' + $('#preview_offline_department_field select option:selected').text();
			$('#preview_offline_department_field select option:selected, #popup_preview_offline_department_field select option:selected').text(lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#preview_offline_department_field select option:selected').text().replace('*', '');
			$('#preview_offline_department_field select option:selected, #popup_preview_offline_department_field select option:selected').text(lcp_placeholder);
		}
	});
	
	$('input[type=radio][name=department_field_online]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('input[name=department_field_online_mandatory]').prop('disabled', false);
			$("#preview_online_department_field").show();
			$("#popup_preview_online_department_field").show();
		}
		else
		{
			$('input[name=department_field_online_mandatory]').prop('disabled', true).val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
			$("#preview_online_department_field").hide();
			$("#popup_preview_online_department_field").hide();
		}
	});
	
	$('input[name=department_field_online_mandatory]').on('change', function()
	{
		//console.log($(this).val());
		if ($(this).val() == 'Y')
		{
			lcp_placeholder = '*' + $('#preview_online_department_field select option:selected').text();
			$('#preview_online_department_field select option:selected, #popup_preview_online_department_field select option:selected').text(lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#preview_online_department_field select option:selected').text().replace('*', '');
			$('#preview_online_department_field select option:selected, #popup_preview_online_department_field select option:selected').text(lcp_placeholder);
		}
	});
	
	$('input[type=radio][name=question_field_offline]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('input[name=question_field_offline_mandatory]').prop('disabled', false);
			$("#preview_offline_question_field").show();
			$("#popup_preview_offline_question_field").show();
		}
		else
		{
			$('input[name=question_field_offline_mandatory]').prop('disabled', true).val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
			$("#preview_offline_question_field").hide();
			$("#popup_preview_offline_question_field").hide();
		}
	});
	
	$('input[name=question_field_offline_mandatory]').on('change', function()
	{
		//console.log($(this).val());
		if ($(this).val() == 'Y')
		{
			lcp_placeholder = '*' + $('#preview_offline_question_field textarea').attr('placeholder');
			$('#preview_offline_question_field textarea, #popup_preview_offline_question_field textarea').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#preview_offline_question_field textarea').attr('placeholder').replace('*', '');
			$('#preview_offline_question_field textarea, #popup_preview_offline_question_field textarea').attr('placeholder', lcp_placeholder );
		}
	});
	
	$('input[type=radio][name=question_field_online]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('input[name=question_field_online_mandatory]').prop('disabled', false);
			$("#preview_online_question_field").show();
			$("#popup_preview_online_question_field").show();
		}
		else
		{
			$('input[name=question_field_online_mandatory]').prop('disabled', true).val(['N']).filter('[value=N]').prop('checked', true).trigger('change');
			$("#preview_online_question_field").hide();
			$("#popup_preview_online_question_field").hide();
		}
	});
	
	$('input[name=question_field_online_mandatory]').on('change', function()
	{
		//console.log($(this).val());
		if ($(this).val() == 'Y')
		{
			lcp_placeholder = '*' + $('#preview_online_question_field textarea').attr('placeholder');
			$('#preview_online_question_field textarea, #popup_preview_online_question_field textarea').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#preview_online_question_field textarea').attr('placeholder').replace('*', '');
			$('#preview_online_question_field textarea, #popup_preview_online_question_field textarea').attr('placeholder', lcp_placeholder );
		}
	});
	
	$('input[type=radio][name=chat_type]').on('change', function()
	{
		if ($(this).val() == 'Popup')
		{
			$("#preview_slide").hide();
			$("#preview_popup").show();
		}
		else
		{
			$("#preview_slide").show();
			$("#preview_popup").hide();
		}
	});
	
	
	$('input[type=radio][name=display_shop_info_in_frontend]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$("#preview_offline_subheader_text").show();
			$("#preview_online_subheader_text").show();
			$("#popup_preview_offline_subheader_text").show();
			$("#popup_preview_online_subheader_text").show();
			$("#preview_chatting_subheader_text").show();

			$('#preview_offline_subheader_shopinfo, #preview_online_subheader_shopinfo, #preview_chatting_subheader_shopinfo').show();
		}
		else
		{
			$("#preview_offline_subheader_text").hide();
			$("#preview_online_subheader_text").hide();
			$("#popup_preview_offline_subheader_text").hide();
			$("#popup_preview_online_subheader_text").hide();
			$("#preview_chatting_subheader_text").hide();

			if($('input[type=radio][name=display_avatar_on_top_of_chatbox]:checked').val() == 'N')
				$('#preview_offline_subheader_shopinfo, #preview_online_subheader_shopinfo, #preview_chatting_subheader_shopinfo').hide();
		}
	});
	
	$('input[id^="shop_name"]').on('keyup change', function()
	{
		$("#preview_offline_subheader_text").html($(this).val());
		$("#preview_online_subheader_text").html($(this).val());
		$("#popup_preview_offline_subheader_text").html($(this).val());
		$("#popup_preview_online_subheader_text").html($(this).val());
		$("#preview_chatting_subheader_text").html($(this).val());
	});
	
	$('input[type=radio][name=display_avatar_on_top_of_chatbox]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$("#preview_offline_subheader_logo").show();
			$("#preview_online_subheader_logo").show();
			$("#popup_preview_offline_subheader_logo").show();
			$("#popup_preview_online_subheader_logo").show();
			$("#preview_chatting_subheader_logo").show();

			$("#preview_offline_chat_header_table div:first-child, #popup_preview_offline_chat_header_table div:first-child").css('margin-left', '70px');
			$("#preview_online_chat_header_table div:first-child, #popup_preview_online_chat_header_table div:first-child").css('margin-left', '70px');
			$("#preview_chatting_chat_header_table div:first-child").css('margin-left', '70px');
		
			$('#preview_offline_subheader_shopinfo, #preview_online_subheader_shopinfo, #preview_chatting_subheader_shopinfo').show();
		}
		else
		{
			$("#preview_offline_subheader_logo").hide();
			$("#preview_online_subheader_logo").hide();
			$("#popup_preview_offline_subheader_logo").hide();
			$("#popup_preview_online_subheader_logo").hide();
			$("#preview_chatting_subheader_logo").hide();

			$("#preview_offline_chat_header_table div:first-child, #popup_preview_offline_chat_header_table div:first-child").css('margin-left', '5px');
			$("#preview_online_chat_header_table div:first-child, #popup_preview_online_chat_header_table div:first-child").css('margin-left', '5px');
			$("#preview_chatting_chat_header_table div:first-child").css('margin-left', '5px');

			if($('input[type=radio][name=display_shop_info_in_frontend]:checked').val() == 'N')
				$('#preview_offline_subheader_shopinfo, #preview_online_subheader_shopinfo, #preview_chatting_subheader_shopinfo').hide();
			
		}
	});
	
	$(document).on('change', "#avatar_image_type_frontend", function()
	{
		if ($(this).val() == 'rounded')
		{
			$("#preview_offline_subheader_logo_img").css('border-radius', '50%');
			$("#preview_online_subheader_logo_img").css('border-radius', '50%');
			$("#popup_preview_offline_subheader_logo_img").css('border-radius', '50%');
			$("#popup_preview_online_subheader_logo_img").css('border-radius', '50%');
			$("#preview_chatting_subheader_logo_img").css('border-radius', '50%');
		} 
		else
		{
			$("#preview_offline_subheader_logo_img").css('border-radius', '0%');
			$("#preview_online_subheader_logo_img").css('border-radius', '0%');
			$("#popup_preview_offline_subheader_logo_img").css('border-radius', '0%');
			$("#popup_preview_online_subheader_logo_img").css('border-radius', '0%');
			$("#preview_chatting_subheader_logo_img").css('border-radius', '0%');
		}
	});
	
	$('input[type=radio][name=allow_customer_to_update_his_contact]').on('change', function()
	{
	//TODO: nu este facut
	});
	
	$('input[type=radio][name=allow_customer_to_close_the_chatbox]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$("#preview_offline_chat_header_table div:nth-child(3), #popup_preview_offline_chat_header_table div:nth-child(3)").show();
			$("#preview_online_chat_header_table div:nth-child(3), #popup_preview_online_chat_header_table div:nth-child(3)").show();
			$("#preview_chatting_chat_header_table div:nth-child(3)").show();
		}
		else
		{
			$("#preview_offline_chat_header_table div:nth-child(3), #popup_preview_offline_chat_header_table div:nth-child(3)").hide();
			$("#preview_online_chat_header_table div:nth-child(3), #popup_preview_online_chat_header_table div:nth-child(3)").hide();
			$("#preview_chatting_chat_header_table div:nth-child(3)").hide();
		}
	});
	
	$('input[type=radio][name=allow_customer_to_minimize_maximize_the_chatbox]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$("#preview_offline_chat_header_table div:nth-child(4), #popup_preview_offline_chat_header_table div:nth-child(4)").show();
			$("#preview_online_chat_header_table div:nth-child(4), #popup_preview_online_chat_header_table div:nth-child(4)").show();
			$("#preview_chatting_chat_header_table div:nth-child(4)").show();
		}
		else
		{
			$("#preview_offline_chat_header_table div:nth-child(4), #popup_preview_offline_chat_header_table div:nth-child(4)").hide();
			$("#preview_online_chat_header_table div:nth-child(4), #popup_preview_online_chat_header_table div:nth-child(4)").hide();
			$("#preview_chatting_chat_header_table div:nth-child(4)").hide();
		}
	});
	
	
	

	
	$('#chat_width').on('keyup change', function()
	{
		$("#preview_offline_chat_table").css('width', $(this).val() + 'px');
		$("#preview_online_chat_table").css('width', $(this).val() + 'px');
		$("#preview_chatting_chat_table").css('width', $(this).val() + 'px');
		$("#popup_preview_offline_chat_table").css('width', $(this).val() + 'px');
		$("#popup_preview_online_chat_table").css('width', $(this).val() + 'px');
	});
	
	$('#chat_height').on('keyup change', function()
	{
		$("#popup_preview_offline_chat_table").css('height', $(this).val() + 'px');
		$("#popup_preview_online_chat_table").css('height', $(this).val() + 'px');
		$("#preview_chatting_chat_inner_table").css('height', $(this).val() + 'px');
	});
	
	$('#corners_radius').on('keyup change', function()
	{
		$("#preview_offline_chat_table, #popup_preview_offline_chat_table").css('border-radius', $(this).val() + 'px');
		$("#preview_offline_chat_header_table, #popup_preview_offline_chat_header_table").css('border-top-left-radius', $(this).val() + 'px');
		$("#preview_offline_chat_header_table, #popup_preview_offline_chat_header_table").css('border-top-right-radius', $(this).val() + 'px');
		
		$("#preview_online_chat_table, #popup_preview_online_chat_table").css('border-radius', $(this).val() + 'px');
		$("#preview_online_chat_header_table, #popup_preview_online_chat_header_table").css('border-top-left-radius', $(this).val() + 'px');
		$("#preview_online_chat_header_table, #popup_preview_online_chat_header_table").css('border-top-right-radius', $(this).val() + 'px');

		$("#preview_chatting_chat_table").css('border-radius', $(this).val() + 'px');
		$("#preview_chatting_chat_header_table").css('border-top-left-radius', $(this).val() + 'px');
		$("#preview_chatting_chat_header_table").css('border-top-right-radius', $(this).val() + 'px');
	});
	
		$('input[type=radio][name=chat_box_border]').on('change', function()
	{
		if ($(this).val() == 'Y')
		{
			$('#chat_box_border_width').prop('disabled', false);

			if (!lcp.empty($('#chat_box_border_width').val()))
			{
				$("#preview_offline_chat_table, #popup_preview_offline_chat_table").css('box-shadow', '0 0 0 '+$('#chat_box_border_width').val()+'px #'+$('#chat_box_border_color').val(), 'important');
				$("#preview_online_chat_table, #popup_preview_online_chat_table").css('box-shadow', '0 0 0 '+$('#chat_box_border_width').val()+'px #'+$('#chat_box_border_color').val(), 'important');
				$("#preview_chatting_chat_table").css('box-shadow', '0 0 0 '+$('#chat_box_border_width').val()+'px #'+$('#chat_box_border_color').val(), 'important');
				
			}

			$('#preview_offline_chat_table :input.formfield, \
			#preview_online_chat_table :input.formfield, \
			#preview_chatting_chat_table :input.formfield, \
			#popup_preview_offline_chat_table :input.formfield, \
			#popup_preview_online_chat_table :input.formfield').css('border', '1px solid #' + $('#chat_box_border_color').val(), 'important');
		}
		else
		{
			$('#chat_box_border_width').prop('disabled', true);
			$("#preview_offline_chat_table, #popup_preview_offline_chat_table").css('box-shadow', 'none');
			$("#preview_online_chat_table, #popup_preview_online_chat_table").css('box-shadow', 'none');
			$("#preview_chatting_chat_table").css('box-shadow', 'none');

			$('#preview_offline_chat_table :input.formfield, \
			#preview_online_chat_table :input.formfield, \
			#preview_chatting_chat_table :input.formfield, \
			#popup_preview_offline_chat_table :input.formfield, \
			#popup_preview_online_chat_table :input.formfield').css('border', '0px', 'important');
		}
	});
	
	$('#chat_box_border_width').on('keyup change', function()
	{
		$("#preview_offline_chat_table, #popup_preview_offline_chat_table").css('box-shadow', '0 0 0 '+$(this).val()+'px #'+$('#chat_box_border_color').val(), 'important');
		$("#preview_online_chat_table, #popup_preview_online_chat_table").css('box-shadow', '0 0 0 '+$(this).val()+'px #'+$('#chat_box_border_color').val(), 'important');
		$("#preview_chatting_chat_table").css('box-shadow', '0 0 0 '+$(this).val()+'px #'+$('#chat_box_border_color').val(), 'important');
	});
	
	$('#chat_box_background_image').on('change', function()
	{
		$("#preview_offline_chat_table, \
			#preview_online_chat_table, \
			#preview_chatting_chat_table, \
			#popup_preview_offline_chat_table, \
			#popup_preview_online_chat_table")
			.css('background-image', 'url("'+lcp_module_path+'views/img/backgrounds/'+$(this).val()+'")', 'important')
			.css('background-position', 'center center', 'important')
			.css('background-repeat', 'no-repeat', 'important')
			.css('background-size', 'cover', 'important');
	});
	
	$('#chat_box_border_color').on('keyup change', function()
	{
		$("#preview_offline_chat_table, #popup_preview_offline_chat_table").css('box-shadow', '0 0 0 '+$('#chat_box_border_width').val()+'px #'+$(this).val(), 'important');
		$("#preview_online_chat_table, #popup_preview_online_chat_table").css('box-shadow', '0 0 0 '+$('#chat_box_border_width').val()+'px #'+$(this).val(), 'important');
		$("#preview_chatting_chat_table").css('box-shadow', '0 0 0 '+$('#chat_box_border_width').val()+'px #'+$(this).val(), 'important');

		$('#preview_offline_chat_table :input.formfield, \
			#preview_online_chat_table :input.formfield, \
			#preview_chatting_chat_table :input.formfield, \
			#popup_preview_offline_chat_table :input.formfield, \
			#popup_preview_online_chat_table :input.formfield').css('border-color', '#' + $(this).val(), 'important');
	});
	
	$('#chat_box_background').on('keyup change', function()
	{
		$("#preview_offline_chat_table").css('background-color', '#' + $(this).val(), 'important');
		$("#preview_online_chat_table").css('background-color', '#' + $(this).val(), 'important');
		$("#preview_chatting_chat_table").css('background-color', '#' + $(this).val(), 'important');
		$("#popup_preview_offline_chat_table").css('background-color', '#' + $(this).val(), 'important');
		$("#popup_preview_online_chat_table").css('background-color', '#' + $(this).val(), 'important');
	});
	$('#chat_box_foreground').on('keyup change', function()
	{
		$("#preview_offline_chat_inner_table").css('color', '#' + $(this).val(), 'important');
		$("#preview_online_chat_inner_table").css('color', '#' + $(this).val(), 'important');
		$("#preview_chatting_chat_inner_table").css('color', '#' + $(this).val(), 'important');
		$("#preview_chatting_footer").css('color', '#' + $(this).val(), 'important');
		$("#popup_preview_offline_chat_table").css('color', '#' + $(this).val(), 'important');
		$("#popup_preview_online_chat_table").css('color', '#' + $(this).val(), 'important');
	});
	
	$('#chat_bubble_staff_background').on('keyup change', function()
	{
		$("#preview_chatting_chat_bubble_staff_td").css('background-color', '#' + $(this).val(), 'important');
	});
	
	$('#chat_bubble_staff_foreground').on('keyup change', function()
	{
		$("#preview_chatting_chat_bubble_staff_td").css('color', '#' + $(this).val(), 'important');
	});
	
	$('#chat_bubble_client_background').on('keyup change', function()
	{
		$("#preview_chatting_chat_bubble_client_td").css('background-color', '#' + $(this).val(), 'important');
	});
	
	$('#chat_bubble_client_foreground').on('keyup change', function()
	{
		$("#preview_chatting_chat_bubble_client_td").css('color', '#' + $(this).val(), 'important');
	});
	
	$('#header_offline_background').on('keyup change', function()
	{
		$("#preview_offline_chat_header_table, #popup_preview_offline_chat_header_table").css('background-color', '#' + $(this).val(), 'important');
	});
	
	$('#header_online_background').on('keyup change', function()
	{
		$("#preview_online_chat_header_table, #popup_preview_online_chat_header_table, #preview_chatting_chat_header_table").css('background-color', '#' + $(this).val(), 'important');
	});
	
	$('#header_offline_background_transparent_div').on('click', function()
	{
		$('#header_offline_background_transparent').trigger('click');
	});

	$('#header_online_background_transparent_div').on('click', function()
	{
		$('#header_online_background_transparent').trigger('click');
	});
	
	$('#header_offline_background_transparent').on('change', function()
	{
		if ($(this).is(':checked'))
		{
			$('#header_offline_background').prop('disabled', true);
			$('#preview_offline_chat_header_table, #popup_preview_offline_chat_header_table').css('background-color', 'transparent', 'important');
		}
		else
		{
			$('#header_offline_background').prop('disabled', false);
			$('#preview_offline_chat_header_table, #popup_preview_offline_chat_header_table').css('background-color', '#' + $('#header_offline_background').val(), 'important');
		}
	});

	$('#header_online_background_transparent').on('change', function()
	{
		if ($(this).is(':checked'))
		{
			$('#header_online_background').prop('disabled', true);
			$('#preview_online_chat_header_table, #popup_preview_online_chat_header_table, #preview_chatting_chat_header_table').css('background-color', 'transparent', 'important');
		}
		else
		{
			$('#header_online_background').prop('disabled', false);
			$('#preview_online_chat_header_table, #popup_preview_online_chat_header_table, #preview_chatting_chat_header_table').css('background-color', '#' + $('#header_online_background').val(), 'important');
		}
	});

	$('#header_offline_foreground').on('keyup change', function()
	{
		$("#preview_offline_chat_header_table, #popup_preview_offline_chat_header_table").css('color', '#' + $(this).val(), 'important');
	});
	$('#header_online_foreground').on('keyup change', function()
	{
		$("#preview_online_chat_header_table, #popup_preview_online_chat_header_table, #preview_chatting_chat_header_table").css('color', '#' + $(this).val(), 'important');
	});

	$('#subheader_background_transparent_div').on('click', function()
	{
		$('#subheader_background_transparent').trigger('click');
	});

	$('#subheader_background_transparent').on('change', function()
	{
		if ($(this).is(':checked'))
		{
			$('#subheader_background').prop('disabled', true);
			$('#preview_offline_subheader_shopinfo, \
				#preview_online_subheader_shopinfo, \
				#preview_chatting_subheader_shopinfo, \
				#preview_chatting_footer, \
				#popup_preview_offline_subheader_shopinfo, \
				#popup_preview_online_subheader_shopinfo').css('background-color', 'transparent', 'important');
		}
		else
		{
			$('#subheader_background').prop('disabled', false);
			$('#preview_offline_subheader_shopinfo, \
				#preview_online_subheader_shopinfo, \
				#preview_chatting_subheader_shopinfo, \
				#preview_chatting_footer, \
				#popup_preview_offline_subheader_shopinfo, \
				#popup_preview_online_subheader_shopinfo').css('background-color', '#' + $('#subheader_background').val(), 'important');
		}
	});

	$('#subheader_background').on('keyup change', function()
	{
		$("#preview_offline_subheader_shopinfo, \
			#preview_online_subheader_shopinfo, \
			#preview_chatting_subheader_shopinfo, \
			#popup_preview_offline_subheader_shopinfo, \
			#popup_preview_online_subheader_shopinfo").css('background-color', '#' + $(this).val(), 'important');
	});

	$('#subheader_foreground').on('keyup change', function()
	{
		$("#preview_offline_subheader_shopinfo, \
			#preview_online_subheader_shopinfo, \
			#preview_chatting_subheader_shopinfo, \
			#popup_preview_offline_subheader_shopinfo, \
			#popup_preview_online_subheader_shopinfo").css('color', '#' + $(this).val(), 'important');
	});	
	
	$('#textfields_background').on('keyup change', function()
	{
		$('#preview_offline_chat_table :input.formfield, \
			#preview_online_chat_table :input.formfield, \
			#preview_chatting_chat_table :input.formfield, \
			#popup_preview_offline_chat_table :input.formfield, \
			#popup_preview_online_chat_table :input.formfield').css('background-color', '#' + $(this).val(), 'important');
	});	

	$('#textfields_foreground').on('keyup change', function()
	{
		$('#preview_offline_chat_table :input.formfield, \
			#preview_online_chat_table :input.formfield, \
			#preview_chatting_chat_table :input.formfield, \
			#popup_preview_offline_chat_table :input.formfield, \
			#popup_preview_online_chat_table :input.formfield').css('color', '#' + $(this).val(), 'important');
	});	
	
	$('#submit_button_background').on('keyup change', function()
	{
		$("#preview_offline_chat_table").find("a.chat-button").css('background-color', '#' + $(this).val(), 'important');
		$("#preview_online_chat_table").find("a.chat-button").css('background-color', '#' + $(this).val(), 'important');
		$("#preview_chatting_chat_table").find("a.chat-button").css('background-color', '#' + $(this).val(), 'important');
		$("#popup_preview_offline_chat_table").find("a.chat-button").css('background-color', '#' + $(this).val(), 'important');
		$("#popup_preview_online_chat_table").find("a.chat-button").css('background-color', '#' + $(this).val(), 'important');
	});
	
	$('#submit_button_foreground').on('keyup change', function()
	{
		$("#preview_offline_chat_table").find("a.chat-button").css('color', '#' + $(this).val(), 'important');
		$("#preview_online_chat_table").find("a.chat-button").css('color', '#' + $(this).val(), 'important');
		$("#preview_chatting_chat_table").find("a.chat-button").css('color', '#' + $(this).val(), 'important');
		$("#popup_preview_offline_chat_table").find("a.chat-button").css('color', '#' + $(this).val(), 'important');
		$("#popup_preview_online_chat_table").find("a.chat-button").css('color', '#' + $(this).val(), 'important');
	});
	
	$('input[id^="button_label_when_chatting"]').on('keyup change', function()
	{
		$("#preview_button_label_when_chatting").html($(this).val());
	});
	$('input[id^="button_label_when_offline"]').on('keyup change', function()
	{
		$("#preview_button_label_when_offline").html($(this).val());
		$("#popup_preview_button_label_when_offline").html($(this).val());
	});
	$('input[id^="button_label_when_online"]').on('keyup change', function()
	{
		$("#preview_button_label_when_online").html($(this).val());
		$("#popup_preview_button_label_when_online").html($(this).val());
	});
	
	$('input[id^="offline_header"]').on('keyup change', function()
	{
		$("#preview_offline_header_message").html($(this).val());
		//$("#popup_preview_offline_header_message").html($(this).val());
	});
	$('input[id^="online_header"]').on('keyup change', function()
	{
		$("#preview_online_header_message").html($(this).val());
		$("#preview_chatting_header_message").html($(this).val());
		//$("#popup_preview_online_header_message").html($(this).val());
	});
	$('textarea[id^="offline_welcome_message"]').on('keyup change', function()
	{
		$("#preview_offline_welcome_message").html($(this).val());
		$("#popup_preview_offline_welcome_message").html($(this).val());
	});
	$('textarea[id^="online_welcome_message"]').on('keyup change', function()
	{
		$("#preview_online_welcome_message").html($(this).val());
		$("#preview_chatting_welcome_message").html($(this).val());
		$("#popup_preview_online_welcome_message").html($(this).val());
	});

	
	$('#shop_avatar_select').on('change', function()
	{
		$("#shop_avatar_img, \
			#preview_offline_subheader_logo_img, \
			#preview_online_subheader_logo_img, \
			#popup_preview_offline_subheader_logo_img, \
			#popup_preview_online_subheader_logo_img, \
			#preview_chatting_subheader_logo_img").attr('src', lcp_module_path + 'views/img/avatars/'+$(this).val()).data('shop_avatar', $(this).val());
	});


	$("#save_chatbox_settings").on('click', function()
	{
		if ($(this).attr('class') == 'button-disabled') return false;

		var shop_name = {},
			button_label_when_chatting = {},
			button_label_when_offline = {},
			button_label_when_online = {},
			offline_header_message = {},
			online_header_message = {},
			offline_welcome_message = {},
			online_welcome_message = {},
			iso_code;

		$('input[id^="shop_name"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[2];
			shop_name[iso_code] = $(this).val().replace(/(\r\n|\n|\r)/gm, "");
		});
		$('input[id^="button_label_when_chatting"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[4];
			button_label_when_chatting[iso_code] = $(this).val().replace(/(\r\n|\n|\r)/gm, "");
		});
		$('input[id^="button_label_when_offline"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[4];
			button_label_when_offline[iso_code] = $(this).val().replace(/(\r\n|\n|\r)/gm, "");
		});
		$('input[id^="button_label_when_online"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[4];
			button_label_when_online[iso_code] = $(this).val().replace(/(\r\n|\n|\r)/gm, "");
		});

		$('input[id^="offline_header"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[2];
			offline_header_message[iso_code] = $(this).val().replace(/(\r\n|\n|\r)/gm, "");
		});
		$('input[id^="online_header"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[2];
			online_header_message[iso_code] = $(this).val().replace(/(\r\n|\n|\r)/gm, "");
		});
		$('textarea[id^="offline_welcome_message"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[3];
			offline_welcome_message[iso_code] = $(this).val().replace(/(\r\n|\n|\r)/gm, "");
		});
		$('textarea[id^="online_welcome_message"]').each(function()
		{
			iso_code = $(this).attr('id').split('_')[3];
			online_welcome_message[iso_code] = $(this).val().replace(/(\r\n|\n|\r)/gm, "");
		});


		var chat_box_border = $('input[type=radio][name=chat_box_border]:checked').val();
		var header_offline_background = $('#header_offline_background_transparent').is(':checked') ? 'transparent' : $('#header_offline_background').val();
		var header_online_background = $('#header_online_background_transparent').is(':checked') ? 'transparent' : $('#header_online_background').val();
		var subheader_background = $('#subheader_background_transparent').is(':checked') ? 'transparent' : $('#subheader_background').val();

	

		var data = {
			//'host_type': $('input[type=radio][name=host_type]:checked').val(),	
			'name_field_online': $('input[type=radio][name=name_field_online]:checked').val(),
			'name_field_online_mandatory': $('input[name=name_field_online_mandatory]:checked').val(),
			'name_field_offline': $('input[type=radio][name=name_field_offline]:checked').val(),
			'name_field_offline_mandatory': $('input[name=name_field_offline_mandatory]:checked').val(),
			'email_field_online': $('input[type=radio][name=email_field_online]:checked').val(),
			'email_field_online_mandatory': $('input[name=email_field_online_mandatory]:checked').val(),
			'email_field_offline': $('input[type=radio][name=email_field_offline]:checked').val(),
			'email_field_offline_mandatory': $('input[name=email_field_offline_mandatory]:checked').val(),
			'phone_field_online': $('input[type=radio][name=phone_field_online]:checked').val(),
			'phone_field_online_mandatory': $('input[name=phone_field_online_mandatory]:checked').val(),
			'phone_field_offline': $('input[type=radio][name=phone_field_offline]:checked').val(),
			'phone_field_offline_mandatory': $('input[name=phone_field_offline_mandatory]:checked').val(),
			'department_field_online': $('input[type=radio][name=department_field_online]:checked').val(),
			'department_field_online_mandatory': $('input[name=department_field_online_mandatory]:checked').val(),
			'department_field_offline': $('input[type=radio][name=department_field_offline]:checked').val(),
			'department_field_offline_mandatory': $('input[name=department_field_offline_mandatory]:checked').val(),
			'question_field_online': $('input[type=radio][name=question_field_online]:checked').val(),
			'question_field_online_mandatory': $('input[name=question_field_online_mandatory]:checked').val(),
			'question_field_offline': $('input[type=radio][name=question_field_offline]:checked').val(),
			'question_field_offline_mandatory': $('input[name=question_field_offline_mandatory]:checked').val(),
			'chat_type': $('input[type=radio][name=chat_type]:checked').val(),
			'display_shop_info_in_frontend': $('input[type=radio][name=display_shop_info_in_frontend]:checked').val(),
			'shop_name': JSON.stringify(shop_name),
			'shop_avatar': $('#shop_avatar_img').data('shop_avatar'),
			'display_avatar_on_top_of_chatbox': $('input[type=radio][name=display_avatar_on_top_of_chatbox]:checked').val(),
			'avatar_image_type_frontend': $('#avatar_image_type_frontend').val(),
			'allow_customer_to_update_his_contact': $('input[type=radio][name=allow_customer_to_update_his_contact]:checked').val(),
			'allow_customer_to_close_the_chatbox': $('input[type=radio][name=allow_customer_to_close_the_chatbox]:checked').val(),
			//'allow_customer_to_minimize_maximize_the_chatbox': $('input[type=radio][name=allow_customer_to_minimize_maximize_the_chatbox]:checked').val(),

			'width': $('#chat_width').val(),
			'height': $('#chat_height').val(),
			'corners_radius': $('#corners_radius').val(),
			'chat_box_border': chat_box_border,
			'chat_box_border_width': $('#chat_box_border_width').val(),
			'chat_box_background_image': $('#chat_box_background_image').val(),
			'chat_box_border_color': $('#chat_box_border_color').val(),
			'chat_box_background': $('#chat_box_background').val(),
			'chat_box_foreground': $('#chat_box_foreground').val(),
			'chat_bubble_staff_background': $('#chat_bubble_staff_background').val(),
			'chat_bubble_staff_foreground': $('#chat_bubble_staff_foreground').val(),
			'chat_bubble_client_background': $('#chat_bubble_client_background').val(),
			'chat_bubble_client_foreground': $('#chat_bubble_client_foreground').val(),
			'header_offline_background': header_offline_background,
			'header_online_background': header_online_background,
			'header_offline_foreground': $('#header_offline_foreground').val(),
			'header_online_foreground': $('#header_online_foreground').val(),
			'subheader_background': subheader_background,
			'subheader_foreground': $('#subheader_foreground').val(),
			'textfields_background': $('#textfields_background').val(),
			'textfields_foreground': $('#textfields_foreground').val(),
			'submit_button_background': $('#submit_button_background').val(),
			'submit_button_foreground': $('#submit_button_foreground').val(),

			'button_label_when_chatting': JSON.stringify(button_label_when_chatting),
			'button_label_when_offline': JSON.stringify(button_label_when_offline),
			'button_label_when_online': JSON.stringify(button_label_when_online),
			'offline_header_message': JSON.stringify(offline_header_message),
			'online_header_message': JSON.stringify(online_header_message),
			'offline_welcome_message': JSON.stringify(offline_welcome_message),
			'online_welcome_message': JSON.stringify(online_welcome_message),
		};
		var params = {
			'load': 'saveIntegrationsSettings',
			'divs': null,
			'params':
			{
				'data': data,
			},
			'preloader':
			{
				'divs':
				{
					0: 'save_chatbox_settings_ajax_load_span',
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
			}
			else
				alert(lcp.l('You can`t save settings in DEMO MODE!'));
			
		});

	});
	
	

	
	
	
	
	
});
{/literal}
</script>	
	
	
	
	
	
	