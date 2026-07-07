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
<script>
	var lcp_init = 'back',
		lcp_dev_modules_link = "{$dev_modules_link}",
		lcp_support_link = "{$support_link}",
		lcp_doc_link = "{$doc_link}",
		lcp_video_link = "{$video_link}",
		lcp_module_name = '{$module_name}',
		lcp_module_path = '{$module_path}',
		lcp_module_url = '{$module_url}',
		lcp_ajax_token = '{$ajax_token}',
		lcp_employees_token = '{$employees_token}',
		lcp_employee_is_superadmin = '{$employee_is_superadmin}',
		lcp_db_prefix = '{$db_prefix}',
		lcp_iso_code = '{$iso_code}',
		lcp_grid_path = '{$module_url}ajax.php?token={$ajax_token}&type=',
		lcp_languages = JSON.parse('{$languages_json}'),
		lcp_primary_settings = JSON.parse('{$primary_settings_json}'),
		lcp_settings = JSON.parse('{$settings_json}');
</script>


<div class="bootstrap row">
	<div class="col-lg-2">
		<div class="list-group tabs-menu">
			<a class="list-group-item active" id="tabs-general-settings-a" href="#tabs-general-settings"><span class="fa fa-gear"></span> {lang s='General Settings'} <span id="general_settings_ajax_load_span" style="margin: 0px 5px;"></span></a>
			<a class="list-group-item" id="tabs-button-settings-a" href="#tabs-button-settings"><span class="fa fa-circle"></span> {lang s='Button Settings'}</a>
			<a class="list-group-item" id="tabs-menu-settings-a" href="#tabs-menu-settings"><span class="fa fa-bars"></span> {lang s='Menu Settings'}</a>
			<a class="list-group-item" id="tabs-prompt-messages-settings-a" href="#tabs-prompt-messages-settings"><span class="fa fa-comment"></span> {lang s='Prompt Messages Settings'}</a>
			<a class="list-group-item" id="tabs-integrations-a" href="#tabs-integrations"><span class="fa fa-puzzle-piece"></span> {lang s='Integrations'} <span id="integrations_ajax_load_span" style="margin: 0px 5px;"></span></a>
			<a class="list-group-item" id="tabs-ips-blacklist-a" href="#tabs-ips-blacklist"><span class="fa fa-ban"></span> {lang s='IPs Blacklist'}</a>
			<a class="list-group-item" id="tabs-translations-a" href="#tabs-translations"><span class="fa fa-flag"></span> {lang s='Translations'} <span id="lang_ajax_load_span" style="margin: 0px 5px;"></span></a>
			
		</div>

		<div class="lcp panel" style="line-height: 25px;">{lang s='Version:'} <b>{$module_version|escape:'quotes':'UTF-8'}</b></div>
	</div>

<div class="col-lg-10 lcp panel">

{include file="$module_templates_back_dir/tab.general_settings.tpl"}

{include file="$module_templates_back_dir/tab.button_settings.tpl"}

{include file="$module_templates_back_dir/tab.menu_settings.tpl"}

{include file="$module_templates_back_dir/tab.prompt_messages_settings.tpl"}

{include file="$module_templates_back_dir/tab.integrations.tpl"}

{include file="$module_templates_back_dir/tab.ips_blacklist.tpl"}

{include file="$module_templates_back_dir/tab.translations.tpl"}




</div>
</div>
<br>


