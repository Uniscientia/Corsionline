<?php

/**
 * Prestashop SalesForce Connector
 *
 * @category  SalesForceConnector
 * @package   WkSalesForceOrdersMapping
 * @author    Webkul <support@webkul.com>
 * @copyright 2010 webkul.com. All Rights Reserved.
 * @license   GNU General Public License version 2 or later; see LICENSE.txt
 * @version   3.2
 * @link      http://webkul.uvdesk.com
 */

class WkSalesForceOrdersMapping extends ObjectModel
{
    public $id;
    public $presta_order_id;
    public $salesforce_order_id;
    //public $date_add;
    public $date_upd;

    public static $definition = array(
        'table' => 'wk_salesforce_orders_mapping',
        'primary' => 'id',
        'fields' => array(
            'presta_order_id' => array('type' => self::TYPE_INT),
            'salesforce_order_id' => array('type' => self::TYPE_STRING),
            // 'date_add' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat', 'required' => false),
            'date_upd' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat', 'required' => false),
        ),
    );

    /**
     * Function to get mapping details by order id.
     *
     * @param [type] $psIdOrder prestashop order id
     *
     * @return void
     */
    public function getMappingDetailsByPsOrderId($psIdOrder)
    {
        if ($psIdOrder) {
            return DB::getInstance()->getRow(
                'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_orders_mapping`
                WHERE `presta_order_id` = ' . (int) $psIdOrder
            );
        }
        return false;
    }

