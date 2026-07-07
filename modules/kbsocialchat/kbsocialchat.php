<?php
/**
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 * We offer the best and most useful modules PrestaShop and modifications for your online store.
 *
 * @author    knowband.com <support@knowband.com>
 * @copyright 2018 Knowband
 * @license   see file: LICENSE.txt
 * @category  PrestaShop Module
 *
 *
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class Kbsocialchat extends Module
{

    public function __construct()
    {
        $this->name = 'kbsocialchat';
        $this->tab = 'front_office_features';
        $this->version = '1.0.1';
        $this->author = 'knowband';
        $this->need_instance = 1;
        $this->module_key = '0713319e450ac8653b912ee1a8882bc4';
        $this->lang = true;
        $this->bootstrap = true;
        parent::__construct();
        $this->displayName = $this->l('Social Network Live Chat Messenger');
        $this->description = $this->l('Adds the Social live chat messenger in front of your store');

        $this->ps_versions_compliancy = array('min' => '1.6.0.4', 'max' => _PS_VERSION_);
    }
    /*
     * Install function to install module
     */
    public function install()
    {
        /*
         * Register various hook functions
         */
        if (!parent::install() || !$this->registerhook('displayheader')) {
            return false;
        }
        return true;
    }
    

    /*
     * Function to uninstall the module with 
     * unregister various hook and 
     * also delete the configuration setting
     */

    public function uninstall()
    {
        if (!parent::uninstall() || !$this->unregisterhook('displayheader')) {
            return false;
        }

        return true;
    }
    
    public function getContent()
    {
        $output = '';
        if (Tools::isSubmit('kb_fb_messenger_settings')) {
            $all_values = Tools::getAllValues();
            $values = Tools::jsonEncode($all_values, true);
            Configuration::updateValue('kb_messegner_settings', $values, false, null, $this->context->shop->id);
            $output .= $this->displayConfirmation($this->l('Settings updated')).$this->context->smarty->fetch(_PS_MODULE_DIR_ . $this->name.'/views/templates/admin/messenger_basic_settings.tpl');
        }

        $controllers_name = $this->getControllers();
        $controllers_original = Dispatcher::getControllers(_PS_FRONT_CONTROLLER_DIR_);
        $controllers = array_unique(array_merge($controllers_original, $controllers_name));

        $options = array();

        foreach ($controllers as $key => $value) {
            $options[] = array(
                'id_page_type' => $key,
                'name' => $value,
            );
        }

        $fields_form = array(
            'form' => array(
                'legend' => array(
                    'title' => $this->l('Messenger Basic Settings'),
                    'icon' => 'icon-cog'
                ),
                'input' => array(
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Enable'),
                        'name' => 'enable_messenger',
                        'values' => array(
                            array(
                                'value' => 1
                            ),
                            array(
                                'value' => 0
                            )
                        ),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Facebook App ID'),
                        'name' => 'fb_app_id',
                        'hint' => $this->l('Enter the Facebook App ID in this field'),
                        'col' => 3,
                        'required' => true
                    ),
                    array(
                        'type' => 'color',
                        'label' => $this->l('Theme Color'),
                        'name' => 'fb_theme_color',
                        'hint' => $this->l('Select the icon color according to your theme'),
                        'desc' => $this->l('If you will leave this field blank then it the icon in front will be displayed in this natural color'),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Page ID'),
                        'name' => 'fb_page_id',
                        'hint' => $this->l('Enter the page ID for which you want to enable the messenger'),
                        'col' => 3,
                        'required' => true
                    ),
                    array(
                        'type' => 'select',
                        'label' => $this->l('Select the Page'),
                        'name' => 'show_on[]',
                        'multiple' => 'multiple',
                        'hint' => $this->l('Select the Page to display CSS and JS'),
                        'desc' => $this->l('If no pages are selected than the module will be enabled on all the pages'),
                        'is_bool' => true,
                        'options' => array(
                            'query' => $options,
                            'id' => 'id_page_type',
                            'name' => 'name',
                        ),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Set greeting message delay'),
                        'name' => 'greeting_message_delay',
                        'hint' => $this->l('Sets the number of seconds of delay before the greeting dialog is shown after the plugin is loaded. This can be used to customize when you want the greeting dialog to appear.'),
                        'desc' => $this->l('If you want to display the greeting messages immediately then enter 0, please note that the value should be entered in seconds and will work only for the first time the user enters your store'),
                        'col' => 2,
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Logged in greeting message'),
                        'name' => 'logged_in_message',
                        'hint' => $this->l('The greeting text that will be displayed if the user is currently logged in to Facebook. Maximum 80 characters.'),
                        'desc' => $this->l('If you do not want to display any login message then please enter no value in this field'),
                        'col' => 7,
                        'lang' => true,
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Logged out greeting message'),
                        'name' => 'logged_out_message',
                        'hint' => $this->l('The greeting text that will be displayed if the user is currently logged in to Facebook. Maximum 80 characters.'),
                        'desc' => $this->l('If you do not want to display any log out message then please enter no value in this field'),
                        'col' => 7,
                        'lang' => true,
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                    'class' => 'btn btn-default pull-right form_kb_add_general'
                ),
            )
        );

        $languages = Language::getLanguages(true);
        foreach ($languages as $k => $language) {
            $languages[$k]['is_default'] = ((int) ($language['id_lang'] == $this->context->language->id));
        }
        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->module = $this;
        $lang = new Language((int) Configuration::get('PS_LANG_DEFAULT'));
        $language = Language::getLanguages(true);
        $helper->default_form_language = $lang->id;
        $helper->languages = $languages;
        $helper->submit_action = 'kb_fb_messenger_settings';
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;

        $values = Configuration::get('kb_messegner_settings', null, null, $this->context->shop->id);
        $values = Tools::jsonDecode($values);

        if (isset($values->kb_fb_messenger_settings)) {
            $helper->fields_value['enable_messenger'] = $values->enable_messenger;
            $helper->fields_value['fb_app_id'] = $values->fb_app_id;
            $helper->fields_value['fb_page_id'] = $values->fb_page_id;
            $helper->fields_value['greeting_message_delay'] = $values->greeting_message_delay;
            foreach ($languages as $id_lang => $lang_array) {
                $index = 'logged_in_message_'.$lang_array['id_lang'];
                $helper->fields_value['logged_in_message'][$lang_array['id_lang']] = $values->$index;
                $index = 'logged_out_message_'.$lang_array['id_lang'];
                $helper->fields_value['logged_out_message'][$lang_array['id_lang']] = $values->$index;
                unset($id_lang);
            }
            if (isset($values->show_on)) {
                $helper->fields_value['show_on[]'] = $values->show_on;
            } else {
                $helper->fields_value['show_on[]'] = array();
            }
            $helper->fields_value['fb_theme_color'] = $values->fb_theme_color;
        } else {
            $helper->fields_value['enable_messenger'] = 0;
            $helper->fields_value['fb_app_id'] = "";
            $helper->fields_value['fb_page_id'] = "";
            $helper->fields_value['greeting_message_delay'] = "";
            foreach ($languages as $id_lang => $lang_array) {
                $helper->fields_value['logged_in_message'][$lang_array['id_lang']] = "";
                $helper->fields_value['logged_out_message'][$lang_array['id_lang']] = "";
            }
            $helper->fields_value['show_on[]'] = array();
            $helper->fields_value['fb_theme_color'] = '#33DAFF';
        }
        $kb_form_contents = $helper->generateForm(array($fields_form));


        $this->context->controller->addJS($this->_path . 'views/js/admin/admin.js');
        $this->context->controller->addJS($this->_path . 'views/js/velovalidation.js');

        return $output.$this->context->smarty->fetch(_PS_MODULE_DIR_ . $this->name.'/views/templates/admin/messenger_basic_settings.tpl').$kb_form_contents;
    }

    public function hookDisplayHeader()
    {
        
        $messenger_settings = Configuration::get('kb_messegner_settings', null, null, $this->context->shop->id);
        $messenger_settings = Tools::jsonDecode($messenger_settings);

        if (isset($messenger_settings->enable_messenger) && $messenger_settings->enable_messenger == 1) {
            $show_on = $messenger_settings->show_on;
            $flag = false;

            if (count($show_on) != 0) {
                foreach ($show_on as $key => $value) {
                    if ($value == 'auth' && Tools::getValue('controller') == 'authentication') {
                        $flag = true;
                    }

                    if ($value == Tools::getValue('controller')) {
                        $flag = true;
                    }
                    unset($key);
                }
            } else {
                $flag = true;
            }

            if ($flag) {
                $this->context->smarty->assign('fb_app_id', $messenger_settings->fb_app_id);
                $this->context->smarty->assign('fb_page_id', $messenger_settings->fb_page_id);
                $this->context->smarty->assign('fb_theme_color', $messenger_settings->fb_theme_color);
                $index = 'logged_in_message_'.$this->context->language->id;
                $this->context->smarty->assign('loggedinmessage', $messenger_settings->$index);
                $index = 'logged_out_message_'.$this->context->language->id;
                $this->context->smarty->assign('loggedoutmessage', $messenger_settings->$index);
                $this->context->smarty->assign('greeting_message_delay', $messenger_settings->greeting_message_delay);

                return $this->display(__FILE__, 'views/templates/front/messenger.tpl');
            }
        }
    }
    
    public function getControllers()
    {
        $controllers_name = array(
        'address' => $this->l('New Address Page'),
        'addresses' => $this->l('Addresses Page'),
        'attachment' => $this->l('Attachment Page'),
        'auth' => $this->l('Login Page'),
        'bestsales' => $this->l('Best Sales Page'),
        'cart' => $this->l('Cart Page'),
        'category' => $this->l('Category Page'),
        'changecurrency' => $this->l('Change Currency Page'),
        'cms' => $this->l('Cms Page'),
        'compare' => $this->l('Compare Page'),
        'contact' => $this->l('Contact Page'),
        'discount' => $this->l('Discount Page'),
        'getfile' => $this->l('Get File Page'),
        'guesttracking' => $this->l('Guest Tracking Page'),
        'history' => $this->l('History Page'),
        'identity' => $this->l('Identity Page'),
        'index' => $this->l('Home Page'),
        'manufacturer' => $this->l('Manufacturer Page'),
        'myaccount' => $this->l('MyAccount Page'),
        'newproducts' => $this->l('New Products Page'),
        'orderconfirmation' => $this->l('Order Confirmation Page'),
        'order' => $this->l('Order Page'),
        'orderdetail' => $this->l('Order Detail Page'),
        'orderfollow' => $this->l('Order Follow Page'),
        'orderopc' => $this->l('Order Opc Page'),
        'orderreturn' => $this->l('Order Return Page'),
        'orderslip' => $this->l('Order Slip Page'),
        'pagenotfound' => $this->l('Page Not Found Page'),
        'parentorder' => $this->l('Parent Order Page'),
        'password' => $this->l('Password Page'),
        'pdfinvoice' => $this->l('Pdf Invoice Page'),
        'pdforderreturn' => $this->l('Pdf Order Return Page'),
        'pdforderslip' => $this->l('Pdf Order Slip Page'),
        'pricesdrop' => $this->l('Prices Drop Page'),
        'product' => $this->l('Product Page'),
        'search' => $this->l('Search Page'),
        'sitemap' => $this->l('Sitemap Page'),
        'statistics' => $this->l('Statistics Page'),
        'stores' => $this->l('Stores Page'),
        'supplier' => $this->l('Supplier Page'),
        );

        return $controllers_name;
    }
}
