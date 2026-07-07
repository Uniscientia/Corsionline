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

class WkSalesForceCustomerAddressMapping extends ObjectModel
{
    public $id;
    public $cust_mapping_id;
    public $presta_address_id;
    public $salesforce_contact_id;
    // public $date_add;
    public $date_upd;

    public static $definition = array(
        'table' => 'wk_salesforce_customer_address_mapping',
        'primary' => 'id',
        'fields' => array(
            'cust_mapping_id' => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt', 'required' => true),
            'presta_address_id' => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt', 'required' => false),
            'salesforce_contact_id' => array('type' => self::TYPE_STRING, 'required' => true),
            'map_error' => array('type' => self::TYPE_STRING, 'required' => false),
            // 'date_add' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat'),
            'date_upd' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat'),
        )
    );

    public static function deleteByMappingId($custMappingId)
    {
        return Db::getInstance()->delete(
            'wk_salesforce_customer_address_mapping',
            '`cust_mapping_id` = ' . (int) $custMappingId
        );
    }

    public function deletedById($id)
    {
        return Db::getInstance()->delete('wk_salesforce_customer_address_mapping', '`id` = ' . (int) $id);
    }

    public function deletedBySalesforceId($id)
    {
        return Db::getInstance()->delete(
            'wk_salesforce_customer_address_mapping',
            '`salesforce_contact_id` = \'' . pSQL($id) . '\''
        );
    }

    public function getDataByPSCustMappingId($custMappingId)
    {
        return DB::getInstance()->executeS(
            'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping`
            WHERE `cust_mapping_id` = ' . (int) $custMappingId
        );
    }

    public function getInfoByPSAddressId($addressId)
    {
        return DB::getInstance()->getRow(
            'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping`
            WHERE `presta_address_id` = ' . (int) $addressId
        );
    }

    public function getAddressByIdCustomer($idCustomer, $idLang)
    {
        return Db::getInstance()->executeS(
            'SELECT
                a.*,
                s.`name` AS `state`,
                cl.`name` AS `country`,
                sfcam.`id` AS `map_id`,
                sfcam.`salesforce_contact_id`
            FROM `' . _DB_PREFIX_ . 'address` a
            LEFT JOIN `' . _DB_PREFIX_ . 'country` c
            ON (a.`id_country` = c.`id_country`)
            LEFT JOIN `' . _DB_PREFIX_ . 'country_lang`
            cl ON (c.`id_country` = cl.`id_country`)
            LEFT JOIN `' . _DB_PREFIX_ . 'state` s
            ON (s.`id_state` = a.`id_state`)
            LEFT JOIN `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping` sfcam
            ON (sfcam.`presta_address_id` = a.`id_address`)
            WHERE `id_lang` = ' . (int) $idLang . '
            AND `id_customer` = ' . (int) $idCustomer
        );
    }

    public function getAddressesByCustomerList($customerList)
    {

        return Db::getInstance()->executeS(
            'SELECT
                address.*,
                state.`name` AS `state`,
                customer.`email` AS `email`,
                customer.`id_shop` AS `id_shop`,
                country_lang.`name` AS `country`,
                customer.`lastname` AS `lastname`,
                sfCustomer.`id` AS `customerMapId`,
                customer.`firstname` AS `firstname`,
                customer.`id_customer` AS `id_customer`
            FROM `' . _DB_PREFIX_ . 'customer` AS `customer`
            JOIN `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping` AS `sfCustomer`
            ON (customer.`id_customer` = sfCustomer.`presta_customer_id`)
            JOIN `' . _DB_PREFIX_ . 'address` AS `address`
            ON (customer.`id_customer` = address.`id_customer`)
            JOIN `' . _DB_PREFIX_ . 'country` AS `country`
            ON (address.`id_country` = country.`id_country`)
            JOIN `' . _DB_PREFIX_ . 'country_lang` AS `country_lang`
            ON (
                country_lang.`id_country` = country.`id_country`
                AND country_lang.`id_lang` = ' . (int) Configuration::get('PS_LANG_DEFAULT') . '
            )
            LEFT JOIN `' . _DB_PREFIX_ . 'state` AS `state`
            ON (state.`id_state` = address.`id_state`)
            WHERE customer.`id_customer` IN (' . $customerList . ')
            ORDER BY customer.`id_customer`'
        );
    }

