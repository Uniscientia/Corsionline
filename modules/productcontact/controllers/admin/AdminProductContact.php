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

class AdminProductContactController extends ModuleAdminController
{
    public function __construct()
    {
        $this->lang = false;
        $this->deleted = false;
        $this->colorOnBackground = false;
        $this->table = 'contact_product';
        $this->className = 'ProductContactModel';
        $this->identifier = 'id_contact';
        $this->_orderBy = 'req_date';
        $this->_orderWay = 'ASC';
        $this->_use_found_rows = true;
        $this->bootstrap = true;
        $this->context = Context::getContext();
        $this->bulk_actions = array(
            'delete' => array(
                'text' => 'Delete selected',
                'confirm' => 'Delete selected items?',
                'icon' => 'icon-trash',
            ),
        );
        parent::__construct();
        $this->fields_list = array(
            'id_contact' => array(
                'title' => 'ID',
                'filter_key' => 'a!id_contact',
                'orderby' => true,
            ),
            'fname' => array(
                'title' => $this->module->l('First Name'),
                'width' => 'auto',
            ),
            'lname' => array(
                'title' => $this->module->l('Last Name'),
                'width' => 'auto',
            ),
            'id_product' => array(
                'title' => $this->module->l('Product'),
                'width' => 'auto',
                'callback' => 'getName',
            ),
            'id_customer' => array(
                'title' => $this->module->l('User Type'),
                'width' => 'auto',
                'callback' => 'getUserStatus',
            ),
            'email' => array(
                'title' => $this->module->l('E-mail'),
                'width' => 'auto',
                'filter_key' => 'a!email',
                'orderby' => true,
            ),
            'status' => array(
                'title' => $this->module->l('Reply'),
                'width' => 'auto',
                'orderby' => false,
                'callback' => 'printOptinIcon',
                'type' => 'bool',
                'align' => 'center',
                'search' => false,
            ),
            'req_date' => array(
                'title' => $this->l('Requested date'),
                'align' => 'right',
                'filter_key' => 'a!req_date',
                'orderby' => false,
            ),
        );
    }

    public function printOptinIcon($value, $row)
    {
        return ($value ? '<img src="../img/admin/enabled.gif">' : '<img src="../img/admin/disabled.gif">');
    }

    public function getName($row)
    {
        if (!empty($row)) {
            return Product::getProductName($row);
        }
    }

    public function getUserStatus($row)
    {
        if (!empty($row)) {
            return ProductContactModel::getGroupName(
                Customer::getDefaultGroupId($row),
                $this->context->language->id
            );
        } else {
            return $this->l('Visitor');
        }
    }

    public function postProcess()
    {
        if (Tools::isSubmit('submitBulkdelete' . $this->table)) {
            $contact_productBox = Tools::getValue('contact_productBox');
            if (!empty($contact_productBox)) {
                foreach ($contact_productBox as $id_contact) {
                    $obj = new ProductContactModel((int) $id_contact);
                    CustomFormModel::deleteCustomFieldsData((int) $id_contact);
                    $obj->delete();
                }
            }
        }
        if (Tools::isSubmit('delete' . $this->table)) {
            $id_product_contact = (int) Tools::getValue('id_contact');
            $obj = new ProductContactModel($id_product_contact);
            CustomFormModel::deleteCustomFieldsData($id_product_contact);
            $obj->delete();
        }
        if (Tools::isSubmit('submitReply')) {
            $id_contact = (int) Tools::getValue('id_contact');
            if (Tools::getValue('reply') && Validate::isCleanHtml(Tools::getValue('reply'))) {
                $reply = new ProductContactModel($id_contact);
                $reply->reply = (string) Tools::getValue('reply');
                $reply->status = 1;
                $reply->reply_date = date('Y-m-d H:i:s');
                if ($reply->update()) {
                    $this->sendReply($reply);
                }
            } else {
                $this->errors[] = $this->l('Invalid message content');
            }
        }
    }

    public function renderList()
    {
        $this->toolbar_btn = array();
        // Adds an Edit button for each result
        $this->addRowAction('edit');
        // Adds a Delete button for each result
        $this->addRowAction('delete');

        return parent::renderList();
    }

