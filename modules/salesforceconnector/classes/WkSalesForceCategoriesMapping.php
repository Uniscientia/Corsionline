<?php

/**
 * Category Mapping Class
 *
 * @category   Connector
 * @package    WkSalesForceCategoriesMapping
 * @subpackage SalesForceConnector
 * @author     Webkul software private limited <support@webkul.com>
 * @copyright  2010 Webkul software, Inc. All rights reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @version    v3.2
 * @link       Technical Support:  Forum - https://webkul.uvdesk.com/
 **/
class WkSalesForceCategoriesMapping extends ObjectModel
{
    public $id;
    public $id_shop;
    public $presta_cat_id;
    public $salesforce_cat_id;
    public $date_upd;

    public static $definition = array(
        'table' => 'wk_salesforce_categories_mapping',
        'primary' => 'id',
        'fields' => array(
            'presta_cat_id' => array('type' => self::TYPE_INT),
            'id_shop' => array('type' => self::TYPE_INT),
            'salesforce_cat_id' => array('type' => self::TYPE_STRING),
            // 'date_add' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat', 'required' => false),
            'date_upd' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat', 'required' => false),
        ),
    );

    /**
     * Undocumented function
     *
     * @param integer $psCatId prestashop category id
     *
     * @return void
     */
    public function getDataByPsCatId($psCatId)
    {
        if ($psCatId) {
            return DB::getInstance()->getRow(
                'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_categories_mapping`
                WHERE `presta_cat_id` = ' . (int) $psCatId
            );
        }
        return false;
    }

