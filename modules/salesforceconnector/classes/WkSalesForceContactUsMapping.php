<?php

use Doctrine\ORM\Mapping\PrePersist;

/**
 * Contact Us Class File
 * 
 * @category   Connector
 * @package    WkSalesForceContactUsMapping
 * @subpackage SalesForceConnector
 * @author     Webkul software private limited <support@webkul.com>
 * @copyright  2010 Webkul software, Inc. All rights reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @version    v3.2
 * @link       Technical Support:  Forum - https://webkul.uvdesk.com/
 **/

class WkSalesForceContactUsMapping extends ObjectModel
{
    public $id;
    public $presta_id_customer_message;
    public $email;
    public $message;
    public $id_shop;
    public $salesforce_lead_id;
    public $map_error;
    public $date_upd;

    public static $definition = array(
        'table' => 'wk_salesforce_contact_us_mapping',
        'primary' => 'id',
        'fields' => array(
            'presta_id_customer_message' => array('type' => self::TYPE_INT),
            'email' => array('type' => self::TYPE_STRING, 'validate' => 'isEmail'),
            'message' => array('type' => self::TYPE_STRING),
            'id_shop' => array('type' => self::TYPE_INT),
            'salesforce_lead_id' => array('type' => self::TYPE_STRING),
            'map_error' => array('type' => self::TYPE_STRING),
            'date_upd' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat', 'required' => false),
        ),
    );

    /**
     * Undocumented function
     *
     * @param [type] $email email
     * 
     * @return void
     */
    public function getCustomerMessageStatusByEmail($email, $shopid = 0)
    {
        if (!$shopid) {
            $shopid = (int) Configuration::get('PS_SHOP_DEFAULT');
        }
        $query =  'SELECT ct.`email` AS `contact_email`, ct.`status` AS `status` 
        FROM `' . _DB_PREFIX_ . 'customer_thread` ct
        JOIN `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping` sfcm
        ON (ct.`email` = sfcm.`email`)
        WHERE  ct.`id_shop` = ' . $shopid . ' AND ';
        if (isset($leadCreationForRegisteredUser) && $leadCreationForRegisteredUser == 0) {
            $query .= 'cm.`id_employee` = 0 AND';
        }
        $query .= 'ct.`email` = "' . $email . '"';
        return DB::getInstance()->getRow(
            $query
        );
    }