    public function renderForm()
    {
        $back = Tools::safeOutput(Tools::getValue('back', ''));
        if (empty($back)) {
            $back = self::$currentIndex . '&token=' . $this->token;
        }
        $this->fields_form['submit'] = array(
            'title' => $this->l('Reply'),
            'icon' => 'process-icon-envelope',
            'class' => 'btn btn-default button pull-right',
        );
        $current_object = $this->loadObject(true);
        $row = array();
        $rows = array();
        $imgs = '';
        $prod = '';
        $data = new ProductContactModel();
        $field_val = $data->getFieldValues((int) $current_object->id_contact);
        $rows['id_product'] = $current_object->id_product;
        $imgs = $data->getProductImg($rows['id_product']);
        $row['id_customer'] = $current_object->id_customer;
        $type = $this->getUserStatus($row['id_customer']);
        $prod = $this->getName($rows['id_product']);
        $iso = $this->context->language->iso_code;
        $enable_first = (bool) Configuration::get('PRODUCTCONTACT_FIRST_ENABLE_DISABLE');
        $enable_last = (bool) Configuration::get('PRODUCTCONTACT_LAST_ENABLE_DISABLE');
        $enable_email = (bool) Configuration::get('PRODUCTCONTACT_EMAIL_ENABLE_DISABLE');
        $enable_phone = (bool) Configuration::get('PRODUCTCONTACT_PHONE_ENABLE_DISABLE');
        $enable_message = (bool) Configuration::get('PRODUCTCONTACT_MESSAGE_ENABLE_DISABLE');
        $enable_file = (bool) Configuration::get('PRODUCTCONTACT_FILE_ENABLE_DISABLE');
        $enable_custom = (bool) Configuration::get('PRODUCTCONTACT_CUSTOM_ENABLE_DISABLE');
        $this->context->smarty->assign(
            array(
                'id_lang_default' => Configuration::get('PS_LANG_DEFAULT'),
                'currentObject' => $current_object,
                'enable_first' => $enable_first,
                'enable_last' => $enable_last,
                'enable_email' => $enable_email,
                'enable_phone' => $enable_phone,
                'enable_message' => $enable_message,
                'enable_file' => $enable_file,
                'enable_custom' => $enable_custom,
                'userStatus' => $type,
                'productNames' => $prod,
                'field_val' => $field_val,
                'productImages' => $imgs,
                'ps_version' => _PS_VERSION_,
                'img_path' => _PS_IMG_DIR_ . 'productcontact/',
                'ad' => __PS_BASE_URI__ . basename(_PS_ADMIN_DIR_),
                'iso' => file_exists(_PS_ROOT_DIR_ . '/js/tiny_mce/langs/' . $iso . '.js') ? $iso : 'en',
            )
        );
        return parent::renderForm();
    }

    protected function sendReply($reply)
    {
        $product = new Product((int) $reply->id_product, true, $this->context->language->id);
        $product_link = $this->context->link->getProductLink($product);

        $template_vars = array(
            '{product}' => $product->name,
            '{product_link}' => $product_link,
            '{fname}' => $reply->fname,
            '{lname}' => $reply->lname,
            '{email}' => $reply->email,
            '{request}' => nl2br($reply->comment),
            '{reply}' => nl2br($reply->reply),
            '{shop_name}' => Configuration::get('PS_SHOP_NAME'),
        );
        if (!Mail::Send(
            (int) $this->context->language->id,
            'reply',
            Mail::l('Your requested product reply', (int) $this->context->language->id),
            $template_vars,
            $reply->email,
            null,
            null,
            null,
            null,
            null,
            _PS_MODULE_DIR_ . 'productcontact/mails/',
            false
        )) {
            $this->errors[] = $this->l('Email sending error.');
        } else {
            $this->confirmations[] = $this->l('Reply successfully sent');
        }
    }

    public function setMedia($isNewTheme = false)
    {
        parent::setMedia($isNewTheme = false);
        $this->addJS(array(
            _PS_JS_DIR_ . 'tiny_mce/tiny_mce.js',
            _PS_JS_DIR_ . 'admin/tinymce.inc.js',
        ));
    }
}
