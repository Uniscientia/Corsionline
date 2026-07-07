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

/* LIVECHATPRO CLASS //////////////////////////////////////////////////////////////////////////////////////////////////// */

var lcp_request = '', 
	lcp_requests = [],
	lcp_socket_connection = false,
	lcp_message_status = {};

function Livechatpro(config) {}

Livechatpro.prototype.connectionController = function(params, callback, abort_active_requests)
{
	// assign the undefined params to null
	params.async = typeof(params.async) != 'undefined' ? params.async : true;
	params.divs = typeof(params.divs) != 'undefined' ? params.divs : null;
	params.preloader = typeof(params.preloader) != 'undefined' ? params.preloader : null;
	callback = typeof(callback) != 'undefined' ? callback : null;
	abort_active_requests = typeof(abort_active_requests) != 'undefined' ? abort_active_requests : null;

	if (lcp_primary_settings.host_type == 'LocalViaAjax')
	{
		this.ajaxController(params, callback, abort_active_requests);
	}
	else if (lcp_primary_settings.host_type == 'LocalViaSocket')
	{
		//try { websocket.send(JSON.stringify(params)); } catch(e){}
	}

};

/*
params.load*           = type: string (required)
                       = desc: php switch to load

params.divs*           = type: object (required)
                       = desc: object of divs to be populated

params.params*         = type: object (required)
                       = desc: object of vars to be sent to the php switch

params.preloader       = type: object (optional)
                       = desc: object of preloader proprietes
(
	params.preloader.divs  = type: object (required if preloader active)
	                       = desc: object of divs to populate the preloader

	params.preloader.type  = type: string (optional: 1 ; 2)
	                       = desc: type of preloader (when preloader is in the same div as the response ; when preloader is in the other div as the response)

	params.preloader.style = type: string (optional: 1 ; 2)
	                       = desc: style of preloader (style of animated image)
)

params.append          = type: boolean (true|false) (optional)
                       = desc: if is set to true it will append instead of replace content of divs

params.complete          = type: string (optional)
                       = desc: if is set to "loop" then it loops trough this function again (used to comet push)

callback               = type: callback function (optional)
					   = desc: function to put the ajax result

abort_active_requests  = type: boolean (true|false) (optional)
					   = desc: if is set to true it will abort all current ajax requests runned trough this function
*/
Livechatpro.prototype.ajaxController = function(params, callback, abort_active_requests)
{
	var self = this;
	var timestamp = Math.round(new Date().getTime() / 1000);
	window.parent.name = (lcp.empty(window.parent.name)) ? lcp.guid() : window.parent.name;

	if ( lcp.empty(localStorage.getItem('lcp_is_one_tab_focused')) || window.parent.name != localStorage.getItem('lcp_is_one_tab_focused') )
	{
		// we verify if staff has 2 or more tabs opened and if he does we make sure that he does not sent ajax sync requests from each tab
		if (params.load == 'syncChatMessages' && lcp_init == 'back')
		{
			if( lcp.empty(localStorage.getItem('lcp_last_ajax_sync')) )
				localStorage.setItem('lcp_last_ajax_sync', timestamp);

			var timeout = timestamp - localStorage.getItem('lcp_last_ajax_sync') + 1; //console.log('(timeout:'+timeout+' ,<, sync interval:'+lcp_primary_settings.sync_chat_interval_backend+')')
			if (timeout < lcp_primary_settings.sync_chat_interval_backend)
				return console.log('modules/livechatpro: ajax request STOPPED because NO WINDOW is focused: ('+window.parent.name+')');
			
			localStorage.setItem('lcp_last_ajax_sync', timestamp);
		} 
	}

	// assign the undefined params to null
	params.async = typeof(params.async) != 'undefined' ? params.async : true;
	params.divs = typeof(params.divs) != 'undefined' ? params.divs : null;
	params.preloader = typeof(params.preloader) != 'undefined' ? params.preloader : null;
	callback = typeof(callback) != 'undefined' ? callback : null;
	abort_active_requests = typeof(abort_active_requests) != 'undefined' ? abort_active_requests : null;

	// the URL of the ajax
	var load_url = lcp_module_url + 'ajax.php?time=' + timestamp;

	// building the params
	params.params = $.extend({
		'type': params.load,
		'token': lcp_ajax_token,
	}, params.params);
	
	// start the preloader
	if (params.preloader && params.preloader.divs != null)
		this.preload(params.preloader.divs, 'on', params.preloader.style);

	// if abort_active_requests is TRUE we delete all the active ajax requests
	if (abort_active_requests != null) this.abortActiveRequests();
	
	// building the ajax request...
	lcp_request = $.ajax({
		url: load_url,
		async: params.async,
		type: 'POST',
		data: params.params,
		//dataType: function() { return (json != null) ? 'json' : 'html'; },
		success: function(result)
		{
			//console.log('%c'+lcp_init, 'background: #222; color: #bada55', params.load, self.isJson(result) ? JSON.parse(result) : result, window.parent.name); // FIXME: for testing only

			if (params.divs != null)
			{
				if (self.isJson(result))
				{
					var res = JSON.parse(result);

					if (typeof(res.response) != 'undefined')
					{
						if (res.success === true)
						{
							$.each(params.divs, function(k, v)
							{
								if (v.indexOf('parent:') == '-1')
								{
									if (params.append == true) $('#' + v).append(res.response);
									else $('#' + v).html(res.response);
								}
								else
								{

									var v2 = v.substr(7);
									if (params.append == true) $('#' + v2, window.parent.document).append(res.response);
									else $('#' + v2, window.parent.document).html(res.response);
								}
							});
						}
					}
					else
					{
						$.each(params.divs, function(k, v)
						{
							if (v.indexOf('parent:') == '-1')
							{
								if (params.append == true) $('#' + v).append(result);
								else $('#' + v).html(result);
							}
							else
							{
								var v2 = v.substr(7);
								if (params.append == true) $('#' + v2, window.parent.document).append(result);
								else $('#' + v2, window.parent.document).html(result);
							}
						});
					}
				}
				else
				{
					$.each(params.divs, function(k, v)
					{
						if (v.indexOf('parent:') == '-1')
						{
							if (params.append == true) $('#' + v).append(result);
							else $('#' + v).html(result);
						}
						else
						{
							var v2 = v.substr(7);
							if (params.append == true) $('#' + v2, window.parent.document).append(result);
							else $('#' + v2, window.parent.document).html(result);
						}
					});
				}
			}
			
			// we end the preloader
			if (params.preloader && params.preloader.type == 2)
				self.preload(params.preloader.divs, 'off', params.preloader.style);

			// if the callback parameter is true we call the callback function
			if (typeof(callback) === "function") 
				callback(result);
			
			// if the loop parameter is true we loop the function
			if (params.complete == 'loop')
			{
				if (result)
				{
					try
					{
						var res = JSON.parse(result);
						params.params.timestamp = res.timestamp;
						//params.params.action = res.action; //console.log('am ajuns in (if result) : '+params.params.timestamp);
					}
					catch (e)
					{
						//JSON parse error, this is not json (or JSON isn't in your browser)
					}
				}
				else
				{
					//console.log('am ajuns in (if NOT result) : '+params.params.timestamp); //params.params.timestamp = 0;
					params.params.data = '';
				}
			}
			return true;
		},
		complete: function()
		{
			if (params.complete == 'loop')
			{
				self.ajaxController(params, callback);
			}
			return true;
		},
		error: function()
		{
			if (params.complete == 'loop')
			{
				//if(typeof(callback) === "function") callback(result); self.ajaxController(params, callback);
			}
			return false;
		},
	});
	lcp_requests.push(lcp_request);
};


Livechatpro.prototype.guid = function () { return lcp.s4() + lcp.s4() + '-' + lcp.s4() + '-' + lcp.s4() + '-' + lcp.s4() + '-' + lcp.s4() + lcp.s4() + lcp.s4(); };

Livechatpro.prototype.s4 = function () { return Math.floor((1 + Math.random()) * 0x10000).toString(16).substring(1); };

Livechatpro.prototype.updateTabsStatus = function (focused) 
{
	try {
		if (focused == true)
			localStorage.setItem('lcp_is_one_tab_focused', window.parent.name);
		else
			localStorage.setItem('lcp_is_one_tab_focused', '');
	} catch(e) {}
};

Livechatpro.prototype.preload = function(divs, action, style)
{
	if (style == 1)
		var html = '<div style="height: 100%; width: 100%;" align="center"><img border="0" src="' + lcp_module_path + 'views/img/ajax-loader.gif"></div>';
	else if (style == 2)
		var html = '<table cellpadding="0" cellspacing="0"><tr><td>Loading...&nbsp;&nbsp;</td><td><img border="0" src="' + lcp_module_path + 'views/img/ajax-loader.gif"></td></tr></table>';
	else if (style == 3)
		var html = '<img border="0" src="' + lcp_module_path + 'views/img/ajax-loader.gif">';

	if (action == 'on')
	{
		$.each(divs, function(k, v)
		{
			if (v != null)
			{
				if (v.indexOf('parent:') == '-1')
					$('#' + v).html(html);
				else
				{
					var v2 = v.substr(7);
					$('#' + v2, window.parent.document).html(html);
				}
			}
		});
	}
	else
	{
		$.each(divs, function(k, v)
		{
			if (v != null)
			{
				if (v.indexOf('parent:') == '-1')
					$('#' + v).html('');
				else
				{
					var v2 = v.substr(7);
					$('#' + v2, window.parent.document).html('');
				}
			}
		});
	}
};

