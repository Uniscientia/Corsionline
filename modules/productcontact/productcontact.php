<?php
/**
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * @author    FMM Modules
 * @copyright Copyright 2018 © FMM Modules
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * @category  FMM Modules
 * @package   productcontact
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

if (!defined('_MYSQL_ENGINE_')) {
    define('_MYSQL_ENGINE_', 'MyISAM');
}

require_once _PS_MODULE_DIR_ . 'productcontact/models/productcontactmodel.php';
require_once _PS_MODULE_DIR_ . 'productcontact/models/customformmodel.php';

class ProductContact extends Module
{
    private $tabParentClass = null;
    private $tabClass = 'AdminProductContacts';
    private $tabModule = 'productcontact';

    public function __construct()
    {
        $this->name = 'productcontact';
        $this->tab = 'front_office_features';
        $this->version = '2.1.0';
        $this->author = 'FMM Modules';
        $this->displayName = $this->l('Product Contact');
        $this->description = $this->l('Let users contact you if they have any question about a product.');
        $this->bootstrap = true;
        $this->module_key = '874cd958a0bb61d4ae4c04decb8662e0';
        $this->author_address = '0xcC5e76A6182fa47eD831E43d80Cd0985a14BB095';
        parent::__construct();
    }

    public function install()
    {
        if (!$this->existsTab($this->tabClass)) {
            if (!$this->addTab($this->tabClass, 0)) {
                return false;
            }
        }
        mkdir(_PS_IMG_DIR_ . 'productcontact', 0777);
        return parent::install()
        && $this->registerHook('displayBackOfficeHeader')
        && $this->registerHook('displayHeader')
        && $this->registerHook('displayProductButtons')
        && $this->registerHook('registerGDPRConsent')
        && $this->registerHook('actionDeleteGDPRCustomer')
        && $this->registerHook('actionExportGDPRData')
        && $this->registerHook('displayLeftColumnProduct')
        && $this->registerHook('displayRightColumnProduct')
        && $this->registerHook('displayFooterProduct')
        && $this->registerHook('displayCustomProductContact')
        && ProductContactModel::createTable()
        && $this->installConfigs();
    }

    public function uninstall()
    {
        if (!$this->removeTab($this->tabClass)) {
            return false;
        }

        if (!ProductContactModel::dropTable()) {
            return false;
        }
        rename(
            _PS_IMG_DIR_ . 'productcontact',
            _PS_IMG_DIR_ . 'productcontact' . rand(
                pow(10, 3 - 1),
                pow(10, 3) - 1
            )
        );
        return parent::uninstall()
        && $this->unregisterHook('displayHeader')
        && $this->unregisterHook('displayProductButtons')
        && $this->unregisterHook('displayLeftColumnProduct')
        && $this->unregisterHook('displayRightColumnProduct')
        && $this->unregisterHook('displayFooterProduct')
        && $this->unregisterHook('displayCustomProductContact')
        && $this->unregisterHook('displayBackOfficeHeader')
        && $this->uninstallConfigs();
    }

    private function addTab($tabClass, $id_parent)
    {
        $tab = new Tab();
        $tab->class_name = $tabClass;
        $tab->id_parent = $id_parent;
        $tab->module = $this->tabModule;
        $tab->name[(int) (Configuration::get('PS_LANG_DEFAULT'))] = $this->l('Product Contact');
        $tab->add();
        $subtab = new Tab();
        $subtab->class_name = 'AdminCustomForm';
        $subtab->id_parent = Tab::getIdFromClassName($tabClass);
        $subtab->module = $this->tabModule;
        $subtab->name[(int) (Configuration::get('PS_LANG_DEFAULT'))] = $this->l('Custom Form');
        $subtab->add();
        $subtab = new Tab();
        $subtab->class_name = 'AdminProductContact';
        $subtab->id_parent = Tab::getIdFromClassName($tabClass);
        $subtab->module = $this->tabModule;
        $subtab->name[(int) (Configuration::get('PS_LANG_DEFAULT'))] = $this->l('Manage Requests');
        $subtab->add();
        return true;
    }

    private function removeTab($tabClass)
    {
        $idTab = Tab::getIdFromClassName($tabClass);
        if ($idTab != 0) {
            $tab = new Tab($idTab);
            $tab->delete();
            return true;
        }
        return true;
    }

    public function getIdTabFromClassName($tabClass)
    {
        $sql = 'SELECT id_tab FROM ' . _DB_PREFIX_ . 'tab WHERE class_name="' . pSQL($tabClass) . '"';
        $tab = Db::getInstance()->getRow($sql);
        return (int) $tab['id_tab'];
    }

    public function existsTab($tabClass)
    {
        $result = Db::getInstance(_PS_USE_SQL_SLAVE_)->ExecuteS('
        SELECT id_tab AS id
        FROM `' . _DB_PREFIX_ . 'tab` t
        WHERE LOWER(t.`class_name`) = \'' . pSQL($tabClass) . '\'');
        if (count($result) == 0) {
            return false;
        }
        return true;
    }

    protected function installConfigs()
    {
        Configuration::updateValue(
            'product_contact_email',
            (string) Configuration::get('PS_SHOP_EMAIL')
        );
        Configuration::updateValue('product_contact_categories', '');
        Configuration::updateValue('product_contact_fields', '');
        Configuration::updateValue('product_contact_products', '1');
        Configuration::updateValue('product_contact_product', '');
        Configuration::updateValue('product_contact_themes', '0');
        Configuration::updateValue('product_contact_method', '0');
        Configuration::updateValue('product_captcha', '');
        Configuration::updateValue(
            'front_text',
            array((int) $this->context->language->id => 'Ask About This Product')
        );
        Configuration::updateValue('product_contact_registered_users', false);
        Configuration::updateValue('product_contact_hooks', 0);
        Configuration::updateValue('PRODUCTCONTACT_FIRST_ENABLE_DISABLE', true);
        Configuration::updateValue('PRODUCTCONTACT_LAST_ENABLE_DISABLE', true);
        Configuration::updateValue('PRODUCTCONTACT_EMAIL_ENABLE_DISABLE', true);
        Configuration::updateValue('PRODUCTCONTACT_PHONE_ENABLE_DISABLE', true);
        Configuration::updateValue('PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE', true);
        Configuration::updateValue('PRODUCTCONTACT_FILE_ENABLE_DISABLE', true);
        Configuration::updateValue('PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE', true);
        Configuration::updateValue('PRODUCTCONTACT_MAX_FILE_SIZE', 2);
        Configuration::updateValue('PRODUCTCONTACT_ACCEPTED_FILE_TYPES', 'jpg,gif,png');
        return true;
    }

    protected function uninstallConfigs()
    {
        Configuration::deleteByName('product_contact_email');
        Configuration::deleteByName('product_contact_categories');
        Configuration::deleteByName('product_contact_products');
        Configuration::deleteByName('product_contact_product');
        Configuration::deleteByName('product_contact_fields');
        Configuration::deleteByName('product_contact_themes');
        Configuration::deleteByName('product_contact_method');
        //Configuration::deleteByName('product_contact_form');
        Configuration::deleteByName('product_captcha');
        Configuration::deleteByName('front_text');
        Configuration::deleteByName('product_contact_registered_users');
        Configuration::deleteByName('product_contact_hooks');
        Configuration::deleteByName('PRODUCTCONTACT_FIRST_ENABLE_DISABLE');
        Configuration::deleteByName('PRODUCTCONTACT_LAST_ENABLE_DISABLE');
        Configuration::deleteByName('PRODUCTCONTACT_EMAIL_ENABLE_DISABLE');
        Configuration::deleteByName('PRODUCTCONTACT_PHONE_ENABLE_DISABLE');
        Configuration::deleteByName('PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE');
        Configuration::deleteByName('PRODUCTCONTACT_FILE_ENABLE_DISABLE');
        Configuration::deleteByName('PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE');
        Configuration::deleteByName('PRODUCTCONTACT_MAX_FILE_SIZE');
        Configuration::deleteByName('PRODUCTCONTACT_ACCEPTED_FILE_TYPES');
        return true;
    }

    public function hookDisplayBackOfficeHeader()
    {
        $this->context->controller->addCSS($this->_path . 'views/css/admin.css');
        if ($this->context->controller->controller_name == 'AdminModules' &&
            Tools::getValue('configure') == 'productcontact') {
            $this->context->controller->addJquery();
            $this->context->controller->addCss(__PS_BASE_URI__ .
                'modules/productcontact/views/css/jquery.dataTables.css');
            $this->context->controller->addJs(__PS_BASE_URI__ .
                'modules/productcontact/views/js/jquery.dataTables.js');
        }
    }

    public function getContent()
    {
        //$this->installProductContactUpdates();
        $custom_hook = $this->display(__FILE__, 'views/templates/hook/hook_info.tpl');
        $this->html = $this->display(__FILE__, 'views/templates/hook/info.tpl');
        $this->postProcess();
        return $custom_hook . $this->html . $this->configForm();
    }

    protected function configForm()
    {
        $cat_array = '';
        $switch_option = (Tools::version_compare(_PS_VERSION_, '1.6.0.0', '>=')) ? 'switch' : 'radio';
        $selected_cat = (Configuration::get('product_contact_categories')) ?
        explode(',', Configuration::get('product_contact_categories')) : array();
        $root = Category::getRootCategory();
        if (Tools::version_compare(_PS_VERSION_, '1.6.0.0', '>=')) {
            $this->context->getContext()->smarty->assign(
                'token',
                Tools::getAdminTokenLite('AdminModules')
            );
            $cat_array = array(
                'type' => 'categories',
                'label' => $this->l('Category'),
                'name' => 'categoryBox',
                'col' => '6',
                'required' => true,
                'tree' => array(
                    'id' => 'id_category',
                    'use_checkbox' => true,
                    'selected_categories' => $selected_cat,
                    'root_category' => $root->id,
                ),
                'hint' => $this->l('Click expand all to see all categories'),
                'desc' => $this->l(
                    'Product contact option will be enabled on selected category products only.'
                ),
            );
        } else {
            $root_category = Category::getRootCategory();
            if (!$root_category->id) {
                $root_category->id = 0;
                $root_category->name = $this->l('Root');
            }
            $root_category = array('id_category' => (int) $root_category->id, 'name' => $root_category->name);
            $trads = array(
                'Root' => $root_category,
                'selected' => $this->l('Selected'),
                'Check all' => $this->l('Check all'),
                'Check All' => $this->l('Check All'),
                'Uncheck All' => $this->l('Uncheck All'),
                'Collapse All' => $this->l('Collapse All'),
                'Expand All' => $this->l('Expand All'),
                'search' => $this->l('Search a category'),
            );
            $cat_array = array(
                'type' => 'categories',
                'label' => $this->l('Category'),
                'name' => 'categoryBox',
                'required' => true,
                'values' => array(
                    'selected_cat' => $selected_cat,
                    'disabled_categories' => array(),
                    'trads' => $trads,
                    'input_name' => 'categoryBox[]',
                    'use_checkbox' => true,
                    'use_radio' => false,
                    'use_search' => false,
                    'top_category' => Category::getTopCategory(),
                    'use_context' => false,
                ),
                'desc' => $this->l('Product contact option will be enabled on selected category products only.'),
            );
        }

        if (Shop::isFeatureActive()) {
            $this->fields_form[0]['form'] = array(
                'legend' => array(
                    'title' => $this->l('Settings'),
                    'icon' => 'icon-cogs',
                ),
                'input' => array(
                    array(
                        'type' => 'radio',
                        'label' => $this->l('Select Theme'),
                        'name' => 'product_contact_themes',
                        'values' => array(
                            array(
                                'id' => 'theme_ab',
                                'value' => 0,
                                'label' => $this->l('Classic'),
                            ),
                            array(
                                'id' => 'theme_ba',
                                'value' => 1,
                                'label' => $this->l('Modern'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'product_contact_hooks',
                        'label' => $this->l('Select Location'),
                        'name' => 'product_contact_hooks',
                        'col' => '4',
                        'desc' => $this->l('Select location to display the product contact button.'),
                    ),
                    array(
                        'type' => 'text',
                        'lang' => true,
                        'label' => $this->l('Button Text'),
                        'name' => 'front_text',
                        'col' => '8',
                        'desc' => $this->l('Enter text label for button on front.'),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Email'),
                        'name' => 'email',
                        'required' => true,
                        'col' => '6',
                        'desc' => $this->l('Enter the e-mail address where you will receive the request.'),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable For Registered users'),
                        'name' => 'product_contact_registered_users',
                        'is_bool' => true,
                        'desc' => $this->l('Use this to enable and disable for registered users.'),
                        'values' => array(
                            array(
                                'id' => 'register_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'register_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'captcha',
                        'col' => '8',
                        'name' => 'product_captcha',
                        'label' => $this->l('Google captcha SiteKey'),
                        'hint' => $this->l('Add captcha.'),
                    ),
                    $cat_array,
                    array(
                        'type' => 'radio',
                        'label' => $this->l('Select Product Method'),
                        'name' => 'product_contact_method',
                        'values' => array(
                            array(
                                'id' => 'product_ab',
                                'value' => 0,
                                'label' => $this->l('All Products'),
                            ),
                            array(
                                'id' => 'product_ba',
                                'value' => 1,
                                'label' => $this->l('Selected Peoducts'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'shop',
                        'label' => $this->l('Shop association'),
                        'name' => 'checkBoxShopAsso',
                        'col' => '6',
                    ),
                    array(
                        'type' => 'products',
                        'col' => '6',
                        'name' => 'related_products[]',
                    ),
                    array(
                        'type' => 'product',
                        'col' => '6',
                        'name' => 'related_product[]',
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                ),
            );
            $this->fields_form[1]['form'] = array(
                'legend' => array(
                    'title' => $this->l('Form Fields Setting'),
                    'icon' => 'icon-cogs',
                ),

                'input' => array(
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable First Name'),
                        'name' => 'PRODUCTCONTACT_FIRST_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l('Use this to enable and disable first name'),
                        'values' => array(
                            array(
                                'id' => 'first_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'first_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable Last Name'),
                        'name' => 'PRODUCTCONTACT_LAST_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l('Use this to enable and disable last name'),
                        'values' => array(
                            array(
                                'id' => 'last_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'last_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable Email'),
                        'name' => 'PRODUCTCONTACT_EMAIL_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l('Use this to enable and disable user email'),
                        'values' => array(
                            array(
                                'id' => 'email_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'email_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable Phone'),
                        'name' => 'PRODUCTCONTACT_PHONE_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l(
                            'Use this to enable and disable phone.Phone must be enable because of quick option.'
                        ),
                        'values' => array(
                            array(
                                'id' => 'phn_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'phn_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable Message'),
                        'name' => 'PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l(
                            'Use this to enable and disable message.
                            Message option must be enable because of contact detail.'
                        ),
                        'values' => array(
                            array(
                                'id' => 'msg_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'msg_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable Custom Fields'),
                        'name' => 'PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l(
                            'Use this to enable and disable all custom fields.'
                        ),
                        'values' => array(
                            array(
                                'id' => 'custom_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'custom_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                ),
            );
            $this->fields_form[2]['form'] = array(
                'legend' => array(
                    'title' => $this->l('File Upload Field Setting'),
                    'icon' => 'icon-cogs',
                ),

                'input' => array(
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable File Uploading'),
                        'name' => 'PRODUCTCONTACT_FILE_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l(
                            'Use this to enable and disable file uploading.'
                        ),
                        'values' => array(
                            array(
                                'id' => 'file_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'file_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'text',
                        'lang' => false,
                        'label' => $this->l('Max File Size'),
                        'name' => 'PRODUCTCONTACT_MAX_FILE_SIZE',
                        'suffix' => 'megabytes',
                        'col' => '6',
                        'desc' => 'Enter file size e.g 2',
                    ),
                    array(
                        'type' => 'text',
                        'lang' => false,
                        'label' => $this->l('Accepted File Types'),
                        'name' => 'PRODUCTCONTACT_ACCEPTED_FILE_TYPES',
                        'desc' => 'Do not use spaces after or before comma.
                        Comma seperated file types i.e. jpg,gif,png',
                        'col' => '6',
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                ),
            );
        } else {
            $this->fields_form[0]['form'] = array(
                'legend' => array(
                    'title' => $this->l('Settings'),
                    'icon' => 'icon-cogs',
                ),
                'input' => array(
                    array(
                        'type' => 'radio',
                        'label' => $this->l('Select Theme'),
                        'name' => 'product_contact_themes',
                        'values' => array(
                            array(
                                'id' => 'theme_ab',
                                'value' => 0,
                                'label' => $this->l('Classic'),
                            ),
                            array(
                                'id' => 'theme_ba',
                                'value' => 1,
                                'label' => $this->l('Modern'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'product_contact_hooks',
                        'label' => $this->l('Select Location'),
                        'name' => 'product_contact_hooks',
                        'col' => '4',
                        'desc' => $this->l('Select location to display the product contact button.'),
                    ),
                    array(
                        'type' => 'text',
                        'lang' => true,
                        'label' => $this->l('Button Text'),
                        'name' => 'front_text',
                        'col' => '8',
                        'desc' => $this->l('Enter text label for button on front.'),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Email'),
                        'name' => 'email',
                        'col' => '6',
                        'desc' => $this->l('Enter the e-mail address where you will receive the request.'),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable For Registered users'),
                        'name' => 'product_contact_registered_users',
                        'is_bool' => true,
                        'desc' => $this->l('Use this to enable and disable for registered users.'),
                        'values' => array(
                            array(
                                'id' => 'register_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'register_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'captcha',
                        'col' => '8',
                        'name' => 'product_captcha',
                        'label' => $this->l('Google captcha SiteKey'),
                        'hint' => $this->l('Add captcha.'),
                    ),
                    $cat_array,
                    array(
                        'type' => 'radio',
                        'label' => $this->l('Select Product Method'),
                        'name' => 'product_contact_method',
                        'values' => array(
                            array(
                                'id' => 'product_ab',
                                'value' => 0,
                                'label' => $this->l('All Products'),
                            ),
                            array(
                                'id' => 'product_ba',
                                'value' => 1,
                                'label' => $this->l('Selected Products'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'products',
                        'col' => '6',
                        'name' => 'related_products[]',
                    ),
                    array(
                        'type' => 'product',
                        'col' => '6',
                        'name' => 'related_product[]',
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                ),
            );
            $this->fields_form[1]['form'] = array(
                'legend' => array(
                    'title' => $this->l('Form Fields Setting'),
                    'icon' => 'icon-cogs',
                ),

                'input' => array(
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable First Name'),
                        'name' => 'PRODUCTCONTACT_FIRST_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l('Use this to enable and disable first name'),
                        'values' => array(
                            array(
                                'id' => 'first_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'first_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable Last Name'),
                        'name' => 'PRODUCTCONTACT_LAST_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l('Use this to enable and disable last name'),
                        'values' => array(
                            array(
                                'id' => 'last_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'last_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable Email'),
                        'name' => 'PRODUCTCONTACT_EMAIL_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l('Use this to enable and disable user email'),
                        'values' => array(
                            array(
                                'id' => 'email_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'email_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable Phone'),
                        'name' => 'PRODUCTCONTACT_PHONE_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l(
                            'Use this to enable and disable phone.Phone must be enable because of quick option.'
                        ),
                        'values' => array(
                            array(
                                'id' => 'phn_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'phn_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable Message'),
                        'name' => 'PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l(
                            'Use this to enable and disable message.
                            Message option must be enable because of contact detail.'
                        ),
                        'values' => array(
                            array(
                                'id' => 'msg_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'msg_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable Custom Fields'),
                        'name' => 'PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l(
                            'Use this to enable and disable all custom fields.'
                        ),
                        'values' => array(
                            array(
                                'id' => 'custom_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'custom_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                ),
            );
            $this->fields_form[2]['form'] = array(
                'legend' => array(
                    'title' => $this->l('File Upload Field Setting'),
                    'icon' => 'icon-cogs',
                ),

                'input' => array(
                    array(
                        'type' => $switch_option,
                        'label' => $this->l('Enable File Uploading'),
                        'name' => 'PRODUCTCONTACT_FILE_ENABLE_DISABLE',
                        'is_bool' => true,
                        'desc' => $this->l(
                            'Use this to enable and disable file uploading.'
                        ),
                        'values' => array(
                            array(
                                'id' => 'file_on',
                                'value' => true,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'file_off',
                                'value' => false,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'text',
                        'lang' => false,
                        'label' => $this->l('Max File Size'),
                        'name' => 'PRODUCTCONTACT_MAX_FILE_SIZE',
                        'suffix' => 'megabytes',
                        'col' => '6',
                        'desc' => 'Enter file size e.g 2',
                    ),
                    array(
                        'type' => 'text',
                        'lang' => false,
                        'label' => $this->l('Accepted File Types'),
                        'name' => 'PRODUCTCONTACT_ACCEPTED_FILE_TYPES',
                        'desc' => 'Do not use spaces after or before comma.
                        Comma seperated file types i.e. jpg,gif,png',
                        'col' => '6',
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                ),
            );
        }

        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = 'configuration';
        $helper->module = $this;
        $lang = new Language((int) Configuration::get('PS_LANG_DEFAULT'));
        $helper->default_form_language = $lang->id;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ?
        Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $id_lang = $this->context->language->id;
        $custom_fields = CustomFormModel::getAllFieldsData($id_lang);
        $helper->identifier = $this->identifier;
        $helper->submit_action = 'subAddproduct';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false) .
        '&configure=' . $this->name . '&tab_module=' . $this->tab .
        '&module_name=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $ps_17 = (Tools::version_compare(_PS_VERSION_, '1.7.0.0', '>=') == true) ? 1 : 0;
        $token = Tools::getAdminTokenLite('AdminModules');
        $module_link = $this->context->link->getAdminLink('AdminModules', false);
        $url = $module_link . '&configure=' . $this->name . '&token=' . $token .
        '&tab_module=' . $this->tab . '&module_name=' . $this->name;
        $objs = new ProductContactModel();
        $selected_shops = (Configuration::get('PRODUCT_CONTACT_SHOPS')) ?
        Configuration::get('PRODUCT_CONTACT_SHOPS') : '';
        //For Selected Products
        $product_methods = Configuration::get('product_contact_method');
        $all_products = '';
        $products = '';
        if ($product_methods == 0) {
            $all_products = ProductContactModel::getProductsCollection();
        }
        $products = explode(",", Configuration::get('product_contact_products'));

        $helper->tpl_vars = array(
            'fields_value' => $this->getConfigFieldsValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_lang' => $this->context->language->id,
            'version' => _PS_VERSION_,
            'objs' => $objs,
            'ps_17' => (int) $ps_17,
            'libpath' => $url . '&action=getproducts',
            'action_url' => $url .
            '&action=getproducts&forceJson=1&disableCombination=1&exclude_packs=0&excludeVirtuals=0&limit=20',
            'selected_shops' => $selected_shops,
            'custom_fields' => $custom_fields,
            'product' => $products,
            'all_products' => $all_products,
            'selected_hook' => Configuration::get('product_contact_hooks'),
            'selected_products' => Configuration::get('product_contact_products'),
            'selected_product' => Configuration::get('product_contact_product'),
            'product_method' => Configuration::get('product_contact_method'),
            'selected_fields' => Configuration::get('product_contact_fields'),
            'product_captcha' => Configuration::get('product_captcha'),
        );
        $helper->fields_value['front_text'] = Configuration::get(
            'front_text',
            $this->context->language->id
        );
        $helper->fields_value['product_contact_registered_users'] = Configuration::get(
            'product_contact_registered_users'
        );
        $helper->fields_value['email'] = Configuration::get('product_contact_email');
        $helper->fields_value['product_contact_themes'] = Configuration::get(
            'product_contact_themes'
        );
        $helper->fields_value['product_contact_method'] = Configuration::get(
            'product_contact_method'
        );
        $helper->fields_value['product_contact_hooks'] = Configuration::get(
            'product_contact_hooks'
        );
        return $helper->generateForm($this->fields_form);
    }

    public function getConfigFieldsValues()
    {
        $return = array(
            'email' => Tools::getValue(
                'email',
                Configuration::get('product_contact_email')
            ),
            'product_contact_themes' => Tools::getValue(
                'product_contact_themes',
                Configuration::get('product_contact_themes')
            ),
            'product_contact_method' => Tools::getValue(
                'product_contact_method',
                Configuration::get('product_contact_method')
            ),
            // 'product_contact_form' => Tools::getValue(
            //     'product_contact_form',
            //     Configuration::get('product_contact_form')
            // ),
            'product_contact_product' => Tools::getValue(
                'product_contact_product',
                Configuration::get('product_contact_product')
            ),
            'product_contact_hooks' => Tools::getValue(
                'product_contact_hooks',
                Configuration::get('product_contact_hooks')
            ),
            'product_contact_registered_users' => Tools::getValue(
                'product_contact_registered_users',
                Configuration::get('product_contact_registered_users')
            ),
            'product_contact_products' => Tools::getValue(
                'product_contact_products',
                Configuration::get('product_contact_products')
            ),
            'PRODUCTCONTACT_FIRST_ENABLE_DISABLE' => Tools::getValue(
                'PRODUCTCONTACT_FIRST_ENABLE_DISABLE',
                Configuration::get('PRODUCTCONTACT_FIRST_ENABLE_DISABLE')
            ),
            'PRODUCTCONTACT_LAST_ENABLE_DISABLE' => Tools::getValue(
                'PRODUCTCONTACT_LAST_ENABLE_DISABLE',
                Configuration::get('PRODUCTCONTACT_LAST_ENABLE_DISABLE')
            ),
            'PRODUCTCONTACT_EMAIL_ENABLE_DISABLE' => Tools::getValue(
                'PRODUCTCONTACT_EMAIL_ENABLE_DISABLE',
                Configuration::get('PRODUCTCONTACT_EMAIL_ENABLE_DISABLE')
            ),
            'PRODUCTCONTACT_PHONE_ENABLE_DISABLE' => Tools::getValue(
                'PRODUCTCONTACT_PHONE_ENABLE_DISABLE',
                Configuration::get('PRODUCTCONTACT_PHONE_ENABLE_DISABLE')
            ),
            'PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE' => Tools::getValue(
                'PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE',
                Configuration::get('PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE')
            ),
            'PRODUCTCONTACT_FILE_ENABLE_DISABLE' => Tools::getValue(
                'PRODUCTCONTACT_FILE_ENABLE_DISABLE',
                Configuration::get('PRODUCTCONTACT_FILE_ENABLE_DISABLE')
            ),
            'PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE' => Tools::getValue(
                'PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE',
                Configuration::get('PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE')
            ),
            'PRODUCTCONTACT_ACCEPTED_FILE_TYPES' => Tools::getValue(
                'PRODUCTCONTACT_ACCEPTED_FILE_TYPES',
                Configuration::get('PRODUCTCONTACT_ACCEPTED_FILE_TYPES')
            ),
            'PRODUCTCONTACT_MAX_FILE_SIZE' => Tools::getValue(
                'PRODUCTCONTACT_MAX_FILE_SIZE',
                Configuration::get('PRODUCTCONTACT_MAX_FILE_SIZE')
            ),
            'product_captcha' => Tools::getValue(
                'product_captcha',
                Configuration::get('product_captcha')
            ),
        );
        foreach (Language::getLanguages(false) as $lang) {
            $return['front_text'][(int) $lang['id_lang']] = Tools::getValue(
                'front_text_' . (int) $lang['id_lang'],
                Configuration::get('front_text', (int) $lang['id_lang'])
            );
        }
        return $return;
    }

    public function postProcess()
    {
        if (Tools::isSubmit('subAddproduct')) {
            $email = pSQL(Tools::getValue('email'));
            $theme = pSQL(Tools::getValue('product_contact_themes'));
            $product_method = pSQL(Tools::getValue('product_contact_method'));
            // $custom_form = (string) Tools::getValue('product_contact_form');
            $categories = (Tools::getValue('categoryBox')) ?
            implode(',', Tools::getValue('categoryBox')) : '';
            $f_name = (Tools::getValue('fields_name')) ?
            implode(',', Tools::getValue('fields_name')) : '';
            $product_methods = Configuration::get('product_contact_method');
            // form fields configuration
            $product_hook = (int) Tools::getValue('product_contact_hooks');
            $register = (bool) Tools::getValue('product_contact_registered_users');
            $enable_first = (bool) Tools::getValue('PRODUCTCONTACT_FIRST_ENABLE_DISABLE');
            $enable_last = (bool) Tools::getValue('PRODUCTCONTACT_LAST_ENABLE_DISABLE');
            $enable_email = (bool) Tools::getValue('PRODUCTCONTACT_EMAIL_ENABLE_DISABLE');
            $enable_phone = (bool) Tools::getValue('PRODUCTCONTACT_PHONE_ENABLE_DISABLE');
            $enable_message = (bool) Tools::getValue('PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE');
            $enable_file = (bool) Tools::getValue('PRODUCTCONTACT_FILE_ENABLE_DISABLE');
            $enable_custom = (bool) Tools::getValue('PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE');
            $file_size = (int) Tools::getValue('PRODUCTCONTACT_MAX_FILE_SIZE');
            $file_type = pSQL(Tools::getValue('PRODUCTCONTACT_ACCEPTED_FILE_TYPES'));
            if ($product_methods == 0) {
                $products = (Tools::getValue('related_product')) ?
                implode(',', Tools::getValue('related_product')) : '';
            } else {
                $products = (Tools::getValue('related_products')) ?
                implode(',', Tools::getValue('related_products')) : '';
            }
            $product_shops = (Tools::getValue('checkBoxShopAsso_configuration')) ?
            implode(',', Tools::getValue('checkBoxShopAsso_configuration')) : '';
            $product_captcha = (string) (Tools::getValue('product_captcha')) ?
            Tools::getValue('product_captcha') : '';
            $front_text = array();
            foreach ($_POST as $key => $value) {
                if (preg_match('/front_text_/i', $key)) {
                    if (!Validate::isMessage($value)) {
                        $this->context->controller->errors[] = $this->l('Invalid button text');
                    } else {
                        $id_lang = preg_split('/front_text_/i', $key);
                        $front_text[(int) $id_lang[1]] = $value;
                    }
                }
            }
            if (!Validate::isEmail($email)) {
                $this->context->controller->errors[] = $this->l('Invalid email');
            } elseif (!$this->context->controller->errors) {
                Configuration::updateValue('front_text', $front_text, true);
                Configuration::updateValue('product_contact_email', $email);
                Configuration::updateValue('product_contact_themes', $theme);
                Configuration::updateValue('product_contact_method', $product_method);
                //Configuration::updateValue('product_contact_form', (int) $custom_form);
                Configuration::updateValue('product_contact_registered_users', $register);
                Configuration::updateValue('product_contact_categories', $categories);
                Configuration::updateValue('product_contact_fields', $f_name);
                Configuration::updateValue('product_contact_hooks', $product_hook);
                Configuration::updateValue('PRODUCTCONTACT_FIRST_ENABLE_DISABLE', $enable_first);
                Configuration::updateValue('PRODUCTCONTACT_LAST_ENABLE_DISABLE', $enable_last);
                Configuration::updateValue('PRODUCTCONTACT_EMAIL_ENABLE_DISABLE', $enable_email);
                Configuration::updateValue('PRODUCTCONTACT_PHONE_ENABLE_DISABLE', $enable_phone);
                Configuration::updateValue('PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE', $enable_message);
                Configuration::updateValue('PRODUCTCONTACT_FILE_ENABLE_DISABLE', $enable_file);
                Configuration::updateValue('PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE', $enable_custom);
                Configuration::updateValue('PRODUCTCONTACT_MAX_FILE_SIZE', $file_size);
                Configuration::updateValue('PRODUCTCONTACT_ACCEPTED_FILE_TYPES', $file_type);
                if ($product_methods == 0) {
                    Configuration::updateValue('product_contact_product', $products);
                } else {
                    Configuration::deleteByName('product_contact_product', $products);
                    Configuration::updateValue('product_contact_products', $products);
                }
                Configuration::updateValue('product_captcha', $product_captcha);
                Configuration::updateValue('PRODUCT_CONTACT_SHOPS', $product_shops);
                $this->context->controller->confirmations[] = $this->l(
                    'Settings Saved Successfully'
                );
            }
        }
        if (Tools::getValue('action') == 'getproducts') {
            $this->getSearchProducts();
            die;
        }
    }

    public function hookDisplayProductButtons()
    {
        $hook = (int) Configuration::get('product_contact_hooks');
        $isRegisteredUser = Configuration::get('product_contact_registered_users') ?
        Context::getContext()->customer->isLogged() : 1;
        if ($hook == 1 && $isRegisteredUser) {
            return $this->getHooksData();
        }
    }

    public function hookDisplayFooterProduct()
    {
        $hook = (int) Configuration::get('product_contact_hooks');
        $isRegisteredUser = Configuration::get('product_contact_registered_users') ?
        Context::getContext()->customer->isLogged() : 1;
        if ($hook == 2 && $isRegisteredUser) {
            return $this->getHooksData();
        }
    }

    public function hookDisplayLeftColumnProduct()
    {
        $hook = (int) Configuration::get('product_contact_hooks');
        $isRegisteredUser = Configuration::get('product_contact_registered_users') ?
        Context::getContext()->customer->isLogged() : 1;
        if ($hook == 3 && $isRegisteredUser) {
            return $this->getHooksData();
        }
    }

    public function hookDisplayRightColumnProduct()
    {
        $hook = (int) Configuration::get('product_contact_hooks');
        $isRegisteredUser = Configuration::get('product_contact_registered_users') ?
        Context::getContext()->customer->isLogged() : 1;
        if ($hook == 4 && $isRegisteredUser) {
            return $this->getHooksData();
        }
    }

    public function hookDisplayCustomProductContact()
    {
        $hook = (int) Configuration::get('product_contact_hooks');
        $isRegisteredUser = Configuration::get('product_contact_registered_users') ?
        Context::getContext()->customer->isLogged() : 1;
        if ($hook == 5 && $isRegisteredUser) {
            return $this->getHooksData();
        }
    }

    public function getHooksData()
    {
        $id_product = (int) Tools::getValue('id_product');
        $product_methods = Configuration::get('product_contact_method');
        $product_cats = Product::getProductCategories((int) $id_product);
        if ($product_methods == 0) {
            $products = (Configuration::get('product_contact_product')) ?
            explode(',', Configuration::get('product_contact_product')) : array();
        } else {
            $categories = (Configuration::get('product_contact_categories')) ?
            explode(',', Configuration::get('product_contact_categories')) : array();
            $products = (Configuration::get('product_contact_products')) ?
            explode(',', Configuration::get('product_contact_products')) : array();
        }
        if (isset($categories) && is_array($categories) && isset($product_cats)) {
            $category_set = array_intersect($categories, $product_cats);
        }
        $theme = (int) Configuration::get('product_contact_themes');
        $show = true;
        if (Shop::isFeatureActive() &&
            Configuration::get('PRODUCT_CONTACT_SHOPS') &&
            !in_array($this->context->shop->id, explode(',', Configuration::get('PRODUCT_CONTACT_SHOPS')))) {
            $show = false;
        } elseif (empty($category_set) && isset($categories)) {
            $show = false;
        } elseif (isset($products) & $products && !in_array($id_product, $products)) {
            $show = false;
        }if ($show) {
            $this->context->smarty->assign(
                array(
                    'id_module' => $this->id,
                    'id_product' => $id_product,
                )
            );
            if ($theme == 1) {
                return $this->display(
                    __FILE__,
                    '/views/templates/hook/frontproductcontact_theme2.tpl'
                );
            } else {
                return $this->display(
                    __FILE__,
                    '/views/templates/hook/frontproductcontact_theme1.tpl'
                );
            }
        }
    }

    public function hookHeader($params)
    {
        Media::addJsDef(array(
            'controller_link' => $this->context->link->getModuleLink(
                'productcontact',
                'contact'
            ),
            'fname_error' => $this->l('Enter valid first name'),
            'lname_error' => $this->l('Enter valid last name'),
            'email_error' => $this->l('Enter valid email'),
            'phn_error' => $this->l('Enter valid phone number'),
            'msg_error' => $this->l('Enter valid message'),
            'not_supported' => $this->l('Select file according to given extensions'),
            'file_size' => $this->l('Your file must be less than '),
            'mail_error' => $this->l('Your data is submitted. Wait for response.'),
            'ok_label' => $this->l('Ok'),
            'site_key' => Configuration::get('product_captcha'),
            'form_theme' => (int) Configuration::get('product_contact_themes'),
            'submit_success' => $this->l('Your query has been submitted successfully.'),
            'submit_error' => $this->l('Your query could not be sent. Please try again later.'),
            'enable_first' => (bool) Configuration::get('PRODUCTCONTACT_FIRST_ENABLE_DISABLE'),
            'enable_last' => (bool) Configuration::get('PRODUCTCONTACT_LAST_ENABLE_DISABLE'),
            'enable_email' => (bool) Configuration::get('PRODUCTCONTACT_EMAIL_ENABLE_DISABLE'),
            'enable_phone' => (bool) Configuration::get('PRODUCTCONTACT_PHONE_ENABLE_DISABLE'),
            'enable_message' => (bool) Configuration::get('PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE'),
            'enable_file' => (bool) Configuration::get('PRODUCTCONTACT_FILE_ENABLE_DISABLE'),
            'enable_custom' => (bool) Configuration::get('PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE'),
        ));
        if ((int) Configuration::get('product_contact_themes') == 1) {
            $this->context->controller->addCSS($this->_path . 'views/css/theme2-form.css', 'all');
        }
        $this->context->controller->addCSS($this->_path . 'views/css/fancy.css', 'all');
        $this->context->controller->addCSS($this->_path . 'views/css/jquery.fbox.css', 'all');
        $this->context->controller->addJS($this->_path . 'views/js/validate.js');
        $this->context->controller->addJS($this->_path . 'views/js/jquery.fbox.js');
        $this->context->controller->addJS($this->_path . 'views/js/product-contact.js');
        $this->context->controller->addJS($this->_path . 'views/js/jquery_placeholder.js');
    }

    public function hookActionExportGDPRData($customer)
    {
        if (!Tools::isEmpty($customer['email']) && Validate::isEmail($customer['email'])) {
            $sql = "SELECT * FROM " . _DB_PREFIX_ . "contact_product WHERE id_customer = '" .
            pSQL($customer['id']) . "'";
            $res = Db::getInstance()->ExecuteS($sql);
            $result = array();
            foreach ($res as $key => $res1) {
                $result[$key][$this->l('First Name')] = $res1['fname'];
                $result[$key][$this->l('Last Name')] = $res1['lname'];
                $result[$key][$this->l('Email')] = $res1['email'];
                $result[$key][$this->l('Phone Number')] = $res1['phone'];
                $result[$key][$this->l('Comment')] = $res1['comment'];
            }
            if ($result) {
                return json_encode($result);
            } else {
                return json_encode($this->l('ProductContact Popup : Unable to export customer using email.'));
            }
        }
    }

    public function hookActionDeleteGDPRCustomer($customer)
    {
        if (!empty($customer['email']) && Validate::isEmail($customer['email'])) {
            $sql = "DELETE FROM " . _DB_PREFIX_ . "contact_product WHERE id_customer = '" . pSQL($customer['id']) . "'";
            if (Db::getInstance()->execute($sql)) {
                return json_encode(true);
            }
            return json_encode($this->l('ProductContact Popup : Unable to delete customer using email.'));
        }
    }

    protected function getSearchProducts()
    {
        $query = Tools::getValue('q', false);
        if (!$query || $query == '' || Tools::strlen($query) < 1) {
            die(json_encode($this->l('Found Nothing.')));
        }

        /*
         * In the SQL request the "q" param is used entirely to match result in database.
         * In this way if string:"(ref : #ref_pattern#)" is displayed on the return list,
         * they are no return values just because string:"(ref : #ref_pattern#)"
         * is not write in the name field of the product.
         * So the ref pattern will be cut for the search request.
         */
        if ($pos = strpos($query, ' (ref:')) {
            $query = Tools::substr($query, 0, $pos);
        }

        $excludeIds = Tools::getValue('excludeIds', false);
        if ($excludeIds && $excludeIds != 'NaN') {
            $excludeIds = implode(',', array_map('intval', explode(',', $excludeIds)));
        } else {
            $excludeIds = '';
        }

        // Excluding downloadable products from packs because download from pack is not supported
        $forceJson = Tools::getValue('forceJson', false);
        $disableCombination = Tools::getValue('disableCombination', false);
        $excludeVirtuals = (bool) Tools::getValue('excludeVirtuals', true);
        $exclude_packs = (bool) Tools::getValue('exclude_packs', true);

        $context = Context::getContext();

        $sql = 'SELECT p.`id_product`, pl.`link_rewrite`, p.`reference`, pl.`name`, image_shop.`id_image` id_image, il.`legend`, p.`cache_default_attribute`
                FROM `' . _DB_PREFIX_ . 'product` p
                ' . Shop::addSqlAssociation('product', 'p') . '
                LEFT JOIN `' . _DB_PREFIX_ . 'product_lang` pl ON (pl.id_product = p.id_product AND pl.id_lang = ' . (int) $context->language->id . Shop::addSqlRestrictionOnLang('pl') . ')
                LEFT JOIN `' . _DB_PREFIX_ . 'image_shop` image_shop
                    ON (image_shop.`id_product` = p.`id_product` AND image_shop.cover=1 AND image_shop.id_shop=' . (int) $context->shop->id . ')
                LEFT JOIN `' . _DB_PREFIX_ . 'image_lang` il ON (image_shop.`id_image` = il.`id_image` AND il.`id_lang` = ' . (int) $context->language->id . ')
                WHERE (pl.name LIKE \'%' . pSQL($query) . '%\' OR p.reference LIKE \'%' . pSQL($query) . '%\')' .
            (!empty($excludeIds) ? ' AND p.id_product NOT IN (' . $excludeIds . ') ' : ' ') .
            ($excludeVirtuals ? 'AND NOT EXISTS (SELECT 1 FROM `' . _DB_PREFIX_ . 'product_download` pd WHERE (pd.id_product = p.id_product))' : '') .
            ($exclude_packs ? 'AND (p.cache_is_pack IS NULL OR p.cache_is_pack = 0)' : '') .
            ' GROUP BY p.id_product';

        $items = Db::getInstance()->executeS($sql);
        if ($items && ($disableCombination || $excludeIds)) {
            $results = array();
            foreach ($items as $item) {
                if (!$forceJson) {
                    $item['name'] = str_replace('|', '&#124;', $item['name']);
                    $results[] = trim($item['name']) . (!empty($item['reference']) ? ' (ref: ' . $item['reference'] . ')' : '') . '|' . (int) $item['id_product'];
                } else {
                    $cover = Product::getCover($item['id_product']);
                    $results[] = array(
                        'id' => $item['id_product'],
                        'name' => $item['name'] . (!empty($item['reference']) ? ' (ref: ' . $item['reference'] . ')' : ''),
                        'ref' => (!empty($item['reference']) ? $item['reference'] : ''),
                        'image' => str_replace('http://', Tools::getShopProtocol(), $context->link->getImageLink($item['link_rewrite'], (($item['id_image']) ? $item['id_image'] : $cover['id_image']), $this->getFormatedName('home'))),
                    );
                }
            }

            if (!$forceJson) {
                echo implode("\n", $results);
            } else {
                echo json_encode($results);
            }
        } elseif ($items) {
            // packs
            $results = array();
            foreach ($items as $item) {
                // check if product have combination
                if (Combination::isFeatureActive() && $item['cache_default_attribute']) {
                    $sql = 'SELECT pa.`id_product_attribute`, pa.`reference`, ag.`id_attribute_group`, pai.`id_image`, agl.`name` AS group_name, al.`name` AS attribute_name,
                                a.`id_attribute`
                            FROM `' . _DB_PREFIX_ . 'product_attribute` pa
                            ' . Shop::addSqlAssociation('product_attribute', 'pa') . '
                            LEFT JOIN `' . _DB_PREFIX_ . 'product_attribute_combination` pac ON pac.`id_product_attribute` = pa.`id_product_attribute`
                            LEFT JOIN `' . _DB_PREFIX_ . 'attribute` a ON a.`id_attribute` = pac.`id_attribute`
                            LEFT JOIN `' . _DB_PREFIX_ . 'attribute_group` ag ON ag.`id_attribute_group` = a.`id_attribute_group`
                            LEFT JOIN `' . _DB_PREFIX_ . 'attribute_lang` al ON (a.`id_attribute` = al.`id_attribute` AND al.`id_lang` = ' . (int) $context->language->id . ')
                            LEFT JOIN `' . _DB_PREFIX_ . 'attribute_group_lang` agl ON (ag.`id_attribute_group` = agl.`id_attribute_group` AND agl.`id_lang` = ' . (int) $context->language->id . ')
                            LEFT JOIN `' . _DB_PREFIX_ . 'product_attribute_image` pai ON pai.`id_product_attribute` = pa.`id_product_attribute`
                            WHERE pa.`id_product` = ' . (int) $item['id_product'] . '
                            GROUP BY pa.`id_product_attribute`, ag.`id_attribute_group`
                            ORDER BY pa.`id_product_attribute`';

                    $combinations = Db::getInstance()->executeS($sql);
                    if (!empty($combinations)) {
                        foreach ($combinations as $combination) {
                            $cover = Product::getCover($item['id_product']);
                            $results[$combination['id_product_attribute']]['id'] = $item['id_product'];
                            $results[$combination['id_product_attribute']]['id_product_attribute'] = $combination['id_product_attribute'];
                            !empty($results[$combination['id_product_attribute']]['name']) ?
                            $results[$combination['id_product_attribute']]['name'] .= ' ' .
                            $combination['group_name'] . '-' . $combination['attribute_name']
                            : $results[$combination['id_product_attribute']]['name'] = $item['name'] . ' ' .
                                $combination['group_name'] . '-' . $combination['attribute_name'];
                            if (!empty($combination['reference'])) {
                                $results[$combination['id_product_attribute']]['ref'] = $combination['reference'];
                            } else {
                                $results[$combination['id_product_attribute']]['ref'] = !empty($item['reference']) ? $item['reference'] : '';
                            }
                            if (empty($results[$combination['id_product_attribute']]['image'])) {
                                $results[$combination['id_product_attribute']]['image'] = str_replace(
                                    'http://',
                                    Tools::getShopProtocol(),
                                    $context->link->getImageLink(
                                        $item['link_rewrite'],
                                        (($combination['id_image']) ? $combination['id_image'] : $cover['id_image']),
                                        $this->getFormatedName('home')
                                    )
                                );
                            }
                        }
                    } else {
                        $results[] = array(
                            'id' => $item['id_product'],
                            'name' => $item['name'],
                            'ref' => (!empty($item['reference']) ? $item['reference'] : ''),
                            'image' => str_replace(
                                'http://',
                                Tools::getShopProtocol(),
                                $context->link->getImageLink(
                                    $item['link_rewrite'],
                                    $item['id_image'],
                                    $this->getFormatedName('home')
                                )
                            ),
                        );
                    }
                } else {
                    $results[] = array(
                        'id' => $item['id_product'],
                        'name' => $item['name'],
                        'ref' => (!empty($item['reference']) ? $item['reference'] : ''),
                        'image' => str_replace(
                            'http://',
                            Tools::getShopProtocol(),
                            $context->link->getImageLink(
                                $item['link_rewrite'],
                                $item['id_image'],
                                $this->getFormatedName('home')
                            )
                        ),
                    );
                }
            }
            echo json_encode(array_values($results));
        } else {
            echo json_encode(array());
        }
    }

    public function getFormatedName($name)
    {
        $theme_name = Context::getContext()->shop->theme_name;
        $name_without_theme_name = str_replace(array('_' . $theme_name, $theme_name . '_'), '', $name);
        //check if the theme name is already in $name if yes only return $name
        if (strstr($name, $theme_name) && ImageType::getByNameNType($name, 'products')) {
            return $name;
        } elseif (ImageType::getByNameNType($name_without_theme_name . '_' . $theme_name, 'products')) {
            return $name_without_theme_name . '_' . $theme_name;
        } elseif (ImageType::getByNameNType($theme_name . '_' . $name_without_theme_name, 'products')) {
            return $theme_name . '_' . $name_without_theme_name;
        } else {
            return $name_without_theme_name . '_default';
        }
    }

    public function installProductContactUpdates()
    {
        $db_data = CustomFormModel::upgradeProductContact();
        $new_hooks = $this->registerHook(
            array(
                'displayLeftColumnProduct',
                'displayRightColumnProduct',
                'displayFooterProduct',
                'displayCustomProductContact',
            )
        );
        mkdir(_PS_IMG_DIR_ . 'productcontact', 0777);
        return $db_data . $new_hooks;
    }
}
