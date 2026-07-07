<?php

/**
 * Prestashop SalesForce Connector
 * 
 * @category  SalesForceConnector
 * @package   WkSalesForceREST
 * @author    Webkul <support@webkul.com>
 * @copyright 2010 webkul.com. All Rights Reserved.
 * @license   GNU General Public License version 2 or later; see LICENSE.txt
 * @version   3.2
 * @link      http://webkul.uvdesk.com
 */
define('SALESFORCE_ORG', 'P');
define('MULTI_SHOP', "F");
$GLOBALS['IS_SF_CALL'] = false;
//New app credentials
define('APP_CONSUMER_KEY', '3MVG9ZL0ppGP5UrDA7HyDFxtDHuTz5Z68bMAEeQUGDk1.j6VEl7dx6FRgqF_w.YICMegF5JBVOg9zl1tgvGEW');
define('APP_CONSUMER_SECRET', '86F4E4DF7F171D1CB2C4C6A36602D5440945C857D3032C5AD6A5688F3C5A933C');

define('REQUEST_AUTHORIZE', '/services/oauth2/authorize?response_type=code');
define('REQUEST_TOKEN', '/services/oauth2/token?grant_type=authorization_code');
define('REFRESH_TOKEN', '/services/oauth2/token?grant_type=refresh_token');
define('REQUEST_QUERY', '/services/data/v44.0/query/?q=');
define('REQUEST_SOBJECT', '/services/data/v44.0/sobjects/');
define('REQUEST_REVOKE', '/services/oauth2/revoke');
define('COMPSITE_QUERY',  '/services/data/v46.0/composite/');