Livechatpro.prototype.initGoogleMap = function(element_id, tracking_info)
{	
	//console.log(lcp_http_or_https+"maps.google.com/maps/api/js?sensor=false&?key="+( lcp_primary_settings.gogole_maps_api_key.split(' ').join('')));
	$.getScript(lcp_http_or_https+"maps.google.com/maps/api/js?sensor=false&?key="+( lcp_primary_settings.gogole_maps_api_key.split(' ').join('') ), function( data, textStatus, jqxhr ) {

		var myOptions = {
			zoom: 14,
			center: new google.maps.LatLng(tracking_info.latitude, tracking_info.longitude),
			mapTypeId: google.maps.MapTypeId.ROADMAP
		};
			
		map = new google.maps.Map(document.getElementById(element_id), myOptions);
			
		marker = new google.maps.Marker({
			map: map,
			position: new google.maps.LatLng(tracking_info.latitude, tracking_info.longitude)
		});
		
		infowindow = new google.maps.InfoWindow({
			content: tracking_info.city+', '+tracking_info.country
		});
		
		google.maps.event.addListener(marker, "click", function() {
			infowindow.open(map, marker);
		});
		
		//google.maps.event.addDomListener(document.getElementById(element_id), 'mouseover', lcp.reloadGoogleMap);

		console.log("google map loaded");

	});

};

Livechatpro.prototype.initUploadifive = function(params, callback)
{
	params.id_file_input = typeof(params.id_file_input) != 'undefined' ? params.id_file_input : null;
	params.location = typeof(params.location) != 'undefined' ? params.location : 'uploads';
	params.button_text = typeof(params.button_text) != 'undefined' ? params.button_text : '<span class="icon-paperclip fa fa-paperclip"></span>';
	params.height = typeof(params.height) != 'undefined' ? params.height : 27;
	params.width = typeof(params.width) != 'undefined' ? params.width : 30;
	callback = typeof(callback) != 'undefined' ? callback : null;

	//console.log(params.id_file_input);
	$(params.id_file_input).uploadifive({
		"multi"    : false,
		"formData" : {
			"location" : params.location,
		},
		"buttonText" : params.button_text,
		"uploadScript"     : lcp_module_path+"libraries/uploadify/uploadifive.php",
		"onUploadComplete" : function(file, data)
		{
			if (data == 'error1') alert(lcp.l('File exists, choose different filename.'));
			else if (data == 'error2') alert(lcp.l('Invalid file type.'));
			else
			{				
				if (typeof(callback) === "function") 
					callback(data);
			}
		},
		height     : params.height,
		width      : params.width,
	}); 
};

// Livechatpro.prototype.showVisitorGeoTracking = function(id_visitor)
// {
// 	var div = typeof(div) != 'undefined' ? div : 'tabs-visitordetails-geotracking';

// 	var data = {
// 		'id_visitor': id_visitor,
// 	};
// 	var params = {
// 		'load': 'showVisitorGeoTracking',
// 		'divs': {
// 			0: div,
// 		},
// 		'params':
// 		{
// 			'data': data,
// 		},
// 		'preloader':
// 		{
// 			'divs':
// 			{
// 				0: 'statistics_ajax_load_span',
// 			},
// 			'type': 2,
// 			'style': 3,
// 		}
// 	};
// 	lcp.ajaxController(params, function(result) { });
// };

Livechatpro.prototype.reloadGoogleMap = function(map)
{
	try {
		google.maps.event.trigger(map, 'resize');
		console.log('google map reloaded');
	} catch(e){}
};

Livechatpro.prototype.isIE = function() 
{
    var ua = window.navigator.userAgent;
    var msie = ua.indexOf("MSIE ");

    if (msie > 0 || !!window.navigator.userAgent.match(/Trident.*rv\:11\./))  // If Internet Explorer, return version number
    	return true;
        //alert(parseInt(ua.substring(msie + 5, ua.indexOf(".", msie))));

    return false;
}

Livechatpro.prototype.abortActiveRequests = function()
{
	try 
	{
		for (i = 0; i < lcp_requests.length; i++)
		{
			lcp_requests[i].abort();
		}
	} catch(e){}
	lcp_requests = [];
};


Livechatpro.prototype.getRatingStars = function(type)
{
	if (type == 'small')
	{
		var full_stars = $("#rating_td_small").find("img[src*='star-full-small']").length;
		var half_stars = $("#rating_td_small").find("img[src*='star-half-small']").length;
		var empty_stars = $("#rating_td_small").find("img[src*='star-empty-small']").length;
	}
	else
	{
		var full_stars = $("#rating_td").find("img[src*='star-full']").length;
		var half_stars = $("#rating_td").find("img[src*='star-half']").length;
		var empty_stars = $("#rating_td").find("img[src*='star-empty']").length;
	}
	return full_stars + (half_stars / 2);
};

Livechatpro.prototype.replaceURLWithHTMLLinks = function(text)
{
	if (text)
	{
		text = text.replace(/(https?:\/\/|www\.)[^\s]*/gi, function(url)
		{
			var full_url = url;
			if (!full_url.match('^https?:\/\/'))
			{
				full_url = 'http://' + full_url;
			}
			return '<a href="' + full_url + '" target="_blank">' + url + '</a>';
		});
	}
	return text;
};

