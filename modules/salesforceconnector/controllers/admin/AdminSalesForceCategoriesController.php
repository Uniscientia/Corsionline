<?php

/**
 * Prestashop Salesforce Connector
 * 
 * @category   Connector
 * @package    AdminSalesForceCategoriesController
 * @subpackage SalesForceConnector
 * @author     Webkul software private limited <support@webkul.com>
 * @copyright  2010 Webkul software, Inc. All rights reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @version    v3.2
 * @link       Technical Support:  Forum - https://webkul.uvdesk.com/
 **/
include_once(_PS_MODULE_DIR_ . 'salesforceconnector/classes/SalesForceClassInclude.php');
class AdminSalesForceCategoriesController extends ModuleAdminController
{
    /**
     * Undocumented function
     */
    public function __construct()
    {
        parent::__construct();
        $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
        $this->table = 'wk_salesforce_categories_mapping';
        $this->className = 'WkSalesForceCategoriesMapping';
        $this->bootstrap = true;
        $this->lang = false;
        $this->list_no_link = true;
        $this->context = Context::getContext();

        if ($isMultiShopActive  && MULTI_SHOP == "T") {
            $this->_join .= ' RIGHT JOIN `' . _DB_PREFIX_ . 'category_lang` AS pscatlang ON (pscatlang.`id_category` = a.`presta_cat_id` AND pscatlang.`id_shop` = a.`id_shop`)';
            $this->_join .= ' LEFT JOIN `' . _DB_PREFIX_ . 'shop` sh ON (sh.`id_shop` = pscatlang.`id_shop`)';
            $this->_join .= ' LEFT JOIN `' . _DB_PREFIX_ . 'category_shop`  ch ON (ch.`id_shop` = pscatlang.`id_shop` AND ch.`id_category` = pscatlang.`id_category`)';
            $this->_select .= 'pscatlang.`name` as `presta_c_name`, pscatlang.`id_shop` AS `id_shop`, `id` AS `mapId`, `presta_cat_id` AS `category_id`, pscatlang.`id_category` AS `presta_category_id`';
            $this->_select .= ', pscatlang.`id_shop` as `id_shop` , sh.`name` as `shop_name`';
            $this->_where .= ' AND pscatlang.`id_lang` = ' . (int) Configuration::get("PS_LANG_DEFAULT");
            $this->_where .=' AND pscatlang.`id_category` =ch.`id_category`';
            $this->fields_list = array(
                'presta_category_id' => array(
                    'title' => $this->trans('Category ID'),
                    'align' => 'center',
                    'search' => true,
                    'class' => 'fixed-width-xs',
                    'havingFilter' => true,

                ),
                'presta_c_name' => array(
                    'title' => $this->trans('Category Name'),
                    'align' => 'center',
                    'search' => true,
                    'havingFilter' => true,
                ),
                'id_shop' => array(
                    'title' => $this->trans('Shop ID'),
                    'align' => 'center',
                    'search' => true,
                    'havingFilter' => true,
                    'filter_key' => 'pscatlang!id_shop'
                ),
                'shop_name' => array(
                    'title' => $this->trans('Shop Name'),
                    'align' => 'center',
                    'search' => true,
                    'havingFilter' => true,
                    'filter_key' => 'sh!name'
                ),
                'salesforce_cat_id' => array(
                    'title' => $this->trans('SalesForce Category ID'),
                    'align' => 'center',
                    'search' => true,
                    'callback' => 'sfCategoryLink'
                ),
                'category_id' => array(
                    'title' => $this->trans('Mapping Status'),
                    'align' => 'center',
                    'search' => true,
                    'callback' => 'viewMappingError',
                    'type' => 'select',
                    'list' => array('Synced' => "Synced", 'Unsynced' => "Unsynced", 'Error' => "Error"),
                    'filter_key' => 'a!map_error',
                ),
            );
        } else {
            $this->_join = 'RIGHT JOIN `' . _DB_PREFIX_ . 'category` AS pscat ON (pscat.`id_category` = a.`presta_cat_id`)';
            $this->_join .= 'JOIN `' . _DB_PREFIX_ . 'category_lang` AS pscatlang ON (pscatlang.`id_category` = pscat.`id_category`) AND pscatlang.`id_lang` = ' . (int) Configuration::get('PS_LANG_DEFAULT');
            $this->_select = 'pscatlang.`name` AS `presta_c_name`, a.`id` AS `id_temp`, pscat.`id_category` AS `category_id`, pscat.`id_category` AS `presta_category_id`, a.`presta_cat_id` AS `categoryId`';
            $this->_join .= ' LEFT JOIN `' . _DB_PREFIX_ . 'category_shop`  ch ON (ch.`id_shop` = pscatlang.`id_shop` AND ch.`id_category` = pscatlang.`id_category` AND ch.`id_shop` = 1)';
            $this->identifier = 'id';
            $this->_orderBy = 'category_id';
            $this->_orderWay = 'DESC';
            $this->_where = ' AND pscatlang.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . ' AND pscat.`id_shop_default` = ' . (int) Configuration::get('PS_SHOP_DEFAULT');
            $this->_where .=' AND pscatlang.`id_category` =ch.`id_category`';
            $this->fields_list = array(
                'presta_category_id' => array(
                    'title' => $this->trans('Prestashop Category ID'),
                    'align' => 'center',
                    'search' => true,
                    'class' => 'fixed-width-xs',
                    'havingFilter' => true,
                ),
                'presta_c_name' => array(
                    'title' => $this->trans('Prestashop Category Name'),
                    'align' => 'center',
                    'search' => true,
                    'havingFilter' => true,
                ),
                'salesforce_cat_id' => array(
                    'title' => $this->trans('SalesForce Category ID'),
                    'align' => 'center',
                    'search' => true,
                    'callback' => 'sfCategoryLink'
                ),
                'category_id' => array(
                    'title' => $this->trans('Mapping Status'),
                    'align' => 'center',
                    'search' => true,
                    'callback' => 'viewMappingError',
                    'type' => 'select',
                    'list' => array('Synced' => "Synced", 'Unsynced' => "Unsynced", 'Error' => "Error"),
                    'filter_key' => 'a!map_error',
                ),
            );
        }

        $this->identifier = 'id';
        $this->_orderBy = 'category_id';
        $this->_orderWay = 'DESC';

        if (!Tools::getValue('id')) {
            $this->addRowAction('export');
            $this->addRowAction('deletebutton');
            $this->bulk_actions = array(
                'delete' => array(
                    'text' => $this->trans('Delete selected'),
                    'icon' => 'icon-trash',
                    'confirm' => $this->trans('Delete Selected Item Mapping?'),
                )
            );
        }
        $index = count($this->_conf) + 1;
        $this->_conf[$index] = $this->trans('Category updated on salesforce succesfully.');
    }

