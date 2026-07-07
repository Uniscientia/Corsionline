<?php
// define('MULTI_SHOP', 'T');
/**
 * 2010-2022 Webkul.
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
 *  @copyright 2010-2022 Webkul IN
 *  @license   https://store.webkul.com/license.html
 */

class WkSalesForceProductsMapping extends ObjectModel
{
    public $id;
    public $presta_product_id;
    public $salesforce_product_id;
    // public $date_add;
    public $date_upd;
    public $id_shop;

    public static $definition = array(
        'table' => 'wk_salesforce_products_mapping',
        'primary' => 'id',
        'fields' => array(
            'id_shop' => array('type' => self::TYPE_INT),
            'presta_product_id' => array('type' => self::TYPE_INT),
            'salesforce_product_id' => array('type' => self::TYPE_STRING),
            'map_error' => array('type' => self::TYPE_STRING),
            'date_upd' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat', 'required' => false),
        ),
    );

    /**
     * Undocumented function
     *
     * @param [type] $prestaProductId prestashop product id
     *
     * @return void
     */
    public function deleteMappingFromTable($prestaProductId)
    {
        $result = Db::getInstance()->getValue(
            'DELETE FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping`
            WHERE `presta_product_id` = ' . $prestaProductId
        );
    }
    public function getProductMappedId($psProductId, $shop_id, $where = 'presta_product_id')
    {
        if ($psProductId) {
            if ($where == 'presta_product_id') {
                if (isset($shop_id) && !empty($shop_id)) {
                    $query = 'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` WHERE `presta_product_id` = ' . (int) $psProductId . ' AND `id_shop` = ' . (int) $shop_id;
                } else {
                    $query = 'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` WHERE `presta_product_id` = ' . (int) $psProductId;
                }
            } else {
                $query = 'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` WHERE `id` = ' . (int) $psProductId;
            }
            $res = DB::getInstance()->executeS($query);
            return $res;
        }
        return false;
    }
    /**
     * Undocumented function
     *
     * @param [type] $psProductId prestashop product id
     * @param string $where       additional where condition to identify if its map id or
     *                            prestashop product id that is passed in the function.
     *
     * @return void
     */
    public function getMapByPSProductId($psProductId, $proRow = [], $where = 'presta_product_id')
    {

        if ($psProductId) {
            if ($where == 'presta_product_id') {
                if (isset($proRow['id_shop']) && !empty($proRow['id_shop'])) {
                    $query = 'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` WHERE `presta_product_id` = ' . (int) $psProductId . ' AND `id_shop` = ' . (int) $proRow['id_shop'];
                } else {
                    $query = 'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` WHERE `presta_product_id` = ' . (int) $psProductId;
                }
            } else {
                $query = 'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` WHERE `id` = ' . (int) $psProductId;
            }
            $res = DB::getInstance()->executeS($query);
            return $res;
        }
        return false;
    }

    /**
     * Fetch Prestashop product if it exists on the basis of its Salesforce ID
     *
     * @param [type] $sfProductId Salesforce product id
     *
     * @return Array/Boolean
     */
    public function getDataBySalesForceProductId($sfProductId)
    {
        if ($sfProductId) {
            return DB::getInstance()->getRow(
                'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping`
                WHERE `salesforce_product_id` = \'' . pSQL($sfProductId) . '\''
            );
        }

        return false;
    }

