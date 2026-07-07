<?php
// define('MULTI_SHOP', 'T');
/**
 * Prestashop Salesforce Connector
 * 
 * @category   Connector
 * @package    AdminSalesForceCustomersController
 * @subpackage SalesForceConnector
 * @author     Webkul software private limited <support@webkul.com>
 * @copyright  2010 Webkul software, Inc. All rights reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @version    v3.2
 * @link       Technical Support:  Forum - https://webkul.uvdesk.com/
 **/

class AdminSalesForceCustomersController extends ModuleAdminController
{
    /**
     * Constructor function
     */
    public function __construct()
    {
        parent::__construct();
        $this->table = 'wk_salesforce_customer_mapping';
        $this->className = 'WkSalesForceCustomerMapping';
        $this->bootstrap = true;
        $this->lang = false;
        $this->list_no_link = true;
        $this->context = Context::getContext();
        $this->_join = ' RIGHT JOIN `' . _DB_PREFIX_ . 'customer` c ON (c.`id_customer` = a.`presta_customer_id` )';
        $this->_select = 'CONCAT(c.`firstname`, \'  \', c.`lastname`) AS `customer_name`, a.`presta_customer_id` AS `id_temp`,  c.`id_customer`, c.`id_customer` AS `customer_id` , c.`id_shop` as idshop';
        $this->_where =  ' AND c.`id_shop` = 1 AND c.`id_lang` = ' . (int) Configuration::get('PS_LANG_DEFAULT');
        $this->identifier = 'id';
        $this->_orderBy = 'id_customer';
        $this->_orderWay = 'DESC';

        $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
        if ($isMultiShopActive  && MULTI_SHOP == "T") {

            $this->_select .= ', c.`id_shop` AS `shop_id`, ps.name AS `shop_name`';
            $this->_join .= ' JOIN  `' . _DB_PREFIX_ . 'shop` ps ON (c.`id_shop` = ps.`id_shop`)';

            $this->fields_list = array(
                'id_customer' => array(
                    'title' => $this->trans('Prestashop Customer ID'),
                    'align' => 'center',
                    'callback' => 'customerViewLink',
                ),
                'shop_id' => array(
                    'title' => $this->trans('Shop Id'),
                    'align' => 'center',
                    'havingFilter' => true,
                ),
                'shop_name' => array(
                    'title' => $this->trans('Shop Name'),
                    'align' => 'center',
                    'havingFilter' => true,
                ),
                'customer_name' => array(
                    'title' => $this->trans('Customer Name'),
                    'align' => 'center',
                    'havingFilter' => true,
                ),
                'salesforce_account_id' => array(
                    'title' => $this->trans('SalesForce Account ID'),
                    'align' => 'center',
                    'callback' => 'sfCustomerLink'
                ),
                'customer_id' => array(
                    'title' => $this->trans('Mapping Status'),
                    'align' => 'center',
                    'callback' => 'viewMappingError',
                    'type' => 'select',
                    'list' => array('Synced' => "Synced", 'Unsynced' => "Unsynced", 'Error' => "Error"),
                    'filter_key' => 'a!map_error',
                ),
            );
        } else {
            $this->fields_list = array(
                'id_customer' => array(
                    'title' => $this->trans('Prestashop Customer ID'),
                    'align' => 'center',
                    'callback' => 'customerViewLink',
                ),
                'customer_name' => array(
                    'title' => $this->trans('Customer Name'),
                    'align' => 'center',
                    'havingFilter' => true,
                ),
                'salesforce_account_id' => array(
                    'title' => $this->trans('SalesForce Account ID'),
                    'align' => 'center',
                    'callback' => 'sfCustomerLink'
                ),
                'customer_id' => array(
                    'title' => $this->trans('Mapping Status'),
                    'align' => 'center',
                    'callback' => 'viewMappingError',
                    'type' => 'select',
                    'list' => array('Synced' => "Synced", 'Unsynced' => "Unsynced", 'Error' => "Error"),
                    'filter_key' => 'a!map_error',
                ),
            );
        }

        if (!Tools::getValue('id')) {

            $this->addRowAction('export');
            $this->addRowAction('view');
            $this->addRowAction('wkdelete');
            $this->bulk_actions = array(
                'delete' => array(
                    'text' => $this->trans('Delete selected'),
                    'icon' => 'icon-trash',
                    'confirm' => $this->trans('Delete Selected Item Mapping?'),
                ),
            );
        }
        $index = count($this->_conf) + 1;
        $this->_conf[$index] = $this->trans('Customer information succesfully updated on salesforce.');
    }

