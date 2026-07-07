<?php

/**
 * Prestashop SalesForce Connector
 * 
 * @category  SalesForceConnector
 * @package   AdminSalesForceProductsController
 * @author    Webkul <support@webkul.com>
 * @copyright 2010 webkul.com. All Rights Reserved.
 * @license   GNU General Public License version 2 or later; see LICENSE.txt
 * @version   3.2
 * @link      http://webkul.uvdesk.com
 */

class AdminSalesForceProductsController extends ModuleAdminController
{
    /**
     * Undocumented function
     */
    public function __construct()
    {
        parent::__construct();
        $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
        $this->table = 'wk_salesforce_products_mapping';
        $this->className = 'WkSalesForceProductsMapping';
        $this->bootstrap = true;
        $this->lang = false;
        $this->list_no_link = true;
        $this->context = Context::getContext();

        if ($isMultiShopActive  && MULTI_SHOP == "T") {
            $this->_join .= 'RIGHT JOIN `' . _DB_PREFIX_ . 'product_lang` psprolang ON (psprolang.`id_product` = a.`presta_product_id`) AND  (psprolang.`id_shop` = a.`id_shop`) ';
            $this->_select .= 'psprolang.`name` as `name`, psprolang.`id_shop` AS `id_shop`, `id` AS `mapId`, `presta_product_id` AS `product_id`, psprolang.`id_product` AS `productId`,sh.`name` AS `shopname`, psprolang.`id_product` AS `productIdd`';
            $this->_select .= ', psprolang.`id_shop`, sh.`name` As `sh_name`';
            $this->_join .= ' JOIN `' . _DB_PREFIX_ . 'shop` sh ON (sh.`id_shop` = psprolang.`id_shop`)';
            $this->_join .= ' LEFT JOIN `' . _DB_PREFIX_ . 'product_shop`  ch ON (ch.`id_shop` = psprolang.`id_shop` AND ch.`id_product` = psprolang.`id_product`)';
            $this->_where = 'AND  psprolang.`id_lang` = 1 AND psprolang.`name` != ""';
            $this->_where .=' AND psprolang.`id_product` =ch.`id_product`';
            $this->identifier = 'id';
            $this->_orderBy = 'productId';
            $this->_orderWay = 'ASC';

            $this->fields_list = array(
                'productId' => array(
                    'title' => $this->trans('Prestashop Product ID'),
                    'align' => 'center',
                    'havingFilter' => true,
                    'callback' => 'productviewlink'
                ),
                'name' => array(
                    'title' => $this->trans('Product Name'),
                    'align' => 'center',
                    'havingFilter' => true
                ),
                'id_shop' => array(
                    'title' => $this->trans('Shop ID'),
                    'align' => 'center',
                    'filter_key' => 'a!id_shop'
                ),
                'sh_name' => array(
                    'title' => $this->trans('Shop Name'),
                    'align' => 'center',
                    'filter_key' => 'sh!name'
                ),
                'salesforce_product_id' => array(
                    'title' => $this->trans('SalesForce Product ID'),
                    'align' => 'center',
                    'callback' => 'sfProductLink'
                ),
                'productIdd' => array(
                    'title' => $this->trans('Mapping Status'),
                    'align' => 'center',
                    'callback' => 'viewMappingError',
                    'class' => 'fixed-width-xs',
                    'type' => 'select',
                    'list' => array('Synced' => "Synced", 'Unsynced' => "Unsynced", 'Error' => "Error"),
                    'filter_key' => 'a!map_error',
                ),
            );
        } else {
            $this->_join = ' RIGHT JOIN `' . _DB_PREFIX_ . 'product` pspro ON (a.`presta_product_id` = pspro.`id_product` AND pspro.`id_shop_default` = a.`id_shop`)';
            $this->_join .= ' JOIN `' . _DB_PREFIX_ . 'product_lang` psprolang ON (pspro.`id_product` = psprolang.`id_product` AND psprolang.`id_lang` = ' . (int) Configuration::get('PS_LANG_DEFAULT') . ' )';
            $this->_select .= 'psprolang.`name` as `name`,  `id` AS `mapId`, `presta_product_id` AS `product_id`, pspro.`id_product` AS `productId`, pspro.`id_product` AS `productIdd`';
            $this->_join .= ' LEFT JOIN `' . _DB_PREFIX_ . 'product_shop`  ch ON (ch.`id_shop` = psprolang.`id_shop` AND ch.`id_product` = psprolang.`id_product` AND ch.`id_shop` = 1)';
            $this->_where = ' AND pspro.state!=0 AND psprolang.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . ' AND pspro.`id_shop_default` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . ' ';
            $this->_where .=' AND psprolang.`id_product` =ch.`id_product`';
            $this->identifier = 'id';
            $this->_orderBy = 'productId';
            $this->_orderWay = 'DESC';
            parent::__construct();

            $this->fields_list = array(
                'productId' => array(
                    'title' => $this->trans('Prestashop Product ID'),
                    'align' => 'center',
                    'havingFilter' => true,
                ),
                'name' => array(
                    'title' => $this->trans('Product Name'),
                    'align' => 'center',
                    'havingFilter' => true,
                    'callback' => 'productviewlink'
                ),
                'salesforce_product_id' => array(
                    'title' => $this->trans('SalesForce Product ID'),
                    'align' => 'center',
                    'callback' => 'sfProductLink'
                ),
                'productIdd' => array(
                    'title' => $this->trans('Mapping Status'),
                    'align' => 'center',
                    'callback' => 'viewMappingError',
                    'class' => 'fixed-width-xs',
                    'type' => 'select',
                    'list' => array('Synced' => "Synced", 'Unsynced' => "Unsynced", 'Error' => "Error"),
                    'filter_key' => 'a!map_error',
                ),
            );
        }
        $this->addRowAction('export');
        $this->addRowAction('wkdelete');

        $this->bulk_actions = array(
            'delete' => array(
                'text' => $this->trans('Delete selected'),
                'icon' => 'icon-trash',
                'confirm' => $this->trans('Delete Selected Item Mapping?'),

            )
        );
        $index = (count($this->_conf) + 1);
        $this->_conf[$index] = $this->trans('Product successfully update on salesforce.');
    }

