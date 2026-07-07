<?php
/**
* 2014 Agence Bondaty and Co
*
* @author    Agence Bondaty and Co <support@bondaty-and-co.fr>
* @copyright 2014 Agence Bondaty and Co
* @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
* Agence Bondaty and Co
*/

if (!defined('_PS_VERSION_')) {
    exit;
}

class FormProduct extends Module
{
    private $html = '';
    public $errors = array();
    public $context;
    public $token;
    public function __construct()
    {
        $this->name = 'formproduct';
        $this->version = '1.3.3';
        $this->author = 'Bondaty and Co';
        $this->tab = 'front_office_features';
        $this->need_instance = 0;
        $this->secure_key = Tools::encrypt($this->name);
        $this->module_key = "4daae1d9c1f6ca62dc603faab492c645";
        $this->author_address = '0x68cb9543021264b7d13055a703A60e3a07BE03Df';
        $this->bootstrap = true;
        parent::__construct();
            $this->displayName = $this->l('Contact form page products');
            $this->description = $this->l('Your customers to contact you from your product page.');
            $this->ps_versions_compliancy = array('min' => '1.7.0.0', 'max' => _PS_VERSION_);
    }
    public function install()
    {
        return parent::install()
        && $this->registerHook('displayReassurance')
        && Configuration::updateValue('formproduct_emails', Configuration::get('PS_SHOP_EMAIL'))
        && Configuration::updateValue('FP_VISABLE_PHONE_NUMBER', 1)
        && Configuration::updateValue('FP_OBLIGATORY_PHONE_NUMBER', 1)
        && Configuration::updateValue('FP_VISABLE_COMPANY', 1)
        && Configuration::updateValue('FP_OBLIGATORY_COMPANY', 1)
        && Configuration::updateValue('FP_SEND_COPY_OF_MESSAGE', 1)
        && Configuration::updateValue('FP_EMAIL_ADRESS', Configuration::get('PS_SHOP_EMAIL'));
    }
    public function uninstall()
    {
        return parent::uninstall()
        && $this->unregisterHook('displayReassurance')
        && Configuration::deleteByName('formproduct_emails', Configuration::get('PS_SHOP_EMAIL'))
        && Configuration::deleteByName('FP_VISABLE_PHONE_NUMBER')
        && Configuration::deleteByName('FP_OBLIGATORY_PHONE_NUMBER')
        && Configuration::deleteByName('FP_VISABLE_COMPANY')
        && Configuration::deleteByName('FP_OBLIGATORY_COMPANY')
        && Configuration::deleteByName('FP_SEND_COPY_OF_MESSAGE')
        && Configuration::deleteByName('FP_EMAIL_ADRESS');
    }
    public function getContent()
    {
        if (Tools::isSubmit('btnSubmit')) {
            Configuration::updateValue('FP_VISABLE_PHONE_NUMBER', Tools::getValue('FP_VISABLE_PHONE_NUMBER'));
            Configuration::updateValue('FP_OBLIGATORY_PHONE_NUMBER', Tools::getValue('FP_OBLIGATORY_PHONE_NUMBER'));
            Configuration::updateValue('FP_VISABLE_COMPANY', Tools::getValue('FP_VISABLE_COMPANY'));
            Configuration::updateValue('FP_OBLIGATORY_COMPANY', Tools::getValue('FP_OBLIGATORY_COMPANY'));
            Configuration::updateValue('FP_SEND_COPY_OF_MESSAGE', Tools::getValue('FP_SEND_COPY_OF_MESSAGE'));
            Configuration::updateValue('FP_EMAIL_ADRESS', Tools::getValue('FP_EMAIL_ADRESS'));
            $this->html .= $this->displayConfirmation($this->l('Settings updated successfully.'));
        }
        $this->html = '';
        $this->html .= $this->renderForm();
        return $this->html;
    }
    public function getPages()
    {
        $page_name  = Dispatcher::getInstance()->getController();
        $page_restriction = '1';
        if ($page_name == 'product') {
            return $page_restriction;
        }
    }
    public function hookDisplayReassurance()
    {
        /* Product informations */
        
        $this->context = Context::getContext();
        $product = new Product((int)Tools::getValue('id_product'), false, $this->context->language->id);
        $image = Product::getCover((int)$product->id);
        $this->phone_visable = (int)Configuration::get('FP_VISABLE_PHONE_NUMBER');
        $this->phone_obligatory = (int)Configuration::get('FP_OBLIGATORY_PHONE_NUMBER');
        $this->company_visable = (int)Configuration::get('FP_VISABLE_COMPANY');
        $this->company_obligatory = (int)Configuration::get('FP_OBLIGATORY_COMPANY');
        $this->message_send = (int)Configuration::get('FP_SEND_COPY_OF_MESSAGE');
        $customer = new Customer((int)$this->context->cookie->id_customer);
        $logged = $this->context->customer->isLogged();
        $page_product = $this->getPages();
        $this->context->smarty->assign(array(
            'phone_visable' => (int)Configuration::get('FP_VISABLE_PHONE_NUMBER'),
            'phone_obligatory' => (int)Configuration::get('FP_OBLIGATORY_PHONE_NUMBER'),
            'company_visable' => (int)Configuration::get('FP_VISABLE_COMPANY'),
            'company_obligatory' => (int)Configuration::get('FP_OBLIGATORY_COMPANY'),
            'message_send' => (int)Configuration::get('FP_SEND_COPY_OF_MESSAGE'),
            'product' => $product,
            'pcf_product' => $product,
            'pcf_product_cover' => (int)$product->id.'-'.(int)$image['id_image'],
            'pcf_secure_key' => $this->secure_key,
            'formproduct_emails' => Configuration::get('FP_EMAIL_ADRESS'),
            'logged' => $logged,
            'page_product' => $page_product,
            'email' => $customer->email,
            'lastname' => $customer->lastname,
            'firstname' => $customer->firstname,
        ));
        return $this->display(__FILE__, 'formproduct-extra.tpl');
    }
    public function renderForm()
    {
            $fields_form = array(
            'form' => array(
                'legend' => array(
                    'title' => $this->l('Setting'),
                    'icon' => 'icon-cogs'
                ),
                'input' => array(
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Visable Company'),
                        'name' => 'FP_VISABLE_COMPANY',
                        'desc' => $this->l('Apparate the case "Company".'),
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled')
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled')
                            )
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Obligatory Company'),
                        'name' => 'FP_OBLIGATORY_COMPANY',
                        'desc' => $this->l('The customer must complete the case "Company".'),
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled')
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled')
                            )
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Visable Phone Number'),
                        'name' => 'FP_VISABLE_PHONE_NUMBER',
                        'desc' => $this->l('Apparate the case "Phone Number".'),
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled')
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled')
                            )
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Obligatory Phone Number'),
                        'name' => 'FP_OBLIGATORY_PHONE_NUMBER',
                        'desc' => $this->l('The customer must complete the case "Phone Number".'),
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled')
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled')
                            )
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Send copy of message to the customer'),
                        'name' => 'FP_SEND_COPY_OF_MESSAGE',
                        'desc' => $this->l('Send copy of message for the customer.'),
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled')
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled')
                            )
                        ),
                    ),
                    array(
                        'type' => 'text',
                        'is_bool' => true, //retro compat 1.5
                        'label' => $this->l('Adress Email'),
                        'name' => 'FP_EMAIL_ADRESS',
                        'desc' => $this->l('You can put one or more email adress separate with "," between them.'),
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                )
            ),
        );
        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = $this->table;
        $lang = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
        $helper->default_form_language = $lang->id;
        $helper->module = $this;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $this->fields_form = array();
        $helper->identifier = $this->identifier;
        $helper->submit_action = 'btnSubmit';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false)
            .'&configure='.$this->name
            .'&tab_module='.$this->tab
            .'&module_name='.$this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->tpl_vars = array(
            'fields_value' => $this->getConfigFieldsValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );
        return $helper->generateForm(array($fields_form));
    }
    public function getConfigFieldsValues()
    {
        return array(
        'FP_VISABLE_PHONE_NUMBER' => Tools::getValue('FP_VISABLE_PHONE_NUMBER', Configuration::get('FP_VISABLE_PHONE_NUMBER')),
        'FP_OBLIGATORY_PHONE_NUMBER' => Tools::getValue('FP_OBLIGATORY_PHONE_NUMBER', Configuration::get('FP_OBLIGATORY_PHONE_NUMBER')),
        'FP_VISABLE_COMPANY' => Tools::getValue('FP_VISABLE_COMPANY', Configuration::get('FP_VISABLE_COMPANY')),
        'FP_OBLIGATORY_COMPANY' => Tools::getValue('FP_OBLIGATORY_COMPANY', Configuration::get('FP_OBLIGATORY_COMPANY')),
        'FP_SEND_COPY_OF_MESSAGE' => Tools::getValue('FP_SEND_COPY_OF_MESSAGE', Configuration::get('FP_SEND_COPY_OF_MESSAGE')),
        'FP_EMAIL_ADRESS' => Tools::getValue('FP_EMAIL_ADRESS', Configuration::get('FP_EMAIL_ADRESS')),
        );
    }
}
