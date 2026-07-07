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
 * @copyright Copyright 2018 © fmemodules
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * @category  FMM Modules
 * @package   productcontact
 */

class ProductContactContactModuleFrontController extends ModuleFrontController
{
    public function __construct()
    {
        parent::__construct();
        $this->context = Context::getContext();
    }

    public function displayAjaxOpenThemeOneForm()
    {
        $this->context = Context::getContext();
        $id_lang = $this->context->language->id;
        $data = CustomFormModel::getAllFieldsData($id_lang);
        $length = count($data);
        $id_module = (int) Tools::getValue('id_module');
        $id_product = (int) Tools::getValue('id_product');
        $enable_first = (bool) Configuration::get('PRODUCTCONTACT_FIRST_ENABLE_DISABLE');
        $enable_last = (bool) Configuration::get('PRODUCTCONTACT_LAST_ENABLE_DISABLE');
        $enable_email = (bool) Configuration::get('PRODUCTCONTACT_EMAIL_ENABLE_DISABLE');
        $enable_phone = (bool) Configuration::get('PRODUCTCONTACT_PHONE_ENABLE_DISABLE');
        $enable_message = (bool) Configuration::get('PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE');
        $enable_file = (bool) Configuration::get('PRODUCTCONTACT_FILE_ENABLE_DISABLE');
        $enable_custom = (bool) Configuration::get('PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE');
        $product = new Product((int) $id_product, true, $this->context->language->id);
        $image = Product::getCover((int) $product->id);
        $this->context->smarty->assign('module_dire', _PS_MODULE_DIR_);
        $url = $this->context->link->getModuleLink(
            'productcontact',
            'contact'
        );
        $theme = (int) Configuration::get('product_contact_themes');
        $force_ssl = (Configuration::get('PS_SSL_ENABLED') &&
            Configuration::get('PS_SSL_ENABLED_EVERYWHERE'));
        $this->context->smarty->assign(
            'base_dir_ssl',
            _PS_BASE_URL_SSL_ . __PS_BASE_URI__
        );
        $this->context->smarty->assign('force_ssl', $force_ssl);
        $this->context->smarty->assign('base_dir', _PS_BASE_URL_ . __PS_BASE_URI__);
        $link_text = Configuration::get('front_text', $this->context->language->id);
        $this->context->smarty->assign(
            'customer',
            ($this->context->customer->isLogged()) ? $this->context->customer : ''
        );
        $this->context->smarty->assign(
            array(
                'link_text' => $link_text,
                'contact_product' => $product,
                'id_module' => $id_module,
                'data' => $data,
                'enable_first' => $enable_first,
                'enable_last' => $enable_last,
                'enable_email' => $enable_email,
                'enable_phone' => $enable_phone,
                'enable_message' => $enable_message,
                'enable_file' => $enable_file,
                'enable_custom' => $enable_custom,
                'length' => $length,
                'id_product' => $id_product,
                'url' => $url,
                'file_types' => Configuration::get('PRODUCTCONTACT_ACCEPTED_FILE_TYPES'),
                'ps_version' => _PS_VERSION_,
                'sitekey' => Configuration::get('product_captcha'),
                'contact_product_cover' => (int) $product->id . '-' .
                (int) $image['id_image'],
            )
        );
        if ($theme == 0) {
            $res = $this->context->smarty->fetch(_PS_MODULE_DIR_ .
            'productcontact/views/templates/hook/theme1_form.tpl');
        } else {
            $res = $this->context->smarty->fetch(_PS_MODULE_DIR_ .
            'productcontact/views/templates/hook/theme2_form.tpl');
        }
        die(json_encode($res));
    }

