<?php

/**
 * Prestashop SalesForce Connector
 * 
 * @category  SalesForceConnector
 * @package   AdminSalesForceConfigurationController
 * @author    Webkul <support@webkul.com>
 * @copyright 2010 webkul.com. All Rights Reserved.
 * @license   GNU General Public License version 2 or later; see LICENSE.txt
 * @version   3.2
 * @link      http://webkul.uvdesk.com
 */

class AdminSalesForceConfigurationController extends ModuleAdminController
{
    /**
     * Undocumented function
     */
    public function __construct()
    {
        $this->table = '';
        $this->className = '';
        $this->bootstrap = true;
        parent::__construct();
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function initContent()
    {
        $this->initToolbar();
        $this->display = '';
        $this->content .= $this->renderForm();
        $this->context->smarty->assign(
            array(
                'content' => $this->content,
            )
        );
        parent::initContent();
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function renderForm()
    {
        // User Mapping Fields
        $userMapping = array();
        if (SALESFORCE_ORG == 'B') {
            $userMapping['email'] = 'email';
            $userMapping['FirstName'] = 'firstname';
            $userMapping['Last Name'] = 'lastname';
            $userMapping['Phone'] = 'phone';
            $userMapping['MobilePhone'] = 'phone';
            $userMapping['MailingState'] = 'State';
            $userMapping['MailingCountry'] = 'country';
            $userMapping['MailingPostalCode'] = 'postcode';
            $userMapping['MailingStreet'] = 'address1, address2';
            $userMapping['webkul_ess_ps__Prestashop_Adress_Id__c'] = 'id_address';
            $userMapping['webkul_ess_ps__Prestashop_Customer_ID__c'] = 'id_customer';
            $userMapping['RecordTypeId'] = 'RecordTypeId (from configuration)';
        } else {
            $userMapping['PersonEmail'] = 'email';
            $userMapping['FirstName'] = 'firstname';
            $userMapping['Last Name'] = 'lastname';

            $userMapping['BillingCountry'] = 'country';
            $userMapping['BillingState'] = 'state';
            $userMapping['ShippingCountry'] = 'country';
            $userMapping['ShippingState'] = 'state';

            $userMapping['PersonAssistantName'] = 'firstname Lastname';
            $userMapping['PersonAssistantPhone'] = 'phone';
            $userMapping['PersonHomePhone'] = 'phone';
            $userMapping['PersonMailingCity'] = 'city';
            $userMapping['PersonMailingCountry'] = 'country';
            $userMapping['PersonMailingPostalCode'] = 'postalcode';
            $userMapping['PersonMailingState'] = 'state';
            //$userMapping['PersonMailingStreet'] = '';
            $userMapping['PersonMobilePhone'] = 'phone';
            $userMapping['PersonOtherCity'] = 'city';
            $userMapping['PersonOtherCountry'] = 'country';
            $userMapping['PersonOtherPhone'] = 'phone';
            $userMapping['PersonOtherPostalCode'] = 'postalcode';
            $userMapping['PersonOtherState'] = 'state';
            // $userMapping['webkul_ess_ps__Prestashop_Adress_Id__c'] = 'id_address';
            $userMapping['webkul_ess_ps__Prestashop_Customer_ID__c'] = 'id_customer';
        }
        // $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        // if (isset($enabledMulticurrency) && $enabledMulticurrency) {
        //     $userMapping['CurrencyIsoCode'] = 'Salesforce Corporate Currency';
        // }    

        $productMapping = array();
        $productMapping['Name'] = 'product_name';
        $productMapping['IsActive'] = 'active';
        $productMapping['webkul_ess_ps__Type_Of_Prestashop_Products__c'] = 'Virtual product / Pack of existing products / Standard';
        $productMapping['Description'] = 'description';
        $productMapping['webkul_ess_ps__Ean13__c'] = 'ean13';
        $productMapping['webkul_ess_ps__Reference__c'] = 'reference';
        $productMapping['webkul_ess_ps__UPC__c'] = 'upc';
        $productMapping['webkul_ess_ps__Product_Width__c'] = 'width';
        $productMapping['webkul_ess_ps__Product_Length__c'] = 'depth';
        $productMapping['webkul_ess_ps__Product_Height__c'] = 'height';
        $productMapping['webkul_ess_ps__Prestashop_Product_ID__c'] = 'product id';
        $productMapping['webkul_ess_ps__Product_weight__c'] = 'weight';
        $productMapping['webkul_ess_ps__Prestashop_Image_ID__c'] = 'Document Id';

        // $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        // if (isset($enabledMulticurrency) && $enabledMulticurrency) {
        //     $productMapping['CurrencyIsoCode'] = 'Salesforce Corporate Currency';
        // }

        $orderMapping = array();
        $orderMapping['AccountId'] = 'Salesforce Account Id';
        // $orderMapping['Status'] = 'Draft';
        $orderMapping['EffectiveDate'] = 'order_date';
        $orderMapping['ContractId'] = 'Salesforce Contract Id';
        $orderMapping['BillingCity'] = 'city_invoice';
        $orderMapping['BillingCountry'] = 'country_invoice';
        $orderMapping['BillingPostalCode'] = 'postcode_invoice';
        $orderMapping['BillingStreet'] = 'address1_invoice, address2_invoice';
        $orderMapping['BillingState'] = 'state_invoice';
        $orderMapping['ShippingCity'] = 'city_delivery';
        $orderMapping['ShippingCountry'] = 'country_delivery';
        $orderMapping['ShippingPostalCode'] = 'postcode_delivery';
        $orderMapping['ShippingStreet'] = 'address1_delivery, address2_delivery';
        $orderMapping['ShippingState'] = 'state_delivery';
        $orderMapping['BillToContactId'] = 'sf_invoice_id';
        $orderMapping['ShipToContactId'] = 'sf_delivery_id';
        $orderMapping['webkul_ess_ps__Product_tax__c'] = 'total_products_wt - total_products';
        $orderMapping['webkul_ess_ps__Voucher_Price__c'] = 'total_discounts_tax_incl';
        $orderMapping['webkul_ess_ps__Shipping_fee__c'] = 'total_shipping_tax_incl';
        $orderMapping['webkul_ess_ps__Prestashop_order_Carrier__c'] = 'order_carrier_name';
        $orderMapping['webkul_ess_ps__Prestashop_Order_ID__c'] = 'id_order';
        $orderMapping['webkul_ess_ps__Prestashop_Order_status__c'] = 'order_status';
        $orderMapping['webkul_ess_ps__Prestashop_Payment_Method__c'] = 'payment';
        $orderMapping['webkul_ess_ps__Prestashop_Refrence_Code__c'] = 'reference';

        $smartyVars = array(
            'psImgDir' => _PS_IMG_,
            'psCurrencies' => Currency::getCurrencies(),
            'psLanguages' => Language::getLanguages(false),
            'WK_SALESFORCE_TOKEN' => Configuration::get('WK_SALESFORCE_TOKEN'),
            'WK_SALESFORCE_USERNAME' => Configuration::get('WK_SALESFORCE_USERNAME'),
            'WK_SALESFORCE_PASSWORD' => Configuration::get('WK_SALESFORCE_PASSWORD'),
            'WK_SALESFORCE_COMPANY_ADDRESS' => Configuration::get('WK_SALESFORCE_COMPANY_ADDRESS'),
            'wksf_sync_contact_to_individual' => Configuration::get('WK_SALESFORCE_SYNC_CONTACT_TO_INDIVIDUAL'),
            'wksf_save_images_in_file' => Configuration::get('WK_SALESFORCE_SAVE_IMAGE_TO_FILE'),
            'wksf_sync_contact_to_individual_account_id' => Configuration::get('WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER'),
            'wksfpersonRecordType' => Configuration::get('WK_SALESFORCE_RECORD_TYPE'),
            'wksf_sync_contact_to_account_id_for_guest' => Configuration::get('WK_SALESFORCE_ACCOUNT_FOR_GUEST'),
            'salesforceOrgCurrency' => Configuration::get('WK_SALESFORCE_ID_CURRENCY_ORG'),
            'UserFields' => json_encode($userMapping),
            'productFields' => json_encode($productMapping),
            'orderFields' => json_encode($orderMapping),
        );

        $priceBooks = Configuration::get('WK_SALESFORCE_PRICEBOOKS');
        $folders = Configuration::get('WK_SALESFORCE_FOLDERS');

        if (isset($priceBooks) && isset($folders)) {
            $smartyVars['priceBooks'] = json_decode($priceBooks, true);
            $smartyVars['folders'] = json_decode($folders, true);

            $smartyVars['updateStandardPricebook'] = Configuration::get(
                'WK_SALESFORCE_UPDATE_STANDARD_PRICEBOOK'
            );

            $prevContactUs = WkSalesForceContactUsMapping::getPreviousContactUsData();

            if ($prevContactUs) {
                $smartyVars['prevContactUs'] = $prevContactUs;
            }
        }
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);

        if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {

            $smartyVars['createLead'] = Configuration::get(
                'WK_SALESFORCE_CREATE_LEAD_FOR_REGISTERED_USER'
            );
            $smartyVars['synchLead'] = Configuration::get(
                'WK_SALESFORCE_LEAD_SYNCH_REALTIME'
            );
            $smartyVars['syncCustomer'] = Configuration::get(
                'WK_SALESFORCE_CUSTOMER_SYNCH_REALTIME'
            );
            $smartyVars['syncCategory'] = Configuration::get(
                'WK_SALESFORCE_CATEGORY_SYNCH_REALTIME'
            );
            $smartyVars['syncOrder'] = Configuration::get(
                'WK_SALESFORCE_ORDER_SYNCH_REALTIME'
            );
            $smartyVars['syncProd'] = Configuration::get(
                'WK_SALESFORCE_PRODUCT_SYNCH_REALTIME'
            );
            $smartyVars['syncAddress'] = Configuration::get(
                'WK_SALESFORCE_ADDRESS_SYNCH_REALTIME'
            );
            $smartyVars['createContract'] = Configuration::get(
                'WK_SALESFORCE_CREATE_CONTRACT_FOR_ORDER'
            );
            $smartyVars['createPDF'] = Configuration::get(
                'WK_SALESFORCE_CREATE_PDF_INVOICE_FOR_ORDER'
            );
            $smartyVars['sfaccounts'] = json_decode(
                Configuration::get(
                    'WK_SALESFORCE_ACCOUNTS_LIST'
                )
            );
            $smartyVars['personRecordTypes'] = json_decode(
                Configuration::get(
                    'WK_SALESFORCE_PERSON_RECORD_TYPE'
                )
            );
        }

        $this->context->smarty->assign($smartyVars);
        $this->fields_form = array(
            'submit' => array(
                'title' => $this->trans('Save'),
                'name' => 'apisettings'
            )
        );
        return parent::renderForm();
    }

    /**
     * Function  to get 
     *
     * @return void
     */
    public function validateAPIDetails()
    {

        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);

        if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
            // $accounts = self::getAllSfAccounts();
            // Configuration::updateGlobalValue(
            //     'WK_SALESFORCE_ACCOUNTS_LIST',
            //     json_encode($accounts)
            // );
            $personRecordTypes = WkSalesForceREST::getPersonRecordType();

            Configuration::updateGlobalValue(
                'WK_SALESFORCE_PERSON_RECORD_TYPE',
                json_encode($personRecordTypes)
            );
            $folders = WkSalesForceREST::getFolderBySOAPClient();

            $priceBooks = WkSalesForceREST::getPriceBookBySOAPClient();
            $standardPriceBook = WkSalesForceREST::getStandardPriceBookBySOAPClient();

            $response = WkSalesForceREST::getObjectDescription('Account');
            Configuration::updateGlobalValue('PS_IS_PERSON_ORG', false);
          
            if (isset($response->fields)) {
                foreach ($response->fields as $accountField) {
                    if ($accountField->name == 'IsPersonAccount') {
                        Configuration::updateGlobalValue('PS_IS_PERSON_ORG', true);
                        break;
                    }
                }
            }      
            if (isset($folders) && isset($priceBooks)) {

                $currencyId = Configuration::get('PS_CURRENCY_DEFAULT');

                $sfCurrencyIsoCode = WkSalesForceREST::getCorporateCurrency();
                if ($sfCurrencyIsoCode) {
                    $sfCurrencyId = Currency::getIdByIsoCode($sfCurrencyIsoCode);
                    if ($sfCurrencyId) {
                        $currencyId = $sfCurrencyId;
                    }
                }

                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_STANDARDBOOK',
                    $standardPriceBook
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_FOLDERS',
                    json_encode($folders)
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_PRICEBOOKS',
                    json_encode($priceBooks)
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_ID_CURRENCY',
                    $currencyId
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_ID_CURRENCY_ORG',
                    $currencyId
                );

                Tools::redirectAdmin(
                    $this->context->link->getAdminLink(
                        'AdminSalesForceConfiguration'
                    ) . '&conf=6'
                );
            } else {
                $this->errors[] = $this->trans('Error. Either Pricebook or Folder not found.');
            }
        } else {
            $this->errors[] = $this->trans('Your salesforce Org not yet Connected.');
            Configuration::updateGlobalValue('WK_SALESFORCE_PRICEBOOKS', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_FOLDERS', '');
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function postProcess()
    {
        if (Tools::isSubmit('apisettings')) {
          
            $this->validateAPIDetails();
        } elseif (Tools::isSubmit('configsettings')) {
            $guest_account_val = Tools::getValue('WK_SALESFORCE_ACCOUNT_FOR_GUEST');
            $query1 = "SELECT Id FROM Account WHERE Id='" . $guest_account_val . "'";
            $guest_account_exist = WkSalesForceREST::getSObject($query1);

            if (SALESFORCE_ORG == 'B') {

                $syncAllContactToAccount = Tools::getValue('synchAllContactToAccount');
                $main_account_id = Tools::getValue('WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER');

                $query = "SELECT Id FROM Account WHERE Id='" . $main_account_id . "'";
                $main_account_exist = WkSalesForceREST::getSObject($query);
            }
            if (SALESFORCE_ORG == 'B' && $syncAllContactToAccount == 0 && empty($main_account_id)) {
                $this->errors[] = $this->trans('Your salesforce Account is empty.');
                Configuration::updateGlobalValue('WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_SYNC_CONTACT_TO_INDIVIDUAL', 0);
                if (empty($guest_account_val)) {
                    $this->errors[] = $this->trans('Your salesforce Guest Account is empty.');
                    Configuration::updateGlobalValue('WK_SALESFORCE_ACCOUNT_FOR_GUEST', '');
                }
            } elseif (SALESFORCE_ORG == 'B' && empty($guest_account_val)) {
                Configuration::updateGlobalValue('WK_SALESFORCE_SYNC_CONTACT_TO_INDIVIDUAL', $syncAllContactToAccount);
                Configuration::updateGlobalValue('WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER', $main_account_id);
                $this->errors[] = $this->trans('Your salesforce Guest Account is empty.');
                Configuration::updateGlobalValue('WK_SALESFORCE_ACCOUNT_FOR_GUEST', '');
            } elseif (SALESFORCE_ORG == 'B' && $syncAllContactToAccount == 0 && !$main_account_exist) {
                $this->errors[] = $this->trans('Invalid Id in salesforce main account field.');
            } elseif (SALESFORCE_ORG == 'B' && !$guest_account_exist) {
                $this->errors[] = $this->trans('Invalid Id in salesforce guest account field.');
            } else {
                $selectedFolder = Tools::getValue('folder');
                $selectedPriceBook = Tools::getValue('price_book');
                $priceBooks = Configuration::get('WK_SALESFORCE_PRICEBOOKS');
                $priceBooks = json_decode($priceBooks, true);

                if (isset($priceBooks)) {
                    foreach ($priceBooks as $key => $priceBook) {
                        if ($priceBook['id'] == $selectedPriceBook) {
                            $priceBooks[$key]['active'] = 1;
                        } else {
                            $priceBooks[$key]['active'] = 0;
                        }
                    }
                }

                $folders = Configuration::get('WK_SALESFORCE_FOLDERS');
                $folders = json_decode($folders, true);
                if (isset($folders)) {
                    foreach ($folders as $key => $folder) {
                        if ($folder['id'] == $selectedFolder) {
                            $folders[$key]['active'] = 1;
                        } else {
                            $folders[$key]['active'] = 0;
                        }
                    }
                }
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_FOLDERS',
                    json_encode($folders)
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_PRICEBOOKS',
                    json_encode($priceBooks)
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_UPDATE_STANDARD_PRICEBOOK',
                    Tools::getValue('updateStandardPricebook')
                );

                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_COMPANY_ADDRESS',
                    Tools::getValue('WK_SALESFORCE_COMPANY_ADDRESS')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_SAVE_IMAGE_TO_FILE',
                    Tools::getValue('saveImageinFile')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_SYNC_CONTACT_TO_INDIVIDUAL',
                    Tools::getValue('synchAllContactToAccount')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER',
                    Tools::getValue('WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_RECORD_TYPE',
                    Tools::getValue('personRecordTypeId')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_ACCOUNT_FOR_GUEST',
                    Tools::getValue('WK_SALESFORCE_ACCOUNT_FOR_GUEST')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_LEAD_SYNCH_REALTIME',
                    Tools::getValue('synchLead')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_CREATE_LEAD_FOR_REGISTERED_USER',
                    Tools::getValue('createLead')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_CUSTOMER_SYNCH_REALTIME',
                    Tools::getValue('syncCustomer')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_PRODUCT_SYNCH_REALTIME',
                    Tools::getValue('syncProd')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_CATEGORY_SYNCH_REALTIME',
                    Tools::getValue('syncCategory')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_CREATE_CONTRACT_FOR_ORDER',
                    Tools::getValue('createContract')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_CREATE_PDF_INVOICE_FOR_ORDER',
                    Tools::getValue('createPDF')
                );
                Configuration::updateGlobalValue(
                    'WK_SALESFORCE_ORDER_SYNCH_REALTIME',
                    Tools::getValue('syncOrder')
                );

                $customerSyncRealValue = Configuration::get('WK_SALESFORCE_CUSTOMER_SYNCH_REALTIME');

                if ($customerSyncRealValue == 0) {
                    Configuration::updateGlobalValue('WK_SALESFORCE_ADDRESS_SYNCH_REALTIME', 0);
                } else {
                    Configuration::updateGlobalValue(
                        'WK_SALESFORCE_ADDRESS_SYNCH_REALTIME',
                        Tools::getValue('syncAddress')
                    );
                }
                Tools::redirectAdmin(
                    $this->context->link->getAdminLink(
                        'AdminSalesForceConfiguration'
                    ) . '&conf=6'
                );
            }
        } elseif (Tools::getValue('refreshAPI')) {
            $this->validateAPIDetails();
        }
        parent::postProcess();
    }

    /**
     * Undocumented function
     *
     * @param boolean $isNewTheme theme
     * 
     * @return void
     */
    public function setMedia($isNewTheme = false)
    {
        parent::setMedia($isNewTheme);
        $this->addCSS(
            _MODULE_DIR_ . 'salesforceconnector/views/css/admin_customers.css'
        );
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessShowWkModuleTabs()
    {
        try {
            $tabData = array('active' => '1');
            //delete values of salesforce lead id
            $res = Db::getInstance()->update(
                'tab',
                $tabData,
                '`module` = \'salesforceconnector\''
            );
        } catch (Exception $e) {
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessHideWkModuleTabs()
    {
        try {
            $tabData = array('active' => '0');
            //delete values of salesforce lead id
            $res = Db::getInstance()->update(
                'tab',
                $tabData,
                '`module` = \'salesforceconnector\' AND (`class_name`!= \'AdminSalesForceConfiguration\' AND `class_name` != \'AdminSalesForceConnector\')'
            );
        } catch (Exception $e) {
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessResetMappingFromPrestashop()
    {
        try {
            Db::getInstance()->query(
                'TRUNCATE TABLE `' . _DB_PREFIX_ . 'wk_salesforce_categories_mapping`'
            );
            Db::getInstance()->query(
                'TRUNCATE TABLE `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping`'
            );
            //delete values of salesforce lead id
            $prestaStatusId = array('1', '2', '3', '4');
            $res = DB::getInstance()->update(
                'wk_salesforce_contact_us_status_mapping',
                array('salesforce_lead_status' => '', 'salesforce_lead_status_id' => '1'),
                '`presta_id_status`  IN ( ' . implode(",", $prestaStatusId) . ')'
            );

            // Db::getInstance()->query(
            //     'TRUNCATE TABLE `'._DB_PREFIX_.'wk_salesforce_contact_us_status_mapping`'
            // );
            Db::getInstance()->query(
                'TRUNCATE TABLE `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping`'
            );
            Db::getInstance()->query(
                'TRUNCATE TABLE `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`'
            );
            Db::getInstance()->query(
                'TRUNCATE TABLE `' . _DB_PREFIX_ . 'wk_salesforce_orders_mapping`'
            );
            Db::getInstance()->query(
                'TRUNCATE TABLE `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping`'
            );
            die(json_encode('truncated'));
        } catch (Exception $e) {
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessConnectOrg()
    {
        $code = $_REQUEST['obj']['code'];
        $environment = $_REQUEST['obj']['instance'];

        $appConsumerKey = '3MVG9ZL0ppGP5UrDA7HyDFxtDHuTz5Z68bMAEeQUGDk1.j6VEl7dx6FRgqF_w.YICMegF5JBVOg9zl1tgvGEW';
        $appConsumerSecret = '86F4E4DF7F171D1CB2C4C6A36602D5440945C857D3032C5AD6A5688F3C5A933C';

        $curlObj = curl_init();
        if ($environment == 'production') {

            curl_setopt(
                $curlObj,
                CURLOPT_URL,
                'https://login.salesforce.com/services/oauth2/token?grant_type=authorization_code&client_id=' . $appConsumerKey . '&client_secret=' . $appConsumerSecret . '&redirect_uri=' . urlencode("https://eshopsync.com/connector/auth.php") . '&code=' . $code
            );
        } else {
            curl_setopt($curlObj, CURLOPT_URL, 'https://test.salesforce.com/services/oauth2/token?grant_type=authorization_code&client_id=' . $appConsumerKey . '&client_secret=' . $appConsumerSecret . '&redirect_uri=' . urlencode("https://eshopsync.com/connector/auth.php") . '&code=' . $code);
        }
        curl_setopt($curlObj, CURLOPT_POST, 1);
        curl_setopt($curlObj, CURLOPT_RETURNTRANSFER, true);

        $result = curl_exec($curlObj);

        curl_close($curlObj);

        //get Account SObject data
        $decodeResult = json_decode($result);
     
        if (isset($decodeResult->error)) {
            die(json_encode('error'));
        } else {
            $decodeResult->environment = $environment;
            $result = json_encode($decodeResult);
            $accessToken = $decodeResult->access_token;
            $instanceUrl = $decodeResult->instance_url;
            $tokenType = $decodeResult->token_type;
            $resultId = $decodeResult->id;
            $userIdData = explode('/', $resultId);
            $userId = end($userIdData);
            $orgId = $userIdData[key($userIdData) - 1];

            $ch = curl_init();
            $url = $instanceUrl . '/services/data/v44.0/sobjects/User/' . $userId;
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_ENCODING, "");
            curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_HTTP_VERSION, "CURL_HTTP_VERSION_1_1");

            // curl_setopt($ch, CURLOPT_POSTFIELDS, "token=".$accessToken);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    "Authorization: " . $tokenType . " " . $accessToken,
                    "Cache-Control: no-cache"
                )
            );
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");

            $resp = curl_exec($ch);

            if (curl_error($ch)) {
            } else {
                $responseData = json_decode($resp);

                if (is_array($responseData) && isset($responseData[0]) && $responseData[0]->errorCode != "") {
                    $errorMsg = $responseData[0]->message;
                    die(json_encode('error'));
                } else {
                    $connectedUserData = new stdClass();
                    $connectedUserData->username = $responseData->Username;
                    $connectedUserData->company_name = $responseData->CompanyName;
                    $connectedUserData->name = $responseData->Name;
                    $connectedUserData->email = $responseData->Email;
                    // $connectedUserString = json_encode($connectedUserData);
                    //GET ORG DATA
                    if (isset($connectedUserData->company_name) && $connectedUserData->company_name) {
                        $orgName = $connectedUserData->company_name;
                    }

                    $query = "SELECT CreatedDate,Id,InstanceName,OrganizationType FROM Organization WHERE Id ='" . $orgId . "'";
                    //->records
                    // $response = $this->defaultModel->getSFObject($query, false);
                    //get Organization Details
                    $ch = curl_init();
                    $url = $instanceUrl . '/services/data/v44.0/query/?q=' . urlencode($query);

                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_ENCODING, "");
                    curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                    curl_setopt($ch, CURLOPT_HTTP_VERSION, "CURL_HTTP_VERSION_1_1");

                    // curl_setopt($ch, CURLOPT_POSTFIELDS, "token=".$accessToken);
                    curl_setopt(
                        $ch,
                        CURLOPT_HTTPHEADER,
                        array(
                            "Authorization: " . $tokenType . " " . $accessToken,
                            "Cache-Control: no-cache"
                        )
                    );
                    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");

                    $response = curl_exec($ch);
                    if (curl_error($ch)) {
                        'CURL_ERR - ' . curl_error($ch);
                        die;
                    } else {
                        $orgData = json_decode($response);

                        $orgDataRecords = $orgData->records[0];
                        // $connectedOrgData = new stdClass();
                        $connectedUserData->org_id = $orgDataRecords->Id;
                        $connectedUserData->org_type = $orgDataRecords->OrganizationType;
                        $connectedUserData->instance_name = $orgDataRecords->InstanceName;
                        $connectedUserData->created_date = $orgDataRecords->CreatedDate;

                        $connectedUserString = json_encode($connectedUserData);

                        $returnData = array();
                        $returnData['token_data'] = $result;
                        $returnData['org_details'] = $connectedUserString;
                    }
                }
            }
        }
       
        /////DDDD
        if (isset($result) && isset($connectedUserString)) {
            Configuration::updateGlobalValue('WK_SALESFORCE_TOKEN_DATA', $result);
            Configuration::updateGlobalValue('WK_SALESFORCE_ORG_DETAILS', $connectedUserString);
            $tabData = array('active' => '1');
            //delete values of salesforce lead id
            $res = Db::getInstance()->update(
                'tab',
                $tabData,
                '`module` = \'salesforceconnector\''
            );
            die(json_encode('connected'));
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessDisConnectApp()
    {
        //Remove configuration values
        $refreshToken = $_REQUEST['obj']['refreshToken'];
        $instanceUrl = $_REQUEST['obj']['instanceUrl'];
        $deleteConfig = $_REQUEST['deleteConfig'];

        $ch = curl_init();
        $url = $instanceUrl . '/services/oauth2/revoke';

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "token=" . $refreshToken);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                "Cache-Control: no-cache",
                "Content-Type: application/x-www-form-urlencoded"
            )
        );
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");

        $response = curl_exec($ch);
        if (curl_error($ch)) {
            'CURL_ERR - ' . curl_error($ch);
            die;
        } else {
            Configuration::updateGlobalValue('WK_SALESFORCE_TOKEN_DATA', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_ORG_DETAILS', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_PRICEBOOKS', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_FOLDERS', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_STANDARDBOOK', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_ID_CURRENCY', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_STATUS_MAP', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_CUSTOMER_FIELD_MAP', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_PRODUCT_FIELD_MAP', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_FIELD_MAP', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_CONTACTUS_STATUS_MAPPING', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_RECORD_TYPE', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER', '');
            Configuration::updateGlobalValue('WK_SALESFORCE_ACCOUNT_FOR_GUEST', '');
            $tabData = array('active' => '0');
            $res = Db::getInstance()->update(
                'tab',
                $tabData,
                '`module` = \'salesforceconnector\' AND (`class_name`!= \'AdminSalesForceConfiguration\' AND `class_name` != \'AdminSalesForceConnector\')'
            );

            if (isset($deleteConfig) && $deleteConfig) {
                Configuration::updateGlobalValue('WK_SALESFORCE_DEFAULT_PAYMENT_METHOD', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_DEFAULT_SHIPPING_METHOD', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_UPDATE_STANDARD_PRICEBOOK', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_SAVE_IMAGE_TO_FILE', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_SYNC_CONTACT_TO_INDIVIDUAL', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_CREATE_LEAD_FOR_REGISTERED_USER', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_CREATE_CONTRACT_FOR_ORDER', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_CREATE_PDF_INVOICE_FOR_ORDER', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_ADDRESS_SYNCH_REALTIME', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_CATEGORY_SYNCH_REALTIME', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_CUSTOMER_SYNCH_REALTIME', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_PRODUCT_SYNCH_REALTIME', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_SYNCH_REALTIME', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_LEAD_SYNCH_REALTIME', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_COMPANY_ADDRESS', '');
            }
            die(json_encode('revoked'));
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getAllSfAccounts()
    {
        $query = 'SELECT Id,Name FROM Account';
        $acountsData = WkSalesForceREST::getSObject($query);
        return $acountsData;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessAddLeadToSalesForce()
    {
        $result = array(
            'status' => 'Failed',
            'msg' => $this->trans('There is some technical problem.')
        );

        $statusId = Tools::getValue('statusId');
        $idCustomerMessage = Tools::getValue('idCustomerMessage');
        $objContactUs = new WkSalesForceContactUsMapping();
        $messageData = $objContactUs->getInfoByIdCustomerMessage($idCustomerMessage);

        if ($messageData) {
            $objStatusMapping = new WkSalesForceContactUsStatusMapping();
            // $statusText = $objStatusMapping->getSalesForceStatusTextById($statusId);
            $leadInfo = $objContactUs->createLeadOnSalesForce($messageData);

            if (!$leadInfo['isError']) {
                $result['status'] = 'Success';
                $objContactUs->presta_id_customer_message = $idCustomerMessage;
                $objContactUs->email = $messageData['contact_email'];
                $objContactUs->message = $messageData['contact_message'];
                $objContactUs->salesforce_lead_id = $leadInfo['id'];
                $objContactUs->synch_req = 0;
                $objContactUs->status = $statusId;
                $objContactUs->save();

                if ($objContactUs->id) {
                    $result['msg'] = $this->trans('Lead created successfully on salesforce.');
                } else {
                    $result['msg'] = $this->trans('Lead created successfully on salesforce while there is some problem in saving lead data in prestashop.');
                }
            } else {
                if (is_array($leadInfo) && array_key_exists('errorMsg', $leadInfo)) {
                    $result['msg'] = $leadInfo['errorMsg'];
                } else {
                    $result['msg'] = $this->trans('There is some technical problem in creating lead on salesforce.');
                }
            }
        } else {
            $result['msg'] = $this->trans('No data found for this entry.');
        }
        die(json_encode($result));
    }

    public static function ajaxProcessDeleteLogs()
    {
        WkSalesForceREST::getLogFileforDeletion();
    }
}
