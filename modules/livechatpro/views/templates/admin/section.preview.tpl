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

<div style="padding: 0px 10px;">
				<div id="preview_slide">
					<div class="lcp panel-head border-bottom">{lang s='Preview chat (offline)'}</div>
					<br>
					<div class="" id="preview_offline_chat_table">
						
						<div id="preview_offline_chat_header_table" class="row" style="">
							<div style="margin: 11px 2px 0px 70px; line-height: 30px;" class="offline_status_bubble pull-left"></div>
							<div id="preview_offline_header_message" class="pull-left">{lang s='Contact us'}</div>
							<div style="line-height: 30px; cursor: hand; cursor: pointer;" title="Close" class="fa fa-times-circle pull-right"></div>
						</div>
						<div id="preview_offline_subheader_shopinfo">
							<div id="preview_offline_subheader_logo">
								<img id="preview_offline_subheader_logo_img" src="{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/{$primary_settings.shop_avatar}">
							</div>
							<div id="preview_offline_subheader_text"><b>Test shop name.</b><br>Ask whatever you want!</div>
						</div>

						<div id="preview_offline_chat_inner_table" style="">

						<span id="preview_offline_welcome_message">{lang s='We`re not around right now. But you can send us an email and we`ll get back to you, asap.'}</span>

						<div class="row" id="preview_offline_name_field" style="margin: 5px 0px;">
							<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='Your name'}">
						</div>

						<div class="row" id="preview_offline_email_field" style="margin: 5px 0px;">
							<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='E-mail'}">
						</div>

						<div class="row" id="preview_offline_phone_field" style="margin: 5px 0px;">
							<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='Phone'}">
						</div>

						<div class="row" id="preview_offline_department_field" style="margin: 5px 0px;">
							<select class="form-control lcp formfield" name="preview_offline_departments" id="preview_offline_departments">
								{foreach from=$departments key=key item=value}
								<option value="{$value.id_department|escape:'quotes':'UTF-8'}">{$value.name|escape:'quotes':'UTF-8'}</option>
								{/foreach}
							</select>
						</div>

						<div class="row" id="preview_offline_question_field" style="margin: 5px 0px;">
							<textarea class="form-control lcp formfield" rows="3" placeholder="{lang s='Question'}"></textarea>
						</div>

						<div class="row row-centered" style="line-height: 30px; margin: 5px 0px;">
							<a href="javascript:{}" class="lcp chat-button"><span class="fa fa-envelope-o"></span>&nbsp;<span id="preview_button_label_when_offline">{lang s='Leave message!'}</span></a>
						</div>

					</div>

					</div>

					
					<br>
					<div class="lcp panel-head border-bottom">{lang s='Preview chat (online)'}</div>
					<br>
					<div class="" id="preview_online_chat_table">

						<div id="preview_online_chat_header_table" class="row" style="">
							<div style="margin: 11px 2px 0px 70px; line-height: 30px;" class="online_status_bubble pull-left"></div>
							<div id="preview_online_header_message" class="pull-left">{lang s='Talk to us'}</div>
							<div style="line-height: 30px; cursor: hand; cursor: pointer;" title="Close" class="fa fa-times-circle pull-right"></div>
						</div>
						<div id="preview_online_subheader_shopinfo">
							<div id="preview_online_subheader_logo">
								<img id="preview_online_subheader_logo_img" src="{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/{$primary_settings.shop_avatar}">
							</div>
							<div id="preview_online_subheader_text"><b>Test shop name.</b><br>Ask whatever you want!</div>
						</div>

						<div id="preview_online_chat_inner_table" style="">

							<span id="preview_online_welcome_message">{lang s='Questions? We`re here. Send us a message!'}</span>
							
							<div class="row" id="preview_online_name_field" style="margin: 5px 0px;">
								<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='Your name'}">
							</div>

							<div class="row" id="preview_online_email_field" style="margin: 5px 0px;">
								<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='E-mail'}">
							</div>

							<div class="row" id="preview_online_phone_field" style="margin: 5px 0px;">
								<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='Phone'}">
							</div>

							<div class="row" id="preview_online_department_field" style="margin: 5px 0px;">
								<select class="form-control lcp formfield" name="preview_online_departments" id="preview_online_departments">
									{foreach from=$departments key=key item=value}
									<option value="{$value.id_department|escape:'quotes':'UTF-8'}">{$value.name|escape:'quotes':'UTF-8'}</option>
									{/foreach}
								</select>
							</div>

							<div class="row" id="preview_online_question_field" style="margin: 5px 0px;">
								<textarea class="form-control lcp formfield" rows="3" name="" placeholder="{lang s='Question'}"></textarea>
							</div>

							<div class="row row-centered" style="line-height: 30px; margin: 5px 0px;">
								<a href="javascript:{}" class="lcp chat-button"><span class="fa fa-comment-o"></span>&nbsp;<span id="preview_button_label_when_online">{lang s='Start chat!'}</span></a>
							</div>

						</div>

					</div>

				</div>
				
			

				<div id="preview_popup" style="display:none">
					<div class="lcp panel-head border-bottom">{lang s='Preview chat (offline)'}</div>
					<br>

					<table border="0" width="" cellspacing="0" cellpadding="0" id="">
					<tr>
						<td align="left" width="219" style="line-height: 0;"><img border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/top-left.gif" width="219" height="64"></td>
						<td background="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/top-middle.gif" style="line-height: 0;">&nbsp;</td>
						<td align="right" width="98" style="line-height: 0;"><img border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/top-right.gif" width="98" height="64"></td>
					</tr>
					<tr>
						<td align="left" colspan="3">
							<table border="0" width="100%" cellspacing="0" cellpadding="0" style="">
								<tr>
									<td background="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/left-middle.gif" width="7">&nbsp;</td>
									<td align="center">
										<div class="row" id="popup_preview_offline_chat_table" style="margin: 20px;">

													<div id="popup_preview_offline_chat_header_table" class="row" style="padding-right: 5px; margin: 0px;">
														<div style="margin: 11px 2px 0px 70px; line-height: 30px;" class="offline_status_bubble pull-left"></div>
														<div style="line-height: 30px;" id="popup_preview_offline_header_message" class="pull-left">{lang s='Contact us'}</div>
														<div style="line-height: 30px; cursor: hand; cursor: pointer;" title="Close" class="fa fa-times-circle pull-right"></div>
													</div>
													
													<div id="popup_preview_offline_subheader_shopinfo">
														<div id="popup_preview_offline_subheader_logo">
															<img id="popup_preview_offline_subheader_logo_img" src="{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/{$primary_settings.shop_avatar}">
														</div>
														<div id="popup_preview_offline_subheader_text" class="pull-left">&nbsp;<b>Test shop name.</b><br>Ask whatever you want!</div>
													</div>
													
													<div class="row">
														<span id="popup_preview_offline_welcome_message" class="pull-left">{lang s='We`re not around right now. But you can send us an email and we`ll get back to you, asap.'}</span>
													</div>

													<div class="row" id="popup_preview_offline_name_field" style="margin: 5px 10px;">
														<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='Your name'}">
													</div>

													<div class="row" id="popup_preview_offline_email_field" style="margin: 5px 10px;">
														<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='E-mail'}">
													</div>

													<div class="row" id="popup_preview_offline_phone_field" style="margin: 5px 10px;">
														<input class="form-control lcp formfield" type="text" name="" placeholder="Phone">
													</div>

													<div class="row" id="popup_preview_offline_department_field" style="margin: 5px 10px;">
														<select class="form-control lcp formfield" name="popup_preview_offline_departments" id="popup_preview_offline_departments">
															{foreach from=$departments key=key item=value}
															<option value="{$value.id_department|escape:'quotes':'UTF-8'}">{$value.name|escape:'quotes':'UTF-8'}</option>
															{/foreach}
														</select>
													</div>

													<div class="row" id="popup_preview_offline_question_field" style="margin: 5px 10px;">
														<textarea class="form-control lcp formfield" rows="3" name="" placeholder="{lang s='Question'}"></textarea>
													</div>

													<div class="row row-centered" style="line-height: 30px; margin: 5px 10px;">
														<a href="javascript:{}" class="lcp chat-button"><span class="fa fa-envelope-o"></span>&nbsp;<span id="popup_preview_button_label_when_offline">{lang s='Leave message!'}</span></a>
													</div>

										</div>
									</td>
									<td background="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/right-middle.gif" width="7">&nbsp;</td>
								</tr>
								<tr>
									<td align="left" style="line-height: 0;"><img border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/bottom-left.gif" width="7" height="7"></td>
									<td background="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/bottom-middle.gif" style="line-height: 0;"><img border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/bottom-middle.gif" width="2" height="7"></td>
									<td align="right" style="line-height: 0;"><img border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/bottom-right.gif" width="7" height="7"></td>
								</tr>
							</table>
							</td>
						</tr>
					</table>

					<br>
					<div class="lcp panel-head border-bottom">{lang s='Preview chat (online)'}</div>
					<br>

					<table border="0" width="" cellspacing="0" cellpadding="0" id="">
					<tr>
						<td align="left" width="219" style="line-height: 0;"><img border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/top-left.gif" width="219" height="64"></td>
						<td background="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/top-middle.gif" style="line-height: 0;">&nbsp;</td>
						<td align="right" width="98" style="line-height: 0;"><img border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/top-right.gif" width="98" height="64"></td>
					</tr>
					<tr>
						<td align="left" colspan="3">
						
							<table border="0" width="100%" cellspacing="0" cellpadding="0" style="">
								<tr>
									<td background="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/left-middle.gif" width="7">&nbsp;</td>
									<td align="center">
									<div class="row" id="popup_preview_online_chat_table" style="margin: 20px;">
										
													<div id="popup_preview_online_chat_header_table" class="row" style="padding-right: 5px; margin: 0px;">
														<div style="margin: 11px 2px 0px 70px; line-height: 30px;" class="online_status_bubble pull-left"></div>
														<div style="line-height: 30px;" id="popup_preview_online_header_message" class="pull-left">{lang s='Talk to us'}</div>
														<div style="line-height: 30px; cursor: hand; cursor: pointer;" title="Close" class="fa fa-times-circle pull-right"></div>
													</div>
													<div id="popup_preview_online_subheader_shopinfo">
														<div id="popup_preview_online_subheader_logo">
															<img id="popup_preview_online_subheader_logo_img" src="{$module_path|escape:'quotes':'UTF-8'}views/img/avatars/{$primary_settings.shop_avatar}">
														</div>
														<div id="popup_preview_online_subheader_text" class="pull-left">&nbsp;<b>Test shop name.</b><br>Ask whatever you want!</div>
													</div>
													
													<div class="row">
														<span id="popup_preview_online_welcome_message" class="pull-left">{lang s='Questions? We`re here. Send us a message!'}</span>
													</div>
												
													<div class="row" id="popup_preview_online_name_field" style="margin: 5px 10px;">
														<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='Name'}">
													</div>

													<div class="row" id="popup_preview_online_email_field" style="margin: 5px 10px;">
														<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='E-mail'}">
													</div>
												
													<div class="row" id="popup_preview_online_phone_field" style="margin: 5px 10px;">
														<input class="form-control lcp formfield" type="text" name="" placeholder="{lang s='Phone'}">
													</div>
													
													<div class="row" id="popup_preview_online_department_field" style="margin: 5px 10px;">
														<select class="form-control lcp formfield" name="popup_preview_online_departments" id="popup_preview_online_departments">
															{foreach from=$departments key=key item=value}
															<option value="{$value.id_department|escape:'quotes':'UTF-8'}">{$value.name|escape:'quotes':'UTF-8'}</option>
															{/foreach}
														</select>
													</div>

													<div class="row" id="popup_preview_online_question_field" style="margin: 5px 10px;">
														<textarea class="form-control lcp formfield" rows="3" name="" placeholder="{lang s='Question'}"></textarea>
													</div>

													<div class="row row-centered" style="margin: 5px 10px;">
														<a href="javascript:{}" class="lcp chat-button"><span class="fa fa-comment-o"></span>&nbsp;<span id="popup_preview_button_label_when_online">{lang s='Start chat!'}</span></a>
													</div>
									</div>
									</td>
									<td background="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/right-middle.gif" width="7">&nbsp;</td>
								</tr>
								<tr>
									<td align="left" style="line-height: 0;"><img border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/bottom-left.gif" width="7" height="7"></td>
									<td background="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/bottom-middle.gif" style="line-height: 0;"><img border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/bottom-middle.gif" width="2" height="7"></td>
									<td align="right" style="line-height: 0;"><img border="0" src="{$module_path|escape:'quotes':'UTF-8'}views/img/popup_chat_window/bottom-right.gif" width="7" height="7"></td>
								</tr>
							</table>
							</td>
						</tr>
					</table>
					

				</div>

			</div>