    /**
     * Undocumented function
     *
     * @param [type] $token token
     * @param [type] $id    id
     * 
     * @return void
     */
    public function productViewLink($value, $row)
    {

        $adminProductToken = Tools::getAdminTokenLite('AdminProducts');

        $links = Context::getContext()->link->getAdminLink('AdminProducts', true, ['id_product' => $row['productId'], 'updateproduct' => 1]);

        $link = 'index.php?controller=AdminProducts&id_product=' . $row['productId'] . '&token=' . $adminProductToken;
        return '<a href="' . $links . '" target="_blank">' . $value . '</a>';
        // return $links;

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
        return '<a class="Pointer deleteProductMapping" style="cursor:pointer;">Delete</a>';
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
        return '<span class="btn btn-default productExportIndividual"><span style="display:none;" class="wkToken">' . $token . '</span>Export</span>';
    }

    /**
     * Function to display Linked Salesforce Product Id.
     *
     * @param [type] $value salesforce id value
     * @param [type] $row   complete row data
     * 
     * @return void
     */
    public function sfProductLink($value, $row)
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
        $objProductMapping = new WkSalesForceProductsMapping();

        $mapError = $objProductMapping->getMapByPSProductId($value, $row);

        //get map_error
        if (is_array($mapError) && isset($mapError['map_error']) && $mapError['map_error']) {
            return '<span data-html="true" id="mapError_' . $value . '" data-original-title="{l s=\'Select WSDL file\' mod=\'salesforceconnector\'}" class="label-tooltip" data-toggle="tooltip" style="color:red;" title="' . $mapError['map_error'] . '">
            <i class="material-icons ps-togglable-row grid-toggler-icon-not-valid">clear</i>
            </span>';
        } elseif (isset($mapError['map_error']) && !$mapError['map_error']) {
            return '<span data-html="true" id="mapError_' . $value . '" data-original-title="Successfully Synchronized" class="label-tooltip" data-toggle="tooltip" title="" style="color:green;">
            <i class="material-icons ps-togglable-row grid-toggler-icon-valid">check</i>
            </span>';
        } else {
            return '<span data-html="true" id="mapError_' . $value . '" data-original-title="" class="label-tooltip" data-toggle="tooltip" title="" style="display:none;">
            <i class="material-icons ps-togglable-row"></i>
            </span>';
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
        $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
        if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
            if (!isset($_REQUEST['fromsalesforcenew'])) {
                $prefix = $this->getCookieFilterPrefix();
                $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
                foreach ($filters as $key => $value) {
                    if (strcmp($key, 'salesforceproductswk_salesforce_products_mappingFilter_a!map_error') == 0) {
                        $name = $value;
                        break;
                    }
                }
                if ($isMultiShopActive  && MULTI_SHOP == "T") {
                    $this->page_header_toolbar_btn['export_selected'] = array(
                        //'href' => '',
                        'desc' => $this->l('Selected Export'),
                        'imgclass' => 'export',
                        'class' => 'export-selected-multistore'
                    );
                }else{
                    $this->page_header_toolbar_btn['export_selected'] = array(
                        //'href' => '',
                        'desc' => $this->l('Selected Export'),
                        'imgclass' => 'export',
                        'class' => 'export-selected-product'
                    );
                }
                

                $name = !empty($name) ? $name : 'All';
                $this->page_header_toolbar_btn['export_all'] = array(
                    'desc' => $this->trans('Export ' . $name ),
                    'imgclass' => 'upload',
                    'class' => 'export-all-product'
                );
            }
            $this->page_header_toolbar_btn['from_salesforce'] = array(
                'href' => self::$currentIndex . '&add' . $this->table . '&token=' . $this->token . '&fromsalesforcenew=1',
                'desc' => $this->trans('Import SF Products'),
                'imgclass' => 'download',
            );
            $this->page_header_toolbar_btn['manualMap'] = array(
                'href' => self::$currentIndex . '&add' . $this->table . '&token=' . $this->token . '&manualMap=1',
                'desc' => $this->trans('Manual Mapping'),
                'imgclass' => 'plus',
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
        $objProductsMapping = new WkSalesForceProductsMapping();
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);

        // Sync product to salesforce
        if (Tools::getValue('tosalesforce') == 1) {
            $psProductInfo = $objProductsMapping->getProductsByFilterValue();

            $smartyVars['productList'] = $psProductInfo;
            $smartyVars['blockName'] = 'toSalesforce';
            Media::addJsDef(array('productListJSON' => json_encode($psProductInfo)));
        } elseif (Tools::getValue('manualMap') == 1) {
            // map salesforce and prestashop product
            $smartyVars['blockName'] = 'errorPage';

            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $psProductInfo = $objProductsMapping->getNonSyncedProducts();

                if ($psProductInfo) {
                    $sfProductInfo = $objProductsMapping->getSalesForceProductsWhoDidNotSynch();
                    if ($sfProductInfo['isProductFound']) {
                        $smartyVars['sfProductList'] = $sfProductInfo['products'];
                        $smartyVars['productList'] = $psProductInfo;
                        $smartyVars['blockName'] = 'manualMap';
                    } elseif ($sfProductInfo['isError']) {
                        $this->errors[] = $sfProductInfo['errorMsg'];
                    } else {
                        $this->errors[] = $this->trans('Either all salesforce product(s) are synchronized or no product(s) found.');
                    }
                } else {
                    $this->errors[] = $this->trans('Either all prestashop product(s) are synchronized or no product(s) found.');
                }
            }
        } elseif (Tools::getValue('fromsalesforce') == 1) {
            // sync product from salesforce
            $smartyVars['blockName'] = 'errorPage';

            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $sfProductInfo = $objProductsMapping->getSalesForceProductsWhoDidNotSynch();

                if ($sfProductInfo['isProductFound']) {
                    $smartyVars['blockName'] = 'fromSalesforce';
                    $smartyVars['sfProductList'] = $sfProductInfo['products'];
                } elseif ($sfProductInfo['isError']) {
                    $this->errors[] = $sfProductInfo['errorMsg'];
                } else {
                    $this->errors[] = $this->trans('Either all salesforce product(s) are synchronized or no product(s) found.');
                }
            }
        } elseif (Tools::getValue('fromsalesforcenew') == 1) {
            // sync product from salesforce

            $smartyVars['blockName'] = 'fromsalesforcenew';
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
     * @return void
     */
    public function ajaxProcessAddSalesForceProductsList()
    {
        $result = array(
            'msg' => array(),
            'isError' => '1'
        );
        $pageRefresh = 0;
        $configPrevRecords = Configuration::get('WK_SALESFORCE_PRODUCT_PREV_RECORD_URL');
        $configCurrentRecords = Configuration::get('WK_SALESFORCE_PRODUCT_CURRENT_RECORD_URL');
        $configNextPageUrl = Configuration::get('WK_SALESFORCE_PRODUCT_NEXT_RECORD_URL');

        $prevClicked = Tools::getValue('prevClicked');
        $nextClicked = Tools::getValue('nextClicked');
        $currentPage = Tools::getValue('currentPage');

        $pageUrl = '';
        if (isset($prevClicked) && $prevClicked) {
            $pageUrl = $configPrevRecords;
        } elseif ($nextClicked && $nextClicked) {
            $pageUrl = $configNextPageUrl;
        }

        if ($pageUrl == '') {
            if ($configCurrentRecords) {
                $pageUrl = $configCurrentRecords;
                //$pageRefresh = 1;
            } else {

                $pageUrl = '';
            }
        }

        $objProductsMapping = new WkSalesForceProductsMapping();
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);
        $sfProductInfo = $objProductsMapping->getSalesForceProductsWhoDidNotSynch(
            $pageUrl,
            $currentPage,
            $prevClicked,
            $pageRefresh
        );

        if (isset($sfProductInfo['isProductFound']) && $sfProductInfo['isProductFound']) {

            die(json_encode($sfProductInfo));
        } else {
            die(json_encode($result));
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
            _MODULE_DIR_ . 'salesforceconnector/views/js/admin_product.js'
        );
        $this->addJS('https://cdn.datatables.net/1.10.20/js/jquery.dataTables.js');
        $this->addCSS('https://cdn.datatables.net/1.10.20/css/jquery.dataTables.css');
    }

    /**
     * Function used to catch events triggers on click of buttons on view.
     *
     * @return void
     */
    public function postProcess()
    {
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);
        // update product information to salesforce
        if (
            Tools::getValue('customeUpdate')
            && Tools::getValue('idProductMap')
        ) {
            if ($idMapProduct = Tools::getValue('idProductMap')) {

                if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                    $objProductsMapping = new WkSalesForceProductsMapping();
                    $result = $objProductsMapping->createOrUpdateProductProcess(
                        0,
                        $idMapProduct,
                        true
                    );

                    if (count($result['errorMsg'])) {
                        $this->errors = $result['errorMsg'];
                    } elseif (!$result['isError']) {
                        Tools::redirectAdmin(
                            $this->context->link->getAdminLink(
                                'AdminSalesForceProducts'
                            ) . '&conf=4'
                        );
                    }
                } else {
                    $this->errors[] = $this->trans('Your salesforce Org is not Connected.');
                }
            }
        } elseif (Tools::isSubmit('submitManualMap')) {
            // map prestashop and salesforce product
            $psIdProduct = Tools::getValue('psIdProduct');
            $sfIdProduct = Tools::getValue('sfIdProduct');

            $productData = explode('_', $psIdProduct);
            $productId = $productData[0];
            $shopId = $productData[1];

            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $objProductsMapping = new WkSalesForceProductsMapping();
                $mappingInfo = $objProductsMapping->updatePsProductIdBySFId(
                    $productId,
                    $sfIdProduct,
                    $shopId
                );
                if (is_array($mappingInfo) && $mappingInfo['isError']) {
                    if (array_key_exists('errorMsg', $mappingInfo)) {
                        $this->errors[] = $mappingInfo['errorMsg'];
                    } else {
                        $this->errors[] = $this->trans('There is some technical issue in product mapping.');
                    }
                    $objProductsMapping->id_shop = Context::getContext()->shop->id;
                    $objProductsMapping->presta_product_id = $productId;
                    $objProductsMapping->salesforce_product_id = $sfIdProduct;
                    $objProductsMapping->map_error = $mappingInfo['errorMsg'];
                    $objProductsMapping->save();
                } else {
                    $objProductsMapping->id_shop = Context::getContext()->shop->id;
                    $objProductsMapping->presta_product_id = $productId;
                    $objProductsMapping->salesforce_product_id = $sfIdProduct;
                    $objProductsMapping->map_error = '';
                    if (is_array($sfIdProduct)) {
                        $objProductsMapping->map_error = $sfIdProduct[0];
                    }
                    if (is_array($mappingInfo['response'][$productId]['sfProductId'])) {
                        $objProductsMapping->map_error = $mappingInfo['response'][$productId]['sfProductId'][0];
                    }
                    $objProductsMapping->save();
                    Tools::redirectAdmin(
                        $this->context->link->getAdminLink('AdminSalesForceProducts') . '&conf=4'
                    );
                }
            } else {
                $this->errors[] = $this->trans('Your salesforce Org is not Connected.');
            }
        }

        parent::postProcess();
    }

    /**
     * Overridden function from AdminController to provide custom filter functionlity, custom code has been added in between default functions that only runs when the mapping status filter key is one of the filters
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
                                $sql_filter .= '(a.`salesforce_product_id` IS NOT NULL AND a.`salesforce_product_id` != "")';
                            } else if (strcmp($value, 'Unsynced') == 0) {
                                $sql_filter .= '(a.`salesforce_product_id` IS NULL OR a.`salesforce_product_id`="")';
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
    public function ajaxProcessDeleteMappingFromProduct()
    {
        $prestaProductId = Tools::getValue('prestaProductId');
        $objProductsMapping = new WkSalesForceProductsMapping();
        $productList = $objProductsMapping->deleteMappingFromTable($prestaProductId);
        die(json_encode('deleted'));
    }
    public function ajaxProcessGetProductByProductAndShopId()
    {
        $prestaProductId = Tools::getValue('prestaProductId');
        $objProductMapping = new WkSalesForceProductsMapping();
        // get product data who are not sync to salesforce


        if (!empty($prestaProductId)) {
            $productList = $objProductMapping->getProductDataByIdAndShop($prestaProductId);
        }
        $productList = json_encode($productList);
        die($productList);
    }
    /**
     * Function to get product details by id
     *
     * @return void
     */
    public function ajaxProcessGetProductDataByProductId()
    {
        $prestaProductId = Tools::getValue('prestaProductId');
        $prestaShopId = Tools::getValue('prestaShopId');

        $objProductMapping = new WkSalesForceProductsMapping();
        // get product data who are not sync to salesforce


        if ($prestaShopId  && MULTI_SHOP == "T") {
            $productList = $objProductMapping->getProductDataById($prestaProductId, $prestaShopId);
        } else {
            $productList = $objProductMapping->getProductDataById($prestaProductId, 1);
        }
        $productList = json_encode($productList);
        die($productList);
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessGetPrestashopProductDetails()
    {
        $prefix = $this->getCookieFilterPrefix();
        $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
        $objProductsMapping = new WkSalesForceProductsMapping();
        // get product data who are not sync to salesforce
        $productList = $objProductsMapping->getProductsByFilterValue($filters);
        die(json_encode($productList));
    }

    /**
     * Function to verify if Salesforce Corporate Currency exist on Prestashop or not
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
     * Sync prestashop products to salesforce
     * 
     * @return string
     */

    public function ajaxProcessExportBulkPrestashopProductToSalesforce()
    {
        $result = array('status' => 'Failed', 'total' => 0);
        $productListData = isset($_REQUEST['ProductListData']) ? $_REQUEST['ProductListData'] : null;

        $productList =  array($productListData);

        $objProductsMapping = new WkSalesForceProductsMapping();
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);

        if ($productList) {
            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $result = $objProductsMapping->createOrUpdateProductProcessBulk(
                    $productList
                );
                $result['total']  = !empty($result['total']) ? $result['total'] + 1 : 1;
            } else {
                $result['msg'][] = $this->trans('Your salesforce username or password or token is not valid.');
                $result['total'] = !empty($result['total']) ? $result['total'] + 1 : 1;
            }
        } else {
            $result['msg'][] = $this->trans('Product list not found.');
            $result['total']  = !empty($result['total']) ? $result['total'] + 1 : 1;
        }
        die(json_encode($result));
    }

    public function ajaxProcessAddPrestashopProductToSalesForceBulk()
    {
        $result = array('status' => 'Failed');
        $productList = Tools::getValue('productList');
        $objProductsMapping = new WkSalesForceProductsMapping();
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);
        if ($productList) {
            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $result = $objProductsMapping->createOrUpdateProductProcessBulk(
                    $productList
                );
            } else {
                $result['msg'][] = $this->trans('Your salesforce username or password or token is not valid.');
            }
        } else {
            $result['msg'][] = $this->trans('Product list not found.');
        }
        die(json_encode($result));
    }

    /**
     * Function for adding salesforce product to prestashop
     *
     * @return void
     */
    public function ajaxProcessAddSalesForceProductToPrestashop()
    {
        $result = array(
            'msg' => array(),
            'status' => 'Failed'
        );

        $sfIdProduct = Tools::getValue('sfIdProduct');
        $enabledMultiCurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        $objProductsMapping = new WkSalesForceProductsMapping();

        //get product price of standard price book

        $activePricebookId = WkSalesForceREST::getActivePriceBookValue();
        if (!$activePricebookId) {
            $result['msg'][] = $this->trans('First select pricebook from configuration.');
            die(json_encode($result));
        }

        // get standard pricebook entry
        $response = $objProductsMapping->getPriceBookEntryByProductIdAndPriceBookId(
            $sfIdProduct,
            $activePricebookId
        );

        if ($response['isError']) {
            $result['msg'][] = $response['errorMsg'];
        } elseif (!empty($response['records'])) {
            $productPrice = $response['records'][0]->UnitPrice;
            if ($enabledMultiCurrency) {
                $productCurrency = $response['records'][0]->CurrencyIsoCode;
                $productCurrencyId = Currency::getIdByIsoCode($productCurrency);
                $priceIncurrency = round(
                    Tools::convertPrice($productPrice, $productCurrencyId, 0),
                    2
                );
            } else {
                $priceIncurrency = $productPrice;
            }

            $productDetails = $objProductsMapping->getSalesforceProductDetailsById(
                $sfIdProduct
            );
            if ($productDetails) {

                //check if the product already exist
                //checkIfProductAllreadyMapped
                $mappedData = $objProductsMapping->getDataBySalesForceProductId(
                    $sfIdProduct
                );
                $prestaProductId = NULL;
                if (!empty($mappedData))
                    $prestaProductId = $mappedData['presta_product_id'];
                // create/Update product in prestashop
                $psProductId = $objProductsMapping->createPrestashopProductBySFProduct(
                    $productDetails,
                    $priceIncurrency,
                    $prestaProductId
                );

                if ($psProductId) {
                    if (is_array($productDetails) && array_key_exists('webkul_ess_ps_Prestashop_Shop_Id__c', $productDetails))
                        $objProductsMapping->id_shop = $productDetails['Prestashop_Shop_Id__c'];
                    else
                        $objProductsMapping->id_shop = (int) Configuration::get('PS_SHOP_DEFAULT');
                    $objProductsMapping->presta_product_id = $psProductId;
                    $objProductsMapping->salesforce_product_id = $sfIdProduct;
                    $objProductsMapping->map_error = '';
                    if (isset($prestaProductId) && $prestaProductId != null) {
                        $objProductsMapping->update();
                    } else {
                        $objProductsMapping->save();
                    }

                    //check product image on salesforce and create in ps
                    if (is_array($productDetails) && array_key_exists(
                        'webkul_ess_ps__Prestashop_Image_ID__c',
                        $productDetails
                    )) {
                        $objProductsMapping->createProductImage(
                            $psProductId,
                            $productDetails['webkul_ess_ps__Prestashop_Image_ID__c']
                        );
                    }

                    //update prestashop product id in salesforce
                    $objProductsMapping->updatePsProductIdBySFId(
                        $psProductId,
                        $sfIdProduct,
                        $objProductsMapping->id_shop
                    );

                    $result['status'] = 'Success';
                    $result['psProductId'] = $psProductId;
                    if (isset($prestaProductId) && $prestaProductId != null) {
                        $result['msg'][] = $this->trans('Product Updated successfully.');
                    } else {
                        $result['msg'][] = $this->trans('Product created successfully.');
                    }
                } else {
                    $result['msg'][] = $this->trans('Product not create in Prestashop. Please try again later.');
                }
            } else {
                $result['msg'][] = $this->trans('Product details not fetch from salesforce. Please try again later.');
            }
        } else {
            $result['msg'][] = $this->trans('Product price not found in selected pricebook. First enter price in selected pricebook.');
        }
        die(json_encode($result));
    }
}
