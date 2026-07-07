<?php
/**

 * NOTICE OF LICENSE

 *

 * This file is licenced under the Software License Agreement.

 * With the purchase or the installation of the software in your application

 * you accept the licence agreement.

 *

 * You must not modify, adapt or create derivative works of this source code

 *

 *  @author    OpenCartCity

 *  @copyright 2018-2023 OpenCartCity Software PVT. LTD.

 *  @license   LICENSE.txt  https://www.opencartcity.com/privacy

 */

if (!defined('_PS_VERSION_')) {
 exit;
}

class ZohoCrmController extends ModuleAdminController
{
    public function __construct()
    {
        Tools::redirectAdmin(Context::getContext()->link->getAdminLink('AdminModules').'&configure=opczohocrm');
    }
}