    public function getCategoriesByProductList($productList)
    {
        return Db::getInstance()->executeS(
            'SELECT * FROM `' . _DB_PREFIX_ . 'category_product` cp
            JOIN `' . _DB_PREFIX_ . 'wk_salesforce_categories_mapping` sfcm
            ON (sfcm.`presta_cat_id` = cp.`id_category`)
            JOIN `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` sfpm
            ON (sfpm.`presta_product_id` = cp.`id_product`)
            WHERE cp.`id_product` IN (\'' . $productList . '\')'
        );
    }

    /**
     * Undocumented function
     *
     * @param [type] $prestaProductId prestashop product id
     *
     * @return void
     */
    public function getProductDataByIdAndShop($prestaProductId)
    {
        $length = count($prestaProductId);
        $idLang = Configuration::get('PS_LANG_DEFAULT');
        $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
        if ($idLang) {
            $query = 'SELECT psp.*,
            pspl.`id_product`,psp.`active` AS `active`,psp.`ean13` AS `ean13`,psp.`reference` AS `reference`,psp.`weight` AS `weight`,psp.`is_virtual` AS `is_virtual`,psp.`cache_is_pack` AS `cache_is_pack`,psp.`width` AS `width`,psp.`depth` AS `depth`, psp.`height` AS `height`, psp.`upc` AS `upc`,pspl.`description` AS `description`,pspl.`link_rewrite` AS `link_rewrite`,pspl.`name` AS `name`,pspl.`id_shop` AS `id_shop`,psh.`name` AS `shopname`
            FROM `' . _DB_PREFIX_ . 'product` AS psp

            JOIN `' . _DB_PREFIX_ . 'product_lang` AS pspl ON (pspl.`id_lang` = ' . $idLang . '  AND psp.`id_product` = pspl.`id_product`)
            LEFT JOIN `' . _DB_PREFIX_ . 'shop`  AS psh ON pspl.`id_shop`=psh.`id_shop` ';

            if ($isMultiShopActive && MULTI_SHOP == "T" && isset($prestaProductId) && is_array($prestaProductId)) {

                $query .= 'WHERE';
                $arr = array();
                $length = count($prestaProductId);

                for ($i = 0; $i < $length; $i++) {
                    $arr[$i] = ' (psp.`id_product` = ' . $prestaProductId[$i][0] . ' AND  pspl.`id_shop` = ' . $prestaProductId[$i][1] . ')';
                }

                $query .= implode(" OR ", $arr);
            }
            $query .= ' ORDER BY pspl.`id_product` ASC';
            $res = Db::getInstance()->executeS($query);

            return $res;
        }
    }
    /**
     * Undocumented function
     *
     * @param [type] $prestaProductId prestashop product id
     *
     * @return void
     */
    public function getProductDataById($prestaProductId, $prestaShopId)
    {
        $idLang = Configuration::get('PS_LANG_DEFAULT');
        $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
        if ($idLang) {
            $query = 'SELECT psp.*,
            pspl.`id_product`,psp.`active` AS `active`,psp.`ean13` AS `ean13`,psp.`reference` AS `reference`,psp.`weight` AS `weight`,psp.`is_virtual` AS `is_virtual`,psp.`cache_is_pack` AS `cache_is_pack`,psp.`width` AS `width`,psp.`depth` AS `depth`, psp.`height` AS `height`, psp.`upc` AS `upc`,pspl.`description` AS `description`,pspl.`link_rewrite` AS `link_rewrite`,pspl.`name` AS `name`,pspl.`id_shop` AS `id_shop`,psh.`name` AS `shopname`
            FROM `' . _DB_PREFIX_ . 'product` AS psp

            JOIN `' . _DB_PREFIX_ . 'product_lang` AS pspl ON (pspl.`id_lang` = ' . $idLang . '  AND psp.`id_product` = pspl.`id_product`)
            LEFT JOIN `' . _DB_PREFIX_ . 'shop`  AS psh ON pspl.`id_shop`=psh.`id_shop` ';

            if ($isMultiShopActive && MULTI_SHOP == "T" && isset($prestaShopId) && is_array($prestaShopId)) {

                $query .= 'WHERE';
                $arr = array();
                $length = count($prestaShopId);

                for ($i = 0; $i < $length; $i++) {
                    $arr[$i] = ' (psp.`id_product` = ' . $prestaProductId[$i] . ' AND  pspl.`id_shop` = ' . $prestaShopId[$i] . ')';
                }

                $query .= implode(" OR ", $arr);
            } else {

                if (isset($prestaProductId) && is_array($prestaProductId)) {

                    $query .= 'WHERE psp.`id_product` IN( ' . implode(',', $prestaProductId) . ')';
                } else {
                    $query .= 'WHERE psp.`id_product` = ' . $prestaProductId;
                }
                if (isset($prestaShopId) && $prestaShopId != 0) {
                    $query .= ' AND pspl.`id_shop` = ' . $prestaShopId;
                }
            }

            $query .= ' ORDER BY pspl.`id_product` ASC';
            $res = Db::getInstance()->executeS($query);
            return $res;
        }
    }

    /**
     * Function to get All Unsynced Products
     *
     * @return void
     */
    public function getProductsByFilterValue($filters = array())
    {
        $idLang = Configuration::get('PS_LANG_DEFAULT');
        if ($idLang) {
            $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
            if ($isMultiShopActive && MULTI_SHOP == "T") {
                $query = 'SELECT DISTINCT
                psp.*,
                pspl.*,
                psp.`ean13` AS `ean13`,
                psp.`reference` AS `reference`,
                psp.`weight` AS `weight`,
                psp.`is_virtual` AS `is_virtual`,
                psp.`cache_is_pack` AS `cache_is_pack`,
                psp.`width` AS `width`,
                psp.`depth` AS `depth`,
                psp.`height` AS `height`,
                psp.`upc` AS `upc`,
                pspl.`description` AS `description`,
                pspl.`link_rewrite` AS `link_rewrite`,
                pspl.`name` AS `name`,
                pspl.`id_shop` AS `id_shop`,
                psh.`name` AS `shopname` FROM `' . _DB_PREFIX_ . 'product` AS psp
                JOIN `' . _DB_PREFIX_ . 'product_shop` AS pssh ON ( psp.`id_product` = pssh.`id_product`)
                LEFT JOIN `' . _DB_PREFIX_ . 'product_lang` AS pspl ON (psp.`id_product` = pspl.`id_product` AND pspl.`id_lang` = ' . $idLang . '  AND pspl.`id_shop`= pssh.`id_shop`)
                LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` AS sfpm ON (sfpm.`presta_product_id`=pspl.`id_product` AND sfpm.`id_shop` = pspl.`id_shop`)
                LEFT JOIN `' . _DB_PREFIX_ . 'shop` AS psh ON pspl.`id_shop`=psh.`id_shop` WHERE 1';
            } else {
                $query = 'SELECT
                psp.*,
                pspl.*,
                psp.`ean13` AS `ean13`,
                psp.`reference` AS `reference`,
                psp.`weight` AS `weight`,
                psp.`is_virtual` AS `is_virtual`,
                psp.`cache_is_pack` AS `cache_is_pack`,
                psp.`width` AS `width`,
                psp.`depth` AS `depth`,
                psp.`height` AS `height`,
                psp.`upc` AS `upc`,
                pspl.`description` AS `description`,
                pspl.`link_rewrite` AS `link_rewrite`,
                pspl.`name` AS `name`,
                pspl.`id_shop` AS `id_shop`,
                psh.`name` AS `shopname` FROM `' . _DB_PREFIX_ . 'product` AS psp
                JOIN `' . _DB_PREFIX_ . 'product_shop` AS pssh ON ( psp.`id_product` = pssh.`id_product` AND pssh.`id_shop` = 1)
                LEFT JOIN `' . _DB_PREFIX_ . 'product_lang` AS pspl ON (psp.`id_product` = pspl.`id_product` AND pspl.`id_lang` = ' . $idLang . '  AND pspl.`id_shop`=pssh.`id_shop`)
                LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` AS sfpm ON sfpm.`presta_product_id`=pspl.`id_product`
                LEFT JOIN `' . _DB_PREFIX_ . 'shop` AS psh ON pspl.`id_shop`=psh.`id_shop` WHERE pspl.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT');
            }
            foreach ($filters as $key => $value) {
                if (strcmp($key, 'salesforceproductswk_salesforce_products_mappingFilter_a!map_error') == 0) {
                    if (strcmp($value, 'Unsynced') == 0) {
                        $query .= ' AND sfpm.`salesforce_product_id` IS NULL OR sfpm.`salesforce_product_id` = ""';
                    }

                    if (strcmp($value, 'Synced') == 0) {
                        $query .= ' AND sfpm.`salesforce_product_id` IS NOT NULL AND sfpm.`salesforce_product_id` != ""';
                    }

                    if (strcmp($value, 'Error') == 0) {
                        $query .= ' AND sfpm.`map_error` IS NOT NULL AND sfpm.`map_error` != ""';
                    }

                }
            }
            $query .= ' ORDER BY pspl.`id_product` ASC';

            return Db::getInstance()->executeS($query);
        }
        return false;
    }

    /**
     * Function to get All Unsynced Products
     *
     * @return void
     */
    public function getNonSyncedProducts()
    {
        $idLang = Configuration::get('PS_LANG_DEFAULT');
        if ($idLang) {
            $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
            if ($isMultiShopActive && MULTI_SHOP == "T") {
                $query = 'SELECT psp.*,pspl.*,pspl.`id_product`,psp.`ean13` AS `ean13`,psp.`reference` AS `reference`,psp.`weight` AS `weight`,psp.`is_virtual` AS `is_virtual`,psp.`cache_is_pack` AS `cache_is_pack`,psp.`width` AS `width`,psp.`depth` AS `depth`, psp.`height` AS `height`, psp.`upc` AS `upc`,pspl.`description` AS `description`,pspl.`link_rewrite` AS `link_rewrite`,pspl.`name` AS `name`,pspl.`id_shop` AS `id_shop`,psh.`name` AS `shopname`
                FROM `ps_product` AS psp
                JOIN `ps_product_shop` AS pssh ON ( psp.`id_product` = pssh.`id_product`)
                LEFT JOIN `ps_product_lang` AS pspl ON (psp.`id_product` = pspl.`id_product` AND pspl.`id_lang` = 1 AND pspl.`id_shop`=pssh.`id_shop`)
                LEFT JOIN `ps_shop` AS psh ON pspl.`id_shop`=psh.`id_shop`
                LEFT JOIN `ps_wk_salesforce_products_mapping` AS sfpm ON sfpm.`presta_product_id`=pspl.`id_product` AND sfpm.`id_shop`=pspl.`id_shop` WHERE sfpm.presta_product_id IS NULL ORDER BY `pspl`.`id_product` ASC
                ';
            } else {
                $query = 'SELECT psp.*,pspl.*,pspl.`id_product`,psp.`ean13` AS `ean13`,psp.`reference` AS `reference`,psp.`weight` AS `weight`,psp.`is_virtual` AS `is_virtual`,psp.`cache_is_pack` AS `cache_is_pack`,psp.`width` AS `width`,psp.`depth` AS `depth`, psp.`height` AS `height`, psp.`upc` AS `upc`,pspl.`description` AS `description`,pspl.`link_rewrite` AS `link_rewrite`,pspl.`name` AS `name`,pspl.`id_shop` AS `id_shop`,psh.`name` AS `shopname`
                FROM `' . _DB_PREFIX_ . 'product` AS psp
                JOIN `' . _DB_PREFIX_ . 'product_shop` AS pssh ON ( psp.`id_product` = pssh.`id_product`)
                LEFT JOIN `' . _DB_PREFIX_ . 'product_lang` AS pspl ON (psp.`id_product` = pspl.`id_product` AND pspl.`id_lang` = ' . $idLang . '  AND pspl.`id_shop`=pssh.`id_shop`) LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` AS sfpm ON sfpm.`presta_product_id`=pspl.`id_product` LEFT JOIN `' . _DB_PREFIX_ . 'shop` AS psh ON pspl.`id_shop`=psh.`id_shop` WHERE pspl.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . ' AND sfpm.presta_product_id IS NULL ORDER BY pspl.`name` ASC';
            }
            return Db::getInstance()->executeS($query);
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $productMappingData
     *
     * @return void
     */
    public function insertProductData($productMappingData)
    {

        $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
        if ($isMultiShopActive && MULTI_SHOP == "T") {
            $isExist = Db::getInstance()->getRow(
                'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping`
                WHERE `presta_product_id` = ' . $productMappingData["presta_product_id"] . ' AND `id_shop` = ' . $productMappingData["id_shop"]
            );
        } else {
            $isExist = Db::getInstance()->getRow(
                'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping`
                WHERE `presta_product_id` = "' . $productMappingData["presta_product_id"] . '"'
            );
        }
        if (isset($isExist) && $isExist) {

            Db::getInstance()->update(
                'wk_salesforce_products_mapping',
                $productMappingData,
                '`presta_product_id` = ' . (int) $isExist['presta_product_id'] . ' AND `id_shop` = ' . $productMappingData["id_shop"]
            );
        } else {
            Db::getInstance()->insert(
                'wk_salesforce_products_mapping',
                $productMappingData
            );
        }
    }

    /**
     * Function to get salesforce products that are not yet synchronized.
     *
     * @return void
     */
    public function getSalesForceProductsWhoDidNotSynch($nextRecordsUrl = '', $currentPage = '', $prevClicked = '', $pageRefresh = 0)
    {
        $result = array(
            'isError' => 0,
            'isProductFound' => 0,
        );

        try {

            $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
            if ($isMultiShopActive && MULTI_SHOP == "T") {
                $query = 'SELECT Id,Name FROM Product2 WHERE webkul_ess_ps__Prestashop_Product2_ID__c = null ORDER BY Name';
            } else {
                $query = 'SELECT Id,Name FROM Product2 WHERE webkul_ess_ps__Prestashop_Product_ID__c = null ORDER BY Name';
            }

            if (isset($prevClicked) && $prevClicked) {
                $configPrevRecords = Configuration::get(
                    'WK_SALESFORCE_PRODUCT_PREV_RECORD_URL'
                );

                if ($configPrevRecords) {
                    $response = WkSalesForceREST::getSObject($query, $configPrevRecords);
                } else {
                    $response = WkSalesForceREST::getSObject($query);
                }
            } elseif (isset($nextRecordsUrl) && $nextRecordsUrl != '') {
                $response = WkSalesForceREST::getSObject($query, $nextRecordsUrl);
                if (isset($response) && !$response) {
                    Configuration::updateGlobalValue(
                        'WK_SALESFORCE_PRODUCT_PREV_RECORD_URL',
                        ''
                    );
                    Configuration::updateGlobalValue(
                        'WK_SALESFORCE_PRODUCT_CURRENT_RECORD_URL',
                        ''
                    );
                    Configuration::updateGlobalValue(
                        'WK_SALESFORCE_PRODUCT_NEXT_RECORD_URL',
                        ''
                    );
                }
            } else {
                $response = WkSalesForceREST::getSObject($query);
            }
            if (isset($response) && $response != "") {
                if (isset($response['records'])) {

                    $result['products'] = json_decode(
                        json_encode($response['records']),
                        true
                    );
                    $result['nextRecordsUrl'] = json_decode(
                        json_encode($response['nextRecordsUrl']),
                        true
                    );

                    if (isset($prevClicked) && $prevClicked && isset($response['nextRecordsUrl']) && $response['nextRecordsUrl']) {

                        $prev = Configuration::get(
                            'WK_SALESFORCE_PRODUCT_PREV_RECORD_URL'
                        );
                        Configuration::updateGlobalValue(
                            'WK_SALESFORCE_PRODUCT_CURRENT_RECORD_URL',
                            $prev
                        );

                        $nextUrl = explode('-', $nextRecordsUrl);
                        if ($nextUrl[1] >= 2000) {
                            $nextUrl[1] = $nextUrl[1] - 2000;
                        }
                        if ($nextUrl[1] == 0) {
                            Configuration::updateGlobalValue(
                                'WK_SALESFORCE_PRODUCT_PREV_RECORD_URL',
                                null
                            );
                        } else {
                            Configuration::updateGlobalValue(
                                'WK_SALESFORCE_PRODUCT_PREV_RECORD_URL',
                                $nextUrl[0] . '-' . $nextUrl[1]
                            );
                        }

                        Configuration::updateGlobalValue(
                            'WK_SALESFORCE_PRODUCT_NEXT_RECORD_URL',
                            $response['nextRecordsUrl']
                        );
                    } elseif ($currentPage) {
                        Configuration::updateGlobalValue(
                            'WK_SALESFORCE_PRODUCT_NEXT_RECORD_URL',
                            $response['nextRecordsUrl']
                        );
                    } elseif (isset($response['nextRecordsUrl']) && $response['nextRecordsUrl']) {

                        $currentValue = Configuration::get(
                            'WK_SALESFORCE_PRODUCT_CURRENT_RECORD_URL'
                        );

                        Configuration::updateGlobalValue(
                            'WK_SALESFORCE_PRODUCT_PREV_RECORD_URL',
                            $currentValue
                        );

                        $nextValue = Configuration::get(
                            'WK_SALESFORCE_PRODUCT_NEXT_RECORD_URL'
                        );
                        Configuration::updateGlobalValue(
                            'WK_SALESFORCE_PRODUCT_CURRENT_RECORD_URL',
                            $nextValue
                        );

                        Configuration::updateGlobalValue(
                            'WK_SALESFORCE_PRODUCT_NEXT_RECORD_URL',
                            $response['nextRecordsUrl']
                        );
                    }
                } else {

                    $result['products'] = json_decode(
                        json_encode($response),
                        true
                    );
                    if (!$currentPage) {

                        $currentValue = Configuration::get('WK_SALESFORCE_PRODUCT_CURRENT_RECORD_URL');

                        if (!$currentValue) {
                            Configuration::updateGlobalValue('WK_SALESFORCE_PRODUCT_PREV_RECORD_URL', '');
                        } else {
                            Configuration::updateGlobalValue('WK_SALESFORCE_PRODUCT_PREV_RECORD_URL', $currentValue);
                        }

                        $nextValue = Configuration::get('WK_SALESFORCE_PRODUCT_NEXT_RECORD_URL');
                        Configuration::updateGlobalValue('WK_SALESFORCE_PRODUCT_CURRENT_RECORD_URL', $nextValue);
                        Configuration::updateGlobalValue('WK_SALESFORCE_PRODUCT_NEXT_RECORD_URL', '');
                    }
                }
                $result['isProductFound'] = 1;
                $result['isError'] = 0;
            }
        } catch (Exception $e) {

            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
        }
        return $result;
    }

    /**
     * Function used for updating prestashop product id in salesforce product.
     *
     * @param string $psIdProduct prestashop product id
     * @param string $sfIdProduct salesforce product id
     *
     * @return void
     */
    public function updatePsProductIdBySFId($psIdProduct, $sfIdProduct, $shopId = 1)
    {

        $result = array('isError' => 0);
        try {
            $sObject = new stdclass();

            if (MULTI_SHOP == "T") {
                $sObject->webkul_ess_ps__Prestashop_Product2_ID__c = $psIdProduct;
                $sObject->webkul_ess_ps__Prestashop_Shop_Id__c = $shopId;
            } else {
                $sObject->webkul_ess_ps__Prestashop_Product_ID__c = $psIdProduct;
            }
            $query = "SELECT Id FROM Product2 WHERE Id='" . $sfIdProduct . "'";

            $productDetails = WkSalesForceREST::getSObject($query);

            if (isset($productDetails[0]) && isset($productDetails[0]->Id)) {
                $productId = $productDetails[0]->Id;
            }

            if (isset($productDetails) && !$productDetails) {
                $productDetails = WkSalesForceREST::insertSObject('Product2', json_encode($sObject));
                if (is_array($productDetails)) {
                    $logmsg = ' ERROR ' . $productDetails[0];
                } else {
                    $productId = $productDetails;
                    $logmsg = ' INFO Product Exported Presta ID: ' . $psIdProduct . ' Salesforce ID: ' . $productId;
                }
                WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
            } else {
                $productId = WkSalesForceREST::updateSObject('Product2', $productId, json_encode($sObject));
                if (is_array($productId)) {
                    $logmsg = ' ERROR ' . $productId[0];
                } else {
                    $logmsg = ' INFO Product Exported Presta ID: ' . $psIdProduct . ' Salesforce ID: ' . $productId;
                }

                WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
            }
            if (is_array($productId)) {
                if (str_contains($productId[0], 'duplicate value found')) {
                    $result['isError'] = 1;
                    $result['errorMsg'] = 'This PrestaShop product is already linked to a different Salesforce product';
                    $logmsg = $result['errorMsg'];
                    WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);

                    return $result;
                }
            }
            if (isset($productId) && !empty($productId)) {
                $result['response'][$psIdProduct]['sfProductId'] = $productId;
            }
            $result['response'][$psIdProduct]['id_product'] = $psIdProduct;
            $result['response'][$psIdProduct]['status'] = 'Success';
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Debug', $logmsg);
        }
        return $result;
    }