    public function getAddressesByOrderList($orderList)
    {
        return Db::getInstance()->executeS(
            'SELECT
                address.`city`,
                address.`phone`,
                address.`company`,
                address.`address1`,
                address.`address2`,
                address.`postcode`,
                address.`id_address`,
                orders.`id_customer`,
                state.`name` AS `state`,
                country_lang.`name` AS `country`
            FROM `' . _DB_PREFIX_ . 'orders` AS `orders`
            JOIN `' . _DB_PREFIX_ . 'address` AS `address`
            ON (address.`id_address` = orders.`id_address_delivery`)
            JOIN `' . _DB_PREFIX_ . 'country` AS `country`
            ON (address.`id_country` = country.`id_country`)
            JOIN `' . _DB_PREFIX_ . 'country_lang` AS `country_lang`
            ON (
                country_lang.`id_country` = country.`id_country`
                AND country_lang.`id_lang` = ' . (int) Configuration::get('PS_LANG_DEFAULT') . '
            )
            LEFT JOIN `' . _DB_PREFIX_ . 'state` AS `state`
            ON (state.`id_state` = address.`id_state`)
            WHERE orders.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . '
            AND orders.`id_order` IN (' . $orderList . ')'
        );
    }

    public function deleteContact($client, $contactArray)
    {
        if ($client && $contactArray) {
            try {
                $deleteResponse = $client->delete($contactArray);
                return $deleteResponse;
            } catch (Exception $e) {
            }
        }

        return false;
    }

    public function getContactDetailsByAccountId($sfAccountId)
    {
        try {
            $query = "SELECT Id, Email, FirstName, LastName, MobilePhone, Phone FROM Contact WHERE AccountId = '" . pSQL($sfAccountId) . "'";
            $response = WkSalesForceREST::getSObject($query);
            if ($response) {
                return $response;
            }
        } catch (Exception $e) {
        }

        return false;
    }

    public static function getContactDetails($client, $id)
    {
        try {
            $query = "SELECT Email, FirstName, LastName, MobilePhone, Phone, webkul_ess_ps__Prestashop_Adress_Id__c FROM Contact WHERE Id = '" . pSQL($id) . "'";
            $response = WkSalesForceREST::getSObject($query);
            if ($response) {
                return $response;
            }
        } catch (Exception $e) {
        }

        return false;
    }

    // public function createAddessesByCustomerDetails(
    //     $customerDetails,
    //     $accountId,
    //     $accountMapId
    // ) {        
    //     $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
    //     if (isset($enabledMulticurrency) && $enabledMulticurrency) {
    //         $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
    //     }

    //     $result = array(
    //         'isError' => 0,
    //         'errorMsg' => ''
    //     );
    //     $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();


    //     if ($customerDetails[0]['address1']) {

    //         foreach ($customerDetails as $address) {
    //             $sObject = new stdclass();
    //             $sObject->AccountId = $accountId;
    //             $sObject->Email = $address['email'];
    //             $sObject->Phone = $address['phone'];
    //             $sObject->MailingCity = $address['city'];
    //             $sObject->LastName = $address['lastname'];
    //             $sObject->MailingState = $address['state'];
    //             $sObject->FirstName = $address['firstname'];
    //             $sObject->MailingCountry = $address['country'];
    //             $sObject->MailingPostalCode = $address['postcode'];
    //             $sObject->MailingStreet = $address['address1'].' '.$address['address2'];
    //             $sObject->webkul_ess_ps__Prestashop_Adress_Id__c = $address['id_address'];
    //             if (isset($enabledMulticurrency) && $enabledMulticurrency) {
    //                 $sObject->CurrencyIsoCode = $corporateCurrency;
    //             }
    //         }

    //         //Customer Field Mapping
    //         $field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_FIELD_MAP'));
    //         if(isset($field_map) && !empty($field_map)){
    //             foreach ($field_map as  $map) {

    //                 $sf_field_name = $map->sf_field;

    //                 $sObject->$sf_field_name = $address[$map->ps_field];


    //             }
    //         }