    /**
     * Function to get all orders irrespective of their sync status.
     *
     * @return void
     */
    public function getOrdersByFilterValue($filters = array())
    {
        $query = 'SELECT
                    o.`reference`,
                    o.`id_order` AS `idOrder`,
                    CONCAT(c.`firstname`, " ", c.`lastname`) AS `customerName`
                    FROM `' . _DB_PREFIX_ . 'customer` AS c
                    JOIN `' . _DB_PREFIX_ . 'orders` AS o
                    ON (
                    o.`id_customer` = c.`id_customer` )
                    LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_orders_mapping` AS sfom
                    ON sfom.`presta_order_id`= o.`id_order` ';
        foreach ($filters as $key => $value) {
            if (strcmp($key, 'salesforceorderswk_salesforce_orders_mappingFilter_a!map_error') == 0) {
                if (strcmp($value, 'Unsynced') == 0) {
                    $query .= ' WHERE sfom.salesforce_order_id IS NULL OR sfom.salesforce_order_id = ""';
                }

                if (strcmp($value, 'Synced') == 0) {
                    $query .= ' WHERE sfom.salesforce_order_id IS NOT NULL AND sfom.salesforce_order_id != ""';
                }

                if (strcmp($value, 'Error') == 0) {
                    $query .= ' WHERE sfom.map_error IS NOT NULL AND a.`map_error` != ""';
                }

            }
        }
        return Db::getInstance()->executeS(
            $query
        );
    }

    public function getOrderDetailsBulk($idOrderList)
    {
        $idLang = Configuration::get('PS_LANG_DEFAULT');

        $idLang = Configuration::get('PS_LANG_DEFAULT');
        return Db::getInstance()->executeS(
            'SELECT
                orders.*,
                cm.`salesforce_account_id`,
                osl.`name` AS `order_status`,
                orders.`date_add` AS `order_date`,
                carrier.`name` AS `order_carrier_name`,
                state_invoice.`name` AS `state_invoice`,
                address_invoice.`city` AS `city_invoice`,
                state_delivery.`name` AS `state_delivery`,
                address_invoice.`phone` AS `phone_invoice`,
                address_delivery.`city` AS `city_delivery`,
                country_invoice.`name` AS `country_invoice`,
                address_delivery.`phone` AS `phone_delivery`,
                country_delivery.`name` AS `country_delivery`,
                address_invoice.`address1` AS `address1_invoice`,
                address_invoice.`address2` AS `address2_invoice`,
                address_invoice.`postcode` AS `postcode_invoice`,
                address_delivery.`address1` AS `address1_delivery`,
                address_delivery.`address2` AS `address2_delivery`,
                address_delivery.`postcode` AS `postcode_delivery`,
                sfcam_inv.`salesforce_contact_id` AS `sf_invoice_id`,
                sfcam_del.`salesforce_contact_id` AS `sf_delivery_id`
            FROM `' . _DB_PREFIX_ . 'orders` AS `orders`
            LEFT JOIN `' . _DB_PREFIX_ . 'order_state_lang` AS osl
            ON (osl.`id_order_state` = orders.`current_state`)
            LEFT JOIN `' . _DB_PREFIX_ . 'carrier` AS `carrier`
            ON (carrier.`id_carrier` = orders.`id_carrier`)
            JOIN `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping` AS `cm`
            ON (orders.`id_customer` = cm.`presta_customer_id`)
            LEFT JOIN `' . _DB_PREFIX_ . 'address` AS `address_delivery`
            ON (orders.`id_address_delivery` = address_delivery.`id_address`)
            LEFT JOIN `' . _DB_PREFIX_ . 'state` AS `state_delivery`
            ON (state_delivery.`id_state` = address_delivery.`id_state`)
            LEFT JOIN `' . _DB_PREFIX_ . 'country` AS `country_del`
            ON (address_delivery.`id_country` = country_del.`id_country`)
            LEFT JOIN `' . _DB_PREFIX_ . 'country_lang` AS `country_delivery`
            ON (
                country_delivery.`id_country` = country_del.`id_country`
                AND country_delivery.`id_lang` = ' . (int) $idLang . '
            )
            LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping` AS `sfcam_del`
            ON (address_delivery.`id_address` = sfcam_del.`presta_address_id`)
            LEFT JOIN `' . _DB_PREFIX_ . 'address` AS `address_invoice`
            ON (orders.`id_address_invoice` = address_invoice.`id_address`)
            LEFT JOIN `' . _DB_PREFIX_ . 'state` AS `state_invoice`
            ON (state_invoice.`id_state` = address_invoice.`id_state`)
            LEFT JOIN `' . _DB_PREFIX_ . 'country` AS `country_inv`
            ON (address_invoice.`id_country` = country_inv.`id_country`)
            LEFT JOIN `' . _DB_PREFIX_ . 'country_lang` AS `country_invoice`
            ON (
                country_invoice.`id_country` = country_inv.`id_country`
                AND country_invoice.`id_lang` = ' . (int) $idLang . '
            )
            LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping` AS `sfcam_inv`
            ON (address_invoice.`id_address` = sfcam_inv.`presta_address_id`)
            WHERE orders.`id_order` IN (' . $idOrderList . ')
            GROUP BY orders.`id_order`'
        );
    }

    public function getOrderCustomerDetailsBulk($idOrderList)
    {
        $idShop = Configuration::get('PS_SHOP_DEFAULT');
        if (MULTI_SHOP == 'T') {
            $sql = "SELECT c.*,o.`id_order`, a.`company`,c.`id_customer`, c.`firstname`, c.`lastname`, c.`email`
            FROM `" . _DB_PREFIX_ . "orders` AS `o`
            INNER JOIN `" . _DB_PREFIX_ . "customer` AS `c` ON (c.`id_customer` = o.`id_customer`)";

            if (Configuration::get('WK_SALESFORCE_COMPANY_ADDRESS') == 1) {
                $sql .= "INNER JOIN `" . _DB_PREFIX_ . "address` AS `a` ON (o.`id_address_delivery` = a.`id_address`)";
            } else {
                $sql .= "INNER JOIN `" . _DB_PREFIX_ . "address` AS `a` ON (o.`id_address_invoice` = a.`id_address`)";
            }

            $sql .= " WHERE  o.id_order IN (
                    SELECT MAX(`id_order`) FROM `" . _DB_PREFIX_ . "orders` WHERE `id_order` in (" . $idOrderList . ") GROUP BY `id_customer`
                )";
        } else {
            $sql = "SELECT c.*,o.`id_order`, a.`company`,c.`id_customer`, c.`firstname`, c.`lastname`, c.`email`
            FROM `" . _DB_PREFIX_ . "orders` AS `o`
            INNER JOIN `" . _DB_PREFIX_ . "customer` AS `c` ON (c.`id_customer` = o.`id_customer`)";

            if (Configuration::get('WK_SALESFORCE_COMPANY_ADDRESS') == 1) {
                $sql .= "INNER JOIN `" . _DB_PREFIX_ . "address` AS `a` ON (o.`id_address_delivery` = a.`id_address`)";
            } else {
                $sql .= "INNER JOIN `" . _DB_PREFIX_ . "address` AS `a` ON (o.`id_address_invoice` = a.`id_address`)";
            }

            $sql .= " WHERE  o.`id_shop` = " . (int) Configuration::get('PS_SHOP_DEFAULT') . " AND o.id_order IN (
                    SELECT MAX(`id_order`) FROM `" . _DB_PREFIX_ . "orders` WHERE `id_order` in (" . $idOrderList . ") GROUP BY `id_customer`
                )";
        }

        return Db::getInstance()->executeS($sql);
    }

    public function getOrderCustomersBulk($idOrderList)
    {
        $idShop = Configuration::get('PS_SHOP_DEFAULT');
        $idLang = Configuration::get('PS_LANG_DEFAULT');
        return Db::getInstance()->executeS(
            'SELECT
                address.`city`,
                address.`phone`,
                orders.`id_order`,
                address.`address1`,
                address.`address2`,
                address.`postcode`,
                state.`name` AS `state`,
                country_lang.`name` AS `country`,
                customer.`id_customer` AS `id_customer`,
                CONCAT(customer.`firstname`, " " , customer.`lastname`) AS `customer_name`
            FROM `' . _DB_PREFIX_ . 'customer` AS `customer`
            JOIN `' . _DB_PREFIX_ . 'orders` AS `orders`
            ON (customer.`id_customer` = orders.`id_customer`)
            LEFT JOIN `' . _DB_PREFIX_ . 'address` AS `address`
            ON (customer.`id_customer` = address.`id_customer`)
            LEFT JOIN `' . _DB_PREFIX_ . 'state` AS `state`
            ON (state.`id_state` = address.`id_state`)
            LEFT JOIN `' . _DB_PREFIX_ . 'country` AS `country`
            ON (address.`id_country` = country.`id_country`)
            LEFT JOIN `' . _DB_PREFIX_ . 'country_lang` AS `country_lang`
            ON (
                country_lang.`id_country` = country.`id_country`
                AND country_lang.`id_lang` = ' . (int) $idLang . '
            )
            WHERE customer.`id_customer` NOT IN (
                SELECT `presta_customer_id`
                FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`
            )
            AND orders.`id_order` IN (' . $idOrderList . ') AND orders.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . '
            GROUP BY customer.`id_customer`
            ORDER BY customer.`id_customer`'
        );
    }

    public function getOrderProductsWhoNotSync($idOrderList)
    {

        return DB::getInstance()->executeS(
            'SELECT
                od.`id_order` AS `id_order`,
                od.`product_id` AS `id_product`
            FROM `' . _DB_PREFIX_ . 'order_detail` AS od
            WHERE od.`product_id` NOT IN (
                SELECT `presta_product_id`
                FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping`
            )
            AND od.`id_order` IN (' . $idOrderList . ')
            GROUP BY od.`product_id`, od.`id_order`'
        );
    }

    public function getOrderProductsBulk($idOrderList)
    {
        $idLang = Configuration::get('PS_LANG_DEFAULT');

        if (MULTI_SHOP == 'T') {
            $query = 'SELECT psp.*,
                psp.`upc` AS `upc`,
                pspl.`name` AS `name`,
                psp.`ean13` AS `ean13`,
                psp.`width` AS `width`,
                psp.`depth` AS `depth`,
                psp.`height` AS `height`,
                psp.`weight` AS `weight`,
                psp.`active` AS `active`,
                od.`id_order` AS `id_order`,
                psp.`reference` AS `reference`,
                psp.`is_virtual` AS `is_virtual`,
                psp.`id_product` AS `id_product`,
                pspl.`description` AS `description`,
                pspl.`link_rewrite` AS `link_rewrite`,
                od.`id_shop` AS `id_shop`,
                psp.`cache_is_pack` AS `cache_is_pack`
            FROM `' . _DB_PREFIX_ . 'product` AS psp
            JOIN `' . _DB_PREFIX_ . 'product_shop` AS pssh
            ON (
                psp.`id_product` = pssh.`id_product`
            )
            JOIN `' . _DB_PREFIX_ . 'product_lang` AS pspl
            ON (
                psp.`id_product` = pspl.`id_product`
                AND pspl.`id_lang` = ' . (int) $idLang . '
                AND pspl.`id_shop`=pssh.`id_shop`

            )
            JOIN `' . _DB_PREFIX_ . 'order_detail` AS od
            ON (
                psp.`id_product` = od.`product_id`
            )
            LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` AS sfpm ON sfpm.`presta_product_id`=psp.`id_product`
            WHERE (od.`id_order` IN (' . $idOrderList . ') AND od.id_shop = pssh.`id_shop`)';
        } else {
            $query = 'SELECT psp.*,pspl.*,
            psp.`upc` AS `upc`,
            pspl.`name` AS `name`,
            pspl.`id_shop` AS `id_shop`,
            psp.`ean13` AS `ean13`,
            psp.`width` AS `width`,
            psp.`depth` AS `depth`,
            psp.`height` AS `height`,
            psp.`weight` AS `weight`,
            psp.`active` AS `active`,
            od.`id_order` AS `id_order`,
            psp.`reference` AS `reference`,
            psp.`is_virtual` AS `is_virtual`,
            psp.`id_product` AS `id_product`,
            pspl.`description` AS `description`,
            pspl.`link_rewrite` AS `link_rewrite`,
            psp.`cache_is_pack` AS `cache_is_pack`
            FROM `' . _DB_PREFIX_ . 'product` AS psp
            JOIN `' . _DB_PREFIX_ . 'product_shop` AS pssh
            ON (
                psp.`id_product` = pssh.`id_product`
            )
            JOIN `' . _DB_PREFIX_ . 'product_lang` AS pspl
            ON (
                psp.`id_product` = pspl.`id_product`
                AND pspl.`id_lang` = ' . (int) $idLang . ' AND pspl.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . '
            )
            JOIN `' . _DB_PREFIX_ . 'order_detail` AS od
            ON (
                psp.`id_product` = od.`product_id`
            )
            LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` AS sfpm ON sfpm.`presta_product_id`=psp.`id_product`
            WHERE sfpm.`presta_product_id` IS NULL AND od.`id_order` IN (' . $idOrderList . ')';
        }
        return (DB::getInstance()->executeS($query));
    }

    public function getDeletedOrderProductsBulk($idOrderList)
    {
        if ($idOrderList) {
            return DB::getInstance()->executeS(
                'SELECT
                    o.`id_order` AS `id_order`,
                    od.`product_upc` AS `upc`,
                    od.`product_name` AS `name`,
                    od.`product_ean13` AS `ean13`,
                    od.`product_weight` AS `weight`,
                    od.`product_id` AS `id_product`,
                    o.`id_currency` AS `id_currency`,
                    od.`unit_price_tax_excl` AS `price`,
                    od.`product_reference` AS `reference`
                FROM `' . _DB_PREFIX_ . 'order_detail` AS od
                JOIN `' . _DB_PREFIX_ . 'orders` AS o
                ON ( o.`id_order` = od.`id_order` )
                WHERE od.`product_id`NOT IN (
                    SELECT `presta_product_id`
                    FROM `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping`
                )
                AND od.`id_order` IN (' . $idOrderList . ')

                GROUP BY od.`product_id`
                ORDER BY od.`product_id` ASC'
            );
        }

        return false;
    }

    public function getOrderDetails($idOrder)
    {
        if ($idOrder) {
            $idLang = Configuration::get('PS_LANG_DEFAULT');
            return DB::getInstance()->executeS(
                'SELECT
                    o.*,
                    od.*,
                    osl.`name` AS `order_status`,
                    c.`name` AS `order_carrier_name`,
                    state_invoice.`name` AS `state_invoice`,
                    address_invoice.`city` AS `city_invoice`,
                    state_delivery.`name` AS `state_delivery`,
                    address_invoice.`phone` AS `phone_invoice`,
                    address_delivery.`city` AS `city_delivery`,
                    country_invoice.`name` AS `country_invoice`,
                    address_delivery.`phone` AS `phone_delivery`,
                    country_delivery.`name` AS `country_delivery`,
                    address_invoice.`address1` AS `address1_invoice`,
                    address_invoice.`address2` AS `address2_invoice`,
                    address_invoice.`postcode` AS `postcode_invoice`,
                    address_delivery.`address1` AS `address1_delivery`,
                    address_delivery.`address2` AS `address2_delivery`,
                    address_delivery.`postcode` AS `postcode_delivery`
                FROM `' . _DB_PREFIX_ . 'orders` AS o
                JOIN `' . _DB_PREFIX_ . 'order_detail` AS od
                ON (
                    o.`id_order` = od.`id_order`
                )
                LEFT JOIN `' . _DB_PREFIX_ . 'order_state_lang` AS osl
                ON (osl.`id_order_state` = o.`current_state`)
                LEFT JOIN `' . _DB_PREFIX_ . 'order_carrier` AS oc
                ON (oc.`id_order_carrier` = o.`id_carrier`)
                LEFT JOIN `' . _DB_PREFIX_ . 'carrier` AS c
                ON (c.`id_carrier` = oc.`id_carrier`)


                LEFT JOIN `' . _DB_PREFIX_ . 'address` AS `address_delivery`
                ON (o.`id_address_delivery` = address_delivery.`id_address`)
                LEFT JOIN `' . _DB_PREFIX_ . 'state` AS `state_delivery`
                ON (state_delivery.`id_state` = address_delivery.`id_state`)
                LEFT JOIN `' . _DB_PREFIX_ . 'country` AS `country_del`
                ON (address_delivery.`id_country` = country_del.`id_country`)
                LEFT JOIN `' . _DB_PREFIX_ . 'country_lang` AS `country_delivery`
                ON (
                    country_delivery.`id_country` = country_del.`id_country`
                    AND country_delivery.`id_lang` = ' . (int) $idLang . '
                )
                LEFT JOIN `' . _DB_PREFIX_ . 'address` AS `address_invoice`
                ON (o.`id_address_invoice` = address_invoice.`id_address`)
                LEFT JOIN `' . _DB_PREFIX_ . 'state` AS `state_invoice`
                ON (state_invoice.`id_state` = address_invoice.`id_state`)
                LEFT JOIN `' . _DB_PREFIX_ . 'country` AS `country_inv`
                ON (address_invoice.`id_country` = country_inv.`id_country`)
                LEFT JOIN `' . _DB_PREFIX_ . 'country_lang` AS `country_invoice`
                ON (
                    country_invoice.`id_country` = country_inv.`id_country`
                    AND country_invoice.`id_lang` = ' . (int) $idLang . '
                )
                WHERE o.`id_order` = ' . (int) $idOrder . ' AND o.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . '
                AND osl.`id_lang` = ' . (int) $idLang
            );
        }

        return false;
    }

    // this method is only for ActionValidateOrder hook because at this time order status do not updated in orders table
    public function getOrderDetailsForActionValidateOrderHook($idOrder)
    {
        return DB::getInstance()->executeS(
            'SELECT
                o.*,
                od.*,
                c.`name` AS `order_carrier_name`
            FROM `' . _DB_PREFIX_ . 'orders` AS o
            JOIN `' . _DB_PREFIX_ . 'order_detail` AS od
            ON (
                o.`id_order` = od.`id_order`
            )
            LEFT JOIN `' . _DB_PREFIX_ . 'order_carrier` AS oc
            ON (oc.`id_order_carrier` = o.`id_carrier`)
            LEFT JOIN `' . _DB_PREFIX_ . 'carrier` AS c
            ON (c.`id_carrier` = oc.`id_carrier`)
            WHERE o.`id_order` = ' . (int) $idOrder . ' AND o.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT')
        );
    }

    public static function getPrestashopOrderData($idOrderList)
    {
        $res = DB::getInstance()->executeS(
            'SELECT
                o.`id_order` AS `idOrder`,
                o.`reference` AS `reference`,
                c.`firstname` AS `firstname`,
                c.`lastname` AS `lastname`,
                CONCAT(c.`firstname`, " ", c.`lastname`) AS `customerName`
            FROM `' . _DB_PREFIX_ . 'orders` AS o
            JOIN `' . _DB_PREFIX_ . 'customer` AS c
            ON (
                c.`id_customer` = o.`id_customer`
            )
            WHERE o.`id_order` IN(' . implode(",", $idOrderList) . ')'
        );

        return $res;
    }

    public function deleteOrderMapping()
    {
    }

    /**
     * Function for creating salesforce order
     *
     * @param object $orderList order data
     *
     * @return void
     */
    public static function createSalesforceOrderBulk($orderList)
    {
        $result = array(
            'response' => array(),
            'status' => 'Failed',
            'total' => 0,
        );

        if (isset($orderList) && !is_array($orderList)) {
            $orderList = array($orderList);
        }

        $idOrderList = array();
        $imploadedList = '';
        $objOrderMapping = new WkSalesForceOrdersMapping();
        $objProductMapping = new WkSalesForceProductsMapping();

        foreach ($orderList as $order) {
            $id = $order['idOrder'];
            $idOrderList[$id] = $id;
            $imploadedList .= $id . ',';
            $result['response'][$id]['id_order'] = $id;
        }
        $imploadedList = trim($imploadedList, ','); // remove ',' from end of string

        // get order product list that are not yet synchronized.
        $productList = $objOrderMapping->getOrderProductsBulk($imploadedList);

        if (!empty($productList)) {
            // sync product
            $newResponse = $objProductMapping->createOrUpdateProductProcessBulk(
                $productList,
                true
            );
            //echo '<pre>==';print_r($newResponse);die;

            if ($newResponse['status'] == 'Failed') {
                $result['msg'] = $newResponse['msg'];
                return $result;
            }
        }
        
        // get order product list who are deleted from catelog
        $deletedProductList = $objOrderMapping->getDeletedOrderProductsBulk($imploadedList);

        if ($deletedProductList) {
            // sync deleted product
            $deletedResponse = $objProductMapping->createOrUpdateProductProcessBulk(
                $deletedProductList,
                true,
                true
            );

            if ($deletedResponse['status'] == 'Failed') {
                $result['msg'] = $deletedResponse['msg'];
                return $result;
            }
        }

        // get order product list who are not sync to salesforce for showing error message
        $productErrorList = $objOrderMapping->getOrderProductsWhoNotSync($imploadedList);
        if ($productErrorList) {
            foreach ($productErrorList as $order) {
                $id = $order['id_order'];
                unset($idOrderList[$id]);
                $result['response'][$id]['status'] = 'Failed';
                if (isset($newResponse['response'][$order['id_product']]['msg'])) {
                    $result['response'][$id]['msg'] = $newResponse['response'][$order['id_product']]['msg'];
                } elseif (isset($deletedResponse['response'][$order['id_product']]['msg'])) {
                    $result['response'][$id]['msg'] = $deletedResponse['response'][$order['id_product']]['msg'];
                }
            }
        }

        // get order customer list
        $customerList = $objOrderMapping->getOrderCustomerDetailsBulk(implode(',', $idOrderList));
        
        if ($customerList) {
            $objCustomerMapping = new WkSalesForceCustomerMapping();
            // sync customer
            $customerResponse = $objCustomerMapping->createAccountProcessBulk(
                $customerList
            );
            // echo '<pre> =h= ';print_r($customerResponse);die('ddd');
            if ($customerResponse['status'] == 'Failed') {
                $result['response'][$id]['msg'] = $customerResponse['msg'];
                return $result;
            }
            // get order customer list who are not sync to salesforce for showing error message
            $customerWhoNotSync = $objOrderMapping->getOrderCustomersBulk(implode(',', $idOrderList));

            if ($customerWhoNotSync) {
                foreach ($customerWhoNotSync as $customer) {
                    $id = $customer['id_order'];
                    unset($idOrderList[$id]);
                    $result['response'][$id]['status'] = 'Failed';
                    if (isset($customerResponse['response'][$customer['id_customer']]['msg'])) {
                        $result['response'][$id]['msg'] = $customerResponse['response'][$customer['id_customer']]['msg'];
                    }
                }
            }
        }
       
        // get order details
        $orderList = $objOrderMapping->getOrderDetailsBulk(implode(',', $idOrderList));

        //sync order to salesforce
        // echo '<pre> orderList ';print_r($orderList);echo '</pre>';
        $orderRespose = $objOrderMapping->createOrUpdateOrderBulk($orderList);
        // echo '<pre> orderRespose ';print_r($orderRespose);echo '</pre>';die;
        $idOrderList = array();
        $orderMappingData = array();

        $dateTime = date('Y-m-d H:i:s');
        $objSfModule = new SalesforceConnector();
        foreach ($orderList as $orderKey => $order) {
            $id = $order['id_order'];

            if ($orderRespose[$id]['isError'] == 0) {
                $result['status'] = 'Success';
                $result['response'][$id]['status'] = 'Success';
                $result['response'][$id]['salesforce_order_id'] = $orderRespose[$id]['order_id'];
                // create order map
                $orderMappingData = array(
                    'presta_order_id' => $id,
                    'salesforce_order_id' => $orderRespose[$id]['order_id'],
                    'map_error' => '',
                    'date_upd' => $dateTime,
                );

                $result['response'][$id]['msg']['orderMsg'] = $objSfModule->l(
                    'Order synchronized successfully.',
                    'WkSalesForceOrdersMapping'
                );
                $idOrderList[] = $id;
            } elseif (isset($orderRespose[$id]['errorMsg']) && !empty($orderRespose[$id]['errorMsg'])) {

                $result['status'] = 'Failed';
                $result['response'][$id]['status'] = 'Failed';
                $orderMappingData = array(
                    'presta_order_id' => $id,
                    'salesforce_order_id' => '',
                    'map_error' => str_replace("'", "", $orderRespose[$id]['errorMsg']),
                    'date_upd' => $dateTime,
                );
                $result['response'][$id]['status'] = 'Failed';
                $result['response'][$id]['msg'] = $orderRespose[$id]['errorMsg'];
            }

            //insert order map data
            if ($orderMappingData) {
                $objOrderMapping->insertOrderData($orderMappingData);
            }
        }

        if ($idOrderList) {
            //get order product list
            $orderProducts = $objOrderMapping->getOrderProducts(implode(',', $idOrderList));

            if ($orderProducts && $orderRespose[$id]['order_id']) {
                //sync order products
                $objOrderMapping->updateProductInOrderBulk(
                    $orderProducts,
                    $orderRespose[$id]['order_id']
                );
            }
        }
        return $result;
    }

    /**
     * Function to add order products in the salesforce order object.
     *
     * @param [type] $orderProducts order products array
     *
     * @return void
     */
    public function updateProductInOrderBulk($orderProducts, $sfOrderId)
    {
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }
        $productsArray = array();
        $imploadedList = '';
        $result = array('isError' => 0);
        $pricebookId = WkSalesForceREST::getActivePriceBookValue();

        foreach ($orderProducts as $orderProduct) {
            $imploadedList .= "'" . $orderProduct['salesforce_product_id'] . "',";
        }
        $imploadedList = trim($imploadedList, ','); // remove ',' from end of string

        try {
            $query = "SELECT Id, Product2Id FROM PricebookEntry WHERE Product2Id IN (" . $imploadedList . ") and Pricebook2Id = '" . pSQL($pricebookId) . "'";

            $pricebookResult = WkSalesForceREST::getSObject($query);

            if ($pricebookResult && $pricebookResult) {
                foreach ($pricebookResult as $item) {
                    $productsArray[$item->Product2Id] = $item->Id;
                }
            }
        } catch (Exception $e) {
        }
        $orderProducts = array_chunk($orderProducts, 200);

        //Get Saved OrderItems
        $query = "SELECT Id, Quantity, Product2Id FROM OrderItem WHERE OrderId='" . $sfOrderId . "'";
        $resultOrderItems = WkSalesForceREST::getSObject($query);

        $orderItemData = array();
        $i = 0;
        if (isset($resultOrderItems) && is_array($resultOrderItems)) {
            foreach ($resultOrderItems as $resultOrderItem) {

                $orderItemData[$i]['quantity'] = $resultOrderItem->Quantity;
                $orderItemData[$i]['ProductId'] = $resultOrderItem->Product2Id;
                $i++;
            }
        }
        $reqArr = [];

        foreach ($orderProducts as $orderProduct) {
            foreach ($orderProduct as $item) {
                try {
                    if (array_key_exists(
                        $item['salesforce_product_id'],
                        $productsArray
                    )) {
                        if (array_search($item['salesforce_product_id'], array_column($orderItemData, 'ProductId')) !== false) {
                            if (array_search($item['product_quantity'], array_column($orderItemData, 'quantity')) !== false) {
                                $logmsg = "INFO OrderItem already Exists Salesforce Id: " . $item['salesforce_product_id'];
                                WkSalesForceREST::createLog('Order', $logmsg);
                                continue;
                            }
                        }
                        $orderItems = new stdclass();
                        $orderItems->Description = $item['product_name'];
                        $orderItems->Quantity = $item['product_quantity'];
                        $orderItems->OrderId = $item['salesforce_order_id'];
                        $orderItems->UnitPrice = WkSalesForceREST::getConvertedPrice($item['unit_price_tax_excl'], $item['id_currency']);

                        $orderItems->PricebookEntryId = $productsArray[$item['salesforce_product_id']];
                        $reqArr[] = [
                            'method' => 'POST',
                            'referenceId' => 'OrderlineItem_' . $item['salesforce_product_id'],
                            'url' => '/services/data/v46.0/sobjects/OrderItem/',
                            'body' => $orderItems,
                        ];
                    }
                } catch (Exception $e) {
                    $result['isError'] = 1;
                    $result['errorMsg'] = $e->getMessage();
                }
            }
        }
        try {
            $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);
            foreach ($response->compositeResponse as $resultData) {
                if (isset($resultData->body->success) && $resultData->body->success) {
                    $itemId = $resultData->body->id;
                    $logmsg = ' INFO OrderItem Exported Salesforce Id: ' . $itemId;
                } else {
                    //Implement Error For Order Items
                    $logmsg = 'Error in Order Item Sync';
                }
                WkSalesForceREST::createLog('Order', $logmsg);
            }
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
        }

        return $result;
    }

    public function getOrderProducts($idOrderList)
    {
        if (MULTI_SHOP) {
            $query = 'SELECT
                od.*,
                o.`id_currency`,
                sfom.`presta_order_id`,
                sfpm.`presta_product_id`,
                sfom.`salesforce_order_id`,
                sfpm.`salesforce_product_id`
            FROM `' . _DB_PREFIX_ . 'wk_salesforce_orders_mapping` AS sfom
            JOIN `' . _DB_PREFIX_ . 'order_detail` AS od
            ON (od.`id_order` = sfom.`presta_order_id`)
            JOIN `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` AS sfpm
            ON (od.`product_id` = sfpm.`presta_product_id` AND od.`id_shop` = sfpm.`id_shop`)
            JOIN `' . _DB_PREFIX_ . 'orders` AS o
            ON (od.`id_order` = o.`id_order`)
            WHERE od.`id_order` IN (' . $idOrderList . ')
            ORDER BY od.`id_order`';
        } else {
            'SELECT
                od.*,
                o.`id_currency`,
                sfom.`presta_order_id`,
                sfpm.`presta_product_id`,
                sfom.`salesforce_order_id`,
                sfpm.`salesforce_product_id`
            FROM `' . _DB_PREFIX_ . 'wk_salesforce_orders_mapping` AS sfom
            JOIN `' . _DB_PREFIX_ . 'order_detail` AS od
            ON (od.`id_order` = sfom.`presta_order_id`)
            JOIN `' . _DB_PREFIX_ . 'wk_salesforce_products_mapping` AS sfpm
            ON (od.`product_id` = sfpm.`presta_product_id`)
            JOIN `' . _DB_PREFIX_ . 'orders` AS o
            ON (od.`id_order` = o.`id_order`)
            WHERE od.`id_order` IN (' . $idOrderList . ')
            ORDER BY od.`id_order`';
        }

        return DB::getInstance()->executeS(
            $query
        );
    }

    /**
     * Undocumented function
     *
     * @param [type] $prestaOrderId prestashop order id
     *
     * @return void
     */
    public function removeSFOrderMappingId($prestaOrderId)
    {
        if (is_array($prestaOrderId)) {
            $result = Db::getInstance()->executeS(
                'DELETE FROM `' . _DB_PREFIX_ . 'wk_salesforce_orders_mapping`
                WHERE `presta_order_id` IN ( ' . implode(",", $prestaOrderId) . ')'
            );
        } else {
            $result = Db::getInstance()->executeS(
                'DELETE FROM `' . _DB_PREFIX_ . 'wk_salesforce_orders_mapping`
                WHERE `presta_order_id` = ' . $prestaOrderId
            );
        }
        // $result = Db::getInstance()->executeS(
        //     'DELETE FROM `'._DB_PREFIX_.'wk_salesforce_orders_mapping`
        //     WHERE `presta_order_id` = '.$prestaOrderId
        // );

        if ($result) {
            return (int) $result;
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $orderMappingData order mapping data
     *
     * @return void
     */
    public function insertOrderData($orderMappingData)
    {
        $isExist = Db::getInstance()->getRow(
            'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_orders_mapping`
            WHERE `presta_order_id` = "' . $orderMappingData["presta_order_id"] . '"'
        );

        if (isset($isExist) && $isExist) {
            Db::getInstance()->update(
                'wk_salesforce_orders_mapping',
                $orderMappingData,
                '`presta_order_id` = ' . (int) $isExist['presta_order_id']
            );
        } else {
            Db::getInstance()->insert(
                'wk_salesforce_orders_mapping',
                $orderMappingData
            );
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $orderList order data
     *
     * @return void
     */
    public function createOrUpdateOrderBulk($orderList)
    {
        
        $createContract = Configuration::get('WK_SALESFORCE_CREATE_CONTRACT_FOR_ORDER');
        $pricebookId = WkSalesForceREST::getActivePriceBookValue();
        $corporateCurrency = '';
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();

            //check if corporate currency exist in Prestashop or not
            $idCurrency = WkSalesforceREST::getCorporateCurrency();

            $idCurrency = Currency::getIdByIsoCode($idCurrency, 0, true);

            if ($idCurrency == '0') {
                //get Currency of Selected Pricebook
                $priceBookCurrency = WkSalesforceREST::getCurrencyForPriceBook($pricebookId);
                $currencyIsoCode = $priceBookCurrency['CurrencyIsoCode'];
                $corporateCurrency = $currencyIsoCode;
            }
        }

        $result = array('isError' => 0);
        if (isset($createContract) && $createContract) {
            $contractInfo = $this->createContractBulk($orderList, $corporateCurrency);
        }

        foreach ($orderList as $key => $order) {
            $reqArr = [];
            $orderId = $order['id_order'];
            $messageQuery = 'SELECT `message` FROM `' . _DB_PREFIX_ . 'message`
            WHERE `id_order` = ' . $orderId . ' AND `private` = 0';
            $messageData = Db::getInstance()->getValue($messageQuery);
            // echo '<pre> $messageData ';print_r($messageData);echo '</pre>';
            $discountQuery = 'SELECT `name` FROM `' . _DB_PREFIX_ . 'order_cart_rule` WHERE `id_order` = ' . $orderId;
            $discountData = Db::getInstance()->getValue($discountQuery);
            if (isset($createContract) && $createContract && $contractInfo[$orderId]['isError']) {
                unset($orderList[$key]);
                return $contractInfo;
            } else {
                $orderDateTime = $this->getModifiedDateForSF($order['order_date']);
                $stdObject = new stdclass();
                if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                    $stdObject->CurrencyIsoCode = $corporateCurrency;
                }

                $stdObject->AccountId = $order['salesforce_account_id'];
                $stdObject->Status = 'draft';
                $stdObject->EffectiveDate = $orderDateTime[0];
                if (isset($createContract) && $createContract) {
                    $stdObject->ContractId = $contractInfo[$orderId]['contract_id'];
                }
                $stdObject->Pricebook2Id = $pricebookId;
                $stdObject->BillingCity = $order['city_invoice'];
                $stdObject->BillingCountry = $order['country_invoice'];
                $stdObject->BillingPostalCode = $order['postcode_invoice'];
                $stdObject->BillingStreet = $order['address1_invoice'] . ' ' . $order['address2_invoice'];
                if ($order['state_invoice']) {
                    $stdObject->BillingState = $order['state_invoice'];
                }

                $stdObject->ShippingCity = $order['city_delivery'];
                $stdObject->ShippingCountry = $order['country_delivery'];
                $stdObject->ShippingPostalCode = $order['postcode_delivery'];
                $stdObject->ShippingStreet = $order['address1_delivery'] . ' ' . $order['address2_delivery'];
                if ($order['state_delivery']) {
                    $stdObject->ShippingState = $order['state_delivery'];
                }

                if ($order['sf_invoice_id']) {
                    $stdObject->BillToContactId = $order['sf_invoice_id'];
                }
                if ($order['sf_delivery_id']) {
                    $stdObject->ShipToContactId = $order['sf_delivery_id'];
                }

                $stdObject->webkul_ess_ps__Product_tax__c = WkSalesForceREST::getConvertedPrice(
                    ($order['total_products_wt'] - $order['total_products']),
                    $order['id_currency']
                );
                $stdObject->webkul_ess_ps__Voucher_Price__c = WkSalesForceREST::getConvertedPrice($order['total_discounts_tax_incl'], $order['id_currency']);
                $stdObject->webkul_ess_ps__Shipping_fee__c = WkSalesForceREST::getConvertedPrice($order['total_shipping_tax_incl'], $order['id_currency']);
                $stdObject->webkul_ess_ps__Prestashop_order_Carrier__c = $order['order_carrier_name'];

                //$stdObject->webkul_ess_ps__Prestashop_Order_ID__c = $order['id_order'];
                if (array_key_exists('order_status', $order)) {
                    $stdObject->webkul_ess_ps__Prestashop_Order_status__c = $order['order_status'];
                }
                $stdObject->webkul_ess_ps__Prestashop_Payment_Method__c = $order['payment'];
                $stdObject->webkul_ess_ps__Prestashop_Refrence_Code__c = $order['reference'];
                $result[$order['id_order']]['isError'] = 0;
            }
            if (!empty($messageData)) {
                $stdObject->Note__c = $messageData;
            }
            if (!empty($discountData)) {
                $stdObject->Codice_Sconto__c = $discountData;
            }

            //Order Field Mapping
            $field_map = json_decode(Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP'));
            if (isset($field_map) && !empty($field_map) && is_array($field_map)) {
                foreach ($field_map as $map) {
                    $sf_field_name = $map->sf_field;

                    $stdObject->$sf_field_name = $order[$map->ps_field];
                }
            }
            // echo '<pre> stdObject ';print_r($stdObject);echo '</pre>';die;
            if (isset($stdObject)) {
                try {
                    $reqArr[] = [
                        'method' => 'PATCH',
                        'referenceId' => (string) $order['id_order'],
                        'url' => '/services/data/v46.0/sobjects/Order/webkul_ess_ps__Prestashop_Order_ID__c/' . $order['id_order'],
                        'body' => $stdObject,
                    ];
                    $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);
                    // echo '<pre> response ';print_r($response);echo '</pre>';die;
                    foreach ($response->compositeResponse as $resultData) {

                        if (isset($resultData->body->success) && $resultData->body->success) {
                            $sfOrderId = $resultData->body->id;
                            $result[$orderId]['order_id'] = $sfOrderId;
                            $result[$orderId]['status'] = 'Success';
                            $logmsg = ' INFO Order Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $sfOrderId;
                            $createPDF = Configuration::get('WK_SALESFORCE_CREATE_PDF_INVOICE_FOR_ORDER');
                            if (!empty($createPDF) && $createPDF) {
                                self::linkInvoiceToOrder($orderId, $sfOrderId);
                            }
                            self::updateOrderStatus($order['id_order'], $order['order_status']);
                        } else {
                            $result['isError'] = 1;
                            $result[$orderId]['isError'] = 1;
                            $result[$orderId]['errorMsg']
                            = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Order Sync';
                            $result[$orderId]['status'] = 'Failed';
                            $logmsg = ' ERROR ' . $result[$orderId]['errorMsg'];
                        }
                        WkSalesForceREST::createLog('Order', $logmsg);
                    }

                    if (isset($sfOrderId)) {
                        $result[$orderId]['order_id'] = $sfOrderId;
                        $result[$orderId]['isError'] = 0;
                    }
                } catch (Exception $e) {
                    $result['isError'] = 1;
                    $result[$orderId]['isError'] = 1;
                    $result[$orderId]['errorMsg'] = $e->getMessage();
                    $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                    WksalesforceRest::createLog('Debug', $logmsg);
                }
            }
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $datatime date
     *
     * @return void
     */
    public function getModifiedDateForSF($datatime)
    {
        return explode(' ', $datatime);
    }

    /**
     * Undocumented function
     *
     * @param [type] $orderList order list
     *
     * @return void
     */
    public function createContractBulk($orderList, $corporateCurrency)
    {
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        // if (isset($enabledMulticurrency) && $enabledMulticurrency) {
        //     $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        // }
        // $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        $result = array();

        $pricebookId = WkSalesForceREST::getActivePriceBookValue();
        foreach ($orderList as $order) {
            $reqArr = [];
            $orderDateTime = $this->getModifiedDateForSF($order['order_date']);
            $stdObject = new stdclass();
            $stdObject->AccountId = $order['salesforce_account_id'];
            //$stdObject->Pricebook2Id = $pricebookId;
            $stdObject->ContractTerm = 12;
            $stdObject->StartDate = $orderDateTime[0];
            // $stdObject->Status = 'Draft';
            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                $stdObject->CurrencyIsoCode = $corporateCurrency;
            }
            //$stdObject->webkul_ess_ps__Prestashop_Order_ID__c = $order['id_order'];
            $result[$order['id_order']]['isError'] = 0;
            $psIdOrder = $order['id_order'];
            try {
                $reqArr[] = [
                    'method' => 'PATCH',
                    'referenceId' => (string) $psIdOrder,
                    'url' => '/services/data/v46.0/sobjects/Contract/webkul_ess_ps__Prestashop_Order_ID__c/' . $psIdOrder,
                    'body' => $stdObject,
                ];

                $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);

                foreach ($response->compositeResponse as $resultData) {
                    if (isset($resultData->body->success) && $resultData->body->success) {
                        $contractId = $resultData->body->id;
                        $result[$psIdOrder]['contract_id'] = $contractId;
                        $result[$psIdOrder]['status'] = 'Success';
                        $result[$psIdOrder]['isError'] = 0;
                        $logmsg = ' INFO Contract Exported Salesforce Id: ' . $contractId;
                        $stdObject = new stdclass();
                        $stdObject->Status = 'Activated';
                        $actArr[] = [
                            'method' => 'PATCH',
                            'referenceId' => (string) $psIdOrder,
                            'url' => '/services/data/v46.0/sobjects/Contract/webkul_ess_ps__Prestashop_Order_ID__c/' . $psIdOrder,
                            'body' => $stdObject,
                        ];
                        $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $actArr]);
                        $logmsg = ' INFO Contract Activated Salesforce Id: ' . $contractId;
                    } else {
                        $result['isError'] = 1;
                        $result[$psIdOrder]['isError'] = 1;
                        $result[$psIdOrder]['errorMsg']
                        = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Order Contract Sync';
                        $result[$psIdOrder]['status'] = 'Failed';
                        $logmsg = ' ERROR ' . $result[$psIdOrder]['errorMsg'];
                    }
                    WkSalesForceREST::createLog('Order', $logmsg);
                }
            } catch (Exception $e) {
                $result[$psIdOrder]['isError'] = 1;
                $result[$psIdOrder]['errorMsg'] = $e->getMessage();
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $orderDetails order data
     * @param [type] $accountId    salesforce account id
     *
     * @return void
     */
    public function createContract($orderDetails, $accountId, $corporateCurrency)
    {
        $result = array();
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        // if (isset($enabledMulticurrency) && $enabledMulticurrency) {
        //     $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        // }

        $orderDateTime = $this->getModifiedDateForSF($orderDetails[0]['order_date']);
        $stdObj = new stdclass();
        $stdObj->AccountId = $accountId;
        // $stdObj->Pricebook2Id = WkSalesForceREST::getActivePriceBookValue();
        $stdObj->ContractTerm = 1;
        $stdObj->StartDate = $orderDateTime[0];
        // $stdObj->Status = 'Draft';
        //$stdObj->webkul_ess_ps__Prestashop_Order_ID__c = $orderDetails[0]['id_order'];
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $stdObj->CurrencyIsoCode = $corporateCurrency;
        }
        $psIdOrder = $orderDetails[0]['id_order'];
        try {
            $reqArr[] = [
                'method' => 'PATCH',
                'referenceId' => (string) $psIdOrder,
                'url' => '/services/data/v46.0/sobjects/Contract/webkul_ess_ps__Prestashop_Order_ID__c/' . $psIdOrder,
                'body' => $stdObj,
            ];
            $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);

            foreach ($response->compositeResponse as $resultData) {

                if (isset($resultData->body->success) && $resultData->body->success) {
                    $contractId = $resultData->body->id;
                    $logmsg = ' INFO Contract Exported Salesforce Id: ' . $contractId;
                    $result[$psIdOrder]['contract_id'] = $contractId;
                    $result[$psIdOrder]['status'] = 'Success';
                    $result[$psIdOrder]['isError'] = 0;
                } else {
                    $result['isError'] = 1;
                    $result[$psIdOrder]['isError'] = 1;
                    $result[$psIdOrder]['errorMsg']
                    = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Order Contract Sync';
                    $result[$psIdOrder]['status'] = 'Failed';
                    $logmsg = ' ERROR ' . $result[$psIdOrder]['errorMsg'];
                }
                WkSalesForceREST::createLog('Order', $logmsg);
            }
        } catch (Exception $e) {
            $result[$psIdOrder]['isError'] = 1;
            $result[$psIdOrder]['errorMsg'] = $e->getMessage();
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Debug', $logmsg);
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type]  $orderDetails order data
     * @param [type]  $accountId    salesforce account id
     * @param boolean $contactId    salesforce contact id
     *
     * @return void
     */
    public function createOrUpdateOrder(
        $orderDetails,
        $accountId,
        $contactId = false
    ) {
        // die('test1');
        $corporateCurrency = '';
        $createContract = Configuration::get('WK_SALESFORCE_CREATE_CONTRACT_FOR_ORDER');
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        $pricebookId = WkSalesForceREST::getActivePriceBookValue();

        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
            //check if corporate currency exist in Prestashop or not
            $idCurrency = WkSalesforceREST::getCorporateCurrency();

            $idCurrency = Currency::getIdByIsoCode($idCurrency);

            if ($idCurrency == '0') {
                //get Currency of Selected Pricebook
                $priceBookCurrency = WkSalesforceREST::getCurrencyForPriceBook($pricebookId);
                $currencyIsoCode = $priceBookCurrency['CurrencyIsoCode'];
                $corporateCurrency = $currencyIsoCode;
            }
        }
        $result = array();
        $reqArr = [];
        if ($orderDetails && $accountId) {
            if (isset($createContract) && $createContract) {
                $contractInfo = $this->createContract($orderDetails, $accountId, $corporateCurrency);
            }

            $prestaOrderId = $orderDetails[0]['id_order'];

            if (isset($createContract) && $createContract && $contractInfo[$prestaOrderId]['isError']) {
                return $contractInfo;
            } else {
                $orderDateTime = $this->getModifiedDateForSF($orderDetails[0]['order_date']);
                $orderRecords = new stdclass();
                $orderRecords->AccountId = $accountId;
                $orderRecords->Status = 'draft';
                $orderRecords->EffectiveDate = $orderDateTime[0];
                if (isset($createContract) && $createContract) {
                    $orderRecords->ContractId = $contractInfo[$prestaOrderId]['contract_id'];
                }
                $orderRecords->Pricebook2Id = $pricebookId;
                $orderRecords->BillingCity = $orderDetails[0]['city_invoice'];
                $orderRecords->BillingCountry = $orderDetails[0]['country_invoice'];
                $orderRecords->BillingPostalCode = $orderDetails[0]['postcode_invoice'];
                $orderRecords->BillingStreet = $orderDetails[0]['address1_invoice'] . ' ' . $orderDetails[0]['address2_invoice'];
                if ($orderDetails[0]['state_invoice']) {
                    $orderRecords->BillingState = $orderDetails[0]['state_invoice'];
                }

                $orderRecords->ShippingCity = $orderDetails[0]['city_delivery'];
                $orderRecords->ShippingCountry = $orderDetails[0]['country_delivery'];
                $orderRecords->ShippingPostalCode = $orderDetails[0]['postcode_delivery'];
                $orderRecords->ShippingStreet = $orderDetails[0]['address1_delivery'] . ' ' . $orderDetails[0]['address2_delivery'];
                if ($orderDetails[0]['state_delivery']) {
                    $orderRecords->ShippingState = $orderDetails[0]['state_delivery'];
                }

                if ($contactId) {
                    $orderRecords->BillToContactId = $contactId;
                    $orderRecords->ShipToContactId = $contactId;
                }

                $orderRecords->webkul_ess_ps__Product_tax__c = WkSalesForceREST::getConvertedPrice(
                    ($orderDetails[0]['total_products_wt'] - $orderDetails[0]['total_products']),
                    $orderDetails[0]['id_currency']
                );
                $orderRecords->webkul_ess_ps__Voucher_Price__c = WkSalesForceREST::getConvertedPrice(
                    $orderDetails[0]['total_discounts_tax_incl'],
                    $orderDetails[0]['id_currency']
                );
                $orderRecords->webkul_ess_ps__Shipping_fee__c = WkSalesForceREST::getConvertedPrice(
                    $orderDetails[0]['total_shipping_tax_incl'],
                    $orderDetails[0]['id_currency']
                );
                $orderRecords->webkul_ess_ps__Prestashop_order_Carrier__c = $orderDetails[0]['order_carrier_name'];
                //$orderRecords->webkul_ess_ps__Prestashop_Order_ID__c = $orderDetails[0]['id_order'];
                if (array_key_exists('order_status', $orderDetails[0])) {
                    $orderRecords->webkul_ess_ps__Prestashop_Order_status__c = $orderDetails[0]['order_status'];
                }
                $orderRecords->webkul_ess_ps__Prestashop_Payment_Method__c = $orderDetails[0]['payment'];
                $orderRecords->webkul_ess_ps__Prestashop_Refrence_Code__c = $orderDetails[0]['reference'];
                if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                    $orderRecords->CurrencyIsoCode = $corporateCurrency;
                }

                $messageQuery = 'SELECT `message` FROM `' . _DB_PREFIX_ . 'message` WHERE `id_order` = ' . $prestaOrderId . ' AND `private` = 0';
                $messageData = Db::getInstance()->getValue($messageQuery);
                $discountQuery = 'SELECT `name` FROM `' . _DB_PREFIX_ . 'order_cart_rule` WHERE `id_order` = ' . $prestaOrderId;
                $discountData = Db::getInstance()->getValue($discountQuery);
                if (!empty($messageData)) {
                    $orderRecords->Note__c = $messageData;
                }
                if (!empty($discountData)) {
                    $orderRecords->Codice_Sconto__c = $discountData;
                }

                //Order Field Mapping
                $field_map = json_decode(Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP'));
                if (isset($field_map) && !empty($field_map)) {
                    foreach ($field_map as $map) {

                        $sf_field_name = $map->sf_field;

                        $orderRecords->$sf_field_name = $orderDetails[0][$map->ps_field];
                    }
                }
                
                try {

                    $reqArr[] = [
                        'method' => 'PATCH',
                        'referenceId' => (string) $prestaOrderId,
                        'url' => '/services/data/v46.0/sobjects/Order/webkul_ess_ps__Prestashop_Order_ID__c/' . $prestaOrderId,
                        'body' => $orderRecords,
                    ];
                    $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);

                    foreach ($response->compositeResponse as $resultData) {

                        if (isset($resultData->body->success) && $resultData->body->success) {
                            $sfOrderId = $resultData->body->id;
                            $result[$prestaOrderId]['order_id'] = $sfOrderId;
                            $result[$prestaOrderId]['status'] = 'Success';
                            $logmsg = ' INFO Order Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $sfOrderId;
                        } else {
                            $result['isError'] = 1;
                            $result[$prestaOrderId]['isError'] = 1;
                            $result[$prestaOrderId]['errorMsg']
                            = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Order Sync';
                            $result[$prestaOrderId]['status'] = 'Failed';
                            $logmsg = ' ERROR ' . $result[$prestaOrderId]['errorMsg'];
                        }
                        WkSalesForceREST::createLog('Order', $logmsg);
                    }

                    if (isset($sfOrderId)) {
                        $result[$prestaOrderId]['order_id'] = $sfOrderId;
                        $result[$prestaOrderId]['isError'] = 0;
                    }
                } catch (Exception $e) {
                    $result[$prestaOrderId]['isError'] = 1;
                    $result[$prestaOrderId]['errorMsg'] = $e->getMessage();
                    $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                    WksalesforceRest::createLog('Debug', $logmsg);
                }
            }
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $orderDetails order data
     * @param [type] $sfOrderId    salesforce order id
     *
     * @return void
     */
    public function updateProductInOrder($orderDetails, $sfOrderId)
    {
        $result = array('isError' => 0);
        if ($orderDetails && $sfOrderId) {
            // $productsArray = array();
            $pricebookId = WkSalesForceREST::getActivePriceBookValue();

            //Get Saved OrderItems
            $query = "SELECT Id, Quantity, Product2Id FROM OrderItem WHERE OrderId='" . $sfOrderId . "'";
            $resultOrderItems = WkSalesForceREST::getSObject($query);

            $orderItemData = array();
            $i = 0;

            if (isset($resultOrderItems) && is_array($resultOrderItems)) {
                foreach ($resultOrderItems as $resultOrderItem) {

                    $orderItemData[$i]['quantity'] = $resultOrderItem->Quantity;
                    $orderItemData[$i]['ProductId'] = $resultOrderItem->Product2Id;
                    $i++;
                }
            }
            $reqArr = [];
            foreach ($orderDetails as $item) {
                if (array_search($item['salesforce_product_id'], array_column($orderItemData, 'ProductId')) !== false) {
                    if (array_search($item['product_quantity'], array_column($orderItemData, 'quantity')) !== false) {
                        $logmsg = "INFO OrderItem already Exists Salesforce Id: " . $item['salesforce_product_id'];
                        WkSalesForceREST::createLog('Order', $logmsg);
                        continue;
                    }
                }
                try {
                    $query = "SELECT Id FROM PricebookEntry WHERE Product2Id = '" . $item['salesforce_product_id'] . "' and Pricebook2Id = '" . pSQL($pricebookId) . "'";
                    $pricebookResult = WkSalesForceREST::getSObject($query);

                    if ($pricebookResult) {
                        $orderItems = new stdclass();
                        $orderItems->Description = $item['product_name'];
                        $orderItems->Quantity = $item['product_quantity'];
                        $orderItems->OrderId = $sfOrderId;
                        $orderItems->UnitPrice = WkSalesForceREST::getConvertedPrice($item['unit_price_tax_excl'], $item['id_currency']);
                        $orderItems->PricebookEntryId = $pricebookResult[0]->Id;
                        // $productsArray[] = $orderItems;
                        $reqArr[] = [
                            'method' => 'POST',
                            'referenceId' => 'OrderlineItem_' . $item['salesforce_product_id'],
                            'url' => '/services/data/v46.0/sobjects/OrderItem/',
                            'body' => $orderItems,
                        ];
                    }
                } catch (Exception $e) {
                }
            }
            try {
                $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);

                foreach ($response->compositeResponse as $resultData) {
                    if (isset($resultData->body->success) && $resultData->body->success) {
                        $itemId = $resultData->body->id;
                        $logmsg = ' INFO OrderItem Exported Salesforce Id: ' . $itemId;
                    } else {
                        //Implement Error For Order Items
                        $logmsg = 'Error in Order Item Sync';
                    }
                    WkSalesForceREST::createLog('Order', $logmsg);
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
     * @param [type] $psIdOrder prestashop order id
     * @param [type] $status    status
     *
     * @return void
     */
    public static function updateOrderStatus($psIdOrder, $status)
    {
        $result = array('isError' => 0);
        $reqArr = [];
        if ($psIdOrder) {
            $orderRecords = new stdclass();

            $sql = 'SELECT DISTINCT `id_order_state` FROM ' . _DB_PREFIX_ . 'order_state_lang WHERE `Name` = "' . $status . '" LIMIT 1';
            $idOrderState = Db::getInstance()->executeS($sql);
            $idOrderState = $idOrderState[0]['id_order_state'];
            $order_statuses = Configuration::get('WK_SALESFORCE_ORDER_STATUS_MAP');
            $order_statuses = json_decode($order_statuses, true);
            if (!empty($order_statuses) && is_array($order_statuses)) {
                foreach ($order_statuses as $map) {
                    if ($idOrderState == $map['ps_status']) {
                        $orderRecords->Status = $map['sf_status'];
                    }
                }
            }
            if (empty($orderRecords->Status)) {
                $orderRecords->Status = 'Draft';
            }
            try {
                $reqArr[] = [
                    'method' => 'PATCH',
                    'referenceId' => (string) $psIdOrder,
                    'url' => '/services/data/v46.0/sobjects/Order/webkul_ess_ps__Prestashop_Order_ID__c/' . $psIdOrder,
                    'body' => $orderRecords,
                ];
                $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);
                foreach ($response->compositeResponse as $resultData) {
                    if (isset($resultData->body->success) && $resultData->body->success) {
                        $sfOrderId = $resultData->body->id;
                        $result[$psIdOrder]['order_id'] = $sfOrderId;
                        $result[$psIdOrder]['status'] = 'Success';
                        $logmsg = ' INFO Order Status Updated Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $sfOrderId;
                    } else {
                        $result['isError'] = 1;
                        $result[$psIdOrder]['isError'] = 1;
                        $result[$psIdOrder]['errorMsg']
                        = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Order Sync';
                        $result[$psIdOrder]['status'] = 'Failed';
                        $logmsg = ' ERROR ' . $result[$psIdOrder]['errorMsg'];
                    }
                    WkSalesForceREST::createLog('Order', $logmsg);
                }
            } catch (Exception $e) {
                $result['isError'] = 1;
                $result['errorMsg'] = $e->getMessage();
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getSalesForceUnSyncedOrdersCount()
    {
        $result = array('isError' => 0, 'countSfOrders' => 0);

        try {
            $query = 'SELECT count() FROM Order WHERE webkul_ess_ps__Prestashop_Order_ID__c = null';
            $response = WkSalesForceREST::getSObjectCount($query);
            if (isset($response) && $response != "") {
                $result['countSfOrders'] = $response;
            }
        } catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
        }
        return $result;
    }

    /**
     * Function to get Salesforce Order that are not yet synced on PS
     *
     * @param string $nextRecordsUrl next records url
     * @param string $currentPage    current page url
     * @param string $prevClicked    if previous page is requested
     *
     * @return void
     */
    public function getSalesForceOrdersWhoDidNotSynch($nextRecordsUrl = '', $currentPage = '', $prevClicked = '')
    {
        $result = array('isError' => 0, 'isOrdersFound' => 0);
        try {
            $query = 'SELECT Id FROM Order WHERE webkul_ess_ps__Prestashop_Order_ID__c = null';

            if (isset($prevClicked) && $prevClicked) {
                $configPrevRecords = Configuration::get('WK_SALESFORCE_PREV_RECORD_URL');
                if ($configPrevRecords) {
                    $response = WkSalesForceREST::getSObject($query, $configPrevRecords);
                } else {
                    $response = WkSalesForceREST::getSObject($query);
                }
            } elseif (isset($nextRecordsUrl) && $nextRecordsUrl != '') {
                $response = WkSalesForceREST::getSObject($query, $nextRecordsUrl);
            } else {
                $response = WkSalesForceREST::getSObject($query);
            }
            if (isset($response) && $response) {
                if (isset($response['records'])) {
                    $result['orders'] = json_decode(
                        json_encode($response['records']),
                        true
                    );
                    $result['nextRecordsUrl'] = json_decode(
                        json_encode($response['nextRecordsUrl']),
                        true
                    );

                    if (isset($prevClicked) && $prevClicked && isset($response['nextRecordsUrl']) && $response['nextRecordsUrl']) {

                        $prev = Configuration::get('WK_SALESFORCE_PREV_RECORD_URL');
                        Configuration::updateGlobalValue('WK_SALESFORCE_CURRENT_RECORD_URL', $prev);

                        $nextUrl = explode('-', $nextRecordsUrl);
                        if ($nextUrl[1] >= 2000) {
                            $nextUrl[1] = $nextUrl[1] - 2000;
                        }
                        if ($nextUrl[1] == 0) {
                            Configuration::updateGlobalValue('WK_SALESFORCE_PREV_RECORD_URL', null);
                        } else {
                            Configuration::updateGlobalValue('WK_SALESFORCE_PREV_RECORD_URL', $nextUrl[0] . '-' . $nextUrl[1]);
                        }

                        Configuration::updateGlobalValue('WK_SALESFORCE_NEXT_RECORD_URL', $response['nextRecordsUrl']);
                    } elseif (isset($response['nextRecordsUrl']) && $response['nextRecordsUrl']) {
                        $currentValue = Configuration::get('WK_SALESFORCE_CURRENT_RECORD_URL');
                        Configuration::updateGlobalValue('WK_SALESFORCE_PREV_RECORD_URL', $currentValue);

                        $nextValue = Configuration::get('WK_SALESFORCE_NEXT_RECORD_URL');
                        Configuration::updateGlobalValue('WK_SALESFORCE_CURRENT_RECORD_URL', $nextValue);

                        Configuration::updateGlobalValue('WK_SALESFORCE_NEXT_RECORD_URL', $response['nextRecordsUrl']);
                    }
                } else {
                    $result['orders'] = json_decode(
                        json_encode($response),
                        true
                    );
                    if (!$currentPage) {
                        $currentValue = Configuration::get('WK_SALESFORCE_CURRENT_RECORD_URL');
                        Configuration::updateGlobalValue('WK_SALESFORCE_PREV_RECORD_URL', $currentValue);

                        $nextValue = Configuration::get('WK_SALESFORCE_NEXT_RECORD_URL');
                        Configuration::updateGlobalValue('WK_SALESFORCE_CURRENT_RECORD_URL', $nextValue);

                        Configuration::updateGlobalValue('WK_SALESFORCE_NEXT_RECORD_URL', '');
                    }
                }
                $result['isOrdersFound'] = 1;
                $result['isError'] = 0;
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
     * @param [type] $sfIdOrder salesforce order id
     *
     * @return void
     */
    public function getSalesForceOrderDetails($sfIdOrder)
    {
        try {

            $cols = array(
                'Id',
                'BillToContactId',
                'BillingCity',
                'BillingCountry',
                'BillingPostalCode',
                'BillingState',
                'BillingStreet',
                'ShipToContactId',
                'ShippingCity',
                'ShippingCountry',
                'ShippingPostalCode',
                'ShippingState',
                'ShippingStreet',
                'Status',
                'webkul_ess_ps__Product_tax__c',
                'webkul_ess_ps__Shipping_fee__c',
                'webkul_ess_ps__Voucher_Price__c',
                'webkul_ess_ps__Total_Order_Amount__c',
                'webkul_ess_ps__Prestashop_Order_status__c',
                'webkul_ess_ps__Prestashop_order_Carrier__c',
                'webkul_ess_ps__Prestashop_Payment_Method__c',

            );

            //order Field Mapping
            $field_map = json_decode(Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP'));
            if (isset($field_map) && !empty($field_map)) {
                foreach ($field_map as $map) {
                    $sf_field_name = $map->sf_field;

                    if (!in_array($sf_field_name, $cols)) {
                        $cols[] = $sf_field_name;
                    }
                }
            }
            $cols = implode(', ', $cols);

            $query = "SELECT " . $cols . ",
            Account.Id,
            Account.Name,";
            if (SALESFORCE_ORG == 'P') {
                $query .= "Account.PersonEmail,";
            }
            $query .= "Account.webkul_ess_ps__Prestashop_Customer_ID__c, (
                SELECT Id,
                OrderId,
                Description,
                CreatedDate,
                PricebookEntry.Product2.Name,
                PricebookEntry.Product2.Id,
                PricebookEntry.Product2.Description,
                PricebookEntry.Product2.IsActive,
                PricebookEntry.Product2.webkul_ess_ps__Ean13__c,
                PricebookEntry.Product2.webkul_ess_ps__Reference__c,
                PricebookEntry.Product2.webkul_ess_ps__UPC__c,
                PricebookEntry.Product2.webkul_ess_ps__Prestashop_Product_Image__c,
                PricebookEntry.Product2.webkul_ess_ps__Prestashop_Product_ID__c,
                Quantity,
                UnitPrice
                FROM OrderItems)
            FROM Order WHERE Id='" . pSQL($sfIdOrder) . "'";
            $response = WkSalesForceREST::getSObject($query);
            if (isset($response) && isset($response[0])) {
                return $response[0];
            }
        } catch (Exception $e) {
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getSalesForceStatusList()
    {
        $status_list = array();
        $fields = WkSalesForceREST::getObjectDescription('Order');

        if (is_array($fields)) {
            foreach ($fields as $column) {
                if ($column->name == 'Status') {
                    foreach ($column->picklistValues as $key => $status_val) {
                        $status_list[$key]['name'] = $status_val->label;
                        $status_list[$key]['value'] = $status_val->value;
                    }
                }
            }
        }

        return $status_list;
    }

    /**
     * Undocumented function
     *
     * @param boolean $id_lang language id
     *
     * @return void
     */
    public function getOrderStatusMap($id_lang = false)
    {
        $order_status_map = json_decode(Configuration::get('WK_SALESFORCE_ORDER_STATUS_MAP'), true);
        if ($order_status_map) {
            if ($id_lang) {
                foreach ($order_status_map as $key => $status_map) {
                    $order_status_map[$key]['ps_status_name'] = Db::getInstance()->getValue(
                        'SELECT `name`
                        FROM `' . _DB_PREFIX_ . 'order_state_lang`
                        WHERE `id_order_state` = ' . (int) $status_map['ps_status'] . '
                        AND `id_lang` = ' . (int) $id_lang
                    );
                }
            }
            return $order_status_map;
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $psStatus status
     *
     * @return void
     */
    public function getOrderStatusMapByPsStatus($psStatus)
    {
        $status_map = Configuration::get('WK_SALESFORCE_ORDER_STATUS_MAP');
        if ($status_map) {
            $status_map = json_decode($status_map, true);

            foreach ($status_map as $status) {
                if ($status['ps_status'] == $psStatus) {
                    return $status['sf_status'];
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
        $orderr_field_map = json_decode(Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP'), true);

        if ($orderr_field_map) {

            return $orderr_field_map;
        }

        return false;
    }

    //Get Order table columns name.
    public function getOrdersFieldsMap($id_lang = false)
    {
        $order_map = Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP');
        $status_map = json_decode($order_map, true);

        if (!empty($status_map)) {
            $ordersMappedFields = array_column($status_map, 'ps_field');
        }

        $database = Db::getInstance()->executeS('SELECT DATABASE()');
        $data_base_name = $database[0]['DATABASE()'];

        $sql = 'SHOW COLUMNS From ' . _DB_PREFIX_ . 'orders';
        // $sql = 'SELECT column_name FROM information_schema.columns WHERE table_schema = "'.$data_base_name.'"  AND table_name = "'._DB_PREFIX_.'orders"';
        $ordersFields = Db::getInstance()->executeS($sql);

        foreach ($ordersFields as $field) {
            if (isset($ordersMappedFields) && !empty($ordersMappedFields)) {
                if ($field['Extra'] != "auto_increment" && !in_array($field['Field'], $ordersMappedFields)) {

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

    public function getOrderMapBySfField($sfField)
    {
        $status_map = Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP');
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
     * @param [type] $psField prestashop Field
     * @param [type] $sfField salesforce Field
     *
     * @return void
     */

    public function saveOrderMap($psField, $sfField)
    {
        $status_map = Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP');
        if ($status_map) {
            $status_map = json_decode($status_map, true);
            $index = count($status_map);
            $status_map[$index] = array('ps_field' => $psField, 'sf_field' => $sfField);
            Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_FIELD_MAP', json_encode($status_map));
        } else {
            Configuration::updateGlobalValue(
                'WK_SALESFORCE_ORDER_FIELD_MAP',
                json_encode(array(array('ps_field' => $psField, 'sf_field' => $sfField)))
            );
        }
    }

    public function getSalesForceOrderList()
    {
        $orders_field_map = Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP');
        $status_map = json_decode($orders_field_map, true);
        if (!empty($status_map)) {
            $SfFields = array_column($status_map, 'sf_field');
        }

        $status_list = array();
        $fields = WkSalesForceREST::getObjectDescription('Order');

        if (is_array($fields)) {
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
     * @param string $sfStatus salesforce order status
     *
     * @return void
     */
    public function getOrderStatusMapBySfStatus($sfStatus)
    {
        $status_map = Configuration::get('WK_SALESFORCE_ORDER_STATUS_MAP');
        if ($status_map) {
            $status_map = json_decode($status_map, true);
            foreach ($status_map as $status) {
                if ($status['sf_status'] == $sfStatus) {
                    return $status['ps_status'];
                }
            }
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $sfField salesforce Fields
     *
     * @return void
     */

    public function deleteOrderMapBySfField($sfField)
    {
        $ord_field_map = json_decode(Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP'), true);

        if ($ord_field_map) {

            foreach ($ord_field_map as $key => $map) {
                if ($map['sf_field'] == $sfField) {
                    unset($ord_field_map[$key]);
                    $ord_field_map = array_values($ord_field_map);
                    if (empty($ord_field_map)) {
                        Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_FIELD_MAP', '');
                    } else {
                        Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_FIELD_MAP', json_encode($ord_field_map));
                    }

                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $psStatus prestashop status
     * @param [type] $sfStatus salesforce status
     *
     * @return void
     */
    public function saveOrderStatusMap($psStatus, $sfStatus)
    {
        $status_map = Configuration::get('WK_SALESFORCE_ORDER_STATUS_MAP');
        if ($status_map) {
            $status_map = json_decode($status_map, true);
            $index = count($status_map);
            $status_map[$index] = array('ps_status' => $psStatus, 'sf_status' => $sfStatus);
            Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_STATUS_MAP', json_encode($status_map));
        } else {
            Configuration::updateGlobalValue(
                'WK_SALESFORCE_ORDER_STATUS_MAP',
                json_encode(array(array('ps_status' => $psStatus, 'sf_status' => $sfStatus)))
            );
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $psStatusId prestashop status id
     *
     * @return void
     */
    public function deleteOrderStatusMapByPsStatusId($psStatusId)
    {
        $obj_order_mapping = new WkSalesForceOrdersMapping();
        $status_map = $obj_order_mapping->getOrderStatusMap();
        if (is_array($status_map)) {
            foreach ($status_map as $key => $map) {
                if ($map['ps_status'] == $psStatusId) {
                    unset($status_map[$key]);
                    $status_map = array_values($status_map);
                    if (empty($status_map)) {
                        Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_STATUS_MAP', '');
                    } else {
                        Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_STATUS_MAP', json_encode($status_map));
                    }

                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $sfStatus salesforce status
     *
     * @return void
     */
    public function deleteOrderStatusMapBySfStatus($sfStatus)
    {
        $obj_order_mapping = new WkSalesForceOrdersMapping();
        $status_map = $obj_order_mapping->getOrderStatusMap();
        if (is_array($status_map)) {
            foreach ($status_map as $key => $map) {
                if ($map['sf_status'] == $sfStatus) {
                    unset($status_map[$key]);
                    $status_map = array_values($status_map);
                    if (empty($status_map)) {
                        Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_STATUS_MAP', '');
                    } else {
                        Configuration::updateGlobalValue('WK_SALESFORCE_ORDER_STATUS_MAP', json_encode($status_map));
                    }

                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $datatime date time
     *
     * @return void
     */
    public function getmodifiedDateForPS($datatime)
    {
        $expl_time = explode('T', $datatime);
        $time_modify = Tools::substr($expl_time[1], 0, -5);
        $createdtime = $expl_time[0] . ' ' . $time_modify;
        return $createdtime;
    }

    /**
     * Function for creating order at prestashop end in case of import
     *
     * @param [type] $productDetails    product details
     * @param [type] $psCustomerId      customer id
     * @param [type] $shippingIdAddress address id
     * @param [type] $billingAddressId  billing address id
     * @param [type] $defaultCarrier    carrier
     *
     * @return void
     */
    public function createOrderCart(
        $productDetails,
        $psCustomerId,
        $shippingIdAddress,
        $billingAddressId,
        $defaultCarrier
    ) {
        //Creating ps_cart table
        $objCart = new Cart();
        $customer = new Customer($psCustomerId);
        $objCart->id_shop = (int) Context::getContext()->shop->id;
        $objCart->id_shop_group = (int) Context::getContext()->shop->id_shop_group;
        $objCart->id_carrier = $defaultCarrier;
        $objCart->id_lang = Configuration::get('PS_LANG_DEFAULT');
        $objCart->id_address_delivery = $shippingIdAddress;
        $objCart->id_address_invoice = $billingAddressId;
        $objCart->id_currency = Configuration::get('PS_CURRENCY_DEFAULT');
        $objCart->id_customer = $psCustomerId;
        $objCart->secure_key = $customer->secure_key;
        $dateadd = $this->getmodifiedDateForPS($productDetails[0]['date_add']);
        //$objCart->date_add = $dateadd;
        //$objCart->date_upd = $dateadd;
        $objCart->save(false, false);
        $idCart = $objCart->id;

        //Creating ps_cart_product table
        if ($idCart) {
            foreach ($productDetails as $product) {
                Db::getInstance()->insert(
                    'cart_product',
                    array(
                        'id_cart' => $idCart,
                        'id_product' => $product['product_id'],
                        'id_address_delivery' => $shippingIdAddress,
                        'id_product_attribute' => 0,
                        'quantity' => $product['qty'],
                        'date_add' => $dateadd,
                    )
                );
            }

            return $idCart;
        } else {
            return false;
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $productDetails       product details
     * @param [type] $psIdCustomer         customer id
     * @param [type] $shippingIdAddress    address id
     * @param [type] $billingAddressId     billing address id
     * @param [type] $defaultCarrier       carrier
     * @param [type] $defaultPaymentMethod payment method
     * @param [type] $defaultPaymentModule payment module
     * @param [type] $psStatusId           status id
     * @param [type] $idCart               cart id
     * @param [type] $orderDetails         order data
     *
     * @return void
     */
    public function createPsOrder(
        $productDetails,
        $psIdCustomer,
        $shippingIdAddress,
        $billingAddressId,
        $defaultCarrier,
        $defaultPaymentMethod,
        $defaultPaymentModule,
        $psStatusId,
        $idCart,
        $orderDetails
    ) {
        $defaultPaymentModuleName = '';
        $paymentModules = PaymentModule::getInstalledPaymentModules();
        foreach ($paymentModules as $payment_method) {

            $moduleObj = Module::getInstanceByName($payment_method['name']);
            if ($moduleObj->displayName == $defaultPaymentMethod) {
                $defaultPaymentModuleName = $payment_method['name'];
            }
        }
        //Modified date
        $createdtime = date('Y-m-d h:i:s', time());
        $objOrder = new Order();
        $customer = new Customer($psIdCustomer);
        $objOrder->id_currency = Configuration::get('PS_CURRENCY_DEFAULT');
        $objOrder->id_address_delivery = $shippingIdAddress;
        $objOrder->id_address_invoice = $billingAddressId;
        $objOrder->id_cart = $idCart;
        $objOrder->id_shop = (int) Context::getContext()->shop->id;
        $objOrder->id_shop_group = (int) Context::getContext()->shop->id_shop_group;
        $objOrder->id_lang = Configuration::get('PS_LANG_DEFAULT');
        $objOrder->id_customer = $psIdCustomer;
        $objOrder->id_carrier = $defaultCarrier;
        $objOrder->payment = $defaultPaymentMethod;
        $objOrder->module = $defaultPaymentModuleName;

        //Total Products
        $total_product = 0;
        foreach ($productDetails as $cartProduct) {
            $total_product += $cartProduct['qty'] * $cartProduct['price'];
        }

        $product_tax = 0;
        if (isset($orderDetails->webkul_ess_ps__Product_tax__c)) {
            $product_tax = (float) Tools::ps_round(
                (float) $orderDetails->webkul_ess_ps__Product_tax__c,
                2
            );
        }
        $cart_rule_price = 0;
        if (isset($orderDetails->webkul_ess_ps__Voucher_Price__c)) {
            $cart_rule_price = (float) Tools::ps_round(
                (float) $orderDetails->webkul_ess_ps__Voucher_Price__c,
                2
            );
        }

        $total_shipping = 0;
        if (isset($orderDetails->webkul_ess_ps__Shipping_fee__c)) {
            $total_shipping = (float) Tools::ps_round(
                (float) $orderDetails->webkul_ess_ps__Shipping_fee__c,
                2
            );
        }

        $objOrder->total_paid_real = 0.00;
        $total_product = (float) Tools::ps_round((float) $total_product, 2);
        $total_paid = ($total_product + $total_shipping - $cart_rule_price);
        $objOrder->total_paid = ($total_paid + $product_tax);
        $objOrder->total_paid_tax_incl = ($total_paid + $product_tax);
        $objOrder->total_paid_tax_excl = $total_paid;
        $objOrder->total_products = $total_product;
        $objOrder->total_products_wt = ($product_tax + $total_product);

        $objOrder->conversion_rate = (float) 1;
        $objOrder->reference = Order::generateReference();

        $objOrder->total_shipping = $total_shipping;
        $objOrder->total_shipping_tax_incl = $total_shipping;
        $objOrder->total_shipping_tax_excl = $total_shipping;

        $objOrder->current_state = $psStatusId;
        $objOrder->secure_key = $customer->secure_key;

        $objOrder->date_add = $createdtime;
        $objOrder->date_upd = $createdtime;
        $objOrder->invoice_date = '0000-00-00 00:00:00';
        $objOrder->delivery_date = '0000-00-00 00:00:00';
        $objOrder->round_mode = 2;
        $objOrder->round_type = 2;

        //Order Field Mapping
        $field_map = json_decode(Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP'));
        if (isset($field_map) && !empty($field_map)) {
            foreach ($field_map as $map) {

                $sf_field_name = $map->sf_field;
                $ps_field_name = $map->ps_field;
                if (isset($orderDetails->$sf_field_name)) {
                    $objOrder->$ps_field_name = $orderDetails->$sf_field_name;
                }
            }
        }

        $objOrder->save(false);
        $id_order = $objOrder->id;
        if ($id_order) {
            //Creating order details for all products in this order cart
            foreach ($productDetails as $cartProduct) {
                $this->createPsOrderDetails($id_order, $cartProduct);
            }

            //Creating order carrier
            $objOrderCarrier = new OrderCarrier();
            $objOrderCarrier->id_order = (int) $id_order;
            $objOrderCarrier->id_carrier = (int) $defaultCarrier;
            $objOrderCarrier->shipping_cost_tax_excl = $total_shipping;
            $objOrderCarrier->shipping_cost_tax_incl = $total_shipping;
            $objOrderCarrier->date_add = $createdtime;
            $objOrderCarrier->save(false);

            $orderHistory = new OrderHistory();
            $orderHistory->id_order = (int) $id_order;
            $orderHistory->id_order_state = $psStatusId;
            $orderHistory->id_employee = 0;

            return $id_order;
        } else {
            return false;
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $idOrder  order id
     * @param [type] $cartItem cart items
     *
     * @return void
     */
    public function createPsOrderDetails($idOrder, $cartItem)
    {
        $id_lang = Configuration::get('PS_LANG_DEFAULT');
        $objOrderDetails = new OrderDetail();
        $objProduct = new Product($cartItem['product_id'], false, $id_lang);
        $objOrderDetails->id_order = $idOrder;
        $objOrderDetails->id_warehouse = 1;
        $objOrderDetails->id_shop = (int) Context::getContext()->shop->id;
        $objOrderDetails->product_id = (int) $cartItem['product_id'];
        if (array_key_exists('name', $cartItem)) {
            $objOrderDetails->product_name = $cartItem['name'];
        } else {
            $objOrderDetails->product_name = $objProduct->name;
        }

        $objOrderDetails->product_quantity = (int) $cartItem['qty'];
        $objOrderDetails->product_quantity_in_stock = (int) ($cartItem['qty']);
        $objOrderDetails->product_ean13 = $objProduct->ean13;
        $objOrderDetails->product_upc = $objProduct->upc;
        $objOrderDetails->product_reference = $objProduct->reference;
        $objOrderDetails->product_supplier_reference = $objProduct->supplier_reference;
        $objOrderDetails->product_weight = (float) 0;
        $objOrderDetails->id_warehouse = 0;

        $product_price = (float) Tools::ps_round((float) $cartItem['price'], 2);
        $objOrderDetails->product_price = $product_price;
        $objOrderDetails->total_price_tax_incl = $product_price * $cartItem['qty'];
        $objOrderDetails->total_price_tax_excl = $product_price * $cartItem['qty'];
        $objOrderDetails->unit_price_tax_excl = $product_price;
        $objOrderDetails->unit_price_tax_incl = $product_price;
        $objOrderDetails->save();
    }

    /**
     * Undocumented function
     *
     * @param [type] $idOrder   orderid
     * @param [type] $sfIdOrder salesforce order id
     *
     * @return void
     */
    public function updateOrderIdOnSalesForce($idOrder, $sfIdOrder)
    {
        $sObject = new stdclass();
        $sObject->webkul_ess_ps__Prestashop_Order_ID__c = $idOrder;
        try {

            $updOrder = WkSalesForceREST::updateSObject('Order', $sfIdOrder, json_encode($sObject));
        } catch (Exception $e) {
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $carrierName carrier name
     *
     * @return void
     */
    public static function getCarrierIdByName($carrierName)
    {
        $result = Db::getInstance()->getValue(
            'SELECT `id_carrier`
            FROM `' . _DB_PREFIX_ . 'carrier`
            WHERE LOWER(name) = \'' . pSQL(Tools::strtolower($carrierName)) . '\'
            AND `deleted` = 0
            AND `active` = 1'
        );

        if ($result) {
            return (int) $result;
        }

        return false;
    }

    /**
     * Export Invoice of Order to Salesforce
     * @param [type] $orderId Order Id for invoice
     * @return void
     */
    public static function exportInvoiceToSalesforce($orderId)
    {
        try {
            $order_invoice_list = $orderId->getInvoicesCollection();
            $pdf = new PDF($order_invoice_list, PDF::TEMPLATE_INVOICE, Context::getContext()->smarty);
            $pdf_content = $pdf->render(false);
            if (!empty($pdf_content)) {
                $pdf_name = Configuration::get('PS_INVOICE_PREFIX', (int) $orderId->id_lang, null, $orderId->id_shop) . sprintf('%06d', $orderId->invoice_number) . '.pdf';
                $pdfSync = new stdClass();
                $pdfSync->Title = $pdf_name;
                $pdfSync->VersionData = base64_encode($pdf_content);
                $query = "SELECT Id,Title from ContentVersion WHERE (Title='$pdf_name')";
                $docExists = WkSalesForceREST::getSObject($query, '', 1);

                if (!$docExists) {
                    $pdfSync->IsMajorVersion = false;
                    $pdfSync->PathOnClient = $pdf_name;
                    $result = WkSalesForceREST::insertSObject('ContentVersion', json_encode($pdfSync));
                    if (!is_array($result)) {
                        return $result;
                    } else {
                        return false;
                    }
                } else {
                    $Id = $docExists[0]->Id;
                    $result = WkSalesForceREST::updateSObject('ContentVersion', $Id, json_encode($pdfSync));
                    return $Id;
                }
            }
        } catch (Exception $ex) {
            //Implement logger
        }
        return false;
    }
    /**
     * Link Invoice File to Order in Salesforce
     * @param [type] $orderId Order Id for invoice
     * @return bool
     */
    public static function linkInvoiceToOrder($orderId, $sfOrderId)
    {
        try {
            $orderDetails = new Order((int) $orderId);
            $sfPDFId = self::exportInvoiceToSalesforce($orderDetails);
            if ($sfPDFId) {
                $docExists = WkSalesForceREST::getSObject("SELECT ContentDocumentId FROM ContentVersion WHERE Id='$sfPDFId'");

                if ($docExists) {
                    $mediaLink = new stdClass();
                    $mediaLink->LinkedEntityId = $sfOrderId;
                    $mediaLink->ShareType = 'I';
                    $mediaLink->Visibility = 'AllUsers';

                    $mediaLink->ContentDocumentId = $docExists[0]->ContentDocumentId;
                    WkSalesForceREST::insertSObject('ContentDocumentLink', json_encode($mediaLink));
                }
            }
        } catch (Exception $ex) {
            //Implement logger
        }
    }
}