    /**
     * Undocumented function
     *
     * @param [type] $idCustomerMessage customer message
     * 
     * @return void
     */
    public function checkAdminReply($idCustomerMessage)
    {
        if ($idCustomerMessage) {

            return DB::getInstance()->getRow(
                'SELECT ct.`id_customer_thread`, ct.`email`
                FROM `' . _DB_PREFIX_ . 'customer_thread` ct
                JOIN `' . _DB_PREFIX_ . 'customer_message` cm
                ON (ct.`id_customer_thread` = cm.`id_customer_thread`)
                WHERE cm.`id_employee` != 0
                AND ct.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . '
                AND cm.`id_customer_message` = ' . (int) $idCustomerMessage . '
                AND ct.`email`
                NOT IN (
                    SELECT `email`
                    FROM `' . _DB_PREFIX_ . 'customer`
                )'
            );
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $idCustomerMessage customer message
     * 
     * @return void
     */
    public function getInfoByIdCustomerMessage($idCustomerMessage, $id_shop = 0)
    {
        if (!$id_shop) {
            $id_shop = (int) Configuration::get('PS_SHOP_DEFAULT');
        }
        $leadCreationForRegisteredUser = Configuration::get('WK_SALESFORCE_CREATE_LEAD_FOR_REGISTERED_USER');
        if ($idCustomerMessage) {
            $query =  'SELECT ct.`email` AS `contact_email`, cm.`message` AS `contact_message`, cm.`id_customer_message`,ct.`status`
            FROM `' . _DB_PREFIX_ . 'customer_thread` ct
            JOIN `' . _DB_PREFIX_ . 'customer_message` cm
            ON (ct.`id_customer_thread` = cm.`id_customer_thread`)
            WHERE  ct.`id_shop` = ' . $id_shop . ' AND ';
            if (isset($idCustomerMessage) && is_array($idCustomerMessage)) {
                $query .= ' cm.`id_customer_message` IN( ' . implode(',', $idCustomerMessage) . ')';
            } else {
                $query .= ' cm.`id_customer_message` = ' . (int) $idCustomerMessage;
            }
            if (isset($leadCreationForRegisteredUser) && $leadCreationForRegisteredUser == 0) {
                $query .= ' AND ct.`email` NOT IN (
                    SELECT `email`
                    FROM `' . _DB_PREFIX_ . 'customer`
                )';
            }
            return DB::getInstance()->executeS(
                $query
            );
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function deleteLeadMapping($prestaContactUsId)
    {
        try{
            $result = Db::getInstance()->execute(
                'UPDATE `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping`
                SET `salesforce_lead_id` = "", map_error = ""  WHERE `id` = "' . $prestaContactUsId . '"'
            );
        }catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Lead', $logmsg);
        }     
        return $result;
    }

    /**
     * Delete Bulk
     * 
     */
    public static function deleteLeadMappingBulk($prestaContactUsIds)
    {
        $query = 'UPDATE `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping`
            SET `salesforce_lead_id` = "", map_error = ""  WHERE `id` IN (' . $prestaContactUsIds . ')';

        try{
            $result = Db::getInstance()->execute($query);
        }catch (Exception $e) {
            $result['isError'] = 1;
            $result['errorMsg'] = $e->getMessage();
            $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
            WksalesforceRest::createLog('Lead', $logmsg);
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @param [type] $customerMessageId msg id
     * 
     * @return void
     */
    public function getAllDataByCustomerMsgId($customerMessageId)
    {
        if ($customerMessageId) {
            return DB::getInstance()->executeS(
                'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping`
                WHERE `presta_id_customer_message` = \'' . pSQL($customerMessageId) . '\''
            );
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $email email
     * 
     * @return void
     */
    public function getAllDataByEmail($email)
    {
        if ($email) {
            return DB::getInstance()->executeS(
                'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping`
                WHERE `email` = \'' . pSQL($email) . '\''
            );
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $id       id
     * @param [type] $leadId   lead id
     * @param [type] $statusId status id
     * 
     * @return void
     */
    public function updateStatusAndSFLeadIdById($id, $leadId, $statusId)
    {
        if ($id && $statusId) {
            return DB::getInstance()->update(
                'wk_salesforce_contact_us_mapping',
                array(
                    'salesforce_lead_id' => pSQL($leadId),
                ),
                '`id` = ' . (int) $id
            );
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $idList   list of ids
     * @param [type] $statusId status id
     * 
     * @return void
     */
    public function updateStatusByIdList($idList, $statusId)
    {
        if ($idList && $statusId) {
            return DB::getInstance()->update(
                'wk_salesforce_contact_us_mapping',
                array('status' => (int)$statusId),
                '`id` IN (' . $idList . ')'
            );
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public static function getPreviousContactUsData()
    {
        return DB::getInstance()->executeS(
            'SELECT cm.`id_customer_message`, cm.`date_add` AS `message_date`, ct.`email`, cm.`message`
            FROM `' . _DB_PREFIX_ . 'customer_thread` ct
            JOIN `' . _DB_PREFIX_ . 'customer_message` cm
            ON (ct.`id_customer_thread` = cm.`id_customer_thread`)
            WHERE ct.`id_customer` = 0 AND ct.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . '

            AND cm.`id_employee` = 0
            AND cm.`date_add` < \'' . (string) Configuration::get('WK_SALESFORCE_INSTALL_TIME') . '\'
            AND cm.`id_customer_message`
            NOT IN (
                SELECT `presta_id_customer_message`
                FROM `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping`
            )
            AND ct.`email` NOT IN (
                SELECT `email` FROM `' . _DB_PREFIX_ . 'customer`
            )
            ORDER BY cm.`id_customer_message` ASC'
        );
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public static function updateContactUsData()
    {
        $leadCreationForRegisteredUser = Configuration::get('WK_SALESFORCE_CREATE_LEAD_FOR_REGISTERED_USER');
        $shopDefault = Configuration::get('PS_SHOP_DEFAULT');
        $query = 'SELECT cm.`id_customer_message`, ct.`email`, cm.`message`, ct.`status`,ct.`id_shop`
        FROM `' . _DB_PREFIX_ . 'customer_thread` ct
        JOIN `' . _DB_PREFIX_ . 'customer_message` cm
        ON (ct.`id_customer_thread` = cm.`id_customer_thread`)
        WHERE ';
        if (isset($leadCreationForRegisteredUser) && $leadCreationForRegisteredUser == 0) {
            $query .= ' ct.`id_customer` = 0 AND';
        }
        $query .= ' cm.`id_employee` = 0
        AND cm.`id_customer_message`
        NOT IN (
            SELECT `presta_id_customer_message`
            FROM `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping`
        )';
        if (isset($leadCreationForRegisteredUser) && $leadCreationForRegisteredUser == 0) {
            $query .= 'AND ct.`email`
            NOT IN (
                SELECT `email`
                FROM `' . _DB_PREFIX_ . 'customer`
            )';
        }
        $query .= 'ORDER BY cm.`id_customer_message` ASC';
        $messageData = DB::getInstance()->executeS(
            $query
        );
        if ($messageData) {
            foreach ($messageData as $message) {
                $status = 1;
                switch ($message['status']) {
                    case 'closed':
                        $status = 2;
                        break;
                    case 'pending1':
                        $status = 3;
                        break;
                    case 'pending2':
                        $status = 4;
                        break;
                }

                $objContactUsMapping = new WkSalesForceContactUsMapping();
                $objContactUsMapping->presta_id_customer_message = $message['id_customer_message'];
                $objContactUsMapping->email = $message['email'];
                $objContactUsMapping->message = $message['message'];
                $objContactUsMapping->id_shop = $message['id_shop'];
                $objContactUsMapping->save();
                unset($objContactUsMapping);
            }
            return true;
        }

        return false;
    }

    /**
     * Undocumented function
     *
     * @param array   $leadInfo lead data
     * @param boolean $status   status
     * 
     * @return void
     */
    public function createLeadOnSalesForce($leadInfo, $status = false)
    {
        $result = array('isError' => 1);
        $enabledMulticurrency = WkSalesForceREST::getIfMultiCurrencyEnabled();
        if (isset($enabledMulticurrency) && $enabledMulticurrency) {
            $corporateCurrency = WkSalesForceREST::getCorporateCurrency();
        }
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);
        $reqArr = [];
        $query = "SELECT Id,Description FROM Lead WHERE Email = '" . $leadInfo['contact_email'] . "'";
        $sfMessage = WkSalesForceREST::getSObject($query);
        if (isset($sfTokenData->access_token)) {
            $sObject = new stdclass();
            if (!empty($sfMessage) && !empty($sfMessage[0]->Description)) {
                if (strcmp($sfMessage[0]->Description, $leadInfo['contact_message']) == 0)
                    $sObject->Description = $sfMessage[0]->Description . ',' . $leadInfo['contact_message'];
            } else {
                $sObject->Description = $leadInfo['contact_message'];
            }
            $sObject->Company = $leadInfo['contact_email'];
            $sObject->LastName = $leadInfo['contact_email'];
            //$sObject->webkul_ess_ps__Prestashop_customer_message_ID__c = $leadInfo['id_customer_message'];
            if (isset($enabledMulticurrency) && $enabledMulticurrency) {
                $sObject->CurrencyIsoCode = $corporateCurrency;
            }
            $leadInfoId = $leadInfo['id_customer_message'];
            if ($status) {
                $sObject->Status = $status;
            }

            try {
                $reqArr[] = [
                    'method' => 'PATCH',
                    'referenceId' => 'leadInfo_' . $leadInfoId,
                    'url' => '/services/data/v46.0/sobjects/Lead/Email/' . $leadInfo['contact_email'],
                    'body' => $sObject
                ];

                $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);
                foreach ($response->compositeResponse as $resultData) {
                    if (isset($resultData->body->success) && $resultData->body->success) {
                        $leadId = $resultData->body->id;
                        $result['sfLeadId'] = $leadId;
                        $result['status'] = 'Success';
                        $result['isError'] = 0;
                        $logmsg = ' INFO Lead Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $resultData->body->id;
                    } else {
                        $result['isError'] = 1;
                        $result['errorMsg']
                            = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Lead Sync';
                        $result['status'] = 'Failed';
                        $logmsg = ' ERROR ' .  $result['errorMsg'];
                    }
                    WkSalesForceREST::createLog('Lead', $logmsg);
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
     * Function to update lead details
     *
     * @param string  $leadId            salesforce lead id
     * @param string  $status            status
     * @param integer $idCustomerMessage customer msg id
     * @param string  $mapError          mapping error
     * 
     * @return void
     */
    public function updateLeadInfo($leadId, $status, $idCustomerMessage, $mapError = '')
    {

        if ($leadId && $idCustomerMessage && !$mapError) {
            return DB::getInstance()->update(
                'wk_salesforce_contact_us_mapping',
                array(
                    'map_error' => '',
                    'salesforce_lead_id' => pSQL($leadId),
                ),
                '`presta_id_customer_message` = ' . (int) $idCustomerMessage
            );
        }
        if (isset($mapError) && $mapError) {
            return DB::getInstance()->update(
                'wk_salesforce_contact_us_mapping',
                array(
                    'map_error' => $mapError,
                    'salesforce_lead_id' => '',
                ),
                '`presta_id_customer_message` = ' . (int) $idCustomerMessage
            );
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $idCustomerMessage msg id
     * 
     * @return void
     */
    public function getContactUsDataByPrestaIdCustomerMessage($idCustomerMessage)
    {
        $leadCreationForRegisteredUser = Configuration::get('WK_SALESFORCE_CREATE_LEAD_FOR_REGISTERED_USER');

        if ($idCustomerMessage) {
            $query = 'SELECT pscth.`email` AS `contact_email`, pscms.`message` AS `contact_message`, pscms.`id_customer_message`, sfcusm.`status`
            FROM `' . _DB_PREFIX_ . 'customer_message` pscms
            JOIN `' . _DB_PREFIX_ . 'customer_thread` pscth
            ON (pscms.`id_customer_thread` = pscth.`id_customer_thread`)
            JOIN `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping` sfcusm
            ON (pscms.`id_customer_message` = sfcusm.`presta_id_customer_message`)
            WHERE pscms.`id_employee` = 0 AND pscth.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT') . '';
            if (isset($leadCreationForRegisteredUser) && $leadCreationForRegisteredUser == 0) {
                $query .= ' AND pscth.`id_customer` = 0';
            }
            $query .= ' AND pscms.`id_customer_message` = ' . (int) $idCustomerMessage;
            return DB::getInstance()->getRow(
                $query
            );
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @param [type] $idCustomerThread customerthread
     * 
     * @return void
     */
    public function getContactUsDataByPrestaIdCustomerThread($idCustomerThread)
    {
        if ($idCustomerThread) {

            return DB::getInstance()->executeS(
                'SELECT sfcusm.*, pscth.`email` AS `contact_email`, pscms.`message` AS `contact_message`, pscms.`id_customer_message`
                FROM `' . _DB_PREFIX_ . 'customer_message` pscms
                JOIN `' . _DB_PREFIX_ . 'customer_thread` pscth
                ON (pscms.`id_customer_thread` = pscth.`id_customer_thread`)
                JOIN `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping` sfcusm
                ON (pscms.`id_customer_message` = sfcusm.`presta_id_customer_message`)
                WHERE pscth.`id_customer_thread` = ' . (int) $idCustomerThread . ' AND pscth.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT')
            );
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getCustomerMessagesByFilterValue($filters)
    {
        $leadCreationForRegisteredUser = Configuration::get('WK_SALESFORCE_CREATE_LEAD_FOR_REGISTERED_USER');
        $query = 'SELECT sfcusm.*, pscth.`email` AS `contact_email`, pscms.`message` AS `contact_message`, pscms.`id_customer_message`, pscth.`status` AS `status`
        FROM `' . _DB_PREFIX_ . 'customer_message` pscms
        JOIN `' . _DB_PREFIX_ . 'customer_thread` pscth
        ON (pscms.`id_customer_thread` = pscth.`id_customer_thread`)
        JOIN `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_mapping` sfcusm
        ON (pscms.`id_customer_message` = sfcusm.`presta_id_customer_message`) WHERE pscth.`id_shop` = ' . (int) Configuration::get('PS_SHOP_DEFAULT');
        if (isset($leadCreationForRegisteredUser) && $leadCreationForRegisteredUser == 0) {
            $query .= ' AND pscth.`email` NOT IN (
                SELECT `email`
                FROM `' . _DB_PREFIX_ . 'customer`
            )';
        }
        foreach ($filters as $key => $value) {
            if (strcmp($key, 'salesforcecontactuswk_salesforce_contact_us_mappingFilter_a!map_error') == 0) {
                if (strcmp($value, 'Unsynced') == 0)
                    $query .= ' AND (sfcusm.`salesforce_lead_id` IS NULL OR sfcusm.`salesforce_lead_id` = "")';
                if (strcmp($value, 'Synced') == 0)
                    $query .= ' AND (sfcusm.`salesforce_lead_id` IS NOT NULL AND sfcusm.`salesforce_lead_id` != "")';
                if (strcmp($value, 'Error') == 0)
                    $query .= ' AND (sfcusm.`map_error` IS NOT NULL AND sfcusm.`map_error` != "")';
            }
        }
        return DB::getInstance()->executeS(
            $query
        );
    }
    /**
     * Undocumented function
     *
     * @param [type] $allMsgInfo info
     * @param [type] $status     status
     * 
     * @return void
     */
    public function updateLeadStatusOnSalesForceBulk($allMsgInfo, $status)
    {
        if ($allMsgInfo && $status) {
            foreach ($allMsgInfo as $contactUsInfo) {
                $reqArr = [];
                $sObject = new stdclass();
                $sObject->Status = $status;
                $sObject->Email = $contactUsInfo['email'];
                $sObject->Company = $contactUsInfo['email'];
                $sObject->LastName = $contactUsInfo['email'];
                $sObject->Description = $contactUsInfo['message'];
                // $sObject->webkul_ess_ps__Prestashop_customer_message_ID__c = $contactUsInfo['presta_id_customer_message'];
                $leadInfoId = $contactUsInfo['presta_id_customer_message'];
                try {
                    ////
                    // $query = "SELECT Id FROM Lead WHERE webkul_ess_ps__Prestashop_customer_message_ID__c=". $sObject->webkul_ess_ps__Prestashop_customer_message_ID__c;
                    // $leadDetails = WkSalesForceREST::getSObject($query);

                    // if (isset($leadDetails[0]) && isset($leadDetails[0]->Id)) {
                    //     $leadId = $leadDetails[0]->Id;
                    // }

                    // if (isset($leadDetails) && !$leadDetails) {
                    //     $leadDetails = WkSalesForceREST::insertSObject('Lead', json_encode($sObject));
                    //     $leadId = $leadDetails;

                    // } else {
                    //     $updatedleadDetails = WkSalesForceREST::updateSObject('Lead', $leadId, json_encode($sObject));                       
                    // }

                    $reqArr[] = [
                        'method' => 'PATCH',
                        'referenceId' => 'leadInfo_' . $leadInfoId,
                        'url' => '/services/data/v46.0/sobjects/Lead/webkul_ess_ps__Prestashop_customer_message_ID__c/' . $leadInfoId,
                        'body' => $sObject
                    ];
                    $response = WkSalesForceREST::compositeUpsertSObject(['compositeRequest' => $reqArr]);

                    foreach ($response->compositeResponse as $resultData) {
                        if (isset($resultData->body->success) && $resultData->body->success) {
                            $leadId = $resultData->body->id;
                            $result['sfLeadId'] = $leadId;
                            $result['status'] = 'Success';
                            $result['isError'] = 0;
                            $logmsg = ' INFO Lead Exported Presta Id: ' . $resultData->referenceId . ' Salesforce Id: ' . $resultData->body->id;
                        } else {
                            $result['isError'] = 1;
                            $result['errorMsg']
                                = isset($resultData->body[0]->message) ? $resultData->body[0]->message : 'Error In Lead Sync';
                            $result['status'] = 'Failed';
                            $logmsg = ' ERROR ' . $result['errorMsg'];
                        }
                        WkSalesForceREST::createLog('Lead', $logmsg);
                    }

                    if (isset($leadId)) {
                        $result['sfLeadId'] = $leadId;
                        $result['isError'] = 0;
                    }

                    return $result;
                } catch (Exception $e) {
                    $logmsg = ' ERROR ' . $e->getFile() . ' ' . $e->getLine() . ' ' . $e->getMessage();
                    WksalesforceRest::createLog('Debug', $logmsg);
                }
            }
        }

        return false;
    }
}