    public function initContent()
    {
        $request = new ProductContactModel();
        if (Tools::getValue('action') == 'submitRequest') {
            parent::initContent();
            $fname = pSQL(Tools::getValue('first_name'));
            $lname = pSQL(Tools::getValue('last_name'));
            $email = pSQL(Tools::getValue('email'));
            $phone = pSQL(Tools::getValue('phone'));
            $comment = pSQL(Tools::getValue('comment'));
            $quick_request = (int) Tools::getValue('quick_request');
            $enable_file = (bool) Configuration::get('PRODUCTCONTACT_FILE_ENABLE_DISABLE');
            if (isset($_FILES['attachment']['name']) && $enable_file) {
                $pc_file_types = Configuration::get('PRODUCTCONTACT_ACCEPTED_FILE_TYPES');
                $file_types_array = explode(',', $pc_file_types);
                $ext = Tools::strtolower(
                    pathinfo(
                        $_FILES['attachment']['name'],
                        PATHINFO_EXTENSION
                    )
                );
                if (in_array($ext, $file_types_array)) {
                    //if no errors...
                    if (!$_FILES['attachment']['error']) {
                        $filesize = 2097152;
                        $filesizemb = 2;
                        if (Configuration::get('PRODUCTCONTACT_MAX_FILE_SIZE') != '') {
                            $filesizemb = Configuration::get('PRODUCTCONTACT_MAX_FILE_SIZE');
                            $filesize = (int) $filesizemb * 1024 * 1024;
                        }
                        if ($_FILES['attachment']['size'] > ($filesize)) {
                            die(
                                Tools::jsonEncode(
                                    array(
                                        'res' => false,
                                        'error' => 'file_size',
                                        'values' => $filesizemb,
                                    )
                                )
                            );
                        }
                    }
                } else {
                    die(
                        Tools::jsonEncode(
                            array(
                                'res' => false,
                                'error' => 'not_supported',
                            )
                        )
                    );
                }
            }
            $field_input = array();
            $label_input = array();
            $field_input = Tools::getValue('field_input');
            $id_product = (int) Tools::getValue('id_product');
            $id_customer = ($this->context->customer) ? (int) $this->context->customer->id : 0;
            $id_guest = ($this->context->cookie->id_guest) ? (int) $this->context->cookie->id_guest : 0;
            $request->id_customer = (int) $id_customer;
            $request->id_guest = (int) $id_guest;
            $request->id_shop = (int) $this->context->shop->id;
            $request->id_product = $id_product;
            $request->fname = $fname;
            $request->lname = $lname;
            $request->email = $email;
            $request->comment = $comment;
            $request->quick_request = $quick_request;
            $request->phone = $phone;
            $request->status = 0;
            $request->req_date = date('Y-m-d H:i:s');
            $request->reply_date = '0000-00-00 00:00:00';
            if (isset($_FILES['attachment']) && $enable_file) {
                $date = new DateTime();
                $date = date_timestamp_get($date);
                $image = $_FILES['attachment']['tmp_name'];
                $path = _PS_IMG_DIR_ . 'productcontact/';
                $ext = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
                $destination_path = $path . $date . "." . $ext;
                if (move_uploaded_file($image, $destination_path)) {
                    $request->files = $date . "." . $ext;
                }
            }
            /* Email generation */
            if (!$request->add()) {
                die(Tools::jsonEncode(array('res' => false)));
            } else {
                if ($request->id) {
                    if (!empty($field_input)) {
                        foreach ($field_input as $key => $fields) {
                            $label_input = Tools::getValue('label_input_' . (int) $key);
                            $label = preg_replace("/[^a-zA-Z0-9\s]/", "", $label_input);
                            Db::getInstance()->insert('fmm_dynamic_contact_product_data', array(
                                'id_contacts' => (int) ($request->id),
                                'field_values' => pSQL($fields),
                                'label_values' => pSQL($label),
                            ));
                        }
                    }
                }
                $product = new Product((int) $id_product, true, $this->context->language->id);
                $product_link = $this->context->link->getProductLink($product);

                $admin_email = (Configuration::get('product_contact_email')) ?
                Configuration::get('product_contact_email') : Configuration::get('PS_SHOP_EMAIL');
                $shop_name = Configuration::get('PS_SHOP_NAME');
                $templateVars = array(
                    '{product}' => $product->name,
                    '{product_link}' => $product_link,
                    '{fname}' => $fname,
                    '{lname}' => $lname,
                    '{phone}' => $phone,
                    '{email}' => $email,
                    '{comment}' => $comment,
                    '{shop_name}' => $shop_name,
                );
                if (Validate::isEmail($admin_email) && Mail::Send(
                    (int) $this->context->cookie->id_lang,
                    'request',
                    Mail::l('Someone sent a product request', (int) $this->context->cookie->id_lang),
                    $templateVars,
                    $admin_email,
                    null,
                    null,
                    null,
                    null,
                    null,
                    _PS_MODULE_DIR_ . 'productcontact/mails/',
                    false
                )) {
                    die(Tools::jsonEncode(array('res' => true)));
                } else {
                    die(Tools::jsonEncode(array('res' => false)));
                }
            }
        }
    }
}
