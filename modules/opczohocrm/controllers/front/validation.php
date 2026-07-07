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

class OpczohocrmValidationModuleFrontController extends ModuleFrontController
{
    public function initContent()
    {
        if (Tools::getValue('code')) {
            if (Configuration::get('OPCZOHOCRM_DOMAIN')) {
                $url = 'https://accounts.zoho' . Configuration::get('OPCZOHOCRM_DOMAIN') . '/oauth/v2/token';
            } else {
                $url = 'https://accounts.zoho.com/oauth/v2/token';
            }

            $parameters = array(
                'code' => Tools::getValue('code'),
                'client_id' => Configuration::get('OPCZOHOCRM_CLIENT_ID'),
                'client_secret' => Configuration::get('OPCZOHOCRM_CLIENT_SECRET'),
                'redirect_uri' => $this->context->link->getModuleLink('opczohocrm', 'validation'),
                'grant_type' => 'authorization_code',
            );

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($parameters));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $result = json_decode(curl_exec($ch), 1);

            curl_close($ch);

            if (isset($result['access_token']) && $result['access_token']) {
                Configuration::updateValue('OPCZOHOCRM_ACCESS_TOKEN', $result['access_token']);
            }

            if (isset($result['refresh_token']) && $result['refresh_token']) {
                Configuration::updateValue('OPCZOHOCRM_REFRESH_TOKEN', $result['refresh_token']);
            }

            print_r("<pre>");

            print_r($result);

            print_r("</pre>");

            print_r("<pre>");

            print_r("Copy the access and refresh tokens from here and paste in module configuration page and save.");

            print_r("</pre>");

            die();
        }
    }
}
