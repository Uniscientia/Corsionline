<?php

/**
 * 2010-2016 Webkul.
 *
 * NOTICE OF LICENSE
 *
 * All right is reserved,
 * Please go through this link for complete license : https://store.webkul.com/license.html
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this module to newer
 * versions in the future. If you wish to customize this module for your
 * needs please refer to https://store.webkul.com/customisation-guidelines/ for more information.
 *
 *  @author    Webkul IN <support@webkul.com>
 *  @copyright 2010-2016 Webkul IN
 *  @license   https://store.webkul.com/license.html
 */

class AdminSalesForceOrdersController extends ModuleAdminController
{
    public function __construct()
    {
        $this->table = 'wk_salesforce_orders_mapping';
        // $this->table = 'orders';
        $this->className = 'WkSalesForceOrdersMapping';
        $this->bootstrap = true;
        $this->lang = false;
        $this->list_no_link = true;
        $this->context = Context::getContext();

        $this->_join .= 'RIGHT JOIN `' . _DB_PREFIX_ . 'orders` o ON (o.`id_order` = a.`presta_order_id`)';
        $this->_join .= ' JOIN `' . _DB_PREFIX_ . 'customer` c ON (c.`id_customer` = o.`id_customer`)';
        $this->_join .= 'LEFT JOIN `' . _DB_PREFIX_ . 'order_state` os ON (os.`id_order_state` = o.`current_state`)
		LEFT JOIN `' . _DB_PREFIX_ . 'order_state_lang` osl ON (os.`id_order_state` = osl.`id_order_state` AND osl.`id_lang` = ' . (int) $this->context->language->id . ')';
        $this->_select .= 'CONCAT(c.`firstname`, \'  \', c.`lastname`) AS `customer`, a.`salesforce_order_id`';
        $this->_select .= ', o.`reference` AS `reference_code`, o.`reference` AS `refe` ,o.`id_order` AS `id_temp`, o.`id_order` AS `prestaId`, o.`date_add` AS `oda`, osl.`name` AS `osname`, os.`color`';

        $this->identifier = 'id';
        $this->_orderBy = 'id_order';
        $this->_orderWay = 'DESC';
        parent::__construct();
        $this->addRowAction('export');
        $this->addRowAction('wkdelete');
        $statuses = OrderState::getOrderStates((int) $this->context->language->id);
        foreach ($statuses as $status) {
            $this->statuses_array[$status['id_order_state']] = $status['name'];
        }
        $this->fields_list = array(
            'id_temp' => array(
                'title' => $this->trans('Order ID'),
                'align' => 'center',
                'havingFilter' => true,
                'callback' => 'prestaOrderLink'
            ),
            'reference_code' => array(
                'title' => $this->trans('Order Reference'),
                'align' => 'center',
                'havingFilter' => true
            ),
            'salesforce_order_id' => array(
                'title' => $this->trans('Salesforce Order ID'),
                'align' => 'center',
                'callback' => 'sfOrderLink'
            ),
            'osname' => array(
                'title' => $this->trans('Status', array(), 'Admin.Global'),
                'type' => 'select',
                'color' => 'color',
                'list' => $this->statuses_array,
                'filter_key' => 'os!id_order_state',
                'filter_type' => 'int',
                'order_key' => 'osname',
                'align' => 'center',
            ),
            'oda' => array(
                'title' => $this->trans('Date', array(), 'Admin.Global'),
                'align' => 'center',
                'type' => 'datetime',
                'filter_key' => 'o!date_add',
            ),
            'prestaId' => array(
                'title' => $this->trans('Mapping Status'),
                'align' => 'center',
                'callback' => 'viewOrderMappingError',
                'type' => 'select',
                'list' => array('Synced' => "Synced", 'Unsynced' => "Unsynced", 'Error' => "Error"),
                'filter_key' => 'a!map_error',
            ),
        );

        $this->bulk_actions = array(
            'delete' => array(
                'text' => $this->trans('Delete selected'),
                'icon' => 'icon-trash',
                'confirm' => $this->trans('Delete Selected Item Mapping?'),
            )
        );
        $index = count($this->_conf) + 1;
        $this->_conf[$index] = $this->trans('Order updated successfully.');
    }