    //         try {               
    //             $query = 'SELECT Id FROM Contact WHERE webkul_ess_ps__Prestashop_Adress_Id__c='. $sObject->webkul_ess_ps__Prestashop_Adress_Id__c;
    //             $contactDetails = WkSalesForceREST::getSObject($query);

    //             if (isset($contactDetails[0]) && isset($contactDetails[0]->Id)) {
    //                 $contactId = $contactDetails[0]->Id;
    //             }

    //             if (isset($contactDetails) && !$contactDetails) {                
    //                 $contactDetails = WkSalesForceREST::insertSObject('Contact', json_encode($sObject));


    //             } else {                    
    //                 $updatedContactDetails = WkSalesForceREST::updateSObject('Contact', $contactId, json_encode($sObject));

    //             }
    //             if (isset($contactId)) {
    //                 $result[$sObject->webkul_ess_ps__Prestashop_Adress_Id__c]['contact_id'] = $contactId;
    //                 $result[$sObject->webkul_ess_ps__Prestashop_Adress_Id__c]['isError'] = 0;
    //             }

    //             $contactMappingData = array();
    //             $dateTime = date('Y-m-d H:i:s');
    //             $objCustomerAddressMapping->deleteByMappingId($accountMapId);
    //             if ($result[$sObject->webkul_ess_ps__Prestashop_Adress_Id__c]['isError']==0) {
    //                 // create address map
    //                 $contactMappingData[] = array(
    //                     'cust_mapping_id' => $accountMapId,
    //                     'presta_address_id' => $sObject->webkul_ess_ps__Prestashop_Adress_Id__c,
    //                     'salesforce_contact_id' => $contactId,

    //                     'date_upd' => $dateTime
    //                 );
    //             }

    //             // insert address map data
    //             if ($contactMappingData) {
    //                 $objCustomerAddressMapping->insertContactData($contactMappingData);
    //             }
    //         } catch (Exception $e) {
    //             $result['isError'] = 1;
    //             $result['errorMsg'] = $e->getMessage();
    //         }
    //     }

    //     return $result;
    // }

    public function createAddesses($psIdCustomer, $accountId, $accountMapId)
    {

        $result = array(
            'ids' => array(),
            'isError' => 0,
            'errorMsg' => ''
        );
        $objCustomer = new Customer($psIdCustomer);
        $idLang = Configuration::get('PS_LANG_DEFAULT');
        $customerAddresses = $this->getAddressByIdCustomer($psIdCustomer, $idLang);

        if (isset($customerAddresses[0])) {
            $address = $customerAddresses[0];

            if (SALESFORCE_ORG == 'B') {
                $contactInfo = $this->createOrUpdateContact(
                    $accountId,
                    $objCustomer,
                    $address
                );

                $objCustomerAddressMapping = array();

                if ($contactInfo[$address['id_address']]['isError']) {
                    $result['isError'] = 1;
                    $result['errorMsg'] .= $contactInfo[$address['id_address']]['errorMsg'];
                    $objCustomerAddressMapping['cust_mapping_id'] = $accountMapId;
                    $objCustomerAddressMapping['presta_address_id'] = $address['id_address'];
                    $objCustomerAddressMapping['map_error'] = $result['errorMsg'];
                    $objCustomerAddressMapping['salesforce_contact_id'] = '';
                } else {
                    //if ($address['map_id']) {
                    //    $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping($address['map_id']);
                    //} 
                    $objCustomerAddressMapping['cust_mapping_id'] = $accountMapId;
                    $objCustomerAddressMapping['presta_address_id'] = $address['id_address'];
                    $objCustomerAddressMapping['map_error'] = '';
                    $objCustomerAddressMapping['salesforce_contact_id'] = $contactInfo[$address['id_address']]['contact_id'];
                    $result['ids'][] = $contactInfo[$address['id_address']]['contact_id'];
                }
                $this->insertCustomerAddressData($objCustomerAddressMapping);
            } else {

                $accountAddressInfo = $this->updatePersonAccountAddress(
                    $accountId,
                    $objCustomer,
                    $address
                );
            }

            //$objCustomerAddressMapping->save();
        }
        return $result;
    }

