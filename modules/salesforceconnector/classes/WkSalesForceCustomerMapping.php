<?php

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
class WkSalesForceCustomerMapping extends ObjectModel
{
    public $id;
    public $presta_customer_id;
    public $salesforce_account_id;
    // public $date_add;
    public $date_upd;

    public static $definition = array(
        'table' => 'wk_salesforce_customer_mapping',
        'primary' => 'id',
        'fields' => array(
            'presta_customer_id' => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt', 'required' => true),
            'salesforce_account_id' => array('type' => self::TYPE_STRING, 'required' => true),
            // 'date_add' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat'),
            'date_upd' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat'),
            'map_error' => array('type' => self::TYPE_STRING),
        ),
    );

    /**
     * Undocumented function
     *
     * @return void
     */
    public function deleteCustomerMapping($prestaCustomerId)
    {
        try {

            //get the map id from this table to remove entry of contact id in wk_salesforce_customer_address_mapping table
            $mapData = DB::getInstance()->getRow(
                'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`
                WHERE `presta_customer_id` = ' . (int) $prestaCustomerId
            );
            $mapId = $mapData['id'];

            $deleteCustomer = DB::getInstance()->execute(
                'DELETE FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`
                WHERE `presta_customer_id` = ' . (int) $prestaCustomerId
            );

            if (isset($mapId) && $mapId) {
                $deleteAddress = DB::getInstance()->execute(
                    'DELETE FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping`
                    WHERE `cust_mapping_id` = ' . (int) $mapId
                );
            }

            if (isset($deleteAddress) && $deleteAddress && isset($deleteCustomer) && $deleteCustomer) {
                return 'deleted';
            }
        } catch (Exception $e) {
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $psCustomerId customer id
     *
     * @return void
     */
    public function getDataByPSCustomerId($psCustomerId)
    {
        try {
            return DB::getInstance()->getRow(
                'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`
                WHERE `presta_customer_id` = ' . (int) $psCustomerId
            );
        } catch (Exception $e) {
        }
    }

    /**
     * Undocumented function
     *
     * @param [type] $customerMapId map id
     *
     * @return void
     */
    public function deleteCustomerAddressmapping($customerMapId)
    {
        try {
            $deleted = DB::getInstance()->execute(
                'DELETE FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping`
                WHERE `cust_mapping_id` = ' . (int) $customerMapId
            );
            if (isset($deleted) && $deleted) {
                return 'deleted';
            }
        } catch (Exception $e) {
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getMapErrorByCustomerId($customerId)
    {
        try {
            return DB::getInstance()->getRow(
                'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`
                WHERE `presta_customer_id` = ' . (int) $customerId
            );
        } catch (Exception $e) {
        }
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getAllMappedCustomer()
    {
        return DB::getInstance()->executeS(
            'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`'
        );
    }

    /**
     * Undocumented function
     *
     * @param [type] $idCustomer id
     *
     * @return void
     */
    public function getCustomerDetails($idCustomer)
    {
        $query = 'SELECT ';

        //if (SALESFORCE_ORG == 'B') {
        $query .= 'address.*,
            state.`name` AS `state`, country_lang.`name` AS `country`,';
        //}
        if (MULTI_SHOP == "T") {
            $query .= 'customer.`id_shop`, ';
        }
        $query .= ' MAX(orders.`id_order`) AS `id_order`,customer.*, customer.`email` AS `email`,
        customer.`lastname` AS `lastname`,
        customer.`is_guest` AS `is_guest`,
        customer.`firstname` AS `firstname`,
        customer.`id_customer` AS `id_customer`,
        wkrcf.`field_value` as consenso
        FROM `' . _DB_PREFIX_ . 'customer` AS `customer` LEFT JOIN `' . _DB_PREFIX_ . 'orders` AS `orders`
        ON (customer.`id_customer` = orders.`id_customer`)';
        //if (SALESFORCE_ORG == 'B') {
        $query .= 'LEFT JOIN `' . _DB_PREFIX_ . 'address` AS `address`
            ON (
                customer.`id_customer` = address.`id_customer`
                AND address.`deleted` = 0
            )
            LEFT JOIN `' . _DB_PREFIX_ . 'state` AS `state`
            ON (state.`id_state` = address.`id_state`)
            LEFT JOIN `' . _DB_PREFIX_ . 'country` AS `country`
            ON (address.`id_country` = country.`id_country`)
            LEFT JOIN `' . _DB_PREFIX_ . 'country_lang` AS `country_lang`
            ON (
                country_lang.`id_country` = country.`id_country`
                AND country_lang.`id_lang` = ' . (int) Configuration::get('PS_LANG_DEFAULT') . '
            )
            LEFT JOIN `' . _DB_PREFIX_ . 'wk_registration_custom_field_values` AS wkrcf
            ON (
                customer.`id_customer` = wkrcf.`cust_id` AND wkrcf.`field_id` = 4
            )';
        //}
        if (is_array($idCustomer)) {
            $query .= ' WHERE customer.`id_customer` IN (' . implode(",", $idCustomer) . ')';
        } else {
            $query .= ' WHERE customer.`id_customer` = ' . (int) $idCustomer;
        }
        $query .= ' GROUP BY customer.`id_customer`';
        $res = Db::getInstance()->executeS(
            $query
        );

        return $res;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getCustomersWhoDidNotSynch($filters = array())
    {
        $query = 'SELECT
                MAX(orders.`id_order`) AS `id_order`,
                customer.`id_customer` AS `id_customer`,
                customer.`is_guest` AS `is_guest`,
                customer.`email` AS `email`,
                customer.`firstname` AS `firstname`, customer.*, customer.`lastname` AS `lastname`,  wkrcf.`field_value` as consensus
            FROM `' . _DB_PREFIX_ . 'customer` AS `customer`
            LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping` AS sfcm ON sfcm.`presta_customer_id`= customer.`id_customer`
            LEFT JOIN `' . _DB_PREFIX_ . 'orders` AS `orders`
            ON (customer.`id_customer` = orders.`id_customer`)
            LEFT JOIN `' . _DB_PREFIX_ . 'wk_registration_custom_field_values` AS wkrcf
            ON (
                customer.`id_customer` = wkrcf.`cust_id` AND wkrcf.`field_id` = 4
            )';
        foreach ($filters as $key => $value) {
            if (strcmp($key, 'salesforcecustomerswk_salesforce_customer_mappingFilter_a!map_error') == 0) {
                if (strcmp($value, 'Unsynced') == 0) {
                    $query .= ' WHERE (sfcm.salesforce_account_id IS NULL OR sfcm.salesforce_account_id = "")';
                }

                if (strcmp($value, 'Synced') == 0) {
                    $query .= ' WHERE (sfcm.salesforce_account_id IS NOT NULL AND sfcm.salesforce_account_id != "")';
                }

                if (strcmp($value, 'Error') == 0) {
                    $query .= ' WHERE (sfcm.map_error IS NOT NULL AND sfcm.`map_error` != "")';
                }

            }
        }
        $query .= ' WHERE customer.`id_shop` = 1';
        $query .= ' GROUP BY customer.`id_customer` ORDER BY customer.`id_customer`';
        return Db::getInstance()->executeS($query);
    }

    /**
     * Undocumented function
     *
     * @param [type] $idAddress  Address id
     * @param [type] $contactId  Salesforce Contact Id
     * @param [type] $accountId  Salesforce account Id
     * @param [type] $idCustomer Customer Id

     * @return void
     */
    public static function updateAddressIDAndContactAndAccountByCustomerID($idAddress, $contactId, $accountId, $idCustomer)
    {
        if ($contactId && $accountId && $idCustomer) {
            $update_array = array(
                'salesforce_account_id' => $accountId,
                'salesforce_contact_id' => $contactId,
            );
            if ($idAddress) {
                $update_array['presta_address_id'] = $idAddress;
            }

            return DB::getInstance()->update(
                'wk_salesforce_customer_mapping',
                $update_array,
                '`presta_customer_id` = ' . (int) $idCustomer
            );
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $customerList customer data

     * @return void
     */
    public function createAccountProcessBulk($customerList)
    {
        $result = array(
            'response' => array(),
            'status' => '',
            'total' => 0,
        );

        $successCustomerList = array();
        $accountMappingData = array(); // customer mapping data
        $dateTime = date('Y-m-d H:i:s');
        $objSfModule = new SalesforceConnector();

        $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
        $customerResponse = $this->createOrUpdateAccountBulk(
            $customerList
        );

        foreach ($customerList as $customerKey => $customer) {

            $id = $customer['id_customer'];
            $result['response'][$id]['id_customer'] = $id;
            $result['response'][$id]['customer_name'] = $customer['firstname'] . ' ' . $customer['lastname'];
            $result['total'] += 1;
            if (isset($customerResponse[$id]['isError']) && $customerResponse[$id]['isError'] != 1) {
                $result['response'][$id]['status'] = 'Success';
                $result['status'] = 'Success';

                $map = $this->getDataByPSCustomerId($id);

                if ($map) {
                    $objCustomerMapping = new WkSalesForceCustomerMapping($map['id']);
                    $objCustomerMapping->salesforce_account_id = $customerResponse[$id]['account_id'];
                    $objCustomerMapping->map_error = '';
                    $objCustomerMapping->save();
                } else {
                    // create customer map
                    $accountMappingData = array(
                        'presta_customer_id' => $id,
                        'salesforce_account_id' => $customerResponse[$id]['account_id'],
                        'map_error' => '',
                        'date_upd' => $dateTime,
                    );
                }

                $result['response'][$id]['accountId'] = $customerResponse[$id]['account_id'];
                $result['response'][$id]['msg']['accountMsg'] = $objSfModule->l(
                    'Account created/updated successfully.',
                    'WkSalesForceCustomerMapping'
                );
                $successCustomerList[] = $id;
            } elseif (isset($customerResponse[$id]) && isset($customerResponse[$id]['errorMsg'])) {
                $result['status'] = 'Failed';
                $result['msg'] = $customerResponse[$id]['errorMsg'];
                $accountMappingData = array(
                    'presta_customer_id' => $id,
                    'salesforce_account_id' => '',
                    'map_error' => str_replace("'", "", $customerResponse[$id]['errorMsg']),
                    'date_upd' => $dateTime,
                );
                $result['response'][$id]['status'] = 'Failed';
                $result['response'][$id]['msg']['accountError'] = $customerResponse[$id]['errorMsg'];
            }
            // insert customer mapping data
            if ($accountMappingData) {

                $this->insertAccountData($accountMappingData);
            }
        }

        if (SALESFORCE_ORG == 'B') {
            // get customer address lists
            try {
                if (isset($successCustomerList) && count($successCustomerList)) {

                    $customerAddressList = $objCustomerAddressMapping->getAddressesByCustomerList(
                        implode(
                            ",",
                            $successCustomerList
                        )
                    );
                    $updCustomerAddressList = array();

                    foreach ($customerAddressList as $ind => $customerAddress) {
                        if ($ind == 0) {
                            $updCustomerAddressList[$ind] = $customerAddress;
                        }

                        if (isset($updCustomerAddressList[$ind - 1]) && $updCustomerAddressList[$ind - 1]['id_customer'] != $customerAddress['id_customer']) {
                            $updCustomerAddressList[$ind] = $customerAddress;
                        }
                    }
                    $customerAddressList = $updCustomerAddressList;
                }
            } catch (Exception $e) {
            }

            if (isset($customerAddressList) && count($customerAddressList)) {
                // divide customer address list into 200 for bulk API
                $customerAddressList = array_chunk($customerAddressList, 200);

                foreach ($customerAddressList as $i => $addressChunk) {
                    $contactMappingData = array();
                    //create address on salesforce
                    $addressRespose = $objCustomerAddressMapping->createOrUpdateContactBulk(
                        $addressChunk,
                        $result['response']
                    );
                    if (isset($addressRespose[$addressChunk[$i]['id_customer']]['isError']) && $addressRespose[$addressChunk[$i]['id_customer']]['isError']) {

                        foreach ($addressChunk as $address) {
                            $result['response'][$address['id_customer']]['msg']['contactError'] = $addressRespose[$addressChunk[0]['id_customer']]['errorMsg'];
                        }
                        $contactMappingData = array(
                            'cust_mapping_id' => $address['customerMapId'],
                            'presta_address_id' => $address['id_address'],
                            'salesforce_contact_id' => '',
                            'map_error' => str_replace("'", "", $addressRespose[$addressChunk[0]['id_customer']]['errorMsg']),
                            'date_upd' => $dateTime,
                        );
                    } else {

                        foreach ($addressChunk as $addressKey => $address) {

                            if (isset($addressRespose[$addressChunk[$addressKey]['id_address']]['isError']) && $addressRespose[$addressChunk[$addressKey]['id_address']]['isError'] == 0) {

                                // create address map
                                $contactMappingData = array(
                                    'cust_mapping_id' => $address['customerMapId'],
                                    'presta_address_id' => $address['id_address'],
                                    'salesforce_contact_id' => $addressRespose[$addressChunk[$addressKey]['id_address']]['contact_id'],
                                    'map_error' => '',
                                    'date_upd' => $dateTime,
                                );
                                $result['response'][$id]['contactId'] = $addressRespose[$addressChunk[$addressKey]['id_address']]['contact_id'];
                                $result['response'][$address['id_customer']]['msg']['contactMsg'] = $objSfModule->l(
                                    'Contact created/updated successfully.',
                                    'WkSalesForceCustomerMapping'
                                );
                            } elseif (
                                isset($addressRespose[$addressChunk[0]['id_customer']]->errors) && isset($addressRespose[$addressChunk[0]['id_customer']]->errors[0]->message)
                            ) {

                                $contactMappingData = array(
                                    'cust_mapping_id' => $address['customerMapId'],
                                    'presta_address_id' => $address['id_address'],
                                    'salesforce_contact_id' => '',
                                    'map_error' => str_replace("'", "", $address['id_customer']['errorMsg']),
                                    'date_upd' => $dateTime,
                                );
                                $result[$address['id_customer']]['msg']['contactError'] = $addressRespose[$addressChunk[$addressKey]['id_address']]->errors[0]->message;
                            } elseif (isset($addressRespose[$address['id_address']]['isError']) && $addressRespose[$address['id_address']]['isError'] == 1) {

                                $contactMappingData = array(
                                    'cust_mapping_id' => $address['customerMapId'],
                                    'presta_address_id' => $address['id_address'],
                                    'salesforce_contact_id' => '',
                                    'map_error' => str_replace("'", "", $addressRespose[$address['id_address']]['errorMsg']),
                                    'date_upd' => $dateTime,
                                );
                                $result[$address['id_customer']]['msg']['contactError'] = $addressRespose[$address['id_address']]['errorMsg'];
                            }
                        }
                    }

                    // insert address map data
                    if ($contactMappingData) {
                        $objCustomerAddressMapping->insertContactData($contactMappingData);
                    }
                }
            }
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $customerList customer list
     *
     * @return void
     */
    public function createOrUpdateAccountBulk($customerList)
    {
       
        if (SALESFORCE_ORG == 'P') {
            $personRecordType = Configuration::get('WK_SALESFORCE_RECORD_TYPE');
        } else {
            $synContactToIndividual = Configuration::get('WK_SALESFORCE_SYNC_CONTACT_TO_INDIVIDUAL');

            if ($synContactToIndividual == '0') {
                $synContactMainAccount = Configuration::get('WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER');
            }
        }

        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }

        $result = array();

        foreach ($customerList as $customer) {
            // echo '<pre> --';print_r($customer);echo '</pre>';//die;
            $requestArr = [];
            if (isset($customer['is_guest']) && $customer['is_guest']) {
                $synGuestContactMainAccount = Configuration::get('WK_SALESFORCE_ACCOUNT_FOR_GUEST');
            }
            $sObject = new stdclass();
            if (SALESFORCE_ORG == 'B') {
                $sObject->Name = $customer['firstname'] . ' ' . $customer['lastname'];
                if (array_key_exists('company', $customer)) {
                    if ($customer['company']) {
                        $sObject->Name = $customer['company'];
                    }
                } else if (!empty($customerAddresses)) {
                    if (array_key_exists('company', $customerAddresses[0])) {
                        if ($customerAddresses[0]['company']) {
                            $sObject->Name = $customerAddresses[0]['company'];
                        }
                    }
                }
            }

            if (MULTI_SHOP == 'T' && array_key_exists('id_shop', $customer)) {
                $sObject->webkul_ess_ps__Prestashop_Shop_Id__c = $customer['id_shop'];
            }
            $customerAddresses = $this->getCustomerDetails($customer['id_customer']);
            if (isset($customerAddresses) && !empty($customerAddresses)) {

                if (isset($customerAddresses[0]['country'])) {
                    $sObject->BillingCountry = $customerAddresses[0]['country'];
                    $sObject->ShippingCountry = $customerAddresses[0]['country'];
                    if (SALESFORCE_ORG == 'P') {
                        $sObject->PersonMailingCountry = $customerAddresses[0]['country'];
                        $sObject->PersonOtherCountry = $customerAddresses[0]['country'];
                    }
                }

                if (isset($customerAddresses[0]['state'])) {
                    $sObject->BillingState = $customerAddresses[0]['state'];
                    $sObject->ShippingState = $customerAddresses[0]['state'];
                    if (SALESFORCE_ORG == 'P') {
                        $sObject->PersonMailingState = $customerAddresses[0]['state'];
                        $sObject->PersonOtherState = $customerAddresses[0]['state'];
                    }
                }

                if (isset($customerAddresses[0]['phone'])) {
                    if (SALESFORCE_ORG == 'P') {
                        $sObject->PersonAssistantPhone = $customerAddresses[0]['phone'];
                        $sObject->PersonHomePhone = $customerAddresses[0]['phone'];
                        $sObject->PersonOtherPhone = $customerAddresses[0]['phone'];
                    }
                    $sObject->Phone = $customerAddresses[0]['phone'];
                }

                if (isset($customerAddresses[0]['city'])) {
                    if (SALESFORCE_ORG == 'P') {
                        $sObject->PersonMailingCity = $customerAddresses[0]['city'];
                        $sObject->PersonOtherCity = $customerAddresses[0]['city'];
                    }
                    $sObject->BillingCity = $customerAddresses[0]['city'];
                    $sObject->ShippingCity = $customerAddresses[0]['city'];
                }

                if (isset($customerAddresses[0]['postcode'])) {
                    if (SALESFORCE_ORG == 'P') {
                        $sObject->PersonMailingPostalCode = $customerAddresses[0]['postcode'];
                        $sObject->PersonOtherPostalCode = $customerAddresses[0]['postcode'];
                    }
                    $sObject->BillingPostalCode = $customerAddresses[0]['postcode'];
                    $sObject->ShippingPostalCode = $customerAddresses[0]['postcode'];
                }

                if (isset($customerAddresses[0]['address1']) || isset($customerAddresses[0]['address2'])) {

                    $sObject->BillingStreet = $customerAddresses[0]['address1'] . ' ' . $customerAddresses[0]['address2'];
                    $sObject->ShippingStreet = $customerAddresses[0]['address1'] . ' ' . $customerAddresses[0]['address2'];
                    if (SALESFORCE_ORG == 'P') {
                        $sObject->PersonMailingStreet = $customerAddresses[0]['address1'] . ' ' . $customerAddresses[0]['address2'];
                    }
                }
            }

            if (SALESFORCE_ORG == 'P') {
                if (isset($personRecordType) && $personRecordType) {
                    $sObject->RecordTypeId = $personRecordType;
                    $sObject->FirstName = $customer['firstname'];
                    $sObject->LastName = $customer['lastname'];

                    $sObject->PersonEmail = $customer['email'];
                    $sObject->PersonAssistantName = $customer['firstname'] . ' ' . $customer['lastname'];
                } else {
                    $result[$customer['id_customer']]['isError'] = 1;
                    $result[$customer['id_customer']]['errorMsg'] = 'Select/Save Person Record Type from Module Configuration.';
                }
                if (isset($customer['address1']) || isset($cutomer['address2'])) {
                    $sObject->PersonMailingStreet = $customer['address1'] . ' ' . $customer['address2'];
                }

                if (isset($customer['phone_mobile'])) {
                    $sObject->PersonMobilePhone = $customer['phone'];
                }
                if (array_key_exists('consenso', $customer)) {
                    // if (!empty($customer['consenso']) && str_contains($customer['consenso'], 'DO IL'))
                    if (!empty($customer['consenso']) && strpos($customer['consenso'], 'DO IL') !== false) {
                        $sObject->Consenso_Marketing__pc = true;
                    } else {
                        $sObject->Consenso_Marketing__pc = false;
                    }
    
                }

            }

            if (isset($customer['phone'])) {
                $sObject->Phone = $customer['phone'];
            }

            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                $sObject->CurrencyIsoCode = $corporateCurrency;
            }

            if (array_key_exists('consenso', $customer)) {
                // if (!empty($customer['consenso']) && str_contains($customer['consenso'], 'DO IL'))
                if (!empty($customer['consenso']) && strpos($customer['consenso'], 'DO IL') !== false) {
                    $sObject->Consenso_Marketing__c = true;
                } else {
                    $sObject->Consenso_Marketing__c = false;
                }

            }

            $sObject->Codice_Fiscale__c = $customer['dni'];
            // echo '<pre> 3333 ';print_r($sObject);echo '</pre>';die;
            //Account Field Mapping
            $field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP'));
            if (isset($field_map) && !empty($field_map)) {
                foreach ($field_map as $map) {

                    $sf_field_name = $map->sf_field;
                    if (isset($customer[$map->ps_field]) && !empty($customer[$map->ps_field]) && $customer[$map->ps_field] != '0000-00-00') {
                        $sObject->$sf_field_name = $customer[$map->ps_field];
                    }

                }
            }

            try {
                if (isset($synGuestContactMainAccount) && $synGuestContactMainAccount != '') {
                    if ($synGuestContactMainAccount != '0' && !empty($synGuestContactMainAccount)) {
                        $accountId = $synGuestContactMainAccount;
                    } else {
                        $result[$customer['id_customer']]['errorMsg'] = 'Enter and Save a Guest Account From Configuration.';
                        $result[$customer['id_customer']]['isError'] = 1;
                    }
                } else {
                    if (isset($synContactMainAccount) && $synGuestContactMainAccount != null) {
                        if ($synContactMainAccount != '0' && !empty($synContactMainAccount)) {
                            $accountId = $synContactMainAccount;
                        } else {
                            $result[$customer['id_customer']]['errorMsg'] = 'Enter and Save a Main Account From Configuration.';
                            $result[$customer['id_customer']]['isError'] = 1;
                        }
                    } else {

                        if (SALESFORCE_ORG == 'B') {
                            $email = $customer['email'];
                            $customerId = $customer['id_customer'];

                            // $query = "SELECT Id FROM Account WHERE webkul_ess_ps__Prestashop_Customer_ID__c = $customerId";
                            $query = "SELECT Id,AccountId FROM Contact WHERE email = '" . $email . "' AND webkul_ess_ps_Prestashop_Customer_ID__c = $customerId";

                            $contactDetails = WkSalesForceREST::getSObject($query);

                            if (isset($contactDetails) && !empty($contactDetails) && isset($contactDetails[0]) && !empty($contactDetails[0]->AccountId)) {
                                $sfAccountId = $contactDetails[0]->AccountId;
                            }
                        }
                        // echo '<pre> -sObject-';print_r($sObject);echo '</pre>';//die;

                        if (SALESFORCE_ORG == 'B' && isset($sfAccountId) && !empty($sfAccountId)) {
                            $accountId = $sfAccountId;
                            $sObject->webkul_ess_ps__Prestashop_Customer_ID__c = $customer['id_customer'];
                            $requestArr[] = [
                                'method' => 'PATCH',
                                'referenceId' => 'accountInfo_' . $customer['id_customer'],
                                'url' => '/services/data/v46.0/sobjects/Account/Id/' . $accountId,
                                'body' => $sObject,
                            ];
                        } else {
                            $email = $customer['email'];
                            $query = "SELECT Id FROM Account WHERE PersonEmail = '" . $email . "'";
                            // echo $query;
                            $accDetails = WkSalesForceREST::getSObject($query);
                            // echo '<pre> =acc ';print_r($accDetails);echo '</pre>';//die('ddd');
                            // echo '<pre> =ids ';print_r($accDetails[0]->Id);echo '</pre>';
                            $sfAccountId = $refId = '';
                            if (isset($accDetails) && !empty($accDetails) && isset($accDetails[0]) && !empty($accDetails[0]->Id)) {
                                $sfAccountId = $accDetails[0]->Id;
                                $refId = 'Id/' . $sfAccountId;
                            }
                            // echo '<pre> =ref ';print_r($refId);echo '</pre>';
                            $requestArr[] = [
                                'method' => 'PATCH',
                                'referenceId' => 'accountInfo_' . $customer['id_customer'],
                                'url' => '/services/data/v46.0/sobjects/Account/' . $refId,
                                'body' => $sObject,
                            ];
                        }

                        $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $requestArr]);
                        // echo '<pre> -resp-';print_r($response);echo '</pre>';die;
                        foreach ($response->compositeResponse as $resultData) {

                            if (isset($resultData->body->success) && $resultData->body->success) {
                                $accountId = $resultData->body->id;
                                $logmsg = ' INFO Account Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $accountId;
                                $result[$customer['id_customer']]['account_id'] = $accountId;
                                $result[$customer['id_customer']]['status'] = 'Success';
                            } else {
                                $result[$customer['id_customer']]['isError'] = 1;
                                $result[$customer['id_customer']]['errorMsg']
                                = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Customer Sync';
                                $result[$customer['id_customer']]['status'] = 'Failed';
                                $logmsg = ' ERROR ' . $result[$customer['id_customer']]['errorMsg'];
                            }
                            WkSalesForceREST::createLog('Customer', $logmsg);
                        }
                    }
                }

                if (isset($accountId)) {
                    $result[$customer['id_customer']]['account_id'] = $accountId;
                    $result[$customer['id_customer']]['isError'] = 0;
                }
            } catch (Exception $e) {
                $result[$customer['id_customer']]['isError'] = 1;
                $result[$customer['id_customer']]['errorMsg'] = $e->getMessage();
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $accountMappingData account map table data
     *
     * @return void
     */
    public function insertAccountData($accountMappingData)
    {
        $isExist = Db::getInstance()->getRow(
            'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`
            WHERE `presta_customer_id` = "' . $accountMappingData["presta_customer_id"] . '"'
        );

        if (isset($isExist) && $isExist) {

            $mapId = $isExist['id'];
            Db::getInstance()->update(
                'wk_salesforce_customer_mapping',
                $accountMappingData,
                '`presta_customer_id` = ' . (int) $isExist['presta_customer_id']
            );
        } else {
            Db::getInstance()->insert(
                'wk_salesforce_customer_mapping',
                $accountMappingData
            );
        }
    }

    /**
     * Function for create or updating salesforce account.
     *
     * @param [type]  $idCustomer customer id
     * @param boolean $idOrder    order id
     *
     * @return void
     */
    public function createOrUpdateAccount($idCustomer, $idOrder = false)
    {
        $requestArr = [];
        if (SALESFORCE_ORG == 'P') {
            $personRecordType = Configuration::get('WK_SALESFORCE_RECORD_TYPE');
        } else {
            $synContactToIndividual = Configuration::get('WK_SALESFORCE_SYNC_CONTACT_TO_INDIVIDUAL');

            if ($synContactToIndividual == '0') {
                $synContactMainAccount = Configuration::get('WK_SALESFORCE_ACCOUNT_FOR_CUSTOMER');
            }
        }

        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }

        $objCustomer = new Customer($idCustomer);
        $customerAddresses = $this->getCustomerDetails($idCustomer);

        $sObject = new stdclass();

        if (isset($objCustomer->is_guest) && $objCustomer->is_guest) {
            $synGuestContactMainAccount = Configuration::get('WK_SALESFORCE_ACCOUNT_FOR_GUEST');
        }
        if (SALESFORCE_ORG == 'B') {
            $sObject->Name = $objCustomer->firstname . ' ' . $objCustomer->lastname;
            if (isset($objCustomer->company) && !empty($objCustomer->company)) {
                $sObject->Name = $objCustomer->company;
            } else if ($customerAddresses) {
                if (array_key_exists('company', $customerAddresses[0])) {
                    if ($customerAddresses[0]['company']) {
                        $sObject->Name = $customerAddresses[0]['company'];
                    }
                }
            }
        }

        if (isset($customerAddresses) && !empty($customerAddresses)) {

            if (isset($customerAddresses[0]['country'])) {
                $sObject->BillingCountry = $customerAddresses[0]['country'];
                $sObject->ShippingCountry = $customerAddresses[0]['country'];
                if (SALESFORCE_ORG == 'P') {
                    $sObject->PersonMailingCountry = $customerAddresses[0]['country'];
                    $sObject->PersonOtherCountry = $customerAddresses[0]['country'];
                }
            }

            if (isset($customerAddresses[0]['state'])) {
                $sObject->BillingState = $customerAddresses[0]['state'];
                $sObject->ShippingState = $customerAddresses[0]['state'];
                if (SALESFORCE_ORG == 'P') {
                    $sObject->PersonMailingState = $customerAddresses[0]['state'];
                    $sObject->PersonOtherState = $customerAddresses[0]['state'];
                }
            }

            if (isset($customerAddresses[0]['phone'])) {
                if (SALESFORCE_ORG == 'P') {
                    $sObject->PersonAssistantPhone = $customerAddresses[0]['phone'];
                    $sObject->PersonHomePhone = $customerAddresses[0]['phone'];
                    $sObject->PersonOtherPhone = $customerAddresses[0]['phone'];
                }
                $sObject->Phone = $customerAddresses[0]['phone'];
            }

            if (isset($customerAddresses[0]['city'])) {
                if (SALESFORCE_ORG == 'P') {
                    $sObject->PersonMailingCity = $customerAddresses[0]['city'];
                    $sObject->PersonOtherCity = $customerAddresses[0]['city'];
                }
                $sObject->BillingCity = $customerAddresses[0]['city'];
                $sObject->ShippingCity = $customerAddresses[0]['city'];
            }

            if (isset($customerAddresses[0]['postcode'])) {
                if (SALESFORCE_ORG == 'P') {
                    $sObject->PersonMailingPostalCode = $customerAddresses[0]['postcode'];
                    $sObject->PersonOtherPostalCode = $customerAddresses[0]['postcode'];
                }
                $sObject->BillingPostalCode = $customerAddresses[0]['postcode'];
                $sObject->ShippingPostalCode = $customerAddresses[0]['postcode'];
            }

            if (isset($customerAddresses[0]['address1']) || isset($customerAddresses[0]['address2'])) {

                $sObject->BillingStreet = $customerAddresses[0]['address1'] . ' ' . $customerAddresses[0]['address2'];
                $sObject->ShippingStreet = $customerAddresses[0]['address1'] . ' ' . $customerAddresses[0]['address2'];
                if (SALESFORCE_ORG == 'P') {
                    $sObject->PersonMailingStreet = $customerAddresses[0]['address1'] . ' ' . $customerAddresses[0]['address2'];
                }
            }
        }

        if (SALESFORCE_ORG == 'P') {
            if (isset($personRecordType) && $personRecordType) {
                $sObject->RecordTypeId = $personRecordType;
                $sObject->FirstName = $objCustomer->firstname;
                $sObject->LastName = $objCustomer->lastname;

                $sObject->PersonEmail = $objCustomer->email;
                $sObject->PersonAssistantName = $objCustomer->firstname . ' ' . $objCustomer->lastname;
            } else {
                $result[$idCustomer]['isError'] = 1;
                $result[$idCustomer]['errorMsg'] = 'Select/Save Person Record Type from Module Configuration.';
            }

            if (array_key_exists('consenso', $customerAddresses[0])) {
                // if (!empty($customer['consenso']) && str_contains($customer['consenso'], 'DO IL'))
                if (!empty($customerAddresses[0]['consenso']) && strpos($customerAddresses[0]['consenso'], 'DO IL') !== false) {
                    $sObject->Consenso_Marketing__pc = true;
                } else {
                    $sObject->Consenso_Marketing__pc = false;
                }

            }
        }

        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $sObject->CurrencyIsoCode = $corporateCurrency;
        }

        if (array_key_exists('consenso', $customerAddresses[0])) {
            // if (!empty($customer['consenso']) && str_contains($customer['consenso'], 'DO IL'))
            if (!empty($customerAddresses[0]['consenso']) && strpos($customerAddresses[0]['consenso'], 'DO IL') !== false) {
                $sObject->Consenso_Marketing__c = true;
            } else {
                $sObject->Consenso_Marketing__c = false;
            }

        }

        $sObject->Codice_Fiscale__c = $customerAddresses[0]['dni'];

        //Account Field Mapping
        $field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP'));
        if (isset($field_map) && !empty($field_map)) {
            foreach ($field_map as $map) {

                $sf_field_name = $map->sf_field;
                if (isset($customer[$map->ps_field]) && !empty($customer[$map->ps_field]) && $customerAddresses[0][$map->ps_field] != '0000-00-00') {
                    $sObject->$sf_field_name = $customerAddresses[0][$map->ps_field];
                }

            }
        }
        // echo '<pre> == ';print_r($sObject);echo '</pre>';die;
        $result[$idCustomer]['isError'] = 0;
        try {

            if (isset($synGuestContactMainAccount) && $synGuestContactMainAccount) {
                $accountId = $synGuestContactMainAccount;
            } else if (isset($synContactMainAccount) && $synContactMainAccount) {
                $accountId = $synContactMainAccount;
            } else {

                if (SALESFORCE_ORG == 'B') {
                    $email = $objCustomer->email;

                    $query = "SELECT Id,AccountId FROM Contact WHERE email = '" . $email . "'";

                    $contactDetails = WkSalesForceREST::getSObject($query);

                    if (isset($contactDetails) && !empty($contactDetails) && isset($contactDetails[0]) && !empty($contactDetails[0]->AccountId)) {
                        $sfAccountId = $contactDetails[0]->AccountId;
                    }
                }
                if (SALESFORCE_ORG == 'B' && isset($sfAccountId) && !empty($sfAccountId)) {
                    $accountId = $sfAccountId;
                    $sObject->webkul_ess_ps__Prestashop_Customer_ID__c = $idCustomer;
                    $requestArr[] = [
                        'method' => 'PATCH',
                        'referenceId' => 'accountInfo_' . $idCustomer,
                        'url' => '/services/data/v46.0/sobjects/Account/Id/' . $accountId,
                        'body' => $sObject,
                    ];
                } else {
                    $email = $objCustomer->email;

                    $query = "SELECT Id FROM Account WHERE PersonEmail = '" . $email . "'";
                    $sfAccountId = $refId = '';
                    $accDetails = WkSalesForceREST::getSObject($query);
                    if (isset($accDetails) && !empty($accDetails) && isset($accDetails[0]) && !empty($accDetails[0]->Id)) {
                        $sfAccountId = $accDetails[0]->Id;
                        $refId = 'Id/' . $sfAccountId;
                    }
                    $sObject->webkul_ess_ps__Prestashop_Customer_ID__c = $idCustomer;
                    $requestArr[] = [
                        'method' => !empty($refId) ? 'PATCH' : 'POST',
                        'referenceId' => 'accountInfo_' . $idCustomer,
                        'url' => '/services/data/v46.0/sobjects/Account/' . $refId,
                        'body' => $sObject,
                    ];
                }
                $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $requestArr]);

                foreach ($response->compositeResponse as $resultData) {
                    if (isset($resultData->body->success) && $resultData->body->success) {
                        $accountId = $resultData->body->id;
                        $result[$idCustomer]['account_id'] = $accountId;
                        $result[$idCustomer]['status'] = 'Success';
                        $logmsg = ' INFO Account Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $accountId;
                    } else {
                        $result[$idCustomer]['isError'] = 1;
                        $result[$idCustomer]['errorMsg']
                        = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Customer Sync';
                        $result[$idCustomer]['status'] = 'Failed';
                        $logmsg = ' ERROR ' . $result[$idCustomer]['errorMsg'];
                    }
                    WkSalesForceREST::createLog('Customer', $logmsg);
                }
            }

            if (isset($accountId)) {
                $result[$idCustomer]['account_id'] = $accountId;
                $result[$idCustomer]['isError'] = 0;
            }
        } catch (Exception $e) {
            $result[$idCustomer]['isError'] = 1;
            $result[$idCustomer]['errorMsg'] = $e->getMessage();
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Debug', $logmsg);
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type]  $psIdCustomer customer id
     * @param boolean $mappingId    map id
     * @param boolean $idOrder      order id
     *
     * @return void
     */
    public function createCustomerProcess(
        $psIdCustomer,
        $mappingId = false,
        $idOrder = false
    ) {
        $result = array('isError' => 0);

        if ($mappingId) {
            $objCustomerMapping = new self($mappingId['id']);
        } else {
            $objCustomerMapping = new self();
            $objCustomerMapping->presta_customer_id = $psIdCustomer;
        }

        $accountInfo = $objCustomerMapping->createOrUpdateAccount($psIdCustomer, $idOrder);

        if (isset($mappingId['id']) && !empty($mappingId['id'])) {
            $accountMapId = $mappingId['id'];
        }

        $accountData = array();

        $accountData['presta_customer_id'] = $psIdCustomer;

        if ($accountInfo[$psIdCustomer]['isError']) {
            $result[$psIdCustomer]['errorMsg'] = $accountInfo[$psIdCustomer]['errorMsg'];
            $accountData['salesforce_account_id'] = '';
            $accountData['map_error'] = str_replace("'", "", $accountInfo[$psIdCustomer]['errorMsg']);

            $this->insertAccountData($accountData);
        } else {

            $accountData['salesforce_account_id'] = $accountInfo[$psIdCustomer]['account_id'];
            $accountData['map_error'] = '';
            $res = $this->insertAccountData($accountData);
            $result['accountId'] = $accountInfo[$psIdCustomer]['account_id'];

            //get the map id of sync account now, if accountMapId is not found yet
            if (!$accountMapId) {
                if (isset($psIdCustomer) && $psIdCustomer) {
                    $accountMapData = $this->getDataByPSCustomerId($psIdCustomer);
                    $accountMapId = $accountMapData['id'];
                }
            }

            $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
            $contactInfo = $objCustomerAddressMapping->createAddesses(
                $psIdCustomer,
                $accountInfo[$psIdCustomer]['account_id'],
                $accountMapId
            );

            if ($contactInfo['isError']) {
                $result['errorMsg'] = $contactInfo['errorMsg'];
            } elseif ($contactInfo['ids']) {
                $result['isError'] = 0;
                $result['contactId'] = $contactInfo['ids'][0];
            }
        }
        return $result;
    }

    /**
     * Function for getting Mapped data for given salesforce account id
     *
     * @param [type] $sfAccountId salesforce account id
     *
     * @return void
     */
    public function getDetailsByAccountId($sfAccountId)
    {
        return Db::getInstance()->getRow(
            'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`
            WHERE `salesforce_account_id` = \'' . pSQL($sfAccountId) . '\''
        );
    }

    /**
     * Undocumented function
     *
     * @param string $name  name
     * @param string $email email
     *
     * @return void
     */
    public static function createCustomer($name, $email)
    {
        $customer = new Customer();
        $customerDetails = $customer->getByEmail($email, null, false);
        if ($customerDetails) {
            return $customerDetails->id;
        }

        $customer->firstname = $name;
        $customer->lastname = '.';
        $customer->active = 1;
        $customer->email = $email;
        $customer->passwd = md5(_COOKIE_KEY_ . rand());
        $customer->save();
        if ($customer->id) {
            return $customer->id;
        } else {
            return false;
        }
        //customer creation closed
    }

    /**
     * Undocumented function
     *
     * @param integer $psIdCustomer customer id
     * @param string  $sfAccountId  salesforce account id
     *
     * @return void
     */
    public function updateCustomerIdOnSalesForce($psIdCustomer, $sfAccountId)
    {
        //code changes by naincy as previous code '$client' is not working.
        try {

            $sObject = new stdclass();
            $sObject->webkul_ess_ps__Prestashop_Customer_ID__c = $psIdCustomer;
            $response = WkSalesForceREST::updateSObject('Account', $sfAccountId, json_encode($sObject));
        } catch (Exception $e) {
        }

        return false;
    }

    public function getCustomerMapBySfField($sfField)
    {
        $status_map = Configuration::get('WK_SALESFORCE_CUSTOMER_FIELD_MAP');
        if ($status_map) {
            $status_map = json_decode($status_map, true);
            foreach ($status_map as $status) {
                if ($status['sf_field'] == $sfField) {
                    return $status['ps_field'];
                }
            }
        }
    }

    public function getCustomerAccountMapBySfField($sfField)
    {
        $status_account_map = Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP');
        if ($status_account_map) {
            $status_account_map = json_decode($status_account_map, true);
            foreach ($status_account_map as $status) {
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
        $customer_field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_FIELD_MAP'), true);

        if ($customer_field_map) {

            return $customer_field_map;
        }

        return false;
    }

    public function getAccountFieldsMap($id_lang = false)
    {
        $customer_field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP'), true);

        if ($customer_field_map) {

            return $customer_field_map;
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

    public function saveCustomerStatusMap($psField, $sfField)
    {
        $status_map = Configuration::get('WK_SALESFORCE_CUSTOMER_FIELD_MAP');
        if ($status_map) {
            $status_map = json_decode($status_map, true);
            $index = count($status_map);
            $status_map[$index] = array('ps_field' => $psField, 'sf_field' => $sfField);
            Configuration::updateGlobalValue('WK_SALESFORCE_CUSTOMER_FIELD_MAP', json_encode($status_map));
        } else {
            Configuration::updateGlobalValue(
                'WK_SALESFORCE_CUSTOMER_FIELD_MAP',
                json_encode(array(array('ps_field' => $psField, 'sf_field' => $sfField)))
            );
        }
    }

    public function saveCustomerAccountStatusMap($psField, $sfField)
    {
        $status_map = Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP');
        if ($status_map) {
            $status_map = json_decode($status_map, true);
            $index = count($status_map);
            $status_map[$index] = array('ps_field' => $psField, 'sf_field' => $sfField);
            Configuration::updateGlobalValue('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP', json_encode($status_map));
        } else {
            Configuration::updateGlobalValue(
                'WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP',
                json_encode(array(array('ps_field' => $psField, 'sf_field' => $sfField)))
            );
        }
    }

    //Get Customers Address table columns name.
    public function getCustomersFieldsMap($id_lang = false)
    {
        $address_map = Configuration::get('WK_SALESFORCE_CUSTOMER_FIELD_MAP');
        $status_map = json_decode($address_map, true);

        if (!empty($status_map)) {
            $customersAddressfields = array_column($status_map, 'ps_field');
        }
        $database = Db::getInstance()->executeS('SELECT DATABASE()');
        $data_base_name = $database[0]['DATABASE()'];

        $sql = 'SHOW COLUMNS From ' . _DB_PREFIX_ . 'address';
        //$sql = 'SELECT column_name FROM information_schema.columns WHERE table_schema = "'.$data_base_name.'"  AND table_name = "'._DB_PREFIX_.'address"';
        $addressFields = Db::getInstance()->executeS($sql);
        foreach ($addressFields as $field) {
            if (isset($customersAddressfields) && !empty($customersAddressfields)) {
                if ($field['Extra'] != "auto_increment" && !in_array($field['Field'], $customersAddressfields)) {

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

    //Get Customers table columns name.
    public function getCustomersAccountFieldsMap($id_lang = false)
    {
        $customer_account_map = Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP');
        $status_map = json_decode($customer_account_map, true);

        if (!empty($status_map)) {
            $customersFields = array_column($status_map, 'ps_field');
        }

        $database = Db::getInstance()->executeS('SELECT DATABASE()');
        $data_base_name = $database[0]['DATABASE()'];

        $sql = 'SHOW COLUMNS From ' . _DB_PREFIX_ . 'customer';
        //  $sql = 'SELECT column_name FROM information_schema.columns WHERE table_schema = "'.$data_base_name.'"  AND table_name = "'._DB_PREFIX_.'address"';
        $customerFields = Db::getInstance()->executeS($sql);

        foreach ($customerFields as $field) {
            if (isset($customersFields) && !empty($customersFields)) {
                if ($field['Extra'] != "auto_increment" && !in_array($field['Field'], $customersFields)) {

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

    public function getSalesForceContactList()
    {
        $address_field_map = Configuration::get('WK_SALESFORCE_CUSTOMER_FIELD_MAP');
        $status_map = json_decode($address_field_map, true);
        if (!empty($status_map)) {
            $SfFields = array_column($status_map, 'sf_field');
        }

        $status_list = array();
        $fields = WkSalesForceREST::getObjectDescription('Contact');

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
    public function getSalesForceAccountList()
    {
        $address_field_map = Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP');
        $status_map = json_decode($address_field_map, true);
        if (!empty($status_map)) {
            $SfFields = array_column($status_map, 'sf_field');
        }

        $status_list = array();
        $fields = WkSalesForceREST::getObjectDescription('Account');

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
     * @param [type] $sfField salesforce Fields
     *
     * @return void
     */

    public function deleteCustomerMapBySfField($sfField)
    {
        $cus_field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_FIELD_MAP'), true);
        if ($cus_field_map) {
            foreach ($cus_field_map as $key => $map) {
                if ($map['sf_field'] == $sfField) {
                    unset($cus_field_map[$key]);
                    $cus_field_map = array_values($cus_field_map);
                    if (empty($cus_field_map)) {
                        Configuration::updateGlobalValue('WK_SALESFORCE_CUSTOMER_FIELD_MAP', '');
                    } else {
                        Configuration::updateGlobalValue('WK_SALESFORCE_CUSTOMER_FIELD_MAP', json_encode($cus_field_map));
                    }

                    return true;
                }
            }
        }

        return false;
    }

    public function deleteCustomerAccountMapBySfField($sfField)
    {
        $cus_field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP'), true);
        if ($cus_field_map) {
            foreach ($cus_field_map as $key => $map) {
                if ($map['sf_field'] == $sfField) {
                    unset($cus_field_map[$key]);
                    $cus_field_map = array_values($cus_field_map);
                    if (empty($cus_field_map)) {
                        Configuration::updateGlobalValue('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP', '');
                    } else {
                        Configuration::updateGlobalValue('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP', json_encode($cus_field_map));
                    }

                    return true;
                }
            }
        }

        return false;
    }
}
