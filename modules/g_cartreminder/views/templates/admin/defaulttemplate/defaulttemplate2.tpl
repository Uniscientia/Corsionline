{*
* Do not edit the file if you want to upgrade the module in future.
* 
* @author    Globo Jsc <contact@globosoftware.net>
* @copyright 2017 Globo., Jsc
* @link	     http://www.globosoftware.net
* @license   please read license in file license.txt
*/
*} 

<div  style="padding: 30px 0px; background: #FFFFFF; width: 100%; background-color: rgb(223, 227, 232);">
    <table class="table table-mail" style="max-width:600px;margin-top: 10px; background: #FFFFFF;" align="center">
        <tbody>
            <tr>
                <td align="center" style="padding: 7px 0; background: #FFFFFF;">
                    <table  style="max-width: 600px;" class="table content" align="center" cellpadding="0" cellspacing="0" border="0">
                        <tbody>
                            <tr>
                                <td width="100%" align="center" style="background: #FFFFFF; border-collapse: collapse;">
                                    <div style="margin: auto; background: #FFFFFF; width: 75%;">
                                        <table border="0" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-collapse: collapse; width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td align="center" class="logo" style="padding: 25px 0 25px 0px; border: none; background: #FFFFFF;">
                                                        <a title="{literal}{shop_name}{/literal}" href="%7Bshop_url%7D" style="color: #337ff1;"> <img src="{literal}{shop_logo}{/literal}" alt="{literal}{shop_name}{/literal}" /> </a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td width="100%" align="center" class="full_width" style="border-collapse: collapse; background: #FFFFFF;">
                                    <div style="margin: auto; width: 100%;">
                                        <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td class="grid_block" style="padding: 5px 15px 5px 15px; border-collapse: collapse; border: none; background: #FFFFFF; text-align: center;">
                                                        <h2 style="font-size: 20px; font-weight: bold; margin: 0px 0px 10px;">Your order was not processed</h2>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td width="100%" align="center" class="full_width" style="border-collapse: collapse; background: #FFFFFF;">
                                    <div style="margin: auto; width: 100%;">
                                        <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td class="grid_block" style="padding: 25px 15px 25px 15px; border-collapse: collapse; border: none; background: #FFFFFF;">
                                                        <h3 style="font-size: 14px; font-weight: 500; margin: 0px 0px 10px;">HI {literal}{customer_firstname}{/literal} {literal}{customer_lastname}{/literal} ,</h3>
                                                        <div style="font-size: 14px; line-height: 24px; margin: 0px;">Thanks for choosing {literal}{shop_name}{/literal} You've placed items in your shopping cart, but didn't complete checkout. </div>
                                                        <div style="font-size: 14px; line-height: 24px; margin: 0px;">We saved your cart for you , so none of your items run out</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td width="100%" align="center" class="full_width" style="border-collapse: collapse; background: #F0F4FD;">
                                    <div style="margin: auto; width: 75%;">
                                        <table border="0" bgcolor="#FFDA48" cellpadding="0" cellspacing="0" style="background-color: #f0f4fd; border-collapse: collapse; width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td class="grid_block" style="padding: 25px 15px 25px 15px; border-collapse: collapse; background-color: #f0f4fd; border: none;" align="center" valign="middle">
                                                        <h2 style="font-size: 16px; font-weight: 600; margin: 0px 0px 10px; color: #5383ee;">Your shopping cart has been reserved for 20 minutes!</h2>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td width="100%" align="center" class="full_width" style="border-collapse: collapse; background: #FFFFFF;">
                                    <div style="margin: auto; width: 100%;">
                                        <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td class="grid_block" style="padding: 25px 15px 25px 15px; border-collapse: collapse; border: none; background: #FFFFFF;">
                                                        <h4 style="font-size: 14px; margin: 0px 0px 10px; text-align: left; color: #777777;">Items in your cart:</h4>
                                                        <div style="font-size: 14px;">{literal}{cart_product_1}{/literal}</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td width="100%" align="center" class="full_width" style="border-top: 1px solid #E5E7EA; border-collapse: collapse; background: #FFFFFF;">
                                    <div style="margin: auto; width: 100%;">
                                        <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; width: 100%; font-size: 16px;">
                                            <tbody>
                                                <tr>
                                                    <td class="grid_block" style="padding: 25px 15px 25px 15px; border-collapse: collapse; border: none; background: #FFFFFF;">
                                                        <table style="border-collapse: collapse; border-spacing: 0px; float: right;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="text-align: right; width: 50%;"><strong class="strong_item">Total : </strong></td>
                                                                    <td style="text-align: center; width: 50%;"><strong class="strong_item">{literal}{total_cart_incl}{/literal}</strong></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td width="100%" align="center" class="full_width" style="border-top: 1px solid #E5E7EA; border-collapse: collapse; background: #FFFFFF;">
                                    <div style="margin: auto; width: 100%;">
                                        <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td class="grid_block" style="padding: 25px 15px 25px 15px; border-collapse: collapse; border: none; background: #FFFFFF;">
                                                        <table style="border-collapse: collapse; border-spacing: 0px; float: right;">
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: auto; height: 55px; color: #ffffff; text-align: center;">
                                                                        <a style="background: #4378ED; text-decoration: none; color: #ffffff; font-size: 16px; padding: 15px 20px; border-radius:5px;" href="{literal}{cart_url}{/literal}" target="_blank">
                                                                            COMPLETE YOUR ORDER
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td width="100%" align="center" class="full_width" style="border-top: 1px solid #E5E7EA; background: #FFFFFF;">
                                    <div style="margin: auto; width: 100%;">
                                        <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td class="grid_block" style="padding: 25px 15px 25px 15px; border-collapse: collapse; border: none; background: #FFFFFF; color: #777777;">
                                                        <div style="font-size: 14px; margin: 0px 0px 10px; text-align: left;">you received email because you've started a checkout at shop name and didn't finish. if you have any question, please feel free to reach out to at:</div>
                                                        <div style="font-size: 14px; margin: 0px 0px 10px; color: #777777;">{literal}{shop_email}{/literal}</div>
                                                        <div style="font-size: 14px; "><a style="text-decoration: none; " href="{literal}{link_unsubscribe}{/literal}" target="_blank ">Unsubscribe</a></div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
</div>