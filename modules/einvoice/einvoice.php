<?php
/**
 * E-Invoice
 *
 * @author    Ruggiero Marco
 * @copyright Copyright (c) 2019, PrestaBiz.com
 * @license   End User License Agreement (EULA)
 * @link      http://www.prestabiz.com
 * @email     info@prestabiz.com
 *
 * E' vietata la vendita, la distribuzione e la modifica anche parziale del codice sorgente
 * senza il consenso scritto del produttore.
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once(dirname(__FILE__).'/classes/EIAddress.php');
require_once(dirname(__FILE__).'/classes/EIClass.php');
require_once(dirname(__FILE__).'/classes/EIMail.php');
require_once(dirname(__FILE__).'/classes/EIProductOptions.php');
require_once(dirname(__FILE__).'/classes/EIResults.php');
require_once(dirname(__FILE__).'/classes/AbstractDocument.php');
require_once(dirname(__FILE__).'/classes/AbstractNotice.php');
require_once(dirname(__FILE__).'/classes/FatturaElettronica.php');
require_once(dirname(__FILE__).'/classes/EsitoCommittente.php');
require_once(dirname(__FILE__).'/classes/CodFiscale.php');
require_once(dirname(__FILE__).'/classes/ClearOverrides.php');

class Einvoice extends Module
{
    const INSTALL_SQL_FILE = 'install.sql';

    public function __construct()
    {
        $this->prefix_module = 'EI';
        $this->name = 'einvoice';
        $this->tab = 'administration';
        $this->version = '1.1.43';
        $this->author = 'PrestaBiz';
        $this->need_instance = 0;
        if (version_compare(_PS_VERSION_, '1.6', '<')) {
            $this->ps_versions_compliancy = array('min' => '1.5.6.0', 'max' => $this->ps_versions_compliancy['max']);
        } else {
            $this->ps_versions_compliancy = array('min' => '1.6', 'max' => _PS_VERSION_);
        }
        $this->module_key = '0ee1a5821cc6fb0a079e6c10cf37be85';
        $this->author_address = '0x4308df77CBA86275a2Efb859F3230F4217fb4FfE';
        $this->bootstrap = true;

        $this->controllers = array('getxmlinvoice');

        parent::__construct();

        $this->displayName = $this->l('Electronic Invoice + SDI Send');
        $this->description = $this->l('Generate xml electronic invoices and send to SDI system.');
        $this->confirmUninstall = $this->l('Are you sure you want to uninstall this module?');

        $id_shop = (int)$this->context->shop->id;

        $this->conf_keys = array(
            'EI_API_USERNAME',
            'EI_API_PASSWORD',
            'EI_SDI_PEC',
            'EI_TAXABLE_ENTITY',
            'EI_TAX_REGIME',
            'EI_INDIVIDUAL_FIRSTNAME',
            'EI_INDIVIDUAL_LASTNAME',
            'EI_LEGAL_COMPANY',
            'EI_DNI',
            'EI_VAT_NUMBER',
            'EI_REA_OFFICE',
            'EI_REA_NUMBER',
            'EI_REA_SHARE_CAPITAL',
            'EI_REA_SOLE_SHAREHOLDER',
            'EI_REA_LIQUIDATION',
            'EI_SHOP_ADDR',
            'EI_SHOP_ZIPCODE',
            'EI_SHOP_CITY',
            'EI_SHOP_COUNTRY_ID',
            'EI_SHOP_STATE_ID',
            'EI_CONTACT_PHONE',
            'EI_CONTACT_FAX',
            'EI_CONTACT_EMAIL',
            'EI_ADMINISTRATIVE_REFERENCE',
            'EI_FISCAL_AGENT',
            'EI_AGENT_COMPANY',
            'EI_AGENT_DNI',
            'EI_AGENT_VAT_NUMBER',
            'EI_AGENT_FIRSTNAME',
            'EI_AGENT_LASTNAME',
            'EI_INTERMEDIATE_THIRD_PARTY',
            'EI_INTERMEDIATE_COMPANY',
            'EI_INTERMEDIATE_DNI',
            'EI_INTERMEDIATE_VAT_NUMBER',
            'EI_INTERMEDIATE_FIRSTNAME',
            'EI_INTERMEDIATE_LASTNAME',
            'EI_INVOICE_PAYMENT_BLOCK',
            'EI_BENEFICIARY',
            'EI_IBAN',
            'EI_DEFAULT_PAYMENT_METHOD',
            'EI_PAYMENT_METHODS',
            'EI_DOCUMENT_REFERENCE',
            'EI_PRODUCT_CODTYPE',
            'EI_EXEMPTION_NATURE',
            'EI_EXEMPTION_NATURE_NO_IT',
            'EI_EXEMPTION_TAX_VALUE',
            'EI_REMOVE_SPECIAL_CHARS',
            'EI_INVOICE_TOTAL_DOCUMENT',
            //'EI_INVOICE_GENERAL_DISCOUNT',
            'EI_INVOICE_GENERAL_DISCOUNT_INLINE',
            'EI_AUTO_INVOICE',
            'EI_AUTO_SEND_INVOICE',
            'EI_INVOICE_PS_FORMAT',
            'EI_INVOICE_USE_ID',
            'EI_INVOICE_RESET',
            'EI_INVOICE_USE_YEAR',
            'EI_INVOICE_SEPARATOR',
            'EI_INVOICE_PREFIX',
            'EI_INVOICE_SUFFIX',
            'EI_INVOICE_NUMBER',
            'EI_INVOICE_LENGTH',
            'EI_SLIP_RESET',
            'EI_SLIP_USE_YEAR',
            'EI_SLIP_SEPARATOR',
            'EI_SLIP_PREFIX',
            'EI_SLIP_SUFFIX',
            'EI_SLIP_NUMBER',
            'EI_SLIP_LENGTH',
            'EI_DUMMY_PEC',
            'EI_ADDITIONAL_NOTE_TYPE',
            'EI_ATTACH_PDF_INVOICE',
            'EI_ONLY_COMPANY',
            'EI_VERIFY_DNI',
            'EI_PRIVATE_UNKNOW_DNI',
            'EI_PRIVATE_DNI_FAKE',
            'EI_TAX_BREAKDOWN',
            'EI_TAX_AS_SERVICE',
            'EI_TAX_AS_SERVICE_EXEMPTION_NATURE',
            'EI_CUSTOMER_TYPE',
            'EI_SDI_REQUIRED',
            'EI_PEC_REQUIRED',
            'EI_CHECKOUT_ALERT',
            'EI_CHECKOUT_HOOK',
            'EI_CHECKOUT_TEXT',
            'EI_INVOICE_LEGAL_FREE_TEXT',
            'EI_INVOICE_BUTTON_TABLE',
            'EI_AUTO_CHECK_EMAIL',
            'EI_POLLING_TIME',
            'EI_PEC_CLEAR_MAILBOX',
            'EI_PEC_ADDRESS',
            'EI_PEC_PROTOCOL',
            'EI_PEC_HOST',
            'EI_PEC_PORT',
            //'EI_PEC_USE_SMTP',
            'EI_PEC_SMTP_HOST',
            'EI_PEC_SMTP_PORT',
            'EI_PEC_AUTH_USERNAME',
            'EI_PEC_AUTH_PASSWORD',
            'EI_PEC_INBOXFOLDER',
            'EI_PEC_AUTH_SECURITY',
            'EI_MAIL_LOGS'
        );

        if (!Configuration::get('EI_SECURE_KEY', null, null, $id_shop)) {
            Configuration::updateValue('EI_SECURE_KEY', Tools::strtoupper(Tools::passwdGen(16)), false, null, $id_shop);
        }

        $action = Tools::getValue('action');
        if (isset($action) && Tools::getValue('ajax') && method_exists($this, 'ajaxProcess'.Tools::toCamelCase($action))) {
            $this->{'ajaxProcess'.Tools::toCamelCase($action)}();
        }
    }

    public function isUsingNewTranslationSystem()
    {
        return true;
    }

    public function install($keep = true)
    {
        $id_shop = (int)$this->context->shop->id;

        ClearOverrides::clear($this->name);

        if (!$this->installHooks()) {
            $this->warnings[] = $this->l('Cannot install the hooks in templates file. Please read the manual for install manually, or contact our support.');
            return false;
        }

        if (!$this->copyOverrideFolder()) {
            $this->warnings[] = $this->l('Cannot copy the overrides folders. Please read the manual for install manually, or contact our support.');
            return false;
        }

        if ($keep) {
            if (!file_exists(dirname(__FILE__).'/sql/'.self::INSTALL_SQL_FILE)) {
                return false;
            } elseif (!$sql = Tools::file_get_contents(dirname(__FILE__).'/sql/'.self::INSTALL_SQL_FILE)) {
                return false;
            }
            $sql = str_replace(array('PREFIX_', 'ENGINE_TYPE', '_ID_SHOP_'), array(_DB_PREFIX_, _MYSQL_ENGINE_, $this->context->shop->id), $sql);
            $sql = preg_split("/;\s*[\r\n]+/", trim($sql));

            foreach ($sql as $query) {
                if (!Db::getInstance(_PS_USE_SQL_SLAVE_)->execute(trim($query))) {
                    $this->writeLog($query);
                }
            }
        }

        $tab_name = array();
        foreach (Language::getLanguages(false) as $lang) {
            if ($lang['iso_code'] == 'it') {
                $tab_name[(int)$lang['id_lang']] = 'Fatturazione Elettronica';
            } else {
                $tab_name[(int)$lang['id_lang']] = 'Electronic Invoices';
            }
        }

        if (!parent::install() ||
            !$this->installHooks() ||
            !$this->registerHooks() ||
            !$this->installModuleTab('AdminEinvoice', $tab_name, (int)Tab::getIdFromClassName('AdminParentOrders'), 2) ||
            !Configuration::updateValue('EI_POLLING_TIME', 900, false, null, $id_shop) ||
            !Configuration::updateValue('EI_LAST_POLLING_TIME', time(), false, null, $id_shop) ||
            !Configuration::updateValue('EI_SDI_PEC', 'sdi01', false, null, $id_shop) ||
            !Configuration::updateValue('EI_SHOP_ADDR', Configuration::get('PS_SHOP_ADDR1', null, null, $id_shop), false, null, $id_shop) ||
            !Configuration::updateValue('EI_SHOP_ZIPCODE', Configuration::get('PS_SHOP_CODE', null, null, $id_shop), false, null, $id_shop) ||
            !Configuration::updateValue('EI_SHOP_CITY', Configuration::get('PS_SHOP_CITY', null, null, $id_shop), false, null, $id_shop) ||
            !Configuration::updateValue('EI_SHOP_COUNTRY_ID', Configuration::get('PS_SHOP_COUNTRY_ID', null, null, $id_shop), false, null, $id_shop) ||
            !Configuration::updateValue('EI_SHOP_STATE_ID', Configuration::get('PS_SHOP_STATE_ID', null, null, $id_shop), false, null, $id_shop) ||
            //!Configuration::updateValue('EI_INVOICE_GENERAL_DISCOUNT', 2, false, null, $id_shop) ||
            !Configuration::updateValue('EI_PEC_INBOXFOLDER', 'INBOX', false, null, $id_shop) ||
            !Configuration::updateValue('EI_INVOICE_NUMBER', 1, false, null, $id_shop) ||
            !Configuration::updateValue('EI_SLIP_NUMBER', 1, false, null, $id_shop)
           ) {
                return false;
        }

        if (!$this->copyOverrideTemplate()) {
            $this->warnings[] = $this->l('Cannot copy the admin template file. Please read the manual for install manually, or contact our support.');
            return false;
        }

        $checkout_text = array(
            'it' => "Attenzione!
                Dal 1 Gennaio 2019 diventa obbligatoria la fattura elettronica.
                Di seguito ti chiediamo di completare e verificare i dati di fatturazione. Il codice SDI è solo per le aziende, nel caso tu sia un privato puoi inserire nel campo 'Codice SDI' 7 zeri (Es. 0000000) o lasciare vuoto.
                Se sei in possesso di una PEC inseriscila nel campo 'PEC', la utilizzeremo per permettere all'Agenzia delle Entrate di inviarti la fattura elettronica."
        );

        $text = array();
        foreach (Language::getLanguages(false) as $lang) {
            if (!isset($checkout_text[$lang['iso_code']])) {
                $checkout_text[$lang['iso_code']] = $checkout_text['it'];
            }
            $text[(int)$lang['id_lang']] = (string)$checkout_text[$lang['iso_code']];
        }
        Configuration::updateValue('EI_CHECKOUT_TEXT', $text, false, null, $id_shop);

        $legal_text = array(
            'it' => "Fattura di cortesia"
        );

        $text = array();
        foreach (Language::getLanguages(false) as $lang) {
            if (!isset($legal_text[$lang['iso_code']])) {
                $legal_text[$lang['iso_code']] = $legal_text['it'];
            }
            $text[(int)$lang['id_lang']] = (string)$legal_text[$lang['iso_code']];
        }
        Configuration::updateValue('EI_INVOICE_LEGAL_FREE_TEXT', $text, false, null, $id_shop);

        return true;
    }

    public function uninstall($keep = true)
    {
        //$id_shop = (int)$this->context->shop->id;

        if (!parent::uninstall() ||
            !$this->uninstallHooks() ||
            ($keep && !$this->uninstallDB()) ||
            !$this->uninstallModuleTab('AdminEinvoice')
           ) {
                return false;
        }
        return true;
    }

    public function reset()
    {
        if (!$this->uninstall(false)) {
            return false;
        }
        if (!$this->install(false)) {
            return false;
        }
        return true;
    }

    public function registerHooks()
    {
        if (!$this->registerHook('header') ||
            !$this->registerHook('newOrder') ||
            !$this->registerHook('actionOrderStatusPostUpdate') ||
            !$this->registerHook('actionAdminAddressesControllerSaveAfter') ||
            !$this->registerHook('actionObjectAddressAddAfter') ||
            !$this->registerHook('actionObjectAddressUpdateAfter') ||
            !$this->registerHook('actionObjectAddressDeleteAfter') ||
            !$this->registerHook('actionObjectCustomerAddressAddAfter') ||
            !$this->registerHook('actionObjectCustomerAddressUpdateAfter') ||
            !$this->registerHook('actionOrderSlipAdd') ||
            !$this->registerHook('actionProductUpdate') ||
            !$this->registerHook('actionInvoiceNumberFormatted') ||
            !$this->registerHook('actionValidateCustomerAddressForm') ||
            !$this->registerHook('displayPDFInvoice') ||
            !$this->registerHook('displayInvoiceLegalFreeText') ||
            !$this->registerHook('displayAdminProductsExtra') ||
            !$this->registerHook('addWebserviceResources') ||
            !$this->registerHook('displayBackOfficeHeader') ||
            !$this->registerHook('displayCheckoutSummaryTop') ||
            !$this->registerHook('displayEIFields') ||
            !$this->registerHook('shoppingCartExtra') ||
            !$this->registerHook('displayShoppingCart') ||
            !$this->registerHook('displayTop') ||
            !$this->registerHook('displayLeftColumn') ||
            !$this->registerHook('displayRightColumn')
           ) {
                return false;
        }

        if (version_compare(_PS_VERSION_, '1.5.6.0', '>=') && version_compare(_PS_VERSION_, '1.6', '<')) {
            if (!$this->registerHook('displayAdminOrder')) {
                return false;
            }
        } else if (version_compare(_PS_VERSION_, '1.6', '>=')) {
            if (!$this->registerHook('actionAdminOrdersListingFieldsModifier') ||
                !$this->registerHook('actionAdminAddressesFormModifier')) {
                return false;
            }

            if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
                if (!$this->registerHook('actionGetAdminOrderButtons') ||
                    !$this->registerHook('displayAdminOrderMain') ||
                    !$this->registerHook('additionalCustomerAddressFields') ||
                    !$this->registerHook('actionSubmitCustomerAddressForm') ||
                    !$this->registerHook('actionCustomerAddressFormBuilderModifier') ||
                    !$this->registerHook('actionOrderGridQueryBuilderModifier') ||
                    !$this->registerHook('actionOrderGridDefinitionModifier') ||
                    !$this->registerHook('actionAfterUpdateCustomerAddressFormHandler') ||
                    !$this->registerHook('actionAfterCreateCustomerAddressFormHandler')) {
                    return false;
                }
            } else {
                if (!$this->registerHook('displayBackOfficeOrderActions')) {
                    return false;
                }
            }
        }
        return true;
    }

    public function copyOverrideFolder()
    {
        $version_override_folder = _PS_MODULE_DIR_.$this->name.'/overrides/'.Tools::substr(str_replace('.', '', _PS_VERSION_), 0, 3);
        if (!file_exists($version_override_folder)) {
            $version_override_folder = _PS_MODULE_DIR_.$this->name.'/overrides/'.Tools::substr(str_replace('.', '', _PS_VERSION_), 0, 2);
        }
        $override_folder = _PS_MODULE_DIR_.$this->name.'/override';

        if (file_exists($override_folder) && is_dir($override_folder)) {
            $this->recursiveRmdir($override_folder);
        }

        if (is_dir($version_override_folder)) {
            $this->copyDir($version_override_folder, $override_folder);
        }

        return true;
    }

    public function copyOverrideTemplate()
    {
        if (version_compare(_PS_VERSION_, '1.7', '<')) {
            $override_module_folder = _PS_MODULE_DIR_.$this->name.'/override/controllers';
            $override_folder = _PS_ROOT_DIR_.'/override/controllers';
            $tpl = $override_folder.'/admin/templates/orders/helpers/view/view.tpl';

            if (file_exists($tpl)) {
                @unlink($tpl);
            }

            if (is_dir($override_module_folder)) {
                $this->copyDir($override_module_folder, $override_folder);
            }
        }

        return true;
    }

    protected function copyDir($src, $dst)
    {
        if (is_dir($src)) {
            $dir = opendir($src);
            @mkdir($dst);
            while (false !== ($file = readdir($dir))) {
                if (($file != '.') && ($file != '..')) {
                    if (is_dir($src.'/'.$file)) {
                        $this->copyDir($src.'/'.$file, $dst.'/'.$file);
                    } else {
                        copy($src.'/'.$file, $dst.'/'.$file);
                    }
                }
            }
            closedir($dir);
        }
    }

    protected function recursiveRmdir($dir)
    {
        if (is_dir($dir)) {
            $objects = scandir($dir);
            foreach ($objects as $object) {
                if ($object != "." && $object != "..") {
                    if (filetype($dir."/".$object) == "dir") {
                        $this->recursiveRmdir($dir."/".$object);
                    } else {
                        unlink($dir."/".$object);
                    }
                }
            }
            reset($objects);
            rmdir($dir);
        }
    }

    protected function uninstallDB()
    {
        //return Db::getInstance(_PS_USE_SQL_SLAVE_)->execute('
        //    DROP TABLE IF EXISTS `'._DB_PREFIX_.'einvoice`;
        //');
        return true;
    }

    private function existHooks()
    {
        $tpls = array(
            _PS_THEME_DIR_.'address.tpl',
            _PS_THEME_DIR_.'authentication.tpl',
            _PS_THEME_DIR_.'order-opc-new-account.tpl',
            _PS_THEME_DIR_.'order-opc-new-account-advanced.tpl',
            _PS_ROOT_DIR_.'/override/controllers/admin/templates/orders/helpers/view/view.tpl'
        );

        $res = true;
        foreach ($tpls as $key => $tpl) {
            if ($res && file_exists($tpl)) {
                $content = Tools::file_get_contents($tpl);
                if ($key < sizeof($tpls) - 1) {
                    if (strpos($content, 'displayEIFields') === false) {
                        $res = false;
                        break;
                    }
                } else {
                    if (strpos($content, 'displayBackOfficeOrderActions') === false) {
                        $res = false;
                        break;
                    }
                }
            }
        }

        return $res;
    }

    private function installHooks()
    {
        if (version_compare(_PS_VERSION_, '1.7', '<')) {
            $admin_tpl = _PS_ADMIN_DIR_.'/themes/default/template/controllers/orders/helpers/view/view.tpl';
            if (version_compare(_PS_VERSION_, '1.5.6.0', '>=') && version_compare(_PS_VERSION_, '1.6', '<')) {
                $tpl = _PS_MODULE_DIR_.'/einvoice/overrides/15/controllers/admin/templates/orders/helpers/view/view.tpl';
            } else if (version_compare(_PS_VERSION_, '1.6', '>=') && version_compare(_PS_VERSION_, '1.7', '<')) {
                $tpl = _PS_MODULE_DIR_.'/einvoice/overrides/16/controllers/admin/templates/orders/helpers/view/view.tpl';
            }
            if (!file_exists($tpl)) {
                @copy($admin_tpl, $tpl);
            }

            $edit = false;
            $content = Tools::file_get_contents($tpl);
            if (version_compare(_PS_VERSION_, '1.5.6.0', '>=') && version_compare(_PS_VERSION_, '1.6', '<')) {
                if (strpos($content, '<div class="button-command">') !== false &&
                    strpos($content, 'displayBackOfficeOrderActions') === false) {
                    $edit = true;
                }
            } else if (version_compare(_PS_VERSION_, '1.6', '>=') && version_compare(_PS_VERSION_, '1.7', '<')) {
                if (strpos($content, '{if $order->hasInvoice()}') !== false &&
                    strpos($content, 'displayBackOfficeOrderActions') === false) {
                    $edit = true;
                }
            }
            unset($content);

            if ($edit) {
                $lines = file($tpl, FILE_IGNORE_NEW_LINES);
                if (isset($lines)) {
                    $starttag = 0;
                    foreach ($lines as $key => $line) {
                        $line = str_replace(array("\t"), "    ", $line);
                        if (version_compare(_PS_VERSION_, '1.5.6.0', '>=') && version_compare(_PS_VERSION_, '1.6', '<')) {
                            if (strpos($line, '<div class="button-command">') !== false) {
                                array_splice($lines, $key + 1, 0, '{hook h="displayBackOfficeOrderActions" id_order=$order->id|intval}');
                                break;
                            }
                        } else if (version_compare(_PS_VERSION_, '1.6', '>=') && version_compare(_PS_VERSION_, '1.7', '<')) {
                            if (strpos($line, '{if $order->hasInvoice()}') !== false) {
                                $starttag = (int)$key;
                            }
                            if ($starttag && strpos($line, '{/if}') !== false) {
                                array_splice($lines, $key + 1, 0, '{hook h="displayBackOfficeOrderActions" id_order=$order->id|intval}');
                                break;
                            }
                        }
                    }
                }
                $new = '';
                if (is_array($lines)) {
                    foreach ($lines as $line) {
                        $new .= $line."\n";
                    }
                }
                file_put_contents($tpl, $new);
            }

            $tpl = _PS_THEME_DIR_.'address.tpl';
            if (file_exists($tpl)) {
                $content = Tools::file_get_contents($tpl);
                if (strpos($content, '{foreach from=$ordered_adr_fields item=field_name}') !== false &&
                    strpos($content, 'displayEIFields') === false) {
                    @copy($tpl, $tpl.'.bak');
                    $content = str_replace(
                        '{foreach from=$ordered_adr_fields item=field_name}',
                        '{foreach from=$ordered_adr_fields item=field_name}'."\n".'{hook h="displayEIFields" fieldname=$field_name}',
                        $content
                    );
                    file_put_contents($tpl, $content);
                }
                unset($content);
            }
            $tpl = _PS_THEME_DIR_.'authentication.tpl';
            if (file_exists($tpl)) {
                $content = Tools::file_get_contents($tpl);
                if (strpos($content, '{foreach from=$dlv_all_fields item=field_name}') !== false &&
                    strpos($content, 'displayEIFields') === false) {
                    @copy($tpl, $tpl.'.bak');
                    $content = str_replace(
                        array(
                            '{foreach from=$dlv_all_fields item=field_name}',
                            '{foreach from=$inv_all_fields item=field_name}'
                        ),
                        array(
                            '{foreach from=$dlv_all_fields item=field_name}'."\n".'{hook h="displayEIFields" fieldname=$field_name}',
                            '{foreach from=$inv_all_fields item=field_name}'."\n".'{hook h="displayEIFields" fieldname=$field_name inv=1}',
                        ),
                        $content
                    );
                    file_put_contents($tpl, $content);
                }
                unset($content);
            }
            $tpl = _PS_THEME_DIR_.'order-opc-new-account.tpl';
            if (file_exists($tpl)) {
                $content = Tools::file_get_contents($tpl);
                if (strpos($content, '{foreach from=$dlv_all_fields item=field_name}') !== false &&
                    strpos($content, 'displayEIFields') === false) {
                    @copy($tpl, $tpl.'.bak');
                    $content = str_replace(
                        array(
                            '{foreach from=$dlv_all_fields item=field_name}',
                            '{foreach from=$inv_all_fields item=field_name}'
                        ),
                        array(
                            '{foreach from=$dlv_all_fields item=field_name}'."\n".'{hook h="displayEIFields" fieldname=$field_name}',
                            '{foreach from=$inv_all_fields item=field_name}'."\n".'{hook h="displayEIFields" fieldname=$field_name inv=1}',
                        ),
                        $content
                    );
                    file_put_contents($tpl, $content);
                }
                unset($content);
            }
            $tpl = _PS_THEME_DIR_.'order-opc-new-account-advanced.tpl';
            if (file_exists($tpl)) {
                $content = Tools::file_get_contents($tpl);
                if (strpos($content, '{foreach from=$dlv_all_fields item=field_name}') !== false &&
                    strpos($content, 'displayEIFields') === false) {
                    @copy($tpl, $tpl.'.bak');
                    $content = str_replace(
                        array(
                            '{foreach from=$dlv_all_fields item=field_name}',
                            '{foreach from=$inv_all_fields item=field_name}'
                        ),
                        array(
                            '{foreach from=$dlv_all_fields item=field_name}'."\n".'{hook h="displayEIFields" fieldname=$field_name}',
                            '{foreach from=$inv_all_fields item=field_name}'."\n".'{hook h="displayEIFields" fieldname=$field_name inv=1}',
                        ),
                        $content
                    );
                    file_put_contents($tpl, $content);
                }
                unset($content);
            }
        }
        return true;
    }

    private function uninstallHooks()
    {
        if (version_compare(_PS_VERSION_, '1.7', '<')) {
            $tpl = _PS_ROOT_DIR_.'/override/controllers/admin/templates/orders/helpers/view/view.tpl';
            if (file_exists($tpl)) {
                @unlink($tpl);
            }
            $tpl = _PS_THEME_DIR_.'address.tpl';
            if (file_exists($tpl)) {
                $content = Tools::file_get_contents($tpl);
                if (strpos($content, 'displayEIFields') !== false) {
                    $content = str_replace('{hook h="displayEIFields" fieldname=$field_name}', '', $content);
                    file_put_contents($tpl, $content);
                }
                unset($content);
            }
            $tpl = _PS_THEME_DIR_.'authentication.tpl';
            if (file_exists($tpl)) {
                $content = Tools::file_get_contents($tpl);
                if (strpos($content, 'displayEIFields') !== false) {
                    $content = str_replace('{hook h="displayEIFields" fieldname=$field_name}', '', $content);
                    file_put_contents($tpl, $content);
                }
                unset($content);
            }
            $tpl = _PS_THEME_DIR_.'order-opc-new-account.tpl';
            if (file_exists($tpl)) {
                $content = Tools::file_get_contents($tpl);
                if (strpos($content, 'displayEIFields') !== false) {
                    $content = str_replace('{hook h="displayEIFields" fieldname=$field_name}', '', $content);
                    file_put_contents($tpl, $content);
                }
                unset($content);
            }
            $tpl = _PS_THEME_DIR_.'order-opc-new-account-advanced.tpl';
            if (file_exists($tpl)) {
                $content = Tools::file_get_contents($tpl);
                if (strpos($content, 'displayEIFields') !== false) {
                    $content = str_replace('{hook h="displayEIFields" fieldname=$field_name}', '', $content);
                    file_put_contents($tpl, $content);
                }
                unset($content);
            }
        }
        return true;
    }

    public function installModuleTab($tabClass, $tabName, $idTabParent, $tabPosition = 0, $active = 1)
    {
        $id_tab = (int)Tab::getIdFromClassName($tabClass);

        $tab = new Tab();
        if ($id_tab) {
            $tab = new $tab((int)$id_tab);
        }
        $tab->active = $active;
        $tab->name = $tabName;
        $tab->class_name = $tabClass;
        $tab->module = $this->name;
        $tab->id_parent = (int)$idTabParent;
        if ($tab->save()) {
            @copy(_PS_MODULE_DIR_.$this->name.'/logo.png', _PS_IMG_DIR_.'t/'.$tabClass.'.png');
            if ($tabPosition) {
                $tab->position = $tabPosition;
                if ($tab->update()) {
                    $tab->cleanPositions($idTabParent);
                }
            }
        }
        return true;
    }
     
    private function uninstallModuleTab($tabClass)
    {
        $idTab = (int)Tab::getIdFromClassName($tabClass);
        if (!$idTab) {
            $tab = new Tab($idTab);
            $tab->delete();
            @unlink(_PS_IMG_DIR_.'t/'.$tabClass.'.png');
        }
        return true;
    }

    public function getContent()
    {
        $id_shop = (int)$this->context->shop->id;
        //$test = new EIClass();
        //$test->makeInvoice(3028);

        //$this->checkMail();

        if (Tools::getIsset('debugmail')) {
            $this->imapTest();
            die;
        }

        if (Tools::getIsset('fixhook')) {
            $this->registerHooks();
            die('OK');
        }

        if (Tools::getIsset('fixoverride')) {
            ClearOverrides::clear($this->name);

            if ($this->copyOverrideFolder()) {
                $this->uninstallOverrides();
                $this->installOverrides();
            }
            die('OK');
        }

        if (version_compare(_PS_VERSION_, '1.6', '<')) {
            $this->context->controller->addCSS(_MODULE_DIR_.$this->name.'/views/css/font-awesome.min.css');
        }

        $this->_html = '';
        if (Tools::getValue('action') == 'confmod') {
            if (Tools::getValue('mod') == 'supercheckout') {
                $module_supercheckout = Module::getInstanceByName('supercheckout');
                if (isset($module_supercheckout) && $module_supercheckout->active) {
                    if (!(int)Configuration::get('EI_MODULE_SUPERCHECKOUT', null, null, $id_shop)) {
                        $setupfields = array(
                            'payment_address' => array(
                                'eisdi' => array(
                                    'id' => 'eisdi',
                                    'title' => 'SDI Code',
                                    'sort_order' => 16,
                                    'conditional' => 0,
                                    'guest' => array('require' => 1, 'display' => 1),
                                    'logged' => array('require' => 1, 'display' => 1)
                                ),
                                'eipec' => array(
                                    'id' => 'eipec',
                                    'title' => 'PEC Address',
                                    'sort_order' => 17,
                                    'conditional' => 0,
                                    'guest' => array('require' => 1, 'display' => 1),
                                    'logged' => array('require' => 1, 'display' => 1)
                                ),
                            ),
                            'shipping_address' => array(
                                'eisdi' => array(
                                    'id' => 'eisdi',
                                    'title' => 'SDI Code',
                                    'sort_order' => 16,
                                    'conditional' => 0,
                                    'guest' => array('require' => 0, 'display' => 1),
                                    'logged' => array('require' => 0, 'display' => 1)
                                ),
                                'eipec' => array(
                                    'id' => 'eipec',
                                    'title' => 'PEC Address',
                                    'sort_order' => 17,
                                    'conditional' => 0,
                                    'guest' => array('require' => 0, 'display' => 1),
                                    'logged' => array('require' => 0, 'display' => 1)
                                ),
                            )
                        );

                        $fields = Configuration::get('VELOCITY_SUPERCHECKOUT', null, null, $id_shop);
                        $fields = unserialize($fields);

                        if (isset($fields['payment_address']['eisdi'])) {
                            unset($fields['payment_address']['eisdi']);
                        }
                        if (isset($fields['payment_address']['eipec'])) {
                            unset($fields['payment_address']['eipec']);
                        }
                        if (isset($fields['shipping_address']['eisdi'])) {
                            unset($fields['shipping_address']['eisdi']);
                        }
                        if (isset($fields['shipping_address']['eipec'])) {
                            unset($fields['shipping_address']['eipec']);
                        }

                        $fields = array_merge_recursive($fields, $setupfields);
                        Configuration::updateValue('VELOCITY_SUPERCHECKOUT', serialize($fields), false, null, $id_shop);
                        Configuration::updateValue('EI_MODULE_SUPERCHECKOUT', true, false, null, $id_shop);
                        $this->_html .= $this->displayConfirmation($this->l('Module configured succesfully'));
                    }
                }
            }

            if (Tools::getValue('mod') == 'spstepcheckout') {
                $module_spstepcheckout = Module::getInstanceByName('spstepcheckout');
                if (isset($module_spstepcheckout) && $module_spstepcheckout->active) {
                    if (!(int)Configuration::get('EI_MODULE_SPSTEPCHECKOUT', null, null, $id_shop)) {
                        $setupfields = array(
                            array(
                                'options' => [],
                                'id_control' => 'invoice_eisdi',
                                'name_control' => 'invoice_eisdi',
                                'error_message' => '',
                                'help_message'=> '',
                                'classes' => 'invoice',
                                'id' => 42,
                                'name' => 'eisdi',
                                'object' => 'invoice',
                                'description' => 'SDI Code',
                                'lang' => $this->l('SDI CODE'),
                                'type' => 'isGenericName',
                                'size' => '7',
                                'type_control' => 'textbox',
                                'default_value' =>  '0',
                                'group' => 'invoice',
                                'row' => '40',
                                'col' => '0',
                                'required' => '0',
                                'active' => '1',
                            ),
                            array(
                                'options' => [],
                                'id_control' => 'invoice_eipec',
                                'name_control' => 'invoice_eipec',
                                'error_message' => '',
                                'help_message'=> '',
                                'classes' => 'invoice',
                                'id' => 43,
                                'name' => 'eipec',
                                'object' => 'invoice',
                                'description' => 'PEC Address',
                                'lang' => $this->l('PEC Address'),
                                'type' => 'isGenericName',
                                'size' => '64',
                                'type_control' => 'textbox',
                                'default_value' =>  '0',
                                'group' => 'invoice',
                                'row' => '40',
                                'col' => '0',
                                'required' => '0',
                                'active' => '1',
                            )
                        );

                        $fields = Configuration::get('SPSCO_FIELDS_SETUP', null, null, $id_shop);
                        $fields = unserialize($fields);
                        $fields = array_merge($fields, $setupfields);
                        Configuration::updateValue('SPSCO_FIELDS_SETUP', serialize($fields), false, null, $id_shop);
                        Configuration::updateValue('EI_MODULE_SPSTEPCHECKOUT', true, false, null, $id_shop);
                        $this->_html .= $this->displayConfirmation($this->l('Module configured succesfully'));
                    }
                }
            }
        }

        if (Tools::isSubmit('submitEI')) {
            $ok = true;
            foreach ($this->conf_keys as $c) {
                if (Tools::getValue($c) !== false) {
                    if ($c == 'EI_PAYMENT_METHODS') {
                        $val = Tools::jsonEncode(Tools::getValue($c));
                    } elseif ($c == 'EI_INVOICE_NUMBER') {
                        EIClass::setNumbers((int)Tools::getValue($c), 'invoice');
                    } elseif ($c == 'EI_SLIP_NUMBER') {
                        EIClass::setNumbers((int)Tools::getValue($c), 'slip');
                    } elseif ($c == 'EI_PEC_AUTH_PASSWORD') {
                        $val = urlencode(Tools::getValue($c));
                    } else {
                        $val = Tools::getValue($c);
                    }
                    $ok &= Configuration::updateValue($c, $val, false, null, $id_shop);
                }
            }

            $checkbox_options = array();
            foreach (Zone::getZones() as $zone) {
                if (Tools::getValue('EI_TAX_AS_SERVICE_ZONES_'.(int)$zone['id_zone'])) {
                    $checkbox_options[] = (int)$zone['id_zone'];
                }
            }
            Configuration::updateValue('EI_TAX_AS_SERVICE_ZONES', implode(',', $checkbox_options), false, null, $id_shop);

            if ($ok) {
                $this->_html .= $this->displayConfirmation($this->l('Settings updated succesfully'));
            } else {
                $this->_html .= $this->displayError($this->l('Error occurred during settings update'));
            }
        }

        if (Tools::isSubmit('submitEISetting')) {
            $ok = true;
            foreach ($this->conf_keys as $c) {
                if (Tools::getValue($c) !== false) {
                    if ($c == 'EI_PEC_AUTH_PASSWORD') {
                        $val = urlencode(Tools::getValue($c));
                    } elseif ($c == 'EI_INVOICE_NUMBER') {
                        EIClass::setNumbers((int)Tools::getValue($c), 'invoice');
                    } elseif ($c == 'EI_SLIP_NUMBER') {
                        EIClass::setNumbers((int)Tools::getValue($c), 'slip');
                    } else {
                        $val = Tools::getValue($c);
                    }
                    $ok &= Configuration::updateValue($c, $val, false, null, $id_shop);
                }
            }

            $text = array();
            foreach (Language::getLanguages(false) as $lang) {
                $text[(int)$lang['id_lang']] = (string)Tools::getValue('EI_CHECKOUT_TEXT_'.(int)$lang['id_lang']);
            }
            if (!Configuration::updateValue('EI_CHECKOUT_TEXT', $text, false, null, $id_shop)) {
                $ok = false;
            }

            $text = array();
            foreach (Language::getLanguages(false) as $lang) {
                $text[(int)$lang['id_lang']] = (string)Tools::getValue('EI_INVOICE_LEGAL_FREE_TEXT_'.(int)$lang['id_lang']);
            }
            if (!Configuration::updateValue('EI_INVOICE_LEGAL_FREE_TEXT', $text, false, null, $id_shop)) {
                $ok = false;
            }

            if ($ok) {
                $this->_html .= $this->displayConfirmation($this->l('Settings updated succesfully'));
            } else {
                $this->_html .= $this->displayError($this->l('Error occurred during settings update'));
            }
        }

        $this->_html .= $this->renderForm();

        return $this->_html;
    }

    public function renderForm()
    {
        $id_shop = $this->context->shop->id;

        //$phpver = phpversion();

        $imap_exist = false;
        if (function_exists('imap_open')) {
            $imap_exist = true;
        }

        $valid_php = false;
//        if (version_compare($phpver, '7.4', '<')) {
//            $valid_php = true;
//        }

        $module_exist = array();

        $module_supercheckout = Module::getInstanceByName('supercheckout');
        if (isset($module_supercheckout->active) && $module_supercheckout->active) {
            if (!(int)Configuration::get('EI_MODULE_SUPERCHECKOUT', null, null, $id_shop)) {
                $module_exist['supercheckout'] = array(
                    'name' => (string)$module_supercheckout->displayName,
                    'link' => $this->context->link->getAdminLink('AdminModules').'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&action=confmod&mod=supercheckout'
                );
            }
        } else {
            $fields = Configuration::get('VELOCITY_SUPERCHECKOUT', null, null, $id_shop);
            if ($fields) {
                $fields = unserialize($fields);
                foreach ($fields as $key => $field) {
                    if (isset($field['payment_address']['eipec']) || isset($field['payment_address']['eisdi'])) {
                        unset($fields[$key]);
                    }
                    if (isset($field['shipping_address']['eipec']) || isset($field['shipping_address']['eisdi'])) {
                        unset($fields[$key]);
                    }
                }
                Configuration::updateValue('VELOCITY_SUPERCHECKOUT', serialize($fields), false, null, $id_shop);
                Configuration::deleteByName('EI_MODULE_SUPERCHECKOUT');
            }
        }

        $module_spstepcheckout = Module::getInstanceByName('spstepcheckout');
        if (isset($module_spstepcheckout->active) && $module_spstepcheckout->active) {
            if (!(int)Configuration::get('EI_MODULE_SPSTEPCHECKOUT', null, null, $id_shop)) {
                $module_exist['spstepcheckout'] = array(
                    'name' => (string)$module_spstepcheckout->displayName,
                    'link' => $this->context->link->getAdminLink('AdminModules').'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&action=confmod&mod=spstepcheckout'
                );
            }
        } else {
            $fields = Configuration::get('SPSCO_FIELDS_SETUP', null, null, $id_shop);
            if ($fields) {
                $fields = unserialize($fields);
                foreach ($fields as $key => $field) {
                    if ($field['id_control'] == 'invoice_eipec' || $field['id_control'] == 'invoice_eisdi') {
                        unset($fields[$key]);
                    }
                }
                Configuration::updateValue('SPSCO_FIELDS_SETUP', serialize($fields), false, null, $id_shop);
                Configuration::deleteByName('EI_MODULE_SPSTEPCHECKOUT');
            }
        }

        $this->context->smarty->assign(array(
            'ei_module_dir' => _MODULE_DIR_,
            //'eitoken' => Tools::getAdminToken('einvoice'),
            'errors' => isset($this->errors) ? $this->errors : null,
            'valid_php' => $valid_php,
            'imap_exist' => $imap_exist,
            'module_exist' => !empty($module_exist) ? $module_exist : false,
            'order_return' => Configuration::get('PS_ORDER_RETURN', null, null, $id_shop),
            'order_return_link' => $this->context->link->getAdminLink('AdminReturn', true),
            'version' => $this->version,
            'tab' => array(
                'info' => $this->tabInfo(),
                'invoice_data' => $this->tabInvoiceData(),
                'settings' => $this->tabSettings()
            ),
        ));

        $this->_clearCache('config_main.tpl');

        if (version_compare(_PS_VERSION_, '1.6', '<')) {
            return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/15/config_main.tpl');
        } else {
            return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/config_main.tpl');
        }
    }

    private function tabInfo()
    {
        $id_shop = $this->context->shop->id;

        $api_status = (int)Configuration::get('EI_API_STATUS', null, null, $id_shop);

        $suffix = ($this->context->language->iso_code == 'it') ? 'it' : 'en';

        $hook_status = false;
        if (version_compare(_PS_VERSION_, '1.7', '<')) {
            $hook_status = 0;
            if ($this->existHooks()) {
                $hook_status = 1;
            }
        }

        $this->context->smarty->assign(array(
            'ei_module_dir' => _MODULE_DIR_,
            'file_exist' => file_exists(dirname(__FILE__).'/../../readme_'.$suffix.'.pdf'),
            'suffix' => $suffix,
            'hooklink' => $this->context->link->getAdminLink('AdminModules').'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name.'&action=fixhook',
            'api_status' => $api_status,
            'hook_status' => $hook_status,
            'cron_string' => $this->context->shop->getBaseURL().'modules/'.$this->name.'/cron.php?secure_key='.
                Configuration::get('EI_SECURE_KEY', null, null, $id_shop).
                (Shop::isFeatureActive() ? '&id_shop='.(int)$id_shop : ''),
        ));

        $this->_clearCache('tab_info.tpl');

        if (version_compare(_PS_VERSION_, '1.6', '<')) {
            return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/15/tab_info.tpl');
        } else {
            return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/tab_info.tpl');
        }
    }

    private function tabInvoiceData()
    {
        $this->context->smarty->assign(array(
            'tab2' => array(
                'sdiaccess' => $this->tabSDIAccess(),
                'lender' => $this->tabLender(),
                'fiscal_agent' => $this->tabFiscalAgent(),
                //'transferee' => $this->tabTransferee(),
                'intermediate' => $this->tabIntermediate(),
                'payments' => $this->tabPaymentMethods(),
                'extra' => $this->tabExtra(),
            ),
        ));

        $this->_clearCache('tab_invoices_data.tpl');

        if (version_compare(_PS_VERSION_, '1.6', '<')) {
            return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/15/tab_invoices_data.tpl');
        } else {
            return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/tab_invoices_data.tpl');
        }
    }

    private function tabSDIAccess()
    {
        $languages = Language::getLanguages(false);
        foreach ($languages as $k => $language) {
            $languages[$k]['is_default'] = (int)$language['id_lang'] == (int)Configuration::get('PS_LANG_DEFAULT');
        }

        $info = $this->l('To access to SDI system please fill all fields below.').'<br/>';
        $info .= $this->l('Sending by PEC is possible for subjects provided with a Certified E-mail box.').'<br/>';
        $info .= sprintf($this->l('The PEC address to which the files are destined is the following: %s, set by default.'), '<strong>sdi01@pec.fatturapa.it</strong>').' ';
        $info .= $this->l('The subject using the PEC channel will receive, on the PEC box from which the transmission was made, the message files produced by the ES concerning their sending.');

        $fields_form = array(
            'form' => array(
                'tinymce' => true,
                'description' => $info,
                'input' => array(
                    /*array(
                        'type' => 'text',
                        'label' => $this->l('WS Username'),
                        'name' => 'EI_API_USERNAME',
                        'class' => 'fixed-width-xl',
                        'autocomplete' => false
                    ),
                    array(
                        'type' => 'password',
                        'label' => $this->l('WS Password'),
                        'name' => 'EI_API_PASSWORD',
                        'class' => 'fixed-width-xl',
                        'autocomplete' => false
                    ),*/
                    array(
                        'type' => 'text',
                        'label' => $this->l('Destination PEC email address of SDI'),
                        'name' => 'EI_SDI_PEC',
                        'prefix' => '<i class="icon-envelope-alt"></i>',
                        'suffix' => '@pec.fatturapa.it',
                        'class' => 'fixed-width-sm text-center',
                        'autocomplete' => false,
                        'desc' => $this->l('WARNING: Default value is: sdi01@pec.fatturapa.it. Change this value ONLY if you have received a notify from SDI'),
                    ),
                ),
                'submit' => array(
                    'name' => 'submitEI',
                    'title' => $this->l('Save'),
                    'class' => 'button btn btn-default pull-right'
                )
            )
        );

        $helper = new HelperForm();
        $helper->table = $this->table;
        $helper->show_toolbar = false;
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->identifier = $this->identifier;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->languages = $languages;
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $helper->title = $this->displayName;
        //$helper->submit_action = 'submitEI';
        $helper->tpl_vars = array(
            'currencies' => Currency::getCurrencies(),
            'fields_value' => $this->getConfigFieldsValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );
        $helper->override_folder = '/';

        return $helper->generateForm(array(
            $fields_form,
        ));
    }

    private function tabLender()
    {
        $id_shop = (int)$this->context->shop->id;
        $id_lang = (int)$this->context->language->id;

        $languages = Language::getLanguages(false);
        foreach ($languages as $k => $language) {
            $languages[$k]['is_default'] = (int)$language['id_lang'] == (int)Configuration::get('PS_LANG_DEFAULT');
        }

        $countries = array();
        foreach (EIClass::getCountries($id_lang) as $country) {
            $countries[] = array('id' => (int)$country['id_country'], 'name' => (string)$country['name']);
        }

        $id_country = (int)Configuration::get('EI_SHOP_COUNTRY_ID', null, null, $id_shop);

        $states = array();
        if ($id_country) {
            foreach (State::getStatesByIdCountry($id_country) as $state) {
                $states[] = array('id' => (int)$state['id_state'], 'name' => (string)$state['name']);
            }
        }

        $entity = array(
            array('id' => 'SD', 'name' => $this->l('SD - Private company')),
            array('id' => 'PA', 'name' => $this->l('PA - Public administration')),
            array('id' => 'PR', 'name' => $this->l('PR - Individual')),
        );

        $tax_regime = array(
            array('id' => 'RF01', 'name' => $this->l('RF01 - Ordinario')),
            array('id' => 'RF02', 'name' => $this->l('RF02 - Contribuenti minimi (art.1, c.96-117, L. 244/07)')),
            array('id' => 'RF03', 'name' => $this->l('RF03 - Nuove iniziative produttive (art.13, L. 388/00)')),
            array('id' => 'RF04', 'name' => $this->l('RF04 - Agricoltura e attività connesse e pesca (artt.34 e 34-bis, DPR 633/72)')),
            array('id' => 'RF05', 'name' => $this->l('RF05 - Vendita sali e tabacchi (art.74, c.1, DPR. 633/72)')),
            array('id' => 'RF06', 'name' => $this->l('RF06 - Commercio fiammiferi (art.74, c.1, DPR 633/72)')),
            array('id' => 'RF07', 'name' => $this->l('RF07 - Editoria (art.74, c.1, DPR 633/72)')),
            array('id' => 'RF08', 'name' => $this->l('RF08 - Gestione servizi telefonia pubblica (art.74, c.1, DPR 633/72)')),
            array('id' => 'RF09', 'name' => $this->l('RF09 - Rivendita documenti di trasporto pubblico e di sosta (art.74, c.1, DPR 633/72)')),
            array('id' => 'RF10', 'name' => $this->l('RF10 - Intrattenimenti, giochi e altre attività di cui alla tariffa allegata al DPR 640/72 (art.74, c.6, DPR 633/72)')),
            array('id' => 'RF11', 'name' => $this->l('RF11 - Agenzie viaggi e turismo (art.74-ter, DPR 633/72)')),
            array('id' => 'RF12', 'name' => $this->l('RF12 - Agriturismo (art.5, c.2, L. 413/91)')),
            array('id' => 'RF13', 'name' => $this->l('RF13 - Vendite a domicilio (art.25-bis, c.6, DPR 600/73)')),
            array('id' => 'RF14', 'name' => $this->l('RF14 - Rivendita beni usati, oggetti d’arte, d’antiquariato o da collezione (art.36, DL 41/95)')),
            array('id' => 'RF15', 'name' => $this->l('RF15 - Agenzie di vendite all’asta di oggetti d’arte, antiquariato o da collezione (art.40-bis, DL 41/95)')),
            array('id' => 'RF16', 'name' => $this->l('RF16 - IVA per cassa P.A. (art.6, c.5, DPR 633/72)')),
            array('id' => 'RF17', 'name' => $this->l('RF17 - IVA per cassa (art. 32-bis, DL 83/2012)')),
            array('id' => 'RF18', 'name' => $this->l('RF18 - Altro')),
            array('id' => 'RF19', 'name' => $this->l('RF19 - Regime forfettario (art.1, c.54-89, L. 190/2014)'))
        );

        $shareholder = array(
            array('id' => 'SU', 'name' => $this->l('SU - Socio unico')),
            array('id' => 'SM', 'name' => $this->l('SM - Società pluripersonale'))
        );

        $company_status = array(
            array('id' => 'LN', 'name' => $this->l('LN - Società attiva')),
            array('id' => 'LS', 'name' => $this->l('SM - Società in stato di liquidazione'))
        );

        //$emittente = array(
        //    array('id' => 'CC', 'name' => $this->l('Cessionario/committente')),
        //    array('id' => 'TZ', 'name' => $this->l('Soggetto terzo')),
        //);

        //$document_type = array(
        //    array('id' => 'TD01', 'name' => $this->l('Fattura')),
        //    array('id' => 'TD02', 'name' => $this->l('Acconto/Anticipo su fattura')),
        //    array('id' => 'TD03', 'name' => $this->l('Acconto/Anticipo su parcella')),
        //    array('id' => 'TD04', 'name' => $this->l('Nota di Credito')),
        //    array('id' => 'TD05', 'name' => $this->l('Nota di Debito')),
        //    array('id' => 'TD06', 'name' => $this->l('Parcella'))
        //);

        $fields_form = array(
            'form' => array(
                'tinymce' => true,
                'input' => array(
                    array(
                        'type' => 'select',
                        'label' => $this->l('Taxable entity'),
                        'name' => 'EI_TAXABLE_ENTITY',
                        'options' => array(
                            'query' => $entity,
                            'id' => 'id',
                            'name' => 'name',
                            'default' => array(
                                'value' => 0,
                                'label' => $this->l('-- Select --')
                            )
                        ),
                    ),
                    array(
                        'type' => 'select',
                        'label' => $this->l('Tax regime'),
                        'name' => 'EI_TAX_REGIME',
                        'options' => array(
                            'query' => $tax_regime,
                            'id' => 'id',
                            'name' => 'name',
                            'default' => array(
                                'value' => 0,
                                'label' => $this->l('-- Select --')
                            )
                        ),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('First name'),
                        'name' => 'EI_INDIVIDUAL_FIRSTNAME',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Last name'),
                        'name' => 'EI_INDIVIDUAL_LASTNAME',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Legal company'),
                        'name' => 'EI_LEGAL_COMPANY',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('DNI'),
                        'name' => 'EI_DNI',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('VAT Number'),
                        'name' => 'EI_VAT_NUMBER',
                        'desc' => $this->l('Insert your vat number without the state identification (Es. 01234567890)'),
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('REA Office'),
                        'name' => 'EI_REA_OFFICE',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('REA Number'),
                        'name' => 'EI_REA_NUMBER',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Share Capital'),
                        'name' => 'EI_REA_SHARE_CAPITAL',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'select',
                        'label' => $this->l('Company shareholder'),
                        'name' => 'EI_REA_SOLE_SHAREHOLDER',
                        'options' => array(
                            'query' => $shareholder,
                            'id' => 'id',
                            'name' => 'name'
                        ),
                    ),
                    array(
                        'type' => 'select',
                        'label' => $this->l('Company status'),
                        'name' => 'EI_REA_LIQUIDATION',
                        'options' => array(
                            'query' => $company_status,
                            'id' => 'id',
                            'name' => 'name'
                        ),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Address'),
                        'name' => 'EI_SHOP_ADDR',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Zip code'),
                        'name' => 'EI_SHOP_ZIPCODE',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('City'),
                        'name' => 'EI_SHOP_CITY',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'select',
                        'label' => $this->l('Country'),
                        'name' => 'EI_SHOP_COUNTRY_ID',
                        'options' => array(
                            'query' => $countries,
                            'id' => 'id',
                            'name' => 'name',
                            'default' => array(
                                'value' => 0,
                                'label' => $this->l('-- Select --')
                            )
                        ),
                    ),
                    array(
                        'type' => 'select',
                        'label' => $this->l('State'),
                        'name' => 'EI_SHOP_STATE_ID',
                        'options' => array(
                            'query' => $states,
                            'id' => 'id',
                            'name' => 'name',
                        ),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Contact phone'),
                        'name' => 'EI_CONTACT_PHONE',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Contact fax'),
                        'name' => 'EI_CONTACT_FAX',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Contact email'),
                        'name' => 'EI_CONTACT_EMAIL',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Administrative reference'),
                        'name' => 'EI_ADMINISTRATIVE_REFERENCE',
                        'class' => 'fixed-width-xl',
                    ),
                ),
                'submit' => array(
                    'name' => 'submitEI',
                    'title' => $this->l('Save'),
                    'class' => 'button btn btn-default pull-right'
                )
            )
        );

        $helper = new HelperForm();
        $helper->table = $this->table;
        $helper->show_toolbar = false;
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->identifier = $this->identifier;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->languages = $languages;
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $helper->title = $this->displayName;
        //$helper->submit_action = 'submitEI';
        $helper->tpl_vars = array(
            'currencies' => Currency::getCurrencies(),
            'fields_value' => $this->getConfigFieldsValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );
        $helper->override_folder = '/';

        return $helper->generateForm(array(
            $fields_form
        ));
    }

    private function tabFiscalAgent()
    {
        $languages = Language::getLanguages(false);
        foreach ($languages as $k => $language) {
            $languages[$k]['is_default'] = (int)$language['id_lang'] == (int)Configuration::get('PS_LANG_DEFAULT');
        }

        $switch = 'radio';
        if (version_compare(_PS_VERSION_, '1.6', '>=') === true) {
            $switch = 'switch';
        }

        $fields_form = array(
            'form' => array(
                'tinymce' => true,
                'description' => $this->l('Configurare questi parametri se il cedente/prestatore si configura come soggetto non residente che effettua nel territorio dello stato italiano operazioni rilevanti ai fini IVA e che si avvale, in Italia, di un rappresentante fiscale'),
                'input' => array(
                    array(
                        'type' => $switch,
                        'label' => $this->l('Fiscal agent'),
                        'name' => 'EI_FISCAL_AGENT',
                        'class' => 't',
                        'is_bool' => true,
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
                        'label' => $this->l('Legal company'),
                        'name' => 'EI_AGENT_COMPANY',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('DNI'),
                        'name' => 'EI_AGENT_DNI',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('VAT Number'),
                        'name' => 'EI_AGENT_VAT_NUMBER',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('First name'),
                        'name' => 'EI_AGENT_FIRSTNAME',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Last name'),
                        'name' => 'EI_AGENT_LASTNAME',
                        'class' => 'fixed-width-xl',
                    ),
                ),
                'submit' => array(
                    'name' => 'submitEI',
                    'title' => $this->l('Save'),
                    'class' => 'button btn btn-default pull-right'
                )
            )
        );

        $helper = new HelperForm();
        $helper->table = $this->table;
        $helper->show_toolbar = false;
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->identifier = $this->identifier;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->languages = $languages;
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $helper->title = $this->displayName;
        //$helper->submit_action = 'submitEI';
        $helper->tpl_vars = array(
            'currencies' => Currency::getCurrencies(),
            'fields_value' => $this->getConfigFieldsValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );
        $helper->override_folder = '/';

        return $helper->generateForm(array(
            $fields_form
        ));
    }