    public function insertCustomerAddressData($objCustomerAddressMapping)
    {
        $isExist = Db::getInstance()->getRow(
            'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping` 
            WHERE `presta_address_id` = "' . $objCustomerAddressMapping['presta_address_id'] . '"'
        );
        if (isset($isExist) && $isExist) {
            Db::getInstance()->update(
                'wk_salesforce_customer_address_mapping',
                $objCustomerAddressMapping,
                '`presta_address_id` = ' . (int) $isExist['presta_address_id']
            );
        } else {
            Db::getInstance()->insert(
                'wk_salesforce_customer_address_mapping',
                $objCustomerAddressMapping
            );
        }
    }

    /*public function updateAddesses($psIdCustomer, $accountId, $accountMapId)
    {
        $result = array(
            'ids' => array(),
            'isError' => 0,
            'errorMsg' => ''
        );
        $updateAddressesList = array();
        $deleteAddressesList = array();
        $idLang = Configuration::get('PS_LANG_DEFAULT');

        $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
        $mappedAddresses = $objCustomerAddressMapping->getDataByPSCustMappingId($accountMapId);
        $objCustomer = new Customer($psIdCustomer);
        $customerAddresses = $objCustomer->getAddresses($idLang);

        if ($mappedAddresses) {
            foreach ($mappedAddresses as $address) {
                $addressInfo = $this->checkAddressInfo($address['presta_address_id'], $customerAddresses);
                if ($addressInfo) {
                    $updateAddressesList[] = $addressInfo;
                } else {
                    $deleteAddressesList[] = $address['salesforce_contact_id'];
                }
            }
        }

        if ($customerAddresses) {
            foreach ($customerAddresses as $address) {
                $isAddressAvl = $this->getInfoByPSAddressId($address['id_address']);
                if (!$isAddressAvl) {
                    $updateAddressesList[] = $address;
                }
            }
        }

        if ($updateAddressesList) {
            foreach ($updateAddressesList as $address) {
                $contactInfo = $this->createOrUpdateContact($accountId, $objCustomer, $address);
                if ($contactInfo['isError']) {
                    $result['isError'] = 1;
                    $result['errorMsg'] .= $contactInfo['errorMsg'];
                } else {
                    $addressInfo = $this->getInfoByPSAddressId($address['id_address']);
                    if ($addressInfo) {
                        $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping($addressInfo['id']);
                    } else {
                        $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
                    }

                    $objCustomerAddressMapping->cust_mapping_id = $accountMapId;
                    $objCustomerAddressMapping->presta_address_id = $address['id_address'];
                    $objCustomerAddressMapping->salesforce_contact_id = $contactInfo['id'];
                    $objCustomerAddressMapping->shop_id = $objCustomer->id_shop;
                    $objCustomerAddressMapping->save();
                    $result['ids'][] = $contactInfo['id'];
                }
            }
        }

        $deleteResponse = $this->deleteContact($client, $deleteAddressesList);
        if (is_array($deleteResponse)) {
            foreach ($deleteResponse as $response) {
                if (isset($response->success)) {
                    $this->deletedBySalesforceId($response->id);
                }
            }
        }

        return $result;
    }*/

    public function checkAddressInfo($addressId, $customerAddresses)
    {
        foreach ($customerAddresses as $address) {
            if ($address['id_address'] == $addressId) {
                return $address;
            }
        }

        return false;
    }

    public function checkIdAddress($idAddress, $addresses)
    {
        foreach ($addresses as $address) {
            if ($address['id_address'] == $idAddress) {
                return true;
            }
        }
        return false;
    }

    public function createOrUpdateContact($accountId, $objCustomer, $address)
    {
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }

        $result = array('isError' => 0);
        $sObject = new stdclass();