    /**
     * Undocumented function
     *
     * @param [type] $token token
     * @param [type] $id    id
     * 
     * @return void
     */
    public function displayWkDeleteLink($token = null, $id)
    {
        return '<a class="Pointer deleteCustomerMapping" style="cursor:pointer;">Delete</a>';
    }

    /**
     * Function to display Linked Salesforce Customer Id.
     *
     * @param [type] $value salesforce id value
     * @param [type] $row   complete row data
     * 
     * @return void
     */
    public function sfCustomerLink($value, $row)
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
     * Undocumented function
     *
     * @param [type] $value
     * @param [type] $row
     * 
     * @return void
     */
    public function customerAddressViewLink($value, $row)
    {
        $adminCustomerAddressToken = Tools::getAdminTokenLite('AdminAddresses');
        $link = 'index.php?controller=AdminAddresses&id_address=' . $value . '&token=' . $adminCustomerAddressToken . '&updateaddress=1';
        return '<a href="' . $link . '" target="_blank">' . $value . '</a>';
    }

    /**
     * Undocumented function
     *
     * @param [type] $value value
     * @param [type] $row   row
     * 
     * @return void
     */
    public function customerViewLink($value, $row)
    {
        $adminCustomerToken = Tools::getAdminTokenLite('AdminCustomers');

        $link = 'index.php?controller=AdminCustomers&id=' . $value . '&token=' . $adminCustomerToken;
        //return '<a href="'.$link.'" target="_blank">'.$value.'</a>';
        return $value;
    }

    /**
     * Function
     *
     * @param string  $token token
     * @param integer $id    id
     * @param string  $name  name
     * 
     * @return void
     */
    public function displayExportLink($token = null, $id, $name = null)
    {
        return '<span class="btn btn-default customerExportIndividual"><span style="display:none;" class="wkToken">' . $token . '</span>Export</span>';
    }