    /**
     * Undocumented function
     *
     * @param [type] $customerId customer id
     * 
     * @return void
     */
    public function viewOrderMappingError($customerId)
    {
        $objCustomerMapping = new WkSalesForceOrdersMapping();
        $mapError = $objCustomerMapping->getMappingDetailsByPsOrderId($customerId);

        //get map_error
        if (is_array($mapError) && isset($mapError['map_error']) && $mapError['map_error']) {
            return '<span data-html="true" id="mapError_' . $customerId . '" data-original-title="{l s=\'Select WSDL file\' mod=\'salesforceconnector\'}" class="label-tooltip" data-toggle="tooltip" style="color:red;" title="' . $mapError['map_error'] . '">
            <i class="material-icons ps-togglable-row grid-toggler-icon-not-valid">clear</i>
            </span>';
        } elseif (isset($mapError['map_error']) && !$mapError['map_error']) {

            return '<span data-html="true" id="mapError_' . $customerId . '" data-original-title="Successfully Synchronized" class="label-tooltip" data-toggle="tooltip" title="" style="color:green;">
            <i class="material-icons ps-togglable-row grid-toggler-icon-valid">check</i>
            </span>';
        } else {
            return '<span data-html="true" id="mapError_' . $customerId . '" data-original-title="Successfully Synchronized" class="label-tooltip" data-toggle="tooltip" title="" style="display:none;">
            <i class="material-icons ps-togglable-row grid-toggler-icon-valid">check</i>
            </span>';
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $token token
     * @param [type] $id    id
     * @param [type] $name  name
     * 
     * @return void
     */
    public function displayExportLink($token = null, $id, $name = null)
    {
        return '<span class="btn btn-default exportIndividual"><span style="display:none;" class="wkToken">' . $token . '</span>Export</span>';
    }

    /**
     * Undocumented function
     *
     * @param [type] $token token
     * @param [type] $id    id
     * @param [type] $name  name
     * 
     * @return void
     */
    public function displayWkDeleteLink($token = null, $id, $name = null)
    {
        return '<a class="btn btn-default deleteMapping">Delete</a>';
    }
    /**
     * Function to display Linked Prestashop Order Id.
     *
     * @param [type] $value prestashop id value
     * @param [type] $row   complete row data
     * 
     * @return void
     */
    public function prestaOrderLink($value, $row)
    {
        $adminToken = Tools::getAdminTokenLite('AdminOrders');
        $link = 'index.php?controller=AdminOrders&id_order=' . $value . '&token=' . $adminToken . '&vieworder=1';
        return '<a href="' . $link . '" target="_blank">' . $value . '</a>';
    }

    /**
     * Function to display Linked Salesforce Order Id.
     *
     * @param [type] $value salesforce id value
     * @param [type] $row   complete row data
     * 
     * @return void
     */
    public function sfOrderLink($value, $row)
    {
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);
        $environment = $sfTokenData->environment;
        if ($environment == 'sandbox') {
            $link = 'http://test.salesforce.com/' . $value;
        } else {
            $link = 'http://login.salesforce.com/' . $value;
        }
        return '<a href="' . $link . '" target="_blank">' . $value . '</a>';
    }

    /**
     * Enable multiple items.
     *
     * @return bool true if success
     */
    protected function processBulkExportSelectedOrders()
    {
        if (is_array($this->boxes) && !empty($this->boxes)) {
            $a = Tools::isSubmit('submitBulk');
            $selectedPrestaOrderIds = $_REQUEST['wk_salesforce_orders_mappingBox'];
        } else {
            $this->errors[] = $this->trans('You must select at least one order for Export.', array(), 'Admin.Notifications.Error');
        }
    }

    /**
     * Enable multiple items.
     *
     * @return bool true if success
     */
    protected function processBulkcustomDelete()
    {
        if (is_array($this->boxes) && !empty($this->boxes)) {
            $a = Tools::isSubmit('submitBulkcustomDeletewk_salesforce_orders_mapping');
            $selectedPrestaOrderIds = $_REQUEST['wk_salesforce_orders_mappingBox'];

            // as mapping id could not be present for some row entries, we need to filter the result before proceeding towards the delete query.
            $i = 0;
            $selectedPrestaOrderIdAry = array();
            foreach ($selectedPrestaOrderIds as $selectedPrestaOrderId) {
                if ($selectedPrestaOrderId != '') {
                    $selectedPrestaOrderIdAry[$i] = $selectedPrestaOrderId;
                    $i++;
                }
            }

            if (count($selectedPrestaOrderIdAry)) {
                $objOrderMapping = new WkSalesForceOrdersMapping();
                $removeResult = $objOrderMapping->removeSFOrderMappingId(
                    $selectedPrestaOrderIdAry
                );
                Tools::redirectAdmin(self::$currentIndex . '&conf=2&token=' . $this->token);
            } else {
                Tools::redirectAdmin(self::$currentIndex . '&token=' . $this->token);
            }
        } else {
            $this->errors[] = $this->trans('You must select at least one order for Delete.', array(), 'Admin.Notifications.Error');
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function initToolbar()
    {
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);
        if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
            if (!isset($_REQUEST['fromsalesforcenew'])) {
                $prefix = $this->getCookieFilterPrefix();
                $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
                foreach ($filters as $key => $value) {
                    if (strcmp($key, 'salesforceorderswk_salesforce_orders_mappingFilter_a!map_error') == 0) {
                        $name = $value;
                        break;
                    }
                }
                $name = !empty($name) ? $name : 'All';
                $this->page_header_toolbar_btn['export_all'] = array(
                    'desc' => $this->trans('Export ' . $name . ' Order'),
                    'imgclass' => 'upload',
                    'class' => 'export-all'
                );
                $this->page_header_toolbar_btn['export_selected'] = array(
                    'desc' => $this->trans('Export Selected Order'),
                    'imgclass' => 'export',
                    'class' => 'export-selected'
                );
                $this->page_header_toolbar_btn['from_salesforce_new'] = array(
                    'href' => self::$currentIndex . '&add' . $this->table . '&token=' . $this->token . '&fromsalesforcenew=1',
                    'desc' => $this->trans('Import Salesforce Orders'),
                    'imgclass' => 'download',
                );
            }

            unset($this->toolbar_btn['new']);
        } else {
            $this->errors[] = $this->trans('Connected to Your salesforce Org first.');
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function postProcess()
    {
        $objOrderMapping = new WkSalesForceOrdersMapping();
        if (Tools::getValue('custome_update') && Tools::getValue('psIdOrder')) {
            $psIdOrder = Tools::getValue('psIdOrder');

            if ($psIdOrder) {
                $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
                $sfTokenData = json_decode($sfTokenData);

                if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {

                    $objOrder = new Order($psIdOrder);
                    $shopId = $objOrder->id_shop;
                    $orderState = $objOrder->getCurrentOrderState();

                    $idLang = Configuration::get('PS_LANG_DEFAULT');
                    $updateResult = $objOrderMapping->updateOrderStatus(
                        $psIdOrder,
                        $orderState->id,
                        $shopId
                    );

                    if ($updateResult['isError']) {
                        if (array_key_exists('errorMsg', $updateResult)) {
                            $this->errors[] = $updateResult['errorMsg'];
                        } else {
                            $this->errors[] = $this->trans('Order status do not update on salesforce due to some technical error.');
                        }
                    } else {
                        Tools::redirectAdmin(
                            $this->context->link->getAdminLink(
                                'AdminSalesForceOrders'
                            ) . '&conf=' . (count($this->_conf))
                        );
                    }
                } else {
                    $this->errors[] = $this->trans('Either salesforce Org is Not Connected Or Token Expired.');
                }
            }
        } elseif (Tools::getValue('deleteMapping') && Tools::getValue('salesforce_order_id')) {

            $removeResult = $objOrderMapping->removeSFOrderMappingId(
                Tools::getValue('salesforce_order_id'),
                Tools::getValue('presta_order_id')
            );

            Tools::redirectAdmin(
                $this->context->link->getAdminLink(
                    'AdminSalesForceOrders'
                ) . '&conf=' . (count($this->_conf))
            );
        }
        parent::postProcess();
    }

    /**
     * Overridden function from AdminController to provide custom filter functionality, custom code has been added in between default functions that only runs when the mapping status filter key is one of the filters
     * 
     * @return void 
     */
    public function processFilter()
    {
        Hook::exec('action' . $this->controller_name . 'ListingFieldsModifier', [
            'fields' => &$this->fields_list,
        ]);

        if (!isset($this->list_id)) {
            $this->list_id = $this->table;
        }

        $prefix = $this->getCookieFilterPrefix();

        if (isset($this->list_id)) {
            foreach ($_POST as $key => $value) {
                if ($value === '') {
                    unset($this->context->cookie->{$prefix . $key});
                } elseif (stripos($key, $this->list_id . 'Filter_') === 0) {
                    $this->context->cookie->{$prefix . $key} = !is_array($value) ? $value : json_encode($value);
                } elseif (stripos($key, 'submitFilter') === 0) {
                    $this->context->cookie->$key = !is_array($value) ? $value : json_encode($value);
                }
            }

            foreach ($_GET as $key => $value) {
                if (stripos($key, $this->list_id . 'Filter_') === 0) {
                    $this->context->cookie->{$prefix . $key} = !is_array($value) ? $value : json_encode($value);
                } elseif (stripos($key, 'submitFilter') === 0) {
                    $this->context->cookie->$key = !is_array($value) ? $value : json_encode($value);
                }
                if (stripos($key, $this->list_id . 'Orderby') === 0 && Validate::isOrderBy($value)) {
                    if ($value === '' || $value == $this->_defaultOrderBy) {
                        unset($this->context->cookie->{$prefix . $key});
                    } else {
                        $this->context->cookie->{$prefix . $key} = $value;
                    }
                } elseif (stripos($key, $this->list_id . 'Orderway') === 0 && Validate::isOrderWay($value)) {
                    if ($value === '' || $value == $this->_defaultOrderWay) {
                        unset($this->context->cookie->{$prefix . $key});
                    } else {
                        $this->context->cookie->{$prefix . $key} = $value;
                    }
                }
            }
        }

        $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
        $definition = false;
        if (isset($this->className) && $this->className) {
            $definition = ObjectModel::getDefinition($this->className);
        }
        foreach ($filters as $key => $value) {
            /* Extracting filters from $_POST on key filter_ */
            if ($value != null && !strncmp($key, $prefix . $this->list_id . 'Filter_', 7 + Tools::strlen($prefix . $this->list_id))) {

                $key = Tools::substr($key, 7 + Tools::strlen($prefix . $this->list_id));
                /* Table alias could be specified using a ! eg. alias!field */
                $tmp_tab = explode('!', $key);
                $filter = count($tmp_tab) > 1 ? $tmp_tab[1] : $tmp_tab[0];

                if ($field = $this->filterToField($key, $filter)) {
                    $type = (array_key_exists('filter_type', $field) ? $field['filter_type'] : (array_key_exists('type', $field) ? $field['type'] : false));
                    if (($type == 'date' || $type == 'datetime') && is_string($value)) {
                        $value = json_decode($value, true);
                    }
                    $key = isset($tmp_tab[1]) ? $tmp_tab[0] . '.`' . $tmp_tab[1] . '`' : '`' . $tmp_tab[0] . '`';

                    // Assignment by reference
                    if (array_key_exists('tmpTableFilter', $field)) {
                        $sql_filter = &$this->_tmpTableFilter;
                    } elseif (array_key_exists('havingFilter', $field)) {
                        $sql_filter = &$this->_filterHaving;
                    } else {
                        $sql_filter = &$this->_filter;
                    }

                    /* Only for date filtering (from, to) */
                    if (is_array($value)) {
                        if (isset($value[0]) && !empty($value[0])) {
                            if (!Validate::isDate($value[0])) {
                                $this->errors[] = $this->trans('The \'From\' date format is invalid (YYYY-MM-DD)', [], 'Admin.Notifications.Error');
                            } else {
                                $sql_filter .= ' AND ' . pSQL($key) . ' >= \'' . pSQL(Tools::dateFrom($value[0])) . '\'';
                            }
                        }

                        if (isset($value[1]) && !empty($value[1])) {
                            if (!Validate::isDate($value[1])) {
                                $this->errors[] = $this->trans('The \'To\' date format is invalid (YYYY-MM-DD)', [], 'Admin.Notifications.Error');
                            } else {
                                $sql_filter .= ' AND ' . pSQL($key) . ' <= \'' . pSQL(Tools::dateTo($value[1])) . '\'';
                            }
                        }
                    } else {
                        $check_key = ($key == $this->identifier || $key == '`' . $this->identifier . '`');
                        $alias = ($definition && !empty($definition['fields'][$filter]['shop'])) ? 'sa' : 'a';
                        $sql_filter .= ' AND ';

                        if (strcmp($key, 'a.`map_error`') == 0) {
                            if (strcmp($value, 'Synced') == 0) {
                                $sql_filter .= '(a.salesforce_order_id IS NOT NULL AND a.salesforce_order_id != "")';
                            } else if (strcmp($value, 'Unsynced') == 0) {
                                $sql_filter .= '(a.salesforce_order_id IS NULL || a.salesforce_order_id = "")';
                            } else if (strcmp($value, 'Error') == 0) {
                                $sql_filter .= '(a.`map_error` IS NOT NULL AND a.`map_error` != "")';
                            } else {
                                $sql_filter .= '1';
                            }
                        } else {
                            if ($type == 'int' || $type == 'bool') {
                                $sql_filter .= (($check_key || $key == '`active`') ? $alias . '.' : '') . pSQL($key) . ' = ' . (int) $value . ' ';
                            } elseif ($type == 'decimal') {
                                $sql_filter .= ($check_key ? $alias . '.' : '') . pSQL($key) . ' = ' . (float) $value . ' ';
                            } elseif ($type == 'select') {
                                $sql_filter .= ($check_key ? $alias . '.' : '') . pSQL($key) . ' = \'' . pSQL($value) . '\' ';
                            } elseif ($type == 'price') {
                                $value = (float) str_replace(',', '.', $value);
                                $sql_filter .= ($check_key ? $alias . '.' : '') . pSQL($key) . ' = ' . pSQL(trim($value)) . ' ';
                            } else {
                                $sql_filter .= ($check_key ? $alias . '.' : '') . pSQL($key) . ' LIKE \'%' . pSQL(trim($value)) . '%\' ';
                            }
                        }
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
    public function renderForm()
    {
        $smartyVars = array('psImgDir' => _PS_IMG_);
        $objOrderMapping = new WkSalesForceOrdersMapping();

        if (Tools::getValue('tosalesforce') == 1) {

            // $psOrders = $objOrderMapping->getOrdersByFilterValue();
            // foreach ($psOrders as $order) {
            //     $order['customerName'] = preg_replace('#[^\w()/.%\-&]#', " ", $order['customerName']);
            // }
            // $smartyVars['psOrders'] = $psOrders;
            // $smartyVars['blockName'] = 'tosalesforce';
            // Media::addJsDef(array('psOrdersJSON' => json_encode($psOrders)));
        } elseif (Tools::getValue('fromsalesforcenew') == 1) {
            $smartyVars['blockName'] = 'fromsalesforcenew';
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);

            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $nextRecordsUrl = Configuration::get('WK_SALESFORCE_NEXT_RECORD_URL');
                $smartyVars['nextRecordsUrl'] = $nextRecordsUrl;

                $prevRecordsUrl = Configuration::get('WK_SALESFORCE_CURRENT_RECORD_URL');
                $smartyVars['prevRecordsUrl'] = $prevRecordsUrl;
                //get count of salesforce order records
                $resultOrderCount = $objOrderMapping->getSalesForceUnSyncedOrdersCount();
                $sfOrderCount = $resultOrderCount['countSfOrders'];

                // $sfOrderCount = 200;
                if ($sfOrderCount != 0) {
                    $sfPageCount  = ceil($sfOrderCount / 500);

                    if (isset($sfOrderCount) && $sfOrderCount) {

                        $smartyVars['sfOrderCount'] = $sfOrderCount;
                        $smartyVars['sfPageCount'] = $sfPageCount;
                    }

                    $smartyVars['sfOrderList'] = '';
                } else {
                    $smartyVars['sfPageCount'] = 0;
                }
            } else {
                $this->errors[] = $this->trans('Your salesforce token is not valid.');
            }
        }

        $this->context->smarty->assign($smartyVars);
        $this->fields_form = array(
            'submit' => array(
                'title' => $this->trans('Save'),
            ),
        );

        return parent::renderForm();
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
        Media::addJsDef(array('psImgDir' => _PS_IMG_));
        parent::setMedia($isNewTheme);
        $this->addJS(_MODULE_DIR_ . 'salesforceconnector/views/js/admin_orders.js');
        $this->addCSS(
            _MODULE_DIR_ . 'salesforceconnector/views/css/admin_customers.css'
        );
        $this->addJS(
            'https://cdn.datatables.net/1.10.20/js/jquery.dataTables.js'
        );
        $this->addCSS(
            'https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css'
        );
    }

    /**
     * Overloading Admin core function to stop its functionality of adding filter name to toolbar titles
     */
    public function addFiltersToBreadcrumbs()
    {
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessGetPrestashopOrderDetails()
    {
        $prefix = $this->getCookieFilterPrefix();
        $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
        $objOrderMapping = new WkSalesForceOrdersMapping();
        // get order data who are not sync to salesforce
        $orders = $objOrderMapping->getOrdersByFilterValue($filters);
        die(json_encode($orders));
    }


    /** 
     * Function for removing individual order mapping
     *
     * @return void
     */
    public function ajaxProcessDeleteMappingFromOrder()
    {
        $prestaOrderId = Tools::getValue('prestaOrderId');
        $objOrderMapping = new WkSalesForceOrdersMapping();
        try {
            $removeResult = $objOrderMapping->removeSFOrderMappingId(
                $prestaOrderId
            );
            die(json_encode('deleted'));
        } catch (Exception $e) {
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessGetPrestashopOrderData()
    {

        $idOrderList = Tools::getValue('idOrderList');

        $objOrderMapping = new WkSalesForceOrdersMapping();
        $result = WkSalesForceOrdersMapping::getPrestashopOrderData(
            $idOrderList
        );
        die(json_encode($result));
    }

    public function ajaxProcessExportPrestashopOrderToSalesForceBulkData()
    {
        $result = array(
            'msg' => array(),
            'status' => 'Failed',
            'total' => 0,
        );
        $orderData = isset($_REQUEST['orderData']) ? $_REQUEST['orderData'] : null;
        $idOrderList = array($orderData);

        if ($idOrderList) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);

            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $result = WkSalesForceOrdersMapping::createSalesforceOrderBulk(
                    $idOrderList
                );
                $result['total']  += 1;
            } else {
                $result['msg'][] = $this->trans('Your salesforce token is not valid.');
                $result['total']  += 1;
            }
        } else {
            $result['msg'][] = $this->trans('Order list not found.');
            $result['total']  += 1;
        }

        die(json_encode($result));
    }
    /**
     * Function to add prestashop order on salesforce end.(export)
     *
     * @return void
     */
    public function ajaxProcessAddPrestashopOrderToSalesForceBulk()
    {
       
        $result = array(
            'msg' => array(),
            'status' => 'Failed'
        );
        $idOrderList = Tools::getValue('idOrderList');
        if ($idOrderList) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);
            
            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $result = WkSalesForceOrdersMapping::createSalesforceOrderBulk(
                    $idOrderList
                );
            } else {
                $result['msg'][] = $this->trans('Your salesforce token is not valid.');
            }
        } else {
            $result['msg'][] = $this->trans('Order list not found.');
        }

        die(json_encode($result));
    }

    /**
     * Function used to create salesforce orders on prestashop
     *
     * @return void
     */
    public function ajaxProcessAddSalesForceOrderList()
    {
        $result = array(
            'msg' => array(),
            'isError' => '1'
        );

        $configPrevRecords = Configuration::get('WK_SALESFORCE_PREV_RECORD_URL');
        $configCurrentRecords = Configuration::get('WK_SALESFORCE_CURRENT_RECORD_URL');
        $configNextPageUrl = Configuration::get('WK_SALESFORCE_NEXT_RECORD_URL');
        $prevClicked = Tools::getValue('prevClicked');
        $nextClicked = Tools::getValue('nextClicked');
        $currentPage = Tools::getValue('currentPage');

        $pageUrl = '';
        if (isset($prevClicked) && $prevClicked) {

            $pageUrl = $configPrevRecords;
        } elseif ($nextClicked && $nextClicked) {
            $pageUrl = $configNextPageUrl;
        }
        //creating issue

        if ($pageUrl == '') {
            if ($configCurrentRecords) {
                $pageUrl = $configCurrentRecords;
            } else {
                $pageUrl = '';
            }
        }

        $objOrderMapping = new WkSalesForceOrdersMapping();
        $sfOrderInfo = $objOrderMapping->getSalesForceOrdersWhoDidNotSynch(
            $pageUrl,
            $currentPage,
            $prevClicked
        );

        if (isset($sfOrderInfo['isOrdersFound']) && $sfOrderInfo['isOrdersFound']) {
            die(json_encode($sfOrderInfo));
        } else {
            die(json_encode($result));
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessCheckForCorporateCurrency()
    {
        $idCurrency = WkSalesforceREST::getCorporateCurrency();
        if (isset($idCurrency) && $idCurrency == 'INVALID_TYPE') {
            die(json_encode('exist'));
        } else {
            $idCurrency = Currency::getIdByIsoCode($idCurrency);
        }
        if (isset($idCurrency) && $idCurrency) {
            die(json_encode('exist'));
        } else {
            die(json_encode('not'));
        }
    }

    /**
     * Function used to create salesforce orders on prestashop
     *
     * @return void
     */
    public function ajaxProcessAddSalesForceOrderToPrestashop()
    {
        $result = array(
            'msg' => array(),
            'status' => 'Failed'
        );
        $sfIdOrder = Tools::getValue('sfIdOrder');

        if (!$sfIdOrder) {
            $result['msg'][] = $this->trans('There is some error.');
            die(json_encode($result));
        }
        $defaultCarrier = Configuration::get(
            'WK_SALESFORCE_DEFAULT_SHIPPING_METHOD'
        );
        $defaultPaymentModule = $defaultPaymentMethod = Configuration::get('WK_SALESFORCE_DEFAULT_PAYMENT_METHOD');

        if (!$defaultPaymentMethod || !$defaultCarrier) {
            $result['msg'][] = $this->trans('First you need to select default shipping and default payment method for synchronizing order from Salesforce.');
            die(json_encode($result));
        }
        $objOrderMapping = new WkSalesForceOrdersMapping();
        $orderDetails = $objOrderMapping->getSalesForceOrderDetails($sfIdOrder);
        if (!empty($orderDetails) && is_object($orderDetails)) {
            if (isset($orderDetails->webkul_ess_ps__Prestashop_Payment_Method__c)) {
                $paymentMethod = $orderDetails->webkul_ess_ps__Prestashop_Payment_Method__c;
                $paymentModule = str_replace(' ', '', $paymentMethod);
                if ($paymentMethod <= 255 && $paymentModule <= 255) {
                    $defaultPaymentMethod = $paymentMethod;
                    $defaultPaymentModule = $paymentModule;
                }
            }

            if (isset($orderDetails->webkul_ess_ps__Prestashop_order_Carrier__c)) {
                if ($idCarrier = WkSalesForceOrdersMapping::getCarrierIdByName($orderDetails->webkul_ess_ps__Prestashop_order_Carrier__c)) {
                    $defaultCarrier = $idCarrier;
                }
            }

            if (isset($orderDetails->OrderItems) && $orderDetails->OrderItems->done && $orderDetails->OrderItems->records) {
                $psStatusId = $objOrderMapping->getOrderStatusMapBySfStatus($orderDetails->Status);

                if (empty($psStatusId)) {
                    $result['msg'][] = $this->trans('Status map not found. You need map Prestashop and Salesforce order status.');
                    die(json_encode($result));
                }
            } else {
                $result['msg'][] = $this->trans('Product(s) do not found in this order. First you need to add product(s) in this order.');
                die(json_encode($result));
            }
            $shippingAddressDetails = $this->validateShippingAddress($orderDetails);
            if (!empty($shippingAddressDetails['errorMsg'])) {
                $result['msg'] = $shippingAddressDetails['errorMsg'];
                die(json_encode($result));
            }

            $billingAddressDetails = $this->validateBillingAddress($orderDetails);
            if (!empty($billingAddressDetails['errorMsg'])) {
                $result['msg'] = $billingAddressDetails['errorMsg'];
                die(json_encode($result));
            }
            $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
            $contactDetails = $objCustomerAddressMapping->getContactDetailsByAccountId(
                $orderDetails->Account->Id
            );

            if (isset($contactDetails) && is_array($contactDetails)) {
                $contactDetails = $contactDetails[0];
            }
            if ($contactDetails || SALESFORCE_ORG == 'P') {
                if (isset($contactDetails->Phone) || SALESFORCE_ORG == 'P') {
                    $objCustomerMapping = new WkSalesForceCustomerMapping();
                    $psCustomerId = 0;
                    if (isset($orderDetails->Account->webkul_ess_ps__Prestashop_Customer_ID__c)) {
                        $psCustomerId = $orderDetails->Account->webkul_ess_ps__Prestashop_Customer_ID__c;
                    } elseif (isset($contactDetails->Email)) {
                        $psCustomerId = $objCustomerMapping->createCustomer(
                            $orderDetails->Account->Name,
                            $contactDetails->Email
                        );

                        $objCustomerMapping->updateCustomerIdOnSalesForce(
                            $psCustomerId,
                            $orderDetails->Account->Id
                        );
                    } else {
                        $result['msg'][] = $this->trans('Email do not found in Contact of order account.');
                    }
                    if ($psCustomerId) {

                        $shippingAddressId = $objCustomerAddressMapping->createCustomerAddress(
                            $psCustomerId,
                            $shippingAddressDetails,
                            $contactDetails,
                            $sfIdOrder
                        );

                        $billingAddressId = $objCustomerAddressMapping->createCustomerAddress(
                            $psCustomerId,
                            $billingAddressDetails,
                            $contactDetails,
                            $sfIdOrder
                        );

                        if ($shippingAddressId && $billingAddressId) {
                            $mappingInfo = $objCustomerMapping->getDataByPSCustomerId($psCustomerId);
                            if ($mappingInfo) {
                                $objCustomerMapping = new WkSalesForceCustomerMapping($mappingInfo['id']);
                            } else {
                                $objCustomerMapping = new WkSalesForceCustomerMapping();
                                $objCustomerMapping->presta_customer_id = $psCustomerId;
                            }

                            $objCustomerMapping->salesforce_account_id = $orderDetails->Account->Id;
                            $objCustomerMapping->save();
                            $productDetails = array();
                            $objProductMapping = new WkSalesForceProductsMapping();
                            foreach ($orderDetails->OrderItems->records as $key => $product) {
                                if (isset($product->PricebookEntry) && isset($product->PricebookEntry->Product2)) {
                                    if (isset($product->PricebookEntry->Product2->webkul_ess_ps__Prestashop_Product_ID__c)) {
                                        $productDetails[$key]['product_id'] = $product->PricebookEntry->Product2->webkul_ess_ps__Prestashop_Product_ID__c;
                                        $productDetails[$key]['qty'] = $product->Quantity;
                                        $productDetails[$key]['date_add'] = $product->CreatedDate;
                                        $productDetails[$key]['price'] = $product->UnitPrice;
                                        if (isset($product->Description)) {
                                            $productDetails[$key]['name'] = $product->Description;
                                        }
                                        $mappingDetails = $objProductMapping->getMapByPSProductId(
                                            $productDetails[$key]['product_id']
                                        );
                                        if ($mappingDetails) {
                                            $objProductMapping = new WkSalesForceProductsMapping($mappingDetails[0]['id']);
                                        } else {
                                            $objProductMapping = new WkSalesForceProductsMapping();
                                            $objProductMapping->presta_product_id = $productDetails[$key]['product_id'];
                                        }
                                        $objProductMapping->map_error = '';
                                        $objProductMapping->salesforce_product_id = $product->PricebookEntry->Product2->Id;
                                        $objProductMapping->save();
                                    } else {
                                        $psProductId = $objProductMapping->createPrestashopProductBySFProduct(
                                            (array) $product->PricebookEntry->Product2,
                                            $product->UnitPrice,
                                            null
                                        );
                                        if ($psProductId) {
                                            $productDetails[$key]['product_id'] = $psProductId;
                                            $productDetails[$key]['date_add'] = $product->CreatedDate;
                                            $productDetails[$key]['qty'] = $product->Quantity;
                                            $productDetails[$key]['price'] = $product->UnitPrice;
                                            if (isset($product->PricebookEntry->Product2->webkul_ess_ps__Prestashop_Image_ID__c)) {
                                                $objProductMapping->createProductImage(
                                                    $psProductId,
                                                    $product->PricebookEntry->Product2->webkul_ess_ps__Prestashop_Image_ID__c
                                                );
                                            }

                                            $row['shop_id'] = (int) Configuration::get('PS_SHOP_DEFAULT');
                                            $mappingDetails = $objProductMapping->getMapByPSProductId($psProductId, $row);

                                            if ($mappingDetails) {
                                                $objProductMapping = new WkSalesForceProductsMapping($mappingDetails[0]['id']);
                                            } else {
                                                $objProductMapping = new WkSalesForceProductsMapping();
                                                $objProductMapping->presta_product_id = $psProductId;
                                            }

                                            $objProductMapping->salesforce_product_id = $product->PricebookEntry->Product2->Id;
                                            $objProductMapping->save();

                                            $objProductMapping->updateProductIdOnSalesForce(
                                                $psProductId,
                                                $product->PricebookEntry->Product2->Id
                                            );
                                        }
                                    }
                                }
                            }

                            if ($orderDetails->OrderItems->totalSize == count($productDetails)) {
                                $psStatusId = $objOrderMapping->getOrderStatusMapBySfStatus(
                                    $orderDetails->Status
                                );
                                $cartId = $objOrderMapping->createOrderCart(
                                    $productDetails,
                                    $psCustomerId,
                                    $shippingAddressId,
                                    $billingAddressId,
                                    $defaultCarrier
                                );

                                if ($cartId) {
                                    $orderId = $objOrderMapping->createPsOrder(
                                        $productDetails,
                                        $psCustomerId,
                                        $shippingAddressId,
                                        $billingAddressId,
                                        $defaultCarrier,
                                        $defaultPaymentMethod,
                                        $defaultPaymentModule,
                                        $psStatusId,
                                        $cartId,
                                        $orderDetails
                                    );
                                    if ($orderId) {
                                        $objOrderMapping->presta_order_id = $orderId;
                                        $objOrderMapping->salesforce_order_id = $sfIdOrder;
                                        $objOrderMapping->save();
                                        $result['msg'][] = $this->trans('Order created successfully.');
                                        $result['status'] = 'Success';
                                        $objOrderMapping->updateOrderIdOnSalesForce($orderId, $sfIdOrder);
                                    }
                                } else {
                                    $result['msg'][] = $this->trans('There is some error while creating cart in Prestashop. Please try again later.');
                                }
                            } else {
                                $result['msg'][] = $this->trans('All products of this order are not synchronized to Prestashop. Please try again later.');
                            }
                        } else {
                            $result['msg'][] = $this->trans('There is some problem in creating customer address in Prestashop. Please try again later.');
                        }
                    }
                } else {
                    $result['msg'][] = $this->trans('Phone number not found in contact.');
                }
            } else {
                $result['msg'][] = $this->trans('Contact details of order account not found.');
            }
        } else {
            $result['msg'][] = $this->trans('Salesforce order details not found.');
            die(json_encode($result));
        }
        die(json_encode($result));
    }

    /**
     * Undocumented function
     *
     * @param [type] $orderDetails orderDeatils
     * 
     * @return void
     */
    public function validateBillingAddress($orderDetails)
    {
        $result = array('errorMsg' => array());

        if (isset($orderDetails->BillingCountry)) {
            $result['country'] = $orderDetails->BillingCountry;
        } else {
            $result['errorMsg'][] = $this->trans('Billing country not found in Salesforce order details. You need to add billing country in this order on Salesforce');
        }

        if (isset($orderDetails->BillingPostalCode)) {
            $result['postalCode'] = $orderDetails->BillingPostalCode;
        } else {
            $result['errorMsg'][] = $this->trans('Post/Zip code not found in billing address. You need to add a Post/Zip code in billing address of this order on Salesforce.');
        }

        if (isset($orderDetails->BillingCity)) {
            $result['city'] = $orderDetails->BillingCity;
        } else {
            $result['errorMsg'][] = $this->trans('City not found in billing address. You need to add a city in billing address of this order on Salesforce.');
        }

        if (isset($orderDetails->BillingStreet)) {
            $result['street'] = $orderDetails->BillingStreet;
        } else {
            $result['errorMsg'][] = $this->trans('Street not found in billing address. You need to add street in billing address of this order on Salesforce.');
        }

        if (empty($result['errorMsg'])) {
            $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();

            $countryInfo = $objCustomerAddressMapping->validateCountryName(
                $result['country']
            );
            if ($countryInfo) {
                $result['type'] = 'billing';
                $result['countryId'] = $countryInfo['id_country'];
                if ($countryInfo['contains_states']) {
                    if (isset($orderDetails->BillingState)) {
                        $stateId = $objCustomerAddressMapping->validateStateName(
                            $orderDetails->BillingState,
                            $countryInfo['id_country']
                        );

                        if ($stateId) {
                            $result['stateId'] = $stateId;
                        } else {
                            $result['errorMsg'][] = $this->trans('Billing state not found. You need to change state in billing state of this order on Salesforce.');
                        }
                    } else {
                        $result['errorMsg'][] = $this->trans('State not found in billing address. You need to add state in billing address of this order on Salesforce');
                    }

                    $zipCodeDetials = $this->validatePostalCode(
                        $orderDetails->BillingPostalCode,
                        $countryInfo['id_country']
                    );
                    if (!$zipCodeDetials['status']) {
                        $result['errorMsg'][] = $zipCodeDetials['msg'];
                    }
                }
            } else {
                $result['errorMsg'][] = $this->trans('No Country found in billing address. Either change billing country or import localization pack of billing country in Prestashop.');
            }
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $orderDetails order details
     * 
     * @return void
     */
    public function validateShippingAddress($orderDetails)
    {
        $result = array('errorMsg' => array());

        if (isset($orderDetails->ShippingCountry)) {
            $result['country'] = $orderDetails->ShippingCountry;
        } elseif (isset($orderDetails->BillingCountry)) {
            $result['country'] = $orderDetails->BillingCountry;
        } else {
            $result['errorMsg'][] = $this->trans('Shipping country not found in Salesforce order details. You need to add shipping country in this order on Salesforce');
        }

        if (isset($orderDetails->ShippingPostalCode)) {
            $result['postalCode'] = $orderDetails->ShippingPostalCode;
        } elseif (isset($orderDetails->BillingPostalCode)) {
            $result['postalCode'] = $orderDetails->BillingPostalCode;
        } else {
            $result['errorMsg'][] = $this->trans('Post/Zip code do not found in shipping address. You need to add Post/Zip code in shipping address of this order on Salesforce.');
        }

        if (isset($orderDetails->ShippingCity)) {
            $result['city'] = $orderDetails->ShippingCity;
        } elseif (isset($orderDetails->BillingCity)) {
            $result['city'] = $orderDetails->BillingCity;
        } else {
            $result['errorMsg'][] = $this->trans('City do not found in shipping address. You need to add city in shipping address of this order on Salesforce.');
        }

        if (isset($orderDetails->ShippingStreet)) {
            $result['street'] = $orderDetails->ShippingStreet;
        } elseif (isset($orderDetails->BillingStreet)) {
            $result['street'] = $orderDetails->BillingStreet;
        } else {
            $result['errorMsg'][] = $this->trans('Street do not found in shipping address. You need to add street in shipping address of this order on Salesforce.');
        }

        if (empty($result['errorMsg'])) {
            $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
            $countryInfo = $objCustomerAddressMapping->validateCountryName($result['country']);

            if ($countryInfo) {
                $result['type'] = 'shipping';
                $result['countryId'] = $countryInfo['id_country'];
                if ($countryInfo['contains_states']) {
                    if (isset($orderDetails->ShippingState)) {
                        $stateId = $objCustomerAddressMapping->validateStateName(
                            $orderDetails->ShippingState,
                            $countryInfo['id_country']
                        );

                        if ($stateId) {
                            $result['stateId'] = $stateId;
                        } else {
                            $result['errorMsg'][] = $this->trans('Shipping state do not found in Prestashop. You need to change state in shipping state of this order on Salesforce.');
                        }
                    } else {
                        $result['errorMsg'][] = $this->trans('State do not found in shipping address. You need to add state in shipping address of this order on Salesforce');
                    }
                }

                $zipCodeDetials = $this->validatePostalCode(
                    $result['postalCode'],
                    $countryInfo['id_country']
                );

                if (!$zipCodeDetials['status']) {
                    $result['errorMsg'][] = $zipCodeDetials['msg'];
                }
            } else {
                $result['errorMsg'][] = $this->trans('Country of shipping address do not found in Prestashop. Either you can change shipping country or you need to import localization pack of shipping country in Prestashop.');
            }
        }

        return $result;
    }

    /**
     * Undocumented function
     *
     * @param integer $postcode  zip code
     * @param integer $countryId country id
     * 
     * @return void
     */
    public function validatePostalCode($postcode, $countryId)
    {
        $result = array('status' => true);
        $country = new Country($countryId);

        if ($country->zip_code_format && !$country->checkZipCode($postcode)) {
            $result['status'] = false;
            $result['msg'] = sprintf(
                $this->trans(
                    'The Zip/Postal code you have entered is invalid. It must follow this format: %s'
                ),
                str_replace(
                    'C',
                    $country->iso_code,
                    str_replace('N', '0', str_replace('L', 'A', $country->zip_code_format))
                )
            );
        } elseif (!Validate::isPostCode($postcode)) {
            $result['status'] = false;
            $result['msg'] = $this->trans('The Zip/Postal code is invalid.');
        }
        return $result;
    }
}
