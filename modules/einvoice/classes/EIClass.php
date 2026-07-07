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

class EIClass extends ObjectModel
{
    /** @var int id */
    public $id;

    /** @var int id_shop */
    public $id_shop;

    /** @var int id_order */
    public $id_order;

    /** @var string progressive */
    public $progressive;

    /** @var int invoice_number */
    public $invoice_number;

    /** @var string invoice_number_formatted */
    public $invoice_number_formatted;

    /** @var datetime invoice_date */
    public $invoice_date;

    /** @var int slip_number */
    public $slip_number;

    /** @var string slip_number_formatted */
    public $slip_number_formatted;

    /** @var datetime slip_date */
    public $slip_date;

    /** @var string type */
    public $type;

    /** @var string document_type */
    public $document_type;

    /** @var string filename */
    public $filename;

    /** @var string filename_signed */
    public $filename_signed;

    /** @var datetime date_sent */
    public $date_sent;

    /** @var string status */
    public $status;

    /** @var int archived */
    public $archived;

    /** @var string note */
    public $note;

    /** @var datetime date_add */
    public $date_add;

    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'einvoice',
        'primary' => 'id_invoice',
        'fields' => array(
            'id_shop'                   => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'),
            'id_order'                  => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt', 'required' => true),
            'progressive'               => array('type' => self::TYPE_STRING, 'validate' => 'isString', 'required' => true),
            'invoice_number'            => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'),
            'invoice_number_formatted'  => array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'invoice_date'              => array('type' => self::TYPE_DATE, 'allow_null' => true),
            'slip_number'               => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'),
            'slip_number_formatted'     => array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'slip_date'                 => array('type' => self::TYPE_DATE, 'allow_null' => true),
            'type'                      => array('type' => self::TYPE_STRING, 'validate' => 'isString', 'required' => true),
            'document_type'             => array('type' => self::TYPE_STRING, 'validate' => 'isString', 'required' => true),
            'filename'                  => array('type' => self::TYPE_STRING, 'validate' => 'isString', 'required' => true),
            'filename_signed'           => array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'date_sent'                 => array('type' => self::TYPE_DATE, 'allow_null' => true),
            'status'                    => array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'archived'                  => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'),
            'note'                      => array('type' => self::TYPE_STRING, 'validate' => 'isString'),
            'date_add'                  => array('type' => self::TYPE_DATE, 'validate' => 'isDate'),
        ),
    );

    public function __construct($id_invoice = null)
    {
        parent::__construct($id_invoice);

        if ($this->date_sent == '0000-00-00 00:00:00') {
            unset($this->date_sent);
        }

//        if (isset($is_slip)) {
//            if (!isset($this->context)) {
//                $this->context = Context::getContext();
//            }
//            $id_shop = (int)$this->context->shop->id;
//
//            $type = 'TD01';
//            if ($is_slip) {
//                $type = 'TD04';
//            }
//
//            $row = Db::getInstance()->getRow('
//                SELECT *
//                FROM `'._DB_PREFIX_.'einvoice`
//                WHERE `id_shop` = '.(int)$id_shop.'
//                AND `id_invoice` = '.(int)$id_invoice.'
//                AND `document_type` = \''.(string)$type.'\'');
//
//            if (isset($row) && $row) {
//                foreach (self::$definition['fields'] as $key => $value) {
//                    if ((int)$value['type'] == (int)self::TYPE_INT) {
//                        $this->{$key} = (int)$row[$key];
//                    } elseif ((int)$value['type'] == (int)self::TYPE_STRING) {
//                        $this->{$key} = (string)$row[$key];
//                    } elseif ((int)$value['type'] == (int)self::TYPE_DATE) {
//                        $this->{$key} = (string)$row[$key];
//                    }
//                }
//            }
//        }
    }

    public function getByIDOrder($id_order, $is_slip = null)
    {
        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);

        $sql = 'SELECT `id_invoice`
            FROM `'._DB_PREFIX_.'einvoice`
            WHERE `id_shop` = '.(int)$id_shop.'
            AND `id_order` = '.(int)$id_order.' ';

        if (isset($is_slip)) {
            $type = '\'TD01\', \'TD24\', \'TD25\'';
            if ($is_slip) {
                $type = '\'TD04\'';
            }
            $sql .= 'AND `document_type` IN ('.(string)$type.') ';
        }

        $sql .= 'ORDER BY `id_invoice` DESC LIMIT 1 OFFSET 0';

        $res = Db::getInstance()->executeS($sql);

        $id_invoice = isset($res[0]) ? (int)$res[0]['id_invoice'] : 0;

        return new EIClass((int)$id_invoice);
    }

    public function getArchivedByIDOrder($id_order)
    {
        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);

        return Db::getInstance()->executeS('
            SELECT *
            FROM `'._DB_PREFIX_.'einvoice`
            WHERE `id_shop` = '.(int)$id_shop.'
            AND `id_order` = '.(int)$id_order.'
            AND `archived` = 1
            ORDER BY `id_invoice` DESC');
    }

    public static function getLastDocumentType($id_order)
    {
        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);

        $res = Db::getInstance()->executeS('SELECT `document_type`
            FROM `'._DB_PREFIX_.'einvoice`
            WHERE `id_shop` = '.(int)$id_shop.'
            AND `id_order` = '.(int)$id_order.'
            ORDER BY `id_invoice` DESC LIMIT 1 OFFSET 0');

        return isset($res[0]) ? (string)$res[0]['document_type'] : null;
    }

    public static function getOrderIDShop($id_order)
    {
        return (int)Db::getInstance()->getValue('
            SELECT `id_shop`
            FROM `'._DB_PREFIX_.'orders`
            WHERE `id_order` = '.(int)$id_order);
    }

    public static function getInvoiceStatus($id_invoice)
    {
        $context = Context::getContext();
        $id_shop = (int)$context->shop->id;

        return (string)Db::getInstance()->getValue('
            SELECT `status`
            FROM `'._DB_PREFIX_.'einvoice`
            WHERE `id_shop` = '.(int)$id_shop.'
            AND `id_invoice` = '.(int)$id_invoice);
    }

    public function setInvoiceStatus($id_order, $is_slip, $status)
    {
        $type = 'TD01';
        if ($is_slip) {
            $type = 'TD04';
        }

        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);

        return Db::getInstance(_PS_USE_SQL_SLAVE_)->execute('
            UPDATE `'._DB_PREFIX_.'einvoice`
            SET `status` = \''.(string)$status.'\', `archived` = 1
            WHERE `id_shop` = '.(int)$id_shop.'
            AND `id_order` = '.(int)$id_order.'
            AND `document_type` = \''.(string)$type.'\'
            AND `status` <> \'REFUND\'
            AND `archived` = 0');
    }

    public function setArchived()
    {
        return Db::getInstance()->execute('
            UPDATE `'._DB_PREFIX_.'einvoice`
            SET `archived` = 1
            WHERE `id_order` = '.(int)$this->id_order.'
            AND `id_invoice` <> '.(int)$this->id);
    }

    public static function getProgressive()
    {
        do {
            $progressive = self::getString();
            $exists = self::checkProgressive($progressive);
        } while ($exists);

        return $progressive;
    }

    private static function getString()
    {
        $patterns = array(
            '0123456789',
            'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
            'abcdefghijklmnopqrstuvwxyz'
        );

        $string = '';
        for ($i = 0; $i < 5; $i++) {
            $rand = mt_rand(0, 2);
            $patten = $patterns[$rand];
            $string .= $patten[mt_rand(0, Tools::strlen($patten) - 1)];
        }

        return $string;
    }

    private static function checkProgressive($string)
    {
        $context = Context::getContext();
        $id_shop = (int)$context->shop->id;

        $sql = 'SELECT COUNT(`id_invoice`) AS cnt
            FROM `'._DB_PREFIX_.'einvoice`
            WHERE `id_shop` = '.(int)$id_shop.'
            AND `progressive` = \''.pSQL($string).'\'';

        return (bool)Db::getInstance()->getValue($sql) > 0 ? true : false;
    }

    public static function getIDInvoiceByFilename($filename)
    {
        return (int)Db::getInstance()->getValue('
            SELECT `id_invoice`
            FROM `'._DB_PREFIX_.'einvoice`
            WHERE `filename` = \''.pSQL($filename).'\'');
//        return (int)Db::getInstance()->getValue('
//            SELECT `id_invoice`
//            FROM `'._DB_PREFIX_.'einvoice`
//            WHERE (CASE WHEN `type` = \'FPA12\' THEN `filename_signed`
//            WHEN `type` = \'FPR12\' THEN `filename` END) = \''.pSQL($filename).'\'');
    }

    public function checkDuplicateSignedFile($filename)
    {
        $id_shop = (int)EIClass::getOrderIDShop((int)$this->id_order);

        $sql = 'SELECT COUNT(`id_invoice`) AS cnt
            FROM `'._DB_PREFIX_.'einvoice`
            WHERE `id_shop` = '.(int)$id_shop.'
            AND `id_order` <> '.(int)$this->id_order.'
            AND `type` = \'FPA12\'
            AND `filename_signed` = \''.pSQL($filename).'\'';

        return (bool)Db::getInstance()->getValue($sql) > 0 ? true : false;
    }

    public function getReplyToAddress(&$sdi_pec)
    {
        $id_shop = (int)$this->getOrderIDShop((int)$this->id_order);

        $sql = 'SELECT DISTINCT er.`reply_to`
            FROM `'._DB_PREFIX_.'einvoice` e
            INNER JOIN `'._DB_PREFIX_.'einvoice_results` er ON er.`id_invoice` = e.`id_invoice`
            WHERE e.`id_shop` = '.(int)$id_shop.' AND e.`status` = \'ERROR\' 
            AND er.`id_invoice` = '.(int)$this->id.'
            ORDER BY er.`id_einvoice_result` DESC';

        $result = Db::getInstance()->getValue($sql);

        if (isset($result) && $result) {
            $sdi_pec = (string)$result;
            return true;
        } else {
            return false;
        }
    }

    public static function getCountries($idLang, $active = false, $containStates = false, $listStates = true)
    {
        $countries = array();

        $result = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
            SELECT cl.*,c.*, cl.`name` country, z.`name` zone
            FROM `'._DB_PREFIX_.'country` c 
            LEFT JOIN `'._DB_PREFIX_.'country_lang` cl ON (c.`id_country` = cl.`id_country` AND cl.`id_lang` = '.(int)$idLang.')
            LEFT JOIN `'._DB_PREFIX_.'zone` z ON (z.`id_zone` = c.`id_zone`)
            ORDER BY cl.name ASC');

        foreach ($result as $row) {
            $countries[$row['id_country']] = $row;
        }

        return $countries;
    }

    public static function getStatus($status, $ishtml = true)
    {
        $ei = Module::getInstanceByName('einvoice');

        $res = $ei->l('Unknow', 'eiclass');
        $bgcolor = '#e80000';
        $color = '#ffffff';

        if ($status == 'TOSIGN') {
            $res = $ei->l('To Sign', 'eiclass');
            $bgcolor = '#e3a02d';
            $color = '#ffffff';
        } elseif ($status == 'READY') {
            $res = $ei->l('Ready', 'eiclass');
            $bgcolor = '#00e800';
            $color = '#000000';
        } elseif ($status == 'SENT') {
            $res = $ei->l('Sent', 'eiclass');
            $bgcolor = '#e8e800';
            $color = '#000000';
        } elseif ($status == 'DISPOSED') {
            $res = $ei->l('Disposed', 'eiclass');
            $bgcolor = '#3350af';
            $color = '#ffffff';
        } elseif ($status == 'DELIVERY') {
            $res = $ei->l('Delivery', 'eiclass');
            $bgcolor = '#a8a8a8';
            $color = '#000000';
        } elseif ($status == 'REFUND') {
            $res = $ei->l('Refund', 'eiclass');
            $bgcolor = '#e80000';
            $color = '#ffffff';
        } elseif ($status == 'INVALID') {
            $res = $ei->l('Invalid', 'eiclass');
            $bgcolor = '#e80000';
            $color = '#ffffff';
        } elseif ($status == 'ERROR') {
            $res = $ei->l('Error', 'eiclass');
            $bgcolor = '#e80000';
            $color = '#ffffff';
        }

        if ($ishtml) {
            $html = '<span class="label color_field" style="text-transform:uppercase;font-weight:bold;background-color:'.(string)$bgcolor.';color:'.(string)$color.'">';
            $html .= $res;
            $html .= '</span>';

            return $html;
        } else {
            return $res;
        }
    }

    public function makeInvoice($id_order, $is_slip = false, $new = false)
    {
        if (!isset($this->context)) {
            $this->context = Context::getContext();
        }

        if (!$id_order) {
            return false;
        }

        $this->module = Module::getInstanceByName('einvoice');

        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);

        $logs = (int)Configuration::get('EI_MAIL_LOGS', null, null, $id_shop);

        if ($logs) {
            $this->module->writeLog('-----------------------');
            $this->module->writeLog('START Generating Invoice for order ID '.(int)$id_order);
        }

        //$id_shop = (int)$this->context->shop->id;
        $id_lang = (int)$this->context->language->id;
        //$id_default_lang = (int)Configuration::get('PS_LANG_DEFAULT', null, null, $id_shop);

        //$shop_name = (string)Configuration::get('PS_SHOP_NAME', null, null, $id_shop);
        //$shop_email = (string)Configuration::get('PS_SHOP_EMAIL', null, null, $id_shop);
        //$shop_details = (string)Configuration::get('PS_SHOP_DETAILS', null, null, $id_shop);
        $shop_addr = trim((string)Configuration::get('EI_SHOP_ADDR', null, null, $id_shop));
        //$shop_addr2 = (string)Configuration::get('PS_SHOP_ADDR2', null, null, $id_shop);
        $shop_code = trim((string)Configuration::get('EI_SHOP_ZIPCODE', null, null, $id_shop));
        $shop_city = trim((string)Configuration::get('EI_SHOP_CITY', null, null, $id_shop));
        $shop_id_country = (int)Configuration::get('EI_SHOP_COUNTRY_ID', null, null, $id_shop);
        $shop_id_state = (int)Configuration::get('EI_SHOP_STATE_ID', null, null, $id_shop);
        //$shop_phone = (string)Configuration::get('PS_SHOP_PHONE', null, null, $id_shop);
        //$shop_fax = (string)Configuration::get('PS_SHOP_FAX', null, null, $id_shop);

        $shop_country = new Country((int)$shop_id_country, (int)$id_lang);
        if (!$shop_country->id) {
            if ($logs) {
                $this->module->writeLog($this->module->l('Shop country has not set', 'eiclass'));
            }
            return $this->module->l('Shop country has not set', 'eiclass');
        }

        $shop_state = new State((int)$shop_id_state);
        if (!$shop_state->id) {
            if ($logs) {
                $this->module->writeLog($this->module->l('Shop state has not set', 'eiclass'));
            }
            return $this->module->l('Shop state has not set', 'eiclass');
        }

        //$shop_country_name = (string)$shop_country->name;
        $shop_country_code = (string)$shop_country->iso_code;
        //$shop_state_name = (string)$shop_state->name;
        $shop_state_code = (string)$shop_state->iso_code;

        $shop_dni = (string)Configuration::get('EI_DNI', null, null, $id_shop);
        $shop_vat_number = (string)Configuration::get('EI_VAT_NUMBER', null, null, $id_shop);
        if (empty($shop_dni) && empty($shop_vat_number)) {
            if ($logs) {
                $this->module->writeLog($this->module->l('Shop vat number or DNI has not set', 'eiclass'));
            }
            return $this->module->l('Shop vat number or DNI has not set', 'eiclass');
        }

        $shop_dni_vat_number = (string)$shop_vat_number;
        if ((string)$shop_vat_number != (string)$shop_dni) {
            $shop_dni_vat_number = (string)$shop_dni;
        }

        $order = new Order((int)$id_order);
        if (!$order->id) {
            if ($logs) {
                $this->module->writeLog($this->module->l('Invalid order', 'eiclass'));
            }
            return $this->module->l('Invalid order', 'eiclass');
        }
        if (!$order->hasInvoice()) {
            if ($logs) {
                $this->module->writeLog($this->module->l('No invoice for this order', 'eiclass'));
            }
            return $this->module->l('No invoice for this order', 'eiclass');
        }
        $address = new Address((int)$order->id_address_invoice);
        if (!$address->id) {
            if ($logs) {
                $this->module->writeLog($this->module->l('Invalid address', 'eiclass'));
            }
            return $this->module->l('Invalid address', 'eiclass');
        }

        $eiaddress_set = true;
        $eiaddress = new EIAddress((int)$address->id);
        if (isset($eiaddress) && $eiaddress->id_address) {
            $address->eisdi = Tools::strtoupper((string)$eiaddress->sdi_code);
            $address->eipec = (string)$eiaddress->pec_email;
        } else {
            $eiaddress_set = false;
        }

        $dummy_pec = (string)trim(Configuration::get('EI_DUMMY_PEC', null, null, $id_shop));

        $customer_pa = (int)$address->eipa;
        $customer_sdi = (string)$address->eisdi;
        $customer_pec = (string)$address->eipec;

        $currency = new Currency($order->id_currency);
        if (!$currency->id) {
            if ($logs) {
                $this->module->writeLog($this->module->l('Invalid currency', 'eiclass'));
            }
            return $this->module->l('Invalid currency', 'eiclass');
        }

        $country = new Country((int)$address->id_country, (int)$id_lang);
        if (!$country->id) {
            if ($logs) {
                $this->module->writeLog($this->module->l('Invalid country', 'eiclass'));
            }
            return $this->module->l('Invalid country', 'eiclass');
        }

        //$country_name = (string)$country->name;
        $country_iso_code = (string)$country->iso_code;

        $individual_firstname = trim((string)Configuration::get('EI_INDIVIDUAL_FIRSTNAME', null, null, $id_shop));
        $individual_lastname = trim((string)Configuration::get('EI_INDIVIDUAL_LASTNAME', null, null, $id_shop));
        $legal_company = trim((string)Configuration::get('EI_LEGAL_COMPANY', null, null, $id_shop));
        $contact_phone = trim((string)Configuration::get('EI_CONTACT_PHONE', null, null, $id_shop));
        $contact_fax = trim((string)Configuration::get('EI_CONTACT_FAX', null, null, $id_shop));
        $contact_email = trim((string)Configuration::get('EI_CONTACT_EMAIL', null, null, $id_shop));
        $admin_reference = trim((string)Configuration::get('EI_ADMINISTRATIVE_REFERENCE', null, null, $id_shop));

        $rea_office = trim((string)Configuration::get('EI_REA_OFFICE', null, null, $id_shop));
        $rea_number = trim((string)Configuration::get('EI_REA_NUMBER', null, null, $id_shop));
        $rea_share_capital = trim((string)Configuration::get('EI_REA_SHARE_CAPITAL', null, null, $id_shop));
        $rea_sole_shareholder = trim((string)Configuration::get('EI_REA_SOLE_SHAREHOLDER', null, null, $id_shop));
        $rea_liquidation = trim((string)Configuration::get('EI_REA_LIQUIDATION', null, null, $id_shop));

        $entity = trim((string)Configuration::get('EI_TAXABLE_ENTITY', null, null, $id_shop));
        $tax_regime = trim((string)Configuration::get('EI_TAX_REGIME', null, null, $id_shop));

        $fiscal_agent = (int)Configuration::get('EI_FISCAL_AGENT', null, null, $id_shop);
        $fiscal_agent_company = trim((string)Configuration::get('EI_AGENT_COMPANY', null, null, $id_shop));
        $fiscal_agent_vat = trim((string)Configuration::get('EI_AGENT_VAT_NUMBER', null, null, $id_shop));
        $fiscal_agent_dni = trim((string)Configuration::get('EI_AGENT_DNI', null, null, $id_shop));
        $fiscal_agent_firstname = trim((string)Configuration::get('EI_AGENT_FIRSTNAME', null, null, $id_shop));
        $fiscal_agent_lastname = trim((string)Configuration::get('EI_AGENT_LASTNAME', null, null, $id_shop));

        $intermediate = (int)Configuration::get('EI_INTERMEDIATE_THIRD_PARTY', null, null, $id_shop);
        $intermediate_company = trim((string)Configuration::get('EI_INTERMEDIATE_COMPANY', null, null, $id_shop));
        $intermediate_vat = trim((string)Configuration::get('EI_INTERMEDIATE_VAT_NUMBER', null, null, $id_shop));
        $intermediate_dni = trim((string)Configuration::get('EI_INTERMEDIATE_DNI', null, null, $id_shop));
        $intermediate_firstname = trim((string)Configuration::get('EI_INTERMEDIATE_FIRSTNAME', null, null, $id_shop));
        $intermediate_lastname = trim((string)Configuration::get('EI_INTERMEDIATE_LASTNAME', null, null, $id_shop));

        $payment_block = (int)Configuration::get('EI_INVOICE_PAYMENT_BLOCK', null, null, $id_shop);
        $payment_beneficiary = trim((string)Configuration::get('EI_BENEFICIARY', null, null, $id_shop));
        $payment_iban = trim((string)Configuration::get('EI_IBAN', null, null, $id_shop));
        $payment_method = (string)Configuration::get('EI_DEFAULT_PAYMENT_METHOD', null, null, $id_shop);
        $payment_modules = (array)Tools::jsonDecode(Configuration::get('EI_PAYMENT_METHODS', null, null, $id_shop));

        $doc_reference = (int)Configuration::get('EI_DOCUMENT_REFERENCE', null, null, $id_shop);
        $product_codtype = (string)Configuration::get('EI_PRODUCT_CODTYPE', null, null, $id_shop);

        $exemption_nature = (string)Configuration::get('EI_EXEMPTION_NATURE', null, null, $id_shop);
        $exemption_nature_no_it = (string)Configuration::get('EI_EXEMPTION_NATURE_NO_IT', null, null, $id_shop);
        $exemption_tax_value = trim((string)Configuration::get('EI_EXEMPTION_TAX_VALUE', null, null, $id_shop));
        $remove_special_chars = (int)Configuration::get('EI_REMOVE_SPECIAL_CHARS', null, null, $id_shop);
        $add_total_document_price = (int)Configuration::get('EI_INVOICE_TOTAL_DOCUMENT', null, null, $id_shop);
        //$invoice_general_discount = (int)Configuration::get('EI_INVOICE_GENERAL_DISCOUNT', null, null, $id_shop);
        $invoice_general_discount_inline = (int)Configuration::get('EI_INVOICE_GENERAL_DISCOUNT_INLINE', null, null, $id_shop);
        $only_company = (int)Configuration::get('EI_ONLY_COMPANY', null, null, $id_shop);
        $verify_dni = (int)Configuration::get('EI_VERIFY_DNI', null, null, $id_shop);
        $private_dni_fake = (int)Configuration::get('EI_PRIVATE_DNI_FAKE', null, null, $id_shop);
        $private_unknow_dni = (int)Configuration::get('EI_PRIVATE_UNKNOW_DNI', null, null, $id_shop);
        $tax_as_service = (int)Configuration::get('EI_TAX_AS_SERVICE', null, null, $id_shop);
        $tax_as_service_exemption_nature = (string)Configuration::get('EI_TAX_AS_SERVICE_EXEMPTION_NATURE', null, null, $id_shop);
        $tax_as_service_zone = (string)Configuration::get('EI_TAX_AS_SERVICE_ZONES', null, null, $id_shop);
        $additional_notes_type = (int)Configuration::get('EI_ADDITIONAL_NOTE_TYPE', null, null, $id_shop);
        $attach_pdf = (int)Configuration::get('EI_ATTACH_PDF_INVOICE', null, null, $id_shop);

        if ($only_company && empty(trim($address->vat_number))) {
            if ($logs) {
                $this->module->writeLog($this->module->l('Missing company vat number', 'eiclass'));
            }
            return $this->module->l('Missing company vat number', 'eiclass');
        }

        if (!empty($rea_office)) {
            if (empty($rea_number) || !is_numeric($rea_number)) {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Missing or wrong REA number', 'eiclass'));
                }
                return $this->module->l('Missing or wrong REA number', 'eiclass');
            }
            if (empty($rea_share_capital) || !is_numeric($rea_share_capital)) {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Missing or wrong Share Capital', 'eiclass'));
                }
                return $this->module->l('Missing or wrong Share Capital', 'eiclass');
            }
        }

        if (empty($exemption_tax_value)) {
            $exemption_tax_value = 0;
        } else {
            $exemption_tax_value = (float)str_replace(',', '.', $exemption_tax_value);
            if ($exemption_tax_value < 0) {
                $exemption_tax_value = 0;
            }
        }

        $use_tax_breakdown = false;
        $ps_tax_breakdown = false;
        $tax_breakdown = 0;

        //$precision = Context::getContext()->getComputingPrecision();

        if ((int)Configuration::get('PS_INVOICE_TAXES_BREAKDOWN', null, null, $id_shop)) {
            $use_tax_breakdown = true;
            $ps_tax_breakdown = true;
        } else {
            if (!(int)Configuration::get('PS_TAX', null, null, $id_shop)) {
                $use_tax_breakdown = true;

                if ($tax_breakdown = (int)Configuration::get('EI_TAX_BREAKDOWN', null, null, $id_shop)) {
                    $tax_breakdown = (float)EIClass::getTaxeRate((int)$tax_breakdown);
                } else {
                    if ($logs) {
                        $this->module->writeLog($this->module->l('Invalid tax breakdown value', 'eiclass'));
                    }
                    return $this->module->l('Invalid tax breakdown value', 'eiclass');
                }
            }
        }

        //$round_per_line = false;

        if ($tax_as_service) {
            $exemption_nature = $tax_as_service_exemption_nature;
            if (empty($tax_as_service_zone) || (!empty($tax_as_service_zone) && !in_array((int)$country->id_zone, explode(',', $tax_as_service_zone))) || (string)$country_iso_code == 'IT') {
                $exemption_nature = (string)Configuration::get('EI_EXEMPTION_NATURE', null, null, $id_shop);
                $tax_as_service = 0;
            }
        }

        //$order_invoice = EIClass::getInvoiceByNumber($order->invoice_number, $order->invoice_date);
        $order_invoice = EIClass::getInvoiceByOrder($order->id, $order->invoice_date);
        if (!$order_invoice->id) {
            if ($logs) {
                $this->module->writeLog($this->module->l('Invalid order invoice', 'eiclass'));
            }
            return $this->module->l('Invalid order invoice', 'eiclass');
        }

        if ($order->conversion_rate == 0) {
            $order->conversion_rate = 1;
        }

        $new_document = false;
        $last_document_type = EIClass::getLastDocumentType((int)$order->id);

        $eiclass = new EIClass();
        if (isset($last_document_type)) {
            if ((in_array($last_document_type, array('TD01', 'TD24', 'TD25')) && !$is_slip) || ($last_document_type == 'TD04' && $is_slip)) {
                $eiclass = $eiclass->getByIDOrder((int)$order->id, $is_slip);
            } else {
                $new_document = true;
                $eiclass->document_type = 'TD01';
            }
        } else {
            $eiclass = $eiclass->getByIDOrder((int)$order->id, $is_slip);
        }

        if (empty($eiclass->document_type)) {
            $eiclass->document_type = 'TD01';
        }

        $additional_notes = Tools::jsonDecode($eiclass->note);

        if (!isset($eiclass->invoice_date)) {
            $eiclass->invoice_date = $order->invoice_date;
        }
        $order_invoice_date = $eiclass->invoice_date;

        $invoice_number_formatted = null;
        if (!$is_slip) {
            $data = EIClass::getInvoiceNumber((int)$id_order);
            $ei_invoice_number = (int)$data['invoice_number'];
            $invoice_number_formatted = (string)$data['invoice_number_formatted'];

            if ($logs) {
                $this->module->writeLog('Get invoice number: '.$ei_invoice_number);
                $this->module->writeLog('Get formatted invoice number: '.$invoice_number_formatted);
            }
        } else {
            $data = EIClass::getCreditNoteNumber((int)$id_order);
            $ei_invoice_number = (string)$data['invoice_number'];
            $invoice_number_formatted = (string)$data['invoice_number_formatted'];
            $slip_number = (int)$data['slip_number'];
            $slip_number_formatted = (string)$data['slip_number_formatted'];
            $slip_date = $data['slip_date'];

            if ($logs) {
                $this->module->writeLog('Get invoice number: '.$ei_invoice_number);
                $this->module->writeLog('Get formatted invoice number: '.$invoice_number_formatted);
                $this->module->writeLog('Get slip number: '.$slip_number);
                $this->module->writeLog('Get formatted slip number: '.$slip_number_formatted);
            }
//            $order_slip = OrderSlip::getOrdersSlip((int)$order->id_customer, (int)$order->id);
//
//            if (!isset($order_slip[0])) {
//                return $this->module->l('Invalid order slip', 'eiclass');
//            }
//            $order_slip = (object)$order_slip[0];
//
//            $slip_number = (int)$order_slip->id_order_slip;
//            $slip_date = $order_slip->date_add;
        }

        if ((string)$country_iso_code == 'IT') {
            $state = new State((int)$address->id_state);
            if (!$state->id) {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Invalid state', 'eiclass'));
                }
                return $this->module->l('Invalid state', 'eiclass');
            }
            //$state_name = (string)$state->name;
            $state_iso_code = (string)$state->iso_code;
        }

        $address->dni = trim($address->dni);

        if ((int)$customer_pa == 1) {
            $invoice_type = 'FPA12';

            if ((string)$country_iso_code != 'IT') {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Cannot send PA invoice for not Italian customer', 'eiclass'));
                }
                return $this->module->l('Cannot send PA invoice for not Italian customer', 'eiclass');
            }

            if (empty($customer_sdi) && empty($customer_pec)) {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Invalid SDI / PEC for PA customer', 'eiclass'));
                }
                return $this->module->l('Invalid SDI / PEC for PA customer', 'eiclass');
            }

            if (($customer_sdi != '0000000' || $customer_sdi != '000000') && !empty($customer_pec)) {
                $customer_pec = '';
            }

            if (empty($customer_pec) && !empty($customer_sdi) && Tools::strlen($customer_sdi) != 6) {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Invalid SDI code format', 'eiclass'));
                }
                return $this->module->l('Invalid SDI code format', 'eiclass');
            }
        } else {
            $invoice_type = 'FPR12';

//            if ($private_dni_fake && empty($address->dni)) {
//                $fake_dni = $this->sanitize(Tools::strtoupper((string)$address->firstname.(string)$address->lastname));
//                if (Tools::strlen($fake_dni) < 16) {
//                    $fake_dni = str_pad($fake_dni, 16, '0', STR_PAD_RIGHT);
//                } elseif (Tools::strlen($fake_dni) > 16) {
//                    $fake_dni = Tools::substr($fake_dni, 0, 16);
//                }
//                $arrgender = array('M', 'F');
//                $rand_gender = (int)array_rand($arrgender);
//                $arrcomuni = array('F205', 'L219', 'A794', 'F257', 'D612', 'H501', 'F839', 'A662', 'D086', 'C351', 'G273', 'I452');
//                $rand_comune = (int)array_rand($arrcomuni);
//                $birth_date = $this->randomDate();
//                $codfisc = new CodFiscale();
//                $fake_valid_dni = (string)$codfisc->calcola((string)$address->firstname, (string)$address->lastname, $arrgender[$rand_gender], $birth_date, $arrcomuni[$rand_comune]);
//
//                //$address->dni = (string)$fake_dni;
//                //$address->update();
//            }

            if ((string)$country_iso_code == 'IT') {
//                if ((empty($customer_sdi) && !empty($customer_pec)) || ($private_dni_fake && empty($customer_sdi) && empty($customer_pec))) {
                if (empty($dummy_pec)) {
                    if (empty($customer_sdi) && !empty($customer_pec)) {
                        $customer_sdi = '0000000';
                    }
                } else {
                    if (empty($customer_sdi)) {
                        $customer_sdi = '0000000';
                    }
                    if ($customer_sdi == '0000000' && empty($customer_pec)) {
                        $customer_pec = (string)$dummy_pec;
                    }
                }
                if ($customer_sdi != '0000000' && !empty($customer_pec)) {
                    $customer_pec = '';
                }
            } else {
                if (!empty($address->company) || !empty($address->vat_number)) {
                    $tax_breakdown = 0;
                }
                $exemption_nature = $exemption_nature_no_it;
                $customer_sdi = 'XXXXXXX';
            }

            if (empty($customer_sdi) && empty($customer_pec)) {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Missing SDI / PEC', 'eiclass'));
                }
                return $this->module->l('Missing SDI / PEC', 'eiclass');
            }
            if (empty($customer_pec) && !empty($customer_sdi) && Tools::strlen($customer_sdi) != 7) {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Invalid SDI code format', 'eiclass'));
                }
                return $this->module->l('Invalid SDI code format', 'eiclass');
            }
        }

        if (!$eiaddress_set) {
            $eiaddress->id_address = (int)$address->id;
            $eiaddress->sdi_code = Tools::strtoupper(trim((string)$customer_sdi));
            $eiaddress->save();
        }

        // INIZIO

        $invoice = new FatturaElettronica((string)$invoice_type);
        $invoice->addBody(0);

        $invoice->setValues('IdTrasmittente', array(
            'IdCodice' => trim((string)$shop_dni_vat_number),
            'IdPaese' => trim((string)$shop_country_code)
        ));

        if ((int)$doc_reference == 1) {
            $invoice->setValue('ProgressivoInvio', (string)$order->id);
        } else {
            $invoice->setValue('ProgressivoInvio', (string)$this->purify($order->reference));
        }

        $invoice->setValue('CodiceDestinatario', trim((string)$customer_sdi));

        if (!empty($contact_phone)) {
            $invoice->setValue('ContattiTrasmittente/Telefono', $this->convertPhone((string)$contact_phone));
        }
        if (!empty($contact_email)) {
            $invoice->setValue('ContattiTrasmittente/Email', Tools::substr((string)$contact_email, 0, 256));
        }
        if (!empty($customer_pec) && Tools::strlen($customer_pec) > 0) {
            $invoice->setValue('PECDestinatario', (string)$customer_pec);
        }

        // CEDENTE

        $invoice->setValues('CedentePrestatore', array(
            'IdCodice' => (string)$shop_vat_number,
            'IdPaese' => (string)$shop_country_code,
            'Sede/Indirizzo' => Tools::substr((string)$shop_addr, 0, 60),
            'Sede/CAP' => Tools::substr((string)$shop_code, 0, 5),
            'Sede/Comune' => Tools::substr((string)$shop_city, 0, 60),
            'Sede/Nazione' => (string)$shop_country_code,
        ));

        if (!empty($shop_dni)) {
            $invoice->setValue('CedentePrestatore/DatiAnagrafici/CodiceFiscale', (string)Tools::strtoupper($shop_dni));
        }

        if ((string)$shop_country_code == 'IT') {
            $invoice->setValue('CedentePrestatore/Sede/Provincia', (string)$shop_state_code);
        }

        if ($entity == 'PR') {
            $invoice->setValues('CedentePrestatore', array(
                'Nome' => Tools::substr((string)$individual_firstname, 0, 60),
                'Cognome' => Tools::substr((string)$individual_lastname, 0, 60),
            ));
        } else {
            $invoice->setValue('CedentePrestatore/DatiAnagrafici/Anagrafica/Denominazione', Tools::substr((string)$legal_company, 0, 80));
        }

        $invoice->setValue('RegimeFiscale', (string)$tax_regime);

        if (!empty($rea_office)) {
            $invoice->setValues('CedentePrestatore/IscrizioneREA', array(
                'Ufficio' => Tools::substr((string)$rea_office, 0, 2),
                'NumeroREA' => (string)$rea_number,
                'CapitaleSociale' => EIClass::toNum((string)$rea_share_capital),
                'SocioUnico' => (string)$rea_sole_shareholder,
                'StatoLiquidazione' => (string)$rea_liquidation
            ));
        }

        if (!empty($contact_phone)) {
            $invoice->setValue('CedentePrestatore/Contatti/Telefono', $this->convertPhone((string)$contact_phone));
        }
        if (!empty($contact_fax)) {
            $invoice->setValue('CedentePrestatore/Contatti/Fax', $this->convertPhone((string)$contact_fax));
        }
        if (!empty($contact_email)) {
            $invoice->setValue('CedentePrestatore/Contatti/Email', Tools::substr((string)$contact_email, 0, 256));
        }
        if (!empty($admin_reference)) {
            $invoice->setValue('CedentePrestatore/RiferimentoAmministrazione', Tools::substr((string)$admin_reference, 0, 20));
        }

        if ((int)$fiscal_agent) {
            if (!empty($fiscal_agent_vat)) {
                $invoice->setValues('RappresentanteFiscale/DatiAnagrafici', array(
                    'IdFiscaleIVA/IdPaese' => (string)$country_iso_code,
                    'IdFiscaleIVA/IdCodice' => (string)$fiscal_agent_vat,
                    'Anagrafica/Denominazione' => Tools::substr((string)$fiscal_agent_company, 0, 80),
                ));
            } else {
                $invoice->setValues('RappresentanteFiscale/DatiAnagrafici', array(
                    'Anagrafica/Denominazione/Nome' => Tools::substr((string)$fiscal_agent_firstname, 0, 60),
                    'Anagrafica/Denominazione/Cognome' => Tools::substr((string)$fiscal_agent_lastname, 0, 60),
                ));
                if (!empty($fiscal_agent_dni)) {
                    $invoice->setValue('RappresentanteFiscale/DatiAnagrafici/CodiceFiscale', (string)Tools::strtoupper($fiscal_agent_dni));
                }
            }
        }

        if ((int)$intermediate) {
            if (!empty($intermediate_vat)) {
                $invoice->setValues('TerzoIntermediarioOSoggettoEmittente/DatiAnagrafici', array(
                    'IdFiscaleIVA/IdPaese' => (string)$country_iso_code,
                    'IdFiscaleIVA/IdCodice' => (string)$intermediate_vat,
                    'Anagrafica/Denominazione' => Tools::substr((string)$intermediate_company, 0, 80),
                ));
            } else {
                $invoice->setValues('TerzoIntermediarioOSoggettoEmittente/DatiAnagrafici', array(
                    'Anagrafica/Denominazione/Nome' => Tools::substr((string)$intermediate_firstname, 0, 60),
                    'Anagrafica/Denominazione/Cognome' => Tools::substr((string)$intermediate_lastname, 0, 60),
                    'CodiceFiscale' => (string)Tools::strtoupper($intermediate_dni),
                ));
            }
            $invoice->setValue('SoggettoEmittente', 'TZ');
        } else {
            //if ($entity == 'PR') {
            //    $invoice->setValue('SoggettoEmittente', 'CC');
            //}
        }

        // CESSIONARIO

        if (!empty($address->vat_number)) {
            $customer_vat_number = trim((string)$address->vat_number);
            if (Tools::substr((string)$customer_vat_number, 0, 2) == $country_iso_code) {
                $customer_vat_number = Tools::substr((string)$customer_vat_number, 2);
            }

            if (empty(trim($address->company))) {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Missing company name', 'eiclass'));
                }
                return $this->module->l('Missing company name', 'eiclass');
            }

            $invoice->setValues('CessionarioCommittente/DatiAnagrafici', array(
                'IdFiscaleIVA/IdPaese' => (string)$country_iso_code,
                'IdFiscaleIVA/IdCodice' => (string)$customer_vat_number,
                'Anagrafica/Denominazione' => Tools::substr((string)$address->company, 0, 80),
            ));
        } else {
            if ((string)$country_iso_code == 'IT') {
                if (!empty(trim($address->dni))) {
                    if ($verify_dni && !is_numeric(trim($address->dni))) {
                        if (Tools::strlen(trim($address->dni)) == 16) {
                            if (!empty(trim((string)$address->lastname)) && !empty(trim((string)$address->firstname))) {
                                $cf = new CodFiscale();
                                $codfis = $cf->calcola(trim((string)$address->firstname), trim((string)$address->lastname), 'M', new DateTime(date('Y-m-d')), 'H501');
                                if (Tools::substr(Tools::strtoupper(trim($address->dni)), 0, 6) != Tools::substr($codfis, 0, 6)) {
                                    if ($logs) {
                                        $this->module->writeLog($this->module->l('Invalid dni code', 'eiclass'));
                                    }
                                    return $this->module->l('Invalid dni code', 'eiclass');
                                }
                                unset($cf);
                            }
                        } else {
                            if ($logs) {
                                $this->module->writeLog($this->module->l('Invalid dni format', 'eiclass'));
                            }
                            return $this->module->l('Invalid dni format', 'eiclass');
                        }
                    }

                    $invoice->setValues('CessionarioCommittente/DatiAnagrafici', array(
                        'CodiceFiscale' => (string)Tools::strtoupper(trim($address->dni)),
                    ));
                } else {
                    if ($private_unknow_dni) {
                        $invoice->setValues('CessionarioCommittente/DatiAnagrafici', array(
                            'IdFiscaleIVA/IdPaese' => 'OO',
                            'IdFiscaleIVA/IdCodice' => (string)$order->reference,
                        ));
                    } else {
                        if ($logs) {
                            $this->module->writeLog($this->module->l('Missing DNI for private customer', 'eiclass'));
                        }
                        return $this->module->l('Missing DNI for private customer', 'eiclass');
                    }
                }
            } else {
                if ($private_dni_fake && empty($address->dni)) {
                    $dni = $this->sanitize(Tools::strtoupper(trim((string)$address->firstname).trim((string)$address->lastname)));
                    if (Tools::strlen($dni) < 16) {
                        $dni = str_pad($dni, 16, '0', STR_PAD_RIGHT);
                    } elseif (Tools::strlen($dni) > 16) {
                        $dni = Tools::substr($dni, 0, 16);
                    }
                } else {
                    $dni = (string)$address->dni;
                }

                $invoice->setValues('CessionarioCommittente/DatiAnagrafici', array(
                    'IdFiscaleIVA/IdPaese' => (string)$country_iso_code,
                    'IdFiscaleIVA/IdCodice' => (string)$dni,
                ));
            }

            if (!empty(trim($address->company))) {
                $invoice->setValue('CessionarioCommittente/DatiAnagrafici/Anagrafica/Denominazione', Tools::substr(trim((string)$address->company), 0, 80));
            } else {
                $invoice->setValues('CessionarioCommittente', array(
                    'Anagrafica/Nome' => Tools::substr(trim((string)$address->firstname), 0, 60),
                    'Anagrafica/Cognome' => Tools::substr(trim((string)$address->lastname), 0, 60),
                ));
            }
        }

        if ((string)$country_iso_code == 'IT') {
            $customer_zipcode = (string)$address->postcode;
        } else {
            $customer_zipcode = '00000';
        }

        $invoice->setValues('CessionarioCommittente', array(
            'Sede/Indirizzo' => Tools::substr(trim((string)$address->address1).(!empty(trim($address->address2)) ? ', '.trim((string)$address->address2) : ''), 0, 60),
            'Sede/CAP' => Tools::substr(trim((string)$customer_zipcode), 0, 5),
            'Sede/Comune' => Tools::substr(trim((string)$address->city), 0, 60),
            'Sede/Nazione' => (string)$country_iso_code,
        ));

        if ((string)$country_iso_code == 'IT') {
            $invoice->setValue('CessionarioCommittente/Sede/Provincia', (string)$state_iso_code);
        }

        // DATI

        $withholding_tax = false;

        $body = $invoice->getBody(1);

        $l = 0;
        $summaries = array();
        $products = $order->getProducts();
        
        $invoice->setLineItemCount((int)count($products) + 10);

        foreach ($products as $product) {
            $l++;

            $option_exemption_nature = null;
            $option_no_breakdown = 0;
            $option_medical_type = 0;
            $option_medical_ref = null;

            $options = EIProductOptions::getProductOptions((int)$product['id_product']);
            if (!empty($options)) {
                $option_exemption_nature = (string)$options['exemption_nature'];
                $option_no_breakdown = (int)$options['no_breakdown'];
                $option_medical_type = (int)$options['medical_type'];
                $option_medical_ref = (int)$options['medical_ref'];
            }

            if ($use_tax_breakdown && $option_no_breakdown == 0) {
                if ($ps_tax_breakdown) {
                    $tax_breakdown = (float)$product['tax_rate'];
                }

                $product['tax_rate'] = (float)$tax_breakdown;
                $product['reduction_amount_tax_excl'] = (float)$product['reduction_amount_tax_excl'] / ((float)($tax_breakdown / 100) + 1);
                $product['unit_price_tax_excl'] = (float)$product['unit_price_tax_excl'] / ((float)($tax_breakdown / 100) + 1);
                $product['price'] = (float)$product['price'] / ((float)($tax_breakdown / 100) + 1);

                //$product['reduction_amount_tax_excl'] = (float)EIClass::toNum($product['reduction_amount_tax_excl']) / ((float)($tax_breakdown / 100) + 1);
                //$product['unit_price_tax_excl'] = (float)EIClass::toNum($product['unit_price_tax_excl']) / ((float)($tax_breakdown / 100) + 1);
                //$product['price'] = (float)EIClass::toNum($product['price']) / ((float)($tax_breakdown / 100) + 1);
            } else {
                //$product['unit_price_tax_excl'] = (float)EIClass::toNum($product['unit_price_tax_excl']);
            }

            if ((float)$product['reduction_percent'] > 0) {
                $original_price = ((float)$product['unit_price_tax_excl'] * 100) / (100 - (float)$product['reduction_percent']);

                $invoice->setValues('DettaglioLinee['.(int)$l.']/ScontoMaggiorazione', array(
                    'Tipo' => 'SC',
                    //'Percentuale' => EIClass::toNum((float)$product['reduction_percent'], false, false),
                    'Importo' => EIClass::toNum((float)$original_price - (float)$product['unit_price_tax_excl'], $order->conversion_rate, true)
                ), $body);
            } elseif ((float)$product['reduction_amount_tax_excl'] > 0) {
                $original_price = (float)$product['unit_price_tax_excl'] + (float)$product['reduction_amount_tax_excl'];
                //$discount_percent = (((float)$original_price - (float)$product['unit_price_tax_excl']) / (float)$original_price) * 100;

                $invoice->setValues('DettaglioLinee['.(int)$l.']/ScontoMaggiorazione', array(
                    'Tipo' => 'SC',
                    //'Percentuale' => EIClass::toNum((float)$discount_percent, false, false),
                    'Importo' => EIClass::toNum((float)$original_price - (float)$product['unit_price_tax_excl'], $order->conversion_rate, true),
                ), $body);
            } else {
                $original_price = (float)$product['unit_price_tax_excl'];
            }

            $invoice->setValues('DettaglioLinee['.(int)$l.']', array(
                'NumeroLinea' => (int)$l,
                'Descrizione' => $remove_special_chars ? $this->purify(Tools::substr((string)$product['product_name'], 0, 100)) : Tools::substr((string)$product['product_name'], 0, 100),
                'Quantita' => EIClass::toNum($product['product_quantity'], false, true),
                'UnitaMisura' => 'Pz',
                'PrezzoUnitario' => EIClass::toNum($original_price, $order->conversion_rate, true),
                'PrezzoTotale' => EIClass::toNum(((float)$product['unit_price_tax_excl'] * (int)$product['product_quantity']), $order->conversion_rate, true),
                'AliquotaIVA' => !$tax_as_service ? EIClass::toNum($product['tax_rate']) : '0.00',
            ), $body);

            if ($option_medical_type == 0) {
                if ($product_codtype == 'EAN') {
                    if (!empty($product['product_ean13'])) {
                        $invoice->setValues('DettaglioLinee['.(int)$l.']/CodiceArticolo', array(
                            'CodiceTipo' => 'EAN',
                            'CodiceValore' => Tools::substr((string)$product['product_ean13'], 0, 35),
                        ), $body);
                    }
                } elseif ($product_codtype == 'UPC') {
                    if (!empty($product['product_upc'])) {
                        $invoice->setValues('DettaglioLinee['.(int)$l.']/CodiceArticolo', array(
                            'CodiceTipo' => 'UPC',
                            'CodiceValore' => Tools::substr((string)$product['product_upc'], 0, 35),
                        ), $body);
                    }
                } elseif ($product_codtype == 'COD') {
                    if (!empty($product['product_reference'])) {
                        $invoice->setValues('DettaglioLinee['.(int)$l.']/CodiceArticolo', array(
                            'CodiceTipo' => 'Rif.',
                            'CodiceValore' => $remove_special_chars ? $this->purify(Tools::substr((string)$product['product_reference'], 0, 35)) : Tools::substr((string)$product['product_reference'], 0, 35),
                        ), $body);
                    }
                }
            } else {
                if (empty($option_medical_ref)) {
                    if ($logs) {
                        $this->module->writeLog($this->module->l('Missing medical device reference for product ID', 'eiclass').' '.(string)$product['id_product']);
                    }
                    return $this->module->l('Missing medical device reference for product ID', 'eiclass').' '.(string)$product['id_product'];
                }
                $invoice->setValues('DettaglioLinee['.(int)$l.']/CodiceArticolo', array(
                    'CodiceTipo' => 'DM'.(string)$option_medical_type,
                    'CodiceValore' => Tools::substr((string)$option_medical_ref, 0, 35),
                ), $body);
            }

            if ($withholding_tax) {
                $invoice->setValues('DettaglioLinee['.(int)$l.']', array(
                    'DataInizioPeriodo' => '',
                    'DataFinePeriodo' => '',
                    'Ritenuta' => 'SI'
                ), $body);
            }

            $product_tax_amount = (((float)$product['unit_price_tax_excl'] * (int)$product['product_quantity']) / 100) * (float)$product['tax_rate'];

            $key_nature = $product['tax_rate'];
            if ((float)$product['tax_rate'] == 0 || $tax_as_service) {
                if (isset($option_exemption_nature)) {
                    $key_nature = (string)$option_exemption_nature;

                    if (!isset($summaries[$key_nature])) {
                        $summaries[$key_nature]['total_tax_excl'] = 0;
                        $summaries[$key_nature]['total_tax'] = 0;
                    }

                    $summaries[$key_nature]['nature'] = (string)$key_nature;

                    $invoice->setValue('DettaglioLinee['.(int)$l.']/Natura', (string)$key_nature, $body);
                } else {
                    if (empty($exemption_nature)) {
                        if ($logs) {
                            $this->module->writeLog($this->module->l('Invalid exemption nature', 'eiclass'));
                        }
                        return $this->module->l('Invalid exemption nature', 'eiclass');
                    }
                    $key_nature = (float)$product['tax_rate'] > 0 ? (float)$product['tax_rate'] : (string)$exemption_nature;

                    if (!isset($summaries[$key_nature])) {
                        $summaries[$key_nature]['total_tax_excl'] = 0;
                        $summaries[$key_nature]['total_tax'] = 0;
                    }

                    $summaries[$key_nature]['nature'] = (string)$exemption_nature;

                    $invoice->setValue('DettaglioLinee['.(int)$l.']/Natura', (string)$exemption_nature, $body);
                }
            } else {
                if (!isset($summaries[$key_nature])) {
                    $summaries[$key_nature]['total_tax_excl'] = 0;
                    $summaries[$key_nature]['total_tax'] = 0;
                }
            }

            $summaries[$key_nature]['tax_rate'] = EIClass::toNum((float)$product['tax_rate']);
            $summaries[$key_nature]['total_tax_excl'] = $summaries[$key_nature]['total_tax_excl'] + ((float)$product['unit_price_tax_excl'] * (int)$product['product_quantity']);
            $summaries[$key_nature]['total_tax'] = $summaries[$key_nature]['total_tax'] + (float)$product_tax_amount;

            if ((float)$order->conversion_rate != 1) {
                $invoice->setValues('DettaglioLinee['.(int)$l.']/AltriDatiGestionali', array(
                    'TipoDato' => 'VALUTA',
                    'RiferimentoTesto' => 'Importo '.(string)$currency->iso_code.' '.EIClass::toNum(((float)$product['unit_price_tax_excl'] * (int)$product['product_quantity'])),
                ), $body);
            }
        }

        if (isset($order->id_carrier) && (int)$order->id_carrier > 0) {
            $l++;

            $order_shipping = $order->getShipping();
            $carrier = new Carrier((int)$order_shipping[0]['id_carrier']);
            $carrier_tax_rate = $carrier->getTaxesRate($address);
            unset($carrier);

            if ($use_tax_breakdown && $carrier_tax_rate == 0) {
                $carrier_tax_rate = (float)$tax_breakdown;
            }

            $total_shipping_tax_excl = (float)$order->total_shipping_tax_incl / (((float)$carrier_tax_rate / 100) + 1);

            $invoice->setValues('DettaglioLinee['.(int)$l.']', array(
                'NumeroLinea' => (int)$l,
                'TipoCessionePrestazione' => 'AC',
                'Descrizione' => 'Spedizione: '.($remove_special_chars ? $this->purify(Tools::substr((string)$order_shipping[0]['carrier_name'], 0, 88)) : Tools::substr((string)$order_shipping[0]['carrier_name'], 0, 88)),
                'PrezzoUnitario' => EIClass::toNum($total_shipping_tax_excl, $order->conversion_rate, true),
                'PrezzoTotale' => EIClass::toNum($total_shipping_tax_excl, $order->conversion_rate, true),
                'AliquotaIVA' => !$tax_as_service ? EIClass::toNum($carrier_tax_rate) : '0.00',
            ), $body);

            $key_nature = (float)$carrier_tax_rate;
            if ((float)$carrier_tax_rate == 0 || $tax_as_service) {
                if (empty($exemption_nature)) {
                    if ($logs) {
                        $this->module->writeLog($this->module->l('Invalid exemption nature', 'eiclass'));
                    }
                    return $this->module->l('Invalid exemption nature', 'eiclass');
                }

                if ($tax_as_service) {
                    $key_nature = (float)$carrier_tax_rate > 0 ? (float)$carrier_tax_rate : (string)$exemption_nature;
                } else {
                    $key_nature = (string)$exemption_nature;
                }

                if (!isset($summaries[$key_nature])) {
                    $summaries[$key_nature]['extra_costs'] = 0;
                    $summaries[$key_nature]['total_tax_excl'] = 0;
                    $summaries[$key_nature]['total_tax'] = 0;
                }

                //$summaries[(float)$order->carrier_tax_rate]['nature'] = (string)$exemption_nature;
                $summaries[$key_nature]['nature'] = (string)$exemption_nature;

                $invoice->setValue('DettaglioLinee['.(int)$l.']/Natura', (string)$exemption_nature, $body);
            }

            $summaries[$key_nature]['extra_costs'] = $total_shipping_tax_excl;
            $summaries[$key_nature]['tax_rate'] = EIClass::toNum((float)$carrier_tax_rate);
            $summaries[$key_nature]['total_tax_excl'] = $summaries[$key_nature]['total_tax_excl'] + (float)$total_shipping_tax_excl;
            $summaries[$key_nature]['total_tax'] = $summaries[$key_nature]['total_tax'] + ((float)$total_shipping_tax_excl / 100) * (float)$carrier_tax_rate;

            if ((float)$order->conversion_rate != 1) {
                $invoice->setValues('DettaglioLinee['.(int)$l.']/AltriDatiGestionali', array(
                    'TipoDato' => 'VALUTA',
                    'RiferimentoTesto' => 'Importo '.(string)$currency->iso_code.' '.EIClass::toNum($total_shipping_tax_excl),
                ), $body);
            }
        }