Livechatpro.prototype.escapeHtml = function(text)
{
	var map = {
		'&': '&amp;',
		'<': '&lt;',
		'>': '&gt;',
		'"': '&quot;',
		"'": '&#039;'
	};
	return text.replace(/[&<>"']/g, function(m)
	{
		return map[m];
	});
};


Livechatpro.prototype.sliceText = function(str)
{
	var len = 25;

	var exp = str.split(' '),
		result = [];

	for (var i = 0; i < exp.length; i++) 
	{
		var word = exp[i];

		if (word.length > len) {
			var regex = new RegExp('.{1,'+len+'}', 'g'),
				wordExp = word.match(regex);

			word = wordExp.join('<br>');
		}

		result.push(word);
	}

	return result.join(' ');
};


Livechatpro.prototype.objectToArray = function(obj)
{
	var obj2 = Object.keys(obj).map(function(k) {
	    return obj[k];
	  });
	return obj2;
};

Livechatpro.prototype.parseEmoticons = function(string)
{
	string = typeof(string) != 'undefined' ? ' '+string : null;

	lcp_emoticons_reversed = lcp.objectToArray(lcp_emoticons).reverse();

	$.each( lcp_emoticons_reversed, function( key, value ) {
		//console.log(value);
		if (string.toLowerCase().indexOf(' '+value.code) != '-1')
		{
			var string_code = string.substr(string.toLowerCase().indexOf(value.code), value.code.length);
			string = string.replace(string_code, '<img border="0" src="' + lcp_module_path + 'views/img/emoticons/' + value.filename + '">');
		}
	});
	return string;
};


Livechatpro.prototype.renderBackendOnlineUsers = function(res)
{
	$('#lcp_online_users_count').html(res.response.count_total_online_users);
	$('#lcp_onlineusers_count_span').html(res.response.count_total_online_users);
	$('#lcp_onlineusers_external_count_span').html(res.response.count_online_external_users);
	$('#lcp_onlineusers_internal_count_span').html(res.response.count_online_internal_users);


	html = '';
	if (!lcp.empty(res.response.online_external_users)) 
	{
		$.each(res.response.online_external_users, function( key, value ) 
		{
			if (key % 2 == 0) oddevencls = 'even';
			else oddevencls = 'odd';

			html +='\
			<input type="hidden" name="id_external_user_'+key+'" id="id_external_user_'+key+'" value="'+value['id_user']+'"> \
			<input type="hidden" name="id_external_visitor_'+key+'" id="id_external_visitor_'+key+'" value="'+value['id_visitor']+'"> \
			<tr class="'+oddevencls+'"> \
				<td class="lcp" id="online_external_users_td_'+key+'" data-id_visitor="'+value['id_visitor']+'" style="cursor: hand; cursor: pointer; text-align: left;">'+ ((!lcp.empty(value['name'])) ? value['name'] : 'Visitor ID: ' + value['id_visitor']) +'</td> \
				<td class="lcp online_users_hover_td" style="cursor: hand; cursor: pointer; margin: 0px 5px;" align="right"></td> \
			</tr>';
		});
	}
	else
		html += '<tr><td class="lcp" id="online_external_users_" style="text-align: left;">'+lcp.l('No online external users!')+'</td></tr>';

	$('#lcp_onlineusers_external_tbody').html(html);

	html = '';
	if (!lcp.empty(res.response.online_internal_users)) 
	{	
		$.each(res.response.online_internal_users, function( key, value ) 
		{
			if (key % 2 == 0) oddevencls = 'even';
			else oddevencls = 'odd';

			html += '\
			<input type="hidden" name="id_internal_user_'+key+'" id="id_internal_user_'+key+'" value="'+value['id_user']+'"> \
			<input type="hidden" name="id_internal_staffprofile_'+key+'" id="id_internal_staffprofile_'+key+'" value="'+value['id_staffprofile']+'"> \
			<input type="hidden" name="id_internal_visitor_'+key+'" id="id_internal_visitor_'+key+'" value="'+value['id_visitor']+'"> \
			<tr class="'+oddevencls+'"> \
				<td class="lcp '+ ((!lcp.empty(value['count_staff_new_chats'])) ? 'blink' : '') +'" id="online_internal_users_td_'+key+'" style="cursor: hand; cursor: pointer; text-align: left;">'+value['firstname']+' '+value['lastname']+' ('+ parseFloat(value['count_staff_chats']) +') '+((lcp_id_staffprofile == value['id_staffprofile']) ? '<span style="color: #999999 !important;"> (Me)</span>' : '') +' '+((!lcp.empty(value['count_staff_new_chats'])) ? '<span style="font-size: xx-small" class="lcp blink">ringing...</span>' : '') +'</td> \
				<td class="lcp online_users_hover_td" style="cursor: hand; cursor: pointer; margin: 0px 5px; '+((lcp_id_staffprofile == value['id_staffprofile']) ? 'color: #cccccc !important;' : '') +'" align="right"></td> \
			</tr>';
		});
	}
	else
		html += '<tr><td class="lcp" id="online_internal_users_" style="text-align: left;">'+lcp.l('No online internal users!')+'</td></tr>';

	$('#lcp_onlineusers_internal_tbody').html(html);


};


Livechatpro.prototype.renderFrontendChatWidget = function(res)
{
	$("#rating_td_small").html( lcp.generateRatingStars(5, 'small') ); 
	$("#rating_td").html( lcp.generateRatingStars("5") ); 

	if(lcp_primary_settings.chat_type == 'Slide')
	{
		$('#chat_div').css({
			'width': 'calc(100% - '+ ( (parseInt(lcp_primary_settings.chat_box_border_width) * 2) + 2) +'px)',
			'margin': lcp_primary_settings.chat_box_border_width +'px',
		});
	}
	else
	{
		$('#chat_div').css({
			'margin': '20px',
		});
	}

	if (lcp_primary_settings.chat_box_border == 'Y') 
	{
		$('#chat_div').css({'box-shadow': '0 0 0 '+lcp_primary_settings.chat_box_border_width+'px #'+lcp_primary_settings.chat_box_border_color, });
		$('#chat_div :input.formfield').css('border', '1px solid #'+lcp_primary_settings.chat_box_border_color, 'important');
	}
	else 
	{
		$('#chat_div').css({'box-shadow': 'none', });
		$('#chat_div :input.formfield').css('border', '0px', 'important');
	}

	$('#chat_div :input.formfield').css('background-color', '#' + lcp_primary_settings.textfields_background, 'important');
	$('#chat_div :input.formfield').css('color', '#' + lcp_primary_settings.textfields_foreground, 'important');


	$('#chat_div').css({
		//'width': lcp_primary_settings.width+'px',
		'color': '#'+lcp_primary_settings.chat_box_foreground+' !important',
		'border-radius' : lcp_primary_settings.corners_radius+'px',
	});

	if (lcp_primary_settings.chat_box_background_image == 'none')
	{
		$('#chat_div').css({
			'background-color': '#'+lcp_primary_settings.chat_box_background+' !important',
		});
	}
	else
	{
		$('#chat_div')
			.css('background-image', 'url("'+lcp_module_path+'views/img/backgrounds/'+lcp_primary_settings.chat_box_background_image+'")', 'important')
			.css('background-position', 'center center', 'important')
			.css('background-repeat', 'no-repeat', 'important')
			.css('background-size', 'cover', 'important');
	}

	// ----------------------------------------------------------------------------------------------------
	//console.log(lcp_primary_settings);
	if (res.response.chat_status == 'offline')
	{
		var header_offline_background_color = (lcp_primary_settings.header_offline_background == 'transparent') ? 'transparent' : '#'+lcp_primary_settings.header_offline_background+' !important';

		$('#lcp_status_bubble').removeClass("online_status_bubble").addClass("offline_status_bubble");
		$('#chat_header_table').css({
			'color': '#'+lcp_primary_settings.header_offline_foreground+' !important',
			'background-color': header_offline_background_color,
		});
		$('#header_message_td').html(lcp_primary_settings.offline_header_message[res.response.iso_code]);
		$('#welcome_message_span').html(lcp_primary_settings.offline_welcome_message[res.response.iso_code]);
		$('#leave_message_div').css({'display': 'none',});
		$('#leave_message').css({
			'display': 'inline-block',
			'color': '#'+lcp_primary_settings.submit_button_foreground+' !important',
			'background-color': '#'+lcp_primary_settings.submit_button_background+' !important',
		});
		$('#start_chat').css({'display': 'none',});

		$('#leave_message_span').html(lcp_primary_settings.button_label_when_offline[res.response.iso_code]);
	}
	else
	{
		var header_online_background_color = (lcp_primary_settings.header_online_background == 'transparent') ? 'transparent' : '#'+lcp_primary_settings.header_online_background+' !important';

		$('#lcp_status_bubble').removeClass("offline_status_bubble").addClass("online_status_bubble");
		$('#chat_header_table').css({
			'color': '#'+lcp_primary_settings.header_online_foreground+' !important',
			'background-color': header_online_background_color,
		});
		$('#header_message_td').html(lcp_primary_settings.online_header_message[res.response.iso_code]);
		$('#welcome_message_span').html(lcp_primary_settings.online_welcome_message[res.response.iso_code]);
		$('#leave_message_div').css({'display': 'none',});
		$('#leave_message').css({'display': 'none',});
		$('#start_chat').css({
			'display': 'inline-block',
			'color': '#'+lcp_primary_settings.submit_button_foreground+' !important',
			'background-color': '#'+lcp_primary_settings.submit_button_background+' !important',
		});

		$('#start_chat_span').html(lcp_primary_settings.button_label_when_online[res.response.iso_code]);
	}

	$('#chat_header_table').css({
		'border-top-left-radius': lcp_primary_settings.corners_radius+'px',
		'border-top-right-radius': lcp_primary_settings.corners_radius+'px',
	});

	$('#chat_msg_textarea_div').css({
		'border-bottom-left-radius': lcp_primary_settings.corners_radius+'px',
		'border-bottom-right-radius': lcp_primary_settings.corners_radius+'px',
	});

	if (lcp_primary_settings.subheader_background == 'transparent')
	{
		$('#subheader_shopinfo').css({'background-color': 'transparent',});
		$('#chat_msg_textarea_div').css('background-color', 'transparent');
	}
	else
	{
		$('#subheader_shopinfo').css({'background-color': '#'+lcp_primary_settings.subheader_background+' !important',});
		$('#chat_msg_textarea_div').css('background-color', '#'+lcp_primary_settings.subheader_background);
	}

	$('#subheader_shopinfo').css({'color': '#'+lcp_primary_settings.subheader_foreground+' !important',});
	$('#chat_msg_textarea_div, #chat_msg_textarea_div a').css('color', '#'+lcp_primary_settings.subheader_foreground);

	//textfields set colors..
	$('#subheader_text').html(lcp_primary_settings.shop_name[res.response.iso_code]);

	if (lcp_primary_settings.display_shop_info_in_frontend == 'N') $('#subheader_text').hide();
	if (lcp_primary_settings.display_avatar_on_top_of_chatbox == 'N') $('#subheader_logo').hide();
	if (lcp_primary_settings.display_shop_info_in_frontend == 'N' && lcp_primary_settings.display_avatar_on_top_of_chatbox == 'N') { $('#subheader_shopinfo').hide(); $('#lcp_status_bubble').css('margin-left', '10px'); }
	if (lcp_primary_settings.avatar_image_type_frontend == 'square') $('#subheader_logo_img').css('border-radius', '0%');
	if (lcp_primary_settings.allow_customer_to_close_the_chatbox == 'N') $('#close_chat').hide();
	//if (lcp_primary_settings.allow_customer_to_minimize_maximize_the_chatbox == 'N') $('#minimize_chat').hide();
	// ----------------------------------------------------------------------------------------------------
	if (res.response.chat_status == 'online' && lcp_primary_settings.name_field_online == 'N') $('#lcp_name').css({'display': 'none',});
	if (res.response.chat_status == 'offline' && lcp_primary_settings.name_field_offline == 'N') $('#lcp_name').css({'display': 'none',});
	if (!lcp.empty(res.response.customer_details)) $('#lcp_name').val(res.response.customer_details.firstname+' '+res.response.customer_details.lastname);
	
	if (res.response.chat_status == 'online' && lcp_primary_settings.email_field_online == 'N') $('#lcp_email').css({'display': 'none',});
	if (res.response.chat_status == 'offline' && lcp_primary_settings.email_field_offline == 'N') $('#lcp_email').css({'display': 'none',});
	if (!lcp.empty(res.response.customer_details)) $('#lcp_email').val(res.response.customer_details.email);
	
	if (res.response.chat_status == 'online' && lcp_primary_settings.phone_field_online == 'N') $('#lcp_phone').css({'display': 'none',});
	if (res.response.chat_status == 'offline' && lcp_primary_settings.phone_field_offline == 'N') $('#lcp_phone').css({'display': 'none',});
	if (!lcp.empty(res.response.customer_details)) $('#lcp_phone').val(res.response.customer_details.phone);
	
	if (res.response.chat_status == 'online' && lcp_primary_settings.department_field_online == 'N') $('#departments').css({'display': 'none',});
	if (res.response.chat_status == 'offline' && lcp_primary_settings.department_field_offline == 'N') $('#departments').css({'display': 'none',});
	if (!lcp.empty(lcp_departments)) 
	{
		var selected_department = $('#departments').val();
		html = '';
		$.each(lcp_departments, function( key, value ) { html += '<option value="'+value['id_department']+'">'+lcp.l(value['name'])+'</option>'; });
		$('#departments').html(html);

		if (!lcp.empty(selected_department)) $('#departments').val(selected_department);
	}
	if (res.response.chat_status == 'online' && lcp_primary_settings.question_field_online == 'N') $('#lcp_question').css({'display': 'none',});
	if (res.response.chat_status == 'offline' && lcp_primary_settings.question_field_offline == 'N') $('#lcp_question').css({'display': 'none',});
	// ----------------------------------------------------------------------------------------------------
	if (lcp_primary_settings.show_captcha == 'N') $('#captcha_field_tbody').css({'display': 'none',});
	// ----------------------------------------------------------------------------------------------------
	if (lcp_primary_settings.display_contact_form_link == 'N') $('#display_contact_form_link_div').hide();
	if (lcp_primary_settings.display_send_button == 'N') $('#display_display_send_button_div').hide();
	$('#send_msg_a').css({ 'display': 'block', 'color': '#'+lcp_primary_settings.submit_button_foreground+' !important', 'background-color': '#'+lcp_primary_settings.submit_button_background+' !important', });
	$('#show_hide_emoticons').css({ 'display': 'block', 'color': '#'+lcp_primary_settings.submit_button_foreground+' !important', 'background-color': '#'+lcp_primary_settings.submit_button_background+' !important', });
	if (lcp_primary_settings.show_emoticons == 'N') $('#show_hide_emoticons').hide();
	if (lcp_primary_settings.visitors_can_upload_files == 'N') $('#visitors_can_upload_files_div').hide();
	// ----------------------------------------------------------------------------------------------------
	if (lcp_primary_settings.staff_qualification == 'Y')
	{
		$('#lcp_staff_qualification').css({'display': 'block',});
		$('#staff_qualification_in_chat_div').css({'display': 'block',});
		$('#rate').css({ 'color': '#'+lcp_primary_settings.submit_button_foreground+' !important', 'background-color': '#'+lcp_primary_settings.submit_button_background+' !important', });
	}
	// ----------------------------------------------------------------------------------------------------

	if (res.response.chat_status == 'offline')
	{
		if (lcp_primary_settings.name_field_offline_mandatory == 'Y') 
		{
			lcp_placeholder = '*' + $('#lcp_name').attr('placeholder').replace('*', '');
			$('#lcp_name').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#lcp_name').attr('placeholder').replace('*', '');
			$('#lcp_name').attr('placeholder', lcp_placeholder );
		}

		if (lcp_primary_settings.email_field_offline_mandatory == 'Y') 
		{
			lcp_placeholder = '*' + $('#lcp_email').attr('placeholder').replace('*', '');
			$('#lcp_email').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#lcp_email').attr('placeholder').replace('*', '');
			$('#lcp_email').attr('placeholder', lcp_placeholder );
		}

		if (lcp_primary_settings.phone_field_offline_mandatory == 'Y') 
		{
			lcp_placeholder = '*' + $('#lcp_phone').attr('placeholder').replace('*', '');
			$('#lcp_phone').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#lcp_phone').attr('placeholder').replace('*', '');
			$('#lcp_phone').attr('placeholder', lcp_placeholder );
		}

		if (lcp_primary_settings.department_field_offline_mandatory == 'Y') 
		{
			lcp_placeholder = '*' + $('#departments option:selected').text().replace('*', '');
			$('#departments option:selected').text(lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#departments option:selected').text().replace('*', '');
			$('#departments option:selected').text(lcp_placeholder);
		}

		if (lcp_primary_settings.question_field_offline_mandatory == 'Y') 
		{
			lcp_placeholder = '*' + $('#lcp_question').attr('placeholder').replace('*', '');
			$('#lcp_question').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#lcp_question').attr('placeholder').replace('*', '');
			$('#lcp_question').attr('placeholder', lcp_placeholder );
		}
	}
	else
	{
		if (lcp_primary_settings.name_field_online_mandatory == 'Y') 
		{
			lcp_placeholder = '*' + $('#lcp_name').attr('placeholder').replace('*', '');
			$('#lcp_name').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#lcp_name').attr('placeholder').replace('*', '');
			$('#lcp_name').attr('placeholder', lcp_placeholder );
		}

		if (lcp_primary_settings.email_field_online_mandatory == 'Y') 
		{
			lcp_placeholder = '*' + $('#lcp_email').attr('placeholder').replace('*', '');
			$('#lcp_email').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#lcp_email').attr('placeholder').replace('*', '');
			$('#lcp_email').attr('placeholder', lcp_placeholder );
		}

		if (lcp_primary_settings.phone_field_online_mandatory == 'Y') 
		{
			lcp_placeholder = '*' + $('#lcp_phone').attr('placeholder').replace('*', '');
			$('#lcp_phone').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#lcp_phone').attr('placeholder').replace('*', '');
			$('#lcp_phone').attr('placeholder', lcp_placeholder );
		}

		if (lcp_primary_settings.department_field_online_mandatory == 'Y') 
		{
			lcp_placeholder = '*' + $('#departments option:selected').text().replace('*', '');
			$('#departments option:selected').text(lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#departments option:selected').text().replace('*', '');
			$('#departments option:selected').text(lcp_placeholder);
		}

		if (lcp_primary_settings.question_field_online_mandatory == 'Y') 
		{
			lcp_placeholder = '*' + $('#lcp_question').attr('placeholder').replace('*', '');
			$('#lcp_question').attr('placeholder',  lcp_placeholder);
		}
		else
		{
			lcp_placeholder = $('#lcp_question').attr('placeholder').replace('*', '');
			$('#lcp_question').attr('placeholder', lcp_placeholder );
		}
	}
	
	//show the chat after all is loaded
	$('#chat_div').css('visibility', 'visible');
};

Livechatpro.prototype.renderFrontendChattingWidget = function(res)
{
	if (res.response.thread_details.action == 'chatClosedFromClient' || res.response.thread_details.action == 'chatClosedFromStaff') 
	{	
		if (lcp.empty(res.response.thread_details.signature))
			$("#signature_td").hide();
		else
			$("#signature_td").html(res.response.thread_details.signature); 
	}
		
	if (res.response.thread_details.in_chat == 'Y')
	{
		$('#before_chat_div').hide();
		$("#start_chat_div").show(); 
		$('#chat_msg_textarea_div').show();
		$('#be_patient').hide();
		html = lcp.l('Chat accepted by') +' <b>' + ((lcp_primary_settings.show_names == 'N') ? lcp.l('Staff') : res.response.thread_details.internal || '') + '</b><br>' + ((!lcp.empty(res.response.thread_details.welcome_message)) ? res.response.thread_details.welcome_message + '<hr>' : '');
		$('#chat_accepted_by').html(html).show();
	}
	else if (res.response.thread_details.in_chat == 'P') 
	{
		$('#before_chat_div').hide();
		$("#start_chat_div").show(); 
		$('#chat_msg_textarea_div').hide();
		$('#be_patient').show();
		$('#chat_accepted_by').hide();
	}
	else if (res.response.thread_details.in_chat == 'N')
	{	
		$('#before_chat_div').show();
		$("#start_chat_div").hide(); 
		$("#chat_msg_textarea_div").hide(); 
		$('#be_patient').hide();
		$('#chat_accepted_by').hide();

	}


	if ( localStorage.getItem('lcp_last_message') != res.response.thread_details.last_message || $('#lcp_content').is(':empty'))
	{
		$('#lcp_content').html(res.response.thread_details.messages);
		$('#lcp_chat_wrapper').scrollTop($('#lcp_chat_wrapper').prop('scrollHeight'));
		localStorage.setItem('lcp_last_message', res.response.thread_details.last_message);
	}
	


	if (res.response.thread_details.action == 'chatMessageFromStaff') 
	{
		try 
		{
			if (typeof(blink_interval_id) == "undefined") { 
				blink_interval_id = setInterval(function() { 
					$(".blink-container").toggleClass("blink"); 
				}, 600); 
			}

			if (typeof(new_message) == "undefined" && lcp_primary_settings.sound_in_frontend == 'Y') { 
				lcp.playSound("newmessage"); 
				new_message = true; 
			}

		} catch(e){}
	}
	else 
	{
		try 
		{
			clearInterval(blink_interval_id);
			$(".blink-container").removeClass("blink");
			delete blink_interval_id;
			delete new_message;
		} catch(e){}
	}
};

Livechatpro.prototype.renderBackendChatCounter = function(res)
{
		//console.log(res.response);
		$('#lcp_awaiting_response_chats', window.parent.document).html(res.response.count_staff_chats);

		// BLINK ////////////////////////////////////////////////////////////////////////////////////////
		if(!lcp.empty(res.response.count_staff_new_chats_and_messages))
		{
			if (!lcp.empty(res.response.count_staff_new_chats_and_messages))
			{
				if (typeof(blink_interval_id) == "undefined")  
				{
				    blink_interval_id = setInterval(function(){ 
				    	$(".blink-container", window.parent.document).toggleClass("blink"); 
				    	$(".blink-container").toggleClass("blink"); 
				    }, 600);
				}
			}
			else
			{
				try {
					clearInterval(blink_interval_id);
					$(".blink-container", window.parent.document).removeClass("blink"); 
					$(".blink-container").removeClass("blink");
					delete blink_interval_id;
				} catch(e){}	
			}
		}
		else
		{
			try {
				clearInterval(blink_interval_id);
				$(".blink-container", window.parent.document).removeClass("blink"); 
				$(".blink-container").removeClass("blink");
				delete blink_interval_id;
			} catch(e){}	
		}
		// END BLINK ////////////////////////////////////////////////////////////////////////////////////////


		// SOUND ////////////////////////////////////////////////////////////////////////////////////////
		if (!lcp.empty(res.response.count_staff_new_chats) && lcp_primary_settings.new_chat_sound != 'none' && lcp_primary_settings.sound_in_backend == 'Y')
			lcp.playSound("newchat");
		else
			lcp.stopSound("newchat"); 

		if (!lcp.empty(res.response.count_staff_new_messages) && lcp_primary_settings.new_message_sound != 'none' && lcp_primary_settings.sound_in_backend == 'Y')
		{
			if (typeof(new_message) == "undefined") 
			{
				lcp.playSound("newmessage");
				new_message = true;
			}
		}
		else {
			delete new_message;
		}
		// END SOUND ////////////////////////////////////////////////////////////////////////////////////////	
};


Livechatpro.prototype.renderBackendChatTabs = function(res)
{

	if (!lcp.empty(res.response.opened_threads)) 
	{
		$('#no_chats').hide();
		// append or insert the tabs of the opened chats
		$.each(res.response.opened_threads, function( key, value ) 
		{
			key = value.id_thread;

			// daca nu exista tab-ul cu chatul deschis il generam
			if( $("#tabs-chat-a-"+key).length == 0)
			{
				//console.log('aaa');
				html = '\
				<li id="tabs-chat-li-'+key+'" data-id_thread="'+key+'"> \
					<a id="tabs-chat-a-'+key+'" href="#tabs-chat-'+key+'" class="'+value.id_visitor+'" style="cursor: hand; cursor: pointer;"> \
						<span id="tabs-chat-span-'+key+'" class="lcp"> \
							<span id="message_status_icon_'+key+'" class=""></span>&nbsp;<b>';
							if (!lcp.empty(value.name))
							{
								if (value.id_visitor == 'id_staffprofile:'+lcp_id_staffprofile)
									html += 'Staff: '+value.internal;
								else
									html += value.name;
							} 
							else 
								html += 'Visitor ID: '+ value.id_visitor;

					html += '</b> \
						</span> \
					</a> \
					<span style="float: right; cursor: hand; cursor: pointer;" class="lcp ui-icon ui-icon-close" role="presentation" id="remove_tab_'+key+'"> \
						'+lcp.l('Remove Tab')+' \
					</span> \
				</li>';

				$("#tabs-chat-ul").append(html);

				///////////////////////////////////////////////////////////////////////////////////////////////////////////////

				html = '\
				<div id="tabs-chat-'+key+'"> \
				<input type="hidden" name="id_visitor_'+key+'" id="id_visitor_'+key+'" value="'+value.id_visitor+'"> \
				<input type="hidden" name="id_thread_'+key+'" id="id_thread_'+key+'" value="'+value.id_thread+'"> \
				<input type="hidden" name="chat_request_from_'+key+'" id="chat_request_from_'+key+'" value="client"> \
				<input type="hidden" name="in_chat_'+key+'" id="in_chat_'+key+'" value="'+value.in_chat+'"> \
				<input type="hidden" name="action_'+key+'" id="action_'+key+'" value="'+value.action+'"> \
				<span id="userchat_span_'+key+'" class="lcp tab-selected">&nbsp;<a href="javascript:{}">'+lcp.l('Chat')+'</a>&nbsp;</span>';
					if (value.id_visitor.indexOf('id_staffprofile:') == '-1')
					{
						html += '\
						&nbsp;&nbsp;|&nbsp;&nbsp; \
						<span id="details_span_'+key+'" class="">&nbsp;<a href="javascript:{}">'+lcp.l('Details')+'</a></span>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp; \
						<span id="visitedpageshistory_span_'+key+'" class="">&nbsp;<a href="javascript:{}">'+lcp.l('Visited pages history')+'</a></span>';
					}
					html += '\
					<div id="tabs-visitor-userchat-'+key+'" style="margin: 5px; background-color: white;"> \
						<div class="row"> \
							<div class="col-md-6" id="content-'+key+'" style="height: 250px; padding: 5px; text-align: left; overflow-y: scroll;"> \
								<div id="content_wrapper_div_'+key+'" class="col-md-12">';	

								if (value.in_chat == 'P')
								{
									if (value.chat_request_from == 'Client')
									{
										html += '\
										<div class="row alert alert-info" id="chat_visitor_info_'+key+'"> \
											<div>'+lcp.l('Chat request for:')+' <b>'+value.department_name+'</b></div> \
											<hr> \
											<div>'+lcp.l('Name:')+' <b>'+value.name+'</b></div> \
											<div>'+lcp.l('Email:')+' <b>'+value.email+'</b></div> \
											<div>'+lcp.l('Phone:')+' <b>'+value.phone+'</b></div> \
											<div>'+lcp.l('Message:')+' <b>'+value.last_message+'</b></div> \
										</div> \
										<div class="row" id="chat_buttons_'+key+'"> \
											<input type="button" class="btn btn-primary" value="'+lcp.l('Accept chat!')+'" id="accept_chat_'+key+'" name="accept_chat_'+key+'"> \
											<input type="button" class="btn btn-danger" value="'+lcp.l('Deny chat!')+'" id="deny_chat_'+key+'" name="deny_chat_'+key+'" '+ ((value.chat_request_from == 'Staff') ? 'style="display:none"' : '') +'> \
										</div>';
									}
									else // chat request from staff
									{
										// a fost invitatie la chat din partea staff...
										html += '\
										<div class="row" id="chat_buttons_'+key+'"> \
											<div class="row alert alert-info" id="invite_to_chat_'+key+'">'+lcp.l('Invitation sent, please wait...')+'</div> \
										</div>';
									}

									html += '<span id="chatactionbuttons_ajax_load_span" style="margin: 0px 5px;"></span>';

								} // end value in chat


							html += '\
								<div class="row" id="chat_messages_tr_'+key+'" style="'+((value.in_chat == 'P') ? 'display: none;' : '')+'"> \
									<div id="chat_messages_'+key+'">'+value.messages+'</div> \
								</div>';	

							html += '\
							</div> <!-- end content_wrapper_div --> \
							</div> <!-- end content --> \
							<div class="col-md-6" id="geotracking_div_'+key+'" style="'+((lcp_primary_settings.device_type != 'computer') ? 'display: none;' : '') +'"></div> \
						</div> <!-- end row --> \
					</div> <!-- end tabs-visitor-userchat -->';

					$('#tabs-chat-content').append(html);
					$("#tabs-chat-a-"+$("#tabs-chat li.ui-state-active").data('id_thread')).trigger("click");
			
			//localStorage.setItem('lcp_last_in_chat_'+key, value.in_chat);
			} // end if length > 0
			else
			{
				if (value.chat_request_from == 'Staff' && value.in_chat == 'Y')
				{
					$('#chat_buttons_'+key).hide();
					$('#chat_messages_tr_'+key).show();
					$("#ajax_chats_textarea_div").show();
				}
			}

			// blink tab
			if ((value.in_chat == 'P' || value.in_chat == 'Y') && value.awaiting_response_from_staff == 'Y')
				$('#tabs-chat-span-' + key).addClass('blink-container');
			else			
				$('#tabs-chat-span-' + key).removeClass('blink-container');

			// chatul sa fie closed daca e inactiv
			if (value.in_chat == 'N' && !$('#tabs-chat-span-' + key).hasClass('closed'))
			{
				$('#tabs-chat-span-' + key).addClass('closed').append('<span style="color: red;"> '+lcp.l('(Closed)')+'</span>');
				$('#ajax_chats_textarea_div').hide();
			}


			// daca mesajele din chat nu sunt egale cu mesajele din fisier atunci dam refresh la div
			if ( localStorage.getItem('lcp_last_message_admin_'+key) != value.last_message)
			{
				$('#chat_messages_'+key).html(value.messages); // FIXME: aici fac cumva sa dau append la last message ca e mai ok ,nu se incarca asa greu
				$('#content-'+key).scrollTop($('#content-'+key).prop('scrollHeight'));
				localStorage.setItem('lcp_last_message_admin_'+key, value.last_message);
			}

			// populam cu icoans
			var message_status_icon = '';
			if (value.message_status_customer == 'Seen' && lcp_primary_settings.display_message_statuses_seen == 'Y') message_status_icon = 'fa fa-eye';
			else if (value.message_status_customer == 'Writing' && lcp_primary_settings.display_message_statuses_writing == 'Y') message_status_icon = 'fa fa-pencil blinker';
			$('#message_status_icon_'+key).removeClass().addClass(message_status_icon);

			// daca discutia este intre stafi atunci ascunde transfer visitor
			if (value.id_visitor.indexOf('id_staffprofile:') != '-1')
				$('#transfer_visitor').hide();

			//console.log(value.visitor_details);
			// populate visitor details tab
			$('#details_name').html(value.visitor_details.name);
			$('#details_email').html(value.visitor_details.email);
			$('#details_phone').html(value.visitor_details.phone);
			$('#details_company').html(value.visitor_details.company);
			$('#details_country').html(value.visitor_details.country);
			$('#details_city').html(value.visitor_details.city);
			//$('#details_province').html(value.visitor_details.province);
			$('#details_in_chat').html(value.visitor_details.in_chat);
			$('#details_language').html(value.visitor_details.language);
			$('#details_visits').html(value.visitor_details.visits);
			$('#details_current_page').html(value.visitor_details.current_page);
			$('#details_host').html(value.visitor_details.host);
			$('#details_ip').html(value.visitor_details.ip);
			$('#details_browser').html(value.visitor_details.browser);
			$('#details_timezone').html(value.visitor_details.timezone);
			$('#details_resolution').html(value.visitor_details.resolution);
			$('#details_online_time').html(value.visitor_details.online_time);
			$('#details_referrer').html(value.visitor_details.referrer);
			$('#details_page_count').html(value.visitor_details.page_count);
			$('#details_operating_system').html(value.visitor_details.os);
			$('#details_last_visit').html(value.visitor_details.last_visit);


			// populate visited pages history tab
			var visited_pages_history_html = '';
			$.each(value.visited_pages_history, function( key2, value2 ) 
			{
				visited_pages_history_html += '<tr> \
												<td align="center">'+value2.id_visitedpage+'</td> \
												<td align="center">'+value2.date_add+'</td> \
												<td align="center">'+value2.duration+'</td> \
												<td>'+value2.url+'</td> \
												<td>'+value2.referrer+'</td> \
											</tr>';
			}); // end loop
			$('#visited_pages_history_tbody').html(visited_pages_history_html);

		}); // end loop

		$("#tabs-chat").tabs("refresh").tabs({'active': lcp_active_chat_tab });
		//console.log(lcp_active_chat_tab);
	} // end if not emplty opened threads
	
	else
	{
		$("#tabs-chat-ul, #tabs-chat-content").empty();
		$('#no_chats').show();
	}	

};


Livechatpro.prototype.isJsonString = function(str)
{
    try {
        JSON.parse(str);
    } catch (e) {
        return false;
    }
    return true;	
};

Livechatpro.prototype.parseChatText = function(string)
{
	string = this.escapeHtml(string);
	string = this.replaceURLWithHTMLLinks(string);
	//string = this.sliceText(string);
	string = this.parseEmoticons(string);

	return string;
};

Livechatpro.prototype.startInterval = function(seconds, callback)
{
  callback();
  return setInterval(callback, seconds * 1000);
};


Livechatpro.prototype.isJson = function(str)
{
	try
	{
		JSON.parse(str);
	}
	catch (e)
	{
		return false;
	}
	return true;
};

Livechatpro.prototype.initDialog = function(type, parent)
{
	parent = typeof(parent) != 'undefined' ? parent : null;

	var window_width = $(window).width();
	var dialog_width = window_width * 0.8;

	if (type == 'ticket_details')
	{
		$( "#dialog-form-ticket-details").dialog({
			autoOpen: false,
			width: dialog_width,
			modal: false,
		});
	}
	else if (type == 'visitor_details')
	{
		$( "#dialog-form-visitordetails").dialog({
			autoOpen: false,
			width: dialog_width,
			modal: false,
		});
	}
	else if (type == 'archive')
	{
		$( "#dialog-form-archive" ).dialog({
			autoOpen: false,
			width: dialog_width,
			modal: false,
			close: function() {
				/*allFields.val( "" ).removeClass( "ui-state-error" );*/
			}
		});
	}
	else if (type == 'messages')
	{
		$( "#dialog-form-messages" ).dialog({
			autoOpen: false,
			width: dialog_width,
			modal: false,
		});
	}
	else if (type == 'ratings')
	{
		$( "#dialog-form-ratings" ).dialog({
			autoOpen: false,
			width: dialog_width,
			modal: false,
		});
	}
	else if (type == 'chat_invitation')
	{
				$("#dialog_chat_invitation").dialog(
					{
						autoOpen: false,
						closeOnEscape: false,
						dialogClass: "noclose",
						width: 300,
						position: ['top', 100],
						modal: true,
						buttons: [
							{
								text: lcp.l("Accept"),
								click: function()
								{
									//$('#livechatpro_iframe', window.parent.document).attr('style', localStorage.getItem('lcp_iframe_style'));

									if (lcp_primary_settings.chat_type == 'Popup')
										lcp.popupWindow(lcp_module_url+"ajax.php?type=frontChat", "Chat", "260", "435"); 
									else
									{
										$('#chat_div').show();
									
										$("#error_tr").hide();
										$("#before_chat_div").hide();
										$("#start_chat_div").show();
										$("#chat_msg_textarea_div").show();
										$("#be_patient").show();
									}
									
									var data2 = {
										'id_visitor': lcp_id_visitor,
										'id_thread': lcp_id_thread,
									};
									var params2 = {
										'load': 'chatAcceptedFromClient',
										'divs': null,
										'async': false,
										'params':
										{
											'data': data2,
										},
									};

									lcp.connectionController(params2, function(result) {});

									$(this).dialog("close");
								},
								class: "",
								style: "color: black"
							},
							{
								text: lcp.l("Deny"),
								click: function()
								{
									//$('#livechatpro_iframe', window.parent.document).attr('style', localStorage.getItem('lcp_iframe_style'));

									$('#chat_div, #before_chat_div').show();
									$('#start_chat_div').hide();


									var data2 = {
										'id_visitor': lcp_id_visitor,
										'id_thread': lcp_id_thread,
									};
									var params2 = {
										'load': 'chatDeniedFromClient',
										'divs': null,
										'async': false,
										'params':
										{
											'data': data2,
										},
									};
									
									lcp.connectionController(params2, function(result) {});

									$(this).dialog("close");
								},
								class: "",
								style: "color: red"
							},
							//{ text: lcp.l("Cancel"), click: function () { $( this ).dialog( "close" ); }, class:"", style:"color: black" }
						],

					});
	}


};



Livechatpro.prototype.updateTips = function(t)
{
	var tips = $(".validateTips");
	tips.text(t).addClass("ui-state-highlight");
	setTimeout(function(){ tips.removeClass("ui-state-highlight"); }, 1000);
};

Livechatpro.prototype.checkCaptcha = function(field, msg)
{
	if (field.val() != lcp_captcha)
	{
		field.addClass("ui-state-error");
		this.updateTips(lcp.l('The captcha is invalid!'));
		return false;
	}
	else
		return true;
};


Livechatpro.prototype.checkLength = function(field, field_name, min, max)
{
	if (field.val().length > max || field.val().length < min)
	{
		field.addClass("ui-state-error");
		this.updateTips(lcp.l('Length of') + ' ' + field_name + ' ' + lcp.l('must be between') + ' ' + min + ' ' + lcp.l('and') + ' ' + max + '.');
		return false;
	}
	else
		return true;
};


Livechatpro.prototype.getUrlParameter = function(sParam, parent)
{
	parent = typeof(parent) != 'undefined' ? parent : false;
	if (parent === false)
		var sPageURL = window.location.search.substring(1);
	else
		var sPageURL = window.parent.location.search.substring(1);

	var sURLVariables = sPageURL.split('&');
	for (var i = 0; i < sURLVariables.length; i++)
	{
		var sParameterName = sURLVariables[i].split('=');
		if (sParameterName[0] == sParam)
		{
			return sParameterName[1];
		}
	}
};


Livechatpro.prototype.syncChatMessages = function()
{
	var data = {
		'action': 'syncChatMessages',
		'id_visitor': typeof(lcp_id_visitor) != 'undefined' ? lcp_id_visitor : null, // for frontoffice
		'id_thread': typeof(lcp_id_thread) != 'undefined' ? lcp_id_thread : null, // for frontoffice
		'message_status': lcp_message_status,
		'init': lcp_init,
	};

	var params = {
		'load': 'syncChatMessages',
		'divs': null,
		'params':
		{
			'data': data,
		},
	};

	lcp.connectionController(params, function(result) 
	{
		var res = JSON.parse(result);

		//console.log(res.response.opened_threads[0].id_thread);

		if (lcp_init == 'back')
		{
			if (!lcp.empty(res.response.opened_threads))
			{
				lcp_active_chat_tab = (lcp.empty(localStorage.getItem('lcp_active_chat_tab'))) ? "0" : localStorage.getItem('lcp_active_chat_tab'); 
				lcp_active_chat_subtab = (lcp.empty(localStorage.getItem('lcp_active_chat_subtab'))) ? "userchat_span_"+res.response.opened_threads[0].id_thread : localStorage.getItem('lcp_active_chat_subtab');
			}
			//console.log('chat messages: '+lcp_active_chat_subtab)
			lcp_active_users_tab = (lcp.empty(localStorage.getItem('lcp_active_users_tab'))) ? "0" : localStorage.getItem('lcp_active_users_tab');
			lcp_active_statistics_tab = (lcp.empty(localStorage.getItem('lcp_active_statistics_tab'))) ? "0" : localStorage.getItem('lcp_active_statistics_tab');
			lcp_active_statistics_tab_link = (lcp.empty(localStorage.getItem('lcp_active_statistics_tab_link'))) ? "tabs-visitors-a" : localStorage.getItem('lcp_active_statistics_tab_link');

			lcp.renderBackendChatCounter(res);
			lcp.renderBackendChatTabs(res);

		}
		else
		{
			var message_status_icon = 'pull-right';

			lcp_id_thread = res.response.thread_details.id_thread;

			if (res.response.thread_details.in_chat == 'Y') 
			{
				if (res.response.thread_details.message_status_staff == 'Seen' && lcp_primary_settings.display_message_statuses_seen == 'Y') message_status_icon = 'fa fa-eye pull-right';
				else if (res.response.thread_details.message_status_staff == 'Writing' && lcp_primary_settings.display_message_statuses_writing == 'Y') message_status_icon = 'fa fa-pencil blinker pull-right';
				
			}

			$('#message_status_icon').removeClass().addClass(message_status_icon);

			lcp.renderFrontendChattingWidget(res);

			// open chat invitation dialog
			if (res.response.is_chat_invitation == true && $('#dialog_chat_invitation').is(":hidden"))
			{
				$('#chat_div').hide(); // aici fac hidden deoarece cand se face iframe full se vede naspa.
			
				$('#invitation_avatar_img').attr('src', lcp_module_path+'views/img/avatars/'+lcp_primary_settings.shop_avatar);

				if (!$("#dialog_chat_invitation").hasClass("ui-dialog-content")) 
					lcp.initDialog('chat_invitation');

				$("#dialog_chat_invitation").dialog("open");
			}
		}

	});	

};

Livechatpro.prototype.showMenuItemDialog = function(action, data)
{
	data = typeof(data) != 'undefined' ? data : null;
	var params = {
		'load': 'showMenuItemDialog',
		'divs': {
			0: 'dialog-add-edit-menu-item',
		},
		'params':
		{
			'data': null,
		},
		'preloader':
		{
			'divs':
			{
				0: 'show_menu_item_dialog_ajax_load_span',
			},
			'type': 2,
			'style': 3,
		}
	};

	lcp.connectionController(params, function(result)
	{
		//var res = JSON.parse(result);

		var window_width = $(window).width();
		var dialog_width = window_width * 0.8;

		$( "#dialog-add-edit-menu-item" ).dialog({
			autoOpen: false,
			/*height: 300,*/
			width: dialog_width,
			modal: false,
			close: function() {
				/*allFields.val( "" ).removeClass( "ui-state-error" );*/
			}
		});

		$('#menu_item_dialog_action').val(action);
		if (action == 'edit')
		{
			$('#menu_item_dialog_edit_id').val(data.id_menuitem);

			$('td[id^="menu_item_button_icon"]').each(function() { if ($(this).data('icon')+'.svg' == data.menu_item_button_icon) { $(this).attr('style', "background-color: #e6e6e6"); $(this).addClass('selected'); } });
			$("#menu_item_icon_color").val(data.menu_item_icon_color).trigger('focus').trigger('blur').trigger('change');
			for (var k in data.menu_item_title) $("#menu_item_title_" + k).val(data.menu_item_title[k]).trigger('change');
			for (var k in data.menu_item_subtitle) $("#menu_item_subtitle_" + k).val(data.menu_item_subtitle[k]).trigger('change');
			//$("#menu_item_show_in_hooks").val(JSON.parse(data.menu_item_show_in_hooks)).trigger('change');
			$('input[type=radio][name=menu_item_hide_on_mobile]').val([data.menu_item_hide_on_mobile]).filter('[value=' + data.menu_item_hide_on_mobile + ']').prop('checked', true).trigger('change');
			$("#menu_item_show_in_customer_groups").val(JSON.parse(data.menu_item_show_in_customer_groups)).trigger('change');
			$("#menu_item_action").val(data.menu_item_action).trigger('change');
			$("#menu_item_link").val(data.menu_item_link).trigger('change');
			$("#menu_item_target").val(data.menu_item_target).trigger('change');
			$("#menu_item_integration").val(data.menu_item_integration).trigger('change');
			$('input[type=radio][name=menu_item_working_hours_enabled]').val([data.menu_item_working_hours_enabled]).filter('[value=' + data.menu_item_working_hours_enabled + ']').prop('checked', true).trigger('change');
			
			if (lcp.isJson(data.menu_item_working_hours))
			{
				var menu_item_working_hours = JSON.parse(data.menu_item_working_hours);
				$('#monday_working_hours_slider').slider('values', 0, menu_item_working_hours.monday.min); $('#monday_working_hours_slider').slider('values', 1, menu_item_working_hours.monday.max); if (menu_item_working_hours.monday.formatted != 'Closed') { $('#monday_working_hours_checkbox').prop('checked', true).trigger('change'); }
				$('#tuesday_working_hours_slider').slider('values', 0, menu_item_working_hours.tuesday.min); $('#tuesday_working_hours_slider').slider('values', 1, menu_item_working_hours.tuesday.max); if (menu_item_working_hours.tuesday.formatted != 'Closed') { $('#tuesday_working_hours_checkbox').prop('checked', true).trigger('change'); }
				$('#wednesday_working_hours_slider').slider('values', 0, menu_item_working_hours.wednesday.min); $('#wednesday_working_hours_slider').slider('values', 1, menu_item_working_hours.wednesday.max); if (menu_item_working_hours.wednesday.formatted != 'Closed') { $('#wednesday_working_hours_checkbox').prop('checked', true).trigger('change'); }
				$('#thursday_working_hours_slider').slider('values', 0, menu_item_working_hours.thursday.min); $('#thursday_working_hours_slider').slider('values', 1, menu_item_working_hours.thursday.max); if (menu_item_working_hours.thursday.formatted != 'Closed') { $('#thursday_working_hours_checkbox').prop('checked', true).trigger('change'); }
				$('#friday_working_hours_slider').slider('values', 0, menu_item_working_hours.friday.min); $('#friday_working_hours_slider').slider('values', 1, menu_item_working_hours.friday.max); if (menu_item_working_hours.friday.formatted != 'Closed') { $('#friday_working_hours_checkbox').prop('checked', true).trigger('change'); }
				$('#saturday_working_hours_slider').slider('values', 0, menu_item_working_hours.saturday.min); $('#saturday_working_hours_slider').slider('values', 1, menu_item_working_hours.saturday.max); if (menu_item_working_hours.saturday.formatted != 'Closed') { $('#saturday_working_hours_checkbox').prop('checked', true).trigger('change'); }
				$('#sunday_working_hours_slider').slider('values', 0, menu_item_working_hours.sunday.min); $('#sunday_working_hours_slider').slider('values', 1, menu_item_working_hours.sunday.max); if (menu_item_working_hours.sunday.formatted != 'Closed') { $('#sunday_working_hours_checkbox').prop('checked', true).trigger('change'); }
			}
			$("#menu_item_custom_js").val(data.menu_item_custom_js).trigger('change');

		}

		$( "#dialog-add-edit-menu-item" ).dialog("open");

	}, true);	
};

Livechatpro.prototype.syncOnlineUsers = function(preloader)
{
	preloader = typeof(preloader) != 'undefined' ? preloader : null;

	if (lcp_init == 'front')
	{
		var data = {
			'action': 'syncOnlineUsers',
			'id_customer': lcp_id_customer || '',
			'language': window.navigator.language || window.navigator.userLanguage,
			'browser': window.navigator.userAgent,
			'current_page': window.parent.location.href,
			'timezone': new Date().getTimezoneOffset() / 60,
			'resolution': screen.width + ' x ' + screen.height,
			'referrer': window.parent.document.referrer,
			'os': window.navigator.oscpu,
			'type': 'Visitor',
			'init': lcp_init,
		};

	}
	else // back
	{
		var data = {
			'action': 'syncOnlineUsers',
			'type': 'Staff',
			'init': lcp_init,
		};
	}

	var params = {
		'load': 'syncOnlineUsers',
		'divs': null,
		'async': false,
		'params':
		{
			'data': data,
		},
		'preloader':
		{
			'divs':
			{
				0: preloader,
			},
			'type': 2,
			'style': 3,
		}
	};


	lcp.connectionController(params, function(result)
	{
		var res = JSON.parse(result);
		
		if (lcp_init == 'back')
		{
			$('#status_select').trigger('change');
		}
		else
		{
			lcp_id_visitor = res.response.id_visitor;
			lcp_chat_status = res.response.chat_status;
			lcp_visitor_in_chat = res.response.thread_details.in_chat || 'N';

			lcp.renderFrontendChatWidget(res);
		}
	});	

};



Livechatpro.prototype.sendNotification = function(ntitle, nicon, nbody, callback, ncancel, with_serviceworker)
{
	callback = typeof(callback) != 'undefined' ? callback : null;
	ncancel = typeof(ncancel) != 'undefined' ? ncancel : null;
	with_serviceworker = typeof(with_serviceworker) != 'undefined' ? with_serviceworker : true;

	console.log('notification: '+ntitle);

  	if (lcp.isIE() || !Notification) 
  	{
    	console.log('Desktop notifications not available in your browser. Try Chromium.'); 
    	return;
  	}
   
	if (Notification.permission !== "granted")
		Notification.requestPermission();
	else 
	{
		if (with_serviceworker == true)
		{
			window.navigator.serviceWorker.ready.then(function(registration) {
	      		registration.showNotification(ntitle, {
												icon: nicon,
												body: nbody,
											});
	    	});
		}
		else
		{
			var notification = new Notification(ntitle, {
				icon: nicon,
				body: nbody,
			});

			if (typeof(callback) === "function") 
				callback(notification);	

			if (ncancel != null)
			{
				setTimeout(function(){
					notification.close();
				}, ncancel);
			}
		}

	}
};



Livechatpro.prototype.popupWindow = function(url, title, w, h)
{
	var left = (screen.width / 2) - (w / 2);
	var top = (screen.height / 2) - (h / 2);
	//return setTimeout('popup_window.focus()', 1);
	return window.open(url, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);
};

Livechatpro.prototype.addToolbarBtn = function(type)
{
	if (type == 'video') $('div.btn-toolbar > ul').prepend('<li><a id="desc-module-video" class="lcp toolbar_btn" title="Module Video Tutorial" href="' + lcp_video_link + '" target="_blank"><i style="margin-top: 2px !important;" class="fa fa-youtube fa-2x"></i><div style="margin-top: 4px !important;">Module Video</div></a></li>');
	if (type == 'documentation') $('div.btn-toolbar > ul').prepend('<li><a id="desc-module-documentation" class="lcp toolbar_btn" title="Module Documentation" href="' + lcp_doc_link + '" target="_blank"><i style="margin-top: 2px !important;" class="fa fa-life-ring fa-2x"></i><div style="margin-top: 4px !important;">Documentation</div></a></li>');
	if (type == 'contact') $('div.btn-toolbar > ul').prepend('<li><a id="desc-module-contact" class="lcp toolbar_btn" title="Contact Developer" href="' + lcp_support_link + '" target="_blank"><i style="margin-top: 2px !important;" class="fa fa-code fa-2x"></i><div style="margin-top: 4px !important;">Contact Dev. (suggestions)</div></a></li>');
	if (type == 'modules') $('div.btn-toolbar > ul').prepend('<li><a id="desc-module-modules" class="lcp toolbar_btn" title="Modules by this developer" href="' + lcp_dev_modules_link + '" target="_blank"><i style="margin-top: 2px !important;" class="fa fa-puzzle-piece fa-2x"></i><div style="margin-top: 4px !important;">Dev. Modules</div></a></li>');
	if (type == 'separator') $('div.btn-toolbar > ul').prepend('<li style="line-height: 40px; vertical-align: middle; color: #222222 !important; opacity: 0.3; filter: alpha(opacity=30);">|</li>');
};

Livechatpro.prototype.showVisitorDetails = function(id_visitor)
{
	var data = {
		'id_visitor': id_visitor,
	};
	var params = {
		'load': 'showVisitorDetails',
		'divs': {
			0: 'tabs-visitordetails-details'
		},
		'params':
		{
			'data': data,
		},
		'preloader':
		{
			'divs':
			{
				0: 'statistics_ajax_load_span',
			},
			'type': 2,
			'style': 3,
		}
	};
	this.ajaxController(params, function(result) { });
};

Livechatpro.prototype.showVisitorVisitedPagesHistory = function(id_visitor)
{
	var data = {
		'id_visitor': id_visitor,
	};
	var params = {
		'load': 'showVisitorVisitedPagesHistory',
		'divs': {
			0 : 'tabs-visitordetails-visitedpageshistory',
		},
		'params':
		{
			'data': data,
		},
		'preloader':
		{
			'divs':
			{
				0: 'statistics_ajax_load_span',
			},
			'type': 2,
			'style': 3,
		}
	};
	this.ajaxController(params, function(result) { });
};

Livechatpro.prototype.convertTriggerTimeToSeconds = function(time)
{
	var seconds = 0;

	if (time == 'no') seconds = 0;
	else if (time == '10_seconds') seconds = 10;
	else if (time == '20_seconds') seconds = 20;
	else if (time == '30_seconds') seconds = 30;
	else if (time == '45_seconds') seconds = 45;
	else if (time == '1_minute') seconds = 60;
	else if (time == '2_minutes') seconds = 120;
	else if (time == '3_minutes') seconds = 180;
	else if (time == '4_minutes') seconds = 240;
	else if (time == '5_minutes') seconds = 300;
	else if (time == '10_minutes') seconds = 600;
	else if (time == '15_minutes') seconds = 900;
	else if (time == '20_minutes') seconds = 1200;
	else if (time == '30_minutes') seconds = 1800;
	else if (time == '1_hour') seconds = 3600;

	return seconds;
};




Livechatpro.prototype.generateRatingStars = function(stars, size)
{
	size = typeof(size) != 'undefined' ? size : 'big';
	var html = '';
	var full_stars = Math.floor(stars);

	/*full stars*/
	for (i = 1; i <= full_stars; i++)
		html += '<img class="lcp star'+((size == 'small') ? '-small' : '')+'" border="0" src="' + lcp_module_path + 'views/img/star-full'+((size == 'small') ? '-small' : '')+'.png" style="float:left; cursor: hand; cursor: pointer;">';

	/*half stars*/
	if (stars % 1 != 0)
	{
		var half_stars = 1;
		html += '<img class="lcp star'+((size == 'small') ? '-small' : '')+'" border="0" src="' + lcp_module_path + 'views/img/star-half'+((size == 'small') ? '-small' : '')+'.png" style="float:left; cursor: hand; cursor: pointer;">';
	}
	else
		var half_stars = 0;

	/*empty stars*/
	var empty_stars = 5 - Math.ceil(stars);
	for (i = 1; i <= empty_stars; i++)
		html += '<img class="lcp star'+((size == 'small') ? '-small' : '')+'" border="0" src="' + lcp_module_path + 'views/img/star-empty'+((size == 'small') ? '-small' : '')+'.png" style="float:left; cursor: hand; cursor: pointer;">';

	return html;
};

Livechatpro.prototype.playSound = function(type, loop, mute)
{
	type = typeof(type) != 'undefined' ? type : 'newmessage';
	loop = typeof(loop) != 'undefined' ? loop : false;
	mute = typeof(mute) != "undefined" ? mute : false;

	if (mute == false)
	{
		if (type == 'newmessage') var sound_src = lcp_module_path+'sounds/'+lcp_primary_settings.new_message_sound;
		else var sound_src = lcp_module_path+'sounds/'+lcp_primary_settings.new_chat_sound;
		
		//console.log($("#" + type).get(0).loop);
		$("#" + type).get(0).loop = loop;

		if ($("#" + type).attr('src') == '')
		{
			$("#" + type).attr('src', sound_src);
			//sound.setAttribute('autoplay', 'autoplay');
		}

		$("#" + type).get(0).play();
		//But for Chrome you cant use .play() and .pause(). You must use .Play() and .Stop()	
	}
};


Livechatpro.prototype.stopSound = function(type)
{
	type = typeof(type) != 'undefined' ? type : 'newmessage';
	try {
		$("#" + type).get(0).pause();
	} catch(e){}
};


Livechatpro.prototype.getDateTime = function(is_day, is_month, is_year, is_hour, is_minute, is_second)
{
	is_day = typeof(is_day) != 'undefined' ? is_day : true;
	is_month = typeof(is_month) != 'undefined' ? is_month : true;
	is_year = typeof(is_year) != 'undefined' ? is_year : true;
	is_hour = typeof(is_hour) != 'undefined' ? is_hour : true;
	is_minute = typeof(is_minute) != 'undefined' ? is_minute : true;
	is_second = typeof(is_second) != 'undefined' ? is_second : true;
	var now = new Date();
	var year = now.getFullYear();
	var month = now.getMonth() + 1;
	var day = now.getDate();
	var hour = now.getHours();
	var minute = now.getMinutes();
	var second = now.getSeconds();
	if (month.toString().length == 1)
	{
		var month = '0' + month;
	}
	if (day.toString().length == 1)
	{
		var day = '0' + day;
	}
	if (hour.toString().length == 1)
	{
		var hour = '0' + hour;
	}
	if (minute.toString().length == 1)
	{
		var minute = '0' + minute;
	}
	if (second.toString().length == 1)
	{
		var second = '0' + second;
	}
	/*console.log(is_day+', '+is_month+', '+is_year+', '+is_hour+', '+is_minute+', '+is_second); */
	var dateTime = '';
	if (is_day == true) dateTime += day;
	if (is_month == true) dateTime += '/' + month;
	if (is_year == true) dateTime += '/' + year;
	if (is_hour == true) dateTime += ' ' + hour;
	if (is_minute == true) dateTime += ':' + minute;
	if (is_second == true) dateTime += ':' + second;
	/*var dateTime = day+'/'+month+'/'+year+' '+hour+':'+minute+':'+second;  */
	return dateTime;
};

Livechatpro.prototype.l = function(name, prefix)
{
	prefix = typeof(prefix) != 'undefined' ? prefix : 'lcp';	

	if (lcp_lang.hasOwnProperty(name)) 
		return lcp_lang[name];
	else
	{
		console.warn('Js translation: "' + name + '" do not exists.')
		return name;
	}
};
/*
Livechatpro.prototype.checkTriggerCondition = function(text)
{
	var field1 = {
		// time / date
		'Hour of day',
		'Day of week',
		'Visitor time on page',
		'Visitor time on site',
		'Still on site',
		'Still on page',
		//location of visitor
		'Visitor ip',
		'Visitor hostname',
		'Visitor city',
		'Visitor country name',
		// location of visitor
		'Visitor previous visits',
		'Visitor previous chats',
		// page information 
		'Visitor page URL',
		'Visitor page count',
		'Visitor page title',
		'Previous page',
		// visitor information 
		'Visitor name',
		'Visitor referrer',
		'Visitor search engine',
		'Visitor search terms',
		// software / computer of visitor
		'Visitor user agent',
		'Visitor browser',
		'Visitor platform',
		// online statuses
		'Account status',
		'Visitor status',
		// chat related information
		'Visitor requesting chat',
		'Visitor served',
		'Department',
		'Message',
	};

	var field2 = {
		'Equals',
		'Not equal',
		'Less than',
		'Greater than',
		'Less than or equals to',
		'Greater than or equals to',
		'Contains',
		'Does not contain',
		'Is True',
		'Is False',
	};

	var field3 = {
		'No delay',
		'10 seconds',
		'20 seconds',
		'30 seconds',
		'45 seconds',
		'1 minute',
		'2 minutes',
		'3 minutes',
		'4 minutes',
		'5 minutes',
		'10 minutes',
		'15 minutes',
		'20 minutes',
		'30 minutes',
		'1 hour',
	};

};
*/
Livechatpro.prototype.validateInput = function(text)
{
	if (/[^a-zA-Z0-9]/.test(text))
	{
		return false;
	}
	return true;
};

Livechatpro.prototype.ucfirst = function(string)
{
	return string.charAt(0).toUpperCase() + string.slice(1);
};


Livechatpro.prototype.empty = function(mixed_var) {

  var undef, key, i, len;
  var emptyValues = [undef, null, false, 0, '', '0'];

  for (i = 0, len = emptyValues.length; i < len; i++) {
    if (mixed_var === emptyValues[i]) {
      return true;
    }
  }

  if (typeof mixed_var === 'object') {
    for (key in mixed_var) {
      //if (mixed_var.hasOwnProperty(key)) {
      return false;
      //}
    }
    return true;
  }

  return false;
};



Livechatpro.prototype.inIframe = function () {
	//return true;
	if (lcp_primary_settings.chat_type == 'Popup')
		return true;

    try {
        return window.self !== window.top;
    } catch (e) {
        return true;
    }
};


// END LCP CLASS 
/* //////////////////////////////////////////////////////////////////////////////////////////////////// */
/* //////////////////////////////////////////////////////////////////////////////////////////////////// */
/* //////////////////////////////////////////////////////////////////////////////////////////////////// */
/* //////////////////////////////////////////////////////////////////////////////////////////////////// */
/* //////////////////////////////////////////////////////////////////////////////////////////////////// */
/* //////////////////////////////////////////////////////////////////////////////////////////////////// */
/* //////////////////////////////////////////////////////////////////////////////////////////////////// */
/* //////////////////////////////////////////////////////////////////////////////////////////////////// */


var lcp = new Livechatpro();