    /**
     * Function createOrUpdateProductBulk
     *
     * @return string
     */
    public function createOrUpdateProductBulk($productList, $isDeletedProducts = false)
    {
        // $dateTime = date('Y-m-d H:i:s');
        $isMultiShopActive = Configuration::get('PS_MULTISHOP_FEATURE_ACTIVE');
        $imageExist = false;
        $objProductsMapping = new WkSalesForceProductsMapping();
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
            //check if corporate currency exist in Prestashop or not
            $idCurrency = WkSalesforceREST::getCorporateCurrency();
            $pricebookId = WkSalesForceREST::getActivePriceBookValue();
            $idCurrency = Currency::getIdByIsoCode($idCurrency);

            if ($idCurrency == '0') {
                //get Currency of Selected Pricebook
                $priceBookCurrency = WkSalesforceREST::getCurrencyForPriceBook($pricebookId);
                $currencyIsoCode = $priceBookCurrency['CurrencyIsoCode'];
                $corporateCurrency = $currencyIsoCode;
            }
        }
        // echo'productList = ';print_r($productList);
        // die;
        $link = new Link();
        $result = array('isError' => 0);
        foreach ($productList as $product) {
            $reqArr = $mediaLink = [];
            $sObject = new stdclass();
            $sObject->Name = $product['name'];

            if ($product['upc']) {
                $sObject->webkul_ess_ps__UPC__c = $product['upc'];
            }
            if ($product['ean13']) {
                $sObject->webkul_ess_ps__Ean13__c = $product['ean13'];
            }
            if ($product['isbn']) {
                $sObject->webkul_ess_ps__ISBN__c = $product['isbn'];
            }
            if ($product['reference']) {
                $sObject->webkul_ess_ps__Reference__c = $product['reference'];
            }
            if ($product['weight']) {
                $sObject->webkul_ess_ps__Product_weight__c = $product['weight'];
            }
            //if product is availble

            if (!$isDeletedProducts) {

                if (isset($product['active']) && $product['active'] == 1) {
                    $sObject->IsActive = true;
                }
                if ($product['is_virtual']) {
                    $sObject->webkul_ess_ps__Type_Of_Prestashop_Products__c = 'Virtual product';
                } elseif ($product['cache_is_pack']) {
                    $sObject->webkul_ess_ps__Type_Of_Prestashop_Products__c = 'Pack of existing products';
                } else {
                    $sObject->webkul_ess_ps__Type_Of_Prestashop_Products__c = 'Standard product';
                }
                if ($product['description']) {
                    $sObject->Description = strip_tags($product['description']);
                }
                if ($product['width']) {
                    $sObject->webkul_ess_ps__Product_Width__c = $product['width'];
                }
                if ($product['depth']) {
                    $sObject->webkul_ess_ps__Product_Length__c = $product['depth'];
                }
                if ($product['height']) {
                    $sObject->webkul_ess_ps__Product_Height__c = $product['height'];
                }
                if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                    $sObject->CurrencyIsoCode = $corporateCurrency;
                }

                if (isset($product['id_shop']) && $product['id_shop']) {
                    $coverImageInfo = $objProductsMapping->getCoverImageID($product['id_product'], $product['id_shop']);
                } else {
                    $coverImageInfo = Product::getCover($product['id_product']);
                }

                if ($coverImageInfo) {
                    $imageLink = $link->getImageLink(
                        $product['link_rewrite'],
                        $product['id_product'] . '-' . $coverImageInfo['id_image'],
                        'medium_default'
                    );

                    if ($imageLink) {
                        $saveImageToFile = Configuration::get(
                            'WK_SALESFORCE_SAVE_IMAGE_TO_FILE'
                        );

                        $idImage = WkSalesForceREST::uploadImageToSalesForceFile($product['name'], $product['id_product'], $imageLink, $reqArr);

                        if ($idImage === true) {
                            $sObject->webkul_ess_ps__Prestashop_Image_ID__c = '@{image_' . $product['id_product'] . '.id}';
                        } elseif (!empty($idImage)) {
                            $imageExist = true;
                            $sObject->webkul_ess_ps__Prestashop_Image_ID__c = $idImage;
                        }
                    }
                }

                //product Field Mapping
                $field_map = json_decode(Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP'));
                if (isset($field_map) && !empty($field_map)) {
                    foreach ($field_map as $map) {

                        $sf_field_name = $map->sf_field;

                        $sObject->$sf_field_name = $product[$map->ps_field];
                    }
                }
            }

            try {
                if ($product['id_product'] && isset($product['id_shop']) && !empty($product['id_shop'])) {
                    $productMap = $objProductsMapping->getProductMappedId($product['id_product'], $product['id_shop']);
                } else {
                    $productMap = $objProductsMapping->getProductMappedId($psMapProductId, Configuration::get('PS_SHOP_DEFAULT'));
                }

                if (MULTI_SHOP == "T") {
                    if (isset($productMap) && !empty($productMap)) {

                        if (!empty($productMap[0]['salesforce_product_id'])) {
                            $productIdExist = $productMap[0]['salesforce_product_id'];
                            $logmsg = 'productIdExist = ' . $productIdExist;
                            WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
                        }

                    } else {
                        $query = "SELECT Id FROM Product2 WHERE webkul_ess_ps__Prestashop_Product2_ID__c = " . $product['id_product'] . " AND webkul_ess_ps__Prestashop_Shop_Id__c=" . $product['id_shop'];
                        $ProductExist = WkSalesForceREST::getSObject($query);
                        if (isset($ProductExist[0]) && isset($ProductExist[0]->Id)) {
                            $productIdExist = $ProductExist[0]->Id;

                            $logmsg = 'Else query = ' . $query;
                            WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
                            $logmsg = 'Else productIdExist = ' . $productIdExist;
                            WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
                        }

                    }
                    if (isset($productIdExist)) {
                        $logmsg = '703 set Else query = ';
                        WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
                    } else {
                        $logmsg = '706 not set Else query = ';
                        WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
                    }

                    $sObject->webkul_ess_ps__Prestashop_Product2_ID__c = $product['id_product'];
                    $sObject->webkul_ess_ps__Prestashop_Shop_Id__c = $product['id_shop'];

                    $reqArr[] = [
                        'method' => isset($productIdExist) ? 'PATCH' : 'POST',
                        'referenceId' => (string) $product['id_product'],
                        'url' => isset($productIdExist) ? '/services/data/v46.0/sobjects/Product2/Id/' . $productIdExist . '' : '/services/data/v46.0/sobjects/Product2/',
                        'body' => $sObject,

                    ];
                } else {
                    $reqArr[] = [
                        'method' => 'PATCH',
                        'referenceId' => (string) $product['id_product'],
                        'url' => '/services/data/v46.0/sobjects/Product2/webkul_ess_ps__Prestashop_Product_ID__c/' . $product['id_product'],
                        'body' => $sObject,
                    ];
                }
                if (isset($saveImageToFile) && $saveImageToFile) {
                    $reqArr[] = [
                        'method' => 'GET',
                        'referenceId' => 'contDoc',
                        'url' => $imageExist ?
                        "/services/data/v46.0/query/?q=SELECT+ContentDocumentId+FROM+ContentVersion+WHERE+Id+=+'" .
                        $idImage .
                        "'" :
                        "/services/data/v46.0/query/?q=SELECT+ContentDocumentId+FROM+ContentVersion+WHERE+Id+=+'@{image_" .
                        $product['id_product'] .
                        ".id}'",
                    ];
                    $reqArr[] = [
                        'method' => 'POST',
                        'referenceId' => 'imagelink_' . $product['id_product'],
                        'url' => '/services/data/v46.0/sobjects/ContentDocumentLink',
                        'body' => [
                            'LinkedEntityId' => '@{' . $product['id_product'] . '.id}',
                            'ShareType' => 'I',
                            'Visibility' => 'AllUsers',
                            'ContentDocumentId' => '@{contDoc.records[0].ContentDocumentId}',
                        ],
                    ];
                }

                $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);
                foreach ($response->compositeResponse as $resultData) {
                    if ($resultData->referenceId == $product['id_product']) {
                        if ((isset($resultData->body->success) && $resultData->body->success) || (isset($resultData->body->done) && $resultData->body->done)) {
                            $logmsg = ' INFO Product Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $resultData->body->id;
                            $sfPdtId = $resultData->body->id;
                            $result['response'][$product['id_product']]['sfProductId'] = $sfPdtId;
                            $result['response'][$product['id_product']]['status'] = 'Success';
                        } else {
                            $result['response'][$product['id_product']]['isError'] = 1;
                            $result['response'][$product['id_product']]['errorMsg']
                            = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Product Sync';
                            $result['response'][$product['id_product']]['status'] = 'Failed';
                            $logmsg = ' ERROR ' . $result['response'][$product['id_product']]['errorMsg'];
                        }
                        WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
                    }
                }
                $result['response'][$product['id_product']]['id_product']
                = $product['id_product'];
                $result['response'][$product['id_product']]['name']
                = $product['name'];
                if (isset($product['id_shop']) && $product['id_shop'] != 0) {
                    $result['response'][$product['id_product']]['id_shop']
                    = $product['id_shop'];
                }
            } catch (Exception $e) {
                $result['response'][$product['id_product']]['isError'] = 1;
                $result['response'][$product['id_product']]['errorMsg']
                = $e->getMessage();
                $result['response'][$product['id_product']]['status'] = 'Failed';
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type]  $idProduct   product id
     * @param boolean $orderDetail orderDetail
     *
     * @return void
     */
    public function createOrUpdateProduct($idProduct, $orderDetail = false)
    {
        $reqArr = $mediaLink = [];
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
            //check if corporate currency exist in Prestashop or not
            $idCurrency = WkSalesforceREST::getCorporateCurrency();
            $pricebookId = WkSalesForceREST::getActivePriceBookValue();
            $idCurrency = Currency::getIdByIsoCode($idCurrency);
            if ($idCurrency == '0') {
                //get Currency of Selected Pricebook
                $priceBookCurrency = WkSalesforceREST::getCurrencyForPriceBook($pricebookId);
                $currencyIsoCode = $priceBookCurrency['CurrencyIsoCode'];
                $corporateCurrency = $currencyIsoCode;
            }
        }

        $result = array('isError' => 0);

        $objProduct = new Product(
            $idProduct,
            false,
            Configuration::get('PS_LANG_DEFAULT')
        );