//        if ($is_slip) {
//            for ($i = 1; $i <= $l; $i++) {
//                $invoice->setValue('DatiFattureCollegate/RiferimentoNumeroLinea', $i, $body);
//            }
//        }

        if ($tax_as_service) {
            if (empty($tax_as_service_exemption_nature)) {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Invalid "tax as service" exemption nature', 'eiclass'));
                }
                return $this->module->l('Invalid "tax as service" exemption nature', 'eiclass');
            }
            foreach ($summaries as $key => $summary) {
                if (is_numeric($summary['total_tax']) && (float)$summary['total_tax'] > 0) {
                    $l++;

                    $invoice->setValues('DettaglioLinee['.(int)$l.']', array(
                        'NumeroLinea' => (int)$l,
                        'TipoCessionePrestazione' => 'AC',
                        'Descrizione' => 'Spese di servizio',
                        'PrezzoUnitario' => EIClass::toNum((float)$summary['total_tax'], $order->conversion_rate, true),
                        'PrezzoTotale' => EIClass::toNum((float)$summary['total_tax'], $order->conversion_rate, true),
                        'AliquotaIVA' => '0.00',
                    ), $body);

                    if (!isset($summaries[$key])) {
                        $summaries[$key]['extra_costs'] = 0;
                        $summaries[$key]['total_tax_excl'] = 0;
                        $summaries[$key]['total_tax'] = 0;
                    }

                    $summaries[$key]['extra_costs'] = $summaries[$key]['extra_costs'] + (float)$summary['total_tax'];
                    $summaries[$key]['total_tax_excl'] = $summaries[$key]['total_tax_excl'] + (float)$summary['total_tax'];
                    $summaries[$key]['total_tax_excl_rounded'] = (float)$summaries[$key]['total_tax_excl_rounded'] + EIClass::toNum((float)$summary['total_tax']);

                    $summaries[$key]['nature'] = (string)$tax_as_service_exemption_nature;

                    $invoice->setValue('DettaglioLinee['.(int)$l.']/Natura', (string)$tax_as_service_exemption_nature, $body);

                    if ((float)$order->conversion_rate != 1) {
                        $invoice->setValues('DettaglioLinee['.(int)$l.']/AltriDatiGestionali', array(
                            'TipoDato' => 'VALUTA',
                            'RiferimentoTesto' => 'Importo '.(string)$currency->iso_code.' '.EIClass::toNum((float)$summary['total_tax']),
                        ), $body);
                    }
                }
            }
        }

        $module_orderfees = Module::getInstanceByName('orderfees');
        if (isset($module_orderfees->active) && $module_orderfees->active) {
            $fees = $module_orderfees->getFeesByOrder($order);

            if (!empty($fees)) {
                foreach ($fees as $fee) {
                    $l++;

                    $key = (string)$exemption_nature;
                    if ((string)$country_iso_code == 'IT') {
                        $key = (float)$fee['tax_rate'];
                    }

                    $fee_value = -(float)$fee['unit_value_tax_exc'];
                    $fee_value_tax = (($fee_value * $fee['tax_rate']) / 100);

                    if ($fee_value < 0) {
                        $fee_type = 'SC';
                    } else {
                        $fee_type = 'MG';
                    }

                    $invoice->setValues('DettaglioLinee['.(int)$l.']', array(
                        'NumeroLinea' => (int)$l,
                        //'TipoCessionePrestazione' => (string)$fee_type,
                        'Descrizione' => $this->purify(Tools::substr((string)$fee['name'], 0, 80)),
                        //'Quantita' => '1.00',
                        //'UnitaMisura' => 'Pz',
                        'PrezzoUnitario' => EIClass::toNum($fee_value, $order->conversion_rate, true),
                        'PrezzoTotale' => EIClass::toNum($fee_value, $order->conversion_rate, true),
                        'AliquotaIVA' => EIClass::toNum($key),
                    ), $body);

                    $invoice->setValues('DettaglioLinee['.(int)$l.']/ScontoMaggiorazione', array(
                        'Tipo' => (string)$fee_type,
                    ), $body);

                    if (!isset($summaries[$key])) {
                        $summaries[$key]['total_tax_excl'] = 0;
                        $summaries[$key]['total_tax'] = 0;
                    }

                    $summaries[$key]['tax_rate'] = $key;
                    $summaries[$key]['total_tax_excl'] = $summaries[$key]['total_tax_excl'] + (float)$fee_value;
                    $summaries[$key]['total_tax'] = $summaries[$key]['total_tax'] + (float)$fee_value_tax;

                    if ((float)$summaries[$key]['tax_rate'] == 0) {
                        $summaries[$key]['nature'] = (string)$exemption_nature;

                        $invoice->setValue('DettaglioLinee['.(int)$l.']/Natura', (string)$exemption_nature, $body);
                    }
                }
            }
        }

        if ($invoice_general_discount_inline && (float)$order->total_discounts_tax_incl > 0) {
            $order_total = (float)$order->total_products + (float)$order->total_shipping_tax_excl + (float)$order->total_wrapping_tax_excl;
            //$discount_percent = (((float)$order_total - (float)$order->total_discounts_tax_excl) / (float)$order_total) * 100;
            $discount_percent = (((float)$order_total - ((float)$order_total - (float)$order->total_discounts_tax_excl)) / (float)$order_total) * 100;

            foreach ($summaries as $key => $summary) {
                if (!is_numeric($key)) {
                    continue;
                }

                $l++;

//                $key = (string)$exemption_nature;
//                if ((string)$country_iso_code == 'IT') {
//                    $key = 22;
//                }

                $general_discount = 0;
                $general_discount_tax = 0;
                //if ((int)$invoice_general_discount == 1) {
                //    $general_discount = -(float)$order->total_discounts_tax_incl;
                //    $general_discount_tax = (($general_discount * $key) / 100);
                //} else if ((int)$invoice_general_discount == 2) {
                //$general_discount = -(float)$order->total_discounts_tax_excl;
                //$general_discount = (float)$summary['total_tax_excl'] - ((float)$summary['total_tax_excl'] / 100) * (float)$discount_percent;
                $general_discount = ((float)$summary['total_tax_excl'] / 100) * (float)$discount_percent;
                $general_discount_tax = -(((float)$general_discount * (float)$key) / 100);
                $general_discount = -$general_discount;
                //}

                $invoice->setValues('DettaglioLinee['.(int)$l.']', array(
                    'NumeroLinea' => (int)$l,
                    'TipoCessionePrestazione' => 'SC',
                    'Descrizione' => 'Sconto '.(string)EIClass::toNum($discount_percent).'%',
                    //'Quantita' => '1.00',
                    //'UnitaMisura' => 'Pz',
                    'PrezzoUnitario' => EIClass::toNum($general_discount, $order->conversion_rate, true),
                    'PrezzoTotale' => EIClass::toNum($general_discount, $order->conversion_rate, true),
                    'AliquotaIVA' => EIClass::toNum($key),
                ), $body);

                if (!isset($summaries[$key])) {
                    $summaries[$key]['total_tax_excl'] = 0;
                    $summaries[$key]['total_tax'] = 0;
                }

                $summaries[$key]['tax_rate'] = $key;
                $summaries[$key]['total_tax_excl'] = $summaries[$key]['total_tax_excl'] + (float)$general_discount;
                $summaries[$key]['total_tax'] = $summaries[$key]['total_tax'] + (float)$general_discount_tax;

                if ((float)$summaries[$key]['tax_rate'] == 0) {
                    $summaries[$key]['nature'] = (string)$exemption_nature;

                    $invoice->setValue('DettaglioLinee['.(int)$l.']/Natura', (string)$exemption_nature, $body);
                }
            }
        }

        if (!empty($additional_notes) && $additional_notes_type == 0) {
            $l++;

            $additional_notes = EIClass::splitWord($additional_notes, 60);

            $invoice->setValues('DettaglioLinee['.(int)$l.']', array(
                'NumeroLinea' => (int)$l,
                'TipoCessionePrestazione' => 'AC',
                'Descrizione' => 'Riga contenente informazioni aggiuntive del documento',
                'PrezzoUnitario' => '0.00',
                'PrezzoTotale' => '0.00',
                'AliquotaIVA' => '22.00'
            ), $body);

            if ((int)count($additional_notes) > 0) {
                $element = $invoice->getElement('DettaglioLinee['.(int)$l.']/AltriDatiGestionali', $body);
                foreach ($additional_notes as $additional_note) {
                    $arr = array(
                        'AltriDatiGestionali' => array(
                            'TipoDato' => 'NOTE',
                            'RiferimentoTesto' => Tools::substr(trim((string)$additional_note), 0, 60)
                        )
                    );
                    $invoice->addElementsFromArray($element->parentNode, $arr);
                }
                unset($element);
            }
        }

        $total_paid = EIClass::toNum((float)$order->total_paid, $order->conversion_rate);

        $invoice->setElementCount('DatiRiepilogo', (int)count($summaries), $body);

        if ($tax_as_service) {
            $_summaries = array(
                0 => array(
                    'extra_costs' => 0,
                    'total_tax_excl' => 0,
                    'total_tax' => 0,
                    'tax_rate' => 0,
                    'nature' => ''
                )
            );

            foreach ($summaries as $summary) {
                $_summaries[0]['extra_costs'] += (float)$summary['extra_costs'];
                $_summaries[0]['total_tax_excl'] += (float)$summary['total_tax_excl'];
                $_summaries[0]['total_tax'] += (float)$summary['total_tax'];
                $_summaries[0]['tax_rate'] = 1;
                $_summaries[0]['nature'] = (string)$tax_as_service_exemption_nature;
            }

            $summaries = $_summaries;
            unset($_summaries);
        }

        $exemption_tax = false;

        $i = 1;
        $total = 0;
        $total_tax = 0;
        foreach ($summaries as $summary) {
            $total += (float)$summary['total_tax_excl'];
            $total_tax += (float)$summary['total_tax'];

            if ($tax_as_service && (float)$summary['tax_rate'] == 0) {
                continue;
            }

            $summary_round = (float)EIClass::toNum((float)EIClass::toNum($summary['total_tax_excl']) - (float)$summary['total_tax_excl'], $order->conversion_rate, true);
            $summary_total_tax_excl = EIClass::toNum($summary['total_tax_excl'], $order->conversion_rate);
            $summary_total_tax = EIClass::toNum($summary['total_tax'], $order->conversion_rate);

            if (($summary_round > 0.0099 && $summary_round <= 1) || ($summary_round < -0.0099 && $summary_round >= -1)) {
                $invoice->setValue('DatiRiepilogo['.(int)$i.']/Arrotondamento', (float)$summary_round, $body);
            } elseif ($summary_round > 1 || $summary_round < -1) {
                if ($logs) {
                    $this->module->writeLog($this->module->l('Invoice rounded summary exceeded the maximum allowed of 1 euro', 'eiclass'));
                }
                return $this->module->l('Invoice rounded summary exceeded the maximum allowed of 1 euro', 'eiclass');
            }

            $invoice->setValues('DatiRiepilogo['.(int)$i.']', array(
                'AliquotaIVA' => !$tax_as_service ? (string)EIClass::toNum($summary['tax_rate']) : '0.00',
                'ImponibileImporto' => $summary_total_tax_excl,
                'Imposta' => !$tax_as_service ? $summary_total_tax : '0.00',
                'EsigibilitaIVA' => 'I'
            ), $body);

            if (isset($summary['extra_costs']) && (float)$summary['extra_costs'] > 0) {
                $invoice->setValue('DatiRiepilogo['.(int)$i.']/SpeseAccessorie', EIClass::toNum($summary['extra_costs'], $order->conversion_rate), $body);
            }

            if (isset($summary['nature'])) {
                $invoice->setValue('DatiRiepilogo['.(int)$i.']/Natura', (string)$summary['nature'], $body);
                $invoice->setValue('DatiRiepilogo['.(int)$i.']/RiferimentoNormativo', $this->getNatureDescription((string)$summary['nature']), $body);

                if (in_array((string)$summary['nature'], array('N1', 'N2.1', 'N2.2', 'N3.4', 'N3.5', 'N4')) &&
                    !$exemption_tax && (float)$exemption_tax_value > 0 && (float)$summary['total_tax_excl'] > (float)$exemption_tax_value) {
                    $exemption_tax = true;
                }
            }

            $i++;
        }

        if (!$is_slip) {
            $causale = $this->module->l('Order #', 'eiclass').' '.(string)$order->reference;

            //$order_total = (float)$order->total_products + (float)$order->total_shipping_tax_excl + (float)$order->total_wrapping_tax_excl - (float)$order->total_discounts_tax_excl;

            if ($invoice_general_discount_inline) {
                $order_total_wt = $total + $total_tax;
            } else {
                $order_total_wt = (float)$order->total_products_wt + (float)$order->total_shipping_tax_incl + (float)$order->total_wrapping_tax_incl - (float)$order->total_discounts_tax_incl;
            }

            $invoice->setValues('DatiGeneraliDocumento', array(
                'TipoDocumento' => (string)$eiclass->document_type,
                'Divisa' => (string)$currency->iso_code,
                'Data' => date('Y-m-d', strtotime($order_invoice_date)),
                'Numero' => (string)$invoice_number_formatted,
                'Causale' => Tools::substr((string)$causale, 0, 200)
            ), $body);

            if (!empty($additional_notes) && $additional_notes_type == 1) {
                $note = Tools::jsonDecode($eiclass->note);
                $additional_notes = EIClass::splitWord($additional_notes, 200);

                $element = $invoice->getElement('DatiGeneraliDocumento/Causale', $body);
                $nextSibling = $element->nextSibling;
                foreach ($additional_notes as $additional_note) {
                    $invoice->addElement($element->nodeName, $element->parentNode, $nextSibling)->nodeValue = Tools::substr(trim((string)$additional_note), 0, 200);
                }
                unset($element);
            }

            if ($add_total_document_price) {
                $invoice->setValue('DatiGeneraliDocumento/ImportoTotaleDocumento', EIClass::toNum((float)$order_total_wt, $order->conversion_rate), $body);
            }

            if (!$invoice_general_discount_inline && (float)$order->total_discounts_tax_incl > 0) {
                $general_discount = 0;
                //if ((int)$invoice_general_discount == 1) {
                //    $general_discount = (float)$order->total_discounts_tax_incl;
                //} else if ((int)$invoice_general_discount == 2) {
                $general_discount = (float)$order->total_discounts_tax_excl;
                //}

                $invoice->setValues('DatiGeneraliDocumento/ScontoMaggiorazione', array(
                    'Tipo' => 'SC',
                    'Importo' => EIClass::toNum((float)$general_discount, false, true)
                ), $body);
            }

            if ($withholding_tax) {
                $invoice->setValues('DatiGeneraliDocumento/DatiRitenuta', array(
                    'TipoRitenuta' => 'RT01',
                    'ImportoRitenuta' => EIClass::toNum(10),
                    'AliquotaRitenuta' => EIClass::toNum(20),
                    'CausalePagamento' => 'A'
                ), $body);
            }

            if ($exemption_tax) {
                $invoice->setValues('DatiGeneraliDocumento/DatiBollo', array(
                    'BolloVirtuale' => 'SI',
                ), $body);
            }

//            if ($tax_as_service) {
//                $round = (float)EIClass::toNum($order_total_wt - (float)$total, $order->conversion_rate, true);
//            } else {
//                $round = (float)EIClass::toNum((float)$order_total_wt - ((float)$total + (float)$total_tax), $order->conversion_rate, true);
//            }
//
//            if (($round > 0.009 && $round <= 0.01) || ($round < -0.009 && $round >= -0.01)) {
//                $invoice->setValue('DatiGeneraliDocumento/Arrotondamento', (float)$round, $body);
//            } elseif ($round > 0.01 || $round < -0.01) {
//                //return $this->module->l('Product line rounded exceeded the maximum allowed of 1 cents', 'eiclass');
//            }

            $module = Module::getInstanceByName($order->module);
            if ($module) {
                foreach ($payment_modules as $key => $payment_module) {
                    if ((int)$key == (int)$module->id) {
                        $payment_method = (string)$payment_module;
                        break;
                    }
                }
            }

            if ($payment_block) {
                if (empty($payment_method) || !$payment_method) {
                    //return $this->module->l('Invalid payment method', 'eiclass');
                } else {
                    $invoice->setValue('DatiPagamento/CondizioniPagamento', 'TP02', $body);
                    $invoice->setValues('DatiPagamento/DettaglioPagamento', array(
                        'ModalitaPagamento' => (string)$payment_method,
                        'ImportoPagamento' => (string)$total_paid,
                    ), $body);

                    if (!empty($payment_beneficiary)) {
                        $invoice->setValue('DatiPagamento/DettaglioPagamento/Beneficiario', Tools::substr((string)$payment_beneficiary, 0, 200), $body);
                    }
                    if (in_array($payment_method, array('MP05', 'MP07', 'MP15', 'MP16'))) {
                        $invoice->setValue('DatiPagamento/DettaglioPagamento/IBAN', Tools::substr((string)$payment_iban, 0, 34), $body);
                    }
                }
            }

            if ($attach_pdf) {
                $order_invoice_list = $order->getInvoicesCollection();
                Hook::exec('actionPDFInvoiceRender', ['order_invoice_list' => $order_invoice_list]);
                $pdf = new PDF($order_invoice_list, PDF::TEMPLATE_INVOICE, Context::getContext()->smarty);
                $attach = $pdf->render(false);

                $invoice->setValues('Allegati', array(
                    'NomeAttachment' => $this->module->l('Courtesy invoice', 'eiclass'),
                    'FormatoAttachment' => 'PDF',
                    'Attachment' => base64_encode($attach)
                ), $body);
            }
        } else {
            $causale = $this->module->l('Refund #', 'eiclass').' '.(string)$slip_number_formatted.' '.$this->module->l('for order #', 'eiclass').' '.$order->reference;

            //$total_slip = (float)$order_slip->total_products_tax_incl + (float)$order_slip->total_shipping_tax_incl;

            if ($invoice_general_discount_inline) {
                $total_slip = $total + $total_tax;
            } else {
                $total_slip = (float)$order->total_products_wt + (float)$order->total_shipping_tax_incl + (float)$order->total_wrapping_tax_incl - (float)$order->total_discounts_tax_incl;
            }

            $invoice->setValues('DatiGeneraliDocumento', array(
                'TipoDocumento' => 'TD04',
                'Divisa' => (string)$currency->iso_code,
                'Data' => date('Y-m-d', strtotime($slip_date)),
                'Numero' => (string)$slip_number_formatted,
                'Causale' => (string)$causale
            ), $body);

            if ($add_total_document_price) {
                $invoice->setValue('DatiGeneraliDocumento/ImportoTotaleDocumento', EIClass::toNum((float)$total_slip, $order->conversion_rate), $body);
            }

            $invoice->setValues('DatiFattureCollegate', array(
                'IdDocumento' => (string)$invoice_number_formatted,
                'Data' => date('Y-m-d', strtotime($order_invoice_date)),
            ), $body);
        }

        $subfolder = (string)date('Y', strtotime($order->date_add));

        if ((int)$customer_pa == 1) {
            $invoice_status = 'TOSIGN';
        } else {
            $invoice_status = 'READY';
        }

        if (!isset($eiclass->id) || !$eiclass->id) {
            $progressive = (string)EIClass::getProgressive();
            $filename = (string)$shop_country_code.(string)$shop_vat_number.'_'.(string)$progressive.'.xml';

            if ($logs) {
                $this->module->writeLog('File name: '.$filename);
            }

            $eiclass->id_shop = (int)$id_shop;
            $eiclass->id_order = (int)$order->id;
            $eiclass->progressive = (string)$progressive;
            if (!$is_slip) {
                $eiclass->document_type = 'TD01';
                $eiclass->invoice_number_formatted = (string)$invoice_number_formatted;
                $eiclass->slip_number_formatted = null;
            } else {
                $eiclass->document_type = 'TD04';
                $eiclass->invoice_number_formatted = (string)$invoice_number_formatted;
                $eiclass->slip_number_formatted = (string)$slip_number_formatted;
            }
            $eiclass->type = (string)$invoice_type;
            $eiclass->filename = (string)$filename;
            $eiclass->status = (string)$invoice_status;
            if ($eiclass->save(true)) {
                if (!$is_slip) {
                    if (!(int)Configuration::get('EI_INVOICE_PS_FORMAT', null, null, $id_shop)) {
                        $invoice_use_id = (int)Configuration::get('EI_INVOICE_USE_ID', null, null, $id_shop);
                        if (!$invoice_use_id) {
                            $eiclass->invoice_number = (int)$ei_invoice_number;
                            $eiclass->update();
                            //Configuration::updateValue('EI_INVOICE_NUMBER', $ei_invoice_number + 1, false, null, $id_shop);
                            EIClass::setNumbers($ei_invoice_number + 1, 'invoice', date('Y', strtotime($order->invoice_date)), $id_shop);

                            if ($logs) {
                                $this->module->writeLog('Increase invoice number to: '.($ei_invoice_number + 1).' for year '.date('Y', strtotime($order->invoice_date)));
                            }
                        }
                    }
                } else {
                    $eiclass->invoice_number = (int)$ei_invoice_number;
                    $eiclass->slip_number = (int)$slip_number;
                    $eiclass->update();
                    //Configuration::updateValue('EI_SLIP_NUMBER', $slip_number + 1, false, null, $id_shop);
                    EIClass::setNumbers($slip_number + 1, 'slip', date('Y', strtotime($order->invoice_date)), $id_shop);

                    if ($logs) {
                        $this->module->writeLog('Increase slip number to: '.($slip_number + 1).' for year '.date('Y', strtotime($order->invoice_date)));
                    }
                }

                if ($new_document) {
                    $eiclass->setArchived();
                }
            }
        } else {
            $filename = (string)$shop_country_code.(string)$shop_vat_number.'_'.(string)$eiclass->progressive.'.xml';
            if ($eiclass->status == 'ERROR') {
                if (!$is_slip) {
                    if ($logs) {
                        $this->module->writeLog('Clear invoice: /einvoice/invoices/'.(string)$subfolder.'/'.(string)$filename);
                    }
                    @unlink(_PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/'.(string)$filename);
                } else {
                    if ($logs) {
                        $this->module->writeLog('Clear slip: /einvoice/invoices/'.(string)$subfolder.'/credit_note/'.(string)$filename);
                    }
                    @unlink(_PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/credit_note/'.(string)$filename);
                }
                $progressive = (string)EIClass::getProgressive();
                $filename = (string)$shop_country_code.(string)$shop_vat_number.'_'.(string)$progressive.'.xml';
                if ($logs) {
                    $this->module->writeLog('Get new file name:'.(string)$filename);
                }
                $eiclass->progressive = (string)$progressive;
            }

            if (!$is_slip) {
                $eiclass->invoice_number_formatted = (string)$invoice_number_formatted;
                $eiclass->slip_number_formatted = null;
            } else {
                $eiclass->slip_number_formatted = (string)$slip_number_formatted;
            }
            $eiclass->type = (string)$invoice_type;
            $eiclass->filename = (string)$filename;
            $eiclass->status = (string)$invoice_status;
            if ($eiclass->update()) {
                if (!$is_slip) {
                    if (!(int)Configuration::get('EI_INVOICE_PS_FORMAT', null, null, $id_shop)) {
                        $invoice_use_id = (int)Configuration::get('EI_INVOICE_USE_ID', null, null, $id_shop);
                        if (!$invoice_use_id) {
                            if (!(int)$eiclass->invoice_number) {
                                //Configuration::updateValue('EI_INVOICE_NUMBER', $ei_invoice_number + 1, false, null, $id_shop);
                                EIClass::setNumbers($ei_invoice_number + 1, 'invoice', date('Y', strtotime($order->invoice_date)), $id_shop);

                                if ($logs) {
                                    $this->module->writeLog('Increase invoice number to: '.($ei_invoice_number + 1).' for year '.date('Y', strtotime($order->invoice_date)));
                                }
                            }
                            $eiclass->invoice_number = (int)$ei_invoice_number;
                            $eiclass->update();
                        }
                    }
                } else {
                    if (!(int)$eiclass->slip_number) {
                        //Configuration::updateValue('EI_SLIP_NUMBER', $slip_number + 1, false, null, $id_shop);
                        EIClass::setNumbers($slip_number + 1, 'slip', date('Y', strtotime($order->invoice_date)), $id_shop);

                        if ($logs) {
                            $this->module->writeLog('Increase slip number to: '.($slip_number + 1).' for year '.date('Y', strtotime($order->invoice_date)));
                        }
                    }
                    $eiclass->slip_number = (int)$slip_number;
                    $eiclass->update();
                }
            }
        }

        if (!is_dir(_PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder) ||
           !is_dir(_PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/signed') ||
           !is_dir(_PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/credit_note') ||
           !is_dir(_PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/credit_note/signed')) {
            @mkdir(_PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder);
            @mkdir(_PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/signed');
            @mkdir(_PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/credit_note');
            @mkdir(_PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/credit_note/signed');
            @copy(_PS_MODULE_DIR_.'einvoice/invoices/index.php', _PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/index.php');
            @copy(_PS_MODULE_DIR_.'einvoice/invoices/index.php', _PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/signed/index.php');
            @copy(_PS_MODULE_DIR_.'einvoice/invoices/index.php', _PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/credit_note/index.php');
            @copy(_PS_MODULE_DIR_.'einvoice/invoices/index.php', _PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/credit_note/signed/index.php');
        }

        if (!$is_slip) {
            $prefix_path = _PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder;
        } else {
            $prefix_path = _PS_MODULE_DIR_.'einvoice/invoices/'.(string)$subfolder.'/credit_note';
        }

        $invoice->setPrefixPath((string)$prefix_path);

        $invoice->setFilename((string)$eiclass->filename);
        $filepath = $invoice->getPrefixPath().'/'.$invoice->getFilename();
        if (file_exists($filepath)) {
            if ($logs) {
                $this->module->writeLog('Clear file: '.$filepath);
            }

            @unlink($filepath);
        }

        if ($logs) {
            $this->module->writeLog('Create file: '.$filepath);
        }

        $invoice->save(true);

        if ($logs) {
            $this->module->writeLog($this->module->l('Invoice created succesfully', 'eiclass'));
        }

        return $invoice;
    }

    public function getProductOriginalPrice($id_order_detail)
    {
        return (float)Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
			SELECT `product_price`
			FROM `'._DB_PREFIX_.'order_detail`
			WHERE `id_order_detail` = '.(int)$id_order_detail);
    }

    public function getInvoiceData($id_order, $is_slip, $id_invoice = null)
    {
        $ei = Module::getInstanceByName('einvoice');

        $invoice = new EIClass();
        if (!isset($id_invoice)) {
            $invoice = $invoice->getByIDOrder((int)$id_order, $is_slip);
        } else {
            $invoice = new $invoice((int)$id_invoice);
        }

        $order = new Order((int)$id_order);

        if (!$order->id || !$invoice->id) {
            return array('success' => false, 'text' => $is_slip ? $this->l('Invalid credit note id') : $this->l('Invalid invoice id'));
        }

        $year = (int)date('Y', strtotime($order->date_add));

        if ($invoice->type == 'FPR12') {
            $style = _PS_ROOT_DIR_.'/modules/einvoice/invoices/fatturaordinaria_v1.2.1.xsl';
        } else {
            $style = _PS_ROOT_DIR_.'/modules/einvoice/invoices/fatturaPA_v1.2.1.xsl';
        }

        if (isset($invoice->filename) && $invoice->filename) {
            $filename = (string)$invoice->filename;
            if (!$is_slip) {
                $file = _PS_ROOT_DIR_.'/modules/einvoice/invoices/'.(string)$year.'/'.(string)$filename;
            } else {
                $file = _PS_ROOT_DIR_.'/modules/einvoice/invoices/'.(string)$year.'/credit_note/'.(string)$filename;
            }
        } else {
            return array('success' => false, 'text' => $is_slip ? $this->l('Credit note not generated yet') : $this->l('Invoice not generated yet'));
        }

        if (file_exists($style) && file_exists($file)) {
            $domxsl = new DOMDocument();
            $domxsl->load($style);

            $domxml = new DOMDocument();
            $domxml->load($file);

            try {
                $proc = new XSLTProcessor();
                $proc->importStylesheet($domxsl);
                $render = $proc->transformToXML($domxml);
            } catch (Exception $e) {
                $render = $ei->l('Cannot render invoice file');
            }

            $xml = simplexml_load_file($file);

            return array(
                'xml' => $xml,
                'render' => $render
            );
        } else {
            return $ei->l('Document file not exist');
        }
    }

    public function getFirstIDOrderOfYear($id_order)
    {
        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);

        $res = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
            SELECT `id_order`
            FROM `'._DB_PREFIX_.'orders`
            WHERE `id_shop` = '.(int)$id_shop.'
            AND YEAR(`date_add`) = (SELECT YEAR(date_add) FROM `'._DB_PREFIX_.'orders` WHERE `id_order` = '.(int)$id_order.')
            ORDER BY `date_add` ASC LIMIT 1 OFFSET 0');

        return isset($res) ? (int)$res[0]['id_order'] : 0;
    }

    public static function existInvoiceNumber($id_order, $id_invoice, $number, $date)
    {
        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);

        $exist = (int)Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
            SELECT `id_invoice`
			FROM `'._DB_PREFIX_.'einvoice`
			WHERE `id_shop` = '.(int)$id_shop.'
            AND `document_type` = (
                SELECT `document_type`
                FROM `'._DB_PREFIX_.'einvoice`
                WHERE `id_shop` = '.(int)$id_shop.'
                AND `id_invoice` = '.(int)$id_invoice.')
            AND `id_invoice` <> '.(int)$id_invoice.'
            AND `invoice_number` = '.(int)$number.'
            AND YEAR(`date_add`) = '.(int)date('Y', strtotime($date)));

        return $exist ? true : false;
    }

    public static function getInvoiceNumber($id_order)
    {
        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);
        $id_default_lang = (int)Configuration::get('PS_LANG_DEFAULT', null, null, $id_shop);

        $edit = 1;
        $einvoice = new EIClass();

        $last_document_type = EIClass::getLastDocumentType((int)$id_order);

        if (!isset($last_document_type) || isset($last_document_type) && in_array($last_document_type, array('TD01', 'TD24', 'TD25'))) {
            $invoice = $einvoice->getByIDOrder((int)$id_order, false);
        }

        $order = new Order((int)$id_order);

        if (empty($invoice->invoice_number_formatted)) {
            if (!(int)Configuration::get('EI_INVOICE_PS_FORMAT', null, null, $id_shop)) {
                $invoice_use_id = (int)Configuration::get('EI_INVOICE_USE_ID', null, null, $id_shop);
                if (!$invoice_use_id) {
                    if (!isset($invoice->id) || !$invoice->id) {
                        //$invoice_number = (int)Configuration::get('EI_INVOICE_NUMBER', null, null, $id_shop);
                        //$invoice_year = (int)Configuration::get('EI_INVOICE_YEAR', null, null, $id_shop);
                        $numbers = EIClass::getNumbers((int)date('Y', strtotime($order->invoice_date)), $id_shop);
                        $invoice_number = (int)$numbers['invoice'];
                        //$invoice_year = (int)$numbers['year'];

                        //if ((int)Configuration::get('EI_INVOICE_RESET', null, null, $id_shop) && $invoice_number > 1 && (int)date('Y', strtotime($order->invoice_date)) > (int)$invoice_year) {
                        //    Configuration::updateValue('EI_INVOICE_YEAR', (int)date('Y', time()), false, null, $id_shop);
                        //    $invoice_number = 1;
                        //}
                    } else {
                        $invoice_number = (int)$invoice->invoice_number;
                        if (!$invoice_number) {
                            //$invoice_number = (int)Configuration::get('EI_INVOICE_NUMBER', null, null, $id_shop);
                            //$invoice_year = (int)Configuration::get('EI_INVOICE_YEAR', null, null, $id_shop);
                            $numbers = EIClass::getNumbers((int)date('Y', strtotime($order->invoice_date)), $id_shop);
                            $invoice_number = (int)$numbers['invoice'];
                            //$invoice_year = (int)$numbers['year'];

                            //if ((int)Configuration::get('EI_INVOICE_RESET', null, null, $id_shop) && $invoice_number > 1 && (int)date('Y', strtotime($invoice->date_add)) > (int)$invoice_year) {
                            //    Configuration::updateValue('EI_INVOICE_YEAR', (int)date('Y', time()), false, null, $id_shop);
                            //    $invoice_number = 1;
                            //}
                        }
                    }
                } else {
                    $first_id_order = (int)$einvoice->getFirstIDOrderOfYear((int)$id_order);
                    $invoice_number = ((int)$id_order - (int)$first_id_order) + 1;
                }

                $invoice_number_formatted = $einvoice->getInvoiceNumberFormatted((int)$id_order, (int)$invoice_number, $order->date_add);
            } else {
                $edit = 0;
                $invoice_number = (int)$order->invoice_number;
                //$order_invoice = EIClass::getInvoiceByNumber($invoice_number, $order->invoice_date);
                $order_invoice = EIClass::getInvoiceByOrder($order->id, $order->invoice_date);
                $invoice_number_formatted = $order_invoice->getInvoiceNumberFormatted((int)$id_default_lang, (int)$id_shop);
            }
        } else {
            $invoice_number = (int)$invoice->invoice_number;
            $invoice_number_formatted = (string)$invoice->invoice_number_formatted;
        }

        return array(
            'edit' => $edit,
            'invoice_number' => $invoice_number,
            'invoice_number_formatted' => $invoice_number_formatted
        );
    }

    public function getInvoiceNumberFormatted($id_order, $number, $date_add)
    {
        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);

        $len = (int)Configuration::get('EI_INVOICE_LENGTH', null, null, $id_shop);
        if (!$len) {
            $len = 6;
        }
        $number = (string)str_pad($number, (int)$len, '0', STR_PAD_LEFT);

        $format = '%1$s%2$s%4$s';
        if (Configuration::get('EI_INVOICE_USE_YEAR', null, null, $id_shop)) {
            $separator = Configuration::get('EI_INVOICE_SEPARATOR', null, null, $id_shop);
            $format = '%1$s%2$s'.(string)$separator.'%3$s%4$s';
        }

        return sprintf($format, Configuration::get('EI_INVOICE_PREFIX', null, null, $id_shop), $number, (int)date('Y', strtotime($date_add)), Configuration::get('EI_INVOICE_SUFFIX', null, null, $id_shop));
    }

    public static function getCreditNoteNumber($id_order)
    {
        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);
        //$id_default_lang = (int)Configuration::get('PS_LANG_DEFAULT', null, null, $id_shop);

        $edit = 1;
        $einvoice = new EIClass();

        $last_document_type = EIClass::getLastDocumentType((int)$id_order);

        if (!isset($last_document_type) || isset($last_document_type) && $last_document_type == 'TD04') {
            $invoice = $einvoice->getByIDOrder((int)$id_order, true);
        }

        $order = new Order((int)$id_order);

        if (empty($invoice->slip_number_formatted)) {
            if (!isset($invoice->id) || !$invoice->id) {
                //$slip_number = (int)Configuration::get('EI_SLIP_NUMBER', null, null, $id_shop);
                //$slip_year = (int)Configuration::get('EI_SLIP_YEAR', null, null, $id_shop);
                $numbers = EIClass::getNumbers((int)date('Y', strtotime($order->invoice_date)), $id_shop);
                $slip_number = (int)$numbers['slip'];

                //if ((int)Configuration::get('EI_SLIP_RESET', null, null, $id_shop) && $slip_number > 1 && (int)date('Y', strtotime($order->invoice_date)) > (int)$slip_year) {
                //    Configuration::updateValue('EI_SLIP_YEAR', (int)date('Y', time()), false, null, $id_shop);
                //    $slip_number = 1;
                //}
            } else {
                $slip_number = (int)$invoice->slip_number;
                if (!$slip_number) {
                    //$slip_number = (int)Configuration::get('EI_SLIP_NUMBER', null, null, $id_shop);
                    //$slip_year = (int)Configuration::get('EI_SLIP_YEAR', null, null, $id_shop);
                    $numbers = EIClass::getNumbers((int)date('Y', strtotime($order->invoice_date)), $id_shop);
                    $slip_number = (int)$numbers['slip'];

                    //if ((int)Configuration::get('EI_SLIP_RESET', null, null, $id_shop) && $slip_number > 1 && (int)date('Y', strtotime($invoice->date_add)) > (int)$slip_year) {
                    //    Configuration::updateValue('EI_SLIP_YEAR', (int)date('Y', time()), false, null, $id_shop);
                    //    $slip_number = 1;
                    //}
                }
            }

            $reference_invoice = $einvoice->getByIDOrder((int)$id_order, false);
            $invoice_number = (string)$reference_invoice->invoice_number;
            $invoice_number_formatted = (string)$reference_invoice->invoice_number_formatted;
            $slip_number_formatted = $einvoice->getSlipNumberFormatted((int)$id_order, (int)$slip_number, $order->date_add);
            $slip_date = date('Y-m-d');
        } else {
            $invoice_number = (string)$invoice->invoice_number;
            $invoice_number_formatted = (string)$invoice->invoice_number_formatted;
            $slip_number = (int)$invoice->slip_number;
            $slip_number_formatted = (string)$invoice->slip_number_formatted;
            $slip_date = $invoice->date_add;
        }

        return array(
            'edit' => $edit,
            'invoice_number' => $invoice_number,
            'invoice_number_formatted' => $invoice_number_formatted,
            'slip_number' => $slip_number,
            'slip_number_formatted' => $slip_number_formatted,
            'slip_date' => $slip_date
        );
    }

    public function getSlipNumberFormatted($id_order, $number, $date_add)
    {
        $id_shop = (int)EIClass::getOrderIDShop((int)$id_order);

        $len = (int)Configuration::get('EI_SLIP_LENGTH', null, null, $id_shop);
        if (!$len) {
            $len = 6;
        }
        $number = (string)str_pad($number, (int)$len, '0', STR_PAD_LEFT);

        $format = '%1$s%2$s%4$s';
        if (Configuration::get('EI_SLIP_USE_YEAR', null, null, $id_shop)) {
            $separator = Configuration::get('EI_SLIP_SEPARATOR', null, null, $id_shop);
            $format = '%1$s%2$s'.(string)$separator.'%3$s%4$s';
        }

        return sprintf($format, Configuration::get('EI_SLIP_PREFIX', null, null, $id_shop), $number, (int)date('Y', strtotime($date_add)), Configuration::get('EI_SLIP_SUFFIX', null, null, $id_shop));
    }

    public static function getNumbers($year = null, $id_shop = null)
    {
        if (!isset($year)) {
            $year = (int)date('Y');
        }

        if (!isset($id_shop)) {
            $id_shop = (int)Context::getContext()->shop->id;
        }

        $res = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
			SELECT `year`, `invoice`, `slip`
			FROM `'._DB_PREFIX_.'einvoice_numbers`
			WHERE `id_shop` = '.(int)$id_shop.'
            AND `year` = '.(int)$year);

        if (empty($res)) {
            Db::getInstance(_PS_USE_SQL_SLAVE_)->execute('
                INSERT INTO `'._DB_PREFIX_.'einvoice_numbers` (`id_shop`, `year`)
                VALUES ('.(int)$id_shop.', '.(int)$year.')');

            return EIClass::getNumbers($year, $id_shop);
        }

        return $res;
    }

    public static function setNumbers($number, $type, $year = null, $id_shop = null)
    {
        if (!isset($year)) {
            $year = (int)date('Y');
        }

        if (!isset($id_shop)) {
            $id_shop = (int)Context::getContext()->shop->id;
        }

        if (!in_array($type, array('invoice', 'slip'))) {
            return false;
        }

        $res = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
			SELECT `year`, `invoice`, `slip`
			FROM `'._DB_PREFIX_.'einvoice_numbers`
			WHERE `id_shop` = '.(int)$id_shop.'
            AND `year` = '.(int)$year);

        if (empty($res)) {
            return Db::getInstance(_PS_USE_SQL_SLAVE_)->execute('
                INSERT INTO `'._DB_PREFIX_.'einvoice_numbers` (`id_shop`, `year`)
                VALUES ('.(int)$id_shop.', '.(int)$year.')');
        } else {
            return Db::getInstance(_PS_USE_SQL_SLAVE_)->execute('
                UPDATE `'._DB_PREFIX_.'einvoice_numbers`
                SET `'.(string)$type.'` = '.(int)$number.'
                WHERE `id_shop` = '.(int)$id_shop.'
                AND `year` = '.(int)$year);
        }
    }

    public static function getInvoiceByOrder($id_order, $invoice_date)
    {
        if (!$id_order) {
            return false;
        }

        $id_order_invoice = (int)Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
			SELECT `id_order_invoice`
			FROM `'._DB_PREFIX_.'order_invoice`
			WHERE `id_order` = '.(int)$id_order.'
            AND YEAR(`date_add`) = '.(int)date('Y', strtotime($invoice_date)));

        return new OrderInvoice($id_order_invoice);
    }

    public static function getInvoiceByNumber($invoice_number, $invoice_date)
    {
        $id_order_invoice = 0;
        if (is_numeric($invoice_number)) {
            $invoice_number = (int)$invoice_number;
        } elseif (is_string($invoice_number)) {
            $matches = array();
            if (preg_match('/^(?:'.Configuration::get('PS_INVOICE_PREFIX', (int)Context::getContext()->language->id).')\s*([0-9]+)$/i', $invoice_number, $matches)) {
                $invoice_number = $matches[1];
            }
        }
        if ($invoice_number) {
            $id_order_invoice = (int)Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
                SELECT `id_order_invoice`
                FROM `'._DB_PREFIX_.'order_invoice`
                WHERE `number` = '.(int)$invoice_number.'
                AND YEAR(`date_add`) = '.(int)date('Y', strtotime($invoice_date)));
        }

        return new OrderInvoice($id_order_invoice);
    }

    public static function getCreditSlipByNumber($number, $invoice_date)
    {
        if (!$number) {
            return false;
        }

        $id_credit_slip = (int)Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
			SELECT os.`id_order_slip`
			FROM `'._DB_PREFIX_.'order_slip` os
            INNER JOIN `'._DB_PREFIX_.'order_invoice` oi ON oi.`id_order` = os.`id_order`
            AND oi.`total_products` = os.`total_products_tax_excl`
			WHERE oi.`number` = '.(int)$number.'
            AND YEAR(oi.`date_add`) = '.(int)date('Y', strtotime($invoice_date)));

        return $id_credit_slip ? Configuration::get('PS_CREDIT_SLIP_PREFIX', (int)Context::getContext()->language->id).sprintf('%06d', (int)$id_credit_slip) : null;
    }

    public static function removeInvoice($id_invoice)
    {
        $data = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
            SELECT `id_shop`, `id_order` FROM `'._DB_PREFIX_.'einvoice`
            WHERE `id_invoice` = '.(int)$id_invoice);

        $id_shop = (int)$data['id_shop'];
        $id_order = (int)$data['id_order'];

        $res = Db::getInstance(_PS_USE_SQL_SLAVE_)->execute('
            DELETE FROM `'._DB_PREFIX_.'einvoice`
            WHERE `id_invoice` = '.(int)$id_invoice);

        if ($res) {
            $res = Db::getInstance(_PS_USE_SQL_SLAVE_)->execute('
                UPDATE `'._DB_PREFIX_.'einvoice`
                SET `archived` = 0
                WHERE `id_invoice` = (SELECT tmp.`id_invoice` FROM (SELECT `id_invoice`
                    FROM `'._DB_PREFIX_.'einvoice`
                    WHERE `id_shop` = '.(int)$id_shop.'
                    AND `id_order` = '.(int)$id_order.'
                    ORDER BY `id_invoice` DESC LIMIT 1 OFFSET 0) AS tmp)');
        }

        return $res;
    }

    public static function getTaxeRate($id_tax_rate_group)
    {
        $data = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
            SELECT DISTINCT t.`rate`
            FROM `'._DB_PREFIX_.'tax` t
            INNER JOIN `'._DB_PREFIX_.'tax_rule` tr ON tr.`id_tax` = t.`id_tax`
            WHERE tr.`id_tax_rules_group` = '.(int)$id_tax_rate_group);

        return isset($data['rate']) ? (float)$data['rate'] : 0;
    }

    public static function getActionsByStatus($status, $type, $is_slip)
    {
        $enable_generate = false;
        $enable_regenerate = false;
        $enable_upload = false;
        $enable_creditnote = false;
        $enable_sendinvoice = true;
        $action_remove = false;
        $action_upload = false;
        $action_send = false;

        if ($status == 'TOSIGN') {
            $action_remove = true;
            $enable_regenerate = true;
            $enable_upload = true;
            $action_upload = true;
        } elseif ($status == 'READY') {
            $action_remove = true;
            $enable_regenerate = true;
            $action_send = true;
        } elseif ($status == 'INVALID') {
            $action_remove = true;
            $enable_regenerate = true;
            if ($type == 'FPA12') {
                $enable_upload = true;
                $action_upload = true;
            }
            $action_send = false;
        } elseif ($status == 'ERROR') {
            $action_remove = true;
            $enable_regenerate = true;
            if ($type == 'FPA12') {
                $enable_upload = true;
                $action_upload = true;
            }
            $action_send = false;
        } elseif ($status == 'DELIVERY' || $status == 'DISPOSED') {
            if ($is_slip) {
                $enable_generate = true;
            } else {
                $enable_creditnote = true;
            }
            $enable_sendinvoice = false;
        }

        return array(
            'enable_generate' => (bool)$enable_generate,
            'enable_regenerate' => (bool)$enable_regenerate,
            'enable_upload' => (bool)$enable_upload,
            'enable_creditnote' => (bool)$enable_creditnote,
            'enable_sendinvoice' => (bool)$enable_sendinvoice,
            'action_remove' => (bool)$action_remove,
            'action_upload' => (bool)$action_upload,
            'action_send' => (bool)$action_send
        );
    }

    private function getNatureDescription($nature)
    {
        $tax_nature = array(
            'N1' => $this->module->l('Escluse ex art.15', 'eiclass'),
            'N2' => $this->module->l('Non soggette', 'eiclass'),
            'N2.1' => $this->module->l('Non soggette ad IVA ai sensi degli artt. da 7 a 7-septies del DPR 633/72', 'eiclass'),
            'N2.2' => $this->module->l('Non soggette - altri casi', 'eiclass'),
            'N3' => $this->module->l('Non imponibili', 'eiclass'),
            'N3.1' => $this->module->l('Non Imponibili - esportazioni', 'eiclass'),
            'N3.2' => $this->module->l('Non Imponibili - cessioni intracomunitarie', 'eiclass'),
            'N3.3' => $this->module->l('Non Imponibili - cessioni verso San Marino', 'eiclass'),
            'N3.4' => $this->module->l('Non Imponibili - operazioni assimilate alle cessioni all\'esportazione', 'eiclass'),
            'N3.5' => $this->module->l('Non Imponibili - a seguito di dichiarazioni d\'intento', 'eiclass'),
            'N3.6' => $this->module->l('Non Imponibili - altre operazioni che non concorrono alla formazione del plafond', 'eiclass'),
            'N4' => $this->module->l('Esenti', 'eiclass'),
            'N5' => $this->module->l('Regime del margine / IVA non esposta in fattura', 'eiclass'),
            'N6' => $this->module->l('Inversione contabile (reverse charge)', 'eiclass'),
            'N6.1' => $this->module->l('Inversione contabile - cessione di rottami e altri materiali di recupero', 'eiclass'),
            'N6.2' => $this->module->l('Inversione contabile - cessione di oro e argento puro', 'eiclass'),
            'N6.3' => $this->module->l('Inversione contabile - subappalto nel settore edile', 'eiclass'),
            'N6.4' => $this->module->l('Inversione contabile - cessione di fabbricati', 'eiclass'),
            'N6.5' => $this->module->l('Inversione contabile - cessione di telefoni cellulari', 'eiclass'),
            'N6.6' => $this->module->l('Inversione contabile - cessione di prodotti elettronici', 'eiclass'),
            'N6.7' => $this->module->l('Inversione contabile - prestazioni comparto edile e settori connessi', 'eiclass'),
            'N6.8' => $this->module->l('Inversione contabile - operazioni settore energetico', 'eiclass'),
            'N6.9' => $this->module->l('Inversione contabile - altri casi', 'eiclass'),
            'N7' => $this->module->l('IVA assolta in altro stato UE; prestazione di servizi di telecomunicazioni, teleradiodiffusione ed elettronici', 'eiclass'),
        );

        return (string)Tools::substr($tax_nature[(string)$nature], 0, 100);
    }

    private function purify($str)
    {
        $str = str_replace(array('.', ',', ':', ';', '-', '+', '/', '\\', '(', ')', '{', '}', '[', ']', '?', '!'), '', $str);
    
        return preg_replace('/[^A-Za-z0-9àèìòù\s]/', '', $str);
    }

    private static function splitWord($str, $max_length)
    {
        $res = array();
        $words = explode(' ', $str);

        $current_length = 0;
        $i = 0;

        if (!empty($words)) {
            foreach ($words as $word) {
                $word_length = Tools::strlen($word) + 1;
                if (($current_length + $word_length) <= $max_length) {
                    $res[$i] .= $word.' ';
                    $current_length += $word_length;
                } else {
                    $i++;
                    $current_length = $word_length;
                    $res[$i] = $word;
                }
            }
        }

        return $res;
    }

    private function convertPhone($number)
    {
        $number = str_replace('+', '00', $number);
        $number = str_replace(array(' ', '.', '-', '/', '\\', '(', ')'), '', $number);
        return Tools::substr((string)$number, 0, 12);
    }

    private static function toNum($num, $conversion_rate = false, $full = false)
    {
        if (!$conversion_rate) {
            $conversion_rate = 1;
        }

        $num = ((float)$num / (float)$conversion_rate);

        if (!$full) {
            $num = (float)Tools::ps_round($num, 2, PS_ROUND_HALF_UP);
            $dec = 2;
        } else {
            $num = (float)Tools::ps_round($num, 8, PS_ROUND_HALF_UP);
            $dec = Tools::strlen(Tools::substr(strrchr($num, '.'), 1));
            if ($dec < 2) {
                $dec = 2;
            }
        }

        return (string)number_format($num, $dec, '.', '');
    }

    private function sanitize($str)
    {
        $c1 = array('À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Æ', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ð', 'Ñ', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'ß', 'à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë', '&', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ', '#', ' ');
        $c2 = array('A', 'A', 'A', 'A', 'A', 'A', 'A', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'D', 'N', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 'B', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'c', 'e', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y', '', '');

        $str = str_replace($c1, $c2, $str);
        $str = preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $str);

        return $str;
    }

    private function randomDate()
    {
        $start = (int)strtotime(date('Y-m-d', strtotime((int)date('Y').'/01/01 -50 year')));
        $stop = (int)strtotime(date('Y-m-d', strtotime((int)date('Y').'/12/31 -20 year')));

        $date = new DateTime();
        return $date->setTimestamp(mt_rand($start, $stop));
    }

    public static function isDateTime($date)
    {
        return (bool) preg_match('/^((0?[0-9])|([1-2][0-9])|(3[01]))\/((0?[0-9])|(1[0-2]))\/([0-9]{4})( [0-9]{2}:[0-9]{2}:[0-9]{2})?$/', $date);
    }

    public static function exportInvoices($date_from, $date_to)
    {
        $context = Context::getContext();
        $id_shop = $context->shop->id;

        $date_from_str = str_replace('-', '', $date_from);
        $date_to_str = str_replace('-', '', $date_to);

        $date_from = $date_from.' 00:00:00';
        $date_to = $date_to.' 23:59:59';

        $results = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
			SELECT e.*
			FROM `'._DB_PREFIX_.'einvoice` e
            INNER JOIN `'._DB_PREFIX_.'orders` o ON o.`id_order` = e.`id_order`
			WHERE e.`id_shop` = '.(int)$id_shop.'
            AND (e.`invoice_date` IS NOT NULL AND e.`invoice_date` >= \''.(string)$date_from.'\' AND e.`invoice_date` <= \''.(string)$date_to.'\'
            OR e.`slip_date` IS NOT NULL AND e.`slip_date` >= \''.(string)$date_from.'\' AND e.`slip_date` <= \''.(string)$date_to.'\')');

        if (isset($results) && $results) {
            $shop_name = (string)Configuration::get('PS_SHOP_NAME', null, null, $id_shop);
            $tmp_folder = (string)dirname(__FILE__).'/../tmp/';
            $archive_filename = Tools::link_rewrite($shop_name).'-'.(string)$date_from_str.'-'.(string)$date_to_str .'.zip';

            array_map('unlink', glob($tmp_folder.'*.zip'));

            $zip = new ZipArchive();
            $zip->open($tmp_folder.$archive_filename, ZipArchive::CREATE);

            foreach ($results as $result) {
                $year = (int)date('Y', strtotime($result['date_add']));
                $filename = (string)$result['filename'];
                if (in_array($result['document_type'], array('TD01', 'TD24', 'TD25'))) {
                    $file = _PS_ROOT_DIR_.'/modules/einvoice/invoices/'.(string)$year.'/'.(string)$filename;
                } else {
                    $file = _PS_ROOT_DIR_.'/modules/einvoice/invoices/'.(string)$year.'/credit_note/'.(string)$filename;
                }

                $zip->addFile($file, (string)$filename);
            }
            $zip->close();

            return array(
                'folder' => $tmp_folder,
                'filename' => $archive_filename
            );
        }

        return false;
    }
}