<script type="text/javascript">
{literal}
// JSCOLOR
var jscolor={dir:lcp_module_path,bindClass:"lcp color",binding:!0,preloading:!0,install:function(){jscolor.addEvent(window,"load",jscolor.init)},init:function(){jscolor.binding&&jscolor.bind(),jscolor.preloading&&jscolor.preload()},getDir:function(){if(!jscolor.dir){var e=jscolor.detectDir();jscolor.dir=e!==!1?e:"jscolor/"}return jscolor.dir},detectDir:function(){for(var e=location.href,t=document.getElementsByTagName("base"),o=0;o<t.length;o+=1)t[o].href&&(e=t[o].href);for(var t=document.getElementsByTagName("script"),o=0;o<t.length;o+=1)if(t[o].src&&/(^|\/)jscolor\.js([?#].*)?$/i.test(t[o].src)){var r=new jscolor.URI(t[o].src),s=r.toAbsolute(e);return s.path=s.path.replace(/[^\/]+$/,""),s.query=null,s.fragment=null,s.toString()}return!1},bind:function(){for(var e=new RegExp("(^|\\s)("+jscolor.bindClass+")(\\s*(\\{[^}]*\\})|\\s|$)","i"),t=document.getElementsByTagName("input"),o=0;o<t.length;o+=1){var r;if(!t[o].color&&t[o].className&&(r=t[o].className.match(e))){var s={};if(r[4])try{s=new Function("return ("+r[4]+")")()}catch(i){}t[o].color=new jscolor.color(t[o],s)}}},preload:function(){for(var e in jscolor.imgRequire)jscolor.imgRequire.hasOwnProperty(e)&&jscolor.loadImage(e)},images:{pad:[181,101],sld:[16,101],cross:[15,15],arrow:[7,11]},imgRequire:{},imgLoaded:{},requireImage:function(e){jscolor.imgRequire[e]=!0},loadImage:function(e){jscolor.imgLoaded[e]||(jscolor.imgLoaded[e]=new Image,jscolor.imgLoaded[e].src=jscolor.getDir()+e)},fetchElement:function(e){return"string"==typeof e?document.getElementById(e):e},addEvent:function(e,t,o){e.addEventListener?e.addEventListener(t,o,!1):e.attachEvent&&e.attachEvent("on"+t,o)},fireEvent:function(e,t){if(e)if(document.createEvent){var o=document.createEvent("HTMLEvents");o.initEvent(t,!0,!0),e.dispatchEvent(o)}else if(document.createEventObject){var o=document.createEventObject();e.fireEvent("on"+t,o)}else e["on"+t]&&e["on"+t]()},getElementPos:function(e){var t=e,o=e,r=0,s=0;if(t.offsetParent)do r+=t.offsetLeft,s+=t.offsetTop;while(t=t.offsetParent);for(;(o=o.parentNode)&&"BODY"!==o.nodeName.toUpperCase();)r-=o.scrollLeft,s-=o.scrollTop;return[r,s]},getElementSize:function(e){return[e.offsetWidth,e.offsetHeight]},getRelMousePos:function(e){var t=0,o=0;return e||(e=window.event),"number"==typeof e.offsetX?(t=e.offsetX,o=e.offsetY):"number"==typeof e.layerX&&(t=e.layerX,o=e.layerY),{x:t,y:o}},getViewPos:function(){return"number"==typeof window.pageYOffset?[window.pageXOffset,window.pageYOffset]:document.body&&(document.body.scrollLeft||document.body.scrollTop)?[document.body.scrollLeft,document.body.scrollTop]:document.documentElement&&(document.documentElement.scrollLeft||document.documentElement.scrollTop)?[document.documentElement.scrollLeft,document.documentElement.scrollTop]:[0,0]},getViewSize:function(){return"number"==typeof window.innerWidth?[window.innerWidth,window.innerHeight]:document.body&&(document.body.clientWidth||document.body.clientHeight)?[document.body.clientWidth,document.body.clientHeight]:document.documentElement&&(document.documentElement.clientWidth||document.documentElement.clientHeight)?[document.documentElement.clientWidth,document.documentElement.clientHeight]:[0,0]},URI:function(e){function t(e){for(var t="";e;)if("../"===e.substr(0,3)||"./"===e.substr(0,2))e=e.replace(/^\.+/,"").substr(1);else if("/./"===e.substr(0,3)||"/."===e)e="/"+e.substr(3);else if("/../"===e.substr(0,4)||"/.."===e)e="/"+e.substr(4),t=t.replace(/\/?[^\/]*$/,"");else if("."===e||".."===e)e="";else{var o=e.match(/^\/?[^\/]*/)[0];e=e.substr(o.length),t+=o}return t}this.scheme=null,this.authority=null,this.path="",this.query=null,this.fragment=null,this.parse=function(e){var t=e.match(/^(([A-Za-z][0-9A-Za-z+.-]*)(:))?((\/\/)([^\/?#]*))?([^?#]*)((\?)([^#]*))?((#)(.*))?/);return this.scheme=t[3]?t[2]:null,this.authority=t[5]?t[6]:null,this.path=t[7],this.query=t[9]?t[10]:null,this.fragment=t[12]?t[13]:null,this},this.toString=function(){var e="";return null!==this.scheme&&(e=e+this.scheme+":"),null!==this.authority&&(e=e+"//"+this.authority),null!==this.path&&(e+=this.path),null!==this.query&&(e=e+"?"+this.query),null!==this.fragment&&(e=e+"#"+this.fragment),e},this.toAbsolute=function(e){var e=new jscolor.URI(e),o=this,r=new jscolor.URI;return null===e.scheme?!1:(null!==o.scheme&&o.scheme.toLowerCase()===e.scheme.toLowerCase()&&(o.scheme=null),null!==o.scheme?(r.scheme=o.scheme,r.authority=o.authority,r.path=t(o.path),r.query=o.query):(null!==o.authority?(r.authority=o.authority,r.path=t(o.path),r.query=o.query):(""===o.path?(r.path=e.path,null!==o.query?r.query=o.query:r.query=e.query):("/"===o.path.substr(0,1)?r.path=t(o.path):(null!==e.authority&&""===e.path?r.path="/"+o.path:r.path=e.path.replace(/[^\/]+$/,"")+o.path,r.path=t(r.path)),r.query=o.query),r.authority=e.authority),r.scheme=e.scheme),r.fragment=o.fragment,r)},e&&this.parse(e)},color:function(e,t){function o(e,t,o){var r=Math.min(Math.min(e,t),o),s=Math.max(Math.max(e,t),o),i=s-r;if(0===i)return[null,0,s];var n=e===r?3+(o-t)/i:t===r?5+(e-o)/i:1+(t-e)/i;return[6===n?0:n,i/s,s]}function r(e,t,o){if(null===e)return[o,o,o];var r=Math.floor(e),s=r%2?e-r:1-(e-r),i=o*(1-t),n=o*(1-t*s);switch(r){case 6:case 0:return[o,n,i];case 1:return[n,o,i];case 2:return[i,o,n];case 3:return[i,n,o];case 4:return[n,i,o];case 5:return[o,i,n]}}function s(){delete jscolor.picker.owner,document.getElementsByTagName("body")[0].removeChild(jscolor.picker.boxB)}function i(t,o){function r(){var e=f.pickerInsetColor.split(/\s+/),t=e.length<2?e[0]:e[1]+" "+e[0]+" "+e[0]+" "+e[1];h.btn.style.borderColor=t}if(!jscolor.picker){jscolor.picker={box:document.createElement("div"),boxB:document.createElement("div"),pad:document.createElement("div"),padB:document.createElement("div"),padM:document.createElement("div"),sld:document.createElement("div"),sldB:document.createElement("div"),sldM:document.createElement("div"),btn:document.createElement("div"),btnS:document.createElement("span"),btnT:document.createTextNode(f.pickerCloseText)};for(var s=0,i=4;s<jscolor.images.sld[1];s+=i){var a=document.createElement("div");a.style.height=i+"px",a.style.fontSize="1px",a.style.lineHeight="0",jscolor.picker.sld.appendChild(a)}jscolor.picker.sldB.appendChild(jscolor.picker.sld),jscolor.picker.box.appendChild(jscolor.picker.sldB),jscolor.picker.box.appendChild(jscolor.picker.sldM),jscolor.picker.padB.appendChild(jscolor.picker.pad),jscolor.picker.box.appendChild(jscolor.picker.padB),jscolor.picker.box.appendChild(jscolor.picker.padM),jscolor.picker.btnS.appendChild(jscolor.picker.btnT),jscolor.picker.btn.appendChild(jscolor.picker.btnS),jscolor.picker.box.appendChild(jscolor.picker.btn),jscolor.picker.boxB.appendChild(jscolor.picker.box)}var h=jscolor.picker;if(h.box.onmouseup=h.box.onmouseout=function(){e.focus()},h.box.onmousedown=function(){y=!0},h.box.onmousemove=function(e){(j||x)&&(j&&d(e),x&&p(e),document.selection?document.selection.empty():window.getSelection&&window.getSelection().removeAllRanges(),m())},"ontouchstart"in window){var u=function(e){var t={offsetX:e.touches[0].pageX-w.X,offsetY:e.touches[0].pageY-w.Y};(j||x)&&(j&&d(t),x&&p(t),m()),e.stopPropagation(),e.preventDefault()};h.box.removeEventListener("touchmove",u,!1),h.box.addEventListener("touchmove",u,!1)}h.padM.onmouseup=h.padM.onmouseout=function(){j&&(j=!1,jscolor.fireEvent(k,"change"))},h.padM.onmousedown=function(e){switch(b){case 0:0===f.hsv[2]&&f.fromHSV(null,null,1);break;case 1:0===f.hsv[1]&&f.fromHSV(null,1,null)}x=!1,j=!0,d(e),m()},"ontouchstart"in window&&h.padM.addEventListener("touchstart",function(e){w={X:e.target.offsetParent.offsetLeft,Y:e.target.offsetParent.offsetTop},this.onmousedown({offsetX:e.touches[0].pageX-w.X,offsetY:e.touches[0].pageY-w.Y})}),h.sldM.onmouseup=h.sldM.onmouseout=function(){x&&(x=!1,jscolor.fireEvent(k,"change"))},h.sldM.onmousedown=function(e){j=!1,x=!0,p(e),m()},"ontouchstart"in window&&h.sldM.addEventListener("touchstart",function(e){w={X:e.target.offsetParent.offsetLeft,Y:e.target.offsetParent.offsetTop},this.onmousedown({offsetX:e.touches[0].pageX-w.X,offsetY:e.touches[0].pageY-w.Y})});var g=n(f);h.box.style.width=g[0]+"px",h.box.style.height=g[1]+"px",h.boxB.style.position="absolute",h.boxB.style.clear="both",h.boxB.style.left=t+"px",h.boxB.style.top=o+"px",h.boxB.style.zIndex=f.pickerZIndex,h.boxB.style.border=f.pickerBorder+"px solid",h.boxB.style.borderColor=f.pickerBorderColor,h.boxB.style.background=f.pickerFaceColor,h.pad.style.width=jscolor.images.pad[0]+"px",h.pad.style.height=jscolor.images.pad[1]+"px",h.padB.style.position="absolute",h.padB.style.left=f.pickerFace+"px",h.padB.style.top=f.pickerFace+"px",h.padB.style.border=f.pickerInset+"px solid",h.padB.style.borderColor=f.pickerInsetColor,h.padM.style.position="absolute",h.padM.style.left="0",h.padM.style.top="0",h.padM.style.width=f.pickerFace+2*f.pickerInset+jscolor.images.pad[0]+jscolor.images.arrow[0]+"px",h.padM.style.height=h.box.style.height,h.padM.style.cursor="crosshair",h.sld.style.overflow="hidden",h.sld.style.width=jscolor.images.sld[0]+"px",h.sld.style.height=jscolor.images.sld[1]+"px",h.sldB.style.display=f.slider?"block":"none",h.sldB.style.position="absolute",h.sldB.style.right=f.pickerFace+"px",h.sldB.style.top=f.pickerFace+"px",h.sldB.style.border=f.pickerInset+"px solid",h.sldB.style.borderColor=f.pickerInsetColor,h.sldM.style.display=f.slider?"block":"none",h.sldM.style.position="absolute",h.sldM.style.right="0",h.sldM.style.top="0",h.sldM.style.width=jscolor.images.sld[0]+jscolor.images.arrow[0]+f.pickerFace+2*f.pickerInset+"px",h.sldM.style.height=h.box.style.height;try{h.sldM.style.cursor="pointer"}catch(v){h.sldM.style.cursor="hand"}h.btn.style.display=f.pickerClosable?"block":"none",h.btn.style.position="absolute",h.btn.style.left=f.pickerFace+"px",h.btn.style.bottom=f.pickerFace+"px",h.btn.style.padding="0 15px",h.btn.style.height="18px",h.btn.style.border=f.pickerInset+"px solid",r(),h.btn.style.color=f.pickerButtonColor,h.btn.style.font="12px sans-serif",h.btn.style.textAlign="center";try{h.btn.style.cursor="pointer"}catch(v){h.btn.style.cursor="hand"}switch(h.btn.onmousedown=function(){f.hidePicker()},h.btnS.style.lineHeight=h.btn.style.height,b){case 0:var M="views/img/jscolor/hs.png";break;case 1:var M="views/img/jscolor/hv.png"}h.padM.style.backgroundImage="url('"+jscolor.getDir()+"views/img/jscolor/cross.gif')",h.padM.style.backgroundRepeat="no-repeat",h.sldM.style.backgroundImage="url('"+jscolor.getDir()+"views/img/jscolor/arrow.gif')",h.sldM.style.backgroundRepeat="no-repeat",h.pad.style.backgroundImage="url('"+jscolor.getDir()+M+"')",h.pad.style.backgroundRepeat="no-repeat",h.pad.style.backgroundPosition="0 0",l(),c(),jscolor.picker.owner=f,document.getElementsByTagName("body")[0].appendChild(h.boxB)}function n(e){var t=[2*e.pickerInset+2*e.pickerFace+jscolor.images.pad[0]+(e.slider?2*e.pickerInset+2*jscolor.images.arrow[0]+jscolor.images.sld[0]:0),e.pickerClosable?4*e.pickerInset+3*e.pickerFace+jscolor.images.pad[1]+e.pickerButtonHeight:2*e.pickerInset+2*e.pickerFace+jscolor.images.pad[1]];return t}function l(){switch(b){case 0:var e=1;break;case 1:var e=2}var t=Math.round(f.hsv[0]/6*(jscolor.images.pad[0]-1)),o=Math.round((1-f.hsv[e])*(jscolor.images.pad[1]-1));jscolor.picker.padM.style.backgroundPosition=f.pickerFace+f.pickerInset+t-Math.floor(jscolor.images.cross[0]/2)+"px "+(f.pickerFace+f.pickerInset+o-Math.floor(jscolor.images.cross[1]/2))+"px";var s=jscolor.picker.sld.childNodes;switch(b){case 0:for(var i=r(f.hsv[0],f.hsv[1],1),n=0;n<s.length;n+=1)s[n].style.backgroundColor="rgb("+i[0]*(1-n/s.length)*100+"%,"+i[1]*(1-n/s.length)*100+"%,"+i[2]*(1-n/s.length)*100+"%)";break;case 1:var i,l,c=[f.hsv[2],0,0],n=Math.floor(f.hsv[0]),a=n%2?f.hsv[0]-n:1-(f.hsv[0]-n);switch(n){case 6:case 0:i=[0,1,2];break;case 1:i=[1,0,2];break;case 2:i=[2,0,1];break;case 3:i=[2,1,0];break;case 4:i=[1,2,0];break;case 5:i=[0,2,1]}for(var n=0;n<s.length;n+=1)l=1-1/(s.length-1)*n,c[1]=c[0]*(1-l*a),c[2]=c[0]*(1-l),s[n].style.backgroundColor="rgb("+100*c[i[0]]+"%,"+100*c[i[1]]+"%,"+100*c[i[2]]+"%)"}}function c(){switch(b){case 0:var e=2;break;case 1:var e=1}var t=Math.round((1-f.hsv[e])*(jscolor.images.sld[1]-1));jscolor.picker.sldM.style.backgroundPosition="0 "+(f.pickerFace+f.pickerInset+t-Math.floor(jscolor.images.arrow[1]/2))+"px"}function a(){return jscolor.picker&&jscolor.picker.owner===f}function h(){k===e&&f.importColor(),f.pickerOnfocus&&f.hidePicker()}function u(){k!==e&&f.importColor()}function d(e){var t=jscolor.getRelMousePos(e),o=t.x-f.pickerFace-f.pickerInset,r=t.y-f.pickerFace-f.pickerInset;switch(b){case 0:f.fromHSV(o*(6/(jscolor.images.pad[0]-1)),1-r/(jscolor.images.pad[1]-1),null,I);break;case 1:f.fromHSV(o*(6/(jscolor.images.pad[0]-1)),null,1-r/(jscolor.images.pad[1]-1),I)}}function p(e){var t=jscolor.getRelMousePos(e),o=t.y-f.pickerFace-f.pickerInset;switch(b){case 0:f.fromHSV(null,null,1-o/(jscolor.images.sld[1]-1),E);break;case 1:f.fromHSV(null,1-o/(jscolor.images.sld[1]-1),null,E)}}function m(){if(f.onImmediateChange){var e;e="string"==typeof f.onImmediateChange?new Function(f.onImmediateChange):f.onImmediateChange,e.call(f)}}this.required=!0,this.adjust=!0,this.hash=!1,this.caps=!0,this.slider=!0,this.valueElement=e,this.styleElement=e,this.onImmediateChange=null,this.hsv=[0,0,1],this.rgb=[1,1,1],this.minH=0,this.maxH=6,this.minS=0,this.maxS=1,this.minV=0,this.maxV=1,this.pickerOnfocus=!0,this.pickerMode="HSV",this.pickerPosition="bottom",this.pickerSmartPosition=!0,this.pickerButtonHeight=20,this.pickerClosable=!1,this.pickerCloseText="Close",this.pickerButtonColor="ButtonText",this.pickerFace=10,this.pickerFaceColor="ThreeDFace",this.pickerBorder=1,this.pickerBorderColor="ThreeDHighlight ThreeDShadow ThreeDShadow ThreeDHighlight",this.pickerInset=1,this.pickerInsetColor="ThreeDShadow ThreeDHighlight ThreeDHighlight ThreeDShadow",this.pickerZIndex=1e4;for(var g in t)t.hasOwnProperty(g)&&(this[g]=t[g]);this.hidePicker=function(){a()&&s()},this.showPicker=function(){if(!a()){var t,o,r,s=jscolor.getElementPos(e),l=jscolor.getElementSize(e),c=jscolor.getViewPos(),h=jscolor.getViewSize(),u=n(this);switch(this.pickerPosition.toLowerCase()){case"left":t=1,o=0,r=-1;break;case"right":t=1,o=0,r=1;break;case"top":t=0,o=1,r=-1;break;default:t=0,o=1,r=1}var d=(l[o]+u[o])/2;if(this.pickerSmartPosition)var p=[-c[t]+s[t]+u[t]>h[t]&&-c[t]+s[t]+l[t]/2>h[t]/2&&s[t]+l[t]-u[t]>=0?s[t]+l[t]-u[t]:s[t],-c[o]+s[o]+l[o]+u[o]-d+d*r>h[o]?-c[o]+s[o]+l[o]/2>h[o]/2&&s[o]+l[o]-d-d*r>=0?s[o]+l[o]-d-d*r:s[o]+l[o]-d+d*r:s[o]+l[o]-d+d*r>=0?s[o]+l[o]-d+d*r:s[o]+l[o]-d-d*r];else var p=[s[t],s[o]+l[o]-d+d*r];i(p[t],p[o])}},this.importColor=function(){k?this.adjust?!this.required&&/^\s*$/.test(k.value)?(k.value="",v.style.backgroundImage=v.jscStyle.backgroundImage,v.style.backgroundColor=v.jscStyle.backgroundColor,v.style.color=v.jscStyle.color,this.exportColor(M|C)):this.fromString(k.value)||this.exportColor():this.fromString(k.value,M)||(v.style.backgroundImage=v.jscStyle.backgroundImage,v.style.backgroundColor=v.jscStyle.backgroundColor,v.style.color=v.jscStyle.color,this.exportColor(M|C)):this.exportColor()},this.exportColor=function(e){if(!(e&M)&&k){var t=this.toString();this.caps&&(t=t.toUpperCase()),this.hash&&(t="#"+t),k.value=t}e&C||!v||(v.style.backgroundImage="none",v.style.backgroundColor="#"+this.toString(),v.style.color=.213*this.rgb[0]+.715*this.rgb[1]+.072*this.rgb[2]<.5?"#FFF":"#000"),e&E||!a()||l(),e&I||!a()||c()},this.fromHSV=function(e,t,o,s){null!==e&&(e=Math.max(0,this.minH,Math.min(6,this.maxH,e))),null!==t&&(t=Math.max(0,this.minS,Math.min(1,this.maxS,t))),null!==o&&(o=Math.max(0,this.minV,Math.min(1,this.maxV,o))),this.rgb=r(null===e?this.hsv[0]:this.hsv[0]=e,null===t?this.hsv[1]:this.hsv[1]=t,null===o?this.hsv[2]:this.hsv[2]=o),this.exportColor(s)},this.fromRGB=function(e,t,s,i){null!==e&&(e=Math.max(0,Math.min(1,e))),null!==t&&(t=Math.max(0,Math.min(1,t))),null!==s&&(s=Math.max(0,Math.min(1,s)));var n=o(null===e?this.rgb[0]:e,null===t?this.rgb[1]:t,null===s?this.rgb[2]:s);null!==n[0]&&(this.hsv[0]=Math.max(0,this.minH,Math.min(6,this.maxH,n[0]))),0!==n[2]&&(this.hsv[1]=null===n[1]?null:Math.max(0,this.minS,Math.min(1,this.maxS,n[1]))),this.hsv[2]=null===n[2]?null:Math.max(0,this.minV,Math.min(1,this.maxV,n[2]));var l=r(this.hsv[0],this.hsv[1],this.hsv[2]);this.rgb[0]=l[0],this.rgb[1]=l[1],this.rgb[2]=l[2],this.exportColor(i)},this.fromString=function(e,t){var o=e.match(/^\W*([0-9A-F]{3}([0-9A-F]{3})?)\W*$/i);return o?(6===o[1].length?this.fromRGB(parseInt(o[1].substr(0,2),16)/255,parseInt(o[1].substr(2,2),16)/255,parseInt(o[1].substr(4,2),16)/255,t):this.fromRGB(parseInt(o[1].charAt(0)+o[1].charAt(0),16)/255,parseInt(o[1].charAt(1)+o[1].charAt(1),16)/255,parseInt(o[1].charAt(2)+o[1].charAt(2),16)/255,t),!0):!1},this.toString=function(){return(256|Math.round(255*this.rgb[0])).toString(16).substr(1)+(256|Math.round(255*this.rgb[1])).toString(16).substr(1)+(256|Math.round(255*this.rgb[2])).toString(16).substr(1)};var f=this,b="hvs"===this.pickerMode.toLowerCase()?1:0,y=!1,k=jscolor.fetchElement(this.valueElement),v=jscolor.fetchElement(this.styleElement),j=!1,x=!1,w={},M=1,C=2,E=4,I=8;if(jscolor.addEvent(e,"focus",function(){f.pickerOnfocus&&f.showPicker()}),jscolor.addEvent(e,"blur",function(){y?y=!1:window.setTimeout(function(){y||h(),y=!1},0)}),k){var S=function(){f.fromString(k.value,M),m()};jscolor.addEvent(k,"keyup",S),jscolor.addEvent(k,"input",S),jscolor.addEvent(k,"blur",u),k.setAttribute("autocomplete","off")}switch(v&&(v.jscStyle={backgroundImage:v.style.backgroundImage,backgroundColor:v.style.backgroundColor,color:v.style.color}),b){case 0:jscolor.requireImage("views/img/jscolor/hs.png");break;case 1:jscolor.requireImage("views/img/jscolor/hv.png")}jscolor.requireImage("views/img/jscolor/cross.gif"),jscolor.requireImage("views/img/jscolor/arrow.gif"),this.importColor()}};jscolor.install();
	
$(document).ready(function()
{

	var data = {
		'type': 'all',
	};

	var params = {
		'load': 'getSettings',
		'divs': null,
		'params':
		{
			'data': data,
		},
		'preloader':
		{
			'divs':
			{
				0: 'general_settings_ajax_load_span',
			},
			'type': 2,
			'style': 3,
		}
	};
	lcp.ajaxController(params, function(result)
	{
			var res = JSON.parse(result);
			//console.log(res);
			// general settings
			$('input[type=radio][name=whatsapp_button_in_customers_list]').val([res.whatsapp_button_in_customers_list]).filter('[value=' + res.whatsapp_button_in_customers_list + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=browser_notifications_on_new_visitors]').val([res.browser_notifications_on_new_visitors]).filter('[value=' + res.browser_notifications_on_new_visitors + ']').prop('checked', true).trigger('change');
		
			// button settings
			$('td[id^="button_icon"]').each(function() { if ($(this).data('icon')+'.svg' == res.button_icon) { $(this).attr('style', "background-color: #e6e6e6"); $(this).addClass('selected'); } });
			$("#button_color").val(res.button_color).trigger('focus').trigger('blur').trigger('change');
			$("#button_size").val(res.button_size).trigger('change');
			$("#button_orientation").val(res.button_orientation).trigger('change');
			$("#button_offset_x").val(res.button_offset_x).trigger('change');
			$("#button_offset_y").val(res.button_offset_y).trigger('change');
			$("#button_pulsate_speed").val(res.button_pulsate_speed).trigger('change');
			$("#button_icon_slide_speed").val(res.button_icon_slide_speed).trigger('change');
			$('input[type=radio][name=button_enable_drag]').val([res.button_enable_drag]).filter('[value=' + res.button_enable_drag + ']').prop('checked', true).trigger('change');
		
			// menu settings
			$("#menu_size").val(res.menu_size).trigger('change');
			$("#menu_width").val(res.menu_width).trigger('change');
			$("#menu_item_style").val(res.menu_item_style).trigger('change');
			$("#menu_item_border").val(res.menu_item_border).trigger('change');
			$("#menu_item_border_color").val(res.menu_item_border_color).trigger('focus').trigger('blur').trigger('change');
			$('input[type=radio][name=menu_show_header]').val([res.menu_show_header]).filter('[value=' + res.menu_show_header + ']').prop('checked', true).trigger('change');
			for (var k in res.menu_header_text) $("#menu_header_text_" + k).val(res.menu_header_text[k]).trigger('change');
			$('input[type=radio][name=menu_show_close_button_in_header]').val([res.menu_show_close_button_in_header]).filter('[value=' + res.menu_show_close_button_in_header + ']').prop('checked', true).trigger('change');
			$("#menu_close_button_background_color").val(res.menu_close_button_background_color).trigger('focus').trigger('blur').trigger('change');
			$("#menu_close_button_foreground_color").val(res.menu_close_button_foreground_color).trigger('focus').trigger('blur').trigger('change');
			$("#menu_background_color").val(res.menu_background_color).trigger('focus').trigger('blur').trigger('change');
			$("#menu_item_title_color").val(res.menu_item_title_color).trigger('focus').trigger('blur').trigger('change');
			$("#menu_item_subtitle_color").val(res.menu_item_subtitle_color).trigger('focus').trigger('blur').trigger('change');
			$("#menu_hovered_item_background_color").val(res.menu_hovered_item_background_color).trigger('focus').trigger('blur').trigger('change');
			$("#menu_hovered_item_title_color").val(res.menu_hovered_item_title_color).trigger('focus').trigger('blur').trigger('change');
			$("#menu_hovered_item_subtitle_color").val(res.menu_hovered_item_subtitle_color).trigger('focus').trigger('blur').trigger('change');
			$("#menu_shadow_size").val(res.menu_shadow_size).trigger('change');
			$("#menu_shadow_opacity").val(res.menu_shadow_opacity).trigger('change');

			// prompt messages settings
			$('input[type=radio][name=prompt_messages_enabled]').val([res.prompt_messages_enabled]).filter('[value=' + res.prompt_messages_enabled + ']').prop('checked', true).trigger('change');
			$("#prompt_delay_first_message").val(res.prompt_delay_first_message).trigger('change');
			$('input[type=radio][name=prompt_loop_messages]').val([res.prompt_loop_messages]).filter('[value=' + res.prompt_loop_messages + ']').prop('checked', true).trigger('change');
			$("#prompt_typing_animation_time").val(res.prompt_typing_animation_time).trigger('change');
			$("#prompt_message_show_time").val(res.prompt_message_show_time).trigger('change');
			$('input[type=radio][name=prompt_show_on_page_refresh_after_closed]').val([res.prompt_show_on_page_refresh_after_closed]).filter('[value=' + res.prompt_show_on_page_refresh_after_closed + ']').prop('checked', true).trigger('change');
		
			// integrations settings
			$('input[type=radio][name=enable_standalone_integration]').val([res.enable_standalone_integration]).filter('[value=' + res.enable_standalone_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_tawkto_integration]').val([res.enable_tawkto_integration]).filter('[value=' + res.enable_tawkto_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_facebookmessenger_integration]').val([res.enable_facebookmessenger_integration]).filter('[value=' + res.enable_facebookmessenger_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_smartsupp_integration]').val([res.enable_smartsupp_integration]).filter('[value=' + res.enable_smartsupp_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_crisp_integration]').val([res.enable_crisp_integration]).filter('[value=' + res.enable_crisp_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_intercom_integration]').val([res.enable_intercom_integration]).filter('[value=' + res.enable_intercom_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_vk_integration]').val([res.enable_vk_integration]).filter('[value=' + res.enable_vk_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_zendesk_integration]').val([res.enable_zendesk_integration]).filter('[value=' + res.enable_zendesk_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_skype_integration]').val([res.enable_skype_integration]).filter('[value=' + res.enable_skype_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_zalo_integration]').val([res.enable_zalo_integration]).filter('[value=' + res.enable_zalo_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_livehelper_integration]').val([res.enable_livehelper_integration]).filter('[value=' + res.enable_livehelper_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_livechat_integration]').val([res.enable_livechat_integration]).filter('[value=' + res.enable_livechat_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_tidio_integration]').val([res.enable_tidio_integration]).filter('[value=' + res.enable_tidio_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_livezilla_integration]').val([res.enable_livezilla_integration]).filter('[value=' + res.enable_livezilla_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_jivosite_integration]').val([res.enable_jivosite_integration]).filter('[value=' + res.enable_jivosite_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_zoho_integration]').val([res.enable_zoho_integration]).filter('[value=' + res.enable_zoho_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_freshchat_integration]').val([res.enable_freshchat_integration]).filter('[value=' + res.enable_freshchat_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_phplive_integration]').val([res.enable_phplive_integration]).filter('[value=' + res.enable_phplive_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_paldesk_integration]').val([res.enable_paldesk_integration]).filter('[value=' + res.enable_paldesk_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_hubspot_integration]').val([res.enable_hubspot_integration]).filter('[value=' + res.enable_hubspot_integration + ']').prop('checked', true).trigger('change');
			$('input[type=radio][name=enable_socialintents_integration]').val([res.enable_socialintents_integration]).filter('[value=' + res.enable_socialintents_integration + ']').prop('checked', true).trigger('change');


		$('[id$="_languages"]').each(function() {
			$(this).val($(this).find('option:first').val()).trigger('change');
		});

	});


	// add buttons
	lcp.addToolbarBtn('separator');
	lcp.addToolbarBtn('video');
	lcp.addToolbarBtn('documentation');
	lcp.addToolbarBtn('contact');
	lcp.addToolbarBtn('modules');


	lcp.initUploadifive({
		'id_file_input': '#shop_avatar_upload',
		'location': 'avatars',
		'button_text': lcp.l('Upload'),
		'width': 100,
	}, function(data) {
		$("#shop_avatar_img, \
			#preview_offline_subheader_logo_img, \
			#preview_online_subheader_logo_img, \
			#popup_preview_offline_subheader_logo_img, \
			#popup_preview_online_subheader_logo_img, \
			#preview_chatting_subheader_logo_img").attr('src', lcp_module_path + 'views/img/avatars/'+data).data('shop_avatar', data);
	});

	$('[id$="_languages"]').on('change', function()
	{
		var field = $(this).attr('id').split('_languages')[0];
		var iso_code = $(this).find('option:selected').text();
		$('[id^="' + field + '"]').hide();
		$('#' + field + '_' + iso_code).show();
		$(this).show();
		$('#' + field + '_' + iso_code).trigger('change'); //ca sa se schimbe in preview

	});


	$(".tabs-menu a").click(function(event) {

        event.preventDefault();
        $(this).siblings().removeClass("active");
        $(this).addClass("active");
        var tab = $(this).attr("href");
        $(".tab-content").not(tab).css("display", "none");
        $(tab).fadeIn();
    });

	$('#tabs-translations-a').on('click', function() {
 		$('#translations').trigger('change');
 	});
 	
 	

});
{/literal}
</script>


