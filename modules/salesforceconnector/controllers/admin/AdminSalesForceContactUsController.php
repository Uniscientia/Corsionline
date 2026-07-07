<?php

/**
 * Contact Us Connector File
 * 
 * @category   Connector
 * @package    AdminSalesForceContactUsController
 * @subpackage SalesForceConnector
 * @author     Webkul software private limited <support@webkul.com>
 * @copyright  2010 Webkul software, Inc. All rights reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @version    v3.2
 * @link       Technical Support:  Forum - https://webkul.uvdesk.com/
 **/

class AdminSalesForceContactUsController extends ModuleAdminController
{
    /**
     * Undocumented function
     */
    public function __construct()
    {
        parent::__construct();
        $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
        $leadCreationForRegisteredUser = Configuration::get('WK_SALESFORCE_CREATE_LEAD_FOR_REGISTERED_USER');
        $this->table = 'wk_salesforce_contact_us_mapping';
        $this->className = 'WkSalesForceContactUsMapping';
        $this->bootstrap = true;
        $this->lang = false;
        $this->list_no_link = true;
        $this->context = Context::getContext();
        $this->identifier = 'id';
        if (isset($leadCreationForRegisteredUser) && $leadCreationForRegisteredUser == 0) {
            $this->_where .= ' AND a.`email` NOT IN (SELECT `email` FROM `' . _DB_PREFIX_ . 'customer`)';
        }
        $this->identifier = 'id';
        $this->_orderBy = 'id_message';
        $this->_orderWay = 'DESC';
        if ($isMultiShopActive  && MULTI_SHOP == "T") {
            $this->_join = ' LEFT JOIN ' . _DB_PREFIX_ . 'shop as psshop ON (a.id_shop = psshop.id_shop)';
            $this->_select = 'a.`presta_id_customer_message` AS `id_message`, a.`email` AS `userEmail`, psshop.name as shop_name';
            $this->fields_list = array(
                'presta_id_customer_message' => array(
                    'title' => $this->trans('Prestashop Message ID'),
                    'align' => 'center',
                    'havingFilter' => true,
                ),
                'email' => array(
                    'title' => $this->trans('Email'),
                    'align' => 'center',
                ),
                'message' => array(
                    'title' => $this->trans('Message'),
                    'align' => 'center',
                ),
                'id_shop' => array(
                    'title' => $this->trans('Shop ID'),
                    'align' => 'center',
                    'filter_key' => 'a!id_shop'
                ),
                'shop_name' => array(
                    'title' => $this->trans('Shop Name'),
                    'align' => 'center',
                    'filter_key' => 'psshop!name'
                ),
                'salesforce_lead_id' => array(
                    'title' => $this->trans('SalesForce Lead ID'),
                    'callback' =>  'sfLeadLink',
                    'align' => 'center',
                ),
                'userEmail' => array(
                    'title' => $this->trans('Status'),
                    'callback' => 'displayStatus',
                    'align' => 'center',
                    'search' => false,
                ),
                'id_message' => array(
                    'title' => $this->trans('Mapping Status'),
                    'callback' => 'viewMappingError',
                    'align' => 'center',
                    'type' => 'select',
                    'list' => array('Synced' => "Synced", 'Unsynced' => "Unsynced", 'Error' => "Error"),
                    'filter_key' => 'a!map_error',
                ),
            );
        } else {
            $this->_select = 'a.`presta_id_customer_message` AS `id_message`, a.`email` AS `userEmail`';
            $this->fields_list = array(
                'presta_id_customer_message' => array(
                    'title' => $this->trans('Prestashop Message ID'),
                    'align' => 'center',
                ),
                'email' => array(
                    'title' => $this->trans('Email'),
                    'align' => 'center',
                ),
                'message' => array(
                    'title' => $this->trans('Message'),
                    'align' => 'center',
                ),
                'salesforce_lead_id' => array(
                    'title' => $this->trans('SalesForce Lead ID'),
                    'callback' =>  'sfLeadLink',
                    'align' => 'center',
                ),
                'userEmail' => array(
                    'title' => $this->trans('Status'),
                    'callback' => 'displayStatus',
                    'align' => 'center',
                    'search' => false,
                ),
                'id_message' => array(
                    'title' => $this->trans('Mapping Status'),
                    'callback' => 'viewMappingError',
                    'align' => 'center',
                    'type' => 'select',
                    'list' => array('Synced' => "Synced", 'Unsynced' => "Unsynced", 'Error' => "Error"),
                    'filter_key' => 'a!map_error',
                ),
            );
        }

        $this->addRowAction('export');
        $this->addRowAction('wkdelete');
        $this->bulk_actions = array(
            'customDelete' => array(
                'text' => $this->trans('Delete selected'),
                'icon' => 'icon-trash',
                'confirm' => $this->trans('Delete Selected Item Mapping?'),
            )
        );
        $index = (count($this->_conf) + 1);
        $this->_conf[$index] = $this->trans('Lead created on salesforce successfully.');
    }