    /**
     * Undocumented function
     *
     * @param [type] $token token
     * @param [type] $id    id
     * 
     * @return void
     */
    public function displayDeletebuttonLink($token = null, $id)
    {
        return '<a class="Pointer deleteCategoryMapping" style="cursor:pointer;">Delete</a>';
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
    public function ajaxProcessDeleteMappingFromCategory()
    {
        try {
            $prestaCategoryId = Tools::getValue('prestaCategoryId');
            $objCategoryMapping = new WkSalesForceCategoriesMapping();
            $mapError = $objCategoryMapping->deleteMappingFromCategory(
                $prestaCategoryId
            );
            die(json_encode('deleted'));
        } catch (Exception $e) {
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
        return '<span class="btn btn-default categoryExportIndividual"><span style="display:none;" class="wkToken">' . $token . '</span>Export</span>';
    }

    /**
     * Function to display Linked Salesforce Category Id.
     *
     * @param [type] $value salesforce id value
     * @param [type] $row   complete row data
     * 
     * @return void
     */
    public function sfCategoryLink($value, $row)
    {
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);
        $environment = $sfTokenData->environment;
        if (is_object($sfTokenData) && property_exists($sfTokenData, 'instance_url')) {
            $link = $sfTokenData->instance_url . '/' . $value;
        } else  if ($environment == 'sandbox') {
            $link = 'http://test.salesforce.com/' . $value;
        } else {
            $link = 'http://login.salesforce.com/' . $value;
        }
        return '<a href="' . $link . '" target="_blank">' . $value . '</a>';
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function viewMappingError($value, $row)
    {
        $objCategoryMapping = new WkSalesForceCategoriesMapping();
        $mapError = $objCategoryMapping->getDataByPsCatId($value);

        //get map_error
        if (is_array($mapError) && isset($mapError['map_error']) && $mapError['map_error']) {
            return '<span data-html="true" data-original-title="{l s=\'Select WSDL file\' mod=\'salesforceconnector\'}" class="label-tooltip" id="mapError_' . $value . '"  style="color:red;" data-toggle="tooltip" title="' . $mapError['map_error'] . '">
            <i class="material-icons ps-togglable-row grid-toggler-icon-not-valid">clear</i>
            </span>';
        } elseif (isset($mapError['map_error']) && !$mapError['map_error']) {

            return '<span data-html="true" data-original-title="Successfully Synchronized" class="label-tooltip" data-toggle="tooltip" style="color:green;" id="mapError_' . $value . '" title="">
            <i class="material-icons ps-togglable-row grid-toggler-icon-valid">check</i>
            </span>';
        } else {
            return '<span data-html="true" data-original-title="Successfully Synchronized" class="label-tooltip" data-toggle="tooltip" id="mapError_' . $value . '" title="" style="display:none;">
            <i class="material-icons ps-togglable-row "></i>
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
        if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
            $prefix = $this->getCookieFilterPrefix();
            $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
            foreach ($filters as $key => $value) {
                if (strcmp($key, 'salesforcecategorieswk_salesforce_categories_mappingFilter_a!map_error') == 0) {
                    $name = $value;
                    break;
                }
            }
            $name = !empty($name) ? $name : 'All';
            $this->page_header_toolbar_btn['export_all'] = array(
                //'href' => '',
                'desc' => $this->trans('Export ' . $name . ' Category'),
                'imgclass' => 'upload',
                'class' => 'export-all-category'
            );
            $this->page_header_toolbar_btn['export_selected'] = array(
                'desc' => $this->trans('Export Selected Category'),
                'imgclass' => 'export',
                'class' => 'export-selected-category'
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
            $objCategoriesMapping = new WkSalesForceCategoriesMapping();
            $smartyVars['categoryInfo'] = $objCategoriesMapping->getCategoriesByFilterValue();
        }

        $this->fields_form = array(
            'submit' => array(
                'title' => $this->trans('Save'),
            ),
        );

        $this->context->smarty->assign($smartyVars);
        return parent::renderForm();
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function postProcess()
    {
        if (Tools::getValue('categoryUpdate') && Tools::getValue('categoryMappedId')) {
            $id = Tools::getValue('categoryMappedId');
            $idLang = Configuration::get('PS_LANG_DEFAULT');
            $includedShop = array();
            $objCategoriesMapping = new WkSalesForceCategoriesMapping($id);
            $psIdCategory = $objCategoriesMapping->presta_cat_id;

            $objCategory = new Category($psIdCategory, $idLang);

            // check is category details avaible
            if (isset($objCategory->name)) {
                $categoryInfo = $objCategoriesMapping->createOrUpdateCategory(
                    $psIdCategory,
                    $idLang,
                    $id
                );

                if (is_array($categoryInfo)) {
                    if (array_key_exists('errorMsg', $categoryInfo)) {
                        $this->errors[] = $categoryInfo['errorMsg'];
                    } else {
                        $this->errors[] = $this->trans('Category do not update due to some technical error.');
                    }
                } else {

                    Tools::redirectAdmin(
                        $this->context->link->getAdminLink(
                            'AdminSalesForceCategories'
                        ) . '&conf=' . (count($this->_conf))
                    );
                }
            } else {
                $this->errors[] = $this->trans('Category details not found.');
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
                                $sql_filter .= ' AND (a.`salesforce_cat_id` IS NOT NULL AND a.`salesforce_cat_id` != "")';
                            } else if (strcmp($value, 'Unsynced') == 0) {
                                $sql_filter .= ' AND (a.`salesforce_cat_id` IS NULL OR a.`salesforce_cat_id` = "")';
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
        $this->addJS(_MODULE_DIR_ . 'salesforceconnector/views/js/admin_category.js');
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function ajaxProcessGetPrestashopCategoriesDetails()
    {
        $prefix = $this->getCookieFilterPrefix();
        $filters = $this->context->cookie->getFamily($prefix . $this->list_id . 'Filter_');
        $objCategoriesMapping = new WkSalesForceCategoriesMapping();
        $categoryList = $objCategoriesMapping->getCategoriesByFilterValue($filters);
        die(json_encode($categoryList));
    }

    /**
     * Function for Syncing all unsynced categories in one go.
     *
     * @return void
     */

    public function ajaxProcessExportBulkPrestashopCategoryToSalesForce()
    {
        // $result = array('status' => 'Failed');
        $result = array(
            'status' => 'Failed',
            'total' => 0,
        );
        $categoryListData = isset($_REQUEST['categoryListData']) ? $_REQUEST['categoryListData'] : null;
        $categoryList = array($categoryListData);
        // $categoryList = Tools::getValue('categoryList');

        if ($categoryList) {

            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);
            if (isset($sfTokenData->access_token)) {
                //create or update category Bulk API
                $objCategoriesMapping = new WkSalesForceCategoriesMapping();
                $result = $objCategoriesMapping->createOrUpdateCategoryBulk(
                    $categoryList
                );
                $result['total']  += 1;
            }
        } else {
            $result['msg'][] = $this->trans('Category list not found.');
            $result['total']  += 1;
        }
        die(json_encode($result));
    }

    public function ajaxProcessAddPrestashopCategoryToSalesForceBulk()
    {
        $result = array('status' => 'Failed');
        $categoryList = Tools::getValue('categoryList');
        if ($categoryList) {

            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenData = json_decode($sfTokenData);
            if (isset($sfTokenData->access_token)) {
                //create or update category Bulk API
                $objCategoriesMapping = new WkSalesForceCategoriesMapping();
                $result = $objCategoriesMapping->createOrUpdateCategoryBulk(
                    $categoryList
                );
            }
        } else {
            $result['msg'][] = $this->trans('Category list not found.');
        }
        die(json_encode($result));
    }

    /**
     * Function to get category details by id
     *
     * @return void
     */
    public function ajaxProcessGetCategoryDataByCategoryId()
    {
        $prestaCategoryId = Tools::getValue('prestaCategoryId');
        $prestaCategoryShopId = Tools::getValue('prestaCategoryShopId');
      
        $objCategoriesMapping = new WkSalesForceCategoriesMapping();
        // get category data who are not sync to salesforce
        if (MULTI_SHOP == 'T')
            $categoryList = $objCategoriesMapping->getCategoryDataById($prestaCategoryId, $prestaCategoryShopId);
        else
            $categoryList = $objCategoriesMapping->getCategoryDataById($prestaCategoryId);
        $categoryList = json_encode($categoryList);
        // echo'categoryList = ';print_r($categoryList);die;
        die($categoryList);
    }
}