        try {
            if ($objProduct->name) {
                $presta_product_id = $objProduct->id;
                $sObject = new stdclass();
                $sObject->Name = $objProduct->name;
                if (isset($objProduct->active) && $objProduct->active == 1) {
                    $sObject->IsActive = true;
                }
                // $sObject->webkul_ess_ps__Prestashop_Product_ID__c = $objProduct->id;
                if ($objProduct->is_virtual) {
                    $sObject->webkul_ess_ps__Type_Of_Prestashop_Products__c
                    = 'Virtual product';
                } elseif ($objProduct->cache_is_pack) {
                    $sObject->webkul_ess_ps__Type_Of_Prestashop_Products__c
                    = 'Pack of existing products';
                } else {
                    $sObject->webkul_ess_ps__Type_Of_Prestashop_Products__c
                    = 'Standard product';
                }
                if ($objProduct->description) {

                    $sObject->Description = strip_tags($objProduct->description);
                }
                if ($objProduct->ean13) {
                    $sObject->webkul_ess_ps__Ean13__c = $objProduct->ean13;
                }
                if ($objProduct->reference) {
                    $sObject->webkul_ess_ps__Reference__c = $objProduct->reference;
                }
                if ($objProduct->upc) {
                    $sObject->webkul_ess_ps__UPC__c = $objProduct->upc;
                }
                if ($objProduct->width) {
                    $sObject->webkul_ess_ps__Product_Width__c = $objProduct->width;
                }
                if ($objProduct->depth) {
                    $sObject->webkul_ess_ps__Product_Length__c = $objProduct->depth;
                }
                if ($objProduct->height) {
                    $sObject->webkul_ess_ps__Product_Height__c = $objProduct->height;
                }
                if ($objProduct->weight) {
                    $sObject->webkul_ess_ps__Product_weight__c = $objProduct->weight;
                }
                if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                    $sObject->CurrencyIsoCode = $corporateCurrency;
                }
                //product Field Mapping
                $field_map = json_decode(Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP'));
                if (isset($field_map) && !empty($field_map)) {
                    foreach ($field_map as $map) {

                        $sf_field_name = $map->sf_field;
                        $ps_field_name = $map->ps_field;
                        $sObject->$sf_field_name = $objProduct->$ps_field_name;
                    }
                }

                //check product image
                $coverImageInfo = Product::getCover($objProduct->id);
                if ($coverImageInfo) {
                    $link = new Link();
                    $imageLink = $link->getImageLink(
                        $objProduct->link_rewrite,
                        $objProduct->id . '-' . $coverImageInfo['id_image'],
                        'medium_default'
                    );

                    // upload product image on salesforce
                    if ($imageLink) {
                        $saveImageToFile = Configuration::get(
                            'WK_SALESFORCE_SAVE_IMAGE_TO_FILE'
                        );

                        $idImage = WkSalesForceREST::uploadImageToSalesForceFile($objProduct->name, $objProduct->id, $imageLink, $reqArr);

                        if ($idImage === true) {
                            $sObject->webkul_ess_ps__Prestashop_Image_ID__c = '@{image_' . $objProduct->id . '.id}';
                        } elseif (!empty($idImage)) {
                            $imageExist = true;
                            $sObject->webkul_ess_ps__Prestashop_Image_ID__c = $idImage;
                        }
                    }
                }
            } elseif ($orderDetail) {
                $presta_product_id = $orderDetail['product_id'];
                $sObject = new stdclass();
                $sObject->Name = $orderDetail['product_name'];
                $sObject->IsActive = true;
                // $sObject->webkul_ess_ps__Prestashop_Product_ID__c = $orderDetail['product_id'];

            } else {
                $objSfModule = new SalesforceConnector();
                $result['errorMsg'] = $objSfModule->l(
                    'Product details not found.',
                    'WkSalesForceProductsMapping'
                );
                return $result;
            }

            try {
                $reqArr[] = [
                    'method' => 'PATCH',
                    'referenceId' => (string) $presta_product_id,
                    'url' => '/services/data/v46.0/sobjects/Product2/webkul_ess_ps__Prestashop_Product_ID__c/' . $presta_product_id,
                    'body' => $sObject,
                ];
                if (isset($saveImageToFile) && $saveImageToFile && !empty($imageId)) {
                    $reqArr[] = [
                        'method' => 'GET',
                        'referenceId' => 'contDoc',
                        'url' => $imageLink ?
                        "/services/data/v46.0/query/?q=SELECT+ContentDocumentId+FROM+ContentVersion+WHERE+Id+=+'" .
                        $imageId .
                        "'" :
                        "/services/data/v46.0/query/?q=SELECT+ContentDocumentId+FROM+ContentVersion+WHERE+Id+=+'@{image_" .
                        $presta_product_id .
                        ".id}'",
                    ];
                    $reqArr[] = [
                        'method' => 'POST',
                        'referenceId' => 'imagelink_' . $presta_product_id,
                        'url' => '/services/data/v46.0/sobjects/ContentDocumentLink',
                        'body' => [
                            'LinkedEntityId' => '@{' . $presta_product_id . '.id}',
                            'ShareType' => 'I',
                            'Visibility' => 'AllUsers',
                            'ContentDocumentId' => '@{contDoc.records[0].ContentDocumentId}',
                        ],
                    ];
                }
                $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);

                foreach ($response->compositeResponse as $resultData) {

                    if ($resultData->referenceId == $presta_product_id) {

                        $sfCatId = 0;
                        if (isset($resultData->body->success) && $resultData->body->success) {
                            $sfPdtId = $resultData->body->id;
                            $result['response'][$presta_product_id]['sfProductId'] = $sfPdtId;
                            $result['response'][$presta_product_id]['status'] = 'Success';
                            $logmsg = ' INFO Product Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $sfPdtId;
                        } else {
                            $result['response'][$presta_product_id]['isError'] = 1;
                            $result['response'][$presta_product_id]['errorMsg']
                            = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Products Sync';
                            $logmsg = ' ERROR ' . $result['response'][$presta_product_id]['errorMsg'];
                        }
                        WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
                    }
                }
            } catch (Exception $e) {
                $result['isError'] = 1;
                $result['errorMsg'] = $e->getMessage();
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }

