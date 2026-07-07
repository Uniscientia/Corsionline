<?php

require_once 'classes/SalesForceClassInclude.php';
include_once _PS_MODULE_DIR_ . 'salesforceconnector/classes/WebserviceSpecificManagementWkCustomer.php';
/**
 * Prestashop Salesforce Connector
 *
 * @category   Connector
 * @package    SalesForceConnector
 * @subpackage SalesForceConnector
 * @author     Webkul software private limited <support@webkul.com>
 * @copyright  2010 Webkul software, Inc. All rights reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @version    v3.2
 * @link       Technical Support:  Forum - https://webkul.uvdesk.com/
 **/
class SalesForceConnector extends Module
{
    const _INSTALL_SQL_FILE_ = 'install.sql';
    /**
     * Undocumented function
     */
    public function __construct()
    {
        $this->name = 'salesforceconnector';
        $this->tab = 'administration';
        $this->version = '3.2';
        $this->author = 'Webkul';
        parent::__construct();
        $this->displayName = $this->trans('SalesForce Connector');
        $this->description = $this->trans('Synchronize PrestaShop Products, Orders, Customers and Categories to SalesForce and Synchronize SalesForce Products and Orders to PrestaShop.');
        $this->confirmUninstall = $this->trans('Are you sure you want to uninstall? All your mapping data will be lost.');
        if (!function_exists('curl_version') && !extension_loaded('soap')) {
            $this->warning = $this->trans('Soap and Curl must be configured before using this module.');
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getContent()
    {
        Tools::redirectAdmin(
            $this->context->link->getAdminLink('AdminSalesForceConfiguration')
        );
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function hookDisplayBackOfficeHeader()
    {
        $this->context->controller->addCss($this->_path . 'views/css/admin/css/salesforcetabmenu.css');
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function install()
    {
        if (!file_exists(dirname(__FILE__) . '/' . self::_INSTALL_SQL_FILE_)) {
            return false;
        } elseif (!$sql = Tools::file_get_contents(dirname(__FILE__) . '/' . self::_INSTALL_SQL_FILE_)) {
            return (false);
        }

        $sql = str_replace(
            array('PREFIX_', 'ENGINE_TYPE'),
            array(_DB_PREFIX_, _MYSQL_ENGINE_),
            $sql
        );
        $sql = preg_split(
            "/;\s*[\r\n]+/",
            $sql
        );

        foreach ($sql as $query) {
            if ($query) {
                if (!Db::getInstance()->execute(trim($query))) {
                    return false;
                }
            }
        }

        if (
            !parent::install()
            || !$this->callInstallTab()
            || !$this->registerHook('addWebserviceResources')
            || !$this->registerHook('actionCategoryAdd')
            // || !$this->registerHook('actionValidateOrder')
             || !$this->registerHook('actionCategoryUpdate')
            || !$this->registerHook('displayBackOfficeHeader')
            // || !$this->registerHook('actionOrderStatusUpdate')
             || !$this->registerHook('actionCustomerAccountAdd')
            || !$this->registerHook('actionCustomerAccountUpdate')
            || !$this->registerHook('wkActionAfterContactUsStatusUpdate')
            || !$this->registerHook('actionObjectCustomerMessageAddAfter')
            || !$this->registerHook('actionObjectAddressAddAfter')
            || !$this->registerHook('actionObjectAddressUpdateAfter')
            || !$this->registerHook('actionObjectCustomerAddressAddAfter')
            || !$this->registerHook('actionObjectCustomerAddressUpdateAfter')
            || !$this->registerHook('actionObjectCustomerAddAfter')
            || !$this->registerHook('actionObjectCustomerUpdateAfter')
            || !$this->registerHook('actionObjectOrderUpdateAfter')
            || !$this->registerHook('actionProductSave')
            || !$this->registerHook('actionObjectProductAddAfter')

        ) {
            return false;
        }

        Configuration::updateGlobalValue('WK_SALESFORCE_COMPANY_ADDRESS', 1);
        Configuration::updateGlobalValue('WK_SALESFORCE_ID_CURRENCY_ORG', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_LEAD_SYNCH_REALTIME', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_SYNCH_REALTIME', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_PRODUCT_SYNCH_REALTIME', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_CUSTOMER_SYNCH_REALTIME', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_CATEGORY_SYNCH_REALTIME', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_ADDRESS_SYNCH_REALTIME', 0);
        Configuration::updateGlobalValue(
            'WK_SALESFORCE_INSTALL_TIME',
            date('Y-m-d H:i:s')
        );
        Configuration::updateGlobalValue('WK_SALESFORCE_CREATE_CONTRACT_FOR_ORDER', 1);
        Configuration::updateGlobalValue('WK_SALESFORCE_CREATE_LEAD_FOR_REGISTERED_USER', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_ACCOUNT_FOR_GUEST', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_SYNC_CONTACT_TO_INDIVIDUAL', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_SAVE_IMAGE_TO_FILE', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_UPDATE_STANDARD_PRICEBOOK', 0);
        Configuration::updateGlobalValue('WK_SALESFORCE_RECORD_TYPE', 0);

        return true;
    }

    public function enable($force_all = false)
    {
        return parent::enable($force_all)
        && $this->callInstallTab();
    }

    public function disable($force_all = false)
    {
        return parent::disable($force_all)
        && $this->uninstallTab();
    }

    public function hookAddWebserviceResources()
    {

        return array(

            'wkcustomer' => array(

                'description' => 'webkul Custom Customer',

                'specific_management' => true,

            ),

        );

    }
    public function hookActionProductSave($params)
    {
        $product_id = $params['id_product']; // Product Id
        $product = $params['product']; // Product Object

        $checksfproduct = new Product($product_id);

        if (isset($checksfproduct->meta_title[1]) && $checksfproduct->meta_title[1] == 'sfproduct') {
            $product_id = 0;
        }

        if ($product_id && Configuration::get('WK_SALESFORCE_PRODUCT_SYNCH_REALTIME')) {

            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);

            if (!$GLOBALS['IS_SF_CALL']) {
                if (isset($sfTokenData->access_token)) {
                    $objProductMapping = new WkSalesForceProductsMapping();
                    try {
                        $productList = $objProductMapping->getProductDataById($product_id, $product->id_shop_default);
                        $res = $objProductMapping->createOrUpdateProductProcessBulk($productList);
                    } catch (Exception $e) {
                        $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                        WkSalesForceREST::createLog('Debug', $logmsg);
                    }
                }
            } else {
                // $GLOBALS['IS_SF_CALL'] = False;
            }

        }
    }

    /**
     * Function for inserting Category at real time on salesforce
     *
     * @param [object] $params category parameters
     *
     * @return void
     */
    public function hookActionCategoryAdd($params)
    {
        $psIdCategory = $params['category']->id;
        if ($psIdCategory && Configuration::get('WK_SALESFORCE_CATEGORY_SYNCH_REALTIME')) {
            $objCategoryMapping = new WkSalesForceCategoriesMapping();
            $objCategoryMapping->checkAndCreateAllParentCategories($psIdCategory, true);
        }
    }

    /**
     * Function for Updating Category at real time on salesforce
     *
     * @param [object] $params category parameters
     *
     * @return void
     */
    public function hookActionCategoryUpdate($params)
    {

        $psIdCategory = $params['category']->id;

        if ($psIdCategory && Configuration::get('WK_SALESFORCE_CATEGORY_SYNCH_REALTIME')) {
            $objCategoryMapping = new WkSalesForceCategoriesMapping();
            $idShop = $params['category']->id_shop_default;

            $categoryInfo = $objCategoryMapping->getDataByPsCatId($psIdCategory, $idShop);

            // if ($categoryInfo) {
            $sfCategoryId = $objCategoryMapping->createOrUpdateCategory(
                $psIdCategory,
                Configuration::get('PS_LANG_DEFAULT'),
                0,
                true
            );
            //}
        }
    }

    /**
     * Function used when customer is created from back end
     *
     * Undocumented function
     *
     * @param [type] $params params
     *
     * @return void
     */
    public function hookActionObjectProductAddAfter($params)
    {
        // $logmsg = ' * hookActionObjectProductAddAfter * ';
        // WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
        // $product_id = $params['object']->id; // Product Id
        // $product = $params['object']; // Product Object
        // if ($product_id && Configuration::get('WK_SALESFORCE_PRODUCT_SYNCH_REALTIME')) {
        //     $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        //     $sfTokenData = json_decode($sfTokenData);
        //     if (isset($sfTokenData->access_token)) {
        //         $objProductMapping = new WkSalesForceProductsMapping();
        //         try {
        //             $productList = $objProductMapping->getProductDataById($product_id, $product->id_shop_default);
        //             $res = $objProductMapping->createOrUpdateProductProcessBulk($productList);
        //         } catch (Exception $e) {
        //             $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
        //             WkSalesForceREST::createLog('Debug', $logmsg);
        //         }
        //     }
        // }
    }
    public function hookActionObjectCustomerAddAfter($params)
    {

        $psIdCustomer = $params['object']->id;
        if ($psIdCustomer && Configuration::get('WK_SALESFORCE_CUSTOMER_SYNCH_REALTIME')) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);
            if (isset($sfTokenData->access_token)) {
                $objCustomerMapping = new WkSalesForceCustomerMapping();
                try {
                    if (!$GLOBALS['IS_SF_CALL']) {
                        $objCustomerMapping->createCustomerProcess($psIdCustomer);
                    } else {
                        // $GLOBALS['IS_SF_CALL'] = False;;
                    }
                } catch (Exception $e) {
                    $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                    WkSalesForceREST::createLog('Debug', $logmsg);
                }
            }
        }
    }

    /**
     * Function used when customer is updated from back end
     *
     * Undocumented function
     *
     * @param [type] $params params
     *
     * @return void
     */
    public function hookActionObjectCustomerUpdateAfter($params)
    {

        $psIdCustomer = $params['object']->id;
        if ($psIdCustomer && Configuration::get('WK_SALESFORCE_CUSTOMER_SYNCH_REALTIME')) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);
            if (isset($sfTokenData->access_token)) {

                $objCustomerMapping = new WkSalesForceCustomerMapping();
                try {
                    if (!$GLOBALS['IS_SF_CALL']) {
                        $objCustomerMapping->createCustomerProcess($psIdCustomer);
                    } else {
                        // $GLOBALS['IS_SF_CALL'] = False;;
                    }

                } catch (Exception $e) {
                    $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                    WkSalesForceREST::createLog('Debug', $logmsg);
                }
            }
        }
    }

    /**
     * Function used when customer is created from front end
     *
     * @param [type] $params param
     *
     * @return void
     */
    public function hookActionCustomerAccountAdd($params)
    {
        $psIdCustomer = $params['newCustomer']->id;
        if ($psIdCustomer && Configuration::get('WK_SALESFORCE_CUSTOMER_SYNCH_REALTIME')) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);
            if (isset($sfTokenData->access_token)) {
                $objCustomerMapping = new WkSalesForceCustomerMapping();
                try {
                    if (!$GLOBALS['IS_SF_CALL']) {
                        $objCustomerMapping->createCustomerProcess($psIdCustomer);
                    } else {
                        // $GLOBALS['IS_SF_CALL'] = False;;
                    }
                } catch (Exception $e) {
                    $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                    WkSalesForceREST::createLog('Debug', $logmsg);
                }
            }
        }
    }

    /**
     * Function used when customer is updated from front end
     *
     * @param [type] $params param
     *
     * @return void
     */

    public function hookActionCustomerAccountUpdate($params)
    {

        $psIdCustomer = $params['customer']->id;
        if ($psIdCustomer && Configuration::get('WK_SALESFORCE_CUSTOMER_SYNCH_REALTIME')) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);
            if (isset($sfTokenData->access_token)) {
                $objCustomerMapping = new WkSalesForceCustomerMapping();
                try {
                    if (!$GLOBALS['IS_SF_CALL']) {
                        $objCustomerMapping->createCustomerProcess($psIdCustomer);
                    } else {
                        // $GLOBALS['IS_SF_CALL'] = False;;
                    }
                } catch (Exception $e) {
                    $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                    WkSalesForceREST::createLog('Debug', $logmsg);
                }
            }
        }
    }

    /**
     * Undocumented function frontend
     *
     * @param [type] $params params
     *
     * @return void
     */
    public function hookActionObjectOrderUpdateAfter($params)
    {
        try {
            if (!empty($params['order'])) {
                $psIdOrder = $params['order']->id;
                $idShop = $params['order']->id_shop;
            } elseif (!empty($params['object'])) {
                $psIdOrder = $params['object']->id;
            }
            if ($psIdOrder && Configuration::get('WK_SALESFORCE_ORDER_SYNCH_REALTIME')) {
                $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
                $sfTokenData = json_decode($sfTokenData);
                if (isset($sfTokenData->access_token)) {
                    $objOrderMapping = new WkSalesForceOrdersMapping();
                    $orderDetails = $objOrderMapping->getOrderDetailsForActionValidateOrderHook($psIdOrder);

                    if ($orderDetails) {
                        $sfProductArray = array();
                        $objProductMapping = new WkSalesForceProductsMapping();

                        foreach ($orderDetails as $key => $order) {
                            $sfProductDetails = $objProductMapping->getMapByPSProductId($order['product_id'], 'presta_product_id');
                            $sfProductInfo = $objProductMapping->createOrUpdateProductProcess(1, $order['product_id']);

                            if (!$sfProductInfo['isError']) {
                                $orderDetails[$key]['salesforce_product_id'] = $sfProductInfo['id'];
                                $sfProductArray[] = $sfProductInfo['id'];
                            }
                        }

                        if (count($sfProductArray) == count($orderDetails)) {
                            $objCustomerMapping = new WkSalesForceCustomerMapping();
                            $customerMappingInfo = $objCustomerMapping->getDataByPSCustomerId($orderDetails[0]['id_customer']);

                            // customer account found on salesforce
                            if ($customerMappingInfo) {
                                // update customer info
                                $sfCustomerInfo = $objCustomerMapping->createCustomerProcess($orderDetails[0]['id_customer'], $customerMappingInfo, $psIdOrder);
                            } else {
                                //create customer on salesforce
                                $sfCustomerInfo = $objCustomerMapping->createCustomerProcess($orderDetails[0]['id_customer'], false, $psIdOrder);
                            }
                            if (is_array($sfCustomerInfo) && array_key_exists('accountId', $sfCustomerInfo)) {
                                $contactId = false;
                                if (array_key_exists('contactId', $sfCustomerInfo)) {
                                    $contactId = $sfCustomerInfo['contactId'];
                                }
                                $orderDetailss = $objOrderMapping->getOrderDetailsBulk($psIdOrder);

                                $sfOrderInfo = $objOrderMapping->createOrUpdateOrder($orderDetailss, $sfCustomerInfo['accountId'], $contactId);
                            } elseif (!empty($sfCustomerInfo[$orderDetails[0]['id_customer']]['errorMsg'])) {
                                $sfOrderInfo[$psIdOrder]['isError'] = 1;
                                $sfOrderInfo[$psIdOrder]['errorMsg'] = $sfCustomerInfo[$orderDetails[0]['id_customer']]['errorMsg'];
                            }
                        } else {
                            $sfOrderInfo[$psIdOrder]['isError'] = 1;
                            $sfOrderInfo[$psIdOrder]['errorMsg'] = 'Error in Product Sync';
                        }
                        $isMappingExist = $objOrderMapping->getMappingDetailsByPsOrderId($psIdOrder);
                        $dateTime = date('Y-m-d H:i:s');
                        if (!$isMappingExist) {
                            if (!$sfOrderInfo[$psIdOrder]['isError']) {
                                $orderMappingData = array(
                                    'presta_order_id' => $psIdOrder,
                                    'salesforce_order_id' => $sfOrderInfo[$psIdOrder]['order_id'],
                                    'map_error' => '',
                                    'date_upd' => $dateTime,
                                );
                                $objOrderMapping->insertOrderData($orderMappingData);
                                $objOrderMapping->updateProductInOrder($orderDetails, $sfOrderInfo[$psIdOrder]['order_id']);
                            } else {
                                $orderMappingData = array(
                                    'presta_order_id' => $psIdOrder,
                                    'salesforce_order_id' => '',
                                    'map_error' => $sfOrderInfo[$psIdOrder]['errorMsg'],
                                    'date_upd' => $dateTime,

                                );
                                try {
                                    DB::getInstance()->Execute('
                                        INSERT INTO `' . _DB_PREFIX_ . 'wk_salesforce_orders_mapping` (`presta_order_id`, `salesforce_order_id`, `map_error`) VALUES ( ' . $psIdOrder . ', "","' . $sfOrderInfo[$psIdOrder]["errorMsg"] . '")');
                                } catch (Exception $e) {
                                    $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                                    WkSalesForceREST::createLog('Debug', $logmsg);
                                }
                            }
                        }

                    }
                }
            }
        } catch (Exception $e) {
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WkSalesForceREST::createLog('Debug', $logmsg);
        }
    }

    /**
     * Function to update Order status at real time on salesforce
     *
     * @param [type] $params params
     *
     * @return void
     */
    public function hookActionOrderStatusUpdate($params)
    {
        try {
            $orderNewStatus = $params['newOrderStatus']->name;
            $psIdOrder = $params['id_order'];
            if (array_key_exists('cart', $params['cart'])) {
                if (property_exists($params['cart'], 'id_shop')) {
                    $idShop = $params['cart']->id_shop;
                }
            }
            if (
                $orderNewStatus
                && $psIdOrder
                && Configuration::get('WK_SALESFORCE_ORDER_SYNCH_REALTIME')
            ) {
                $objOrderMapping = new WkSalesForceOrdersMapping();
                $isMappingExist = $objOrderMapping->getMappingDetailsByPsOrderId($psIdOrder);

                if ($isMappingExist) {
                    $objOrderMapping->updateOrderStatus($psIdOrder, $orderNewStatus);
                }
            }
        } catch (Exception $e) {
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WkSalesForceREST::createLog('Debug', $logmsg);
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $params
     *
     * @return void
     */
    public function hookActionObjectCustomerMessageAddAfter($params)
    {
        $idCustomerMessage = (int) $params['object']->id;
        $objContactUs = new WkSalesForceContactUsMapping();
        $id_shop = $params['cart']->id_shop;
        $contactUsInfo = $objContactUs->getInfoByIdCustomerMessage($idCustomerMessage, $id_shop);
        if (isset($contactUsInfo) && is_array($contactUsInfo) && count($contactUsInfo) && $id_shop == $id_shop) {
            if (isset($contactUsInfo[0]) && is_array($contactUsInfo[0])) {
                $contactUsInfo = $contactUsInfo[0];
            }
            $objStatusMapping = new WkSalesForceContactUsStatusMapping();
            $statusInfo = $objStatusMapping->getInfoByPSIdStatus(1); // 1 for open check in install.sql file
            $objContactUs->presta_id_customer_message = $idCustomerMessage;
            $objContactUs->email = $contactUsInfo['contact_email'];
            $objContactUs->message = $contactUsInfo['contact_message'];
            $objContactUs->status = $statusInfo['salesforce_lead_status_id'];
            $objContactUs->id_shop = $statusInfo['salesforce_lead_status_id'];

            if (Configuration::get('WK_SALESFORCE_LEAD_SYNCH_REALTIME')) {

                $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
                $sfTokenData = json_decode($sfTokenData);
                if (isset($sfTokenData->access_token)) {
                    $statusText = $statusInfo['salesforce_lead_status'];

                    $leadInfo = $objContactUs->createLeadOnSalesForce(
                        $contactUsInfo,
                        $statusText
                    );
                    if (!$leadInfo['isError']) {
                        $objContactUs->salesforce_lead_id = $leadInfo['sfLeadId'];
                        $objContactUs->save();
                    }
                }
            }
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $params params
     *
     * @return void
     */
    public function hookWkActionAfterContactUsStatusUpdate($params)
    {
        $id_shop = $params['cart']->id_shop;
        if (Configuration::get('WK_SALESFORCE_LEAD_SYNCH_REALTIME')) {
            $idCustomerThread = $params['id_customer_thread'];
            if ($params['id_status']) {
                $idStatus = $params['id_status'];
            } else {
                $idStatus = 2;
            }

            if ($idStatus && $idCustomerThread) {
                $objCustomerThread = new CustomerThread($idCustomerThread);
                $objCustomer = new Customer();

                if (!$objCustomer->getByEmail($objCustomerThread->email)) {
                    $objContactUs = new WkSalesForceContactUsMapping();
                    $allMsgInfo = $objContactUs->getAllDataByEmail($objCustomerThread->email);

                    if ($allMsgInfo) {
                        $objStatusMapping = new WkSalesForceContactUsStatusMapping();
                        $statusInfo = $objStatusMapping->getInfoByPSIdStatus($idStatus);
                        $statusText = $statusInfo['salesforce_lead_status'];

                        $leadResponse = $objContactUs->updateLeadStatusOnSalesForceBulk(
                            $allMsgInfo,
                            $statusText
                        );
                        if ($leadResponse && is_iterable($allMsgInfo)) {
                            foreach ($allMsgInfo as $key => $contactUsInfo) {
                                if ($leadResponse[$key]->success) {
                                    $objContactUs->updateStatusAndSFLeadIdById(
                                        $contactUsInfo['id'],
                                        $leadResponse[$key]->id,
                                        $statusInfo['salesforce_lead_status_id']
                                    );
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    /**
     * Function called when customer address is created from site back end.
     *
     * @param [type] $params params
     *
     * @return void
     */
    public function hookActionObjectCustomerAddressAddAfter($params)
    {
        $psIdAddress = (int) $params['object']->id;
        $psIdCustomer = (int) $params['object']->id_customer;
        $objCustomer = new Customer($psIdCustomer);

        if ($psIdAddress && Configuration::get('WK_SALESFORCE_ADDRESS_SYNCH_REALTIME')) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);

            if (isset($sfTokenData->access_token)) {
                $objCustomerMapping = new WkSalesForceCustomerMapping();
                $customerMappingInfo = $objCustomerMapping->getDataByPSCustomerId($psIdCustomer);

                // customer account found on salesforce
                if ($customerMappingInfo) {
                    try {
                        // update customer info
                        if (!$GLOBALS['IS_SF_CALL']) {
                            $objCustomerMapping->createCustomerProcess($psIdCustomer, $customerMappingInfo);
                        } else {
                            // $GLOBALS['IS_SF_CALL'] = False;;
                        }

                    } catch (Exception $e) {
                        $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                        WkSalesForceREST::createLog('Debug', $logmsg);
                    }
                } else {
                    //create customer on salesforce
                    if (!$GLOBALS['IS_SF_CALL']) {
                        $objCustomerMapping->createCustomerProcess($psIdCustomer);
                    } else {
                        // $GLOBALS['IS_SF_CALL'] = False;;
                    }
                }
            }
        }
    }

    /**
     * Function called when customer address is update from site back end.
     *
     * @param [type] $params params
     *
     * @return void
     */
    public function hookActionObjectCustomerAddressUpdateAfter($params)
    {
        $psIdAddress = (int) $params['object']->id;
        $psIdCustomer = (int) $params['object']->id_customer;
        $objCustomer = new Customer($psIdCustomer);

        if ($psIdAddress && Configuration::get('WK_SALESFORCE_ADDRESS_SYNCH_REALTIME')) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);

            if (isset($sfTokenData->access_token)) {
                $objCustomerMapping = new WkSalesForceCustomerMapping();
                $customerMappingInfo = $objCustomerMapping->getDataByPSCustomerId($psIdCustomer);

                // customer account found on salesforce
                if ($customerMappingInfo) {
                    try {
                        // update customer info
                        // $objCustomerMapping->createCustomerProcess($psIdCustomer, $customerMappingInfo);
                        if (!$GLOBALS['IS_SF_CALL']) {
                            $objCustomerMapping->createCustomerProcess($psIdCustomer, $customerMappingInfo);
                        } else {
                            // $GLOBALS['IS_SF_CALL'] = False;;
                        }
                    } catch (Exception $e) {
                        $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                        WkSalesForceREST::createLog('Debug', $logmsg);
                    }
                } else {
                    //create customer on salesforce
                    if (!$GLOBALS['IS_SF_CALL']) {
                        $objCustomerMapping->createCustomerProcess($psIdCustomer);
                    } else {
                        // $GLOBALS['IS_SF_CALL'] = False;;
                    }
                }
            }
        }
    }

    /**
     * Function called when customer address is created from site front end.
     *
     * @param [type] $params params
     *
     * @return void
     */
    public function hookActionObjectAddressAddAfter($params)
    {
        $psIdAddress = (int) $params['object']->id;
        $psIdCustomer = (int) $params['object']->id_customer;
        $objCustomer = new Customer($psIdCustomer);

        if ($psIdAddress && Configuration::get('WK_SALESFORCE_ADDRESS_SYNCH_REALTIME')) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);

            if (isset($sfTokenData->access_token)) {
                $objCustomerMapping = new WkSalesForceCustomerMapping();
                $customerMappingInfo = $objCustomerMapping->getDataByPSCustomerId($psIdCustomer);

                // customer account found on salesforce
                if ($customerMappingInfo) {
                    try {
                        // update customer info
                        // $objCustomerMapping->createCustomerProcess($psIdCustomer, $customerMappingInfo);
                        if (!$GLOBALS['IS_SF_CALL']) {
                            $objCustomerMapping->createCustomerProcess($psIdCustomer, $customerMappingInfo);
                        } else {
                            // $GLOBALS['IS_SF_CALL'] = False;;
                        }
                    } catch (Exception $e) {
                        $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                        WkSalesForceREST::createLog('Debug', $logmsg);
                    }
                } else {
                    //create customer on salesforce
                    if (!$GLOBALS['IS_SF_CALL']) {
                        $objCustomerMapping->createCustomerProcess($psIdCustomer);
                    } else {
                        // $GLOBALS['IS_SF_CALL'] = False;;
                    }
                }
            }
        }
    }

    /**
     * Function called when customer address is updated from site front end.
     *
     * @param [type] $params params
     *
     * @return void
     */
    public function hookActionObjectAddressUpdateAfter($params)
    {
        $psIdAddress = (int) $params['object']->id;
        $psIdCustomer = (int) $params['object']->id_customer;
        $objCustomer = new Customer($psIdCustomer);

        if ($psIdAddress && Configuration::get('WK_SALESFORCE_ADDRESS_SYNCH_REALTIME')) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);

            if (isset($sfTokenData->access_token)) {
                $objCustomerMapping = new WkSalesForceCustomerMapping();
                $customerMappingInfo = $objCustomerMapping->getDataByPSCustomerId($psIdCustomer);

                // customer account found on salesforce
                if ($customerMappingInfo) {
                    try {
                        // update customer info
                        if (!$GLOBALS['IS_SF_CALL']) {
                            $objCustomerMapping->createCustomerProcess($psIdCustomer, $customerMappingInfo);
                        } else {
                            //  $GLOBALS['IS_SF_CALL'] = False;;
                        }
                        // $objCustomerMapping->createCustomerProcess($psIdCustomer, $customerMappingInfo);
                    } catch (Exception $e) {
                        $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                        WkSalesForceREST::createLog('Debug', $logmsg);
                    }
                } else {
                    //create customer on salesforce
                    if (!$GLOBALS['IS_SF_CALL']) {
                        $objCustomerMapping->createCustomerProcess($psIdCustomer);
                    } else {
                        // $GLOBALS['IS_SF_CALL'] = False;;
                    }
                }
            }
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function callInstallTab()
    {
        if (!$this->installTab('AdminSalesForceConnector', 'SalesForce Connector', 'extension', 'IMPROVE')) {
            return false;
        }

        $adminSubtab = array(
            'AdminSalesForceConfiguration' => 'Configuration',
            'AdminSalesForceMapOrderDetails' => 'Map Order Fields',
            'AdminSalesForceContactUsStatus' => 'Map Lead Status',
            'AdminSalesForceCustomerFieldMapping' => 'Map Customer Fields',
            'AdminSalesForceProductFieldMapping' => 'Map Products Fields',
            'AdminSalesForceContactUs' => 'Sync Leads',
            'AdminSalesForceCustomers' => 'Sync Customers',
            'AdminSalesForceCategories' => 'Sync Categories',
            'AdminSalesForceProducts' => 'Sync Products',
            'AdminSalesForceOrders' => 'Sync Orders',

        );

        foreach ($adminSubtab as $key => $value) {
            if (!$this->installTab($key, $value, 'AdminSalesForceConnector')) {
                return false;
            }
        }
        return true;
    }

    /**
     * Undocumented function
     *
     * @param string  $class_name      class name
     * @param string  $tab_name        tab name
     * @param boolean $tab_parent_name parent name
     *
     * @return void
     */
    public function installTab($class_name, $tab_name, $tab_parent_name = false)
    {
        $tabId = (int) Tab::getIdFromClassName($class_name);

        if (!$tabId) {
            $tabId = null;
        }

        $tab = new Tab($tabId);
        $tab->active = 1;

        $tab->class_name = $class_name;
        $tab->name = array();

        foreach (Language::getLanguages(true) as $lang) {
            $tab->name[$lang['id_lang']] = $tab_name;
        }

        if ($tab_parent_name) {
            $tab->id_parent = (int) Tab::getIdFromClassName($tab_parent_name);
        } else {
            $tab->id_parent = 0;
        }

        $tab->module = $this->name;
        return $tab->save();
    }

    /**
     * Function to remove configuration keys used in module while uninstall process.
     *
     * @return void
     */
    public function deleteConfigurationVariable()
    {
        $keys = array(
            'WK_SALESFORCE_PRICEBOOKS', 'WK_SALESFORCE_FOLDERS',
            'WK_SALESFORCE_STANDARDBOOK', 'WK_SALESFORCE_CLIENTS',
            'WK_SALESFORCE_USERNAME', 'WK_SALESFORCE_PASSWORD',
            'WK_SALESFORCE_INSTALL_TIME', 'WK_SALESFORCE_TOKEN',
            'WK_SALESFORCE_LEAD_SYNCH_REALTIME', 'WK_SALESFORCE_CUSTOMER_SYNCH_REALTIME',
            'WK_SALESFORCE_CATEGORY_SYNCH_REALTIME', 'WK_SALESFORCE_PRODUCT_SYNCH_REALTIME',
            'WK_SALESFORCE_ORDER_SYNCH_REALTIME', 'WK_SALESFORCE_ADDRESS_SYNCH_REALTIME',
            'WK_SALESFORCE_WSDLFILENAME',
            'WK_SALESFORCE_ID_CURRENCY', 'WK_SALESFORCE_COMPANY_ADDRESS', 'WK_SALESFORCE_CREATE_CONTRACT_FOR_ORDER', 'WK_SALESFORCE_CREATE_LEAD_FOR_REGISTERED_USER', 'WK_SALESFORCE_ACCOUNT_FOR_GUEST', 'WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER', 'WK_SALESFORCE_SYNC_CONTACT_TO_INDIVIDUAL', 'WK_SALESFORCE_SAVE_IMAGE_TO_FILE', 'WK_SALESFORCE_UPDATE_STANDARD_PRICEBOOK', 'WK_SALESFORCE_RECORD_TYPE',
        );

        foreach ($keys as $key) {
            if (!Configuration::deleteByName($key)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function uninstallTab()
    {
        $moduleTabs = Tab::getCollectionFromModule($this->name);
        if (!empty($moduleTabs)) {
            foreach ($moduleTabs as $moduleTab) {
                $moduleTab->delete();
            }
        }

        return true;
    }

    /**
     * Function for Dropping table at the time uninstall
     *
     * @return void
     */
    public function dropTable()
    {
        return Db::getInstance()->execute(
            'DROP TABLE IF EXISTS
            `' . _DB_PREFIX_ . 'wk_salesforce_orders_mapping`,
            `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping`,
            `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`,
            `' . _DB_PREFIX_ . 'wk_salesforce_categories_mapping`,
            `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping`,
            `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping`,
            `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_status_mapping`'
        );
    }

    /**
     * Function called at the time in uninstallation of the module
     *
     * @return void
     */
    public function uninstall()
    {
        if (
            !parent::uninstall()
            || !$this->dropTable()
            || !$this->uninstallTab()
            || !$this->deleteConfigurationVariable()
        ) {
            return false;
        }

        return true;
    }
}
