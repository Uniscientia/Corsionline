<?php
/**
* 2007-2017 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Open Software License (OSL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/osl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author    PrestaShop SA <contact@prestashop.com>
*  @copyright 2007-2017 PrestaShop SA
*  @license   http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

class Mail extends MailCore
{
    /**
     * Send Email
     *
     * @param int $id_lang Language of the email (to translate the template)
     * @param string $template Template: the name of template not be a var but a string !
     * @param string $subject
     * @param string $template_vars
     * @param string $to
     * @param string $to_name
     * @param string $from
     * @param string $from_name
     * @param array $file_attachment
     * @param bool $modeSMTP
     * @param string $template_path
     * @param bool $die
     * @param string $bcc Bcc recipient
     */
    // Override from Mail Class
    public static function Send($id_lang, $template, $subject, $template_vars, $to, $to_name = null, $from = null, $from_name = null, $file_attachment = null, $mode_smtp = null, $template_path = _PS_MAIL_DIR_, $die = false, $id_shop = null, $bcc = null, $replyTo = null)
    {
        ///////////
        if (Module::isEnabled('ba_prestashop_invoice') == false) {
            // neu module bi tat
            return parent::Send($id_lang, $template, $subject, $template_vars, $to, $to_name, $from, $from_name, $file_attachment, $mode_smtp, $template_path, $die, $id_shop, $bcc);
        }
        $replyTo;
        /////////////////
        $inv_prefix = Configuration::get('PS_INVOICE_PREFIX', $id_lang, null, $id_shop);
        require_once(_PS_MODULE_DIR_ . "ba_prestashop_invoice/includes/helper.php");
        $invHelper = new BAInvoiceHelper();
        if (isset($file_attachment['name'])) {
            if (strpos($file_attachment['name'], $inv_prefix) === 0) {
                // is Invoice PDF
                $pdf_name = $invHelper->formatInvoiceByFilename($file_attachment['name'], $id_lang, $id_shop);
                $file_attachment['name'] = $pdf_name;
            }
        }
        // from 1.6.1+, attachment is changed
        if (isset($file_attachment['invoice']) && isset($file_attachment['invoice']['name'])) {
            // is Invoice PDF
            require_once(_PS_MODULE_DIR_ . "ba_prestashop_invoice/includes/helper.php");
            $name = $file_attachment['invoice']['name'];
            $pdf_name = $invHelper->formatInvoiceByFilename($name, $id_lang, $id_shop);
            $file_attachment['invoice']['name'] = $pdf_name;
        }
        // since 1.6.1+ add delivery PDF
        if (isset($file_attachment['delivery']) && isset($file_attachment['delivery']['name'])) {
            $name = $file_attachment['delivery']['name'];
            $pdf_name = $invHelper->formatDeliveryByFilename($name, $id_lang, $id_shop);
            $file_attachment['delivery']['name'] = $pdf_name;
        }
        // Email
        return parent::Send($id_lang, $template, $subject, $template_vars, $to, $to_name, $from, $from_name, $file_attachment, $mode_smtp, $template_path, $die, $id_shop, $bcc);
    }
}