            if (isset($sfPdtId)) {
                $result['isError'] = 0;
                $result['id'] = $sfPdtId;
            }
        } catch (Exception $e) {
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Debug', $logmsg);
            $result['errorMsg'] = '4 - ' . $e->getMessage();
        }
        return $result;
    }

    /**
     * getCoverImageID function used to get the Product cover id
     *
     * @param [type]  $idProduct   product id
     * @param boolean $orderDetail orderDetail
     *
     * @return void
     */
    public function getCoverImageID($idProduct, $idShop)
    {
        return Db::getInstance()->getRow('
        SELECT image_shop.`id_image` FROM `' . _DB_PREFIX_ . 'image_shop` image_shop
        WHERE image_shop.`id_product` = ' . (int) $idProduct . ' AND image_shop.`id_shop` = ' . (int) $idShop . '
        AND image_shop.`cover`= 1');
    }

    public function createProductCategoriesMappingBulk($sfCategoriesInfo)
    {
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }
        $k = 25;
        $result = array('isError' => 0);
        $totalRecords = count($sfCategoriesInfo);

        if ($totalRecords < 25) {
            $k = $totalRecords;
        }

        for ($i = 0; $i < $totalRecords; $i = $i + 25) {
            //$categoriesList = array();
            /* Call for category Mapping */
            $catMappinReqArr = [];
            for ($j = 0; $j < $k; ++$j) {
                $sObject = new stdclass();
                if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                    $sObject->CurrencyIsoCode = $corporateCurrency;
                }
                $sObject->webkul_ess_ps__Product__c = $sfCategoriesInfo[$i + $j]['salesforce_product_id'];
                $sObject->webkul_ess_ps__Category__c = $sfCategoriesInfo[$i + $j]['salesforce_cat_id'];

                $catMappinReqArr[] = [
                    'method' => 'POST',
                    'referenceId' => 'catMap_' . $sfCategoriesInfo[$i + $j]['salesforce_cat_id'],
                    'url' => '/services/data/v46.0/sobjects/webkul_ess_ps__Product_categories__c/',
                    'body' => $sObject,
                ];
            }

            try {
                if (count($catMappinReqArr) > 0) {
                    $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $catMappinReqArr]);

                    foreach ($response->compositeResponse as $key => $resultData) {
                        $mainIndex = $sfCategoriesInfo[$i + $key]['presta_product_id'];
                        if (isset($resultData->body->success) && $resultData->body->success) {
                            $result['response'][$mainIndex]['status'] = 'Success';
                            $logmsg = ' INFO Product Category Mapping Exported Id: ' . $resultData->body->id;
                        } else {
                            $result['isError'] = 1;
                            $result['response'][$mainIndex]['isError'] = 1;
                            $result['response'][$mainIndex]['errorMsg']
                            = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Product Categories Mapping Sync';
                            $result['response'][$mainIndex]['status'] = 'Failed';
                            $logmsg = ' ERROR ' . $result['response'][$mainIndex]['errorMsg'];
                        }
                        WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
                    }
                }
                unset($catMappinReqArr);
            } catch (Exception $e) {
                $result['isError'] = 1;
                $result['errorMsg'] = $e->getMessage();
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }
        }

        return $result;
    }

    public function createProductCategoriesMapping($sfProductId, $sfCategoriesInfo)
    {
        $k = 25;
        $result = array('isError' => 0);
        $totalRecords = count($sfCategoriesInfo);

        if ($totalRecords < 25) {
            $k = $totalRecords;
        }
        for ($i = 0; $i < $totalRecords; $i = $i + 25) {
            $catMappinReqArr = [];

            for ($j = 0; $j < $k; ++$j) {
                $sObject = new stdclass();
                $sObject->webkul_ess_ps__Product__c = $sfProductId;
                $sObject->webkul_ess_ps__Category__c = $sfCategoriesInfo[$i + $j];

                $catMappinReqArr[] = [
                    'method' => 'POST',
                    'referenceId' => 'catMap_' . $sfCategoriesInfo[$i + $j],
                    'url' => '/services/data/v46.0/sobjects/webkul_ess_ps__Product_categories__c/',
                    'body' => $sObject,
                ];
            }

            try {
                if (count($catMappinReqArr) > 0) {
                    $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $catMappinReqArr]);

                    foreach ($response->compositeResponse as $key => $resultData) {

                        if (isset($resultData->body->success) && $resultData->body->success) {
                            $result['response']['status'] = 'Success';
                            $logmsg = ' INFO Product Category Mapping Exported Id: ' . $resultData->body->id;
                        } else {
                            $result['isError'] = 1;
                            $result['response']['isError'] = 1;
                            $result['response']['errorMsg']
                            = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Product Categories Mapping Sync';
                            $result['response']['status'] = 'Failed';
                            $logmsg = ' ERROR ' . $result['response']['errorMsg'];
                        }
                        WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
                    }
                }
                unset($catMappinReqArr);
            } catch (Exception $e) {
                $result['isError'] = 1;
                $result['errorMsg'] = '1 - ' . $e->getMessage();
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }
        }

        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $sfProductId
     * @param [type] $standardPricebookId
     *
     * @return void
     */
    public function deleteProductStandardPriceBookEntry(
        $sfProductId,
        $standardPricebookId
    ) {
        $response = self::getPriceBookEntryByProductIdAndPriceBookId(
            $sfProductId,
            $standardPricebookId
        );

        if ($response['isError']) {
            return $response;
        } elseif ($response['records']) {
            return $this->deleteRecordsFromSalesForce($response['records']);
        } else {
            return array('isError' => 0);
        }
    }
    /**
     * Undocumented function
     *
     * @param [type] $productList
     * @param [type] $standardPricebookId
     *
     * @return void
     */
    public function getProductPriceBookEntryBulk(
        $productList,
        $standardPricebookId
    ) {
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }
        try {
            $query = "SELECT Id, Product2Id, UnitPrice ";
            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                $query .= " ,CurrencyIsoCode ";
            }
            $query .= " FROM PricebookEntry WHERE Product2Id IN ('" . $productList . "') AND Pricebook2Id = '" . pSQL($standardPricebookId) . "'";
            return WkSalesForceREST::getSObject($query);
        } catch (Exception $e) {
        }

        return false;
    }
    /**
     * Undocumented function
     *
     * @param [type] $productList
     * @param [type] $standardPricebookId
     *
     * @return void
     */
    public function getProductStandardPriceBookEntryBulk(
        $productList,
        $standardPricebookId
    ) {
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }
        try {
            $query = "SELECT Id, Product2Id, UnitPrice ";
            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                $query .= " ,CurrencyIsoCode ";
            }
            $query .= " FROM PricebookEntry WHERE Product2Id IN ('" . $productList . "') AND IsActive=true AND Pricebook2Id = '" . pSQL($standardPricebookId) . "'";
            return WkSalesForceREST::getSObject($query);
        } catch (Exception $e) {
        }

        return false;
    }

    public function deleteProductStandardPriceBookEntryBulk(
        $psIdProductArray,
        $productList,
        $standardPricebookId
    ) {
        $result = array('isError' => 0, 'isPricebookError' => 0);

        try {
            $response = $this->getProductStandardPriceBookEntryBulk($productList, $standardPricebookId);

            if ($response->records && $response->done) {
                return $this->deleteRecordsFromSalesForceWithError($response->records, $psIdProductArray);
            }
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
        }

        return $result;
    }

    /**
     * Function deleteProductSelectedPriceBookEntryBulk
     *
     * @param array  $psIdProductArray    Prestashop product Id's array
     * @param array  $productList         Salesforce Product Id's array
     * @param string $selectedPricebookId pricebook Id
     *
     * @return array
     */
    public function deleteProductSelectedPriceBookEntryBulk(
        $psIdProductArray,
        $productList,
        $selectedPricebookId
    ) {
        $result = array('isError' => 0, 'isPricebookError' => 0);

        try {
            $query = "SELECT Id, Product2Id FROM PricebookEntry WHERE Product2Id IN ('" . $productList . "') AND Pricebook2Id = '" . pSQL($selectedPricebookId) . "'";

            $response = WkSalesForceREST::getSObject($query);

            if (isset($response)) {
                return $this->deleteRecordsFromSalesForceWithError($response, $psIdProductArray);
            }
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
        }

        return $result;
    }

    public function deleteRecordsFromSalesForceWithError($response, $psIdProductArray)
    {
        $result = array('isError' => 0, 'isPricebookError' => 0, 'response' => array());
        $response = json_encode($response);
        $response = json_decode($response, true);

        try {
            if (isset($response) && $response != '') {
                $totalRecords = count($response);

                $k = 25;
                if ($totalRecords < 25) {
                    $k = $totalRecords;
                }

                for ($i = 0; $i < $totalRecords; $i = $i + 25) {
                    $tempArr = array();
                    $tempProductArr = array();
                    for ($j = 0; $j < $k; ++$j) {
                        $tempArr[$j] = $response[$i + $j]['Id'];
                        //$tempProductArr[$j] = $response[$i + $j]['Product2Id'];
                    }
                    $ids = implode(',', $tempArr);
                    $url = '/services/data/v46.0/composite/sobjects?ids=' . $ids;
                    $deleteResponse = WkSalesForceREST::compositeDeleteSobject($url);

                    // if (is_array($deleteResponse)) {
                    //     foreach ($deleteResponse as $key => $response) {
                    //         if (isset($response->errors)) {
                    //             $errorMsg = $response->errors[0]->message;
                    //             if ($errorMsg != '') {
                    //                 $result['isPricebookError'] = 1;
                    //                 $psIdProduct = $psIdProductArray[$tempProductArr[$key]];
                    //                 $result['response'][$psIdProduct]['errorMsg'] = $errorMsg;
                    //             }
                    //         }
                    //     }
                    // }

                    unset($tempArr);
                }
            }
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
        }

        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $sfProductId
     * @param [type] $selectedPricebookId
     *
     * @return void
     */
    public function deleteProductSelectedPriceBookEntry($sfProductId, $selectedPricebookId)
    {
        $result = array('isError' => 0);
        try {
            $query = "SELECT Id FROM PricebookEntry WHERE Product2Id = '" . pSQL($sfProductId) . "' AND Pricebook2Id = '" . pSQL($selectedPricebookId) . "'";
            $response = WkSalesForceREST::getSObject($query);

            if (isset($response) && $response) {
                return $this->deleteRecordsFromSalesForceWithError($response, array($sfProductId));
            }
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $sfProductId salesforce product id
     *
     * @return void
     */
    public function deleteProductCategoriesMapping($sfProductId)
    {
        $result = array('isError' => 0);
        try {
            $query = "SELECT Id,webkul_ess_ps__Product__c FROM webkul_ess_ps__Product_categories__c WHERE webkul_ess_ps__Product__c = '" . pSQL($sfProductId) . "'";

            $response = WkSalesForceREST::getSObject($query);

            if (isset($response) && $response) {
                return $this->deleteRecordsFromSalesForce($response);
            }
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
        }

        return $result;
    }

    /**
     *
     */
    public function deleteProductCategoriesMappingBulk($productList)
    {
        $result = array('isError' => 0);

        try {
            $query = "SELECT Id, webkul_ess_ps__Product__c FROM webkul_ess_ps__Product_categories__c WHERE webkul_ess_ps__Product__c IN ('" . $productList . "')";
            $response = WkSalesForceREST::getSObject($query);

            if (isset($response) && $response) {
                return $this->deleteRecordsFromSalesForce($response);
            }
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
        }

        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $response response
     *
     * @return void
     */
    public function deleteRecordsFromSalesForce($response)
    {
        $result = array('isError' => 0);
        $response = json_encode($response);
        $response = json_decode($response, true);

        try {
            $totalRecords = count($response);
            $k = 25;
            if ($totalRecords < 25) {
                $k = $totalRecords;
            }

            for ($i = 0; $i < $totalRecords; $i = $i + 25) {
                $tempArr = array();
                for ($j = 0; $j < $k; ++$j) {
                    $tempArr[$j] = $response[$i + $j]['Id'];
                }
                $ids = implode(',', $tempArr);
                $url = '/services/data/v46.0/composite/sobjects?ids=' . $ids;
                $deleteResponse = WkSalesForceREST::compositeDeleteSobject($url);

                $result['errorMsg'] = '';
                if (is_array($deleteResponse)) {
                    foreach ($deleteResponse as $key => $response) {
                        if (isset($response->errors)) {
                            if ($response->errors[0]->message != '') {
                                if ($response->errors[0]->statusCode == 'ENTITY_IS_DELETED') {
                                    $result['errorMsg'] .= ' ' . $tempArr[$key] . ' ' . $response->errors[0]->message . '.';
                                } else {
                                    $result['errorMsg'] .= ' ' . $response->errors[0]->message;
                                }
                                $result['isError'] = 1;
                            }
                        }
                    }
                }
                unset($tempArr);
            }
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = '2 - ' . $e->getMessage();
        }

        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $pricebookId
     * @param [type] $productPriceList
     *
     * @return void
     */
    public function updateProductPriceBookEntryBulk(
        $pricebookId,
        $productPriceList,
        $pricebookEntryId
    ) {
        $tempProductArr = array();
        $result = array('isError' => 0, 'isPricebookError' => 0);

        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }

        foreach ($productPriceList as $psIdProduct => $product) {
            $sObject = new stdclass();
            $sObject->IsActive = 1;
            //$sObject->Pricebook2Id = $pricebookId;
            //$sObject->Product2Id = $product['sfIdProduct'];
            $sObject->UnitPrice = $product['price'];
            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                //$sObject->CurrencyIsoCode = $corporateCurrency;
            }
            $tempProductArr[] = $psIdProduct;

            try {
                $createResponse = WkSalesForceREST::updateSObject('PricebookEntry', $pricebookEntryId, json_encode($sObject));

                if (is_array($createResponse)) {
                    foreach ($createResponse as $key => $response) {
                        if (isset($response->errors)) {
                            $errorMsg = $response->errors[0]->message;
                            if ($errorMsg != '') {
                                $result['isPricebookError'] = 1;
                                $psIdProduct = $tempProductArr[$key];
                                $result['response'][$psIdProduct]['errorMsg'] = $errorMsg;
                            }
                        }
                    }
                }
            } catch (Exception $e) {
                $result['isError'] = 1;
                $result['errorMsg'] = $e->getMessage();
            }
        }

        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $pricebookId
     * @param [type] $productPriceList
     *
     * @return void
     */
    public function createProductPriceBookEntryBulk(
        $pricebookId,
        $productPriceList
    ) {
        $tempProductArr = array();
        $result = array('isError' => 0, 'isPricebookError' => 0);

        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }

        foreach ($productPriceList as $psIdProduct => $product) {
            $sObject = new stdclass();
            $sObject->IsActive = 1;
            $sObject->Pricebook2Id = $pricebookId;
            $sObject->Product2Id = $product['sfIdProduct'];
            $sObject->UnitPrice = $product['price'];
            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                $sObject->CurrencyIsoCode = $corporateCurrency;
            }
            $tempProductArr[] = $psIdProduct;

            try {
                $createResponse = WkSalesForceREST::insertSObject('PricebookEntry', json_encode($sObject));

                if (is_array($createResponse)) {
                    $errorMsg = $createResponse[0]->message;
                    if ($errorMsg != '') {
                        $result['isPricebookError'] = 1;
                        $psIdProduct = $product['sfIdProduct'];
                        $result['response'][$psIdProduct]['errorMsg'] = $errorMsg;
                        $logmsg = ' ERROR ' . $psIdProduct . ' ' . $errorMsg;
                    }
                } else {
                    $logmsg = ' INFO Product PriceBookEntry Exported Product ID: ' . $product['sfIdProduct'] . ' Salesforce PricebookEntry Id: ' . $createResponse;
                }
            } catch (Exception $e) {
                $result['isError'] = 1;
                $result['errorMsg'] = $e->getMessage();
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }
        }
        WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type]  $pricebookId      pricebook Id
     * @param [type]  $idProduct        Product id
     * @param [type]  $price            price
     * @param string  $pricebookEntryId pricebookEntryId
     * @param boolean $useStandardPrice useStandardPrice
     *
     * @return void
     */
    public function updateProductPriceBookEntry(
        $pricebookId,
        $idProduct,
        $price,
        $pricebookEntryId,
        $useStandardPrice = false
    ) {
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }

        $result = array('isError' => 0);
        $sObject = new stdClass();
        $sObject->IsActive = 1;
        // $sObject->Pricebook2Id = $pricebookId;
        // $sObject->Product2Id = $idProduct;
        $sObject->UnitPrice = $price;
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $sObject->CurrencyIsoCode = $corporateCurrency;
        }
        if ($useStandardPrice) {
            $sObject->UseStandardPrice = true;
        }

        try {
            $updateResponse = WkSalesForceREST::updateSobject('PricebookEntry', $pricebookEntryId, json_encode($sObject));

            if (!isset($updateResponse[0]->errorCode)) {
                $result['isError'] = 0;
                $result['id'] = $updateResponse;
            } elseif (isset($updateResponse[0]->errorCode) && $updateResponse[0]->errorCode != '') {
                $result['errorMsg'] = '';
                foreach ($updateResponse[0]->errorCode as $err) {
                    if (isset($err->message)) {
                        $result['errorMsg'] .= $err->message;
                    }
                }
            }
        } catch (Exception $e) {
            $result['errorMsg'] = $e->getMessage();
        }

        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $pricebookId
     * @param [type] $idProduct
     * @param [type] $price
     * @param boolean $useStandardPrice
     *
     * @return void
     */
    public function createProductPriceBookEntry(
        $pricebookId,
        $idProduct,
        $price,
        $useStandardPrice = false
    ) {
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
            $idCurrency = WkSalesforceREST::getCorporateCurrency();

            $idCurrency = Currency::getIdByIsoCode($idCurrency);
            if ($idCurrency == '0') {
                //get Currency of Selected Pricebook
                $priceBookCurrency = WkSalesforceREST::getCurrencyForPriceBook($pricebookId);
                $currencyIsoCode = $priceBookCurrency['CurrencyIsoCode'];
                $corporateCurrency = $currencyIsoCode;
            }
        }

        $result = array('isError' => 0);
        $sObject = new stdClass();
        $sObject->IsActive = 1;
        $sObject->Pricebook2Id = $pricebookId;
        $sObject->Product2Id = $idProduct;
        $sObject->UnitPrice = $price;
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $sObject->CurrencyIsoCode = $corporateCurrency;
        }
        if ($useStandardPrice) {
            $sObject->UseStandardPrice = true;
        }

        try {

            $createResponse = WkSalesForceREST::insertSobject('PricebookEntry', json_encode($sObject));
            if (!isset($createResponse[0]->errorCode)) {
                $result['isError'] = 0;
                $result['id'] = $createResponse;
                $logmsg = ' INFO Product PriceBookEntry Exported Product ID: ' . $idProduct . ' Salesforce PricebookEntry Id: ' . $createResponse;
            } elseif (isset($createResponse[0]->errorCode) && $createResponse[0]->errorCode != '') {
                $result['errorMsg'] = '';
                foreach ($createResponse[0]->errorCode as $err) {
                    if (isset($err->message)) {
                        $result['errorMsg'] .= $err->message;
                    }
                }
                $logmsg = 'ERROR ' . $result['errorMsg'];
            }
        } catch (Exception $e) {
            $result['errorMsg'] = '3 - ' . $e->getMessage();
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Debug', $logmsg);
        }
        WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
        return $result;
    }

    /**
     * Function to get pricebook entry on the basis of salesforce product id and
     * salesforce pricebook Id.
     *
     * @param string $productId   product id
     * @param string $pricebookId pricebook id
     *
     * @return void
     */
    public static function getPriceBookEntryByProductIdAndPriceBookId(
        $productId,
        $pricebookId
    ) {
        $result = array('isError' => 0);
        $enabledMultiCurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();

        try {
            if (isset($enabledMultiCurrency) && $enabledMultiCurrency) {
                $query = "SELECT Id, UnitPrice, CurrencyIsoCode FROM PricebookEntry WHERE Product2Id = '" . pSQL($productId) . "' AND Pricebook2Id = '" . pSQL($pricebookId) . "'";
            } else {
                $query = "SELECT Id, UnitPrice FROM PricebookEntry WHERE Product2Id = '" . pSQL($productId) . "' AND Pricebook2Id = '" . pSQL($pricebookId) . "'";
            }

            $response = WkSalesForceREST::getSObject($query);
            if (isset($response) && $response == '') {
                $standardPricebookId = WkSalesForceREST::getStandardPriceBookId();
                if (isset($enabledMultiCurrency) && $enabledMultiCurrency) {
                    $query = "SELECT Id, UnitPrice, CurrencyIsoCode FROM PricebookEntry WHERE Product2Id = '" . pSQL($productId) . "' AND Pricebook2Id = '" . pSQL($standardPricebookId) . "'";
                } else {
                    $query = "SELECT Id, UnitPrice FROM PricebookEntry WHERE Product2Id = '" . pSQL($productId) . "' AND Pricebook2Id = '" . pSQL($standardPricebookId) . "'";
                }
                $response = WkSalesForceREST::getSObject($query);
            }
            if (isset($response)) {
                $result['records'] = $response;
            }
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
        }

        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $psIdProduct product id
     *
     * @return void
     */
    public function checkAndCreateProductCategories($psIdProduct)
    {
        $sfCategoriesInfo = array();
        $result = array('isError' => 0);
        $idLang = Configuration::get('PS_LANG_DEFAULT');
        $objProduct = new Product(
            $psIdProduct,
            false,
            $idLang,
            Configuration::get('PS_SHOP_DEFAULT')
        );
        $psCategoriesInfo = $objProduct->getCategories();

        if ($psCategoriesInfo) {
            $objCategoriesMapping = new WkSalesForceCategoriesMapping();
            foreach ($psCategoriesInfo as $idCategory) {
                $sfCatId = $objCategoriesMapping->getSalesForceIdByPsCatId(
                    $idCategory
                );

                if (!empty($sfCatId)) {
                    $sfCategoriesInfo[] = $sfCatId;
                } else {
                    $sfCatInfo = $objCategoriesMapping->checkAndCreateAllParentCategories(
                        $idCategory
                    );

                    if ($sfCatInfo['isError']) {
                        $result['isError'] = 1;
                        $result['errorMsg'] = $sfCatInfo['errorMsg'];

                        return $result;
                    } else {
                        $sfCategoriesInfo[] = $sfCatInfo['id'];
                    }
                }
            }
        }
        $result['catList'] = $sfCategoriesInfo;

        return $result;
    }

    /**
     * Function for creating/updating product on salesforce end.
     *
     * @param [type]  $productList    product
     * @param boolean $forOrder       forOrder
     * @param boolean $deletedProduct deletedProduct
     *
     * @return void
     */
    public function createOrUpdateProductProcessBulk(
        $productList,
        $forOrder = false,
        $deletedProduct = false
    ) {
        $result = array('status' => 'Failed');
        $objSfModule = new SalesforceConnector();
        // check and create associated categories on salesforce

        $sfCategoriesInfo = WkSalesForceCategoriesMapping::checkAndCreateCategoryBulk(
            $productList
        );

        if ($sfCategoriesInfo['isError']) {
            $result['msg'][] = $sfCategoriesInfo['errorMsg'];
        } else {
            $objProductsMapping = new WkSalesForceProductsMapping();
            // sync products
            $productRespose = $objProductsMapping->createOrUpdateProductBulk(
                $productList,
                $deletedProduct
            );

            // check error
            if (is_array($productRespose) && $productRespose['isError']) {
                if (array_key_exists('errorMsg', $productRespose)) {
                    $result['msg'][] = $productRespose['errorMsg'];
                } else {
                    $result['msg'][] = $objSfModule->l(
                        'Product do not create on salesforce due to some technical error.',
                        'WkSalesForceProductsMapping'
                    );
                }
            } else {
                $sfIdProductArray = array();
                $psIdProductArray = array();
                $productMappingData = array(); // create product map
                $result['status'] = 'Success';
                $dateTime = date('Y-m-d H:i:s');

                foreach ($productList as $productKey => $product) {
                    $id = $product['id_product'];
                    $idShop = $product['id_shop'];

                    if ($productRespose['response'][$id]['status'] == 'Failed') {
                        $productMappingData = array(
                            'presta_product_id' => $id,
                            'id_shop' => $idShop,
                            'salesforce_product_id' => '',
                            'map_error' => $productRespose['response'][$id]['errorMsg'],
                            'date_upd' => $dateTime,
                        );
                        $result['response'][$id]['id_product'] = $id;
                        $result['response'][$id]['name'] = $product['name'];
                        $result['response'][$id]['status'] = 'Failed';
                        $result['response'][$id]['msg'] = $productRespose['response'][$id]['errorMsg'];
                    } else {
                        $result['response'][$id]['id_product'] = $id;
                        $result['response'][$id]['name'] = $product['name'];
                        $result['response'][$id]['status'] = 'Success';

                        if ($productRespose['response'][$id]['status'] == 'Success') {
                            $sfIdProduct = $productRespose['response'][$id]['sfProductId'];
                            // create product map
                            $productMappingData = array(
                                'presta_product_id' => $id,
                                'salesforce_product_id' => $sfIdProduct,
                                'id_shop' => $idShop,
                                'map_error' => '',
                                'date_upd' => $dateTime,
                            );

                            $result['response'][$id]['sf_id_product'] = $sfIdProduct;
                            $result['response'][$id]['msg'] = $objSfModule->l(
                                'Product created successfully.',
                                'WkSalesForceProductsMapping'
                            );
                            $sfIdProductArray[$id] = $sfIdProduct;
                            $psIdProductArray[$sfIdProduct] = $id;
                        } elseif (isset($productRespose['response'][$productKey]['errorMsg'])) {
                            $productMappingData = array(
                                'presta_product_id' => $id,
                                'salesforce_product_id' => '',
                                'id_shop' => $idShop,
                                'map_error' => $productRespose['response'][$productKey]['errorMsg'],
                                'date_upd' => $dateTime,
                            );
                            $result['response'][$id]['status'] = 'Failed';
                            $result['response'][$id]['msg'] = $productRespose['response'][$productKey]['errorMsg'];
                        }
                    }
                    // insert data of product map
                    if ($productMappingData) {
                        $objProductsMapping->insertProductData($productMappingData);
                    }
                }

                $implodedProductIdArray = implode("','", $sfIdProductArray);

                // delete category mapping from salesforce
                $objProductsMapping->deleteProductCategoriesMappingBulk(
                    $implodedProductIdArray
                );

                // get product category mapping
                $categoriesList = $objProductsMapping->getCategoriesByProductList(
                    implode("','", $psIdProductArray),
                    $idShop
                );

                if ($categoriesList) {
                    // create product category mapping on salesforce
                    $mapResponse = $objProductsMapping->createProductCategoriesMappingBulk(
                        $categoriesList
                    );
                    if ($mapResponse['isError']) {
                        if (array_key_exists('errorMsg', $mapResponse)) {
                            $result['globalError'][] = '3*** ' . $mapResponse['errorMsg'];
                        } else {
                            foreach ($mapResponse['response'] as $productId => $productCategory) {
                                if (array_key_exists('error_msg', $productCategory)) {
                                    $result['response'][$productId]['msg'][] = $productCategory['errorMsg'];
                                }

                            }
                        }
                    }
                }

                $standardPricebookId = WkSalesForceREST::getStandardPriceBookId();
                $selectedPricebookId = WkSalesForceREST::getActivePriceBookValue();

                // first delete pricebook entry except standard price book
                $deleteResponse = $objProductsMapping->deleteProductSelectedPriceBookEntryBulk(
                    $psIdProductArray,
                    $implodedProductIdArray,
                    $selectedPricebookId
                );

                if ($deleteResponse['isError']) {
                    if ($forOrder) {
                        return $result;
                    }

                    if (array_key_exists('errorMsg', $deleteResponse)) {
                        $result['globalError'][] = '*** ' . $deleteResponse['errorMsg'];
                    } else {
                        $result['globalError'][] = $objSfModule->l(
                            'Product price do not synchronized due to some technical error.',
                            'WkSalesForceProductsMapping'
                        );
                    }
                } else {
                    if ($deleteResponse['isPricebookError']) {
                        if ($forOrder) {
                            return $result;
                        }

                        foreach ($deleteResponse['response'] as $idProduct => $deleteRes) {
                            $result['response'][$idProduct]['msg'][] = $deleteRes['errorMsg'];
                            unset($sfIdProductArray[$idProduct]);
                        }
                    }
                    $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
                    if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                        $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
                    }

                    $productPriceList = array();
                    if ($deletedProduct) {
                        foreach ($productList as $productKey => $product) {
                            $id = $product['id_product'];
                            if (array_key_exists($id, $sfIdProductArray)) {
                                $productPriceList[$id] = array(
                                    'price' => WkSalesForceREST::getConvertedPrice(
                                        $product['price'],
                                        $product['id_currency']
                                    ),
                                    'sfIdProduct' => $sfIdProductArray[$id],
                                );
                            }
                        }
                    } else {
                        foreach ($sfIdProductArray as $psIdProduct => $sfIdProduct) {
                            $price = Product::getPriceStatic($psIdProduct, false);

                            $productPriceList[$psIdProduct] = array(
                                'price' => WkSalesForceREST::getConvertedPrice(
                                    $price,
                                    Configuration::get('PS_CURRENCY_DEFAULT')
                                ),
                                'sfIdProduct' => $sfIdProduct,
                            );
                        }
                    }

                    $standardPriceList = $productPriceList;
                    // delete standard pricebook entry
                    $sfPriceList = $objProductsMapping->getProductStandardPriceBookEntryBulk(
                        implode("','", $sfIdProductArray),
                        $standardPricebookId
                    );

                    if (isset($sfPriceList)) {
                        $response = $sfPriceList;

                        $response = Tools::jsonEncode($response);
                        $response = json_decode($response, true);

                        if (isset($response) && $response != '') {
                            foreach ($response as $sfProduct) {
                                unset($standardPriceList[$psIdProductArray[$sfProduct['Product2Id']]]);
                            }
                        }

                    }

                    $updateStandard = Configuration::get('WK_SALESFORCE_UPDATE_STANDARD_PRICEBOOK');

                    if (isset($sfPriceList) && $sfPriceList && isset($updateStandard) && $updateStandard == 1) {
                        //need to check if this product's price is already saved in standard pricebook or not
                        if (isset($sfPriceList[0])) {
                            $pricebookEntryId = $sfPriceList[0]->Id;
                            $updateResponse = $objProductsMapping->updateProductPriceBookEntryBulk(
                                $standardPricebookId,
                                $standardPriceList,
                                $pricebookEntryId
                            ); // create standard pricebook entry

                            if ($updateResponse['isError']) {
                                if (array_key_exists('errorMsg', $updateResponse)) {
                                    $result['errorMsg'][] = $updateResponse['errorMsg'];
                                } else {
                                    $result['errorMsg'][] = $priceError;
                                }
                            }
                        }
                    } else {
                        if ($standardPriceList && isset($sfPriceList) && !$sfPriceList) {
                            // create standard pricebook entry
                            $createResponse = $objProductsMapping->createProductPriceBookEntryBulk(
                                $standardPricebookId,
                                $standardPriceList
                            );

                            if ($createResponse['isError']) {
                                if (array_key_exists('errorMsg', $createResponse)) {
                                    $result['globalError'][] = '1*** ' . $createResponse['errorMsg'];
                                } else {
                                    $result['globalError'][] = $objSfModule->l(
                                        'Product price do not synchronized due to some technical error.',
                                        'WkSalesForceProductsMapping'
                                    );
                                }
                                $productPriceList = array();
                            } else {
                                if ($createResponse['isPricebookError']) {
                                    foreach ($createResponse['response'] as $idProduct => $createRes) {
                                        $result['response'][$idProduct]['msg'][] = $createRes['errorMsg'];
                                        unset($productPriceList[$idProduct]);
                                    }
                                }
                            }
                        }
                    }

                    if (isset($productPriceList) && isset($selectedPricebookId) && ($selectedPricebookId != $standardPricebookId)) {

                        // create selected pricebook entry
                        $createResponse = $objProductsMapping->createProductPriceBookEntryBulk(
                            $selectedPricebookId,
                            $productPriceList
                        );

                        if ($createResponse['isError']) {
                            if (array_key_exists('errorMsg', $createResponse)) {
                                $result['globalError'][] = '2*** ' . $createResponse['errorMsg'];
                            } else {
                                $result['globalError'][] = $objSfModule->l(
                                    'Product price do not synchronized due to some technical error.',
                                    'WkSalesForceProductsMapping'
                                );
                            }
                        } elseif ($createResponse['isPricebookError']) {
                            foreach ($createResponse['response'] as $idProduct => $createRes) {
                                $result['response'][$idProduct]['msg'][] = $createRes['errorMsg'];
                            }
                        }
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Function used to create or update product on salesforce
     *
     * @param integer $psMapProductId Prestashop product id
     * @param boolean $forOrder
     * @param boolean $orderDetail    order details
     *
     * @return void
     */
    public function createOrUpdateProductProcess(
        $isProductId,
        $psMapProductId,
        $forOrder = false,
        $orderDetail = false
    ) {
        $result = array(
            'isError' => 1,
            'errorMsg' => array(),
        );

        $objSfModule = new SalesforceConnector();
        $objProductsMapping = new WkSalesForceProductsMapping();
        if ($isProductId && $isProductId == 1) {
            $productMap = $objProductsMapping->getMapByPSProductId($psMapProductId, 'presta_product_id');
        } else {
            $productMap = $objProductsMapping->getMapByPSProductId($psMapProductId, 'map_id');
        }

        if (isset($productMap['presta_product_id']) && $productMap['presta_product_id'] != '') {
            $psIdProduct = $productMap['presta_product_id'];
        } else {
            $psIdProduct = $psMapProductId;
        }

        if ($productMap) {
            $objProductsMapping = new WkSalesForceProductsMapping($productMap['id']);
        }

        $sfCategoriesInfo = $objProductsMapping->checkAndCreateProductCategories(
            $psIdProduct
        );

        if ($sfCategoriesInfo['isError']) {
            $result['errorMsg'][] = $sfCategoriesInfo['errorMsg'];
            return $result;
        }

        $sfProductInfo = $objProductsMapping->createOrUpdateProduct(
            $psIdProduct,
            $orderDetail
        );

        if ($sfProductInfo['isError']) {
            if (array_key_exists('errorMsg', $sfProductInfo)) {
                $result['errorMsg'][] = $sfProductInfo['errorMsg'];
            } else {
                $result['errorMsg'][] = $objSfModule->l(
                    'Product do not create on salesforce due to some technical error.',
                    'WkSalesForceProductsMapping'
                );
            }
            if (isset($sfProductInfo['response'][$psIdProduct]['errorMsg'])) {
                $objProductsMapping->map_error = $sfProductInfo['response'][$psIdProduct]['errorMsg'];
            } else {
                $objProductsMapping->map_error = $sfProductInfo['errorMsg'];
            }
            $objProductsMapping->presta_product_id = $psIdProduct;
            $objProductsMapping->salesforce_product_id = '';

            $objProductsMapping->save();
            return $result;
        } else {
            $result['isError'] = 0;
            $objProductsMapping->presta_product_id = $psIdProduct;
            $objProductsMapping->salesforce_product_id = $sfProductInfo['id'];
            $objProductsMapping->map_error = '';
            $objProductsMapping->save();
        }

        $result['id'] = $sfProductInfo['id'];
        $deleteResponse = $objProductsMapping->deleteProductCategoriesMapping(
            $sfProductInfo['id']
        );

        if ($deleteResponse['isError']) {
            if (array_key_exists('errorMsg', $deleteResponse)) {
                $result['errorMsg'][] = $deleteResponse['errorMsg'];
            } else {
                $result['errorMsg'][] = $objSfModule->l(
                    'Product associated categories do not synchronized due to some technical error.',
                    'WkSalesForceProductsMapping'
                );
            }
        } else {
            $mapResponse = $objProductsMapping->createProductCategoriesMapping(
                $sfProductInfo['id'],
                $sfCategoriesInfo['catList']
            );

            if ($mapResponse['isError']) {
                if (array_key_exists('errorMsg', $mapResponse)) {
                    $result['errorMsg'][] = $mapResponse['errorMsg'];
                } else {
                    $result['errorMsg'][] = $objSfModule->l(
                        'Product associated categories do not synchronized due to some technical error.',
                        'WkSalesForceProductsMapping'
                    );
                }
            }
        }

        $standardPricebookId = WkSalesForceREST::getStandardPriceBookId();
        $selectedPricebookId = WkSalesForceREST::getActivePriceBookValue();

        // first delete pricebook entry except standard price book

        $deleteResponse = $objProductsMapping->deleteProductSelectedPriceBookEntry(
            $sfProductInfo['id'],
            $selectedPricebookId
        );

        $priceError = $objSfModule->l(
            'Product price do not synchronized due to some technical error.',
            'WkSalesForceProductsMapping'
        );
        if ($deleteResponse['isError']) {
            if ($forOrder) {
                // for order no need to sync product price again and display error due to other order product
                $result['isError'] = 0;
            } elseif (array_key_exists('errorMsg', $deleteResponse)) {
                $result['errorMsg'][] = $deleteResponse['errorMsg'];
            } else {
                $result['errorMsg'][] = $priceError;
            }
        } else {
            try {
                $price = Product::getPriceStatic($psIdProduct, false);
            } catch (Exception $e) {
            }

            $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
            }
            if (isset($corporateCurrency) && $corporateCurrency) {

                $corporateCurrencyId = Currency::getIdByIsoCode($corporateCurrency);
            }
            if ($price) {
                $price = WkSalesForceREST::getConvertedPrice(
                    $price,
                    Configuration::get('PS_CURRENCY_DEFAULT')
                );
            } elseif ($orderDetail) {
                $price = WkSalesForceREST::getConvertedPrice(
                    $orderDetail['product_price'],
                    $orderDetail['id_currency']
                );
            }

            $sfPriceList = $objProductsMapping->getProductStandardPriceBookEntryBulk(
                $sfProductInfo['id'],
                $standardPricebookId
            );

            $updateStandard = Configuration::get(
                'WK_SALESFORCE_UPDATE_STANDARD_PRICEBOOK'
            );

            if (isset($sfPriceList) && isset($updateStandard) && $updateStandard == 1) {
                //need to check if this product's price is already saved in standard pricebook or not
                if (isset($sfPriceList[0])) {
                    $pricebookEntryId = $sfPriceList[0]->Id;
                    $updateResponse = $objProductsMapping->updateProductPriceBookEntry(
                        $standardPricebookId,
                        $sfProductInfo['id'],
                        $price,
                        $pricebookEntryId
                    ); // create standard pricebook entry

                    if ($updateResponse['isError']) {
                        if (array_key_exists('errorMsg', $updateResponse)) {
                            $result['errorMsg'][] = $updateResponse['errorMsg'];
                        } else {
                            $result['errorMsg'][] = $priceError;
                        }
                    }
                } else {
                    //
                    $createResponse = $objProductsMapping->createProductPriceBookEntry(
                        $standardPricebookId,
                        $sfProductInfo['id'],
                        $price
                    ); // create standard pricebook entry

                    if ($createResponse['isError']) {
                        if (array_key_exists('errorMsg', $createResponse)) {
                            $result['errorMsg'][] = $createResponse['errorMsg'];
                        } else {
                            $result['errorMsg'][] = $priceError;
                        }
                    }
                    //
                }
            } else {
                if (isset($sfPriceList) && !$sfPriceList) {
                    $createResponse = $objProductsMapping->createProductPriceBookEntry(
                        $standardPricebookId,
                        $sfProductInfo['id'],
                        $price
                    ); // create standard pricebook entry

                    if ($createResponse['isError']) {
                        if (array_key_exists('errorMsg', $createResponse)) {
                            $result['errorMsg'][] = $createResponse['errorMsg'];
                        } else {
                            $result['errorMsg'][] = $priceError;
                        }
                    }
                }
            }

            if (isset($selectedPricebookId) && ($selectedPricebookId != $standardPricebookId)) {
                $createResponse = $objProductsMapping->createProductPriceBookEntry(
                    $selectedPricebookId,
                    $sfProductInfo['id'],
                    $price
                ); // create selected pricebook entry

                if ($createResponse['isError']) {
                    if (array_key_exists('errorMsg', $createResponse)) {
                        $result['errorMsg'][] = $createResponse['errorMsg'];
                    } else {
                        $result['errorMsg'][] = $priceError;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * Fetch Salesforce fields of product on basis of its ID
     *
     * @param int $sfIdProduct Salesforce ID of Product
     *
     * @return String/Boolean
     */
    public function getSalesforceProductDetailsById($sfIdProduct)
    {
        try {
            $cols = array(
                'Id',
                'Description',
                'IsActive',
                'Name',
                'webkul_ess_ps__Ean13__c',
                'webkul_ess_ps__ISBN__c',
                'webkul_ess_ps__Reference__c',
                'webkul_ess_ps__UPC__c',
                'webkul_ess_ps__Prestashop_Image_ID__c',
                'webkul_ess_ps__Product_Height__c',
                'webkul_ess_ps__Product_Length__c',
                'webkul_ess_ps__Product_weight__c',
                'webkul_ess_ps__Product_Width__c',
            );
            if (MULTI_SHOP == 'T') {
                $cols[] = 'webkul_ess_ps__Prestashop_Shop_Id__c';
            }
            //product Field Mapping
            $field_map = json_decode(Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP'));
            if (isset($field_map) && !empty($field_map)) {
                foreach ($field_map as $map) {
                    $sf_field_name = $map->sf_field;

                    if (!in_array($sf_field_name, $cols)) {
                        $cols[] = $sf_field_name;
                    }
                }
            }
            $cols = implode(', ', $cols);

            $query = "SELECT $cols FROM Product2
            WHERE Id = '" . pSQL($sfIdProduct) . "'";

            $response = WkSalesForceREST::getSObject($query);

            return json_decode(json_encode($response[0]), true);
        } catch (Exception $e) {
        }

        return false;
    }

    /**
     * Insert/Update Imported product in PS Database
     *
     * @param Array $response Details of Product to insert/Update
     * @param [type] $price Price of product
     * @param [type] $prestaProductId Optional: PrestaShop product id (For update only)
     *
     * @return void
     */
    public function createPrestashopProductBySFProduct($response, $price, $prestaProductId = null)
    {

        if ($response) {
            $objProduct = new Product();

            $objProduct->name = array();
            if (isset($prestaProductId) && $prestaProductId != null) {
                $objProduct->id = $prestaProductId;
            }

            $objProduct->description = array();
            $objProduct->link_rewrite = array();
            $root = Category::getRootCategory();

            foreach (Language::getLanguages(true) as $lang) {
                $objProduct->name[$lang['id_lang']] = $response['Name'];
                $objProduct->link_rewrite[$lang['id_lang']] = Tools::link_rewrite($response['Name']);
                if (array_key_exists('Description', $response)) {
                    $objProduct->description[$lang['id_lang']] = $response['Description'];
                }
            }

            if (array_key_exists('IsActive', $response)) {
                $objProduct->active = $response['IsActive'];
            }
            if (array_key_exists('webkul_ess_ps__Ean13__c', $response)) {
                if (Validate::isEan13($response['webkul_ess_ps__Ean13__c'])) {
                    $objProduct->ean13 = $response['webkul_ess_ps__Ean13__c'];
                }
            }
            if (array_key_exists('webkul_ess_ps__ISBN__c', $response)) {
                if (Validate::isIsbn($response['webkul_ess_ps__ISBN__c'])) {
                    $objProduct->isbn = $response['webkul_ess_ps__ISBN__c'];
                }
            }
            if (array_key_exists('webkul_ess_ps__Reference__c', $response)) {
                if (Validate::isReference($response['webkul_ess_ps__Reference__c'])) {
                    $objProduct->reference = $response['webkul_ess_ps__Reference__c'];
                }
            }
            if (array_key_exists('webkul_ess_ps__UPC__c', $response)) {
                if (Validate::isUpc($response['webkul_ess_ps__UPC__c'])) {
                    $objProduct->upc = $response['webkul_ess_ps__UPC__c'];
                }
            }
            if (array_key_exists('webkul_ess_ps__Product_Width__c', $response)) {
                $objProduct->width = $response['webkul_ess_ps__Product_Width__c'];
            }
            if (array_key_exists('webkul_ess_ps__Product_Height__c', $response)) {
                $objProduct->height = $response['webkul_ess_ps__Product_Height__c'];
            }
            if (array_key_exists('webkul_ess_ps__Product_Length__c', $response)) {
                $objProduct->depth = $response['webkul_ess_ps__Product_Length__c'];
            }
            if (array_key_exists('webkul_ess_ps__Product_weight__c', $response)) {
                $objProduct->weight = $response['webkul_ess_ps__Product_weight__c'];
            }
            if (array_key_exists('webkul_ess_ps__Prestashop_Shop_Id__c', $response)) {
                $objProduct->id_shop_default = (int) $response['webkul_ess_ps__Prestashop_Shop_Id__c'];
            } else {
                $objProduct->id_shop_default = Context::getContext()->shop->id;
            }
            $objProduct->indexed = 1;
            $objProduct->condition = 'new';
            $objProduct->price = $price;
            $objProduct->id_category_default = $root->id;

            //product Field Mapping
            $field_map = json_decode(Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP'));
            if (isset($field_map) && !empty($field_map)) {
                foreach ($field_map as $map) {

                    $sf_field_name = $map->sf_field;
                    $ps_field_name = $map->ps_field;
                    if (array_key_exists($sf_field_name, $response)) {
                        if ($ps_field_name == 'ean13') {
                            if (Validate::isEan13($response[$sf_field_name])) {
                                $objProduct->ean13 = $response[$sf_field_name];
                            }
                        } elseif ($ps_field_name == 'reference') {
                            if (Validate::isReference($response[$sf_field_name])) {
                                $objProduct->reference = $response[$sf_field_name];
                            }
                        } elseif ($ps_field_name == 'isbn') {
                            if (Validate::isIsbn($response[$sf_field_name])) {
                                $objProduct->isbn = $response[$sf_field_name];
                            }
                        } elseif ($ps_field_name == 'upc') {
                            if (Validate::isUpc($response[$sf_field_name])) {
                                $objProduct->upc = $response[$sf_field_name];
                            }
                        } else {
                            $objProduct->$ps_field_name = $response[$sf_field_name];
                        }
                    }
                }
            }

            $obj_tax = new TaxRulesGroup(1);
            if ($obj_tax->active == 0) {
                $objProduct->id_tax_rules_group = 0;
            } else {
                $objProduct->id_tax_rules_group = 1;
            }

            if (isset($prestaProductId) && $prestaProductId != null) {
                $objProduct->update();
            } else {
                $objProduct->save();
            }

            if ($objProduct->id) {
                $objProduct->updateCategories(array($root->id));
                StockAvailable::updateQuantity($objProduct->id, null, 2147483647);
                return $objProduct->id;
            }
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $psIdProduct
     * @param [type] $idImage
     *
     * @return void
     */
    public function createProductImage($psIdProduct, $idImage)
    {

        $image_dir = _PS_MODULE_DIR_ . 'salesforceconnector/views/img/salesforce/';
        $image_data = WkSalesForceREST::getImageFromSalesForce($idImage);

        if (isset($image_data->Body)) {
            $data = WkSalesForceREST::getObjectImage($image_data->Body);

            if ($image_data) {
                $imgPath = $image_dir . $idImage . '.' . $image_data->Type;
                $isImgCreated = file_put_contents($imgPath, $data);

                if ($isImgCreated) {
                    $image_obj = new Image();
                    $image_obj->id_product = $psIdProduct;
                    $image_obj->position = 0;
                    $image_obj->cover = 1;
                    $image_obj->add();
                    $newPath = $image_obj->getPathForCreation();
                    $imagesTypes = ImageType::getImagesTypes('products');

                    foreach ($imagesTypes as $image_type) {
                        ImageManager::resize(
                            $imgPath,
                            $newPath . '-' . $image_type['name'] . '.jpg',
                            $image_type['width'],
                            $image_type['height']
                        );
                    }
                    ImageManager::resize($imgPath, $newPath . '.jpg');
                } else {
                    return false;
                }
            }
        }

        return true;
    }

    public function updateProductIdOnSalesForce($psIdProduct, $sfProductId)
    {
        $sObject = new stdclass();
        $sObject->Id = $sfProductId;
        $sObject->webkul_ess_ps__Prestashop_Product_ID__c = $psIdProduct;
        try {

            $query = "SELECT Id FROM Product2 WHERE Id='" . $sfProductId . "'";
            $productDetails = WkSalesForceREST::getSObject($query);

            if (isset($productDetails[0]) && isset($productDetails[0]->Id)) {
                $productId = $productDetails[0]->Id;
            }

            if (isset($productDetails) && !$productDetails) {
                $productDetails = WkSalesForceREST::insertSObject('Product2', json_encode($sObject));
                if (isset($productDetails[0]->errorCode)) {
                    $result['response'][$psIdProduct]['isError'] = 1;
                    $result['response'][$psIdProduct]['errorMsg'] = $productDetails[0]->message;
                    $logmsg = ' ERROR ' . $productDetails[0]->message;
                } else {
                    $productId = $productDetails;
                    $logmsg = ' INFO Product Exported Presta ID: ' . $psIdProduct . ' Salesforce ID: ' . $productId;
                }
            } else {
                $updatedcproductDetails = WkSalesForceREST::updateSObject('Product2', $productId, json_encode($sObject));
                if (is_array($updatedcproductDetails)) {
                    $logmsg = $updatedcproductDetails[0];
                } else {
                    $logmsg = ' INFO Product Exported Presta ID: ' . $psIdProduct . ' Salesforce ID: ' . $productId;
                }

            }

            if (isset($productId)) {
                $result['response'][$psIdProduct]['sfProductId'] = $productId;
            }
            $result['response'][$psIdProduct]['id_product'] = $psIdProduct;
            $result['response'][$psIdProduct]['status'] = 'Success';
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Debug', $logmsg);
        }
        WkSalesForceREST::createLog('product', __LINE__ . ' ' . $logmsg);
    }

    public function getProductMapBySfField($sfField)
    {
        $status_map = Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP');
        if ($status_map) {
            $status_map = json_decode($status_map, true);
            foreach ($status_map as $status) {
                if ($status['sf_field'] == $sfField) {
                    return $status['ps_field'];
                }
            }
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param boolean $id_lang language id
     *
     * @return void
     */

    public function getFieldsMap($id_lang = false)
    {
        $product_field_map = json_decode(Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP'), true);

        if ($product_field_map) {

            return $product_field_map;
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $psField prestashop Field
     * @param [type] $sfField salesforce Field
     *
     * @return void
     */

    public function saveProductStatusMap($psField, $sfField)
    {
        $status_map = Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP');
        if ($status_map) {
            $status_map = json_decode($status_map, true);
            $index = count($status_map);
            $status_map[$index] = array('ps_field' => $psField, 'sf_field' => $sfField);
            Configuration::updateGlobalValue('WK_SALESFORCE_PRODUCT_FIELD_MAP', json_encode($status_map));
        } else {
            Configuration::updateGlobalValue(
                'WK_SALESFORCE_PRODUCT_FIELD_MAP',
                json_encode(array(array('ps_field' => $psField, 'sf_field' => $sfField)))
            );
        }
    }

    //Get Product table columns name.
    public function getProductsFieldsMap($id_lang = false)
    {

        $products_field_map = Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP');
        $status_map = json_decode($products_field_map, true);

        if (!empty($status_map)) {
            $productFields = array_column($status_map, 'ps_field');
        }

        $database = Db::getInstance()->executeS('SELECT DATABASE()');
        $data_base_name = $database[0]['DATABASE()'];

        $sql = 'SHOW COLUMNS From ' . _DB_PREFIX_ . 'product';
        $productsFields = Db::getInstance()->executeS($sql);

        $sql1 = 'SHOW COLUMNS From ' . _DB_PREFIX_ . 'product_lang';
        $productsFields1 = Db::getInstance()->executeS($sql1);

        $productFilesList = array_merge($productsFields, $productsFields1);

        foreach ($productFilesList as $field) {
            if (isset($productFields) && !empty($productFields)) {
                if ($field['Extra'] != "auto_increment" && !in_array($field['Field'], $productFields)) {

                    $fields[] = $field;
                }
            } else {
                if ($field['Extra'] != "auto_increment") {
                    $fields[] = $field;
                }
            }
        }

        return $fields;
    }

    public function getSalesForceProductList()
    {
        $products_field_map = Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP');
        $status_map = json_decode($products_field_map, true);
        if (!empty($status_map)) {
            $SfFields = array_column($status_map, 'sf_field');
        }

        $status_list = array();
        $fields = WkSalesForceREST::getObjectDescription('Product2');

        if ($fields) {
            foreach ($fields as $key => $column) {
                if (isset($SfFields) && !empty($SfFields)) {
                    if ($column->updateable && $column->type != 'reference' && !in_array($column->name, $SfFields)) {

                        $status_list[$key]['name'] = $column->label . ' [' . $column->name . '] [' . $column->type . ']';
                        $status_list[$key]['value'] = $column->name;
                    }
                } else {
                    if ($column->updateable && $column->type != 'reference') {
                        $status_list[$key]['name'] = $column->label . ' [' . $column->name . '] [' . $column->type . ']';
                        $status_list[$key]['value'] = $column->name;
                    }
                }
            }
        }

        return $status_list;
    }

    /**
     * Undocumented function
     *
     * @param [type] $sfField salesforce Fields
     *
     * @return void
     */

    public function deleteProductMapBySfField($sfField)
    {
        $pro_field_map = json_decode(Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP'), true);
        if ($pro_field_map) {
            foreach ($pro_field_map as $key => $map) {
                if ($map['sf_field'] == $sfField) {
                    unset($pro_field_map[$key]);
                    $pro_field_map = array_values($pro_field_map);
                    if (empty($pro_field_map)) {
                        Configuration::updateGlobalValue('WK_SALESFORCE_PRODUCT_FIELD_MAP', '');
                    } else {
                        Configuration::updateGlobalValue('WK_SALESFORCE_PRODUCT_FIELD_MAP', json_encode($pro_field_map));
                    }

                    return true;
                }
            }
        }

        return false;
    }
}