        $sObject->AccountId = $accountId;
        $sObject->Email = $objCustomer->email;
        $sObject->FirstName = $objCustomer->firstname;
        $sObject->LastName = $objCustomer->lastname;
        $sObject->Phone = $address['phone'];
        $sObject->MailingCity = $address['city'];
        $sObject->MailingState = $address['state'];
        $sObject->MailingCountry = $address['country'];
        $sObject->MobilePhone = $address['phone_mobile'];
        $sObject->MailingPostalCode = $address['postcode'];
        $sObject->webkul_ess_ps__Prestashop_Adress_Id__c = $address['id_address'];
        $sObject->MailingStreet = $address['address1'] . ' ' . $address['address2'];
        if (MULTI_SHOP == 'T' && array_key_exists('id_shop', $objCustomer)) {
            $sObject->webkul_ess_ps__Prestashop_Shop_Id__c = $objCustomer['id_shop'];
        }
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $sObject->CurrencyIsoCode = $corporateCurrency;
        }
        $email = $objCustomer->email;
        $prestaAddressId = $address['id_address'];
        //Customer Field Mapping
        $field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_FIELD_MAP'));
        if (isset($field_map) && !empty($field_map)) {
            foreach ($field_map as  $map) {

                $sf_field_name = $map->sf_field;

                $sObject->$sf_field_name = $address[$map->ps_field];
            }
        }

        try {

            $query = "SELECT Id FROM Contact WHERE email = '" . $email . "' OR webkul_ess_ps__Prestashop_Adress_Id__c=" . $prestaAddressId;
            $contactDetails = WkSalesForceREST::getSObject($query);

            if (isset($contactDetails[0]) && isset($contactDetails[0]->Id)) {
                $contactId = $contactDetails[0]->Id;
            }
            $reqArr[] = [
                'method' => isset($contactId) ? 'PATCH' : 'POST',
                'referenceId' => 'contact_' . $prestaAddressId,
                'url' => isset($contactId) ? '/services/data/v46.0/sobjects/Contact/Id/' . $contactId . '' : '/services/data/v46.0/sobjects/Contact/',
                'body' => $sObject
            ];
            $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);

            foreach ($response->compositeResponse as $resultData) {
                if (isset($resultData->body->success) && $resultData->body->success) {
                    $contactId = $resultData->body->id;
                    $result[$prestaAddressId]['contact_id'] = $contactId;
                    $logmsg = ' INFO Account Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $contactId;
                    $result[$prestaAddressId]['status'] = 'Success';
                    $result[$prestaAddressId]['customer_id'] = $address['id_customer'];
                } else {
                    $result[$prestaAddressId]['customer_id'] = $address['id_customer'];
                    $result[$prestaAddressId]['isError'] = 1;
                    $result[$prestaAddressId]['errorMsg']
                        = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Customer Address Sync';
                    $result[$prestaAddressId]['status'] = 'Failed';
                    $logmsg = ' ERROR ' . $result[$prestaAddressId]['errorMsg'];
                }
                WkSalesForceREST::createLog('Customer', $logmsg);
            }

            if (isset($contactId)) {
                $result[$prestaAddressId]['contact_id'] = $contactId;
                $result[$prestaAddressId]['isError'] = 0;
            }
        } catch (Exception $e) {
            $result[$prestaAddressId]['isError'] = 1;
            $result[$prestaAddressId]['errorMsg'] = $e->getMessage();
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Debug', $logmsg);
        }
        return $result;
    }

    //add person account address
    public function updatePersonAccountAddress($accountId, $objCustomer, $address)
    {
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }

        $result = array('isError' => 0);
        $sObject = new stdclass();

        $sObject->PersonEmail = $objCustomer->email;

        $sObject->PersonMobilePhone = $address['phone_mobile'];

        $sObject->PersonMailingStreet = $address['address1'] . ' ' . $address['address2'];

        $sObject->BillingStreet = $address['address1'] . ' ' . $address['address2'];
        $sObject->ShippingStreet = $address['address1'] . ' ' . $address['address2'];

        if (isset($address['country'])) {
            $sObject->BillingCountry = $address['country'];
            $sObject->ShippingCountry = $address['country'];
            $sObject->PersonMailingCountry = $address['country'];
            $sObject->PersonOtherCountry = $address['country'];
        }


        if (isset($address['state'])) {
            $sObject->BillingState = $address['state'];
            $sObject->ShippingState = $address['state'];
            $sObject->PersonMailingState = $address['state'];
            $sObject->PersonOtherState = $address['state'];
        }


        if (isset($address['phone'])) {
            $sObject->PersonAssistantPhone = $address['phone'];
            $sObject->PersonHomePhone = $address['phone'];
            $sObject->PersonOtherPhone = $address['phone'];
            $sObject->Phone = $address['phone'];
        }

        if (isset($address['city'])) {
            $sObject->PersonMailingCity = $address['city'];
            $sObject->PersonOtherCity = $address['city'];
            $sObject->BillingCity = $address['city'];
            $sObject->ShippingCity = $address['city'];
        }


        if (isset($address['postcode'])) {
            $sObject->PersonMailingPostalCode = $address['postcode'];
            $sObject->PersonOtherPostalCode = $address['postcode'];
            $sObject->BillingPostalCode = $address['postcode'];
            $sObject->ShippingPostalCode = $address['postcode'];
        }

        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $sObject->CurrencyIsoCode = $corporateCurrency;
        }

        try {

            $updatedAccountDetails = WkSalesForceREST::updateSObject('Account', $accountId, json_encode($sObject));
            if ($updatedAccountDetails) {
                $logmsg = ' INFO Account address updated, Salesforce Id: ' . $accountId;
                WkSalesForceREST::createLog('Customer', $logmsg);
            }
        } catch (Exception $e) {
            $result[$objCustomer->id]['isError'] = 1;
            $result[$objCustomer->id]['errorMsg'] = $e->getMessage();
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Debug', $logmsg);
        }
        return $result;
    }

    public function insertContactData($contactMappingData)
    {
        $isExist = Db::getInstance()->getRow(
            'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping` 
            WHERE `presta_address_id` = "' . $contactMappingData["presta_address_id"] . '"'
        );

        if (isset($isExist) && $isExist) {
            Db::getInstance()->update(
                'wk_salesforce_customer_address_mapping',
                $contactMappingData,
                '`presta_address_id` = ' . (int) $isExist['presta_address_id']
            );
        } else {
            Db::getInstance()->insert(
                'wk_salesforce_customer_address_mapping',
                $contactMappingData
            );
        }
    }

    /**
     * Method used to insert or update contact object on salesforce using the customer address data.
     *
     * @param [type] $addressList   address data
     * @param [type] $accountIdList account ids
     * 
     * @return void
     */
    public function createOrUpdateContactBulk($addressList, $accountIdList)
    {

        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }
        $result = array();

        foreach ($addressList as $address) {
            $reqArr =  [];
            $sObject = new stdclass();
            $sObject->Email = $address['email'];
            $sObject->Phone = $address['phone'];
            $sObject->MailingCity = $address['city'];
            $sObject->LastName = $address['lastname'];
            $sObject->MobilePhone = $address['phone_mobile'];
            $sObject->MailingState = $address['state'];
            $sObject->FirstName = $address['firstname'];
            $sObject->MailingCountry = $address['country'];
            $sObject->MailingPostalCode = $address['postcode'];
            $sObject->MailingStreet = $address['address1'] . ' ' . $address['address2'];
            $sObject->webkul_ess_ps__Prestashop_Adress_Id__c = $address['id_address'];
            $sObject->AccountId = $accountIdList[$address['id_customer']]['accountId'];
            if (MULTI_SHOP == 'T' && array_key_exists('id_shop', $address)) {
                $sObject->webkul_ess_ps__Prestashop_Shop_Id__c = $address['id_shop'];
            }
            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                $sObject->CurrencyIsoCode = $corporateCurrency;
            }
            $email = $address['email'];
            $prestaAddressId = $address['id_address'];

            //Customer Field Mapping
            $field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_FIELD_MAP'));
            if (isset($field_map) && !empty($field_map)) {
                foreach ($field_map as  $map) {

                    $sf_field_name = $map->sf_field;

                    $sObject->$sf_field_name = $address[$map->ps_field];
                }
            }

            try {


                $query = "SELECT Id FROM Contact WHERE email = '" . $email . "' AND webkul_ess_ps__Prestashop_Adress_Id__c=" . $prestaAddressId;
                $contactDetails = WkSalesForceREST::getSObject($query);


                if (isset($contactDetails[0]) && isset($contactDetails[0]->Id)) {
                    $contactId = $contactDetails[0]->Id;
                }

                $reqArr[] = [
                    'method' => isset($contactId) ? 'PATCH' : 'POST',
                    'referenceId' => 'contact_' . $prestaAddressId,
                    'url' => isset($contactId) ? '/services/data/v46.0/sobjects/Contact/Id/' . $contactId . '' : '/services/data/v46.0/sobjects/Contact/',
                    'body' => $sObject
                ];
                $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);
                foreach ($response->compositeResponse as $resultData) {
                    if (isset($resultData->body->success) && $resultData->body->success) {
                        $contactId = $resultData->body->id;
                        $result[$prestaAddressId]['contact_id'] = $contactId;
                        $result[$prestaAddressId]['status'] = 'Success';
                        $result[$prestaAddressId]['customer_id'] = $address['id_customer'];
                        $logmsg = ' INFO Contact exported Presta ID: ' . $address['id_customer'] . ' Salesforce ID: ' . $contactId;
                    } else {
                        $result[$prestaAddressId]['customer_id'] = $address['id_customer'];
                        $result[$prestaAddressId]['isError'] = 1;
                        $result[$prestaAddressId]['errorMsg']
                            = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Customer Address Sync';
                        $result[$prestaAddressId]['status'] = 'Failed';
                        $logmsg = $result[$prestaAddressId]['errorMsg'];
                    }
                    WkSalesForceREST::createLog('Customer', $logmsg);
                }

                if (isset($contactId)) {
                    $result[$prestaAddressId]['contact_id'] = $contactId;

                    $result[$prestaAddressId]['isError'] = 0;
                }
            } catch (Exception $e) {
                $result[$prestaAddressId]['isError'] = 1;
                $result[$prestaAddressId]['errorMsg'] = $e->getMessage();
                $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                WksalesforceRest::createLog('Debug', $logmsg);
            }
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $country_name country name
     * 
     * @return void
     */
    public function validateCountryName($country_name)
    {
        return Db::getInstance()->getRow(
            'SELECT *
            FROM `' . _DB_PREFIX_ . 'country` c
            JOIN `' . _DB_PREFIX_ . 'country_lang` cl
            ON (cl.`id_country` = c.`id_country`)
            WHERE LOWER(`name`) = \'' . pSQL(Tools::strtolower($country_name)) . '\' OR `iso_code`="' . $country_name . '" AND cl.`id_lang` =' . (int) Configuration::get('PS_LANG_DEFAULT')
        );
    }

    public function validateStateName($state_name, $id_country)
    {
        $result = Db::getInstance()->getValue(
            'SELECT `id_state`
            FROM `' . _DB_PREFIX_ . 'state`
            WHERE LOWER(name) = \'' . pSQL(Tools::strtolower($state_name)) . '\'
            AND `id_country` = ' . (int) $id_country
        );

        if ($result) {
            return (int) $result;
        }

        return false;
    }

    public function createCustomerAddress(
        $psCustomerId,
        $addressDetails,
        $contactDetails,
        $orderId
    ) {
        $firstname = 'salesforce';
        $lastname = 'customer';
        if (isset($contactDetails->FirstName)) {
            $firstname = $contactDetails->FirstName;
            if (isset($contactDetails->LastName)) {
                $lastname = $contactDetails->LastName;
            } else {
                $lastname = $firstname;
            }
        } elseif (isset($contactDetails->LastName)) {
            $lastname = $contactDetails->LastName;
            $firstname = $lastname;
        }

        if (isset($contactDetails->MobilePhone)) {
            $phone_mobile = $contactDetails->MobilePhone;
        }

        if (isset($contactDetails->Phone)) {
            $phone = $contactDetails->Phone;
        }
        $objAddress = new Address();
        $objAddress->lastname = $lastname;
        $objAddress->firstname = $firstname;
        $objAddress->id_customer = $psCustomerId;
        $objAddress->city = $addressDetails['city'];
        $objAddress->address1 = $addressDetails['street'];
        $objAddress->postcode = $addressDetails['postalCode'];
        $objAddress->alias = $addressDetails['type'] . $orderId;
        $objAddress->id_country = $addressDetails['countryId'];
        if (array_key_exists('stateId', $addressDetails)) {
            $objAddress->id_state = $addressDetails['stateId'];
        } else {
            $objAddress->id_state = 0;
        }
        if (isset($phone)) {
            $objAddress->phone = $phone;
        }
        if (isset($phone_mobile)) {
            $objAddress->phone_mobile = $phone_mobile;
        }

        $objAddress->save();
        if ($objAddress->id) {
            return $objAddress->id;
        }

        return false;
    }
}
