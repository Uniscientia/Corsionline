<?php
/**
* 2014 Agence Bondaty and Co
*
* @author    Agence Bondaty and Co <support@bondaty-and-co.fr>
* @copyright 2014 Agence Bondaty and Co
* @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
* Agence Bondaty and Co
*/

require_once(dirname(__FILE__).'/../../config/config.inc.php');
require_once(dirname(__FILE__).'/../../init.php');
include_once(dirname(__FILE__).'/formproduct.php');
include_once(dirname(__FILE__).'/../../classes/Product.php');
$module = new FormProduct();
if (Tools::getValue('action') == 'questionsOfGuest' && Tools::getValue('secure_key') == $module->secure_key) {
            $guest_infos = Tools::jsonDecode(Tools::getValue('guest'));
            $guestEmail = "";
            $guestPhone = "";
            $guestCompany = "";
            $guestNames = "";
            $guestQuestions = "";
            $guestProd = "";
            $id_product = "";
            $guestChoix = "";
    foreach ($guest_infos as $entry) {
        if ($entry->key == "guest_names") {
            $guestNames = $entry->value;
        } elseif ($entry->key == "guest_company") {
            $guestCompany = $entry->value;
        } elseif ($entry->key == "guest_email") {
            $guestEmail = $entry->value;
        } elseif ($entry->key == "guest_phone") {
            $guestPhone = $entry->value;
        } elseif ($entry->key == "guest_questions") {
            $guestQuestions = $entry->value;
        } elseif ($entry->key == "guest_prod") {
            $guestProd = $entry->value;
        } elseif ($entry->key == "guest_idproduct") {
            $id_product = $entry->value;
        } elseif ($entry->key == "guest_choix") {
            $guestChoix = $entry->value;
        }
    }
        $product = new Product((int)$id_product, false, $module->context->language->id);
        $productLink = $module->context->link->getProductLink($product);
        $copy = Configuration::get('FP_SEND_COPY_OF_MESSAGE');
        $mailcust = Tools::safeOutput($guestEmail);
        $mailsok  = Configuration::get('FP_EMAIL_ADRESS');
        $mailshop = Configuration::get('PS_SHOP_EMAIL');
        $message = '
        '.$module->l('Product', 'formproduct_ajax').' : '.$guestProd.'
        '.$module->l('Name', 'formproduct_ajax').' : '.$guestNames.'
        '.$module->l('Company', 'formproduct_ajax').' : '.$guestCompany.'
        '.$module->l('Phone', 'formproduct_ajax').' : '.$guestPhone.'
        '.$module->l('Question', 'formproduct_ajax').' : '.str_replace("<br />", "\n", $guestQuestions).'
        '.$module->l('Choice of contact', 'formproduct_ajax').' : '.$guestChoix.'';
        $id_customer = Db::getInstance()->getValue('SELECT `id_customer` FROM `'._DB_PREFIX_.'customer` WHERE `email` ="'.$guestEmail.'"');
        $id_shop = (int) Context::getContext()->shop->id;
        $token = Tools::passwdGen(12);
        $id_lang = $module->context->cookie->id_lang;
        $sep = ',';
        $templateVars = array(
            '{product}' => $product->name,
            '{product_link}' => $productLink,
            '{names}' => Tools::safeOutput($guestNames),
            '{company}' => Tools::safeOutput($guestCompany),
            '{emails}' => Tools::safeOutput($guestEmail),
            '{phone}' => Tools::safeOutput($guestPhone),
            '{questions}' => Tools::nl2br(Tools::stripslashes($guestQuestions)),
            '{prod}' => Tools::safeOutput($guestProd),
            '{choix}' => Tools::safeOutput($guestChoix)
        );
        /* SAVE ON DATA BASE */
        Db::getInstance()->execute('INSERT INTO `'._DB_PREFIX_.'customer_thread`
            (`id_shop`, `id_lang`, `id_contact`, `id_customer`, `id_order`, `id_product`, `status`, `email`, `token`, `date_add`, `date_upd`)
            VALUES("'.(int)$id_shop.'","'.(int)$id_lang.'","0","'.(int)$id_customer.'",NULL,"'.(int)$id_product.'","open","'.$guestEmail.'","'.$token.'",NOW(),NOW())');
        $id_customer_thread = Db::getInstance()->getValue('SELECT MAX(id_customer_thread) FROM `'._DB_PREFIX_.'customer_thread`');
        Db::getInstance()->execute('INSERT INTO `'._DB_PREFIX_.'customer_message`
            (`id_customer_thread`,`message`, `date_add`, `date_upd`)
            VALUES("'.(int)$id_customer_thread.'","'.$message.'",NOW(),NOW())');
        /* SENDING MAIL SHOP VALUES */
                Mail::Send(
                    (int)$module->context->cookie->id_lang,
                    'form_product',
                    $module->l('A question for product', 'formproduct_ajax'),
                    $templateVars,
                    explode($sep, $mailsok),
                    null,
                    $guestEmail,
                    $guestNames,
                    null,
                    null,
                    dirname(__FILE__).'/mails/'
                );
        /* SENDING MAIL CUSTOMER */
    if ($copy != 0) {
                Mail::Send(
                    (int)$module->context->cookie->id_lang,
                    'form_product_customer',
                    $module->l('Copy of request', 'formproduct_ajax'),
                    $templateVars,
                    $mailcust,
                    null,
                    $mailshop,
                    $module->l('Customer service', 'formproduct_ajax'),
                    null,
                    null,
                    dirname(__FILE__).'/mails/'
                );
    }
}
die('0');