class WkSalesForceREST
{
    /**
     * Function to delete an sobject's value from salesforce.
     *
     * @param [type] $sObject   salesforce object name
     * @param [type] $sObjectId salesforce sobject id
     * 
     * @return void
     */
    public static function deleteSObject($sObject, $sObjectId)
    {
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenDataDecoded = json_decode($sfTokenData);
        $curl = curl_init();
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => $sfTokenDataDecoded->instance_url . REQUEST_SOBJECT . $sObject . "/" . $sObjectId,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 300,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "DELETE",
                CURLOPT_HTTPHEADER => array(
                    "Authorization: " . $sfTokenDataDecoded->token_type . " " . $sfTokenDataDecoded->access_token,
                    "Cache-Control: no-cache",
                    "Content-Type: application/json"
                ),
            )
        );
        $response = curl_exec($curl);
        $curlError = curl_error($curl);
        curl_close($curl);
        if ($curlError) {
            return false;
        } else {
            $response = json_decode($response);
            if (is_array($response) && $response[0]->errorCode == 'INVALID_SESSION_ID') {
                if (self::refreshToken()) {
                    return self::deleteSObject($sObject, $sObjectId);
                } else {
                    return false;
                }
            } elseif (is_array($response) && !empty($response[0]->errorCode)) {
                return false;
            } else {
                return true;
            }
        }
    }

    /**
     * Method to add sObject
     *
     * @param string $sObject    salesforce object
     * @param string $postFields object data
     *
     * @return mixed
     */
    public static function insertSObject($sObject, $postFields)
    {
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenDataDecoded = json_decode($sfTokenData);
        $curl = curl_init();

        try {
            curl_setopt_array(
                $curl,
                array(
                    CURLOPT_URL => $sfTokenDataDecoded->instance_url . REQUEST_SOBJECT . $sObject,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 300,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "POST",
                    CURLOPT_POSTFIELDS => $postFields,
                    CURLOPT_HTTPHEADER => array(
                        "Authorization: " . $sfTokenDataDecoded->token_type . " " . $sfTokenDataDecoded->access_token,
                        "Cache-Control: no-cache",
                        "Content-Type: application/json",
                    ),
                )
            );

            $response = curl_exec($curl);
        } catch (Exception $e) {
        }

        $curlError = curl_error($curl);
        curl_close($curl);
        if ($curlError) {
            return false;
        } else {
            $response = json_decode($response);

            if (is_array($response) && $response[0]->errorCode == 'INVALID_SESSION_ID') {
                if (self::refreshToken()) {
                    return self::insertSObject($sObject, $postFields);
                } else {
                    return array('Invalid session id: unable to refresh token');
                }
            } elseif (is_array($response) && !empty($response[0]->errorCode)) {
                return array($response[0]);
            } else {
                // self::createLog($sObject, $postFields);
                return $response->id;
            }
        }
    }

    /**
     * Method to update sObject
     *
     * @param string $sObject    salesforce object
     * @param string $objectId   salesforce object id
     * @param string $postFields salesforce object data
     *
     * @return boolean
     */
    public static function updateSObject($sObject, $objectId, $postFields)
    {
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenDataDecoded = json_decode($sfTokenData);

        $curl = curl_init();
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => $sfTokenDataDecoded->instance_url . REQUEST_SOBJECT . $sObject . '/' . $objectId,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 300,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "PATCH",
                CURLOPT_POSTFIELDS => $postFields,
                CURLOPT_HTTPHEADER => array(
                    "Authorization: " . $sfTokenDataDecoded->token_type . " " . $sfTokenDataDecoded->access_token,
                    "Cache-Control: no-cache",
                    "Content-Type: application/json",
                ),
            )
        );
        $response = curl_exec($curl);
        $curlError = curl_error($curl);
        if ($curlError) {
            return false;
        } else {

            $response = json_decode($response);

            if (is_array($response) && $response[0]->errorCode == 'INVALID_SESSION_ID') {
                if (self::refreshToken()) {
                    return self::updateSObject($sObject, $objectId, $postFields);
                } else {
                    return array('Invalid session id: unable to refresh token');
                }
            } elseif (is_array($response) && !empty($response[0]->errorCode)) {
                return array($response[0]->message);
            } elseif ($response == null) {
                return true;
            }
        }
    }

    /**
     * Check if object id exist as per query
     *
     * @param string $query query
     * @param int    $limit limit value
     *
     * @return mixed
     */
    public static function getSObjectCount($query, $limit = 1)
    {
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenDataDecoded = json_decode($sfTokenData);

        $curl = curl_init();
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => $sfTokenDataDecoded->instance_url . REQUEST_QUERY . urlencode($query),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 300,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_HTTPHEADER => array(
                    "Authorization: " . $sfTokenDataDecoded->token_type . " " . $sfTokenDataDecoded->access_token,
                    "Cache-Control: no-cache",
                ),
            )
        );
        $response = curl_exec($curl);
        $curlError = curl_error($curl);

        curl_close($curl);
        if ($curlError) {
            return false;
        } else {
            $response = json_decode($response);

            if (is_array($response) && $response[0]->errorCode == 'INVALID_SESSION_ID') {
                if (self::refreshToken()) {
                    return self::getSObject($query, $limit);
                } else {
                    return false;
                }
            } elseif (is_array($response) && !empty($response[0]->errorCode) && ($response[0]->errorCode == 'INVALID_TYPE')) {
                return 'INVALID_TYPE';
            } elseif (is_array($response) && !empty($response[0]->errorCode)) {
                return false;
            } elseif ($response->done) {
                return $response->totalSize;
            }
        }
    }

    /**
     * Check if object id exist as per query
     *
     * @param string $query query
     * @param int    $limit limit value
     *
     * @return mixed
     */
    public static function getSObject($query, $nextRecordsUrl = '', $limit = 1)
    {
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenDataDecoded = json_decode($sfTokenData);
        $responseData = array();

        if (isset($nextRecordsUrl) && $nextRecordsUrl != '') {
            $query = $nextRecordsUrl;
        } else {
            $query = REQUEST_QUERY . urlencode($query);
        }

        $curl = curl_init();
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => $sfTokenDataDecoded->instance_url . $query,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 300,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_HTTPHEADER => array(
                    "Authorization: " . $sfTokenDataDecoded->token_type . " " . $sfTokenDataDecoded->access_token,
                    "Cache-Control: no-cache",
                ),
            )
        );
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        $response = curl_exec($curl);
        $curlError = curl_error($curl);

        curl_close($curl);
        if ($curlError) {
            return false;
        } else {
            $response = json_decode($response);

            if (is_array($response) && $response[0]->errorCode == 'INVALID_SESSION_ID') {
                if (self::refreshToken()) {
                    return self::getSObject($query, $limit);
                } else {
                    return false;
                }
            } elseif (is_array($response) && !empty($response[0]->errorCode) && ($response[0]->errorCode == 'INVALID_TYPE')) {
                return 'INVALID_TYPE';
            } elseif (is_array($response) && !empty($response[0]->errorCode) && ($response[0]->errorCode == 'INVALID_QUERY_LOCATOR')) {
                Configuration::updateGlobalValue('WK_SALESFORCE_CURRENT_RECORD_URL', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_NEXT_RECORD_URL', '');
                Configuration::updateGlobalValue('WK_SALESFORCE_PREV_RECORD_URL', '');
                return self::getSObject($query);
            } elseif (is_array($response) && !empty($response[0]->errorCode)) {
                return false;
            } elseif (empty($response->records)) {
                return false;
            } elseif ($response->done) {
                return $response->records;
            } elseif ($response->done == '' && $response->nextRecordsUrl) {

                $responseData['nextRecordsUrl'] = $response->nextRecordsUrl;
                $responseData['records'] = $response->records;
                return $responseData;
            }
        }
    }

    /**
     * Function to get person record types
     *
     * @return void
     */
    public static function getPersonRecordType()
    {
        $result = false;
        $sfrecordType = array();
        try {
            $query = 'SELECT Id,IsActive,IsPersonType,Name FROM RecordType WHERE IsPersonType = true';
            $response = self::getSObject($query);
            if (isset($response) && is_array($response)) {
                foreach ($response as $key => $record) {
                    $sfrecordType[$key] = new stdclass();
                    $sfrecordType[$key]->Name = $record->Name;
                    $sfrecordType[$key]->Id = $record->Id;
                }
                return $sfrecordType;
            } elseif (isset($response) && $response == 'INVALID_TYPE') {
                $result = 0;
            } else {
                $result = 0;
            }
        } catch (Exception $e) {
        }
        return $result;
    }

    /**
     * Function to get corporate currency of salesforce org connected.
     *
     * @return void
     */
    public static function getIfMultiCurrencyEnabled()
    {
        $result = false;
        try {
            $query = 'SELECT Id,IsoCode,IsActive FROM CurrencyType WHERE IsCorporate = true';
            $response = self::getSObject($query);
            if (isset($response) && is_array($response)) {
                $result = 1;
            } elseif (isset($response) && $response == 'INVALID_TYPE') {
                $result = 0;
            } else {
                $result = 0;
            }
        } catch (Exception $e) {
        }
        return $result;
    }

    /**
     * Function to get corporate currency of salesforce org connected.
     *
     * @return void
     */
    public static function getCorporateCurrency()
    {
        $result = false;
        try {
            $query = 'SELECT Id,IsoCode,IsActive FROM CurrencyType WHERE IsCorporate = true';
            $response = self::getSObject($query);

            //case if no sobject found in salesforce org
            if (isset($response) && $response == 'INVALID_TYPE') {
                return $response;
            }
            if (is_array($response) && isset($response[0]) && isset($response[0]->IsoCode)) {
                $result = $response[0]->IsoCode;
            }
        } catch (Exception $e) {
        }
        return $result;
    }

    /**
     * Function to get folders names created by prestashop eshopsync app at salesforce end.
     *
     * @return void
     */
    public static function getFolderBySOAPClient()
    {
        try {
            $query = "SELECT Id, Name FROM Folder WHERE Type = 'Document'";
            $response = self::getSObject($query);
            $result = array();
            foreach ($response as $key => $folder) {
                $result[$key]['id'] = $folder->Id;
                $result[$key]['name'] = $folder->Name;
                $result[$key]['active'] = 0;
            }
            if ($result) {
                $result[0]['active'] = 1;
            }
        } catch (Exception $e) {
            $result = false;
        }
        return $result;
    }

    /**
     * Function to pricebook list from salesforce org.
     *
     * @return void
     */
    public static function getPriceBookBySOAPClient()
    {
        try {
            $result = array();
            $query = 'SELECT Id, Name, IsActive FROM Pricebook2';
            $response = self::getSObject($query);

            foreach ($response as $key => $price_book) {
                $result[$key]['id'] = $price_book->Id;
                $result[$key]['name'] = $price_book->Name;
                $result[$key]['active'] = $price_book->IsActive;
            }
        } catch (Exception $e) {
            $result = false;
        }
        return $result;
    }

    /**
     * Method to regenerate access token from refresh token in case of session expired
     *
     * @return boolean
     */
    public static function refreshToken()
    {

        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenDataDecoded = json_decode($sfTokenData);
        " \n sfTokenDataDecoded = ";
        ($sfTokenDataDecoded);
        if ($sfTokenDataDecoded->environment === 'sandbox') {
            $refreshTokenUrl = "https://test.salesforce.com" . REFRESH_TOKEN . "&client_id=" . APP_CONSUMER_KEY . "&client_secret=" . APP_CONSUMER_SECRET . "&refresh_token=" . $sfTokenDataDecoded->refresh_token;
        } else {
            $refreshTokenUrl = "https://login.salesforce.com" . REFRESH_TOKEN . "&client_id=" . APP_CONSUMER_KEY . "&client_secret=" . APP_CONSUMER_SECRET . "&refresh_token=" . $sfTokenDataDecoded->refresh_token;
        }
        $curl = curl_init();
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => $refreshTokenUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 300,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
            )
        );
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        $response = curl_exec($curl);
        $curlError = curl_error($curl);
        curl_close($curl);
        if ($curlError) {
            return false;
        } else {
            $response = json_decode($response);
            if (property_exists($response, 'error')) {
                return false;
            } else {
                // $wooSfRestConfig = get_option('wooSfRestConfig');
                // self::$accessToken = $response->access_token;
                $sfTokenDataDecoded->access_token = $response->access_token;
                Configuration::updateGlobalValue('WK_SALESFORCE_TOKEN_DATA', json_encode($sfTokenDataDecoded));
                // update_option('wooSfRestConfig', $wooSfRestConfig);
                return true;
            }
        }
    }

    /**
     * Function to get standard pricebook of salesforce org.
     *
     * @return void
     */
    public static function getStandardPriceBookBySOAPClient()
    {
        $result = false;
        try {
            $query = 'SELECT Id, Name FROM Pricebook2 WHERE IsStandard = true';
            $response = self::getSObject($query);
            if (isset($response[0])) {
                $result = $response[0]->Id;
            }
        } catch (Exception $e) {
        }
        return $result;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public static function getStandardPriceBookId()
    {
        return Configuration::get('WK_SALESFORCE_STANDARDBOOK');
    }

    /**
     * Function to get value of list of folders from salesforce org.
     *
     * @return Array
     */
    public static function getActiveFolderValue()
    {
        $result = false;
        $folders = Configuration::get('WK_SALESFORCE_FOLDERS');
        $folders = json_decode($folders, true);
        if (is_array($folders))
            foreach ($folders as $folder) {
                if ($folder['active']) {
                    $result = $folder['id'];
                }
            }
        return $result;
    }

    /**
     * Function to get value of list of pricebook from salesforce org.
     *
     * @return void
     */
    public static function getActivePriceBookValue()
    {
        $result = false;
        $price_books = Configuration::get('WK_SALESFORCE_PRICEBOOKS');
        $price_books = json_decode($price_books, true);
        if (is_array($price_books))
            foreach ($price_books as $price_book) {
                if ($price_book['active']) {
                    $result = $price_book['id'];
                }
            }
        return $result;
    }

    public static function uploadImageToSalesForceFile($name, $productId, $imageUrl = false, &$reqArr, $files = false)
    {
        $folderId = WkSalesForceREST::getActiveFolderValue();
        if ($folderId && ($imageUrl || $files)) {
            $saveImageToFile = Configuration::get(
                'WK_SALESFORCE_SAVE_IMAGE_TO_FILE'
            );

            if ($imageUrl) {
                $complete_url = Tools::getCurrentUrlProtocolPrefix() . $imageUrl;
                if ($complete_url) {
                    $imageTitle = Tools::substr($complete_url, strrpos($complete_url, '/') + 1);
                }

                $body = base64_encode(Tools::file_get_contents($complete_url));
                $ext = pathinfo($complete_url, PATHINFO_EXTENSION);
                $pathOnClient = $imageTitle;
            } elseif ($files) {
                $body = base64_encode(Tools::file_get_contents($files['tmp_name']['cover_image']));
                $ext = pathinfo($files['tmp_name']['cover_image'], PATHINFO_EXTENSION);
                $pathOnClient = $name;
            }

            if (isset($saveImageToFile) && $saveImageToFile) {
                try {
                    $mediaImage = [];
                    $mediaImage['Title'] = $name;
                    $mediaImage['VersionData'] = $body;

                    $query = "SELECT Id, Title from ContentVersion WHERE (Title='$name')";
                    $contentDocumentExist = WkSalesForceREST::getSObject($query);

                    if (isset($contentDocumentExist) && !empty($contentDocumentExist) && isset($contentDocumentExist[0]->Id) && !empty($contentDocumentExist[0]->Id)) {
                        return $contentDocumentExist[0]->Id;
                    } else {
                        $mediaImage['PathOnClient'] = $pathOnClient;

                        $reqArr[] = [
                            'method' => 'POST',
                            'referenceId' => 'image_' . $productId,
                            'url' => '/services/data/v46.0/sobjects/ContentVersion/',
                            'body' => $mediaImage
                        ];
                        return true;
                    }
                } catch (\Exception $e) {

                    return false;
                }
            } else {
                try {

                    $documentMedia = new \stdClass();
                    $documentMedia->Name = $name;
                    $documentMedia->IsPublic = true;
                    $documentMedia->FolderId = $folderId;
                    $documentMedia->Body = $body;

                    if ($ext) {
                        $documentMedia->Type = $ext;
                    }

                    $query = "SELECT Id FROM DOCUMENT WHERE Name='$name'";
                    $contentDocumentExist = WkSalesForceREST::getSObject($query);
                    if (isset($contentDocumentExist) && !empty($contentDocumentExist) && isset($contentDocumentExist[0]->Id) && !empty($contentDocumentExist[0]->Id)) {
                        $reqArr[] = [
                            'method' => 'PATCH',
                            'referenceId' => 'image_' . $productId,
                            'url' => '/services/data/v46.0/sobjects/Document/Id/' . $contentDocumentExist[0]->Id,
                            'body' => $documentMedia
                        ];
                        return true;
                    } else {
                        $reqArr[] = [
                            'method' => 'POST',
                            'referenceId' => 'image_' . $productId,
                            'url' => '/services/data/v46.0/sobjects/Document/',
                            'body' => $documentMedia
                        ];

                        return true;
                    }
                } catch (\Exception $e) {

                    return false;
                }
            }
        }
        return false;
    }

    public static function getObjectImage($objectName)
    {
        try {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenDataDecoded = json_decode($sfTokenData);

            $curl = curl_init();
            curl_setopt_array(
                $curl,
                array(
                    CURLOPT_URL => $sfTokenDataDecoded->instance_url . $objectName,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 300,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_HTTPHEADER => array(
                        "Authorization: " . $sfTokenDataDecoded->token_type . " " . $sfTokenDataDecoded->access_token,
                        "Cache-Control: no-cache",
                        "Content-Type: application/json"
                    ),
                )
            );
            $response = curl_exec($curl);

            $curlError = curl_error($curl);
            if ($response) {
                return $response;
            }
            curl_close($curl);
        } catch (Exception $e) {
        }
        return false;
    }
    /**
     * Function to get image from salesforce org.
     *
     * @param [type] $id image id
     * 
     * @return void
     */
    public static function getImageFromSalesForce($id)
    {
        $result = false;
        if ($id) {
            try {
                $query = "SELECT Body, Type FROM Document WHERE Id = '" . pSQL($id) . "'";
                $response = self::getSObject($query);

                if ($response[0]) {
                    $result = $response[0];
                }
            } catch (Exception $e) {
            }
        }
        return $result;
    }

    //Added by naincy
    public static function compositeUpsertSObject($postFields)
    {
        try {

            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenDataDecoded = json_decode($sfTokenData);

            $curl = curl_init();
            curl_setopt_array(
                $curl,
                array(
                    CURLOPT_URL => $sfTokenDataDecoded->instance_url . COMPSITE_QUERY,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 300,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_POSTFIELDS => json_encode($postFields),
                    CURLOPT_HTTPHEADER => array(
                        "Authorization: " . $sfTokenDataDecoded->token_type . " " . $sfTokenDataDecoded->access_token,
                        "Cache-Control: no-cache",
                        "Content-Type: application/json",
                    ),
                )
            );
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            $response = curl_exec($curl);
          
            $curlError = curl_error($curl);
            $response = json_decode($response);

            if (is_array($response) && isset($response[0]->errorCode) && $response[0]->errorCode == 'INVALID_SESSION_ID') {
              
                if (self::refreshToken()) {
                    return self::compositeUpsertSObject($postFields);
                }
            }

            return $response;
        } catch (\Exception $e) {
            // self::eshopsyncConnLog($e->getMessage());

            return false;
        }
    }

    public function compositeDeleteSobject($uri)
    {
        try {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenDataDecoded = json_decode($sfTokenData);
            $c_url = $sfTokenDataDecoded->instance_url . $uri;
            $curl = curl_init();
            curl_setopt_array(
                $curl,
                array(
                    CURLOPT_URL => $c_url,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 300,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "DELETE",
                    CURLOPT_HTTPHEADER => array(
                        "Authorization: " . $sfTokenDataDecoded->token_type . " " . $sfTokenDataDecoded->access_token,
                        "Cache-Control: no-cache",
                        "Content-Type: application/json"
                    ),
                )
            );
            $response = curl_exec($curl);
            $curlError = curl_error($curl);
            curl_close($curl);
            if ($curlError) {
                return false;
            } else {
                $response = json_decode($response);
                if (is_array($response) && $response[0]->errorCode == 'INVALID_SESSION_ID') {
                    if (self::refreshToken()) {
                        return self::compositeDeleteSobject($uri);
                    } else {
                        return false;
                    }
                } elseif (is_array($response) && !empty($response[0]->errorCode)) {
                    return false;
                } else {
                    return true;
                }
            }
        } catch (\Exception $e) {
        }
    }

    /**
     * Function to get description data of salesforce sobject
     *
     * @param [type] $objectName salesforce sobject name
     * 
     * @return void
     */
    public static function getObjectDescription($objectName)
    {
        try {
            $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
            $sfTokenDataDecoded = json_decode($sfTokenData);

            $curl = curl_init();
            curl_setopt_array(
                $curl,
                array(
                    CURLOPT_URL => $sfTokenDataDecoded->instance_url . REQUEST_SOBJECT . "$objectName/describe/",
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 300,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_HTTPHEADER => array(
                        "Authorization: " . $sfTokenDataDecoded->token_type . " " . $sfTokenDataDecoded->access_token,
                        "Cache-Control: no-cache",
                        "Content-Type: application/json"
                    ),
                )
            );
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            $response = curl_exec($curl);
            $curlError = curl_error($curl);
            $response = json_decode($response);
         
            if (is_array($response)) {
                if ($response[0]->errorCode == 'INVALID_SESSION_ID') {
                    if (self::refreshToken()) {
                        return self::getObjectDescription($objectName);
                    } else {
                        return false;
                    }
                } elseif (!empty($response[0]->errorCode)) {
                    return false;
                }
            } else {
                return $response->fields;
            }
            curl_close($curl);
        } catch (Exception $e) {
        }
        return false;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getCurrencyForPriceBook($pricebookId)
    {
        try {
            $result = array();
            $query = "SELECT CurrencyIsoCode FROM Pricebook2 WHERE Id='" . $pricebookId . "'";
            $response = self::getSObject($query);

            foreach ($response as $key => $price_book) {
                $result['CurrencyIsoCode'] = $price_book->CurrencyIsoCode;
            }
        } catch (Exception $e) {
            $result = false;
        }
        return $result;
    }

    /**
     * Function used to convert price in specific currency
     *
     * @param [type] $price            price value
     * @param [type] $idCurrencyOrigin currency id
     * 
     * @return void
     */
    public static function getConvertedPrice($price, $idCurrencyOrigin)
    {
        $conversionRate = 1;
        $idCurrency = WkSalesforceREST::getCorporateCurrency();
        $idCurrency = Currency::getIdByIsoCode($idCurrency);

        if ($idCurrency != $idCurrencyOrigin) {
            $currencyOrigin = new Currency((int) $idCurrencyOrigin);
            $conversionRate /= $currencyOrigin->conversion_rate;

            $currencySelect = new Currency((int) $idCurrency);
            $conversionRate *= $currencySelect->conversion_rate;
        }
        return round($price * $conversionRate, 2);
    }

    public static function createLog($object, $message)
    {
        $log_dir = _PS_MODULE_DIR_ . 'salesforceconnector/logs';
        if (is_dir($log_dir)) {
            $object = strtolower($object);
            $logfile = fopen($log_dir . '/' . $object . 'Log.log', 'a+');
            $time = date("Y-m-d H:i:sa");
            $message = $time . '  ' . $message . "\n";
            if (!empty($logfile) && is_resource($logfile) && $logfile) {
                fwrite($logfile, $message);
                fclose($logfile);
            }
        } else {
            mkdir($log_dir);
            self::createLog($object, $message);
        }
    }
    /**
     * Open log files in read and write mode and call functions to delete data older than 7 days
     * 
     * @param Void
     * 
     * @return Void
     **/
    public static function getLogFileforDeletion()
    {
        $log_dir = _PS_MODULE_DIR_ . 'salesforceconnector/logs/';
        if (is_dir($log_dir)) {

            $logfile = fopen($log_dir . 'productLog.log', 'r');
            $lines = self::getLogsOfPrevSevenDays($logfile);
            fclose($logfile);
            $logfile = fopen($log_dir . 'productLog.log', 'w');
            self::overwriteLog($logfile, $lines);
            fclose($logfile);

            $logfile = fopen($log_dir . 'categoryLog.log', 'r');
            $lines = self::getLogsOfPrevSevenDays($logfile);
            fclose($logfile);
            $logfile = fopen($log_dir . 'categoryLog.log', 'w');
            self::overwriteLog($logfile, $lines);
            fclose($logfile);

            $logfile = fopen($log_dir . 'orderLog.log', 'r');
            $lines = self::getLogsOfPrevSevenDays($logfile);
            fclose($logfile);
            $logfile = fopen($log_dir . 'orderLog.log', 'w');
            self::overwriteLog($logfile, $lines);
            fclose($logfile);

            $logfile = fopen($log_dir . 'customerLog.log', 'r');
            $lines = self::getLogsOfPrevSevenDays($logfile);
            fclose($logfile);
            $logfile = fopen($log_dir . 'customerLog.log', 'w');
            self::overwriteLog($logfile, $lines);
            fclose($logfile);

            $logfile = fopen($log_dir . 'debugLog.log', 'r');
            $lines = self::getLogsOfPrevSevenDays($logfile);
            fclose($logfile);
            $logfile = fopen($log_dir . 'debugLog.log', 'w');
            self::overwriteLog($logfile, $lines);
            fclose($logfile);
        }
        exit('Logs Deleted.');
    }

    /**
     * Get only logs from the previous seven days from the log file
     * 
     * @param File $logfile Log file to fetch logs from
     * 
     * @return Array
     **/
    public static function getLogsOfPrevSevenDays($logfile)
    {
        $date = new DateTime(date('Y-m-d'));
        $lines = array();
        while (!feof($logfile)) {
            $line = fgets($logfile);
            $linedate = new DateTime((Tools::substr($line, 0, 10)));
            $dateDiff = $date->diff($linedate);
            if ($dateDiff->days <= 7) {
                if (!ctype_space($line))
                    $lines[] = $line;
            }
        }
        return $lines;
    }

    /**
     * Overwrite existing log files with only logs from previous seven days from the log file
     * 
     * @param File $logfile Log file to be overwritten
     * @param Array $lines Array of lines from log  file from previous seven days from the log file
     * 
     * @return Void
     **/
    public static function overwriteLog($logfile, $lines)
    {
        if (is_array($lines) && !empty($lines))
            foreach ($lines as $line) {
                fwrite($logfile, $line);
            }
    }
}
