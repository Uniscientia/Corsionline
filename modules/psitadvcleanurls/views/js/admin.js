/**
 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 */

var psitau = psitau || {};

$(document).ready(function(){

    var psitau_menu_html = '';
    if ($("div#header ul#menu").html())
    {
        //1.5
        psitau_menu_html = '<li id="maintabpsitau" class="maintab submenu_size"><a class="title" href="'+psitau.menu_button_url+'"><img alt="" src="../img/t/AdminWebservice.gif">'+psitau.menu_button_text+'</a></li>';
        $('div#header ul#menu').append(psitau_menu_html);
    }
    else if ($("nav#nav-sidebar ul.menu").html())
    {
        //1.6 side
        psitau_menu_html = '<li id="maintabpsitau" class="maintab"><a class="title" href="'+psitau.menu_button_url+'"><i class="icon-AdminShopUrl"></i> <span>'+psitau.menu_button_text+'</span></a></li>';
        $('nav#nav-sidebar ul.menu').append(psitau_menu_html);
    }
    else if ($("nav#nav-topbar ul.menu").html())
    {
        //1.6 top
        psitau_menu_html = '<li id="maintabpsitau" class="maintab"><a class="title" href="'+psitau.menu_button_url+'"><i class="icon-AdminShopUrl"></i> <span>'+psitau.menu_button_text+'</span></a></li>';
        $('nav#nav-topbar ul.menu').append(psitau_menu_html);
    }
    else if ($("nav.nav-bar ul.main-menu").html())
    {
        //1.7 symfony
        psitau_menu_html = '<li id="maintabpsitau" class="link-levelone"><a class="link" href="'+psitau.menu_button_url+'"><i class="material-icons">link</i> <span>'+psitau.menu_button_text+'</span></a></li>';
        $('nav.nav-bar ul.main-menu').append(psitau_menu_html);
    }
});