    /**
     * Function used to render view
     *
     * @return void
     */
    public function renderView()
    {
        if ($id = Tools::getValue('id')) {
            $this->_join .= ' LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping` AS sfcam ON (sfcam.`cust_mapping_id` = a.`id`)  RIGHT JOIN `' . _DB_PREFIX_ . 'address` AS addr ON (addr.`id_address` = sfcam.`presta_address_id`) ';
            $this->_where .= ' AND sfcam.`cust_mapping_id` = ' . (int) $id;
            $this->_select .= ',sfcam.`presta_address_id` , sfcam.`presta_address_id` AS `addressId`, sfcam.`salesforce_contact_id`, sfcam.`id` as `addr_id`';

            $this->fields_list = array(
                'presta_address_id' => array(
                    'title' => $this->trans('Address ID'),
                    'align' => 'center',
                    'search' => false,
                    'callback' => 'customerAddressViewLink',
                ),
                'salesforce_contact_id' => array(
                    'title' => $this->trans('Contact ID'),
                    'align' => 'center',
                    'search' => false,
                ),
                'addressId' => array(
                    'title' => $this->trans('Mapping Status'),
                    'align' => 'center',
                    'callback' => 'viewAddressMappingError',
                )
            );
            $this->addRowAction('customDelete');
            return parent::renderList();
        } else {
            $this->errors[] = $this->trans('Customer Address related data not synchronised to Salesforce Contact yet.', array(), 'Admin.Notifications.Error');
            '21234545';
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function displayCustomDeleteLink($token = null, $id, $name = null)
    {
        return '<span class="btn btn-default customerAddressDelete"><span class="customerMapId" style="display:none;">' . $id . '</span><span style="display:none;" class="wkToken">' . $token . '</span>Delete</span>';
    }

    /**
     * Undocumented function
     *
     * @param [type] $customerId customer id
     * 
     * @return void
     */
    public function viewAddressMappingError($customerId)
    {
        $objCustomerMapping = new WkSalesForceCustomerAddressMapping();
        $mapError = $objCustomerMapping->getInfoByPSAddressId($customerId);

        //get map_error
        if (is_array($mapError) && isset($mapError['map_error']) && $mapError['map_error']) {
            return '<span data-html="true" data-original-title="{l s=\'Select WSDL file\' mod=\'salesforceconnector\'}" class="label-tooltip" data-toggle="tooltip" title="' . $mapError['map_error'] . '">
            <i class="material-icons ps-togglable-row grid-toggler-icon-not-valid">clear</i>
            </span>';
        } elseif (isset($mapError['map_error']) && !$mapError['map_error']) {

            return '<span data-html="true" data-original-title="Successfully Synchronized" class="label-tooltip" data-toggle="tooltip" title="" style="color:green;">
            <i class="material-icons ps-togglable-row grid-toggler-icon-valid">check</i>
            </span>';
        } else {
            return '--';
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $customerId customer id
     * 
     * @return void
     */
    public function viewMappingError($customerId)
    {
        $objCustomerMapping = new WkSalesForceCustomerMapping();
        $mapError = $objCustomerMapping->getMapErrorByCustomerId($customerId);

        //get map_error
        if (is_array($mapError) && isset($mapError['map_error']) && $mapError['map_error']) {
            return '<span data-html="true" data-original-title="{l s=\'Select WSDL file\' mod=\'salesforceconnector\'}" class="label-tooltip" id="mapError_' . $customerId . '"  data-toggle="tooltip" style="color:red;" title="' . $mapError['map_error'] . '">
            <i class="material-icons ps-togglable-row grid-toggler-icon-not-valid">clear</i>
            </span>';
        } elseif (isset($mapError['map_error']) && !$mapError['map_error']) {

            return '<span data-html="true" data-original-title="Successfully Synchronized" class="label-tooltip" data-toggle="tooltip" title="" id="mapError_' . $customerId . '" style="color:green;">
            <i class="material-icons ps-togglable-row grid-toggler-icon-valid">check</i>
            </span>';
        } else {
            return '<span data-html="true" data-original-title="Successfully Synchronized" class="label-tooltip" data-toggle="tooltip" id="mapError_' . $customerId . '" title="" style="display:none;">
            <i class="material-icons ps-togglable-row "></i>
            </span>';
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $id id
     * 
     * @return void
     */
    /*public function viewSynchStatus($id)
    {
        return '<span class="btn-group-action">
					<span class="btn-group">
						<a class="btn btn-default" href="'.self::$currentIndex.'&token='.$this->token.'&customeUpdate=1&psIdCustomer='.$id.'"><i class="icon-circle-arrow-right"></i>&nbsp;'.$this->trans('Update on SalesForce').'</a>
					</span>
				</span>';
    }*/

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
            $prefix = $this->getCookieFilterPrefix();
            $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
            foreach ($filters as $key => $value) {
                if (strcmp($key, 'salesforcecustomerswk_salesforce_customer_mappingFilter_a!map_error') == 0) {
                    $name = $value;
                    break;
                }
            }
            $name = !empty($name) ? $name : 'All';
            $this->page_header_toolbar_btn['export_all'] = array(
                //'href' => '',
                'desc' => $this->trans('Export ' . $name . ' Customers'),
                'imgclass' => 'upload',
                'class' => 'export-all-customers'
            );

            $this->page_header_toolbar_btn['export_selected'] = array(
                'desc' => $this->trans('Export Selected Customer'),
                'imgclass' => 'export',
                'class' => 'export-selected-customer'
            );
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
    public function renderForm()
    {
        $smartyVars = array('psImgDir' => _PS_IMG_);
        if (Tools::getValue('tosalesforce') == 1) {
            $objCustomerMapping = new WkSalesForceCustomerMapping();
            $psCustomers = $objCustomerMapping->getCustomersWhoDidNotSynch();

            $smartyVars['psCustomers'] = $psCustomers;
            Media::addJsDef(
                array(
                    'customerListJSON' => json_encode(
                        $smartyVars['psCustomers']
                    )
                )
            );
        }
        $this->context->smarty->assign($smartyVars);

        $this->fields_form = array(
            'submit' => array(
                'title' => $this->trans('Save'),
            )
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

        $this->addJS(_MODULE_DIR_ . 'salesforceconnector/views/js/admin_customer1.js');
        $this->addCSS(_MODULE_DIR_ . 'salesforceconnector/views/css/admin_customers.css');
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessDeleteMappingFromAddressMappingTable()
    {
        $customerMapId = Tools::getValue('customerMapId');
        $objCustomerMapping = new WkSalesForceCustomerMapping();
        $deleteResult = $objCustomerMapping->deleteCustomerAddressmapping($customerMapId);
        if (isset($deleteResult) && $deleteResult == 'deleted') {
            die(json_encode('deleted'));
        } else {
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessDeleteMappingFromCustomer()
    {
        $prestaCustomerId = Tools::getValue('prestaCustomerId');
        $objCustomerMapping = new WkSalesForceCustomerMapping();
        $deleteResult = $objCustomerMapping->deleteCustomerMapping($prestaCustomerId);
        if (isset($deleteResult) && $deleteResult == 'deleted') {
            die(json_encode('deleted'));
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessGetCustomerDataByCustomerId()
    {

        $prestaCustomerId = Tools::getValue('prestaCustomerId');
        $objCustomerMapping = new WkSalesForceCustomerMapping();

        // get customer data who are not sync to salesforce
        $psCustomerList = $objCustomerMapping->getCustomerDetails($prestaCustomerId);

        die(json_encode($psCustomerList));
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessGetPrestashopCustomerDetailsBulk()
    {
        $prefix = $this->getCookieFilterPrefix();
        $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
        $objCustomerMapping = new WkSalesForceCustomerMapping();
        $psCustomerList = $objCustomerMapping->getCustomersWhoDidNotSynch($filters);
        die(json_encode($psCustomerList));
    }

    public function ajaxProcessPrestaSfExportCustomer()
    {

        $customer = isset($_REQUEST['customer']) ? $_REQUEST['customer'] : null;
        $result = array(
            'response' => array(),
            'status' => 'Success',
            'total' => 0,
        );

        if (empty($customer))
            $customerList = Tools::getValue('customerList');
        else
            $customerList = array($customer);

        $orderList = array();
        foreach ($customerList as $customer) {
            if ($customer['id_order']) {
                $orderList[$customer['id_customer']] = $customer['id_order'];
            }
        }

        if ($orderList) {
            $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
            $addresses = $objCustomerAddressMapping->getAddressesByOrderList(implode(",", $orderList));

            if ($addresses) {
                foreach ($addresses as $address) {
                    foreach ($customerList as $customer) {
                        if ($customer['id_order'] && $customer['id_customer'] == $address['id_customer'] && $address['company']) {
                            $customer['company'] = $address['company'];
                        }
                    }
                }
            }
        }

        if ($customerList) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);

            if (isset($sfTokenData->access_token)) {

                $objCustomerMapping = new WkSalesForceCustomerMapping();

                $result = $objCustomerMapping->createAccountProcessBulk(
                    $customerList
                );
            } else {
                $result['status'] = 'Failed';
                $result['msg'][] = $this->trans('Your salesforce token is not valid.');
                $result['total']  += 1;
            }
        } else {
            $result['status'] = 'Failed';
            $result['msg'][] = $this->trans('Customer list not found.');
            $result['total']  += 1;
        }

        die(json_encode($result));
    }


    /**
     * Function called for syncing selected customers
     *
     * @return void
     */
    public function ajaxProcessAddPrestashopCustomerToSalesforceBulk()
    {

        $result = array(
            'response' => array(),
            'status' => 'Success'
        );

        $customerList = Tools::getValue('customerList');
        $orderList = array();
     
        foreach ($customerList as $customer) {
            if ($customer['id_order']) {
                $orderList[$customer['id_customer']] = $customer['id_order'];
            }
        }

        if ($orderList) {
            $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
            $addresses = $objCustomerAddressMapping->getAddressesByOrderList(implode(",", $orderList));

            if ($addresses) {
                foreach ($addresses as $address) {
                    foreach ($customerList as $customer) {
                        if ($customer['id_order'] && $customer['id_customer'] == $address['id_customer'] && $address['company']) {
                            $customer['company'] = $address['company'];
                        }
                    }
                }
            }
        }

        if ($customerList) {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);

            if (isset($sfTokenData->access_token)) {

                $objCustomerMapping = new WkSalesForceCustomerMapping();

                $result = $objCustomerMapping->createAccountProcessBulk(
                    $customerList
                );
            } else {
                $result['status'] = 'Failed';
                $result['msg'][] = $this->trans('Your salesforce token is not valid.');
            }
        } else {
            $result['status'] = 'Failed';
            $result['msg'][] = $this->trans('Customer list not found.');
        }
        // echo'result = ';print_r($result);die;
        die(json_encode($result));
    }

    /**
     * Update customer info on salesforce
     * 
     * @return type
     */
    public function postProcess()
    {

        // if (Tools::getValue('customeUpdate') && Tools::getValue('psIdCustomer')) {
        //     $psIdCustomer = Tools::getValue('psIdCustomer');   
        //     $this->updateSfCustomerData($psIdCustomer);
        // }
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
                                $sql_filter .= '(a.salesforce_account_id IS NOT NULL AND a.salesforce_account_id != "")';
                            } else if (strcmp($value, 'Unsynced') == 0) {
                                $sql_filter .= '(a.salesforce_account_id IS NULL OR a.salesforce_account_id = "")';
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
     * @param [type] $psIdCustomer Prestashop customer id
     * 
     * @return void
     */
    // public function updateSfCustomerData($psIdCustomer)
    // {
    //     $objCustomerMapping = new WkSalesForceCustomerMapping();
    //     //get customer details

    //     $customerDetails = $objCustomerMapping->getCustomerDetails($psIdCustomer);

    //     if ($customerDetails) {

    //         $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
    //         $sfTokenData = json_decode($sfTokenData);

    //         if (isset($sfTokenData->access_token)) {
    //             // update customer details on salesforce
    //             $accountInfo = $objCustomerMapping->createOrUpdateAccountByCustomerDetails(
    //                 $customerDetails
    //             );

    //             if ($accountInfo[$customerDetails[0]['id_customer']]['isError']) {
    //                 if (array_key_exists('errorMsg', $accountInfo)) {
    //                     $this->errors[] = $accountInfo['errorMsg'];
    //                 } else {
    //                     $this->errors[] = $this->trans('Account and contact do not create due to some technical error.');
    //                 }
    //             } else {
    //                 $mappingInfo = $objCustomerMapping->getDataByPSCustomerId($psIdCustomer);
    //                 $objCustomerMapping = new WkSalesForceCustomerMapping($mappingInfo['id']);
    //                 $objCustomerMapping->salesforce_account_id = $accountInfo[$customerDetails[0]['id_customer']]['account_id'];

    //                 $objCustomerMapping->save();
    //                 if (SALESFORCE_ORG == 'B') {
    //                     $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();

    //                     // update customer addresses on salesforce
    //                     $res = $objCustomerAddressMapping->createAddessesByCustomerDetails(
    //                         $customerDetails,
    //                         $accountInfo[$customerDetails[0]['id_customer']]['account_id'],
    //                         $objCustomerMapping->id
    //                     );

    //                     Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceCustomers').'&conf='.(count($this->_conf)));
    //                 } else {
    //                     Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceCustomers').'&conf='.(count($this->_conf)));
    //                 }
    //             }
    //         }
    //     } else {
    //         $this->errors[] = $this->trans('Customer details are not found.');
    //     }
    // }

    /**
     * Undocumented function
     *
     * @return void
     */
    // public function ajaxProcessAddPrestashopCustomerToSalesforce()
    // {
    //     $result = array(
    //         'msg' => array(),
    //         'status' => 'Failed'
    //     );

    //     $psIdCustomer = Tools::getValue('psIdCustomer');
    //     if ($psIdCustomer) {
    //         $objCustomerMapping = new WkSalesForceCustomerMapping();
    //         // get customer details
    //         $customerDetails = $objCustomerMapping->getCustomerDetails($psIdCustomer);

    //         if ($customerDetails) {
    //             $client = WkSalesForceREST::getSOAPClient();
    //             if ($client) {
    //                 $result['psCustomerName'] = $customerDetails[0]['firstname'].' '.$customerDetails[0]['lastname'];
    //                 // create customer account on salesforce
    //                 $accountInfo = $objCustomerMapping->createOrUpdateAccountByCustomerDetails($client, $customerDetails);

    //                 if ($accountInfo['isError']) {
    //                     if (array_key_exists('errorMsg', $accountInfo)) {
    //                         $result['msg'][] = $accountInfo['errorMsg'];
    //                     } else {
    //                         $result['msg'][] = $this->trans('Account and contact do not create due to some technical error.');
    //                     }
    //                 } else {
    //                     $objCustomerMapping->presta_customer_id = $psIdCustomer;
    //                     $objCustomerMapping->salesforce_account_id = $accountInfo['id'];
    //                     $objCustomerMapping->save();
    //                     $result['status'] = 'Success';
    //                     $result['msg'][] = $this->trans('Account created/updated successfully.');
    //                     if ($customerDetails[0]['address1']) {
    //                         $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
    //                         // create address on salesforce
    //                         $contactInfo = $objCustomerAddressMapping->createAddessesByCustomerDetails(
    //                             $client,
    //                             $customerDetails,
    //                             $accountInfo['id'],
    //                             $objCustomerMapping->id
    //                         );
    //                         if ($contactInfo['isError']) {
    //                             if (array_key_exists('errorMsg', $contactInfo)) {
    //                                 $result['msg'][] = $contactInfo['errorMsg'];
    //                             } else {
    //                                 $result['msg'][] = $this->trans('Contact do not create due to some technical error.');
    //                             }
    //                         } else {
    //                             $result['msg'][] = $this->trans('Contact created/updated  successfully.');
    //                         }
    //                     }
    //                 }
    //             } else {
    //                 $result['msg'][] = $this->trans('Your salesforce username or password or token is not valid.');
    //             }
    //         } else {
    //             $result['msg'][] = $this->trans('Customer details are not found.');
    //         }
    //     } else {
    //         $result['msg'][] = $this->trans('There is some technical problem. Please try again later.');
    //     }
    //     die(json_encode($result));
    // }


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
    public function ajaxProcessIsModuleConfigSet()
    {
        if (SALESFORCE_ORG == 'P') {
            $personRecordType = Configuration::get('WK_SALESFORCE_RECORD_TYPE');
            if (isset($personRecordType) && $personRecordType == '') {
                die(json_encode('norecordtype'));
            } else {
                die(json_encode(''));
            }
        } else {
            $synContactToIndividual = Configuration::get('WK_SALESFORCE_SYNC_CONTACT_TO_INDIVIDUAL');

            if (isset($synContactToIndividual) && $synContactToIndividual == '') {
                die(json_encode('notsyncAccountType'));
            } else {
                die(json_encode(''));
            }
        }
    }
}
