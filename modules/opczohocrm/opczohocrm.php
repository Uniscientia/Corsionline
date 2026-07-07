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

include_once _PS_MODULE_DIR_.'/opczohocrm/classes/ZohoCrm.php';

class Opczohocrm extends Module
{
    public function install()
    {
        Db::getInstance()->execute(
            "CREATE TABLE IF NOT EXISTS " . _DB_PREFIX_ . "zohocrm_customer (
              `id_zohocrm_customer` int(11) NOT NULL AUTO_INCREMENT,
              `prs_id_customer` int(11) NOT NULL,
              `zohocrm_id_customer` varchar(100) NOT NULL,
              PRIMARY KEY (`id_zohocrm_customer`)
            ) ENGINE= " . _MYSQL_ENGINE_ . " DEFAULT CHARSET=utf8;"
        );

        Db::getInstance()->execute(
            "CREATE TABLE IF NOT EXISTS " . _DB_PREFIX_ . "zohocrm_product (
              `id_zohocrm_product` int(11) NOT NULL AUTO_INCREMENT,
              `prs_id_product` int(11) NOT NULL,
              `zohocrm_id_product` varchar(100) NOT NULL,
              PRIMARY KEY (`id_zohocrm_product`)
            ) ENGINE= " . _MYSQL_ENGINE_ . " DEFAULT CHARSET=utf8;"
        );

        Db::getInstance()->execute(
            "CREATE TABLE IF NOT EXISTS " . _DB_PREFIX_ . "zohocrm_order (
              `id_zohocrm_order` int(11) NOT NULL AUTO_INCREMENT,
              `prs_id_order` int(11) NOT NULL,
              `zohocrm_id_order` varchar(100) NOT NULL,
              PRIMARY KEY (`id_zohocrm_order`)
            ) ENGINE= " . _MYSQL_ENGINE_ . " DEFAULT CHARSET=utf8;"
        );

        $this->installTab('Opczohocrm', 'Zoho Crm');

        $this->installTab('ZohoCrm', 'Zoho Crm Configuration', 'Opczohocrm');

        $this->installTab('ZohoCrmCustomer', 'Sync Customer', 'Opczohocrm');

        $this->installTab('ZohoCrmProduct', 'Sync Product', 'Opczohocrm');

        $this->installTab('ZohoCrmOrder', 'Sync Order', 'Opczohocrm');

        return(parent::install() && $this->registerHook('actionCustomerAccountAdd') && $this->registerHook('actionCustomerAccountUpdate') && $this->registerHook('actionProductSave') && $this->registerHook('actionProductDelete') && $this->registerHook('actionValidateOrder') && $this->registerHook('actionOrderEdited') && $this->registerHook('actionOrderHistoryAddAfter') && $this->registerHook('displayBackOfficeHeader'));
    }

    public function uninstall()
    {
        $this->unregisterHook('actionCustomerAccountAdd');

        $this->unregisterHook('actionCustomerAccountUpdate');

        $this->unregisterHook('actionProductSave');

        $this->unregisterHook('actionProductDelete');

        $this->unregisterHook('actionValidateOrder');

        $this->unregisterHook('actionOrderEdited');

        $this->unregisterHook('actionOrderHistoryAddAfter');

        $this->unregisterHook('displayBackOfficeHeader');

        $tab = new Tab((int)Tab::getIdFromClassName('Opczohocrm'));

        $tab->delete();

        Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'zohocrm_customer`');

        Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'zohocrm_product`');

        Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.'zohocrm_order`');

        return parent::uninstall();
    }

    public function installTab($className, $tabName, $tabParentName = false)
    {
        $tab = new Tab();

        $tab->active = 1;

        $tab->class_name = $className;

        $tab->name = array();

        foreach (Language::getLanguages(true) as $lang) {
            $tab->name[$lang['id_lang']] = $tabName;
        }

        if ($tabParentName) {
            $tab->id_parent = (int) Tab::getIdFromClassName($tabParentName);
        } else {
            $tab->id_parent = 0;
        }

        $tab->module = $this->name;

        return $tab->add();
    }

    public function __construct()
    {
        $this->name = 'opczohocrm';

        $this->version = '1.1.0';

        $this->author = 'Opencart City';

        $this->need_instance = 0;

        $this->ps_versions_compliancy = ['min' => '1.6','max' => _PS_VERSION_];

        $this->bootstrap = true;

        $this->module_key = '097f0f2302e1076349f91ae30a3cd0d6';

        parent::__construct();

        $this->displayName = $this->l('Zoho Crm Connector');

        $this->description = $this->l('Zoho Crm Connector module allows you to sync your data from PrestaShop to Zoho Crm. The module provides the syncing of customers, products and orders.');

        $this->confirmUninstall = $this->l('Are you sure you want to uninstall?');

        if (!Configuration::get('OPCZOHOCRM_NAME')) {
            $this->warning = $this->l('No name provided');
        }
    }

    public function getContent()
    {
        $html = '';

        if (Tools::isSubmit('submitForm')) {
            if (empty(Tools::getValue('OPCZOHOCRM_CLIENT_ID')) || empty(Tools::getValue('OPCZOHOCRM_CLIENT_SECRET'))) {
                $html .= $this->displayError($this->l('Client ID/Secret can not be empty.'));
            } else {
                if (empty(Tools::getValue('OPCZOHOCRM_ACCESS_TOKEN')) || empty(Tools::getValue('OPCZOHOCRM_REFRESH_TOKEN'))) {
                    $html .= $this->displayError($this->l('Tokens can not be empty.'));
                } else {
                    Configuration::updateValue('OPCZOHOCRM_DOMAIN', Tools::getValue('OPCZOHOCRM_DOMAIN'));

                    Configuration::updateValue('OPCZOHOCRM_MAPPING', Tools::getValue('OPCZOHOCRM_MAPPING'));

                    Configuration::updateValue('OPCZOHOCRM_CLIENT_ID', Tools::getValue('OPCZOHOCRM_CLIENT_ID'));

                    Configuration::updateValue('OPCZOHOCRM_CLIENT_SECRET', Tools::getValue('OPCZOHOCRM_CLIENT_SECRET'));

                    Configuration::updateValue('OPCZOHOCRM_ACCESS_TOKEN', Tools::getValue('OPCZOHOCRM_ACCESS_TOKEN'));

                    Configuration::updateValue('OPCZOHOCRM_REFRESH_TOKEN', Tools::getValue('OPCZOHOCRM_REFRESH_TOKEN'));

                    Configuration::updateValue('OPCZOHOCRM_DATE', Tools::getValue('OPCZOHOCRM_DATE'));

                    if (Tools::getValue('OPCZOHOCRM_ORDER_STATE')) {
                        Configuration::updateValue('OPCZOHOCRM_ORDER_STATE', implode(',', Tools::getValue('OPCZOHOCRM_ORDER_STATE')));
                    } else {
                        Configuration::updateValue('OPCZOHOCRM_ORDER_STATE', '');
                    }

                    $html .= $this->displayConfirmation($this->l('Settings updated'));
                }
            }
        }

        $html .= $this->renderForm();

        return $html;
    }

    public function renderForm()
    {
        $parameters = array(
            'client_id' => Configuration::get('OPCZOHOCRM_CLIENT_ID'),
            'scope' => 'ZohoCRM.modules.all',
            'redirect_uri' => $this->context->link->getModuleLink('opczohocrm', 'validation'),
            'response_type' => 'code',
            'access_type' => 'offline'
        );

        if (Configuration::get('OPCZOHOCRM_DOMAIN')) {
            $account = 'https://accounts.zoho' . Configuration::get('OPCZOHOCRM_DOMAIN') . '/developerconsole';

            $authorizationRequestUrl = 'https://accounts.zoho' . Configuration::get('OPCZOHOCRM_DOMAIN') . '/oauth/v2/auth?' . http_build_query($parameters, '', '&', PHP_QUERY_RFC1738);
        } else {
            $account = 'https://accounts.zoho.com/developerconsole';

            $authorizationRequestUrl = 'https://accounts.zoho.com/oauth/v2/auth?' . http_build_query($parameters, '', '&', PHP_QUERY_RFC1738);
        }

        $fields_form = array(
          'form' => array(
            'legend' => array(
              'title' => $this->l('Settings'),
              'icon' => 'icon-cogs'
            ),
            'input' => array(
              array(
                'type' => 'text',
                'label' => $this->l('Redirect URI'),
                'name' => 'OPCZOHOCRM_REDIRECT_URI',
                'readonly' => 'readonly',
              ),
              array(
                'type' => 'select',
                'label' => $this->l('Zoho Domain'),
                'name' => 'OPCZOHOCRM_DOMAIN',
                'required' => true,
                'options' => array(
                  'query' => array(
                      array('id' => '.com', 'name' => '.com'),
                      array('id' => '.eu', 'name' => '.eu'),
                      array('id' => '.in', 'name' => '.in'),
                      array('id' => '.com.au', 'name' => '.com.au'),
                  ),
                  'id' => 'id',
                  'name' => 'name',
                )
              ),
              array(
                'type' => 'select',
                'label' => $this->l('Order Mapping On ZohoCrm'),
                'name' => 'OPCZOHOCRM_MAPPING',
                'required' => true,
                'options' => array(
                  'query' => array(
                      array('id' => 'Invoices', 'name' => 'Invoices'),
                      array('id' => 'Sales_Orders', 'name' => 'Sales_Orders'),
                  ),
                  'id' => 'id',
                  'name' => 'name',
                )
              ),
              array(
                'type' => 'text',
                'label' => $this->l('Client ID'),
                'name' => 'OPCZOHOCRM_CLIENT_ID',
                'required' => true
              ),
              array(
                'type' => 'text',
                'label' => $this->l('Client Secret'),
                'name' => 'OPCZOHOCRM_CLIENT_SECRET',
                'required' => true
              ),
              array(
                'type' => 'text',
                'label' => $this->l('Access Token'),
                'name' => 'OPCZOHOCRM_ACCESS_TOKEN',
                'required' => true
              ),
              array(
                'type' => 'text',
                'label' => $this->l('Refresh Token'),
                'name' => 'OPCZOHOCRM_REFRESH_TOKEN',
                'required' => true
              ),
              array(
                'type' => 'date',
                'label' => $this->l('Start date of Order Sync'),
                'name' => 'OPCZOHOCRM_DATE',
              ),
              array(
                'type' => 'select',
                'label' => $this->l('Order Statuses'),
                'name' => 'OPCZOHOCRM_ORDER_STATE[]',
                'multiple' => true,
                'options' => array(
                  'query' => OrderState::getOrderStates($this->context->language->id),
                  'id' => 'id_order_state',
                  'name' => 'name'
                )
              ),

            ),
            'submit' => array(
              'title' => $this->l('Save'),
            ),
            'buttons' => array(
              array(
                'href' => $account,
                'title' => $this->l('Generate client id and secret'),
                'icon' => 'icon-tasks',
              ),
              array(
                'href' => $authorizationRequestUrl,
                'title' => $this->l('Generate Tokens'),
                'icon' => 'icon-key',
              ),
            )
          ),
        );

        $helper = new HelperForm();

        $helper->submit_action = 'submitForm';

        $helper->tpl_vars = array(
            'fields_value' => array(
                'OPCZOHOCRM_REDIRECT_URI' => $this->context->link->getModuleLink('opczohocrm', 'validation'),
                'OPCZOHOCRM_DOMAIN' => Tools::getValue('OPCZOHOCRM_DOMAIN', Configuration::get('OPCZOHOCRM_DOMAIN')),
                'OPCZOHOCRM_MAPPING' => Tools::getValue('OPCZOHOCRM_MAPPING', Configuration::get('OPCZOHOCRM_MAPPING')),
                'OPCZOHOCRM_CLIENT_ID' => Tools::getValue('OPCZOHOCRM_CLIENT_ID', Configuration::get('OPCZOHOCRM_CLIENT_ID')),
                'OPCZOHOCRM_CLIENT_SECRET' => Tools::getValue('OPCZOHOCRM_CLIENT_SECRET', Configuration::get('OPCZOHOCRM_CLIENT_SECRET')),
                'OPCZOHOCRM_ACCESS_TOKEN' => Tools::getValue('OPCZOHOCRM_ACCESS_TOKEN', Configuration::get('OPCZOHOCRM_ACCESS_TOKEN')),
                'OPCZOHOCRM_REFRESH_TOKEN' => Tools::getValue('OPCZOHOCRM_REFRESH_TOKEN', Configuration::get('OPCZOHOCRM_REFRESH_TOKEN')),
                'OPCZOHOCRM_DATE' => Tools::getValue('OPCZOHOCRM_DATE', Configuration::get('OPCZOHOCRM_DATE')),
                'OPCZOHOCRM_ORDER_STATE[]' => Tools::getValue('OPCZOHOCRM_ORDER_STATE', explode(',', Configuration::get('OPCZOHOCRM_ORDER_STATE'))),
            ),
        );

        return $helper->generateForm(array($fields_form));
    }

    public function hookActionCustomerAccountAdd($params)
    {
        if (isset($params['newCustomer']->id) && $params['newCustomer']->id) {
            $zohocrm = new ZohoCrm();

            $customers = $zohocrm->getCustomersToSync(array('id_customer' => $params['newCustomer']->id));

            if ($customers) {
                $zohocrm->syncCustomerToZohoCrm($customers);
            }
        }
    }

    public function hookActionCustomerAccountUpdate($params)
    {
        if (isset($params['customer']->id) && $params['customer']->id) {
            $zohocrm = new ZohoCrm();

            $customers = $zohocrm->getCustomersToSync(array('id_customer' => $params['customer']->id));

            if ($customers) {
                $zohocrm->syncCustomerToZohoCrm($customers);
            }
        }
    }

    public function hookActionProductSave($params)
    {
        if (isset($params['id_product']) && $params['id_product']) {
            $zohocrm = new ZohoCrm();

            $products = $zohocrm->getProductsToSync(array('id_product' => $params['id_product']));

            if ($products) {
                $zohocrm->syncProductsToZohoCrm($products);
            }
        }
    }

    public function hookActionProductDelete($params)
    {
        if (isset($params['id_product']) && $params['id_product']) {
            $zohocrm = new ZohoCrm();

            $products = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_product WHERE prs_id_product = " . (int)$params['id_product']);

            if (isset($products[0]['id_zohocrm_product']) && $products[0]['id_zohocrm_product']) {
                $zohocrm->deleteProductFromZohoCrm(array($products[0]['id_zohocrm_product']));
            }
        }
    }

    public function hookActionValidateOrder($params)
    {
        if (isset($params['order']->id) && $params['order']->id) {
            $zohocrm = new ZohoCrm();

            $orders = $zohocrm->getOrdersToSync(array('id_order' => $params['order']->id));

            if ($orders) {
                $zohocrm->syncOrdersToZohoCrm($orders);
            }
        }
    }

    public function hookActionOrderEdited($params)
    {
        if (isset($params['order']->id) && $params['order']->id) {
            $zohocrm = new ZohoCrm();

            $orders = $zohocrm->getOrdersToSync(array('id_order' => $params['order']->id));

            if ($orders) {
                $zohocrm->syncOrdersToZohoCrm($orders);
            }
        }
    }

    public function hookActionOrderHistoryAddAfter($params)
    {
        if (isset($params['order_history']->id_order) && $params['order_history']->id_order) {
            $zohocrm = new ZohoCrm();

            $orders = $zohocrm->getOrdersToSync(array('id_order' => $params['order_history']->id_order));

            if ($orders) {
                $zohocrm->syncOrdersToZohoCrm($orders);
            }
        }
    }

    public function hookDisplayBackOfficeHeader()
    {
        if (Tools::getValue('configure') == 'opczohocrm' || Tools::getValue('controllerUri') == 'ZohoCrmCustomer' || Tools::getValue('controllerUri') == 'ZohoCrmProduct' || Tools::getValue('controllerUri') == 'ZohoCrmOrder') {
            $this->context->controller->addCss($this->_path.'views/css/tab.css');
        }
    }
}