    /**
     * Function to get Salesforce Category Id from mapping table.
     *
     * @param [type] $psCatId Prestashop Categpory Id
     *
     * @return void
     */
    public function getSalesForceIdByPsCatId($psCatId)
    {
        if ($psCatId) {
            return DB::getInstance()->getValue(
                'SELECT `salesforce_cat_id`
                FROM `' . _DB_PREFIX_ . 'wk_salesforce_categories_mapping`
                WHERE `presta_cat_id` = ' . (int) $psCatId
            );
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $categoryId actegory id
     *
     * @return void
     */
    public function getCategoryDataById($categoryId, $prestaCategoryShopId = 0)
    {
        // echo'prestaCategoryShopId = '.$prestaCategoryShopId;die;
        $prestaCategoryShopId = 1;
        $idLang = Configuration::get('PS_LANG_DEFAULT');

        if ($idLang) {
            $query = 'SELECT pscl.`name` AS `name`, psc.`id_parent` AS `id_parent`, psc.`id_category` AS `id_category`, cash.`id_shop` as `id_shop`, pscl.`description` AS `description`, pscl.`link_rewrite` AS `link_rewrite` FROM `' . _DB_PREFIX_ . 'category` AS psc
            JOIN `' . _DB_PREFIX_ . 'category_shop` AS cash
            ON (
                psc.`id_category` = cash.`id_category` AND cash.`id_shop` = 1
            )
            JOIN `' . _DB_PREFIX_ . 'category_lang` AS pscl ON (
                    pscl.`id_shop` = cash.`id_shop` AND
                    psc.`id_category` = pscl.`id_category` AND
            pscl.`id_lang` = ' . (int) $idLang . '  )
            LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_categories_mapping` AS sfcm ON sfcm.`presta_cat_id`=pscl.`id_category`
            WHERE';
            if (isset($categoryId) && is_array($categoryId)) {
                $query .= ' psc.`id_category` IN( ' . implode(',', $categoryId) . ')';
            } else {
                $query .= ' psc.`id_category`= ' . $categoryId;
            }
            if (MULTI_SHOP == 'T') {
                if (!empty($prestaCategoryShopId)) {
                    $query .= ' AND cash.`id_shop` = ' . $prestaCategoryShopId;
                }
            }

            $query .= ' AND psc.`id_parent` != 0 ORDER BY psc.`id_parent` ASC, psc.`id_category` ASC ';
            //AND sfcm.presta_cat_id IS NULL

            return Db::getInstance()->executeS($query);
        }
        return false;
    }

    /**
     * Function for getting categories that are not yet synchronized.
     *
     * @return void
     */
    public function getCategoriesByFilterValue($filters = array())
    {
        $idLang = Configuration::get('PS_LANG_DEFAULT');

        if ($idLang) {
            if (MULTI_SHOP == 'T') {
                $query = 'SELECT
                    pscl.`name` AS `name`,
                    psc.`id_parent` AS `id_parent`,
                    psc.`id_category` AS `id_category`,
                    pscl.`description` AS `description`,
                    pscl.`link_rewrite` AS `link_rewrite`,
                    pscl.`id_shop`
                    FROM
                        `' . _DB_PREFIX_ . 'category_lang` AS pscl
                    JOIN `' . _DB_PREFIX_ . 'category` AS psc
                    ON
                        (
                            psc.`id_category` = pscl.`id_category`
                        )
                    LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_categories_mapping` AS sfcm
                    ON
                        (
                            sfcm.presta_cat_id = pscl.id_category AND sfcm.`id_shop` = pscl.`id_shop`
                        )
                    WHERE pscl.id_lang = 1';
            } else {
                $query = 'SELECT pscl.`name` AS `name`, psc.`id_parent` AS `id_parent`, psc.`id_category` AS `id_category`, pscl.`description` AS `description`, pscl.`link_rewrite` AS `link_rewrite` FROM `' . _DB_PREFIX_ . 'category` AS psc
                JOIN `' . _DB_PREFIX_ . 'category_shop` AS cash
                ON (
                    psc.`id_category` = cash.`id_category` AND cash.`id_shop` = 1
                )
                JOIN `' . _DB_PREFIX_ . 'category_lang` AS pscl ON (
                        pscl.`id_shop` = cash.`id_shop` AND
                        psc.`id_category` = pscl.`id_category` AND
                pscl.`id_lang` = ' . (int) $idLang . '  )
                WHERE psc.`id_parent` != 0 AND  pscl.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT');
            }
            foreach ($filters as $key => $value) {
                if (strcmp($key, 'salesforcecategorieswk_salesforce_categories_mappingFilter_a!map_error') == 0) {
                    if (strcmp($value, 'Unsynced') == 0) {
                        $query .= ' AND sfcm.`salesforce_cat_id` IS NULL OR sfcm.`salesforce_cat_id` = ""';
                    }

                    if (strcmp($value, 'Synced') == 0) {
                        $query .= ' AND sfcm.`salesforce_cat_id` IS NOT NULL AND sfcm.`salesforce_cat_id` != ""';
                    }

                    if (strcmp($value, 'Error') == 0) {
                        $query .= ' AND sfcm.`map_error` IS NOT NULL AND sfcm.`map_error` != ""';
                    }

                }
            }
            $query .= '  ORDER BY `pscl`.`id_category` ASC';

            return (Db::getInstance()->executeS($query));
        }
        return false;
    }

    /**
     * Function to get specific category linked to product
     *
     * @param [type] $productIds productids
     *
     * @return void
     */
    public static function getCategoryByProductId($productIds)
    {
        $query = 'SELECT psc.`id_category` AS `id_category`, pscl.`name`,pscl.`description`, pscat.`id_parent`, pscl.`link_rewrite`, pscl.`id_shop` FROM `' . _DB_PREFIX_ . 'category_product` AS psc
            JOIN `' . _DB_PREFIX_ . 'category_lang` AS pscl ON(pscl.`id_category` = psc.`id_category`)
            JOIN `' . _DB_PREFIX_ . 'category` AS pscat ON (pscat.`id_category`= psc.`id_category`)
            WHERE psc.`id_product` IN (' . $productIds . ' ) AND  pscl.`id_shop` IN (SELECT `id_shop` FROM `' . _DB_PREFIX_ . 'product_shop` WHERE `id_product` IN (' . $productIds . ' ) ) GROUP BY psc.`id_category`';
    }

    /**
     * Function for creating categories at salesforce end.
     *
     * @param array $productDatas product data
     *
     * @return void
     */
    public static function checkAndCreateCategoryBulk($productDatas)
    {

        $result = array('isError' => 0);
        $productIds = '';
        if (is_array($productDatas)) {
            if (isset($productDatas['id_product'])) {
                $productIds = $productDatas['id_product'];
            } else {
                foreach ($productDatas as $i => $productData) {
                    if ($i == count($productDatas) - 1) {
                        $productIds .= $productData['id_product'];
                    } else {
                        $productIds .= $productData['id_product'] . ',';
                    }
                }
            }
        }
        if (isset($productIds) && !empty($productIds)) {
            //get Product specific categories
            $categoryList = self::getCategoryByProductId($productIds);
        }
        //commenting these as they are fetching all the categories of store
        $objCategoriesMapping = new WkSalesForceCategoriesMapping();
        // $categoryList = $objCategoriesMapping->getCategoriesByFilterValue();

        if (isset($categoryList) && !empty($categoryList) && is_array($categoryList)) {
            $chunkSize = 200;
            // divide category list into 200 size for salesforce bulk API
            $categoryList = array_chunk($categoryList, $chunkSize);
            foreach ($categoryList as $category) {

                $response = $objCategoriesMapping->createOrUpdateCategoryBulk(
                    $category
                );
                if ($response['status'] == 'Failed') {
                    foreach ($category as $cat) {

                        $result['errorMsg'] = $response['response'][$cat['id_category']]['msg'];
                        $result['isError'] = 1;
                    }
                }
            }
        }

        return $result;
    }

    /**
     * Function for adding categories to salesforce
     *
     * @param [type] $categoryList category list
     *
     * @return void
     */
    public function createOrUpdateCategoryBulk($categoryList)
    {
        $result = array(
            'response' => array(),
            'status' => 'Success',
            'total' => 0,
        );

        $objSfModule = new SalesforceConnector();
        $objCategoriesMapping = new WkSalesForceCategoriesMapping();
        $categoryRespose = $objCategoriesMapping->createOrUpdateCategoryBulkAPI(
            $categoryList
        );

        $sObjectList = array(); // list of successful created or updated categories parent list
        $categoryBulkData = array();
        $currentDateTime = date('Y-m-d H:i:s');

        foreach ($categoryList as $categoryKey => $category) {
            $idCategory = $category['id_category'];
            $result['response'][$idCategory]['id_category'] = $idCategory;
            $result['response'][$idCategory]['name'] = $category['name'];
            if (isset($categoryRespose['response'][$idCategory]['isError']) && $categoryRespose['response'][$idCategory]['isError'] == 1) {
                $result['response'][$idCategory]['status'] = 'Failed';
                $result['status'] = 'Failed';
            } else {
                $result['response'][$idCategory]['status'] = 'Success';
            }
            if ($result['response'][$idCategory]['status'] == 'Success') {
                // create category map
                if (MULTI_SHOP == 'T') {
                    $categoryBulkData = array(
                        'presta_cat_id' => $idCategory,
                        'salesforce_cat_id' => $categoryRespose['response'][$idCategory]['sfCategoryId'],
                        'id_shop' => $category['id_shop'],
                        'map_error' => '',
                        'date_upd' => $currentDateTime,
                    );
                } else {
                    $categoryBulkData = array(
                        'presta_cat_id' => $idCategory,
                        'salesforce_cat_id' => $categoryRespose['response'][$idCategory]['sfCategoryId'],
                        'id_shop' => Configuration::get('PS_SHOP_DEFAULT'),
                        'map_error' => '',
                        'date_upd' => $currentDateTime,
                    );
                }

                $result['response'][$idCategory]['sfCategoryId'] = $categoryRespose['response'][$idCategory]['sfCategoryId'];
                $result['response'][$idCategory]['msg'] = $objSfModule->l(
                    'Category created successfully.',
                    'WkSalesForceCategoriesMapping'
                );

                // check and create parent category list
                if (
                    $category['id_parent']
                    && array_key_exists($category['id_parent'], $result)
                ) {
                    if (array_key_exists('sfCategoryId', $result[$category['id_parent']])) {
                        $sObject = new stdclass();
                        $sObject->webkul_ess_ps__Parent_Category__c = $result[$category['id_parent']]['sfCategoryId'];
                        $sObject->webkul_ess_ps__Category_ID__c = $idCategory;
                    }
                }
            } elseif (isset($categoryRespose['response'][$idCategory]['errorMsg'])) {
                $categoryBulkData = array(
                    'presta_cat_id' => $idCategory,
                    'salesforce_cat_id' => '',
                    'id_shop' => $category['id_shop'],
                    'map_error' => $categoryRespose['response'][$idCategory]['errorMsg'],
                    'date_upd' => $currentDateTime,
                );
                $result['status'] = 'Failed';
                $result['response'][$idCategory]['status'] = 'Failed';
                $result['response'][$idCategory]['msg'] = $categoryRespose['response'][$idCategory]['errorMsg'];
            }
            // insert category mapping data
            if (!empty($categoryBulkData)) {
                $objCategoriesMapping->addCategoryDataMapping($categoryBulkData);
            }
        }

        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $categoryId category id
     *
     * @return void
     */
    public function deleteMappingFromCategory($categoryId)
    {
        $result = Db::getInstance()->getValue(
            'DELETE FROM `' . _DB_PREFIX_ . 'wk_salesforce_categories_mapping`
            WHERE `presta_cat_id` = ' . $categoryId
        );
    }

    /**
     * Undocumented function
     *
     * @param [type] $categoryList category list
     *
     * @return void
     */
    public function createOrUpdateCategoryBulkAPI($categoryList)
    {

        $imageExist = false;
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }

        $sObjectList = array();
        $link = new Link();
        $result = array('isError' => 0);
        foreach ($categoryList as $category) {
            $reqArr = $mediaLink = [];
            $sObject = new stdclass();
            $sObject->Name = $category['name'];
            //$sObject->webkul_ess_ps__Category_ID__c = $category['id_category'];
            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                $sObject->CurrencyIsoCode = $corporateCurrency;
            }
            if ($category['description']) {

                $sObject->webkul_ess_ps__Category_Description__c = strip_tags($category['description']);
            }
            if ($category)

            // check is category image available
            {
                if (file_exists(_PS_CAT_IMG_DIR_ . (int) $category['id_category'] . '.jpg')) {
                    // create categoru image link
                    $imageLink = $link->getCatImageLink(
                        $category['link_rewrite'],
                        $category['id_category']
                    );

                    if ($imageLink) {
                        $saveImageToFile = Configuration::get('WK_SALESFORCE_SAVE_IMAGE_TO_FILE');
                        $idImage = WkSalesForceREST::uploadImageToSalesForceFile($category['name'], $category['id_category'], $imageLink, $reqArr);
                        if ($idImage === true) {
                            $sObject->webkul_ess_ps__Category_Image_ID__c = '@{image_' . $category['id_category'] . '.id}';
                        } elseif (!empty($idImage)) {
                            $imageExist = true;
                            $sObject->webkul_ess_ps__Category_Image_ID__c = $idImage;
                        }
                    }
                }
            }

            $sObjectList[] = $sObject;

            try {
                if (MULTI_SHOP == "T") {
                    $query = "SELECT Id FROM webkul_ess_ps__Category__c WHERE webkul_ess_ps__Category_ID__c = " . $category['id_category'] . " AND webkul_ess_ps__Prestashop_Shop_Id__c=" . $category['id_shop'];
                    $catExists = WkSalesForceREST::getSObject($query);

                    if (isset($catExists[0]) && isset($catExists[0]->Id)) {
                        $catIdExist = $catExists[0]->Id;
                    }
                    $sObject->webkul_ess_ps__Category_ID__c = $category['id_category'];
                    $sObject->webkul_ess_ps__Prestashop_Shop_Id__c = $category['id_shop'];

                    $reqArr[] = [
                        'method' => isset($catIdExist) ? 'PATCH' : 'POST',
                        'referenceId' => (string) $category['id_category'],
                        'url' => isset($catIdExist) ? '/services/data/v46.0/sobjects/webkul_ess_ps__Category__c/Id/' . $catIdExist . '' : '/services/data/v46.0/sobjects/webkul_ess_ps__Category__c/',
                        'body' => $sObject,

                    ];
                } else {
                    $reqArr[] = [
                        'method' => 'PATCH',
                        'referenceId' => $category['id_category'],
                        'url' => '/services/data/v46.0/sobjects/webkul_ess_ps__Category__c/webkul_ess_ps__Category_ID__c/' . $category['id_category'],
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
                        $category['id_category'] .
                        ".id}'",
                    ];
                    $reqArr[] = [
                        'method' => 'POST',
                        'referenceId' => 'imagelink_' . $category['id_category'],
                        'url' => '/services/data/v46.0/sobjects/ContentDocumentLink',
                        'body' => [
                            'LinkedEntityId' => '@{' . $category['id_category'] . '.id}',
                            'ShareType' => 'I',
                            'Visibility' => 'AllUsers',
                            'ContentDocumentId' => '@{contDoc.records[0].ContentDocumentId}',
                        ],
                    ];
                }

                $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);
                foreach ($response->compositeResponse as $resultData) {
                    if ($resultData->referenceId == $category['id_category']) {
                        if (isset($resultData->body->success) && $resultData->body->success) {
                            $logmsg = ' INFO Category Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $resultData->body->id;
                            $sfCatId = 0;
                            $sfCatId = $resultData->body->id;
                            $result['response'][$category['id_category']]['sfCategoryId'] = $sfCatId;
                            $result['response'][$category['id_category']]['status'] = 'Success';
                        } else {
                            $result['response'][$category['id_category']]['isError'] = 1;
                            $result['response'][$category['id_category']]['errorMsg']
                            = isset($resultData->body[0]->message) ? $resultData->body[0]->message : ': Error In Category Sync';
                            $result['response'][$category['id_category']]['status'] = 'Failed';
                            $logmsg = ' ERROR ' . $result['response'][$category['id_category']]['errorMsg'];
                        }
                        WkSalesForceREST::createLog('Category', $logmsg);
                    }
                }
                $result['response'][$category['id_category']]['id_category'] = $category['id_category'];
                $result['response'][$category['id_category']]['name'] = $category['name'];
            } catch (Exception $e) {
                $result['response'][$category['id_category']]['isError'] = 1;
                $result['response'][$category['id_category']]['errorMsg'] = $e->getMessage();
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }
        }
        return $result;
    }

    /**
     * Function used to insert category mapping data in our Mapping table
     *
     * @param object $categoryBulkData category mapping data
     *
     * @return void
     */
    public function addCategoryDataMapping($categoryBulkData)
    {
        $isExist = Db::getInstance()->getRow(
            'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_categories_mapping`
            WHERE `presta_cat_id` = "' . $categoryBulkData["presta_cat_id"] . '" AND `id_shop` =' . $categoryBulkData['id_shop']
        );
        if (isset($isExist) && $isExist) {
            Db::getInstance()->update(
                'wk_salesforce_categories_mapping',
                $categoryBulkData,
                '`presta_cat_id` = "' . (int) $isExist['presta_cat_id'] . '" AND `id_shop` =' . $categoryBulkData['id_shop']
            );
        } else {
            Db::getInstance()->insert(
                'wk_salesforce_categories_mapping',
                $categoryBulkData
            );
        }
    }

    /**
     * Function for creating/updating category on salesforce.
     *
     * @param integer $idCategory category id
     * @param string  $idLang     language
     * @param integer $mapId      mapping table id
     * @param boolean $isFile     file
     *
     * @return void
     */
    public function createOrUpdateCategory($idCategory, $idLang, $mapId = 0, $isFile = false)
    {

        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }
        $imageExist = false;
        $reqArr = $mediaLink = [];
        $result = array('isError' => 0);
        $salesforceParentCatId = 0;

        $objCategory = new Category(
            $idCategory,
            $idLang
        );
        if ($objCategory->id_parent) {
            $objCategoriesMapping = new WkSalesForceCategoriesMapping();
            $salesforceParentCatId = $objCategoriesMapping->getSalesForceIdByPsCatId($objCategory->id_parent);
        }

        try {
            $sObject = new stdclass();
            $sObject->Name = $objCategory->name;
            // $sObject->webkul_ess_ps__Category_ID__c = $idCategory;

            if (!empty($objCategory->id_shop)) {
                $id_shop = $objCategory->id_shop;
            } else {
                $id_shop = 1;
            }
            if (MULTI_SHOP == 'T') {
                $sObject->webkul_ess_ps__Prestashop_Shop_ID__c = $id_shop;
            }
            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                $sObject->CurrencyIsoCode = $corporateCurrency;
            }

            if ($objCategory->description) {

                $sObject->webkul_ess_ps__Category_Description__c = strip_tags($objCategory->description);
            }

            if ($salesforceParentCatId) {
                $sObject->webkul_ess_ps__Parent_Category__c = $salesforceParentCatId;
            }
            $saveImageToFile = Configuration::get('WK_SALESFORCE_SAVE_IMAGE_TO_FILE');
            // check is category image available

            if ($objCategory->id_image) {
                if (file_exists(_PS_CAT_IMG_DIR_ . (int) $objCategory->id_category . '.jpg')) {
                    // create categoru image link
                    $link = new Link();
                    $imageLink = $link->getCatImageLink(
                        $objCategory->link_rewrite,
                        $objCategory->id_image
                    );

                    if ($imageLink) {
                        $idImage = WkSalesForceREST::uploadImageToSalesForceFile($objCategory->name, $objCategory->id_category, $imageLink, $reqArr);

                        if ($idImage === true) {
                            $sObject->webkul_ess_ps__Category_Image_ID__c = '@{image_' . $objCategory->id_category . '.id}';
                        } elseif (!empty($idImage)) {
                            $imageExist = true;
                            $sObject->webkul_ess_ps__Category_Image_ID__c = $idImage;
                        }
                    }
                }
            } elseif ($isFile && (isset($_FILES['category']))) {

                $idImage = WkSalesForceREST::uploadImageToSalesForceFile($objCategory->name, $objCategory->id_category, false, $reqArr, $_FILES['category']);

                if ($idImage === true) {
                    $sObject->webkul_ess_ps__Category_Image_ID__c = '@{image_' . $objCategory->id_category . '.id}';
                } elseif (!empty($idImage)) {
                    $imageExist = true;
                    $sObject->webkul_ess_ps__Category_Image_ID__c = $idImage;
                }
            }

            try {

                $reqArr[] = [
                    'method' => 'PATCH',
                    'referenceId' => $idCategory,
                    'url' => '/services/data/v46.0/sobjects/webkul_ess_ps__Category__c/webkul_ess_ps__Category_ID__c/' . $idCategory,
                    'body' => $sObject,
                ];
                if (isset($saveImageToFile) && $saveImageToFile) {
                    $reqArr[] = [
                        'method' => 'GET',
                        'referenceId' => 'contDoc',
                        'url' => $imageExist ?
                        "/services/data/v46.0/query/?q=SELECT+ContentDocumentId+FROM+ContentVersion+WHERE+Id+=+'" .
                        $idImage .
                        "'" :
                        "/services/data/v46.0/query/?q=SELECT+ContentDocumentId+FROM+ContentVersion+WHERE+Id+=+'@{image_" .
                        $idCategory .
                        ".id}'",
                    ];
                    $reqArr[] = [
                        'method' => 'POST',
                        'referenceId' => 'imagelink_' . $idCategory,
                        'url' => '/services/data/v46.0/sobjects/ContentDocumentLink',
                        'body' => [
                            'LinkedEntityId' => '@{' . $idCategory . '.id}',
                            'ShareType' => 'I',
                            'Visibility' => 'AllUsers',
                            'ContentDocumentId' => '@{contDoc.records[0].ContentDocumentId}',
                        ],
                    ];
                }
                $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);
                $categoryId = 0;
                foreach ($response->compositeResponse as $resultData) {

                    if (isset($resultData->body->success) && $resultData->body->success) {
                        if ($resultData->referenceId == $idCategory) {
                            $categoryId = $resultData->body->id;
                            $result['response'][$idCategory]['sfCategoryId'] = $categoryId;
                            $result['response'][$idCategory]['status'] = 'Success';
                            $logmsg = ' INFO category Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $categoryId;
                        }
                    } else {
                        $result['response'][$idCategory]['isError'] = 1;
                        $result['response'][$idCategory]['errorMsg']
                        = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Category Sync';
                        $result['response'][$idCategory]['status'] = 'Failed';
                        $logmsg = ' ERROR ' . $result['response'][$idCategory]['errorMsg'];
                    }
                    WkSalesForceREST::createLog('Category', $logmsg);
                }

                $result['response'][$objCategory->id]['id_category'] = $objCategory->id;
                $result['response'][$objCategory->id]['name'] = $objCategory->name;

                //save details in DB, after checking if not already exist

                $resultDB = DB::getInstance()->getRow(
                    'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_categories_mapping`
                    WHERE `presta_cat_id` = ' . (int) $objCategory->id
                );

                if (isset($resultDB['id'])) {
                    $objCategoriesMapping = new WkSalesForceCategoriesMapping($resultDB['id']);
                    $objCategoriesMapping->id_shop = $id_shop;
                    $objCategoriesMapping->salesforce_cat_id = $result['response'][$idCategory]['sfCategoryId'];
                    $objCategoriesMapping->presta_cat_id = $objCategory->id;

                    try {
                        $res = $objCategoriesMapping->update();
                    } catch (Exception $e) {
                        $result['isError'] = 1;
                        $result['errorMsg'] = $e->getMessage();
                        $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                        WksalesforceRest::createLog('category', $logmsg);
                    }
                } else {
                    $objCategoriesMapping = new WkSalesForceCategoriesMapping();
                    $objCategoriesMapping->id_shop = $id_shop;
                    $objCategoriesMapping->salesforce_cat_id = $result['response'][$idCategory]['sfCategoryId'];
                    $objCategoriesMapping->presta_cat_id = $objCategory->id;
                    $objCategoriesMapping->save();
                }
                // $objCategoriesMapping->save();

            } catch (Exception $e) {
                $result['isError'] = 1;
                $result['errorMsg'] = $e->getMessage();
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }
        } catch (Exception $e) {

            $result['errorMsg'] = $e->getMessage();
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Debug', $logmsg);
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type]  $idCategory category id
     * @param boolean $files      file
     *
     * @return void
     */
    public function checkAndCreateAllParentCategories($idCategory, $files = false)
    {
        $result = array(
            'id' => 0,
            'isError' => 0,
        );
        $idLang = Configuration::get('PS_LANG_DEFAULT');
        $objCategory = new Category($idCategory, $idLang, Configuration::get('PS_SHOP_DEFAULT'));
        $categories = $objCategory->getParentsCategories();

        try {
            if ($categories) {
                $categories = array_reverse($categories);

                foreach ($categories as $category) {
                    $sfCatId = $this->getSalesForceIdByPsCatId($category['id_category']);

                    if (!$sfCatId) {
                        $sfCatInfo = $this->createOrUpdateCategory(
                            $category['id_category'],
                            $idLang,
                            0,
                            $files
                        );
                        if ($sfCatInfo['isError']) {
                            $result['isError'] = 1;
                            $result['errorMsg'] = $sfCatInfo['errorMsg'];
                            return $result;
                        } else {
                        }
                    }
                }
            }
        } catch (Exception $e) {
        }

        return $result;
    }
}