//    private function tabTransferee()
//    {
//        $languages = Language::getLanguages(false);
//        foreach ($languages as $k => $language) {
//            $languages[$k]['is_default'] = (int)$language['id_lang'] == (int)Configuration::get('PS_LANG_DEFAULT');
//        }
//
//        $fields_form = array(
//            'form' => array(
//                'tinymce' => true,
//                'input' => array(
//
//                ),
//                'submit' => array(
//                    'name' => 'submitEI',
//                    'title' => $this->l('Save'),
//                    'class' => 'button btn btn-default pull-right'
//                )
//            )
//        );
//
//        $helper = new HelperForm();
//        $helper->table = $this->table;
//        $helper->show_toolbar = false;
//        $helper->module = $this;
//        $helper->name_controller = $this->name;
//        $helper->identifier = $this->identifier;
//        $helper->token = Tools::getAdminTokenLite('AdminModules');
//        $helper->languages = $languages;
//        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
//        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');
//        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
//        $helper->title = $this->displayName;
//        //$helper->submit_action = 'submitEI';
//        $helper->tpl_vars = array(
//            'currencies' => Currency::getCurrencies(),
//            'fields_value' => $this->getConfigFieldsValues(),
//            'languages' => $this->context->controller->getLanguages(),
//            'id_language' => $this->context->language->id
//        );
//        $helper->override_folder = '/';
//
//        return $helper->generateForm(array(
//            $fields_form
//        ));
//    }

    private function tabIntermediate()
    {
        $languages = Language::getLanguages(false);
        foreach ($languages as $k => $language) {
            $languages[$k]['is_default'] = (int)$language['id_lang'] == (int)Configuration::get('PS_LANG_DEFAULT');
        }

        $switch = 'radio';
        if (version_compare(_PS_VERSION_, '1.6', '>=') === true) {
            $switch = 'switch';
        }

        $fields_form = array(
            'form' => array(
                'tinymce' => true,
                'description' => $this->l('Configurare i seguenti parametri se l’impegno di emettere fattura elettronica per conto del cedente/prestatore è assunto da un terzo sulla base di un accordo preventivo; il cedente/prestatore rimane responsabile dell’adempimento fiscale.'),
                'input' => array(
                    array(
                        'type' => $switch,
                        'label' => $this->l('Intermediate Third Party'),
                        'name' => 'EI_INTERMEDIATE_THIRD_PARTY',
                        'class' => 't',
                        'is_bool' => true,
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
                        'label' => $this->l('Legal company'),
                        'name' => 'EI_INTERMEDIATE_COMPANY',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('DNI'),
                        'name' => 'EI_INTERMEDIATE_DNI',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('VAT Number'),
                        'name' => 'EI_INTERMEDIATE_VAT_NUMBER',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('First name'),
                        'name' => 'EI_INTERMEDIATE_FIRSTNAME',
                        'class' => 'fixed-width-xl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Last name'),
                        'name' => 'EI_INTERMEDIATE_LASTNAME',
                        'class' => 'fixed-width-xl',
                    ),
                ),
                'submit' => array(
                    'name' => 'submitEI',
                    'title' => $this->l('Save'),
                    'class' => 'button btn btn-default pull-right'
                )
            )
        );

        $helper = new HelperForm();
        $helper->table = $this->table;
        $helper->show_toolbar = false;
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->identifier = $this->identifier;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->languages = $languages;
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $helper->title = $this->displayName;
        //$helper->submit_action = 'submitEI';
        $helper->tpl_vars = array(
            'currencies' => Currency::getCurrencies(),
            'fields_value' => $this->getConfigFieldsValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );
        $helper->override_folder = '/';

        return $helper->generateForm(array(
            $fields_form
        ));
    }

    private function tabPaymentMethods()
    {
        $switch = 'radio';
        if (version_compare(_PS_VERSION_, '1.6', '>=') === true) {
            $switch = 'switch';
        }

        $languages = Language::getLanguages(false);
        foreach ($languages as $k => $language) {
            $languages[$k]['is_default'] = (int)$language['id_lang'] == (int)Configuration::get('PS_LANG_DEFAULT');
        }

        $payment_method = array(
            array('id' => 'MP01', 'name' => $this->l('MP01 - Contanti')),
            array('id' => 'MP02', 'name' => $this->l('MP02 - Assegno')),
            array('id' => 'MP03', 'name' => $this->l('MP03 - Assegno circolare')),
            array('id' => 'MP04', 'name' => $this->l('MP04 - Contanti presso Tesoreria')),
            array('id' => 'MP05', 'name' => $this->l('MP05 - Bonifico')),
            array('id' => 'MP06', 'name' => $this->l('MP06 - Vaglia cambiario')),
            array('id' => 'MP07', 'name' => $this->l('MP07 - Bollettino bancario')),
            array('id' => 'MP08', 'name' => $this->l('MP08 - Carta di credito')),
            array('id' => 'MP09', 'name' => $this->l('MP09 - RID')),
            array('id' => 'MP10', 'name' => $this->l('MP10 - RID utenze')),
            array('id' => 'MP11', 'name' => $this->l('MP11 - RID veloce')),
            array('id' => 'MP12', 'name' => $this->l('MP12 - Riba')),
            array('id' => 'MP13', 'name' => $this->l('MP13 - MAV')),
            array('id' => 'MP14', 'name' => $this->l('MP14 - Quietanza erario stato')),
            array('id' => 'MP15', 'name' => $this->l('MP15 - Giroconto su conti di contabilità speciale')),
            array('id' => 'MP16', 'name' => $this->l('MP16 - Domiciliazione bancaria')),
            array('id' => 'MP17', 'name' => $this->l('MP17 - domiciliazione postale')),
            array('id' => 'MP18', 'name' => $this->l('MP18 - bollettino di c/c postale')),
            array('id' => 'MP19', 'name' => $this->l('MP19 - SEPA Direct Debit')),
            array('id' => 'MP20', 'name' => $this->l('MP20 - SEPA Direct Debit CORE')),
            array('id' => 'MP21', 'name' => $this->l('MP21 - SEPA Direct Debit B2B')),
            array('id' => 'MP22', 'name' => $this->l('MP22 - Trattenuta su somme già riscosse')),
            array('id' => 'MP23', 'name' => $this->l('MP23 - PagoPA'))
        );

        $payment_modules = array(
            array(
                'type' => $switch,
                'label' => $this->l('Add payment data section'),
                'name' => 'EI_INVOICE_PAYMENT_BLOCK',
                'class' => 't',
                'is_bool' => true,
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
                'label' => $this->l('Beneficiary'),
                'name' => 'EI_BENEFICIARY',
                'class' => 'fixed-width-xl',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('IBAN'),
                'name' => 'EI_IBAN',
                'class' => 'fixed-width-xl',
            ),
            array(
                'type' => 'select',
                'label' => $this->l('Default payment method'),
                'name' => 'EI_DEFAULT_PAYMENT_METHOD',
                'options' => array(
                    'query' => $payment_method,
                    'id' => 'id',
                    'name' => 'name',
                    'default' => array(
                        'value' => 0,
                        'label' => $this->l('-- Select --')
                    )
                ),
            )
        );

        $ps_payment_modules = PaymentModule::getInstalledPaymentModules();
        if (isset($ps_payment_modules) && !empty($ps_payment_modules)) {
            foreach ($ps_payment_modules as $ps_payment_module) {
                $module = Module::getInstanceByName((string)$ps_payment_module['name']);
                $icon = '';
                if (file_exists(_PS_MODULE_DIR_.$module->name.'/logo.gif')) {
                    $icon = _MODULE_DIR_.$module->name.'/logo.gif';
                } else if (file_exists(_PS_MODULE_DIR_.$module->name.'/logo.png')) {
                    $icon = _MODULE_DIR_.$module->name.'/logo.png';
                }
                $payment_modules[] = array(
                    'type' => 'select',
                    'label' => (string)$module->displayName.' <img src="'.(string)$icon.'" height="20" />',
                    'name' => 'EI_PAYMENT_METHODS['.(int)$module->id.']',
                    'options' => array(
                        'query' => $payment_method,
                        'id' => 'id',
                        'name' => 'name',
                        'default' => array(
                            'value' => 0,
                            'label' => $this->l('-- Select --')
                        )
                    ),
                );
            }
        }

        $fields_form = array(
            'form' => array(
                'tinymce' => true,
                'description' => $this->l('Configurare i seguenti parametri se l’impegno di emettere fattura elettronica per conto del cedente/prestatore è assunto da un terzo sulla base di un accordo preventivo; il cedente/prestatore rimane responsabile dell’adempimento fiscale.'),
                'input' => $payment_modules,
                'submit' => array(
                    'name' => 'submitEI',
                    'title' => $this->l('Save'),
                    'class' => 'button btn btn-default pull-right'
                )
            )
        );

        $helper = new HelperForm();
        $helper->table = $this->table;
        $helper->show_toolbar = false;
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->identifier = $this->identifier;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->languages = $languages;
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $helper->title = $this->displayName;
        //$helper->submit_action = 'submitEI';
        $helper->tpl_vars = array(
            'currencies' => Currency::getCurrencies(),
            'fields_value' => $this->getConfigFieldsValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );
        $helper->override_folder = '/';

        return $helper->generateForm(array(
            $fields_form
        ));
    }

    private function tabExtra()
    {
        $id_shop = (int)$this->context->shop->id;

        $languages = Language::getLanguages(false);
        foreach ($languages as $k => $language) {
            $languages[$k]['is_default'] = (int)$language['id_lang'] == (int)Configuration::get('PS_LANG_DEFAULT');
        }

        $switch = 'radio';
        if (version_compare(_PS_VERSION_, '1.6', '>=') === true) {
            $switch = 'switch';
        }

        $doc_reference = array(
            array('id' => 0, 'name' => $this->l('Order reference')),
            array('id' => 1, 'name' => $this->l('ID Order')),
        );

        $codetype = array(
            array('id' => 'COD', 'name' => $this->l('Cod. Article')),
            array('id' => 'EAN', 'name' => $this->l('EAN')),
            array('id' => 'UPC', 'name' => $this->l('UPC')),
        );

        $tax_nature = array(
            array('id' => 'N1', 'name' => $this->l('N1 - Escluse ex art.15')),
            array('id' => 'N2', 'name' => $this->l('N2 - Non soggette')),
            array('id' => 'N2.1', 'name' => $this->l('N2.1 - Non soggette ad IVA ai sensi degli artt. da 7 a 7-septies del DPR 633/72')),
            array('id' => 'N2.2', 'name' => $this->l('N2.2 - Non soggette - altri casi')),
            array('id' => 'N3', 'name' => $this->l('N3 - Non imponibili')),
            array('id' => 'N3.1', 'name' => $this->l('N3.1 - Non Imponibili - esportazioni')),
            array('id' => 'N3.2', 'name' => $this->l('N3.2 - Non Imponibili - cessioni intracomunitarie')),
            array('id' => 'N3.3', 'name' => $this->l('N3.3 - Non Imponibili - cessioni verso San Marino')),
            array('id' => 'N3.4', 'name' => $this->l('N3.4 - Non Imponibili - operazioni assimilate alle cessioni all\'esportazione')),
            array('id' => 'N3.5', 'name' => $this->l('N3.5 - Non Imponibili - a seguito di dichiarazioni d\'intento')),
            array('id' => 'N3.6', 'name' => $this->l('N3.6 - Non Imponibili - altre operazioni che non concorrono alla formazione del plafond')),
            array('id' => 'N4', 'name' => $this->l('N4 - Esenti')),
            array('id' => 'N5', 'name' => $this->l('N5 - Regime del margine / IVA non esposta in fattura')),
            array('id' => 'N6', 'name' => $this->l('N6 - Inversione contabile (reverse charge)')),
            array('id' => 'N6.1', 'name' => $this->l('N6.1 - Inversione contabile - cessione di rottami e altri materiali di recupero')),
            array('id' => 'N6.2', 'name' => $this->l('N6.2 - Inversione contabile - cessione di oro e argento puro')),
            array('id' => 'N6.3', 'name' => $this->l('N6.3 - Inversione contabile - subappalto nel settore edile')),
            array('id' => 'N6.4', 'name' => $this->l('N6.4 - Inversione contabile - cessione di fabbricati')),
            array('id' => 'N6.5', 'name' => $this->l('N6.5 - Inversione contabile - cessione di telefoni cellulari')),
            array('id' => 'N6.6', 'name' => $this->l('N6.6 - Inversione contabile - cessione di prodotti elettronici')),
            array('id' => 'N6.7', 'name' => $this->l('N6.7 - Inversione contabile - prestazioni comparto edile e settori connessi')),
            array('id' => 'N6.8', 'name' => $this->l('N6.8 - Inversione contabile - operazioni settore energetico')),
            array('id' => 'N6.9', 'name' => $this->l('N6.9 - Inversione contabile - altri casi')),
            array('id' => 'N7', 'name' => $this->l('N7 – IVA assolta in altro stato UE; prestazione di servizi di telecomunicazioni, teleradiodiffusione ed elettronici')),
        );

        $zones = array();
        foreach (Zone::getZones() as $zone) {
            $zones[] = array('id' => $zone['id_zone'], 'name' => $zone['name'], 'val' => '1');
        }

        $extra_form1 = array(
            array(
                'type' => 'select',
                'label' => $this->l('Document reference'),
                'name' => 'EI_DOCUMENT_REFERENCE',
                'options' => array(
                    'query' => $doc_reference,
                    'id' => 'id',
                    'name' => 'name',
                ),
            ),
            array(
                'type' => 'select',
                'label' => $this->l('Product code type'),
                'name' => 'EI_PRODUCT_CODTYPE',
                'options' => array(
                    'query' => $codetype,
                    'id' => 'id',
                    'name' => 'name',
                    'default' => array(
                        'value' => 0,
                        'label' => $this->l('-- Select --')
                    )
                ),
            ),
        );

//        $ps_tax_group = TaxRulesGroup::getAssociatedTaxRatesByIdCountry(10);
//        $ps_payment_modules = PaymentModule::getInstalledPaymentModules();
//        if (isset($ps_payment_modules) && !empty($ps_payment_modules)) {
//            $extra_form[] = array(
//                'type' => 'info',
//                'label' => 'test',
//                'name' => 'test',
//            );
//
//            foreach ($ps_payment_modules as $ps_payment_module) {
//                $module = Module::getInstanceByName((string)$ps_payment_module['name']);
//
//                $extra_form[] = array(
//                    'type' => 'select',
//                    'label' => (string)$module->displayName,
//                    'name' => 'EI_PAYMENT_METHODS['.$module->id.']',
//                    'multiple' => true,
//                    'options' => array(
//                        'query' => $tax_nature,
//                        'id' => 'id',
//                        'name' => 'name',
//                        'default' => array(
//                            'value' => 0,
//                            'label' => $this->l('-- Select --')
//                        )
//                    ),
//                );
//            }
//        }

        $extra_form3 = array(
            array(
                'type' => 'select',
                'label' => $this->l('Exemption nature'),
                'name' => 'EI_EXEMPTION_NATURE',
                'options' => array(
                    'query' => $tax_nature,
                    'id' => 'id',
                    'name' => 'name',
                    'default' => array(
                        'value' => '',
                        'label' => $this->l('-- Select --')
                    )
                ),
            ),
            array(
                'type' => 'select',
                'label' => $this->l('Exemption nature for foreign'),
                'name' => 'EI_EXEMPTION_NATURE_NO_IT',
                'options' => array(
                    'query' => $tax_nature,
                    'id' => 'id',
                    'name' => 'name',
                    'default' => array(
                        'value' => '',
                        'label' => $this->l('-- Select --')
                    )
                ),
            ),
            array(
                'type' => 'text',
                'label' => $this->l('Exemption tax value'),
                'prefix' => "€",
                'name' => 'EI_EXEMPTION_TAX_VALUE',
                'hint' => $this->l('Set 0 to disable'),
                'class' => 'fixed-width-sm',
            ),
            array(
                'type' => $switch,
                'label' => $this->l('Remove product special chars'),
                'name' => 'EI_REMOVE_SPECIAL_CHARS',
                'hint' => $this->l('Clear product reference / name from chars .,:;-+/\\(){}[]?!'),
                'class' => 't',
                'is_bool' => true,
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
                'type' => $switch,
                'label' => $this->l('Add total document price'),
                'name' => 'EI_INVOICE_TOTAL_DOCUMENT',
                'class' => 't',
                'is_bool' => true,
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
            /*
            array(
                'type' => 'select',
                'label' => $this->l('Invoice general discount'),
                'name' => 'EI_INVOICE_GENERAL_DISCOUNT',
                'options' => array(
                    'query' => array(
                        array('id' => 1, 'name' => $this->l('Show tax included')),
                        array('id' => 2, 'name' => $this->l('Show tax excluded'))
                    ),
                    'id' => 'id',
                    'name' => 'name',
                    'default' => array(
                        'value' => 0,
                        'label' => $this->l('Disabled')
                    )
                ),
            ),
            */
            array(
                'type' => $switch,
                'label' => $this->l('Invoice general discount inline'),
                'name' => 'EI_INVOICE_GENERAL_DISCOUNT_INLINE',
                'class' => 't',
                'is_bool' => true,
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
        );
        
        if ((int)Configuration::get('EI_INVOICE_PS_FORMAT', null, null, $id_shop)) {
            $extra_form4 = array(
                array(
                    'type' => $switch,
                    'label' => $this->l('Use same prestashop invoice number'),
                    'name' => 'EI_INVOICE_PS_FORMAT',
                    'hint' => $this->l('If yes, set the invoice number format the same as prestashop setting, otherwise use a custom format'),
                    'class' => 't',
                    'is_bool' => true,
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
                )
            );
        } else {
            $extra_form4 = array();
        }

        if ((int)Configuration::get('EI_INVOICE_PS_FORMAT', null, null, $id_shop)) {
            $extra_form5 = array(
                array(
                    'type' => $switch,
                    'label' => $this->l('Calculate invoice number'),
                    'name' => 'EI_INVOICE_USE_ID',
                    'class' => 't',
                    'is_bool' => true,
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
            );
        } else {
            $extra_form5 = array();
        }

        $extra_form6 = array(
            array(
                'type' => $switch,
                'label' => $this->l('Reset invoice number each year'),
                'name' => 'EI_INVOICE_RESET',
                'class' => 't',
                'is_bool' => true,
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
                'type' => $switch,
                'label' => $this->l('Use Year in invoice number'),
                'name' => 'EI_INVOICE_USE_YEAR',
                'desc' => $this->l('The invoice number will be preceded by the year (Ex. 1/2019)'),
                'class' => 't',
                'is_bool' => true,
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
                'type' => 'select',
                'label' => $this->l('Invoice year separator'),
                'name' => 'EI_INVOICE_SEPARATOR',
                'options' => array(
                    'query' => array(
                        array('id' => '/', 'name' => '/'),
                        array('id' => '-', 'name' => '-'),
                        array('id' => '#', 'name' => '#'),
                    ),
                    'id' => 'id',
                    'name' => 'name',
                ),
                'class' => 'width-xs',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('Invoice prefix'),
                'name' => 'EI_INVOICE_PREFIX',
                'class' => 'fixed-width-sm',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('Invoice suffix'),
                'name' => 'EI_INVOICE_SUFFIX',
                'class' => 'fixed-width-sm',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('Invoice number length'),
                'name' => 'EI_INVOICE_LENGTH',
                'class' => 'fixed-width-sm',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('Next invoice number'),
                'name' => 'EI_INVOICE_NUMBER',
                'class' => 'fixed-width-sm',
            ),
            array(
                'type' => $switch,
                'label' => $this->l('Reset credit note number each year'),
                'name' => 'EI_SLIP_RESET',
                'class' => 't',
                'is_bool' => true,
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
                'type' => $switch,
                'label' => $this->l('Use Year in credit note number'),
                'name' => 'EI_SLIP_USE_YEAR',
                'desc' => $this->l('The credit note number will be preceded by the year (Ex. 1/2019)'),
                'class' => 't',
                'is_bool' => true,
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
                'type' => 'select',
                'label' => $this->l('Credit note year separator'),
                'name' => 'EI_SLIP_SEPARATOR',
                'options' => array(
                    'query' => array(
                        array('id' => '/', 'name' => '/'),
                        array('id' => '-', 'name' => '-'),
                        array('id' => '#', 'name' => '#'),
                    ),
                    'id' => 'id',
                    'name' => 'name',
                ),
                'class' => 'width-xs',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('Credit note prefix'),
                'name' => 'EI_SLIP_PREFIX',
                'class' => 'fixed-width-sm',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('Credit note suffix'),
                'name' => 'EI_SLIP_SUFFIX',
                'class' => 'fixed-width-sm',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('Credit note number length'),
                'name' => 'EI_SLIP_LENGTH',
                'class' => 'fixed-width-sm',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('Next credit note number'),
                'name' => 'EI_SLIP_NUMBER',
                'class' => 'fixed-width-sm',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('Dummy private pec'),
                'name' => 'EI_DUMMY_PEC',
                'class' => 'fixed-width-xl',
                'hint' => $this->l('Set the dummy pec address for private customers that has registered without insert any pec address. Leave blank to disable.'),
            ),
            array(
                'type' => 'select',
                'label' => $this->l('Additional note position'),
                'name' => 'EI_ADDITIONAL_NOTE_TYPE',
                'options' => array(
                    'query' => array(
                        array('id' => 0, 'name' => 'Additional lines'),
                        array('id' => 1, 'name' => 'Causal'),
                    ),
                    'id' => 'id',
                    'name' => 'name',
                ),
                'class' => 'width-l',
            ),
            array(
                'type' => $switch,
                'label' => $this->l('Attach PDF invoice to XML'),
                'name' => 'EI_ATTACH_PDF_INVOICE',
                'class' => 't',
                'is_bool' => true,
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
                'type' => $switch,
                'label' => $this->l('Make invoice only for company'),
                'name' => 'EI_ONLY_COMPANY',
                'hint' => $this->l('If yes, the invoice will be generated only if the customer have a valid vat number'),
                'class' => 't',
                'is_bool' => true,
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
                'type' => $switch,
                'label' => $this->l('Check for valid dni'),
                'name' => 'EI_VERIFY_DNI',
                'hint' => $this->l('If yes, the first 6 chars of dni will be verified (only for Italian private customers)'),
                'class' => 't',
                'is_bool' => true,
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
                'type' => $switch,
                'label' => $this->l('Make invoice to private Italian customer without DNI'),
                'name' => 'EI_PRIVATE_UNKNOW_DNI',
                'hint' => $this->l('If yes, the invoice will be generated also if the Italian customer do not have DNI'),
                'class' => 't',
                'is_bool' => true,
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
                'type' => $switch,
                'label' => $this->l('Make a new DNI for not Italian customer'),
                'name' => 'EI_PRIVATE_DNI_FAKE',
                'hint' => $this->l('If yes, a fake dni will be generated if the not Italian customer do not insert any pec, sdi code or real dni'),
                'class' => 't',
                'is_bool' => true,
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
        );

        if (!(int)Configuration::get('PS_TAX', null, null, $id_shop) &&
            !(int)Configuration::get('PS_INVOICE_TAXES_BREAKDOWN', null, null, $id_shop)) {
            $pstaxes = TaxRulesGroup::getTaxRulesGroups(true);
            $taxes = array();
            foreach ($pstaxes as $tax) {
                $taxes[] = array('id' => $tax['id_tax_rules_group'], 'name' => $tax['name']);
            }

            $extra_form7 = array(
                array(
                    'type' => 'select',
                    'label' => $this->l('Tax breakdown'),
                    'name' => 'EI_TAX_BREAKDOWN',
                    'options' => array(
                        'query' => $taxes,
                        'id' => 'id',
                        'name' => 'name',
                        'default' => array(
                            'value' => '',
                            'label' => $this->l('-- Select --')
                        )
                    ),
                ),
            );
        } else {
            $extra_form7 = array();
        }

        $extra_form8 = array(
            array(
                'type' => $switch,
                'label' => $this->l('Tax as service'),
                'name' => 'EI_TAX_AS_SERVICE',
                'desc' => $this->l('Apply the tax as service except for Italian customers'),
                'class' => 't',
                'is_bool' => true,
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
                'type' => 'select',
                'label' => $this->l('Tax as service exemption nature'),
                'name' => 'EI_TAX_AS_SERVICE_EXEMPTION_NATURE',
                'options' => array(
                    'query' => $tax_nature,
                    'id' => 'id',
                    'name' => 'name',
                    'default' => array(
                        'value' => '',
                        'label' => $this->l('-- Select --')
                    )
                ),
            ),
            array(
                'type' => 'checkbox',
                'label' => $this->l('Apply tax as service zones'),
                'name' => 'EI_TAX_AS_SERVICE_ZONES',
                'hint' => $this->l('Set the zones to apply the tax as service rule'),
                'values' => array(
                    'query' => $zones,
                    'id' => 'id',
                    'name' => 'name',
                    'value' => '1'
                )
            )
        );

        $extra_form = array_merge($extra_form1, $extra_form3, $extra_form4, $extra_form5, $extra_form6, $extra_form7, $extra_form8);

        $fields_form = array(
            'form' => array(
                'tinymce' => true,
                'input' => $extra_form,
                'submit' => array(
                    'name' => 'submitEI',
                    'title' => $this->l('Save'),
                    'class' => 'button btn btn-default pull-right'
                )
            )
        );

        $helper = new HelperForm();
        $helper->table = $this->table;
        $helper->show_toolbar = false;
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->identifier = $this->identifier;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->languages = $languages;
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $helper->title = $this->displayName;
        //$helper->submit_action = 'submitEI';
        $helper->tpl_vars = array(
            'currencies' => Currency::getCurrencies(),
            'fields_value' => $this->getConfigFieldsValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );
        $helper->override_folder = '/';

        return $helper->generateForm(array(
            $fields_form
        ));
    }

    private function tabSettings()
    {
        $languages = Language::getLanguages(false);
        foreach ($languages as $k => $language) {
            $languages[$k]['is_default'] = (int)$language['id_lang'] == (int)Configuration::get('PS_LANG_DEFAULT');
        }

        $switch = 'radio';
        if (version_compare(_PS_VERSION_, '1.6', '>=') === true) {
            $switch = 'switch';
        }

        $polling_time = array(
            array('id' => '300', 'name' => $this->l('5 Minutes')),
            array('id' => '600', 'name' => $this->l('10 Minutes')),
            array('id' => '900', 'name' => $this->l('15 Minutes')),
            array('id' => '1800', 'name' => $this->l('30 Minutes')),
            array('id' => '2700', 'name' => $this->l('45 Minutes')),
            array('id' => '3600', 'name' => $this->l('1 Hour')),
            array('id' => '7200', 'name' => $this->l('2 Hours')),
            array('id' => '21600', 'name' => $this->l('6 Hours')),
            array('id' => '43200', 'name' => $this->l('12 Hours')),
        );

        $security = array(
            array('id' => 'none', 'name' => $this->l('None')),
            array('id' => 'ssl', 'name' => $this->l('SSL')),
            array('id' => 'ssl-nvc', 'name' => $this->l('SSL (no validate cert)')),
            array('id' => 'ssl-tls', 'name' => $this->l('SSL/TLS')),
            array('id' => 'ssl-tls-nvc', 'name' => $this->l('SSL/TLS (no validate cert)')),
        );

        $folder = _PS_MODULE_DIR_.'einvoice/logs/';
        $files = array_diff(scandir($folder), array('..', '.', 'index.php'));
        $log_files = array();
        foreach ($files as $file) {
            $_file = pathinfo($file, PATHINFO_FILENAME);
            $_file = explode('-', $_file);
            if (isset($_file)) {
                $date = DateTime::createFromFormat('Ymd', is_numeric($_file[1]) ? $_file[1] : $_file[2]);
                $log_files[] = array('id' => $file, 'name' => (string)$date->format('Y-m-d').(is_numeric($_file[1]) ? '' : ' WS'));
            }
        }

        $fields_form = array(
            'form' => array(
                'tinymce' => true,
                'legend' => array(
                    'title' => (version_compare(_PS_VERSION_, '1.6', '<') ? "<i class='fa fa-cogs'></i> " : '').$this->l('Settings'),
                    'icon' => 'icon-cogs',
                ),
                'input' => array(
                    array(
                        'type' => $switch,
                        'label' => $this->l('Auto make invoice'),
                        'name' => 'EI_AUTO_INVOICE',
                        'class' => 't',
                        'is_bool' => true,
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
                        'type' => $switch,
                        'label' => $this->l('Auto send invoice'),
                        'name' => 'EI_AUTO_SEND_INVOICE',
                        'class' => 't',
                        'is_bool' => true,
                        'desc' => $this->l('If this option is enable, the module will try to send the invoice only if is valid.'),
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
                        'type' => $switch,
                        'label' => $this->l('Customer Type selector'),
                        'name' => 'EI_CUSTOMER_TYPE',
                        'class' => 't',
                        'is_bool' => true,
                        'desc' => $this->l('This options enable the selector for the customer type. Work only with default theme.'),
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
                        'type' => $switch,
                        'label' => $this->l('SDI field required'),
                        'name' => 'EI_SDI_REQUIRED',
                        'class' => 't',
                        'is_bool' => true,
                        'desc' => $this->l('This options set the SDI field mandatory only for Italian customer.'),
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
                        'type' => $switch,
                        'label' => $this->l('PEC field required'),
                        'name' => 'EI_PEC_REQUIRED',
                        'class' => 't',
                        'is_bool' => true,
                        'desc' => $this->l('This options set the PEC field mandatory only for Italian customer.'),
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
                        'type' => $switch,
                        'label' => $this->l('Checkout alert'),
                        'name' => 'EI_CHECKOUT_ALERT',
                        'class' => 't',
                        'is_bool' => true,
                        'desc' => $this->l('Show an alert panel in checkout page if the customer not have insert the SDI / PEC data.'),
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
                        'type' => 'select',
                        'label' => $this->l('Alert block position'),
                        'name' => 'EI_CHECKOUT_HOOK',
                        'options' => array(
                            'query' => array(
                                array('id' => 'top', 'name' => $this->l('Top')),
                                array('id' => 'left', 'name' => $this->l('Left column')),
                                array('id' => 'right', 'name' => $this->l('Right column')),
                                array('id' => 'checkout_summary_top', 'name' => $this->l('Checkout Summary Top')),
                                array('id' => 'shopping_cart', 'name' => $this->l('Shopping Cart')),
                                array('id' => 'shopping_cart_extra', 'name' => $this->l('Shopping Cart Extra')),
                            ),
                            'id' => 'id',
                            'name' => 'name',
                        ),
                    ),
                    array(
                        'type' => 'textarea',
                        'label' => $this->l('Checkout information'),
                        'name' => 'EI_CHECKOUT_TEXT',
                        'lang' => true,
                        'autoload_rte' => false,
                        'cols' => 60,
                        'rows' => 8,
                        'desc' => $this->l('Message appear in checkout page to inform the customer about the electronic invoice.')
                    ),
                    array(
                        'type' => 'textarea',
                        'label' => $this->l('Invoice legal text'),
                        'name' => 'EI_INVOICE_LEGAL_FREE_TEXT',
                        'lang' => true,
                        'autoload_rte' => false,
                        'cols' => 60,
                        'rows' => 8,
                    ),
                    array(
                        'type' => $switch,
                        'label' => $this->l('Invoice button in table'),
                        'name' => 'EI_INVOICE_BUTTON_TABLE',
                        'class' => 't',
                        'is_bool' => true,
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
                        'type' => $switch,
                        'label' => $this->l('Auto check email'),
                        'name' => 'EI_AUTO_CHECK_EMAIL',
                        'class' => 't',
                        'is_bool' => true,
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
                        'type' => 'select',
                        'label' => $this->l('Check polling time'),
                        'name' => 'EI_POLLING_TIME',
                        'options' => array(
                            'query' => $polling_time,
                            'id' => 'id',
                            'name' => 'name',
                        ),
                    ),
                    array(
                        'type' => $switch,
                        'label' => $this->l('Delete notification from PEC mailbox'),
                        'name' => 'EI_PEC_CLEAR_MAILBOX',
                        'class' => 't',
                        'is_bool' => true,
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
                        'label' => $this->l('PEC Address'),
                        'name' => 'EI_PEC_ADDRESS',
                        'class' => 'fixed-width-xxl',
                        'placeholder' => $this->l('my_pec@domain.com'),
                    ),
                    array(
                        'type' => 'select',
                        'label' => $this->l('Protocol'),
                        'name' => 'EI_PEC_PROTOCOL',
                        'options' => array(
                            'query' => array(
                                array('id' => 'pop3', 'name' => $this->l('POP3')),
                                array('id' => 'imap', 'name' => $this->l('IMAP'))
                            ),
                            'id' => 'id',
                            'name' => 'name',
                        ),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Inbound host'),
                        'name' => 'EI_PEC_HOST',
                        'class' => 'fixed-width-xxl',
                        'placeholder' => $this->l('mail.myhost.com'),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Inbound port'),
                        'name' => 'EI_PEC_PORT',
                        'class' => 'fixed-width-sm',
                    ),
                    /*
                    array(
                        'type' => $switch,
                        'label' => $this->l('Use external SMTP'),
                        'name' => 'EI_PEC_USE_SMTP',
                        'class' => 't',
                        'is_bool' => true,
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
                    */
                    array(
                        'type' => 'text',
                        'label' => $this->l('Outbound host'),
                        'name' => 'EI_PEC_SMTP_HOST',
                        'class' => 'fixed-width-xxl',
                        'placeholder' => $this->l('mail.myhost.com'),
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Outbound port'),
                        'name' => 'EI_PEC_SMTP_PORT',
                        'class' => 'fixed-width-sm',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Username'),
                        'name' => 'EI_PEC_AUTH_USERNAME',
                        'class' => 'fixed-width-xxl',
                    ),
                    array(
                        'type' => 'password',
                        'label' => $this->l('Password'),
                        'name' => 'EI_PEC_AUTH_PASSWORD',
                        'class' => 'fixed-width-xxl',
                    ),
                    array(
                        'type' => 'text',
                        'label' => $this->l('Inbox folder'),
                        'name' => 'EI_PEC_INBOXFOLDER',
                        'class' => 'fixed-width-xl',
                        'placeholder' => 'INBOX',
                        'desc' => $this->l('Default value is INBOX, change it only if you have move the pec notifications under a different inbox folder')
                    ),
                    array(
                        'type' => 'select',
                        'label' => $this->l('Security'),
                        'name' => 'EI_PEC_AUTH_SECURITY',
                        'options' => array(
                            'query' => $security,
                            'id' => 'id',
                            'name' => 'name',
                        ),
                    ),
                    array(
                        'type' => $switch,
                        'label' => $this->l('Enable logs'),
                        'name' => 'EI_MAIL_LOGS',
                        'class' => 't',
                        'is_bool' => true,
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
                        'type' => 'logs',
                        'label' => $this->l('Logs'),
                        'name' => 'EI_LOGS',
                        'options' => array(
                            'query' => $log_files,
                            'id' => 'id',
                            'name' => 'name',
                        ),
                    ),
                    array(
                        'type' => 'button',
                        'text' => $this->l('Test parameters'),
                        'name' => 'EI_PEC_TEST',
                        'icon' => 'icon-test'
                    ),
                ),
                'submit' => array(
                    'name' => 'submitEISetting',
                    'title' => $this->l('Save'),
                    'class' => 'button btn btn-default pull-right'
                )
            )
        );

        $helper = new HelperForm();
        $helper->table = $this->table;
        $helper->show_toolbar = false;
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->identifier = $this->identifier;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->languages = $languages;
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false).'&configure='.$this->name.'&tab_module='.$this->tab.'&module_name='.$this->name;
        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $helper->title = $this->displayName;
        //$helper->submit_action = 'submitEISetting';
        $helper->tpl_vars = array(
            'currencies' => Currency::getCurrencies(),
            'fields_value' => $this->getConfigFieldsValues(),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );
        $helper->override_folder = '/';

        return $helper->generateForm(array(
            $fields_form
        ));
    }

    public function getConfigFieldsValues()
    {
        $id_shop = (int)$this->context->shop->id;
        $languages = Language::getLanguages(false);

        $numbers = EIClass::getNumbers((int)date('Y', time()), (int)$id_shop);
        $invoice_number = (int)$numbers['invoice'];
        $slip_number = (int)$numbers['slip'];

        $fields_values = array(
            'EI_API_USERNAME' => Tools::getValue('EI_API_USERNAME', Configuration::get('EI_API_USERNAME', null, null, $id_shop)),
            'EI_API_PASSWORD' => Tools::getValue('EI_API_PASSWORD', Configuration::get('EI_API_PASSWORD', null, null, $id_shop)),
            'EI_SDI_PEC' => Tools::getValue('EI_SDI_PEC', Configuration::get('EI_SDI_PEC', null, null, $id_shop)),
            'EI_TAXABLE_ENTITY' => Tools::getValue('EI_TAXABLE_ENTITY', Configuration::get('EI_TAXABLE_ENTITY', null, null, $id_shop)),
            'EI_TAX_REGIME' => Tools::getValue('EI_TAX_REGIME', Configuration::get('EI_TAX_REGIME', null, null, $id_shop)),
            'EI_INDIVIDUAL_FIRSTNAME' => Tools::getValue('EI_INDIVIDUAL_FIRSTNAME', Configuration::get('EI_INDIVIDUAL_FIRSTNAME', null, null, $id_shop)),
            'EI_INDIVIDUAL_LASTNAME' => Tools::getValue('EI_INDIVIDUAL_LASTNAME', Configuration::get('EI_INDIVIDUAL_LASTNAME', null, null, $id_shop)),
            'EI_LEGAL_COMPANY' => Tools::getValue('EI_LEGAL_COMPANY', Configuration::get('EI_LEGAL_COMPANY', null, null, $id_shop)),
            'EI_DNI' => Tools::getValue('EI_DNI', Configuration::get('EI_DNI', null, null, $id_shop)),
            'EI_VAT_NUMBER' => Tools::getValue('EI_VAT_NUMBER', Configuration::get('EI_VAT_NUMBER', null, null, $id_shop)),
            'EI_REA_OFFICE' => Tools::getValue('EI_REA_OFFICE', Configuration::get('EI_REA_OFFICE', null, null, $id_shop)),
            'EI_REA_NUMBER' => Tools::getValue('EI_REA_NUMBER', Configuration::get('EI_REA_NUMBER', null, null, $id_shop)),
            'EI_REA_SHARE_CAPITAL' => Tools::getValue('EI_REA_SHARE_CAPITAL', Configuration::get('EI_REA_SHARE_CAPITAL', null, null, $id_shop)),
            'EI_REA_SOLE_SHAREHOLDER' => Tools::getValue('EI_REA_SOLE_SHAREHOLDER', Configuration::get('EI_REA_SOLE_SHAREHOLDER', null, null, $id_shop)),
            'EI_REA_LIQUIDATION' => Tools::getValue('EI_REA_LIQUIDATION', Configuration::get('EI_REA_LIQUIDATION', null, null, $id_shop)),
            'EI_SHOP_ADDR' => Tools::getValue('EI_SHOP_ADDR', Configuration::get('EI_SHOP_ADDR', null, null, $id_shop)),
            'EI_SHOP_ZIPCODE' => Tools::getValue('EI_SHOP_ZIPCODE', Configuration::get('EI_SHOP_ZIPCODE', null, null, $id_shop)),
            'EI_SHOP_CITY' => Tools::getValue('EI_SHOP_CITY', Configuration::get('EI_SHOP_CITY', null, null, $id_shop)),
            'EI_SHOP_COUNTRY_ID' => Tools::getValue('EI_SHOP_COUNTRY_ID', Configuration::get('EI_SHOP_COUNTRY_ID', null, null, $id_shop)),
            'EI_SHOP_STATE_ID' => Tools::getValue('EI_SHOP_STATE_ID', Configuration::get('EI_SHOP_STATE_ID', null, null, $id_shop)),
            'EI_CONTACT_PHONE' => Tools::getValue('EI_CONTACT_PHONE', Configuration::get('EI_CONTACT_PHONE', null, null, $id_shop)),
            'EI_CONTACT_FAX' => Tools::getValue('EI_CONTACT_FAX', Configuration::get('EI_CONTACT_FAX', null, null, $id_shop)),
            'EI_CONTACT_EMAIL' => Tools::getValue('EI_CONTACT_EMAIL', Configuration::get('EI_CONTACT_EMAIL', null, null, $id_shop)),
            'EI_ADMINISTRATIVE_REFERENCE' => Tools::getValue('EI_ADMINISTRATIVE_REFERENCE', Configuration::get('EI_ADMINISTRATIVE_REFERENCE', null, null, $id_shop)),
            'EI_FISCAL_AGENT' => Tools::getValue('EI_FISCAL_AGENT', Configuration::get('EI_FISCAL_AGENT', null, null, $id_shop)),
            'EI_AGENT_COMPANY' => Tools::getValue('EI_AGENT_COMPANY', Configuration::get('EI_AGENT_COMPANY', null, null, $id_shop)),
            'EI_AGENT_DNI' => Tools::getValue('EI_AGENT_DNI', Configuration::get('EI_AGENT_DNI', null, null, $id_shop)),
            'EI_AGENT_VAT_NUMBER' => Tools::getValue('EI_AGENT_VAT_NUMBER', Configuration::get('EI_AGENT_VAT_NUMBER', null, null, $id_shop)),
            'EI_AGENT_FIRSTNAME' => Tools::getValue('EI_AGENT_FIRSTNAME', Configuration::get('EI_AGENT_FIRSTNAME', null, null, $id_shop)),
            'EI_AGENT_LASTNAME' => Tools::getValue('EI_AGENT_LASTNAME', Configuration::get('EI_AGENT_LASTNAME', null, null, $id_shop)),
            'EI_INTERMEDIATE_THIRD_PARTY' => Tools::getValue('EI_INTERMEDIATE_THIRD_PARTY', Configuration::get('EI_INTERMEDIATE_THIRD_PARTY', null, null, $id_shop)),
            'EI_INTERMEDIATE_COMPANY' => Tools::getValue('EI_INTERMEDIATE_COMPANY', Configuration::get('EI_INTERMEDIATE_COMPANY', null, null, $id_shop)),
            'EI_INTERMEDIATE_DNI' => Tools::getValue('EI_INTERMEDIATE_DNI', Configuration::get('EI_INTERMEDIATE_DNI', null, null, $id_shop)),
            'EI_INTERMEDIATE_VAT_NUMBER' => Tools::getValue('EI_INTERMEDIATE_VAT_NUMBER', Configuration::get('EI_INTERMEDIATE_VAT_NUMBER', null, null, $id_shop)),
            'EI_INTERMEDIATE_FIRSTNAME' => Tools::getValue('EI_INTERMEDIATE_FIRSTNAME', Configuration::get('EI_INTERMEDIATE_FIRSTNAME', null, null, $id_shop)),
            'EI_INTERMEDIATE_LASTNAME' => Tools::getValue('EI_INTERMEDIATE_LASTNAME', Configuration::get('EI_INTERMEDIATE_LASTNAME', null, null, $id_shop)),
            'EI_INVOICE_PAYMENT_BLOCK' => Tools::getValue('EI_INVOICE_PAYMENT_BLOCK', Configuration::get('EI_INVOICE_PAYMENT_BLOCK', null, null, $id_shop)),
            'EI_BENEFICIARY' => Tools::getValue('EI_BENEFICIARY', Configuration::get('EI_BENEFICIARY', null, null, $id_shop)),
            'EI_IBAN' => Tools::getValue('EI_IBAN', Configuration::get('EI_IBAN', null, null, $id_shop)),
            'EI_DEFAULT_PAYMENT_METHOD' => Tools::getValue('EI_DEFAULT_PAYMENT_METHOD', Configuration::get('EI_DEFAULT_PAYMENT_METHOD', null, null, $id_shop)),
            'EI_DOCUMENT_REFERENCE' => Tools::getValue('EI_DOCUMENT_REFERENCE', Configuration::get('EI_DOCUMENT_REFERENCE', null, null, $id_shop)),
            'EI_PRODUCT_CODTYPE' => Tools::getValue('EI_PRODUCT_CODTYPE', Configuration::get('EI_PRODUCT_CODTYPE', null, null, $id_shop)),
            'EI_EXEMPTION_NATURE' => Tools::getValue('EI_EXEMPTION_NATURE', Configuration::get('EI_EXEMPTION_NATURE', null, null, $id_shop)),
            'EI_EXEMPTION_NATURE_NO_IT' => Tools::getValue('EI_EXEMPTION_NATURE_NO_IT', Configuration::get('EI_EXEMPTION_NATURE_NO_IT', null, null, $id_shop)),
            'EI_EXEMPTION_TAX_VALUE' => Tools::getValue('EI_EXEMPTION_TAX_VALUE', Configuration::get('EI_EXEMPTION_TAX_VALUE', null, null, $id_shop)),
            'EI_REMOVE_SPECIAL_CHARS' =>  Tools::getValue('EI_REMOVE_SPECIAL_CHARS', Configuration::get('EI_REMOVE_SPECIAL_CHARS', null, null, $id_shop)),
            'EI_INVOICE_TOTAL_DOCUMENT' => Tools::getValue('EI_INVOICE_TOTAL_DOCUMENT', Configuration::get('EI_INVOICE_TOTAL_DOCUMENT', null, null, $id_shop)),
            //'EI_INVOICE_GENERAL_DISCOUNT' => Tools::getValue('EI_INVOICE_GENERAL_DISCOUNT', Configuration::get('EI_INVOICE_GENERAL_DISCOUNT', null, null, $id_shop)),
            'EI_INVOICE_GENERAL_DISCOUNT_INLINE' => Tools::getValue('EI_INVOICE_GENERAL_DISCOUNT_INLINE', Configuration::get('EI_INVOICE_GENERAL_DISCOUNT_INLINE', null, null, $id_shop)),
            'EI_AUTO_INVOICE' => Tools::getValue('EI_AUTO_INVOICE', Configuration::get('EI_AUTO_INVOICE', null, null, $id_shop)),
            'EI_AUTO_SEND_INVOICE' => Tools::getValue('EI_AUTO_SEND_INVOICE', Configuration::get('EI_AUTO_SEND_INVOICE', null, null, $id_shop)),
            'EI_INVOICE_PS_FORMAT' => Tools::getValue('EI_INVOICE_PS_FORMAT', Configuration::get('EI_INVOICE_PS_FORMAT', null, null, $id_shop)),
            'EI_INVOICE_USE_ID' => Tools::getValue('EI_INVOICE_USE_ID', Configuration::get('EI_INVOICE_USE_ID', null, null, $id_shop)),
            'EI_INVOICE_RESET' => Tools::getValue('EI_INVOICE_RESET', Configuration::get('EI_INVOICE_RESET', null, null, $id_shop)),
            'EI_INVOICE_USE_YEAR' => Tools::getValue('EI_INVOICE_USE_YEAR', Configuration::get('EI_INVOICE_USE_YEAR', null, null, $id_shop)),
            'EI_INVOICE_SEPARATOR' => Tools::getValue('EI_INVOICE_SEPARATOR', Configuration::get('EI_INVOICE_SEPARATOR', null, null, $id_shop)),
            'EI_INVOICE_PREFIX' => Tools::getValue('EI_INVOICE_PREFIX', Configuration::get('EI_INVOICE_PREFIX', null, null, $id_shop)),
            'EI_INVOICE_SUFFIX' => Tools::getValue('EI_INVOICE_SUFFIX', Configuration::get('EI_INVOICE_SUFFIX', null, null, $id_shop)),
            //'EI_INVOICE_NUMBER' => Tools::getValue('EI_INVOICE_NUMBER', Configuration::get('EI_INVOICE_NUMBER', null, null, $id_shop)),
            'EI_INVOICE_NUMBER' => Tools::getValue('EI_INVOICE_NUMBER', (int)$invoice_number),
            'EI_INVOICE_LENGTH' => Tools::getValue('EI_INVOICE_LENGTH', Configuration::get('EI_INVOICE_LENGTH', null, null, $id_shop)),
            'EI_SLIP_RESET' => Tools::getValue('EI_SLIP_RESET', Configuration::get('EI_SLIP_RESET', null, null, $id_shop)),
            'EI_SLIP_USE_YEAR' => Tools::getValue('EI_SLIP_USE_YEAR', Configuration::get('EI_SLIP_USE_YEAR', null, null, $id_shop)),
            'EI_SLIP_SEPARATOR' => Tools::getValue('EI_SLIP_SEPARATOR', Configuration::get('EI_SLIP_SEPARATOR', null, null, $id_shop)),
            'EI_SLIP_PREFIX' => Tools::getValue('EI_SLIP_PREFIX', Configuration::get('EI_SLIP_PREFIX', null, null, $id_shop)),
            'EI_SLIP_SUFFIX' => Tools::getValue('EI_SLIP_SUFFIX', Configuration::get('EI_SLIP_SUFFIX', null, null, $id_shop)),
            //'EI_SLIP_NUMBER' => Tools::getValue('EI_SLIP_NUMBER', Configuration::get('EI_SLIP_NUMBER', null, null, $id_shop)),
            'EI_SLIP_NUMBER' => Tools::getValue('EI_SLIP_NUMBER', (int)$slip_number),
            'EI_SLIP_LENGTH' => Tools::getValue('EI_SLIP_LENGTH', Configuration::get('EI_SLIP_LENGTH', null, null, $id_shop)),
            'EI_DUMMY_PEC' => Tools::getValue('EI_DUMMY_PEC', Configuration::get('EI_DUMMY_PEC', null, null, $id_shop)),
            'EI_ADDITIONAL_NOTE_TYPE' => Tools::getValue('EI_ADDITIONAL_NOTE_TYPE', Configuration::get('EI_ADDITIONAL_NOTE_TYPE', null, null, $id_shop)),
            'EI_ATTACH_PDF_INVOICE' => Tools::getValue('EI_ATTACH_PDF_INVOICE', Configuration::get('EI_ATTACH_PDF_INVOICE', null, null, $id_shop)),
            'EI_VERIFY_DNI' => Tools::getValue('EI_VERIFY_DNI', Configuration::get('EI_VERIFY_DNI', null, null, $id_shop)),
            'EI_ONLY_COMPANY' => Tools::getValue('EI_ONLY_COMPANY', Configuration::get('EI_ONLY_COMPANY', null, null, $id_shop)),
            'EI_PRIVATE_UNKNOW_DNI' => Tools::getValue('EI_PRIVATE_UNKNOW_DNI', Configuration::get('EI_PRIVATE_UNKNOW_DNI', null, null, $id_shop)),
            'EI_PRIVATE_DNI_FAKE' => Tools::getValue('EI_PRIVATE_DNI_FAKE', Configuration::get('EI_PRIVATE_DNI_FAKE', null, null, $id_shop)),
            'EI_TAX_BREAKDOWN' => Tools::getValue('EI_TAX_BREAKDOWN', Configuration::get('EI_TAX_BREAKDOWN', null, null, $id_shop)),
            'EI_TAX_AS_SERVICE' => Tools::getValue('EI_TAX_AS_SERVICE', Configuration::get('EI_TAX_AS_SERVICE', null, null, $id_shop)),
            'EI_TAX_AS_SERVICE_EXEMPTION_NATURE' => Tools::getValue('EI_TAX_AS_SERVICE_EXEMPTION_NATURE', Configuration::get('EI_TAX_AS_SERVICE_EXEMPTION_NATURE', null, null, $id_shop)),
            'EI_CUSTOMER_TYPE' => Tools::getValue('EI_CUSTOMER_TYPE', Configuration::get('EI_CUSTOMER_TYPE', null, null, $id_shop)),
            'EI_SDI_REQUIRED' => Tools::getValue('EI_SDI_REQUIRED', Configuration::get('EI_SDI_REQUIRED', null, null, $id_shop)),
            'EI_PEC_REQUIRED' => Tools::getValue('EI_PEC_REQUIRED', Configuration::get('EI_PEC_REQUIRED', null, null, $id_shop)),
            'EI_CHECKOUT_ALERT' => Tools::getValue('EI_CHECKOUT_ALERT', Configuration::get('EI_CHECKOUT_ALERT', null, null, $id_shop)),
            'EI_CHECKOUT_HOOK' => Tools::getValue('EI_CHECKOUT_HOOK', Configuration::get('EI_CHECKOUT_HOOK', null, null, $id_shop)),
            'EI_INVOICE_BUTTON_TABLE' => Tools::getValue('EI_INVOICE_BUTTON_TABLE', Configuration::get('EI_INVOICE_BUTTON_TABLE', null, null, $id_shop)),
            'EI_AUTO_CHECK_EMAIL' => Tools::getValue('EI_AUTO_CHECK_EMAIL', Configuration::get('EI_AUTO_CHECK_EMAIL', null, null, $id_shop)),
            'EI_POLLING_TIME' => Tools::getValue('EI_POLLING_TIME', Configuration::get('EI_POLLING_TIME', null, null, $id_shop)),
            'EI_PEC_CLEAR_MAILBOX' => Tools::getValue('EI_PEC_CLEAR_MAILBOX', Configuration::get('EI_PEC_CLEAR_MAILBOX', null, null, $id_shop)),
            'EI_PEC_ADDRESS' => Tools::getValue('EI_PEC_ADDRESS', Configuration::get('EI_PEC_ADDRESS', null, null, $id_shop)),
            'EI_PEC_PROTOCOL' => Tools::getValue('EI_PEC_PROTOCOL', Configuration::get('EI_PEC_PROTOCOL', null, null, $id_shop)),
            'EI_PEC_HOST' => Tools::getValue('EI_PEC_HOST', Configuration::get('EI_PEC_HOST', null, null, $id_shop)),
            'EI_PEC_PORT' => Tools::getValue('EI_PEC_PORT', Configuration::get('EI_PEC_PORT', null, null, $id_shop)),
            //'EI_PEC_USE_SMTP' => Tools::getValue('EI_PEC_USE_SMTP', Configuration::get('EI_PEC_USE_SMTP', null, null, $id_shop)),
            'EI_PEC_SMTP_HOST' => Tools::getValue('EI_PECEI_PEC_SMTP_HOST_HOST', Configuration::get('EI_PEC_SMTP_HOST', null, null, $id_shop)),
            'EI_PEC_SMTP_PORT' => Tools::getValue('EI_PEC_SMTP_PORT', Configuration::get('EI_PEC_SMTP_PORT', null, null, $id_shop)),
            'EI_PEC_AUTH_USERNAME' => Tools::getValue('EI_PEC_AUTH_USERNAME', Configuration::get('EI_PEC_AUTH_USERNAME', null, null, $id_shop)),
            'EI_PEC_AUTH_PASSWORD' => Tools::getValue('EI_PEC_AUTH_PASSWORD', urldecode(Configuration::get('EI_PEC_AUTH_PASSWORD', null, null, $id_shop))),
            'EI_PEC_INBOXFOLDER' => Tools::getValue('EI_PEC_INBOXFOLDER', Configuration::get('EI_PEC_INBOXFOLDER', null, null, $id_shop)),
            'EI_PEC_AUTH_SECURITY' => Tools::getValue('EI_PEC_AUTH_SECURITY', Configuration::get('EI_PEC_AUTH_SECURITY', null, null, $id_shop)),
            'EI_MAIL_LOGS' => Tools::getValue('EI_MAIL_LOGS', Configuration::get('EI_MAIL_LOGS', null, null, $id_shop)),
            'EI_LOGS' => array(),
        );

        if ($confs = Configuration::get('EI_TAX_AS_SERVICE_ZONES', null, null, $id_shop)) {
            $confs = explode(',', Configuration::get('EI_TAX_AS_SERVICE_ZONES', null, null, $id_shop));
        } else {
            $confs = array();
        }
        if (count($confs) > 0) {
            foreach ($confs as $conf) {
                $fields_values['EI_TAX_AS_SERVICE_ZONES_'.(int)$conf] = Tools::getValue('EI_TAX_AS_SERVICE_ZONES_'.(int)$conf, true);
            }
        }

        $ps_payment_modules = PaymentModule::getInstalledPaymentModules();
        if (isset($ps_payment_modules) && !empty($ps_payment_modules)) {
            foreach ($ps_payment_modules as $ps_payment_module) {
                $fields_values['EI_PAYMENT_METHODS['.(int)$ps_payment_module['id_module'].']'] = false;
            }
        }

        $payment_modules = Tools::jsonDecode(Configuration::get('EI_PAYMENT_METHODS', null, null, $id_shop));
        if (isset($payment_modules) && !empty($payment_modules)) {
            foreach ($payment_modules as $key => $payment_module) {
                $fields_values['EI_PAYMENT_METHODS['.(int)$key.']'] = Tools::getValue('EI_PAYMENT_METHODS['.(int)$key.']', $payment_module);
            }
        }

        foreach ($languages as $lang) {
            $fields_values['EI_CHECKOUT_TEXT'][$lang['id_lang']] = Tools::getValue('EI_CHECKOUT_TEXT_'.(int)$lang['id_lang'], Configuration::get('EI_CHECKOUT_TEXT', (int)$lang['id_lang'], null, $id_shop));
            $fields_values['EI_INVOICE_LEGAL_FREE_TEXT'][$lang['id_lang']] = Tools::getValue('EI_INVOICE_LEGAL_FREE_TEXT_'.(int)$lang['id_lang'], Configuration::get('EI_INVOICE_LEGAL_FREE_TEXT', (int)$lang['id_lang'], null, $id_shop));
        }
        return $fields_values;
    }

    public function cronTask()
    {
        $id_shop = (int)$this->context->shop->id;

        $send_invoice = 0;
        $check_mail = 0;
        $current_time = (int)time();

//        if ((int)Configuration::get('EI_AUTO_SEND_INVOICE', null, null, $id_shop) == 1) {
//            if ((int)$order_status->invoice == 1) {
//                $eiclass = new EIClass();
//                $eiclass = $eiclass->getByIDOrder((int)$id_order, false);
//
//                if (!$eiclass->id) {
//                    $eiclass->makeInvoice($id_order);
//                    $eiclass = $eiclass->getByIDOrder((int)$id_order, false);
//                }
//                if ($auto_send_invoice) {
//                    if ((string)$eiclass->status == 'READY' && (string)$eiclass->type == 'FPR12' && in_array((string)$eiclass->document_type, array('TD01', 'TD24', 'TD25')) && (empty($eiclass->date_sent) || $eiclass->date_sent == '0000-00-00 00:00:00')) {
//                        if ($logs) {
//                            $this->writeLog('-----------------------');
//                            $this->writeLog('START Auto Send Invoice for order ID '.(int)$id_order);
//                        }
//                        $this->sendMail((int)$id_order, (string)$eiclass->document_type);
//                    }
//                }
//                unset($eiclass);
//            }
//        }

        if ((int)Configuration::get('EI_AUTO_CHECK_EMAIL', null, null, $id_shop) == 1) {
            $last_polling_time = (int)Configuration::get('EI_LAST_POLLING_TIME', null, null, $id_shop);
            $polling_time = (int)Configuration::get('EI_POLLING_TIME', null, null, $id_shop);

            if ($current_time > ($last_polling_time + $polling_time)) {
                Configuration::updateValue('EI_LAST_POLLING_TIME', $current_time, false, null, $id_shop);
                $check_mail = $this->checkMail();
            }
        }

        if (((int)Configuration::get('EI_CLEAR_LOG', null, null, $id_shop) + 86400) < $current_time) {
            $clear_log = strtotime(date('Y-m-d 00:00:00'));
            Configuration::updateValue('EI_CLEAR_LOG', $clear_log, false, null, $id_shop);
            $this->clearLogs();
        }

        $res = array(
            'success' => true,
            'send_invoice' => $send_invoice,
            'check_mail' => $check_mail
        );

        return $res;
    }

    public function changeDocumentType()
    {
        $id_order = (int)Tools::getValue('id_order');
        $document_type = (string)Tools::getValue('document_type');
        $edit = (int)Tools::getValue('edit');

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        }

        $einvoice = new EIClass();
        $invoice = $einvoice->getByIDOrder((int)$id_order, $is_slip);

        if (!$edit) {
            return array(
                'success' => true,
                'html' => '<div class="form-group">
                <span class="col-sm-3 text-right">'.$this->l('Change document type').':</span>
                <div class="col-sm-9">
                    <select id="ei_document_type" name="ei_document_type" class="form-control">
                        <option value="TD01" '.($invoice->document_type == 'TD01' ? 'selected' : '').'>'.$this->l('TD01 Invoice').'</option>
                        <option value="TD24" '.($invoice->document_type == 'TD24' ? 'selected' : '').'>'.$this->l('TD24 deferred invoice - art. 21, comma 4, lett. a').'</option>
                        <option value="TD25" '.($invoice->document_type == 'TD25' ? 'selected' : '').'>'.$this->l('TD25 deferred invoice - art. 21, comma 4, lett. b').'</option>
                </div>
            </div>');
        } else {
            $new_type = (string)Tools::getValue('new_type');

            if (in_array($invoice->document_type, array('TD01', 'TD24', 'TD25'))) {
                $invoice->document_type = $new_type;
                $invoice->save();

                return array('success' => true, 'text' => $this->l('Document type changed successfully'));
            }
        }
    }

    public function changeInvoiceNumber()
    {
        $id_order = (int)Tools::getValue('id_order');
        $document_type = (string)Tools::getValue('document_type');
        $edit = (int)Tools::getValue('edit');

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        }

        $einvoice = new EIClass();
        $invoice = $einvoice->getByIDOrder((int)$id_order, $is_slip);

        if (!$edit) {
            $current_number = $is_slip ? $invoice->slip_number : $invoice->invoice_number;

            return array(
                'success' => true,
                'html' => '<div class="alert alert-danger ei_alert_invoice_number" style="display:none;">
                <span></span>
            </div>
            <div class="form-group">
                <span class="col-sm-3 text-right">'.$this->l('Change invoice number').':</span>
                <div class="col-sm-9">
                    <input id="ei_number" name="ei_number" type="text" class="form-control text-center fixed-width-md"
                        value="'.(int)$current_number.'">
                </div>
            </div>');
        } else {
            $new_number = (string)Tools::getValue('new_number');

            if (!is_numeric($new_number)) {
                return array('success' => false, 'text' => $this->l('Please insert only numeric values'));
            }

            $exist = (bool)EIClass::existInvoiceNumber((int)$id_order, (int)$invoice->id, (int)$new_number, $invoice->date_add);

            if (!$exist) {
                if (in_array($invoice->document_type, array('TD01', 'TD24', 'TD25'))) {
                    $invoice->invoice_number = $new_number;
                    $invoice->invoice_number_formatted = $einvoice->getInvoiceNumberFormatted($invoice->id_order, $new_number, $invoice->date_add);
                    $invoice->save();

                    return array('success' => true, 'text' => $this->l('Invoice number changed successfully'));
                } elseif ($invoice->document_type == 'TD04') {
                    $invoice->slip_number = $new_number;
                    $invoice->slip_number_formatted = $einvoice->getSlipNumberFormatted($invoice->id_order, $new_number, $invoice->date_add);
                    $invoice->save();

                    return array('success' => true, 'text' => $this->l('Credit note number changed successfully'));
                }
            } else {
                return array('success' => false, 'text' => $this->l('Number already exist'));
            }
        }
    }

    public function changeInvoiceDate()
    {
        $id_order = (int)Tools::getValue('id_order');
        $document_type = (string)Tools::getValue('document_type');
        $edit = (int)Tools::getValue('edit');

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        }

        $einvoice = new EIClass();
        $invoice = $einvoice->getByIDOrder((int)$id_order, $is_slip);

        if (!$edit) {
            $current_date = $is_slip ? $invoice->slip_date : $invoice->invoice_date;
            if (!isset($current_date)) {
                $current_date = (string)$invoice->date_add;
            }
            $current_date = date('d/m/Y H:i:s', strtotime($current_date));

            $this->context->smarty->assign(array(
                'current_date' => $current_date
            ));

            return array(
                'success' => true,
                'html' => $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/hook/date.tpl')
            );
        } else {
            $new_date = (string)Tools::getValue('new_date');

            if (!EIClass::isDateTime($new_date)) {
                return array('success' => false, 'text' => $this->l('Please insert only date values'));
            }

            $new_date = str_replace('/', '-', $new_date);

            if (strtotime($new_date) > time()) {
                return array('success' => false, 'text' => $this->l('Cannot set future date'));
            }

            if (in_array($invoice->document_type, array('TD01', 'TD24', 'TD25'))) {
                $invoice->invoice_date = date('Y-m-d H:i:s', strtotime($new_date));
                $invoice->save();

                return array('success' => true, 'text' => $this->l('Invoice date changed successfully'));
            } elseif ($invoice->document_type == 'TD04') {
                $invoice->slip_date = date('Y-m-d H:i:s', strtotime($new_date));
                $invoice->save();

                return array('success' => true, 'text' => $this->l('Credit note date changed successfully'));
            }
        }
    }

    public function getInvoice()
    {
        $id_order = (int)Tools::getValue('id_order');
        $document_type = (string)Tools::getValue('document_type');
        $download = (int)Tools::getValue('download');
        $is_pdf = (int)Tools::getValue('pdf');

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        } else if (empty($document_type)) {
            $document_type = 'TD01';
        }

//        if ($result) {
//            return array('success' => true, 'filepath' => _MODULE_DIR_.'einvoice/tmp/'.$file, 'filename' => $file);
//        } else {
//            return array('success' => false, 'text' => $this->l('No invoices for this date range'));
//        }

        if ($download) {
            $einvoice = new EIClass();
            $invoice = $einvoice->getByIDOrder((int)$id_order, $is_slip);

            if ($invoice) {
                $order = new Order((int)$id_order);
                $subfolder = (string)date('Y', strtotime($order->date_add));

                if (in_array($document_type, array('TD01', 'TD24', 'TD25'))) {
                    $path = _MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder;
                } else {
                    $path = _MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/credit_note';
                }

                $file = (string)$invoice->filename;

                if ($is_pdf) {
                    $render = $this->showInvoice($id_order, $document_type);

                    $pdf = new PDFGenerator();
                    $pdf->setFontForLang(Context::getContext()->language->iso_code);
                    $pdf->startPageGroup();
                    $pdf->createContent($render);
                    $pdf->writePage();
                    $content = base64_encode($pdf->render($file, false));

                    return array('success' => true, 'content' => $content, 'filename' => $file);
                } else {
                    return array('success' => true, 'filepath' => $path.'/'.$file, 'filename' => $file);
                }
            } else {
                return array('success' => false, 'text' => $this->l('No invoice for this order'));
            }
        }
    }

    public function removeInvoice()
    {
        $id_order = (int)Tools::getValue('id_order');
        $document_type = (string)Tools::getValue('document_type');

        $order = new Order((int)$id_order);
        if (!$order->id) {
            return array('success' => false, 'text' => $this->l('Invalid order'));
        }

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        }

        $eiclass = new EIClass();
        $invoice = $eiclass->getByIDOrder((int)$id_order, $is_slip);
        if (!$invoice->id) {
            if ($is_slip) {
                return array('success' => false, 'text' => $this->l('Invalid credit note id'));
            } else {
                return array('success' => false, 'text' => $this->l('Invalid invoice id'));
            }
        }

        if (empty($invoice->date_sent)) {
            if (EIClass::removeInvoice((int)$invoice->id)) {
                if ($is_slip) {
                    return array('success' => true, 'text' => $this->l('Credit note removed successfully'));
                } else {
                    return array('success' => true, 'text' => $this->l('Invoice removed successfully'));
                }
            } else {
                if ($is_slip) {
                    return array('success' => false, 'text' => $this->l('Error removing the credit note'));
                } else {
                    return array('success' => false, 'text' => $this->l('Error removing the invoice'));
                }
            }
        } else {
            if ($is_slip) {
                return array('success' => false, 'text' => $this->l('Can\'t remove the credit note'));
            } else {
                return array('success' => false, 'text' => $this->l('Can\'t remove the invoice'));
            }
        }
    }

    public function saveadditionalenote()
    {
        $id_order = (int)Tools::getValue('id_order');
        $document_type = (string)Tools::getValue('document_type');
        $additional_note = trim((string)Tools::getValue('additional_note'));

        if (empty($additional_note)) {
            $additional_note = null;
        }

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        }

        $eiclass = new EIClass();
        $invoice = $eiclass->getByIDOrder((int)$id_order, $is_slip);
        if (!$invoice->id) {
            return array('success' => false, 'text' => $this->l('Invalid invoice id'));
        }

        $invoice->note = $additional_note;
        $invoice->save();

        return array(
            'success' => true,
            'text' => $this->l('Note saved successfully'),
        );
    }

    public function regenerateInvoice()
    {
        $id_order = (int)Tools::getValue('id_order');
        $document_type = (string)Tools::getValue('document_type');

        $order = new Order((int)$id_order);
        if (!$order->id) {
            return array('success' => false, 'text' => $this->l('Invalid order'));
        }

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        }

        $eiclass = new EIClass();
        $result = $eiclass->makeInvoice((int)$id_order, $is_slip);

        if (is_string($result)) {
            return array('success' => false, 'text' => $result);
        }

        $invoice = $eiclass->getByIDOrder((int)$id_order, $is_slip);
        if (!$invoice->id) {
            return array('success' => false, 'text' => $this->l('Invalid invoice id'));
        }

        if (!is_object($result)) {
            $invoice->status = 'INVALID';
            $invoice->save();

            return array('success' => false, 'text' => $result);
        } else {
            if ($invoice->type == 'FPA12') {
                $invoice->status = 'TOSIGN';
            } else {
                $invoice->status = 'READY';
            }
        }

    //    $invoice->invoice_date = date('Y-m-d H:i:s', strtotime("now"));
  //$invoice->invoice_date=  $invoice->date_add;
        
        $invoice->save();

        return array(
            'success' => true,
            'text' => ($is_slip ? $this->l('Credit note has been regenerated successfully') : $this->l('Invoice has been regenerated successfully')),
        );
    }

    public function generateCreditNote()
    {
        $id_order = (int)Tools::getValue('id_order');

        $order = new Order((int)$id_order);
        if (!$order->id) {
            return array('success' => false, 'text' => $this->l('Invalid order'));
        }

        $eiclass = new EIClass();
        $result = $eiclass->makeInvoice((int)$id_order, true);

        if (is_string($result)) {
            return array('success' => false, 'text' => $result);
        }

        $invoice = $eiclass->getByIDOrder((int)$id_order, true);
        if (!$invoice->id) {
            return array('success' => false, 'text' => $this->l('Invalid credit note id'));
        }

        $eiclass->setInvoiceStatus((int)$id_order, false, 'REFUND');

        if (!is_object($result)) {
            $invoice->status = 'INVALID';
            $invoice->save();

            return array('success' => false, 'text' => $result);
        } else {
            if ($invoice->type == 'FPA12') {
                $invoice->status = 'TOSIGN';
            } else {
                $invoice->status = 'READY';
            }
        }
        $invoice->save();

        return array('success' => true, 'text' => $this->l('Credit note has been regenerated successfully'));
    }

    public function showInvoice($id_order = null, $document_type = null)
    {
        $id_order = (int)Tools::getValue('id_order');
        $document_type = (string)Tools::getValue('document_type');

        $id_invoice = null;
        if (Tools::getIsset('id_invoice')) {
            $id_invoice = (int)Tools::getValue('id_invoice');
        }

        $order = new Order((int)$id_order);
        if (!$order->id) {
            return array('success' => false, 'text' => $this->l('Invalid order'));
        }

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        }

        $eiclass = new EIClass();
        $data = $eiclass->getInvoiceData($id_order, $is_slip, $id_invoice);
        unset($eiclass);

        if (!is_array($data)) {
            return array('success' => false, 'text' => $data);
        }

        return $data['render'];

        //$this->context->smarty->assign(array(
        //    'data' => $data,
        //));

        //return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/view.tpl');
    }

    public function uploadSignedFile()
    {
        $id_order = (int)Tools::getValue('id_order');
        $document_type = (string)Tools::getValue('document_type');

        if (!isset($_FILES['file']['name'])) {
            return array('success' => false, 'text' => $this->l('Invalid or missing file'));
        }

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        }

        $order = new Order((int)$id_order);
        $invoice = new EIClass();
        $invoice = $invoice->getByIDOrder((int)$id_order, $is_slip);

        if (!$order->id || !$invoice->id) {
            return array('success' => false, 'text' => $this->l('Invalid invoice id'));
        }

        if ($invoice->status != 'TOSIGN') {
            return array('success' => false, 'text' => $this->l('Invalid invoice status'));
        }

        $subfolder = (int)date('Y', strtotime($order->date_add));
        unset($order);

        if (!$is_slip) {
            $path = _PS_ROOT_DIR_.'/modules/einvoice/invoices/'.(string)$subfolder.'/signed/';
        } else {
            $path = _PS_ROOT_DIR_.'/modules/einvoice/invoices/'.(string)$subfolder.'/credit_note/signed/';
        }
        $source = $_FILES['file']['tmp_name'];
        $filename = $_FILES['file']['name'];
        $target = $path.$filename;

        if (strpos((string)$filename, (string)$invoice->filename) === false) {
            return array('success' => false, 'text' => $this->l('The name of the signed file seem to be incorrect'));
        }
        if ($invoice->checkDuplicateSignedFile((string)$filename)) {
            return array('success' => false, 'text' => $this->l('This signed file already exist for another invoice'));
        }

        $xml = Tools::file_get_contents($source);
        if (self::isValidXml($xml, true) == 'NOSIGN') {
            return array('success' => false, 'text' => $this->l('This invoice is not signed. The xml file need to be signed in XAdES-Bes mode.'));
        }
        if (!empty($invoice->filename_signed) && file_exists($path.$invoice->filename_signed)) {
            @unlink($path.$invoice->filename_signed);
        }

        $invoice->filename_signed = (string)$filename;
        $invoice->status = 'READY';
        if (!$invoice->save()) {
            return array('success' => false, 'text' => $this->l('Cannot upload the file'));
        }

        @move_uploaded_file($source, $target);

        $results = array(
            'id_invoice' => (int)$invoice->id,
            'document_type' => (string)$document_type,
            'status' => (string)$invoice->status,
            'status_html' => (string)EIClass::getStatus((string)$invoice->status),
        );
        unset($invoice);

        return array('success' => true, 'result' => $results, 'text' => $this->l('Uploaded successfully'));
    }

    public function getMailResults()
    {
        $id_invoice = (int)Tools::getValue('id_invoice');
        //$document_type = (string)Tools::getValue('document_type');

        $results = EIResults::getMailResults((int)$id_invoice);
        if ($results) {
            foreach ($results as $key => $result) {
                if (isset($result['date_sent']) && $result['date_sent']) {
                    $results[$key]['date_sent'] = (string)Tools::displayDate((string)$result['date_sent'], null, true);
                } else {
                    $results[$key]['date_sent'] = '--';
                }
                if (isset($result['date_receipt']) && $result['date_receipt']) {
                    $results[$key]['date_receipt'] = (string)Tools::displayDate((string)$result['date_receipt'], null, true);
                } else {
                    $results[$key]['date_receipt'] = '--';
                }
                if (isset($result['date_delivery']) && $result['date_delivery']) {
                    $results[$key]['date_delivery'] = (string)Tools::displayDate((string)$result['date_delivery'], null, true);
                } else {
                    $results[$key]['date_delivery'] = '--';
                }
                if (isset($result['recipient']) && !empty($result['recipient'])) {
                    $results[$key]['recipient'] = Tools::jsonDecode($result['recipient']);
                }
                if (isset($result['error_list']) && !empty($result['error_list'])) {
                    $results[$key]['error_list'] = Tools::jsonDecode($result['error_list']);
                }
            }
        }

        $statuses = array(
            //'TOSIGN' => $this->l('To Sign', 'EIClass'),
            //'READY' => $this->l('Ready', 'EIClass'),
            //'SENT' => $this->l('Sent', 'EIClass'),
            'DELIVERY' => $this->l('Delivery', 'EIClass'),
            'REFUND' => $this->l('Refund', 'EIClass'),
            //'ERROR' => $this->l('Error', 'EIClass'),
        );

        $this->context->smarty->assign(array(
            'id_invoice' => (int)$id_invoice,
            'results' => $results,
            'statuses' => $statuses,
            'current_status' => EIClass::getInvoiceStatus($id_invoice)
        ));

        return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/messages.tpl');
    }

    public function getStates()
    {
        $id_country = (int)Tools::getValue('country');

        $states = array();
        if ($id_country) {
            foreach (State::getStatesByIdCountry($id_country) as $state) {
                $states[] = array('id' => (int)$state['id_state'], 'name' => (string)$state['name']);
            }
        }

        return array(
            'success' => true,
            'states' => $states
        );
    }

    public function testMail()
    {
        $pec_address = (string)Tools::getValue('pec_address');
        $pop_host = (string)Tools::getValue('pop_host');
        $pop_port = (int)Tools::getValue('pop_port');
        $smtp_host = (string)Tools::getValue('smtp_host');
        $smtp_port = (int)Tools::getValue('smtp_port');
        $protocol = (string)Tools::getValue('protocol');
        $user = (string)Tools::getValue('user');
        $pass = (string)Tools::getValue('pass');
        $security = (string)Tools::getValue('security');
        $folder = (string)Tools::getValue('folder');

        if (empty($pec_address)) {
            return array('success' => false, 'text' => $this->displayError($this->l('Missing pec address')));
        }
        if (empty($pop_host)) {
            return array('success' => false, 'text' => $this->displayError($this->l('Missing pop/imap host address')));
        }
        if (empty($smtp_host)) {
            return array('success' => false, 'text' => $this->displayError($this->l('Missing smtp host address')));
        }
        if (empty($user)) {
            return array('success' => false, 'text' => $this->displayError($this->l('Missing username')));
        }
        if (empty($pass)) {
            return array('success' => false, 'text' => $this->displayError($this->l('Missing password')));
        }
        if (empty($folder)) {
            $folder = "INBOX";
        }

        $configuration = array(
            'EI_PEC_ADDRESS' => $pec_address,
            'EI_PEC_SMTP_HOST' => $smtp_host,
            'EI_PEC_SMTP_PORT' => $smtp_port,
            'EI_PEC_AUTH_USERNAME' => $user,
            'EI_PEC_AUTH_PASSWORD' => $pass,
            'EI_PEC_AUTH_SECURITY' => $security
        );

        $mbox = new EIMail();
        $check_pop = $mbox->mailLogin($pop_host, $pop_port, $protocol, $user, $pass, $security, $folder);
        $mbox->mailClose();

        $check_smtp = EIMail::mailSend((string)$pec_address, 'PEC Test Message', 'PEC Test Message', false, $configuration);

        if (!$check_pop['error'] && $check_smtp['success'] == true) {
            $result = $this->displayConfirmation($this->l('Check POP/IMAP').': '.$check_pop['result']).$this->displayConfirmation($this->l('Check SMTP').': '.$this->l('Mail SMTP parameters OK!'));
        } elseif (!$check_pop['error'] && $check_smtp['success'] == false) {
            $result = $this->displayConfirmation($this->l('Check POP/IMAP').': '.$check_pop['result']).$this->displayError($this->l('Check SMTP').': '.$check_smtp['error']);
        } else {
            $result = $this->displayError($this->l('Check POP/IMAP').': '.$check_pop['result']).$this->displayError($this->l('Check SMTP').': '.$check_smtp['error']);
        }

        return array('success' => true, 'result' => $result);
    }

    private function imapTest()
    {
        if (!isset($this->context)) {
            $this->context = Context::getContext();
        }
        $id_shop = (int)$this->context->shop->id;

        $host = (string)Configuration::get('EI_PEC_HOST', null, null, $id_shop);
        $port = (int)Configuration::get('EI_PEC_PORT', null, null, $id_shop);
        $protocol = (string)Configuration::get('EI_PEC_PROTOCOL', null, null, $id_shop);
        $user = (string)Configuration::get('EI_PEC_AUTH_USERNAME', null, null, $id_shop);
        $pass = (string)urldecode(Configuration::get('EI_PEC_AUTH_PASSWORD', null, null, $id_shop));
        $folder = (string)Configuration::get('EI_PEC_INBOXFOLDER', null, null, $id_shop);

        if (empty($folder)) {
            $folder = "INBOX";
        }

        $mbox = new EIMail();
        $mbox->imapTest($host, $port, $folder, $user, $pass, $protocol);

        return true;
    }

    public function sendMail($id_order, $document_type = 'TD01')
    {
        $invoice = new EIClass();

        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);

        $logs = (int)Configuration::get('EI_MAIL_LOGS', null, null, $id_shop);

        $is_slip = false;
        if ($document_type == 'TD04') {
            $is_slip = true;
        }

        if (empty($id_order)) {
            if ($logs) {
                $this->writeLog($this->l('Missing invoice id'));
            }
            return array('success' => false, 'text' => $this->l('Missing invoice id'));
        }

        $host = (string)Configuration::get('EI_PEC_SMTP_HOST', null, null, $id_shop);
        //$port = (int)Configuration::get('EI_PEC_SMTP_PORT', null, null, $id_shop);
        $user = (string)Configuration::get('EI_PEC_AUTH_USERNAME', null, null, $id_shop);
        $pass = (string)urldecode(Configuration::get('EI_PEC_AUTH_PASSWORD', null, null, $id_shop));
        //$security = (string)Configuration::get('EI_PEC_AUTH_SECURITY', null, null, $id_shop);

        if (empty($host)) {
            if ($logs) {
                $this->writeLog($this->l('Missing smtp host address'));
            }
            return array('success' => false, 'text' => $this->l('Missing smtp host address'));
        }
        if (empty($user)) {
            if ($logs) {
                $this->writeLog($this->l('Missing username'));
            }
            return array('success' => false, 'text' => $this->l('Missing username'));
        }
        if (empty($pass)) {
            if ($logs) {
                $this->writeLog($this->l('Missing password'));
            }
            return array('success' => false, 'text' => $this->l('Missing password'));
        }

        $invoice = $invoice->getByIDOrder((int)$id_order, $is_slip);

        if (!$invoice->id) {
            if ($logs) {
                $this->writeLog($is_slip ? $this->l('Invalid credit note id') : $this->l('Invalid invoice id'));
            }
            return array('success' => false, 'text' => $is_slip ? $this->l('Invalid credit note id') : $this->l('Invalid invoice id'));
        }

        $sdi_pec = (string)trim(Configuration::get('EI_SDI_PEC', null, null, $id_shop));
        if (empty($sdi_pec)) {
            if ($logs) {
                $this->writeLog($this->l('Missing sdi pec address'));
            }
            return array('success' => false, 'text' => $this->l('Missing sdi pec address'));
        }
        $sdi_pec = $sdi_pec.'@pec.fatturapa.it';

        $invoice->getReplyToAddress($sdi_pec);

        if ($invoice->status == 'ERROR') {
            if ($logs) {
                $this->writeLog($is_slip ? $this->l('Please regenerate the credit note before send') : $this->l('Please regenerate the invoice before send'));
            }
            return array('success' => false, 'text' => $is_slip ? $this->l('Please regenerate the credit note before send') : $this->l('Please regenerate the invoice before send'));
        } elseif ($invoice->status == 'TOSIGN') {
            if ($logs) {
                $this->writeLog($is_slip ? $this->l('Credit note has to be sign before sent') : $this->l('Invoice has to be sign before sent'));
            }
            return array('success' => false, 'text' => $is_slip ? $this->l('Credit note has to be sign before sent') : $this->l('Invoice has to be sign before sent'));
        } elseif ($invoice->status == 'SENT') {
            if ($logs) {
                $this->writeLog($is_slip ? $this->l('Credit note already sent') : $this->l('Invoice already sent'));
            }
            return array('success' => false, 'text' => $is_slip ? $this->l('Credit note already sent') : $this->l('Invoice already sent'));
        } elseif ($invoice->status == 'DISPOSED') {
            if ($logs) {
                $this->writeLog($is_slip ? $this->l('Credit note has been disposed') : $this->l('Invoice has been disposed'));
            }
            return array('success' => false, 'text' => $is_slip ? $this->l('Credit note has been disposed') : $this->l('Invoice has been disposed'));
        } elseif ($invoice->status == 'DELIVERY') {
            if ($logs) {
                $this->writeLog($is_slip ? $this->l('Credit note has been delivered') : $this->l('Invoice has been delivered'));
            }
            return array('success' => false, 'text' => $is_slip ? $this->l('Credit note has been delivered') : $this->l('Invoice has been delivered'));
        }
        //$id_invoice = (int)$invoice->id;

        $year = (int)date('Y', strtotime($invoice->date_add));

        if ($invoice->type == 'FPA12') {
            if (empty($invoice->filename_signed)) {
                if ($logs) {
                    $this->writeLog($is_slip ? $this->l('Missing signed credit note file') : $this->l('Missing signed invoice file'));
                }
                return array('success' => false, 'text' => $is_slip ? $this->l('Missing signed credit note file') : $this->l('Missing signed invoice file'));
            }

            $filename = (string)$invoice->filename_signed;
            if (!$is_slip) {
                $file = _PS_ROOT_DIR_.'/modules/einvoice/invoices/'.(string)$year.'/signed/'.(string)$filename;
            } else {
                $file = _PS_ROOT_DIR_.'/modules/einvoice/invoices/'.(string)$year.'/credit_note/signed/'.(string)$filename;
            }
        } else {
            $filename = (string)$invoice->filename;
            if (!$is_slip) {
                $file = _PS_ROOT_DIR_.'/modules/einvoice/invoices/'.(string)$year.'/'.(string)$filename;
            } else {
                $file = _PS_ROOT_DIR_.'/modules/einvoice/invoices/'.(string)$year.'/credit_note/'.(string)$filename;
            }
        }

        $attachment = array();
        if (file_exists($file)) {
            $attachment = array(
                'name' => (string)$filename,
                'content' => Tools::file_get_contents($file),
                'mime' => 'text/xml'
            );
        }

        $order = new Order((int)$id_order);
        $id_address_invoice = (int)$order->id_address_invoice;
        $id_currency = (int)$order->id_currency;
        $total = (string)Tools::displayPrice((float)$order->total_paid, (int)$id_currency);
        unset($order);

        $address = new Address((int)$id_address_invoice);
        if (!empty($address->company)) {
            $customer_name = (string)$address->company;
        } else {
            $customer_name = (string)$address->lastname.' '.(string)$address->firstname;
        }
        unset($address);

        $invoice_reference = (string)$invoice->invoice_number_formatted;

        $message = $this->l('Shop name').': '.(string)Configuration::get('PS_SHOP_NAME', null, null, $id_shop).chr(10);
        $message .= $this->l('Customer').': '.(string)$customer_name.chr(10);
        if (!$is_slip) {
            $object = '['.(string)Configuration::get('PS_SHOP_NAME', null, null, $id_shop).'] '.$this->l('Invoice').': '.(string)$invoice_reference;
            $message .= $this->l('Invoice N#').': '.(string)$invoice_reference.chr(10);
        } else {
            $slip_reference = (string)$invoice->slip_number_formatted;

            $object = '['.(string)Configuration::get('PS_SHOP_NAME', null, null, $id_shop).'] '.$this->l('Credit Note').': '.(string)$slip_reference;
            $message .= sprintf($this->l('Credit note N# %s for invoice N# %s'), array((string)$slip_reference, (string)$invoice_reference)).chr(10);
        }
        $message .= $this->l('Total').': '.(string)$total;

        $mail = EIMail::mailSend((string)$sdi_pec, (string)$object, (string)$message, $attachment);

        if ($mail['success'] == true) {
            $invoice->status = 'SENT';
            $invoice->date_sent = date('Y-m-d H:i:s');
            if ($invoice->save()) {
                EIResults::deleteMessagesByIDInvoice((int)$invoice->id);
            }

            if ($logs) {
                $this->writeLog($is_slip ? $this->l('Credit note has been sent successfully') : $this->l('Invoice has been sent successfully'));
            }

            return array(
                'success' => true,
                'text' => $is_slip ? $this->l('Credit note has been sent successfully') : $this->l('Invoice has been sent successfully'),
                'id_invoice' => (int)$invoice->id,
                'document_type' => (string)$document_type,
                'status' => (string)EIClass::getStatus($invoice->status),
                'date_sent' => (string)Tools::displayDate((string)$invoice->date_sent, null, true)
            );
        } else {
            if ($logs) {
                $this->writeLog((string)$mail['error']);
            }
            return array('success' => false, 'text' => (string)$mail['error']);
        }
    }

    public function checkMail()
    {
        if (!isset($this->context)) {
            $this->context = Context::getContext();
        }
        $id_shop = (int)$this->context->shop->id;

        $this->writeFile(
            'progress'.$id_shop.'.json',
            Tools::jsonEncode(array('percent' => 0))
        );

        $this->writeLog('-----------------------');
        $this->writeLog('START Check Mail');

        $host = (string)Configuration::get('EI_PEC_HOST', null, null, $id_shop);
        $port = (int)Configuration::get('EI_PEC_PORT', null, null, $id_shop);
        $protocol = (string)Configuration::get('EI_PEC_PROTOCOL', null, null, $id_shop);
        $user = (string)Configuration::get('EI_PEC_AUTH_USERNAME', null, null, $id_shop);
        $pass = (string)urldecode(Configuration::get('EI_PEC_AUTH_PASSWORD', null, null, $id_shop));
        $folder = (string)Configuration::get('EI_PEC_INBOXFOLDER', null, null, $id_shop);
        $security = (string)Configuration::get('EI_PEC_AUTH_SECURITY', null, null, $id_shop);
        $delete_mail = (int)Configuration::get('EI_PEC_CLEAR_MAILBOX', null, null, $id_shop);

        if (empty($host)) {
            $this->writeLog('Missing host address');
            return array('success' => false, 'text' => $this->l('Missing host address'));
        }
        if (empty($user)) {
            $this->writeLog('Missing username');
            return array('success' => false, 'text' => $this->l('Missing username'));
        }
        if (empty($pass)) {
            $this->writeLog('Missing password');
            return array('success' => false, 'text' => $this->l('Missing password'));
        }
        if (empty($folder)) {
            $folder = "INBOX";
        }

        $mbox = new EIMail();
        $mbox_result = $mbox->mailLogin($host, $port, $protocol, $user, $pass, $security, $folder);

        if (isset($mbox->mbox) && $mbox->mbox) {
            //$emails = $mbox->mailList();
            $emails = $mbox->mailSearch('@pec.fatturapa.it');

            $this->writeLog('Mail list');

            if (isset($emails) && $emails) {
                rsort($emails);
                $this->writeLog($emails);

                $current_mail = 0;
                foreach ($emails as $mid) { //$email['uid']
                    $this->writeLog('----');
                    $this->writeLog('Process message id '.(int)$mid);
                    $data = $mbox->mailMimeToArray($mid);
                    if (isset($data['1.3']['is_attachment']) && $data['1.3']['is_attachment']) {
                        $reply_to = (string)$data['0']['reply_to'];

                        $sub = preg_split('/\r\n\r\n/m', $data['1.3']['data'])[2];
                        $sub = preg_replace('/\r\n/m', '', $sub);
                        $sub = trim(Tools::substr($sub, 0, strpos($sub, "------=")));

                        if (self::isBase64($sub)) {
                            $sub = base64_decode($sub);
                        }

                        if (self::isValidXml($sub)) {
                            $this->writeLog('Valid XML '.(string)$sub->MessageId);

                            $eiresult = new EIResults();
                            if ($id_einvoice_result = (int)EIResults::existMessage((int)$sub->IdentificativoSdI)) {
                                $this->writeLog('Get existing invoice notification id '.(int)$id_einvoice_result.' for sdi id '.(string)$sub->IdentificativoSdI);
                                $eiresult = new EIResults((int)$id_einvoice_result);
                                $id_invoice = (int)$eiresult->id_invoice;
                            } else {
                                $this->writeLog('Get invoice id from file name '.(string)$sub->NomeFile);
                                $id_invoice = (int)EIClass::getIDInvoiceByFilename((string)$sub->NomeFile);
                                $eiresult->id_invoice = (int)$id_invoice;
                            }

                            $eiclass = new EIClass((int)$id_invoice);
                            if (isset($eiclass) && $eiclass->id) {
                                if ($eiclass->status == 'DELIVERY') {
                                    $this->writeLog('Invoice already delivered');
                                    continue;
                                }
                            } else {
                                $this->writeLog('No invoice found');
                                continue;
                            }

                            $this->writeLog('Found invoice id '.(int)$id_invoice.' for file name '.(string)$sub->NomeFile);

                            if (!$eiresult->id || ($eiresult->id && !$eiresult->deleted)) {
                                $error_list = array();
                                if (isset($sub->ListaErrori)) {
                                    $this->writeLog('Retrive error list');
                                    if ($sub->ListaErrori->Errore->count() > 1) {
                                        $this->writeLog('Found '.(int)$sub->ListaErrori->Errore->count().' errors');
                                        foreach ($sub->ListaErrori->Errore as $error) {
                                            $this->writeLog((string)$error->Descrizione);
                                            $error_list[] = array(
                                                'Codice' => (string)$error->Codice,
                                                'Descrizione' => (string)$error->Descrizione,
                                                'Suggerimento' => (string)$error->Suggerimento
                                            );
                                        }
                                    } else {
                                        $this->writeLog('Found 1 error');
                                        $this->writeLog((string)$sub->ListaErrori->Errore->Descrizione);
                                        $error_list[] = array(
                                            'Codice' => (string)$sub->ListaErrori->Errore->Codice,
                                            'Descrizione' => (string)$sub->ListaErrori->Errore->Descrizione,
                                            'Suggerimento' => (string)$sub->ListaErrori->Errore->Suggerimento
                                        );
                                    }
                                } else {
                                    $this->writeLog('No error list found');
                                }

                                $eiresult->id_sdi = (int)$sub->IdentificativoSdI;
                                $eiresult->id_message = (int)$sub->MessageId;
                                $eiresult->reply_to = (string)$reply_to;
                                $eiresult->filename = (string)$sub->NomeFile;
                                $eiresult->recipient = isset($sub->Destinatario) ? Tools::jsonEncode($sub->Destinatario) : null;
                                $eiresult->error_list = !empty($error_list) ? Tools::jsonEncode($error_list) : null;
                                $eiresult->date_receipt = isset($sub->DataOraRicezione) ? date('Y-m-d H:i:s', strtotime((string)$sub->DataOraRicezione)) : null;
                                $eiresult->date_disposed = isset($sub->DataMessaADisposizione) ? date('Y-m-d H:i:s', strtotime((string)$sub->DataMessaADisposizione)) : null;
                                $eiresult->date_delivery = isset($sub->DataOraConsegna) ? date('Y-m-d H:i:s', strtotime((string)$sub->DataOraConsegna)) : null;

                                $this->writeLog('id_sdi: '.(int)$eiresult->id_sdi);
                                $this->writeLog('id_message: '.(int)$eiresult->id_message);
                                $this->writeLog('reply_to: '.(string)$eiresult->reply_to);
                                $this->writeLog('filename: '.(string)$eiresult->filename);
                                $this->writeLog('recipient: '.(string)$eiresult->recipient);
                                $this->writeLog('date_receipt: '.(string)$eiresult->date_receipt);
                                $this->writeLog('date_disposed: '.(string)$eiresult->date_disposed);
                                $this->writeLog('date_delivery: '.(string)$eiresult->date_delivery);

                                if ($eiresult->save()) {
                                    $this->writeLog('Notification saved with id '.(int)$eiresult->id);

                                    $this->writeLog('Get invoice current status: '.(string)$eiclass->status);
                                    if (!in_array($eiclass->status, array('TOSIGN', 'READY', 'ERROR'))) {
                                        if (empty($error_list)) {
                                            if (isset($sub->DataMessaADisposizione) && $sub->DataMessaADisposizione) {
                                                if ($eiclass->status == 'SENT') {
                                                    $eiclass->status = 'DISPOSED';
                                                }
                                            } elseif (isset($sub->DataOraConsegna) && $sub->DataOraConsegna) {
                                                if ($eiclass->status == 'SENT' || $eiclass->status == 'DISPOSED') {
                                                    $eiclass->status = 'DELIVERY';
                                                }
                                            } else {
                                                $eiclass->status = 'SENT';
                                                $eiclass->date_sent = isset($eiclass->date_sent) ? $eiclass->date_sent : date('Y-m-d H:i:s');
                                            }
                                        } else {
                                            $eiclass->status = 'ERROR';
                                        }
                                        $this->writeLog('Set invoice status: '.(string)$eiclass->status);
                                    } else {
                                        if ($eiclass->status == 'ERROR' && empty($error_list)) {
                                            $eiclass->status = 'SENT';
                                            if (isset($sub->DataMessaADisposizione) && $sub->DataMessaADisposizione) {
                                                $eiclass->status = 'DISPOSED';
                                            } elseif (isset($sub->DataOraConsegna) && $sub->DataOraConsegna) {
                                                $eiclass->status = 'DELIVERY';
                                            }
                                            $this->writeLog('Set invoice status: '.(string)$eiclass->status);
                                        } else {
                                            $this->writeLog('Keep current status');
                                        }
                                    }
                                    if ($eiclass->save() && $delete_mail) {
                                        $mbox->mailDelete($mid);
                                    }
                                } else {
                                    $this->writeLog('Error saving notification');
                                }
                            }
                        } else {
                            $this->writeLog('Invalid XML');
                        }
                    }

                    $current_mail++;
                    $percent = (100 / count($emails)) * $current_mail;

                    $this->writeFile(
                        'progress'.$id_shop.'.json',
                        Tools::jsonEncode(array('percent' => $percent))
                    );
                }
                $mbox->mailClose();

                $this->writeFile(
                    'progress'.$id_shop.'.json',
                    Tools::jsonEncode(array('percent' => 100))
                );

                $results = EIResults::getResults();
                if (isset($results) && $results) {
                    foreach ($results as $key => $result) {
                        $results[$key]['status_html'] = (string)EIClass::getStatus($result['status']);
                        if (isset($result['date_sent']) && $result['date_sent']) {
                            $results[$key]['date_sent'] = (string)Tools::displayDate((string)$result['date_sent'], null, true);
                        } else {
                            $results[$key]['date_sent'] = '--';
                        }
                    }
                }

                $this->writeLog('The email box has been checked correctly');
                return array('success' => true, 'result' => $results, 'text' => $this->l('The email box has been checked correctly'));
            } else {
                $this->writeLog('No email has been found in mail box');
                return array('success' => true, 'result' => false, 'text' => $this->l('No email has been found in mail box'));
            }
        } else {
            $this->writeLog($mbox_result);
            return array('success' => false, 'result' => false, 'text' => $mbox_result['result']);
        }
    }

    public function setInvoiceStatus()
    {
        $id_invoice = (int)Tools::getValue('id_invoice');
        $status = (string)Tools::getValue('status');

        if (!$id_invoice || !in_array($status, array('READY', 'DISPOSED', 'DELIVERY'))) {
            return false;
        }

        $invoice = new EIClass((int)$id_invoice);
        if (isset($invoice) && $invoice->id) {
            $invoice->status = $status;
            $invoice->update();
        } else {
            return array(
                'success' => false,
                'text' => $this->l('Error during invoice status update')
            );
        }

        if (isset($invoice) && $invoice->id) {
            return array(
                'success' => true,
                'id_invoice' => (int)$invoice->id,
                'document_type' => (string)$invoice->document_type,
                'status_html' => (string)EIClass::getStatus($status),
                'text' => $this->l('Invoice updated successfully')
            );
        } else {
            return array(
                'success' => false,
                'text' => $this->l('Error during invoice status update')
            );
        }
    }

    public function clearProgress()
    {
        if (!isset($this->context)) {
            $this->context = Context::getContext();
        }
        $id_shop = (int)$this->context->shop->id;

        $this->writeFile(
            'progress'.$id_shop.'.json',
            Tools::jsonEncode(array('percent' => 0))
        );
        return true;
    }

    public function deleteMessage()
    {
        $id_sdi = (string)Tools::getValue('id_message');

        $res = EIResults::deleteMessage($id_sdi);
        if ($res) {
            return array('success' => true, 'text' => $this->l('Message deleted successfully'));
        } else {
            return array('success' => false, 'text' => $this->l('Error during deleting message'));
        }
    }

    public function exportInvoices()
    {
        $export = (int)Tools::getValue('export');

        if ($export) {
            if (!Validate::isDate(Tools::getValue('date_from'))) {
                return array('success' => false, 'text' => $this->l('Invalid "From" date'));
            }

            if (!Validate::isDate(Tools::getValue('date_to'))) {
                return array('success' => false, 'text' => $this->l('Invalid "To" date'));
            }

            if (count(OrderInvoice::getByDateInterval(Tools::getValue('date_from'), Tools::getValue('date_to')))) {
                $result = EIClass::exportInvoices(Tools::getValue('date_from'), Tools::getValue('date_to'));

                if ($result) {
                    //$folder = (string)$result['folder'];
                    $file = (string)$result['filename'];

                    return array('success' => true, 'filepath' => _MODULE_DIR_.'einvoice/tmp/'.$file, 'filename' => $file);
                } else {
                    return array('success' => false, 'text' => $this->l('No invoices for this date range'));
                }
            } else {
                return array('success' => false, 'text' => $this->l('No invoices for this date range'));
            }
        }

        $this->context->smarty->assign(array(
            'date_from' => date('Y-m-d'),
            'date_to' => date('Y-m-d')
        ));

        return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/date.tpl');
    }

    private static function isBase64($str)
    {
        if (preg_match('%^[a-zA-Z0-9/+]*={0,2}$%', $str)) {
            return true;
        } else {
            return false;
        }
    }
    
    private static function isValidXml(&$xml, $sign = false)
    {
        $prev = libxml_use_internal_errors(true);
        $ret = true;

        try {
            $xml = new SimpleXMLElement($xml);
            if ($sign) {
                if (!isset($xml->children('ds', true)->Signature)) {
                    return 'NOSIGN';
                } else {
                    return 'SIGNED';
                }
            }
        } catch (Exception $e) {
            $ret = false;
        }
        if (count(libxml_get_errors()) > 0) {
            $ret = false;
        }

        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        return $ret;
    }

    public function hookHeader($params)
    {
        if (!$this->active) {
            return;
        }

        $id_shop = (int)$this->context->shop->id;

        $customer_type = (int)Configuration::get('EI_CUSTOMER_TYPE', null, null, $id_shop);
        $sdi_required = (int)Configuration::get('EI_SDI_REQUIRED', null, null, $id_shop);
        $pec_required = (int)Configuration::get('EI_PEC_REQUIRED', null, null, $id_shop);

        $this->context->controller->addCSS($this->_path.'views/css/jquery-confirm.min.css');
        $this->context->controller->addJS($this->_path.'views/js/jquery-confirm.js');
        $this->context->controller->addCSS($this->_path.'views/css/einvoice.css');

        if ($customer_type) {
            if (version_compare(_PS_VERSION_, '1.7', '<')) {
                $this->context->controller->addJS($this->_path.'views/js/einvoice16.js');
            } else {
                $this->context->controller->addJS($this->_path.'views/js/einvoice17.js');
            }
        }

        Media::addJsDef(
            array(
                'ei_module_dir' => _MODULE_DIR_,
                'id_shop' => (int)$this->context->shop->id,
                'eitoken' => Tools::getAdminToken('einvoice'),
                'ei_customer_type' => (int)$customer_type,
                'ei_sdi_required' => (int)$sdi_required,
                'ei_pec_required' => (int)$pec_required,
            )
        );

        Media::addJsDefL('ei_select_invoice_type', $this->l('Select invoice type'));
        Media::addJsDefL('ei_pdf', $this->l('Courtesy Invoice'));
        Media::addJsDefL('ei_xml', $this->l('Electronic Invoice'));
    }

    public function hookDisplayBackOfficeHeader($params)
    {
        if (!$this->active) {
            return;
        }

        if ((Tools::getValue('controller') == 'AdminModules' && Tools::getValue('configure') == $this->name) ||
            Tools::getValue('controller') == 'AdminEinvoice' ||
            Tools::getValue('controller') == 'AdminOrders') {
            $this->context->controller->addJquery();
            $this->context->controller->addCSS($this->_path.'views/css/jquery-confirm.min.css');
            $this->context->controller->addJS($this->_path.'views/js/jquery-confirm.js');
            $this->context->controller->addJS($this->_path.'views/js/admin-order.js');

            if (version_compare(_PS_VERSION_, '1.6', '<')) {
                $this->context->controller->addCSS($this->_path.'views/css/bootstrap/ei-bootstrap.css');
            }

            if (version_compare(_PS_VERSION_, '1.6', '>=')) {
                Media::addJsDef(
                    array(
                        'ei_module_dir' => _MODULE_DIR_,
                        'id_shop' => (int)$this->context->shop->id,
                        'eitoken' => Tools::getAdminToken('einvoice'),
                    )
                );

                Media::addJsDefL('ei_disable_ps_number', $this->l('WARNING!! If you disable this option, you cannot re-enable it again in future. Are you sure ?'));
                Media::addJsDefL('ei_yes_confirm', $this->l('Yes, I confirm!'));
                Media::addJsDefL('ei_edit_document_type', $this->l('Edit document type'));
                Media::addJsDefL('ei_edit_invoice_number', $this->l('Edit document number'));
                Media::addJsDefL('ei_edit_invoice_date', $this->l('Edit document date'));
                Media::addJsDefL('ei_download_xml', $this->l('Download XML'));
                Media::addJsDefL('ei_download_pdf', $this->l('Download PDF'));
                Media::addJsDefL('ei_remove_invoice', $this->l('Do you want to remove this document ?'));
                Media::addJsDefL('ei_generate_invoice', $this->l('Generate invoice'));
                Media::addJsDefL('ei_generate', $this->l('Generate'));
                Media::addJsDefL('ei_check_email', $this->l('Check email'));
                Media::addJsDefL('ei_send_invoice', $this->l('Send invoice'));
                Media::addJsDefL('ei_send_invoice_ready', $this->l('Invoice ready to be sent.'));
                Media::addJsDefL('ei_send_invoice_sending', $this->l('Sending in progress...'));
                Media::addJsDefL('ei_send_slip', $this->l('Send credit note'));
                Media::addJsDefL('ei_send_slip_ready', $this->l('Credit note ready to be sent.'));
                Media::addJsDefL('ei_send_now', $this->l('Send now'));
                Media::addJsDefL('ei_upload_signed_file', $this->l('Upload signed document'));
                Media::addJsDefL('ei_upload', $this->l('Upload'));
                Media::addJsDefL('ei_select_file', $this->l('Select file'));
                Media::addJsDefL('ei_mail_messages', $this->l('Mail messages'));
                Media::addJsDefL('ei_delete', $this->l('Delete'));
                Media::addJsDefL('ei_delete_message', $this->l('Delete message'));
                Media::addJsDefL('ei_delete_message_id', $this->l('Do you want to delete message id'));
                Media::addJsDefL('ei_change_status', $this->l('Change document status'));
                Media::addJsDefL('ei_change_status_delivery_text', $this->l('Are you sure to change the status as DELIVERED ?'));
                Media::addJsDefL('ei_change_status_ready_text', $this->l('Are you sure to change the status as READY ?'));
                Media::addJsDefL('ei_action_irreversible', $this->l('WARNING !! This action is irreversible.'));
                Media::addJsDefL('ei_change', $this->l('Change'));
                Media::addJsDefL('ei_invoice_export', $this->l('Export Invoices'));
                Media::addJsDefL('ei_export', $this->l('Export'));
                Media::addJsDefL('ei_partial_refund_alert_messages', $this->l('Alert! SDI do not allow partial refunds of an order. Please refund the total order instead and than make a new invoice.'));
                Media::addJsDefL('ei_standard_refund_alert_messages', $this->l('Alert! SDI do not allow to edit a valid electronic invoice and not support partial refunds. Please be sure to select all product, shipping included, before generate the credit slip.'));
                Media::addJsDefL('ei_remove', $this->l('Remove'));
                Media::addJsDefL('ei_error', $this->l('Error'));
                Media::addJsDefL('ei_close', $this->l('Close'));
                Media::addJsDefL('ei_no', $this->l('No'));
                Media::addJsDefL('ei_log_deleted', $this->l('Log deleted'));
                Media::addJsDefL('ei_err_del_log', $this->l('Error deleting log'));

                $this->context->controller->addCSS($this->_path.'views/css/style.css');
                $this->context->controller->addJS($this->_path.'views/js/config.js?v=1.4');
            } elseif (version_compare(_PS_VERSION_, '1.6', '<')) {
                $this->context->smarty->assign(array(
                    'ei_module_dir' => _MODULE_DIR_,
                    'id_shop' => (int)$this->context->shop->id,
                    'eitoken' => Tools::getAdminToken('einvoice'),
                ));

                $this->context->controller->addCSS($this->_path.'views/css/style15.css');
                $this->context->controller->addJS($this->_path.'views/js/config15.js?v=1.4');

                return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/15/javascript.tpl');
            }
        }
    }

    public function getDocumentData()
    {
        $id_order = (int)Tools::getValue('id_order');
        //$document_type = (string)Tools::getValue('document_type');

        if (!isset($id_order)) {
            return;
        }

        $order = new Order((int)$id_order);
        if (!$order->id) {
            return array('success' => false, 'text' => $this->l('Invalid order'));
        }

        $eiclass = new EIClass();

        $invoice = $eiclass->getByIDOrder((int)$id_order);
        if (!$invoice->id) {
            return array(
                'success' => true,
                'is_last' => 1
            );
        }

        $is_slip = false;
        if ((string)$invoice->document_type == 'TD04') {
            $is_slip = true;
        }

        $actions = EIClass::getActionsByStatus((string)$invoice->status, (string)$invoice->type, $is_slip);

        $can_edit = 0;
        if (!(int)Configuration::get('EI_INVOICE_PS_FORMAT', null, null, (int)$order->id_shop) && in_array($invoice->status, array('READY', 'TOSIGN', 'ERROR'))) {
            $can_edit = 1;
        }

        $can_remove = 1;
        if (empty($invoice->date_sent)) {
            $can_remove = 0;
        }

        $document = EIClass::getLastDocumentType((int)$id_order);

        $is_last = 0;
        if (!isset($document)) {
            $is_last = 1;
        }

        if (in_array($invoice->document_type, array('TD01', 'TD24', 'TD25'))) {
            $number = !empty($invoice->invoice_number) ? (string)$invoice->invoice_number : '--';
            $number_formatted = !empty($invoice->invoice_number_formatted) ? (string)$invoice->invoice_number_formatted : '--';
            $document_date = isset($invoice->invoice_date) ? date('d/m/Y H:i:s', strtotime($invoice->invoice_date)) : '--';
        } else {
            $number = !empty($invoice->slip_number) ? $invoice->slip_number : '--';
            $number_formatted = !empty($invoice->slip_number_formatted) ? $invoice->slip_number_formatted : '--';
            $document_date = isset($invoice->slip_date) ? date('d/m/Y H:i:s', strtotime($invoice->slip_date)) : '--';
        }

        if (!$can_edit && !$is_slip) {
            $actions['enable_generate'] = false;
        }

        if ($invoice->document_type == 'TD01') {
            $document_desc = $this->l('TD01 Invoice');
        } elseif ($invoice->document_type == 'TD24') {
            $document_desc = $this->l('TD24 Deferred Invoice - art. 21, comma 4, lett. a');
        } elseif ($invoice->document_type == 'TD25') {
            $document_desc = $this->l('TD25 Deferred Invoice - art. 21, comma 4, lett. b');
        } elseif ($invoice->document_type == 'TD04') {
            $document_desc = $this->l('TD04 Credit Note');
        }

        return array(
            'success' => true,
            'id_invoice' => (int)$invoice->id,
            'pa' => $invoice->type == 'FPA12' ? 1 : 0,
            'document_type' => (string)$invoice->document_type,
            'document_desc' => (string)$document_desc,
            'number' => (string)$number,
            'number_formatted' => (string)$number_formatted,
            'status' => (string)$invoice->status,
            'status_html' => (string)EIClass::getStatus($invoice->status),
            'signed' => (!empty($invoice->filename_signed) ? 1 : 0),
            'date_add' => $document_date,
            'date_sent' => isset($invoice->date_sent) ? date('d/m/Y H:i:s', strtotime($invoice->date_sent)) : '--',
            'is_last' => (int)$is_last,
            'enable_generate' => (bool)$actions['enable_generate'],
            'enable_regenerate' => (bool)$actions['enable_regenerate'],
            'enable_upload' => (bool)$actions['enable_upload'],
            'enable_creditnote' => (bool)$actions['enable_creditnote'],
            'enable_sendinvoice' => (bool)$actions['enable_sendinvoice'],
            'action_remove' => (bool)$actions['action_remove'],
            'action_upload' => (bool)$actions['action_upload'],
            'action_send' => (bool)$actions['action_send'],
            'can_edit' => (int)$can_edit,
            'can_remove' => (int)$can_remove
        );
    }

    public function getDocumentList()
    {
        $id_order = (int)Tools::getValue('id_order');

        $order = new Order((int)$id_order);
        if (!$order->id) {
            return array('success' => false, 'text' => $this->l('Invalid order'));
        }

        $results = array();
        $einvoice = new EIClass();
        $list = $einvoice->getArchivedByIDOrder((int)$order->id);
        if (!empty($list)) {
            foreach ($list as $res) {
                $results[] = array(
                    'id_invoice' => (int)$res['id_invoice'],
                    'id_order' => (int)$order->id,
                    'document_type' => (string)$res['document_type'],
                    'type' => (in_array((string)$res['document_type'], array('TD01', 'TD24', 'TD25')) ? $this->l('Invoice') : $this->l('Credit note')),
                    'number' => (in_array((string)$res['document_type'], array('TD01', 'TD24', 'TD25')) ? (string)$res['invoice_number_formatted'] : (string)$res['slip_number_formatted']),
                    'date' => (string)$res['date_add'],
                    'file' => ((string)$res['type'] == 'FPR12' ? (string)$res['filename'] : (string)$res['filename_signed'])
                );
            }
        }

        $this->context->smarty->assign(array(
            'eiresults' => $results,
        ));

        $html = $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/hook/list.tpl');

        return array(
            'success' => true,
            'html' => $html
        );
    }

    public function hookAdditionalCustomerAddressFields($params)
    {
        if (!$this->active) {
            return;
        }

        $id_shop = $this->context->shop->id;

        $customer_type = (int)Configuration::get('EI_CUSTOMER_TYPE', null, null, $id_shop);
        $sdi_required = Configuration::get('EI_SDI_REQUIRED', null, null, $id_shop);
        $pec_required = Configuration::get('EI_PEC_REQUIRED', null, null, $id_shop);

        if (isset($params['fields']) && array_key_exists('eicustomertype', $params['fields'])) {
            if ($customer_type) {
                $get_customer_type = (int)Tools::getValue('eicustomertype');
                if (!$get_customer_type) {
                    $sdi_required = 0;
                    $pec_required = 0;
                }

                $formField = (new FormField())
                ->setName('eicustomertype')
                ->setLabel($this->l('Customer type'))
                ->setType('radio-buttons')
                ->setAvailableValues(array(0 => $this->l('Private'), 1 => $this->l('Company')))
                ->setValue(false);

                $keys = array_keys($params['fields']);

                foreach ($keys as $key => $value) {
                    if ($value == 'company') {
                        break;
                    }
                }

                $part1 = array_slice($params['fields'], 0, $key);
                $part2 = array_slice($params['fields'], $key);

                $part1['eicustomertype'] = $formField;

                $params['fields'] = array_merge($part1, $part2);
            } else {
                unset($params['fields']['eicustomertype']);
            }
        }

        if (isset($params['fields']) && array_key_exists('eisdi', $params['fields'])) {
            $formField = (new FormField())
            ->setName('eisdi')
            ->setLabel($this->l('SDI Code'))
            ->setRequired($sdi_required)
            ->setType('text');

            $keys = array_keys($params['fields']);

            foreach ($keys as $key => $value) {
                if ($value == 'eisdi') {
                    break;
                }
            }

            $part1 = array_slice($params['fields'], 0, $key + 1);
            $part2 = array_slice($params['fields'], $key + 1);

            $part1['eisdi'] = $formField;

            $params['fields'] = array_merge($part1, $part2);
        }

        if (isset($params['fields']) && array_key_exists('eipec', $params['fields'])) {
            $formField = (new FormField())
            ->setName('eipec')
            ->setLabel($this->l('PEC Address'))
            ->setRequired($pec_required)
            ->setType('text');

            $keys = array_keys($params['fields']);

            foreach ($keys as $key => $value) {
                if ($value == 'eipec') {
                    break;
                }
            }

            $part1 = array_slice($params['fields'], 0, $key + 1);
            $part2 = array_slice($params['fields'], $key + 1);

            $part1['eipec'] = $formField;

            $params['fields'] = array_merge($part1, $part2);
        }

        if (isset($params['fields']) && array_key_exists('eipa', $params['fields'])) {
            $formField = (new FormField())
            ->setName('eipa')
            ->setLabel($this->l('Public Administration'))
            ->setType('radio-buttons')
            ->setAvailableValues(array(0 => $this->l('No'), 1 => $this->l('Yes')))
            ->setValue(false);

            $keys = array_keys($params['fields']);

            foreach ($keys as $key => $value) {
                if ($value == 'eipa') {
                    break;
                }
            }

            $part1 = array_slice($params['fields'], 0, $key + 1);
            $part2 = array_slice($params['fields'], $key + 1);

            $part1['eipa'] = $formField;

            $params['fields'] = array_merge($part1, $part2);
        }
    }

    public function hookActionValidateCustomerAddressForm($params)
    {
        $id_shop = $this->context->shop->id;
        $id_lang = $this->context->language->id;

        $is_valid = true;

        $form = $params['form'];
        $eipec = $form->getField('eipec');
        if (isset($eipec)) {
            $eipec_value = $eipec->getValue();
            if ($eipec->isRequired()) {
                if (!empty($eipec_value) && !Validate::isEmail($eipec_value)) {
                    $is_valid &= false;
                    $eipec->addError($this->l('Invalid email address format'));
                }
            }
        }

        $dni = $form->getField('dni');
        if (isset($dni)) {
            $dni_value = $dni->getValue();

            $country = $form->getField('id_country');
            $country_value = $country->getValue();

            $_country = new Country((int)$country_value, (int)$id_lang);
            if (!$_country->id) {
                $is_valid &= false;
                $country->addError($this->l('Invalid country'));
            }

            if ((string)$_country->iso_code == 'IT') {
                if (!empty(trim($dni_value))) {
                    $verify_dni = (int)Configuration::get('EI_VERIFY_DNI', null, null, $id_shop);
                    if ($verify_dni && !is_numeric(trim($dni_value))) {
                        if (Tools::strlen(trim($dni_value)) == 16) {
                            $firstname = $form->getField('firstname');
                            $firstname_value = $firstname->getValue();

                            $lastname = $form->getField('lastname');
                            $lastname_value = $lastname->getValue();

                            if (!empty(trim((string)$firstname_value)) && !empty(trim((string)$lastname_value))) {
                                $cf = new CodFiscale();
                                $codfis = $cf->calcola(trim((string)$firstname_value), trim((string)$lastname_value), 'M', new DateTime(date('Y-m-d')), 'H501');
                                if (Tools::substr(Tools::strtoupper(trim($dni_value)), 0, 6) != Tools::substr($codfis, 0, 6)) {
                                    $is_valid &= false;
                                    $dni->addError($this->l('Invalid dni code'));
                                }
                                unset($cf);
                            }
                        } else {
                            $is_valid &= false;
                            $dni->addError($this->l('Invalid dni format'));
                        }
                    }
                }
            }
        }

        return $is_valid;
    }

    public function hookActionGetAdminOrderButtons($params)
    {
        return $this->hookDisplayBackOfficeOrderActions($params);
    }

    public function hookDisplayAdminOrder($params)
    {
        return $this->hookDisplayBackOfficeOrderActions($params);
    }

    public function hookDisplayAdminOrderMain($params)
    {
        return $this->hookDisplayBackOfficeOrderActions($params);
    }

    public function hookDisplayBackOfficeOrderActions($params)
    {
        if (!$this->active) {
            return;
        }

        $order = new Order((int)$params['id_order']);
        //$data = EIClass::getInvoiceNumber((int)$order->id);

        $only_company = (int)Configuration::get('EI_ONLY_COMPANY', null, null, (int)$order->id_shop);

        $enabled = true;
        if ($only_company) {
            $id_address_invoice = (int)$order->id_address_invoice;

            $address = new Address((int)$id_address_invoice);
            if (empty(trim($address->vat_number))) {
                $enabled = false;
            }
        }

        $einvoice = new EIClass();
        $invoice = $einvoice->getByIDOrder((int)$order->id);

        $is_slip = false;
        if ($invoice->document_type == 'TD04') {
            $is_slip = true;
        }

        $actions = EIClass::getActionsByStatus((string)$invoice->status, (string)$invoice->type, $is_slip);

        $can_edit = 0;
        if (!(int)Configuration::get('EI_INVOICE_PS_FORMAT', null, null, (int)$order->id_shop) && in_array($invoice->status, array('READY', 'TOSIGN', 'ERROR'))) {
            $can_edit = 1;
        }

        if (!empty($invoice->date_sent)) {
            $actions['action_remove'] = false;
        }

        if (!$can_edit && !$is_slip) {
            $actions['enable_generate'] = false;
        }

        $document_date = in_array($invoice->document_type, array('TD01', 'TD24', 'TD25')) ? $invoice->invoice_date : $invoice->slip_date;
        if (!isset($document_date)) {
            $document_date = $invoice->date_add;
        }

        $this->context->controller->addCSS($this->_path.'views/css/einvoice.css');

        $this->smarty->assign(array(
            'ei_module_dir' => _MODULE_DIR_,
            'enabled' => $enabled,
            'order' => $order,
            'enable_generate' => (bool)$actions['enable_generate'],
            'enable_regenerate' => (bool)$actions['enable_regenerate'],
            'enable_upload' => (bool)$actions['enable_upload'],
            'enable_creditnote' => (bool)$actions['enable_creditnote'],
            'enable_sendinvoice' => (bool)$actions['enable_sendinvoice'],
            'action_remove' => (bool)$actions['action_remove'],
            'action_upload' => (bool)$actions['action_upload'],
            'action_send' => (bool)$actions['action_send'],
            'document_type' => (string)$invoice->document_type,
            'invoice_id' => (int)$invoice->id,
            'invoice_number' => (in_array($invoice->document_type, array('TD01', 'TD24', 'TD25')) ? (int)$invoice->invoice_number : (int)$invoice->slip_number),
            'invoice_number_formatted' => (in_array($invoice->document_type, array('TD01', 'TD24', 'TD25')) ? (string)$invoice->invoice_number_formatted : (string)$invoice->slip_number_formatted),
            'invoice_date' => (string)Tools::displayDate((string)$document_date, null, true),
            'invoice_date_sent' => (string)Tools::displayDate((string)$invoice->date_sent, null, true),
            'invoice_status' => (string)EIClass::getStatus($invoice->status),
            'invoice_exist' => $invoice->id ? 1 : 0,
            'invoice_additional_notes' => Tools::jsonDecode((string)$invoice->note),
            'can_edit' => (int)$can_edit,
        ));

        if (version_compare(_PS_VERSION_, '1.6', '<')) {
            return $this->display(__FILE__, '15/order_action.tpl');
        } elseif (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
            return $this->display(__FILE__, 'order_action.tpl');
        } else {
            return $this->display(__FILE__, '17/order_action.tpl');
        }
    }

    public function hookDisplayEIFields($params)
    {
        if (!$this->active) {
            return;
        }

        $id_shop = $this->context->shop->id;

        $this->smarty->assign(array(
            'field_name' => $params['fieldname'],
            'inv' => isset($params['inv']) ? (int)$params['inv'] : 0,
            'ei_sdi_required' => (int)Configuration::get('EI_SDI_REQUIRED', null, null, $id_shop),
            'ei_pec_required' => (int)Configuration::get('EI_PEC_REQUIRED', null, null, $id_shop)
        ));

        if (version_compare(_PS_VERSION_, '1.6', '<')) {
            return $this->display(__FILE__, '15/fields.tpl');
        } elseif (version_compare(_PS_VERSION_, '1.6.1', '>=') && version_compare(_PS_VERSION_, '1.7', '<')) {
            return $this->display(__FILE__, '16/fields.tpl');
        } else {
            return $this->display(__FILE__, 'fields.tpl');
        }
    }

    public function hookNewOrder($params)
    {
        if (!$this->active) {
            return;
        }

        $params['id_order'] = (int)$params['order']->id;

        return $this->hookActionOrderStatusPostUpdate($params);
    }

    public function hookActionOrderStatusPostUpdate($params)
    {
        if (!$this->active) {
            return;
        }

        $id_shop = (int)$this->context->shop->id;

        $logs = (int)Configuration::get('EI_MAIL_LOGS', null, null, $id_shop);

        $auto_invoice = (int)Configuration::get('EI_AUTO_INVOICE', null, null, $id_shop);
        $auto_send_invoice = (int)Configuration::get('EI_AUTO_SEND_INVOICE', null, null, $id_shop);
        $only_company = (int)Configuration::get('EI_ONLY_COMPANY', null, null, $id_shop);

        if ($auto_invoice) {
            $id_order = (int)$params['id_order'];

            if ($only_company) {
                $cart = $params['cart'];
                $id_address_invoice = (int)$cart->id_address_invoice;

                $address = new Address((int)$id_address_invoice);
                if (empty(trim($address->vat_number))) {
                    return;
                }
            }

            if (isset($params['orderStatus'])) {
                $order_status = $params['orderStatus'];
            } else {
                $order_status = $params['newOrderStatus'];
            }

            if ((int)$order_status->invoice == 1) {
                $eiclass = new EIClass();
                $eiclass = $eiclass->getByIDOrder((int)$id_order, false);

                if (!$eiclass->id) {
                    $eiclass->makeInvoice($id_order);
                    $eiclass = $eiclass->getByIDOrder((int)$id_order, false);
                }
                if ($auto_send_invoice) {
                    if ((string)$eiclass->status == 'READY' && (string)$eiclass->type == 'FPR12' && in_array((string)$eiclass->document_type, array('TD01', 'TD24', 'TD25')) && (empty($eiclass->date_sent) || $eiclass->date_sent == '0000-00-00 00:00:00')) {
                        if ($logs) {
                            $this->writeLog('-----------------------');
                            $this->writeLog('START Auto Send Invoice for order ID '.(int)$id_order);
                        }
                        $this->sendMail((int)$id_order, (string)$eiclass->document_type);
                    }
                }
                unset($eiclass);
            }
        } else {
            return;
        }
    }

    public function hookDisplayCheckoutSummaryTop($params)
    {
        $id_shop = (int)$this->context->shop->id;

        $position = (string)Configuration::get('EI_CHECKOUT_HOOK', null, null, $id_shop);
        if ($position == 'checkout_summary_top') {
            $id_address = (int)$params['cart']->id_address_invoice;

            $address = new Address($id_address);
            $params['invoice'] = $address;

            return $this->renderAlertBlock($params);
        }
    }

    public function hookDisplayShoppingCart($params)
    {
        $id_shop = (int)$this->context->shop->id;

        $position = (string)Configuration::get('EI_CHECKOUT_HOOK', null, null, $id_shop);
        if ($position == 'shopping_cart') {
            $id_address = (int)$params['cart']->id_address_invoice;

            $address = new Address($id_address);
            $params['invoice'] = $address;

            return $this->renderAlertBlock($params);
        }
    }

    public function hookShoppingCartExtra($params)
    {
        $id_shop = (int)$this->context->shop->id;

        $position = (string)Configuration::get('EI_CHECKOUT_HOOK', null, null, $id_shop);
        if ($position == 'shopping_cart_extra') {
            $id_address = (int)$params['cart']->id_address_invoice;

            $address = new Address($id_address);
            $params['invoice'] = $address;

            return $this->renderAlertBlock($params);
        }
    }

    public function hookDisplayTop($params)
    {
        $id_shop = (int)$this->context->shop->id;

        $position = (string)Configuration::get('EI_CHECKOUT_HOOK', null, null, $id_shop);
        if ($position == 'top' && $this->context->controller->php_self == 'order' && isset($this->context->controller->step) && $this->context->controller->step < 4) {
            $id_address = (int)$params['cart']->id_address_invoice;

            $address = new Address($id_address);
            $params['invoice'] = $address;

            return $this->renderAlertBlock($params);
        }
    }

    public function hookDisplayLeftColumn($params)
    {
        $id_shop = (int)$this->context->shop->id;

        $position = (string)Configuration::get('EI_CHECKOUT_HOOK', null, null, $id_shop);
        if ($position == 'left' && $this->context->controller->php_self == 'order' && isset($this->context->controller->step) && $this->context->controller->step < 4) {
            $id_address = (int)$params['cart']->id_address_invoice;

            $address = new Address($id_address);
            $params['invoice'] = $address;

            return $this->renderAlertBlock($params);
        }
    }

    public function hookDisplayRightColumn($params)
    {
        $id_shop = (int)$this->context->shop->id;

        $position = (string)Configuration::get('EI_CHECKOUT_HOOK', null, null, $id_shop);
        if ($position == 'right' && $this->context->controller->php_self == 'order' && $this->context->controller->step < 4) {
            $id_address = (int)$params['cart']->id_address_invoice;

            $address = new Address($id_address);
            $params['invoice'] = $address;

            return $this->renderAlertBlock($params);
        }
    }

    private function renderAlertBlock($params)
    {
        if (!$this->active) {
            return;
        }

        $id_shop = (int)$this->context->shop->id;
        $id_lang = (int)$this->context->language->id;

        $checkout_alert = (int)Configuration::get('EI_CHECKOUT_ALERT', null, null, $id_shop);

        if (!$checkout_alert) {
            return;
        } else {
            if (isset($params['invoice'])) {
                $sdi = (string)$params['invoice']->eisdi;
                if (Tools::strlen($sdi) > 5) {
                    $checkout_alert = 0;
                }
            }

            $this->smarty->assign(array(
                'checkout_alert' => (int)$checkout_alert,
                'checkout_text' => (string)Configuration::get('EI_CHECKOUT_TEXT', (int)$id_lang, null, $id_shop)
            ));

            return $this->display(__FILE__, 'cart_block.tpl');
        }
    }

    public function hookActionOrderGridQueryBuilderModifier($params)
    {
        if (empty($params['search_query_builder']) || empty($params['search_criteria'])) {
            return;
        }

        $searchQueryBuilder = $params['search_query_builder'];
        $searchQueryBuilder->addSelect('o.`id_order` AS `id_xml`');
    }

    public function hookActionOrderGridDefinitionModifier(array $params)
    {
        if (empty($params['definition'])) {
            return;
        }

        $definition = $params['definition'];
        $definition
            ->getColumns()
            ->addAfter(
                'osname',
                (new Prestabiz\Module\Einvoice\Grid\Column\HtmlTypeColumn('einvoice_order_actions'))
                    ->setName($this->l('XML'))
                    ->setOptions([
                        'ModuleClass' => $this,
                        'ModuleUri' => $this->context->shop->getBaseURL().'modules/'.$this->name.'/',
                        'clickable' => false
                    ])
            );
    }

    public function getColInvoiceInTable()
    {
        return (int)Configuration::get('EI_INVOICE_BUTTON_TABLE', null, null, (int)$this->context->shop->id);
    }

    public function hookActionAdminOrdersListingFieldsModifier($params)
    {
        if (isset($params['select']) && isset($params['fields']['id_order'])) {
            foreach (array_keys($params['fields']) as $key => $value) {
                if ($value == 'id_pdf') {
                    break;
                }
            }

            $part1 = array_slice($params['fields'], 0, $key + 1);
            $part2 = array_slice($params['fields'], $key + 1);

            $part1['id_xml'] = array(
                'title' => $this->l('XML'),
                'align' => 'text-center',
                'orderby' => false,
                'search' => false,
                'remove_onclick' => true,
                'callback' => 'getXMLIcons',
                'callback_object' => $this,
            );

            $params['fields'] = array_merge($part1, $part2);

            $params['select'] .= ', a.`id_order` AS `id_xml` ';
        }
    }

    public function getXMLIcons($id_order, $tr)
    {
        static $valid_order_state = array();

        $order = new Order($id_order);
        if (!Validate::isLoadedObject($order)) {
            return '';
        }

        if (!isset($valid_order_state[$order->current_state])) {
            $valid_order_state[$order->current_state] = Validate::isLoadedObject($order->getCurrentOrderState());
        }

        $id_shop = (int)$this->context->shop->id;

        $only_company = (int)Configuration::get('EI_ONLY_COMPANY', null, null, (int)$id_shop);
        $ei_invoice_in_table = (int)Configuration::get('EI_INVOICE_BUTTON_TABLE', null, null, (int)$id_shop);

        $einvoice = new EIClass();
        $invoice = $einvoice->getByIDOrder((int)$order->id, false);

        if (!$invoice->id || !$valid_order_state[$order->current_state]) {
            return '';
        }

        if (!isset($tr['document_type'])) {
            $tr['document_type'] = 'TD01';
        }

        if ($only_company) {
            $id_address_invoice = (int)$order->id_address_invoice;

            $address = new Address((int)$id_address_invoice);
            if (empty(trim($address->vat_number))) {
                return '';
            }
        }

        if (version_compare(_PS_VERSION_, '1.7.7', '<')) {
            $this->context->smarty->assign(array(
                'ei_module_dir' => _MODULE_DIR_,
                'ei_invoice_in_table' => (int)$ei_invoice_in_table,
                'order' => $order,
                'tr' => $tr,
            ));

            if (version_compare(_PS_VERSION_, '1.6', '<')) {
                return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/15/_get_xml_icon.tpl');
            } else {
                return $this->context->smarty->fetch(dirname(__FILE__).'/views/templates/admin/_get_xml_icon.tpl');
            }
        } else {
            return array(
                'order' => $order,
                'document_type' => $tr['document_type'],
            );
        }
    }

    public function hookActionCustomerAddressFormBuilderModifier($params)
    {
        if (!$this->active) {
            return;
        }

        $id_shop = $this->context->shop->id;

        $sdi_required = Configuration::get('EI_SDI_REQUIRED', null, null, $id_shop);
        $pec_required = Configuration::get('EI_PEC_REQUIRED', null, null, $id_shop);

        $id_address = isset($params['id']) ? (int)$params['id'] : null;
        $obj = new EIAddress($id_address);

        $formBuilder = $params['form_builder'];

        $formBuilder->add(
            'eisdi',
            \Symfony\Component\Form\Extension\Core\Type\TextType::class,
            [
                'label' => $this->l('SDI Code'),
                'required' => $sdi_required,
                'constraints' => [
                    new PrestaShop\PrestaShop\Core\ConstraintValidator\Constraints\CleanHtml(),
                    new \Symfony\Component\Validator\Constraints\Length([
                        'max' => 7,
                        'maxMessage' => $this->l('Max caracters allowed : 7'),
                    ]),
                ],
            ]
        );

        $params['data']['eisdi'] = Tools::strtoupper((string)$obj->sdi_code);

        $formBuilder->add(
            'eipec',
            PrestaShopBundle\Form\Admin\Type\EmailType::class,
            [
                'label' => $this->l('PEC Address'),
                'required' => $pec_required,
                'constraints' => [
                    new PrestaShop\PrestaShop\Core\ConstraintValidator\Constraints\CleanHtml(),
                ],
            ]
        );

        $params['data']['eipec'] = (string)$obj->pec_email;

        $formBuilder->add(
            'eipa',
            PrestaShopBundle\Form\Admin\Type\SwitchType::class,
            [
                'label' => $this->l('Public Administration'),
                'required' => false,
            ]
        );

        $params['data']['eipa'] = ((int)$obj->is_pa == 1 ? true : false);

        $formBuilder->setData($params['data']);
        unset($obj);
    }

    public function hookActionAdminAddressesFormModifier($params)
    {
        $switch = 'radio';
        if (version_compare(_PS_VERSION_, '1.6', '>=') === true) {
            $switch = 'switch';
        }

        foreach ($params['fields'][0]['form']['input'] as $key => $value) {
            if ($value['name'] == 'vat_number') {
                break;
            }
        }

        $part1 = array_slice($params['fields'][0]['form']['input'], 0, $key + 1);
        $part2 = array_slice($params['fields'][0]['form']['input'], $key + 1);

        $fields = array(
            array(
                'type' => 'text',
                'label' => $this->l('PEC Email'),
                'name' => 'eipec',
                'prefix' => "<i class='icon-envelope-o'></i>",
                'class' => 'fixed-width-xxl',
                'hint' => $this->l('Invalid characters:').' <>;=#{}',
            ),
            array(
                'type' => 'text',
                'label' => $this->l('SDI Code'),
                'name' => 'eisdi',
                'class' => 'fixed-width-xxl',
                'hint' => $this->l('Invalid characters:').' <>;=#{}',
            ),
            array(
                'type' => $switch,
                'label' => $this->l('Public Administration'),
                'name' => 'eipa',
                'class' => 't',
                'is_bool' => true,
                'values' => array(
                    array(
                        'id' => 'active_on',
                        'value' => 1,
                        'label' => $this->l('Yes')
                    ),
                    array(
                        'id' => 'active_off',
                        'value' => 0,
                        'label' => $this->l('No')
                    )
                ),
            ),
        );

        $params['fields'][0]['form']['input'] = array_merge($part1, $fields, $part2);

        if (version_compare(_PS_VERSION_, '1.7', '>=')) {
            $id_address = (int)$params['object']->id;
        } else {
            $id_address = (int)Tools::getValue('id_address');
        }
        $obj = new EIAddress($id_address);

        $params['fields_value']['eisdi'] = Tools::strtoupper((string)$obj->sdi_code);
        $params['fields_value']['eipec'] = (string)$obj->pec_email;
        $params['fields_value']['eipa'] = (int)$obj->is_pa;
        unset($obj);
    }

    public function hookDisplayAdminProductsExtra($params)
    {
        if (!isset($params['id_product'])) {
            $id_product = (int)Tools::getValue('id_product');
        } else {
            $id_product = (int)$params['id_product'];
        }

        $ei_options = EIProductOptions::getProductOptions((int)$id_product);

        if (version_compare(_PS_VERSION_, '1.7', '>=') === true) {
            $this->context->controller->addJQueryPlugin('select2');

            $tpl = $this->context->smarty->createTemplate(
                dirname(__FILE__).'/views/templates/hook/product_extra.tpl'
            );
        } else {
            $tpl = $this->context->smarty->createTemplate(
                dirname(__FILE__).'/views/templates/hook/16/product_extra.tpl'
            );
        }

        $tax_nature = array(
            array('id' => '', 'name' => $this->l('-- Global default --')),
            array('id' => 'N1', 'name' => $this->l('N1 - Escluse ex art.15')),
            array('id' => 'N2', 'name' => $this->l('N2 - Non soggette')),
            array('id' => 'N2.1', 'name' => $this->l('N2.1 - Non soggette ad IVA ai sensi degli artt. da 7 a 7-septies del DPR 633/72')),
            array('id' => 'N2.2', 'name' => $this->l('N2.2 - Non soggette - altri casi')),
            array('id' => 'N3', 'name' => $this->l('N3 - Non imponibili')),
            array('id' => 'N3.1', 'name' => $this->l('N3.1 - Non Imponibili - esportazioni')),
            array('id' => 'N3.2', 'name' => $this->l('N3.2 - Non Imponibili - cessioni intracomunitarie')),
            array('id' => 'N3.3', 'name' => $this->l('N3.3 - Non Imponibili - cessioni verso San Marino')),
            array('id' => 'N3.4', 'name' => $this->l('N3.4 - Non Imponibili - operazioni assimilate alle cessioni all\'esportazione')),
            array('id' => 'N3.5', 'name' => $this->l('N3.5 - Non Imponibili - a seguito di dichiarazioni d\'intento')),
            array('id' => 'N3.6', 'name' => $this->l('N3.6 - Non Imponibili - altre operazioni che non concorrono alla formazione del plafond')),
            array('id' => 'N4', 'name' => $this->l('N4 - Esenti')),
            array('id' => 'N5', 'name' => $this->l('N5 - Regime del margine / IVA non esposta in fattura')),
            array('id' => 'N6', 'name' => $this->l('N6 - Inversione contabile (reverse charge)')),
            array('id' => 'N6.1', 'name' => $this->l('N6.1 - Inversione contabile - cessione di rottami e altri materiali di recupero')),
            array('id' => 'N6.2', 'name' => $this->l('N6.2 - Inversione contabile - cessione di oro e argento puro')),
            array('id' => 'N6.3', 'name' => $this->l('N6.3 - Inversione contabile - subappalto nel settore edile')),
            array('id' => 'N6.4', 'name' => $this->l('N6.4 - Inversione contabile - cessione di fabbricati')),
            array('id' => 'N6.5', 'name' => $this->l('N6.5 - Inversione contabile - cessione di telefoni cellulari')),
            array('id' => 'N6.6', 'name' => $this->l('N6.6 - Inversione contabile - cessione di prodotti elettronici')),
            array('id' => 'N6.7', 'name' => $this->l('N6.7 - Inversione contabile - prestazioni comparto edile e settori connessi')),
            array('id' => 'N6.8', 'name' => $this->l('N6.8 - Inversione contabile - operazioni settore energetico')),
            array('id' => 'N6.9', 'name' => $this->l('N6.9 - Inversione contabile - altri casi')),
            array('id' => 'N7', 'name' => $this->l('N7 – IVA assolta in altro stato UE; prestazione di servizi di telecomunicazioni, teleradiodiffusione ed elettronici')),
        );

        $tpl->assign(array(
            'id_product' => (int)$id_product,
            'tax_nature' => $tax_nature,
            'ei_options' => $ei_options,
            'ei_back_link' => $this->context->link->getAdminLink('AdminProducts'),
        ));

        return $tpl->fetch();
    }

    public function hookActionProductUpdate($params)
    {
        if (!isset($params['id_product'])) {
            $id_product = (int)Tools::getValue('id_product');
        } else {
            $id_product = (int)$params['id_product'];
        }
        if (!$id_product) {
            return false;
        }

        $ei_exemption_nature = (string)Tools::getValue('ei_exemption_nature');
        $ei_no_breakdown = (int)Tools::getValue('ei_no_breakdown');
        $ei_medical_type = (int)Tools::getValue('ei_medical_type');
        $ei_medical_ref = (string)Tools::getValue('ei_medical_ref');

        $ei_options = new EIProductOptions();
        $ei_custom_exist = $ei_options::existsProductOptions((int)$id_product);

        if ($ei_custom_exist) {
            $ei_options = new $ei_options((int)$id_product);
        }

        $ei_options->id = (int)$id_product;
        $ei_options->id_product = (int)$id_product;
        $ei_options->exemption_nature = (string)$ei_exemption_nature;
        $ei_options->no_breakdown = (string)$ei_no_breakdown;
        $ei_options->medical_type = (int)$ei_medical_type;
        $ei_options->medical_ref = (string)$ei_medical_ref;

        if (!$ei_exemption_nature &&
            !$ei_no_breakdown &&
            !$ei_medical_type &&
            !$ei_medical_ref) {
            $ei_options->delete();
        } else {
            if ($ei_custom_exist) {
                $ei_options->update();
            } else {
                $ei_options->add();
            }
        }
    }

    public function hookActionInvoiceNumberFormatted($params)
    {
        if (!isset($params['OrderInvoice'])) {
            return null;
        }

        $order = $params['OrderInvoice'];

        $einvoice = new EIClass();
        $invoice = $einvoice->getByIDOrder((int)$order->id_order);

        if (isset($invoice) && $invoice) {
            return (in_array($invoice->document_type, array('TD01', 'TD24', 'TD25')) ? (string)$invoice->invoice_number_formatted : (string)$invoice->slip_number_formatted);
        } else {
            return null;
        }
    }

    public function hookDisplayPDFInvoice($params)
    {
//        $object = $params['object'];
//
//        $params['object'] = $object;
//
//        return $params;
    }

    public function hookDisplayInvoiceLegalFreeText($params)
    {
        if (!isset($params['order'])) {
            return null;
        }

        $order = $params['order'];

        $einvoice = new EIClass();
        $invoice = $einvoice->getByIDOrder((int)$order->id);

        if (isset($invoice) && $invoice) {
            return Configuration::get('EI_INVOICE_LEGAL_FREE_TEXT', (int) Context::getContext()->language->id, null, (int) $params['order']->id_shop);
        } else {
            return null;
        }
    }

    public function hookAddWebserviceResources($params)
    {
        if (Module::isEnabled('einvoice')) {
            $eidef = array(
                'eipec' => array('type' => ObjectModel::TYPE_STRING, 'validate' => 'isGenericName'),
                'eisdi' => array('type' => ObjectModel::TYPE_STRING, 'validate' => 'isGenericName'),
                'eipa' => array('type' => ObjectModel::TYPE_INT, 'validate' => 'isUnsignedInt'),
            );
            Address::$definition['fields'] = array_merge(Address::$definition['fields'], $eidef);
            ksort(Address::$definition['fields']);
        }
        return true;
    }

    public function hookActionAdminAddressesControllerSaveAfter($params)
    {
//        $sdi = (string)Tools::getValue('eisdi');
//        $pec = (string)Tools::getValue('eipec');
//        $pa = (int)Tools::getValue('eipa');
//
//        $params['object']->id = (int)$params['return']->id;
//        $params['object']->eisdi = (string)$sdi;
//        $params['object']->eipec = (string)$pec;
//        $params['object']->eipa = (int)$pa;
//
//        $this->setAddressParams($params);
    }

    public function hookActionAfterUpdateCustomerAddressFormHandler($params)
    {
        if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
            if (!isset($params['object'])) {
                $params['object'] = (object)null;
            }

            $params['object']->id = (int)$params['id'];
            $params['object']->eisdi = isset($params['form_data']['eisdi']) ? (string)$params['form_data']['eisdi'] : '';
            $params['object']->eipec = isset($params['form_data']['eipec']) ? (string)$params['form_data']['eipec'] : '';
            $params['object']->eipa = isset($params['form_data']['eipa']) ? (int)$params['form_data']['eipa'] : 0;

            $this->setAddressParams($params);
        }
    }

    public function hookActionAfterCreateCustomerAddressFormHandler($params)
    {
        if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
            if (!isset($params['object'])) {
                $params['object'] = (object)null;
            }

            $params['object']->id = (int)$params['id'];
            $params['object']->eisdi = isset($params['form_data']['eisdi']) ? (string)$params['form_data']['eisdi'] : '';
            $params['object']->eipec = isset($params['form_data']['eipec']) ? (string)$params['form_data']['eipec'] : '';
            $params['object']->eipa = isset($params['form_data']['eipa']) ? (int)$params['form_data']['eipa'] : 0;

            $this->setAddressParams($params);
        }
    }

    public function hookActionSubmitCustomerAddressForm($params)
    {
        if (!isset($params['address'])) {
            return false;
        }
        if (!isset($params['object'])) {
            $params['object'] = $params['address'];
        }
        $this->setAddressParams($params);
    }

    public function hookActionObjectCustomerAddressAddAfter($params)
    {
        $sdi = (string)Tools::getValue('eisdi');
        $pec = (string)Tools::getValue('eipec');
        $pa = (int)Tools::getValue('eipa');

        $params['object']->eisdi = (string)$sdi;
        $params['object']->eipec = (string)$pec;
        $params['object']->eipa = (int)$pa;

        $this->setAddressParams($params);
    }

    public function hookActionObjectCustomerAddressUpdateAfter($params)
    {
        $sdi = (string)Tools::getValue('eisdi');
        $pec = (string)Tools::getValue('eipec');
        $pa = (int)Tools::getValue('eipa');

        $params['object']->eisdi = (string)$sdi;
        $params['object']->eipec = (string)$pec;
        $params['object']->eipa = (int)$pa;

        $this->setAddressParams($params);
    }

    public function hookActionObjectAddressAddAfter($params)
    {
        $customer_address = Tools::getValue('customer_address');
        if (isset($customer_address) && !empty($customer_address)) {
            $params['object']->eisdi = (string)$customer_address['eisdi'];
            $params['object']->eipec = (string)$customer_address['eipec'];
            $params['object']->eipa = (int)$customer_address['eipa'];
        } else {
            if (version_compare(_PS_VERSION_, '1.7', '<')) {
                $params['object']->eisdi = (string)Tools::getValue('eisdi');
                $params['object']->eipec = (string)Tools::getValue('eipec');
                $params['object']->eipa = (int)Tools::getValue('eipa');
            }
        }
        $this->setAddressParams($params);
    }

    public function hookActionObjectAddressUpdateAfter($params)
    {
        if (isset($params['object']) && !$params['object']->deleted) {
            $customer_address = Tools::getValue('customer_address');
            if (isset($customer_address) && !empty($customer_address)) {
                $params['object']->eisdi = (string)$customer_address['eisdi'];
                $params['object']->eipec = (string)$customer_address['eipec'];
                $params['object']->eipa = (int)$customer_address['eipa'];
            } else {
                if (version_compare(_PS_VERSION_, '1.7', '<')) {
                    $params['object']->eisdi = (string)Tools::getValue('eisdi');
                    $params['object']->eipec = (string)Tools::getValue('eipec');
                    $params['object']->eipa = (int)Tools::getValue('eipa');
                }
            }
            $this->setAddressParams($params);
        }
    }

    public function hookActionObjectAddressDeleteAfter($params)
    {
        $id_address = (int)$params['object']->id;
        $address = new Address((int)$id_address);
        if (!$address->isUsed()) {
            $eiaddress = new EIAddress($id_address);
            $eiaddress->delete();
        }
    }

    public function hookActionOrderSlipAdd($params)
    {
        if (!$this->active) {
            return;
        }

        $order = $params['order'];

        if (!isset($order)) {
            return;
        }

        $id_order = (int)$order->id;

        if ((int)$order->invoice_number) {
            $eiclass = new EIClass();
            $eiclass = $eiclass->getByIDOrder((int)$id_order, true);

            if (!isset($eiclass->id) || !$eiclass->id) {
                $result = $eiclass->makeInvoice($id_order, true);
                if (is_object($result)) {
                    $eiclass->setInvoiceStatus($id_order, false, 'REFUND');
                }
            }
        }
        return true;
    }

    private function setAddressParams($params)
    {
        if (!$this->active) {
            return;
        }

        if (!$params['object']->id) {
            return;
        }

        $datas = array();

        if (isset($this->context->controller->controller_type) && $this->context->controller->controller_type != 'admin') {
            $opc_onepagecheckoutps_enabled = (bool)Module::isEnabled('onepagecheckoutps');
            if ($opc_onepagecheckoutps_enabled) {
                if (Tools::getIsset('fields')) {
                    $fields = Tools::jsonDecode(Tools::getValue('fields'));
                    if (isset($fields)) {
                        $this->writeLog($fields);
                        foreach ($fields as $field) {
                            if ((string)$field->object == 'delivery' || (string)$field->object == 'invoice') {
                                if ((string)$field->name == 'ei_sdi' || (string)$field->name == 'eisdi') {
                                    $params['object']->eisdi = (string)$field->value;
                                }
                                if ((string)$field->name == 'ei_pec' || (string)$field->name == 'eipec') {
                                    $params['object']->eipec = (string)$field->value;
                                }
                                if ((string)$field->name == 'ei_pa' || (string)$field->name == 'eipa') {
                                    $params['object']->eipa = (int)$field->value;
                                }
                            }
                        }

                        $datas[$params['object']->id] = array(
                            'eisdi' => isset($params['object']->eisdi) ? (string)$params['object']->eisdi : '',
                            'eipec' => isset($params['object']->eipec) ? (string)$params['object']->eipec : '',
                            'eipa' => isset($params['object']->eipa) ? (int)$params['object']->eipa : 0
                        );
                    }
                } elseif (Tools::getValue('action') == 'placeOrder') {
                    return false;
                }
            }

            $opc_onepagecheckout_enabled = (bool)Module::isEnabled('onepagecheckout');
            if ($opc_onepagecheckout_enabled) {
                if (Tools::getIsset('fields')) {
                    $fields = Tools::jsonDecode(Tools::getValue('fields'));
                    if (isset($fields)) {
                        foreach ($fields as $field) {
                            if ((string)$field->object == 'invoice' && ((string)$field->name == 'ei_sdi' || (string)$field->name == 'eisdi')) {
                                $params['object']->eisdi = (string)$field->value;
                            }
                            if ((string)$field->object == 'invoice' && ((string)$field->name == 'ei_pec' || (string)$field->name == 'eipec')) {
                                $params['object']->eipec = (string)$field->value;
                            }
                            if ((string)$field->object == 'invoice' && ((string)$field->name == 'ei_pa' || (string)$field->name == 'eipa')) {
                                $params['object']->eipa = (int)$field->value;
                            }
                        }

                        $datas[$params['object']->id] = array(
                            'eisdi' => isset($params['object']->eisdi) ? (string)$params['object']->eisdi : '',
                            'eipec' => isset($params['object']->eipec) ? (string)$params['object']->eipec : '',
                            'eipa' => isset($params['object']->eipa) ? (int)$params['object']->eipa : 0
                        );
                    }
                } elseif (Tools::getValue('action') == 'placeOrder') {
                    return false;
                }
            }

            $opc_thecheckout_enabled = (bool)Module::isEnabled('thecheckout');
            if ($opc_thecheckout_enabled) {
                if (Tools::getIsset('action') == 'modifyAccountAndAddress' && Tools::getIsset('trigger') == 'thecheckout-confirm') {
                    $fields = explode('&', (string)Tools::getValue('invoice'));
                    if (isset($fields)) {
                        foreach ($fields as $field) {
                            $parts = explode('=', (string)$field);
                            if ($parts[0] == 'eisdi') {
                                $params['object']->eisdi = (string)urldecode($parts[1]);
                            }
                            if ($parts[0] == 'eipec') {
                                $params['object']->eipec = (string)urldecode($parts[1]);
                            }
                            if ($parts[0] == 'eipa') {
                                $params['object']->eipa = (int)$parts[1];
                            }
                        }

                        $datas[$params['object']->id] = array(
                            'eisdi' => isset($params['object']->eisdi) ? (string)$params['object']->eisdi : '',
                            'eipec' => isset($params['object']->eipec) ? (string)$params['object']->eipec : '',
                            'eipa' => isset($params['object']->eipa) ? (int)$params['object']->eipa : 0
                        );
                    }
                }
            }

            $supercheckout_enabled = Module::isEnabled('supercheckout');
            if ($supercheckout_enabled) {
                $use_for_invoice = (string)Tools::getValue('use_for_invoice');

                if (Tools::getIsset('shipping_address')) {
                    $shipping_address = Tools::getValue('shipping_address');
                    $datas[$params['object']->id] = array(
                        'eisdi' => isset($shipping_address['eisdi']) ? (string)$shipping_address['eisdi'] : '',
                        'eipec' => isset($shipping_address['eipec']) ? (string)$shipping_address['eipec'] : '',
                        'eipa' => 0
                    );

                    if ($use_for_invoice != 'on') {
                        $payment_address = Tools::getValue('payment_address');
                        $datas[$params['object']->id] = array(
                            'eisdi' => isset($payment_address['eisdi']) ? (string)$payment_address['eisdi'] : '',
                            'eipec' => isset($payment_address['eipec']) ? (string)$payment_address['eipec'] : '',
                            'eipa' => 0
                        );
                    }

                    //$params['object']->eisdi = (string)$payment_address['eisdi'];
                    //$params['object']->eipec = (string)$payment_address['eipec'];
                    //$params['object']->eipa = 0;
                }
            }

            $spstepcheckout_enabled = Module::isEnabled('spstepcheckout');
            if ($spstepcheckout_enabled) {
                $datas[$params['object']->id] = array(
                    'eisdi' => Tools::getIsset('invoice_eisdi') ? (string)Tools::getValue('invoice_eisdi') : '',
                    'eipec' => Tools::getIsset('invoice_eipec') ? (string)Tools::getValue('invoice_eipec') : '',
                );
                //$params['object']->eisdi = (string)Tools::getValue('invoice_eisdi');
                //$params['object']->eipec = (string)Tools::getValue('invoice_eipec');
            }

            $etsonepagecheckout_enabled = Module::isEnabled('ets_onepagecheckout');
            if ($etsonepagecheckout_enabled) {
                if (Tools::getIsset('use_another_address_for_invoice') && (int)Tools::getValue('use_another_address_for_invoice') == 1) {
                    $datas[$params['object']->id] = array(
                        'eisdi' => (string)Tools::getValue('invoice_address')['eisdi'],
                        'eipec' => (string)Tools::getValue('invoice_address')['eipec'],
                    );
                } else {
                    $datas[$params['object']->id] = array(
                        'eisdi' => (string)Tools::getValue('shipping_address')['eisdi'],
                        'eipec' => (string)Tools::getValue('shipping_address')['eipec'],
                    );
                }
            }
        }

        if (empty($datas)) {
            $datas[$params['object']->id] = array(
                'eisdi' => isset($params['object']->eisdi) ? (string)$params['object']->eisdi : '',
                'eipec' => isset($params['object']->eipec) ? (string)$params['object']->eipec : '',
                'eipa' => isset($params['object']->eipa) ? (int)$params['object']->eipa : 0
            );
        }

        foreach ($datas as $id_address => $data) {
            //$id_address = (int)$params['object']->id;
            //$sdi = trim((string)$params['object']->eisdi);
            //$pec = trim((string)$params['object']->eipec);
            //$pa = (int)$params['object']->eipa;

            if (!$id_address) {
                continue;
            }

            $sdi = isset($data['eisdi']) ? trim((string)$data['eisdi']) : '';
            $pec = isset($data['eipec']) ? trim((string)$data['eipec']) : '';
            $pa = isset($data['eipa']) ? (int)$data['eipa'] : 0;

            if (!$pa && empty($sdi)) {
                $address = new Address((int)$id_address);
                if (isset($address) && $address->id) {
                    $country = new Country((int)$address->id_country);
                    if (isset($country) && (string)$country->iso_code != 'IT') {
                        if (!empty($address->company) || !empty($address->vat_number)) {
                            $sdi = 'XXXXXXX';
                        } else {
                            $sdi = '0000000';
                        }
                    } else {
                        $sdi = '0000000';
                    }
                }
            }

            $eiaddress = new EIAddress((int)$id_address);
            $eiaddress->id_address = (int)$id_address;
            $eiaddress->sdi_code = Tools::strtoupper((string)$sdi);
            $eiaddress->pec_email = (string)$pec;
            $eiaddress->is_pa = (int)$pa;
            $eiaddress->save();
        }
    }

    public function ajaxProcessfixhook()
    {
        if (version_compare(_PS_VERSION_, '1.7', '<')) {
            if ($this->existHooks()) {
                $this->uninstallHooks();
            }
            if ($this->installHooks()) {
                if ($this->copyOverrideTemplate()) {
                    die(Tools::jsonEncode(array('success' => true, 'text' => $this->l('Hook installed successfully'))));
                } else {
                    die(Tools::jsonEncode(array('success' => false, 'error' => true, 'text' => $this->l('Failed to install hook'))));
                }
            } else {
                die(Tools::jsonEncode(array('success' => false, 'error' => true, 'text' => $this->l('Failed to install hook'))));
            }
        } else {
            die(Tools::jsonEncode(array('success' => true, 'text' => $this->l('Hook is not required for 1.7'))));
        }
    }

    public function writeLog($string)
    {
        $file = fopen(_PS_MODULE_DIR_.'einvoice/logs/log-'.date('Ymd').'.txt', 'a');

        if (is_object($string)) {
            $string = (array)$string;
        }

        if (is_array($string)) {
            if (!empty($string)) {
                $string = '['.date('Y-m-d H:i:s').'] '.print_r($string, true);
                fwrite($file, $string."\r\n");
            }
        } else {
            if (!empty($string)) {
                $string = '['.date('Y-m-d H:i:s').'] '.$string;
                fwrite($file, $string."\r\n");
            }
        }
        fclose($file);
    }

    public function clearLogs($file = null)
    {
        $folder = _PS_MODULE_DIR_.'einvoice/logs/';
        $force = 0;
        if (isset($file)) {
            $log_files = array($file);
            $force = 1;
        } else {
            $log_files = array_diff(scandir($folder), array('..', '.', 'index.php'));
        }
        if (isset($log_files) && count($log_files) > 0) {
            $log_files = array_values($log_files);
            foreach ($log_files as $log_file) {
                $file = pathinfo($log_file, PATHINFO_FILENAME);
                $file = explode('-', $file);
                if (isset($file) && is_numeric($file[1])) {
                    $date = DateTime::createFromFormat('Ymd', $file[1]);
                    $diff = (time() - strtotime($date->format('Y-m-d'))) / 86400;
                    if ($force || (int)$diff > 15) {
                        unlink($folder.'log-'.$date->format('Ymd').'.txt');
                        if ($force) {
                            $this->writeLog('INFO: Log cleared');
                        }
                    }
                }
            }
        }
        return 1;
    }

    public function writeFile($filename, $str)
    {
        $file = fopen(_PS_MODULE_DIR_.'einvoice/'.$filename, 'w');
        fwrite($file, $str);
        fclose($file);
    }
}