    /**
     * Function for providing custom button for delete mapping functionality.
     *
     * @param string  $token token
     * @param integer $id    id
     * 
     * @return void
     */
    public function displayWkDeleteLink($token = null, $id)
    {
        return '<a class="Pointer deleteLeadMapping" style="cursor:pointer;">Delete</a>';
    }

    /**
     * Function to display Linked Salesforce Lead Id.
     *
     * @param [type] $value salesforce id value
     * @param [type] $row   complete row data
     * 
     * @return void
     */
    public function sfLeadLink($value, $row)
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
     * @param [type] $value value
     * @param [type] $row   row
     * 
     * @return void
     */
    public function viewMappingError($value, $row)
    {
        $objContactUsMapping = new WkSalesForceContactUsMapping();
        $mapError = $objContactUsMapping->getAllDataByCustomerMsgId($value);

        //get map_error
        if (is_array($mapError[0]) && isset($mapError[0]['map_error']) && $mapError[0]['map_error']) {
            return '<span data-html="true" data-original-title="{l s=\'Select WSDL file\' mod=\'salesforceconnector\'}" class="label-tooltip" style="color:red;" data-toggle="tooltip" title="' . $mapError[0]['map_error'] . '">
            <i class="material-icons ps-togglable-row grid-toggler-icon-not-valid">clear</i>
            </span>';
        } elseif (isset($mapError[0]['map_error']) && !$mapError[0]['map_error'] && $mapError[0]['salesforce_lead_id']) {

            return '<span data-html="true" data-original-title="Successfully Synchronized" class="label-tooltip" data-toggle="tooltip" title="" style="color:green;">
            <i class="material-icons ps-togglable-row grid-toggler-icon-valid">check</i>
            </span>';
        } else {
            return '<span data-html="true" id="mapError_' . $value . '" data-original-title="" class="label-tooltip" data-toggle="tooltip" title="" style="display:none;">
            <i class="material-icons ps-togglable-row"></i>
            </span>';
        }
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
        return '<span class="btn btn-default contactusExportIndividual"><span style="display:none;" class="wkToken">' . $token . '</span>Export</span>';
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
            $prefix = $this->getCookieFilterPrefix();
            $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
            foreach ($filters as $key => $value) {
                if (strcmp($key, 'salesforcecontactuswk_salesforce_contact_us_mappingFilter_a!map_error') == 0) {
                    $name = $value;
                    break;
                }
            }
            $name = !empty($name) ? $name : 'All';
            $this->page_header_toolbar_btn['export_all'] = array(
                //'href' => '',
                'desc' => $this->trans('Export ' . $name . ' ContactUs'),
                'imgclass' => 'upload',
                'class' => 'export-all-contactus'
            );
            $this->page_header_toolbar_btn['export_selected'] = array(
                'desc' => $this->trans('Export Selected ContactUs'),
                'imgclass' => 'export',
                'class' => 'export-selected-contactus'
            );
            unset($this->toolbar_btn['new']);
        } else {
            $this->errors[] = $this->trans('Connected to Your salesforce Org first.');
        }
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
        $this->addCSS(
            _MODULE_DIR_ . 'salesforceconnector/views/css/admin_customers.css'
        );
        $this->addJS(
            _MODULE_DIR_ . 'salesforceconnector/views/js/admin_lead_status.js'
        );
    }

    /**
     * Function for showing current lead status on Salesforce Org.
     *
     * @param [type] $status    presta status Id
     * @param [type] $row_array row_array
     * 
     * @return void
     */
    public function displayStatus($status, $row_array)
    {
        $objStatusMapping = new WkSalesForceContactUsMapping();
        $statusInfo = $objStatusMapping->getCustomerMessageStatusByEmail($status, $row_array['id_shop']);
        if (is_array($statusInfo) && array_key_exists('status', $statusInfo))
            return $statusInfo['status'];
        return '--';
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function initContent()
    {
        parent::initContent();
        $isUpdated = WkSalesForceContactUsMapping::updateContactUsData();

        if ($isUpdated) {
            Tools::redirectAdmin(
                $this->context->link->getAdminLink('AdminSalesForceContactUs')
            );
        }
    }

    public function ajaxProcessBulkExportCreateLead()
    {

        $objSfModule = new SalesforceConnector();
        $result = array(
            'response' => array(),
            'status' => 'Failed',
            'total' => 0,
        );
        $prestaStatusArray = array(
            'open' => '1',
            'closed' => '2',
            'pending1' => '3',
            'pending2' => '4',
        );
        $contactUsList = Tools::getValue('contactUsList');

        if (!is_array($contactUsList)) {

            $result['response'][]['status'] = 'failed';
            $result['response'][]['msg'] = 'User not exist';
            $result['status'] = 'Failed';

            die(json_encode($result));
        }

        $contactUsList = array($contactUsList);
        $idCustomerMessage = $contactUsList[0]['id_customer_message'];
        $status = $contactUsList[0]['status'];
        $prestaStatusId = $prestaStatusArray[$status];

        $objStatusMapping = new WkSalesForceContactUsStatusMapping();
        $statusInfo = $objStatusMapping->getInfoByPSIdStatus($prestaStatusId);

        $objContactUs = new WkSalesForceContactUsMapping();
        $leadInfo = $objContactUs->createLeadOnSalesForce(
            $contactUsList[0],
            $statusInfo['salesforce_lead_status']
        );
        $result['total']  += 1;
        $result['response'][$idCustomerMessage]['id_message'] = $idCustomerMessage;

        if (!$leadInfo['isError']) {
            $result['status'] = 'Success';
            $result['response'][$idCustomerMessage]['sf_lead_id'] = $leadInfo['sfLeadId'];
            $result['response'][$idCustomerMessage]['status'] = 'Success';
            $result['response'][$idCustomerMessage]['msg'] = $objSfModule->l(
                'Lead created successfully.',
                'WkSalesForceCategoriesMapping'
            );
            $objContactUs->updateLeadInfo(
                $leadInfo['sfLeadId'],
                $statusInfo['salesforce_lead_status'],
                $idCustomerMessage
            );
        } else {
            $result['response'][$idCustomerMessage]['msg'] =  $leadInfo['errorMsg'];
            $result['response'][$idCustomerMessage]['status'] = 'Failed';
            $objContactUs->updateLeadInfo(
                '',
                $statusInfo['salesforce_lead_status'],
                $idCustomerMessage,
                addslashes($leadInfo['errorMsg'])
            );
            if (is_array($leadInfo) && array_key_exists('errorMsg', $leadInfo)) {
                $this->errors[] = $leadInfo['errorMsg'];
            } else {
                $this->errors[] = $this->trans(
                    'There is some technical problem in creating lead on salesforce.'
                );
            }
        }
        die(json_encode($result));
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessCreateLead()
    {
        $objSfModule = new SalesforceConnector();
        $result = array(
            'response' => array(),
            'status' => 'Failed',
        );
        $prestaStatusArray = array(
            'open' => '1',
            'closed' => '2',
            'pending1' => '3',
            'pending2' => '4',
        );
        $contactUsList = Tools::getValue('contactUsList');

        $idCustomerMessage = $contactUsList[0]['id_customer_message'];
        $status = $contactUsList[0]['status'];
        $prestaStatusId = $prestaStatusArray[$status];

        $objStatusMapping = new WkSalesForceContactUsStatusMapping();
        $statusInfo = $objStatusMapping->getInfoByPSIdStatus($prestaStatusId);
        "contactUsList = ";
        ($contactUsList);
        $objContactUs = new WkSalesForceContactUsMapping();
        $leadInfo = $objContactUs->createLeadOnSalesForce(
            $contactUsList[0],
            $statusInfo['salesforce_lead_status']
        );
        $result['response'][$idCustomerMessage]['id_message'] = $idCustomerMessage;
        if (!$leadInfo['isError']) {
            $result['status'] = 'Success';
            $result['response'][$idCustomerMessage]['sf_lead_id'] = $leadInfo['sfLeadId'];
            $result['response'][$idCustomerMessage]['status'] = 'Success';
            $result['response'][$idCustomerMessage]['msg'] = $objSfModule->l(
                'Lead created successfully.',
                'WkSalesForceCategoriesMapping'
            );
            $objContactUs->updateLeadInfo(
                $leadInfo['sfLeadId'],
                $statusInfo['salesforce_lead_status'],
                $idCustomerMessage
            );
        } else {
            $result['response'][$idCustomerMessage]['msg'] =  $leadInfo['errorMsg'];
            $result['response'][$idCustomerMessage]['status'] = 'Failed';
            $objContactUs->updateLeadInfo(
                '',
                $statusInfo['salesforce_lead_status'],
                $idCustomerMessage,
                addslashes($leadInfo['errorMsg'])
            );
            if (is_array($leadInfo) && array_key_exists('errorMsg', $leadInfo)) {
                $this->errors[] = $leadInfo['errorMsg'];
            } else {
                $this->errors[] = $this->trans(
                    'There is some technical problem in creating lead on salesforce.'
                );
            }
        }

        die(json_encode($result));
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function postProcess()
    {
        if (array_key_exists('submitBulkcustomDeletewk_salesforce_contact_us_mapping', $_REQUEST)) {
            if (is_array($ids = Tools::getValue('wk_salesforce_contact_us_mappingBox'))) {
                WkSalesForceContactUsMapping::deleteLeadMappingBulk(implode(',', $ids));
                Tools::redirectAdmin(
                    $this->context->link->getAdminLink(
                        'AdminSalesForceContactUs'
                    ) . '&conf=2'
                );
            }
        }
        if (Tools::getValue('synchtosalesforce')) {
            $idCustomerMessage = Tools::getValue('idMessage');
            $objContactUs = new WkSalesForceContactUsMapping();
            $messageData = $objContactUs->getContactUsDataByPrestaIdCustomerMessage(
                $idCustomerMessage
            );

            if ($messageData) {
                $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
                $sfTokenData = json_decode($sfTokenData);
                if (isset($sfTokenData->access_token)) {
                    $objStatusMapping = new WkSalesForceContactUsStatusMapping();
                    $statusInfo = $objStatusMapping->getInfoByPSIdStatus(
                        $messageData['status']
                    );

                    $statusText = $statusInfo['salesforce_lead_status'];

                    if (isset($statusText) && $statusText == '') {
                        $this->errors[] = $this->trans(
                            'Kindly Map the Salesforce Lead status to Prestashop Contact us Status first from Map Lead Status view.'
                        );
                    } else {
                        $leadInfo = $objContactUs->createLeadOnSalesForce(
                            $messageData,
                            $statusText
                        );

                        if (!$leadInfo['isError']) {
                            $objContactUs->updateLeadInfo(
                                $leadInfo['sfLeadId'],
                                $statusInfo['salesforce_lead_status'],
                                $idCustomerMessage
                            );
                            Tools::redirectAdmin(
                                $this->context->link->getAdminLink(
                                    'AdminSalesForceContactUs'
                                ) . '&conf=' . (count($this->_conf))
                            );
                        } else {
                            if (is_array($leadInfo) && array_key_exists('errorMsg', $leadInfo)) {
                                $this->errors[] = $leadInfo['errorMsg'];
                            } else {
                                $this->errors[] = $this->trans(
                                    'There is some technical problem in creating lead on salesforce.'
                                );
                            }
                        }
                    }
                } else {
                    $this->errors[] = $this->trans('Your salesforce token is not valid.');
                }
            } else {
                $this->errors[] = $this->trans('No data found for this entry.');
            }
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
                        if (strcmp($key, 'a.`map_error`') == 0) {
                            if (strcmp($value, 'Synced') == 0) {
                                $sql_filter .= ' AND (a.`salesforce_lead_id` IS NOT NULL AND a.`salesforce_lead_id` != "")';
                            } else if (strcmp($value, 'Unsynced') == 0) {
                                $sql_filter .= ' AND (a.`salesforce_lead_id` IS NULL || a.`salesforce_lead_id` = "")';
                            } else if (strcmp($value, 'Error') == 0) {
                                $sql_filter .= ' AND (a.`map_error` IS NOT NULL AND a.`map_error` != "")';
                            } else {
                                $sql_filter .= ' AND 1';
                            }
                        } else {
                            $sql_filter .= ' AND ';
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
    public function ajaxProcessDeleteMappingFromLead()
    {
      
        $prestaContactUsId = Tools::getValue('prestaContactUsId');
        $objContactUsMapping = new WkSalesForceContactUsMapping();
        $contactUsDeleteStatus = $objContactUsMapping->deleteLeadMapping($prestaContactUsId);
        die(json_encode('deleted'));
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessGetContactUsDataByContactUsId()
    {
        $prestaContactUsId = Tools::getValue('prestaContactUsId');
        $objContactUsMapping = new WkSalesForceContactUsMapping();

        $contactUsData = $objContactUsMapping->getInfoByIdCustomerMessage($prestaContactUsId);
        if (empty($contactUsData)) {
            $contactUsData =  'nonExist';
        }
        die(json_encode($contactUsData));
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessGetPrestashopContactusDetails()
    {
        $prefix = $this->getCookieFilterPrefix();
        $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
        $objContactUsMapping = new WkSalesForceContactUsMapping();
        $contactUsData = $objContactUsMapping->getCustomerMessagesByFilterValue($filters);
        die(json_encode($contactUsData));
    }
}
