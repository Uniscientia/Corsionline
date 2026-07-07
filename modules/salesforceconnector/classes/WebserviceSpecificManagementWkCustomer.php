<?php

class WebserviceSpecificManagementWkcustomer implements WebserviceSpecificManagementInterface
{

    /** @var WebserviceOutputBuilder */
    protected $objOutput;
    protected $output;

    /** @var WebserviceRequest */
    protected $wsObject;

    /* ------------------------------------------------
     * GETTERS & SETTERS
     * ------------------------------------------------ */

    /**
     * @param WebserviceOutputBuilderCore $obj
     *
     * @return WebserviceSpecificManagementInterface
     */
    public function setObjectOutput(WebserviceOutputBuilderCore $obj)
    {
        $this->objOutput = $obj;

        return $this;
    }

    /**
     * Undocumented function
     *
     * @param WebserviceRequestCore $obj
     *
     * @return void
     */
    public function setWsObject(WebserviceRequestCore $obj)
    {
        $this->wsObject = $obj;

        return $this;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getWsObject()
    {
        return $this->wsObject;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getObjectOutput()
    {
        return $this->objOutput;
    }

    /**
     * Undocumented function
     *
     * @param [type] $segments segments
     *
     * @return void
     */
    public function setUrlSegment($segments)
    {
        $this->urlSegment = $segments;

        return $this;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getUrlSegment()
    {
        return $this->urlSegment;
    }

    public function copyImg($id_entity, $id_image = null, $url, $entity = 'products')
    {
        // echo '<pre> 9999 ';
        // var_dump($id_entity);die;
        $tmpfile = tempnam(_PS_TMP_IMG_DIR_, 'ps_import');
        $watermark_types = explode(',', Configuration::get('WATERMARK_TYPES'));
        switch ($entity) {
            default:
            case 'products':
                $image_obj = new Image($id_image);
                $path = $image_obj->getPathForCreation();
                break;
            case 'categories':
                $path = _PS_CAT_IMG_DIR_ . (int) $id_entity;
                break;
        }
        $url = str_replace(' ', '%20', trim($url));
        // echo '<pre> === ';
        // echo'<br>'.'image_obj = ';print_r($image_obj);
        // echo'<br>'.'path = ';print_r($path);
        // echo'<br>'.'url = ';print_r($url);
        // echo'<br>'.'entity = ';print_r($entity);
        // die;
        // Evaluate the memory required to resize the image: if it's too much, you can't resize it.
        if (!ImageManager::checkImageMemoryLimit($url)) {
            return false;
        }

        // 'file_exists' doesn't work on distant file, and getimagesize make the import slower.
        // Just hide the warning, the traitment will be the same.
        if (@copy($url, $tmpfile)) {
            ImageManager::resize($tmpfile, $path . '.jpg');
            $images_types = ImageType::getImagesTypes($entity);
            foreach ($images_types as $image_type) {
                ImageManager::resize($tmpfile, $path . '-' . stripslashes($image_type['name']) . '.jpg', $image_type['width'], $image_type['height']);

                if (in_array($image_type['id_image_type'], $watermark_types)) {
                    Hook::exec('actionWatermark', array('id_image' => $id_image, 'id_product' => $id_entity));
                }

            }
            // foreach ($images_types as $image_type)
            //     ImageManager::resize($tmpfile, $path.'-'.stripslashes($image_type['name']).'.jpg', $image_type['width'],
            //     $image_type['height']);

            // if (in_array($image_type['id_image_type'], $watermark_types))
            //     Hook::exec('actionWatermark', array('id_image' => $id_image, 'id_product' => $id_entity));
        } else {
            unlink($tmpfile);
            return false;
        }
        unlink($tmpfile);
        return true;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function manage()
    {
        $returnData = $this->getXMLFields();
        $dateTime = date('Y-m-d H:i:s');

        $objProductsMapping = new WkSalesForceProductsMapping();
        $objCategoriesMapping = new WkSalesForceCategoriesMapping();

        $objCustomerMapping = new WkSalesForceCustomerMapping();
        $objCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
        //Category Sync
        if (isset($returnData['myconnectordata']['wkcategory']) && !empty($returnData['myconnectordata']['wkcategory'])) {
            $categoryData = $returnData['myconnectordata']['wkcategory'];
            $response = self::wkCreateCategory($categoryData);
            print_r($response);
        }
        if (isset($returnData['myconnectordata']['wkOrder']) && $returnData['myconnectordata']['wkOrder']) {
            $OrderData = $returnData['myconnectordata']['wkOrder'];           
            $response = self::wkCreateOrder2($OrderData);
            // $response = self::wkCreateOrder($OrderData);
            print_r($response);
        }
        //CategoryImages
        if (isset($returnData['myconnectordata']['CategoryImages']) && !empty($returnData['myconnectordata']['CategoryImages'])) {
            
            $categoryImageId = $returnData['myconnectordata']['CategoryImages']['CategoryIdImg'];
            foreach($returnData['myconnectordata']['CategoryImages'] as $key => $value){
                if($key != 'CategoryIdImg'){
                    // $path = $value;
                    // $file = new SplFileInfo($path);
                    $extension  = 'jpg';//$file->getExtension();

                    // if(!file_exists(dirname(__DIR__, 3).'/img/c/'.$categoryImageId.".".$extension)){
                        $res = file_put_contents(dirname(__DIR__, 3).'/img/c/'.$categoryImageId.".".$extension, file_get_contents($value));

                        file_put_contents(dirname(__DIR__, 3).'/img/c/'.$categoryImageId."-category_default.".$extension, file_get_contents($value));
                        file_put_contents(dirname(__DIR__, 3).'/img/c/'.$categoryImageId."-small_default.".$extension, file_get_contents($value));
                    // }
                    
                    // file_put_contents("https://1b1c-182-75-44-194.ngrok.io/prestashop_1_multi/img/c/25.png", file_get_contents($value));
                    // echo '<pre> returnData =  ';
                    // echo'<br>'.' -  '; print_r(__PS_BASE_URI__.$categoryImageId.".png");
                        // print_r($value);
                    //     echo'<br>'.' -  ';print_r(dirname(__DIR__, 3));
                        
                    // echo'</pre>';
                    //die; 
                    if($res){
                        exit;
                    }
                }
            }
        }
        // update product mapping table
        if (isset($returnData['myconnectordata']['product']) ){
         
            $response = array();
            $productData = $returnData['myconnectordata']['product'];
            // echo'productData = ';print_r($productData);die;
            $response = self::wkCreateProduct($productData);
            print_r($response);
            
            // Print_r(json_encode($response));
           
        }
        // update Category mapping table 
        if (isset($returnData['myconnectordata']['prestaCatId']) && $returnData['myconnectordata']['sfCatId']) {
            $categoryBulkData = array(
                'presta_cat_id' => $returnData['myconnectordata']['prestaCatId'],
                'salesforce_cat_id' => $returnData['myconnectordata']['sfCatId'],
                'map_error' => '',
                'date_upd' =>date('Y-m-d H:i:s'),
            );
            $objCategoriesMapping->addCategoryDataMapping($categoryBulkData);
        }
        // update Customer mapping table
        if (isset($returnData['myconnectordata']['customers']) && $returnData['myconnectordata']['customers']) {
            $customerAllData = $returnData['myconnectordata']['customers'];
          
            $response = self::wkCreateCustomer(json_decode($customerAllData['customerTriggerData']),$customerAllData['id_shop']);
            print_r($response);           
        }
        // update product Customer address Mapping table
        if (isset($returnData['myconnectordata']['wkBusinessAccount'])) {
            $customerAllData = $returnData['myconnectordata']['customers'];
            $response = self::wkCreateCustomerByBusinessAccount($returnData['myconnectordata']['wkBusinessAccount']);
            print_r($response);      
        }

    }
    /**
     * Create Customer 
    */
    public function wkCreateCustomerByBusinessAccount($customerJsonData){
        $GLOBALS['IS_SF_CALL'] = True;
        $accountData = json_decode($customerJsonData['accountjson']);
        $accountData = $accountData[0];
        $customerData = json_decode($customerJsonData['contactjson']);
        $configData = json_decode($customerJsonData['configjson']);
      
      
        $objCustomerMapping = new WkSalesForceCustomerMapping();
    
        $sfAddressId = $customerData->Id;
        $sfCustomerId = $accountData->Id;
        try{          
            $query =  'SELECT * FROM `'. _DB_PREFIX_ . 'wk_salesforce_customer_mapping` WHERE `salesforce_account_id` = ' .'"'. $sfCustomerId .'"';
            $MappingTableData = DB::getInstance()->executeS($query);
            if(isset($MappingTableData) && !empty($MappingTableData)){
                        
                if(!empty($MappingTableData[0]['salesforce_account_id'])){
                    $IdExist = $MappingTableData[0]['presta_customer_id'];
                } 
            }

        }catch(Exception $e){

        }
       
        if(isset($customerData->Email) && !empty($customerData->Email)){
            $customer=new Customer();
            $customer->email=$customerData->Email;
            $customer->lastname=$customerData->LastName;
            $customer->firstname=$customerData->FirstName;
            $customer->passwd='admin123';
            $customer->id_shop=(int)$configData->webkul_ess_ps__Prestashop_Store_Id__c;
            
            $customer->id_lang = 1;
            $field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP'));
            if (isset($field_map) && !empty($field_map)) {
                foreach ($field_map as  $map) {
                    $pf_field_name = $map->ps_field;
                    $sf_field_name = $map->sf_field;
                    if (isset($customerData->$sf_field_name) && !empty($customerData->$sf_field_name)){
                        $customer->$pf_field_name = $customerData->$sf_field_name;
                    }
                }
            }
            try{
              
                if(isset($IdExist) && !empty($IdExist)){
                    $customer->id = $IdExist;
                    $customer->update();
                }elseif(isset($customerData->webkul_ess_ps__Prestashop_Customer_ID__c) && !empty($customerData->webkul_ess_ps__Prestashop_Customer_ID__c)){
                    $customer->id = $customerData->webkul_ess_ps__Prestashop_Customer_ID__c;
                    $customer->update();
                }else{
                    $customer->save();
                     // $customer->add();
                }

                $customerMapping = array(
                    'presta_customer_id' => $customer->id,
                    'salesforce_account_id' => $sfCustomerId,
                    'map_error' => '',
                    'date_upd' => date('Y-m-d H:i:s'),
                );
             
                $res =  $objCustomerMapping->insertAccountData($customerMapping);
                $response['Customer_id'] = $customer->id;
                $response['sfCustomerId'] = $sfCustomerId;
                $response['Error'] = '';
               
            }catch(Exception $e){
                $response['Category_id'] = null;
                $response['Error'] = $e;
            }
            try{
                $BillingStateData = Db::getInstance()->getRow(
                    'SELECT `id_state`,`name`, `iso_code` FROM `' . _DB_PREFIX_ . 'state`
                WHERE `name` = "' .$customerData->MailingState . '"'
                );
            }catch(Exception $e){
                echo'Specific Mangement Wkcustomer Line:312 ';print_r($e);
            }
            try{
                $BillingCountryData = Db::getInstance()->getRow(
                    'SELECT `id_country`,`name` FROM `' . _DB_PREFIX_ . 'country_lang`
                WHERE `id_lang` = 1 AND `name` = "' .$customerData->MailingCountry . '"'
                );
            }catch(Exception $e){
                echo'Specific Mangement Wkcustomer Line:312 ';print_r($e);
            }

            try{          
                $query =  'SELECT * FROM `'. _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping` WHERE `salesforce_contact_id` = ' .'"'. $sfAddressId .'"';
                $MappingTableData = DB::getInstance()->getRow($query);
                if(isset($MappingTableData) && !empty($MappingTableData)){
                            
                    if(!empty($MappingTableData['salesforce_contact_id'])){
                        $addressIdExist = $MappingTableData['presta_address_id'];
                    } 
                }
    
            }catch(Exception $e){
    
            }
            $WkSalesForceCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();

            if(isset($customerData->FirstName) && !empty($customerData->FirstName) && isset($customerData->LastName) && !empty($customerData->LastName) && isset($BillingCountryData) && !empty($BillingCountryData) && isset($customerData->MailingCity) && !empty($customerData->MailingCity)  && isset($customerData->MailingStreet) && !empty($customerData->MailingStreet)){
                if(isset($addressIdExist) && !empty($addressIdExist)){
                    $Address=new Address($addressIdExist);
                }else{
                    $Address=new Address();
                }
              
                $Address->id_customer = $customer->id;
                $Address->firstname = $customerData->FirstName;
                $Address->lastname = $customerData->LastName;
            
                if(isset($customerData->Phone) ){
                    $Address->phone_mobile = $customerData->Phone;
                }else{
                    // $Address->phone_mobile = ;
                }
                $Address->postcode = $customerData->MailingPostalCode;
                if(isset($BillingStateData) && !empty($BillingStateData)){
                    $Address->id_state = $BillingStateData['id_state'];
                }else{
                    $Address->id_state = 0;
                }
                if(isset($BillingCountryData) && !empty($BillingCountryData)){
                    $Address->id_country = $BillingCountryData['id_country'];
                }else{
                    $Address->id_country = 0;
                }
                $Address->city = $customerData->MailingCity;
                $Address->address1 = $customerData->MailingStreet;
                $Address->alias = $customerData->MailingStreet;
                try{
                    $AddressIdExist =  $Address->id;
                    if(isset($AddressIdExist) && !empty($AddressIdExist)){
                        // $customer->id = $IdExist;
                        $customer->update();
                    }else{                  
                        $Address->save();
                    }
                    // elseif(isset($customerData->id) && !empty($customerData->id)){
                        // $Address->id = $customerData->id;
                        // $Address->update();
                    // }
                    $mappingId = Db::getInstance()->executeS(
                        'SELECT id,salesforce_account_id FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`
                    WHERE `presta_customer_id` = "' . $customer->id . '"'
                    );
                    $customerAddressMapping = array(
                        'presta_address_id' => $Address->id,
                        'salesforce_contact_id' => $sfAddressId,
                        'cust_mapping_id' => $mappingId[0]['id'],
                        'map_error' => '',
                        'date_upd' => date('Y-m-d H:i:s'),
                    );
        
                    $res = $WkSalesForceCustomerAddressMapping->insertCustomerAddressData($customerAddressMapping);

                    $response['Address_id'] = $Address->id;
                    $response['sfAddressId'] = $sfAddressId;
                    $response['Error'] = '';
                
                }catch(Exception $e){
                    $response['Category_id'] = null;
                    $response['Error'] = $e;
                }
            }
            $GLOBALS['IS_SF_CALL'] = False;
            return json_encode($response);
        }
    }
    /**
     * Create Customer by Person Account data
     */
    public function wkCreateCustomer($customerData, $id_shop){
        $GLOBALS['IS_SF_CALL'] = True;
        
        $objCustomerMapping = new WkSalesForceCustomerMapping();
    
        $sfId = $customerData->Id;
        try{          
            $query =  'SELECT * FROM `'. _DB_PREFIX_ . 'wk_salesforce_customer_mapping` WHERE `salesforce_account_id` = ' .'"'. $sfId .'"';
            $MappingTableData = DB::getInstance()->executeS($query);
            if(isset($MappingTableData) && !empty($MappingTableData)){
                        
                if(!empty($MappingTableData[0]['salesforce_account_id'])){
                    $IdExist = $MappingTableData[0]['presta_customer_id'];
                } 
            }

        }catch(Exception $e){

        }
          
        if(isset($customerData->PersonEmail) && !empty($customerData->PersonEmail)){
            if(isset($IdExist) && !empty($IdExist)){
                $customer=new Customer($IdExist);
            }else{
                $customer=new Customer();
            }
           
            $customer->email=$customerData->PersonEmail;
            $customer->lastname=$customerData->LastName;
            $customer->firstname=$customerData->FirstName;
            $customer->passwd='admin123';
            $customer->id_shop=$id_shop;
            $customer->id_lang = 1;
            $field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP'));
            if (isset($field_map) && !empty($field_map)) {
                foreach ($field_map as  $map) {
                    $pf_field_name = $map->ps_field;
                    $sf_field_name = $map->sf_field;
                    if (isset($customerData->$sf_field_name) && !empty($customerData->$sf_field_name)){
                        $customer->$pf_field_name = $customerData->$sf_field_name;
                    }
                }
            }
            try{
              
                if(isset($IdExist) && !empty($IdExist)){
                    $customer->id = $IdExist;
                    $customer->update();
                }elseif(isset($customerData->id) && !empty($customerData->id)){
                    $customer->id = $customerData->id;
                    $customer->update();
                }else{
                    $customer->save();
                     // $customer->add();
                }

                $customerMapping = array(
                    'presta_customer_id' => $customer->id,
                    'salesforce_account_id' => $sfId,
                    'map_error' => '',
                    'date_upd' => date('Y-m-d H:i:s'),
                );
             
                $res =  $objCustomerMapping->insertAccountData($customerMapping);
                $response['Customer_id'] = $customer->id;
                $response['sfId'] = $sfId;
                $response['Error'] = '';
               
            }catch(Exception $e){
                $response['Category_id'] = null;
                $response['Error'] = $e;
            }
            try{
                $BillingStateData = Db::getInstance()->getRow(
                    'SELECT `id_state`,`name`, `iso_code` FROM `' . _DB_PREFIX_ . 'state`
                WHERE `name` = "' .$customerData->BillingState . '"'
                );
            }catch(Exception $e){
                echo'Specific Mangement Wkcustomer Line:312 ';print_r($e);
            }
            try{
                $BillingCountryData = Db::getInstance()->getRow(
                    'SELECT `id_country`,`name` FROM `' . _DB_PREFIX_ . 'country_lang`
                WHERE `id_lang` = 1 AND `name` = "' .$customerData->BillingCountry . '"'
                );
            }catch(Exception $e){
                echo'Specific Mangement Wkcustomer Line:312 ';print_r($e);
            }
            $WkSalesForceCustomerAddressMapping = new WkSalesForceCustomerAddressMapping();
       
            if(isset($customerData->FirstName) && !empty($customerData->FirstName) && isset($customerData->LastName) && !empty($customerData->LastName) && isset($BillingCountryData) && !empty($BillingCountryData)){
                
                try{          
                    $query =  'SELECT * FROM `'. _DB_PREFIX_ . 'wk_salesforce_customer_address_mapping` WHERE `salesforce_contact_id` = ' .'"'. $sfId .'"';
                    $MappingAddressTableData = DB::getInstance()->executeS($query);
                    if(isset($MappingAddressTableData) && !empty($MappingAddressTableData)){
                                
                        if(!empty($MappingAddressTableData[0]['presta_address_id'])){
                            $addressIdExist = $MappingAddressTableData[0]['presta_address_id'];
                        } 
                    }
        
                }catch(Exception $e){
        
                }
                // echo'addressIdExist = ';print_r($addressIdExist);die;
                if(isset($addressIdExist) && !empty($addressIdExist)){
                    $Address=new Address($addressIdExist);
                }else{
                    $Address=new Address();
                }
                
                $Address->id_customer = $customer->id;
                $Address->firstname = $customerData->FirstName;
                $Address->lastname = $customerData->LastName;
            
                if(isset($customerData->phone) ){
                    $Address->phone_mobile = $customerData->phone;
                }else{
                    // $Address->phone_mobile = ;
                }
                $Address->postcode = $customerData->BillingPostalCode;
                if(isset($BillingStateData) && !empty($BillingStateData)){
                    $Address->id_state = $BillingStateData['id_state'];
                }else{
                    $Address->id_state = 0;
                }
                if(isset($BillingCountryData) && !empty($BillingCountryData)){
                    $Address->id_country = $BillingCountryData['id_country'];
                }else{
                    $Address->id_country = 0;
                }
                $Address->city = $customerData->BillingCity;
                $Address->address1 = $customerData->BillingStreet;
                $Address->alias = $customerData->BillingStreet;
                try{
                    $AddressIdExist =  $Address->id;
                    if(isset($AddressIdExist) && !empty($AddressIdExist)){
                        // $customer->id = $IdExist;
                        $customer->update();
                    }else{                  
                        $Address->save();
                    }
                    // elseif(isset($customerData->id) && !empty($customerData->id)){
                        // $Address->id = $customerData->id;
                        // $Address->update();
                    // }
                    $mappingId = Db::getInstance()->executeS(
                        'SELECT id,salesforce_account_id FROM `' . _DB_PREFIX_ . 'wk_salesforce_customer_mapping`
                    WHERE `presta_customer_id` = "' . $customer->id . '"'
                    );
                    $customerAddressMapping = array(
                        'presta_address_id' => $Address->id,
                        'salesforce_contact_id' => $sfId,
                        'cust_mapping_id' => $mappingId[0]['id'],
                        'map_error' => '',
                        'date_upd' => date('Y-m-d H:i:s'),
                    );
        
                    $res = $WkSalesForceCustomerAddressMapping->insertCustomerAddressData($customerAddressMapping);

                    $response['Address_id'] = $Address->id;
                    $response['sfId'] = $sfId;
                    $response['Error'] = '';
                
                }catch(Exception $e){
                    $response['Category_id'] = null;
                    $response['Error'] = $e;
                }
            }
            
            $GLOBALS['IS_SF_CALL'] = False;
            return json_encode($response);
            
        }
       
        // $customerMapping = array(
        //     'presta_customer_id' => $returnData['myconnectordata']['prestaCustId'],
        //     'salesforce_account_id' => $returnData['myconnectordata']['sfCustId'],
        //     'map_error' => '',
        //     'date_upd' => date('Y-m-d H:i:s'),
        // );
        
        // $res =  $objCustomerMapping->insertAccountData($customerMapping);
    }
    /**
     * wkCreateProduct
     */
  
    public function wkCreateProduct($productData){
      
        $objProductsMapping = new WkSalesForceProductsMapping(); 
      
        $GLOBALS['IS_SF_CALL'] = True;
     
        $productTriggerData = json_decode($productData['productData']);
        $productConfig = json_decode($productData['productConfig']);

        if(isset($productData['wooCategoryList']) && !empty($productData['wooCategoryList'])){
            $productCategoryData = json_decode($productData['wooCategoryList']);
        }
        if(isset($productData['Product_Categories']) && !empty($productData['Product_Categories'])){
            $productCategory = json_decode($productData['Product_Categories']);
        }
        if(isset($productData['productCategoryImages']) && !empty($productData['productCategoryImages'])){
            $productCategoryImages = json_decode($productData['productCategoryImages']);
        }
        if(isset($productData['productMapPricebook']) && !empty($productData['productMapPricebook'])){
            $productMapPricebook = json_decode(($productData['productMapPricebook']));
        }
        if(isset($productConfig->webkul_ess_ps__Prestashop_Store_Id__c) && !empty($productConfig->webkul_ess_ps__Prestashop_Store_Id__c)){
            $idshop = $productConfig->webkul_ess_ps__Prestashop_Store_Id__c;
        }else{
            $idshop = 1;
        }
   
        $proSfId = $productTriggerData->Id;
        if(isset($productMapPricebook) && !empty($productMapPricebook)){
            $price = $productMapPricebook->$proSfId->UnitPrice;
        }else{
            $price = 0;
        }
        Shop::setContext(Shop::CONTEXT_SHOP,$idshop);
        $relatedCategoryIds = array();
       

        if(isset($productCategory) && !empty($productCategory)){

            foreach($productCategory as $key=>$value){
                if((string)$proSfId == (string)$value->webkul_ess_ps__Product__c){
                    $relatedCategoryIds[] = $value->webkul_ess_ps__Category__c;
                }
            }
            if(isset($productCategoryImages) && !empty($productCategoryImages)){
                $categoryData['categoryImageData']  = json_encode($productCategoryImages);
            }
            if(isset($productData['Product_Categories']) && !empty($productData['Product_Categories'])){
                $Product_Categories_map  = json_decode($productData['Product_Categories']);
            }               
            $categoryData['categoryConfig'] = json_encode($productConfig);
         
            foreach($productCategoryData as $key=>$value){
                if(in_array($value->Id, $relatedCategoryIds)){
                    $categoryData['categoryAllData'] = json_encode($value);
                    $categoryResponse[] = self::wkCreateCategory($categoryData);
                }
            }
            
        }
        // echo'prin = ';print_r($relatedCategoryIds);die;
        try{
            $query =  'SELECT * FROM `'. _DB_PREFIX_ . 'wk_salesforce_products_mapping` WHERE `salesforce_product_id` = ' .'"'. $productTriggerData->Id .'"' . ' AND `id_shop` = ' . (int) $idshop;
            $productMap = DB::getInstance()->executeS($query);
          
            if(isset($productMap) && !empty($productMap)){
                        
                if(!empty($productMap[0]['salesforce_product_id'])){
                    $productIdExist = $productMap[0]['presta_product_id'];
                }
                if(isset($productTriggerData->webkul_ess_ps__Prestashop_Product2_ID__c) && empty($productTriggerData->webkul_ess_ps__Prestashop_Product2_ID__c)){
                    $productIdExist = $productTriggerData->webkul_ess_ps__Prestashop_Product2_ID__c;
                }   
            }

        }catch(Exception $e){

        }
       
        // Create new product in prestashop
        if(isset($productIdExist) && !empty($productIdExist)){
            $product = new Product((int)$productIdExist, null, null, $idshop);
        }elseif(isset($productTriggerData->webkul_ess_ps__Prestashop_Product2_ID__c) && !empty($productTriggerData->webkul_ess_ps__Prestashop_Product2_ID__c)){
            $product = new Product((int)$productTriggerData->webkul_ess_ps__Prestashop_Product2_ID__c, null, null, $idshop);
        }else{
            $product = new Product(); 
            $product->id_shop_default = $idshop;
        }
        // echo'product = ';print_r($product);die;
        $product->name = $productTriggerData->Name;
        $product->description =$productTriggerData->Description;
        $product->active = 1;
        $product->state = 1;
        $product->minimal_quantity = 1;
        $product->available_for_order = 1;
        $product->text_fields = '';
        $product->upc = $productTriggerData->webkul_ess_ps__UPC__c;
        $product->reference = $productTriggerData->webkul_ess_ps__Reference__c;
        $product->weight = $productTriggerData->webkul_ess_ps__Product_weight__c;
        $product->height = $productTriggerData->webkul_ess_ps__Product_Height__c;
        $product->width = $productTriggerData->webkul_ess_ps__Product_Width__c;
        $product->depth = $productTriggerData->Product_Length__c;
        $product->price = $price;
        $product->link_rewrite = $productTriggerData->Name;            
        $product->id_supplier = $productTriggerData->webkul_ess_ps__WK_Supplier__c;
        $product->ean13 = $productTriggerData->webkul_ess_ps__Ean13__c;
        $product->ecotax = $productTriggerData->WK_SF_Prestashop_EcoTax__c;
        $product->quantity = $productTriggerData->webkul_ess_ps__WK_Product_Quantity__c;
        $root = Category::getRootCategory();
        $product->id_category_default = $root->id;
        $field_map = json_decode(Configuration::get('WK_SALESFORCE_PRODUCT_FIELD_MAP'));
        if (isset($field_map) && !empty($field_map)) {
            foreach ($field_map as  $map) {
                $pf_field_name = $map->ps_field;
                $sf_field_name = $map->sf_field;
                if (isset($productTriggerData->$sf_field_name) && !empty($productTriggerData->$sf_field_name)){
                    $product->$pf_field_name = $productTriggerData->$sf_field_name;
                }
            }
        }
      
        try{
            if (isset($productIdExist) && $productIdExist != null) {
               
                $product->id =$productIdExist;
                StockAvailable::updateQuantity((int)$product->id, 0, $product->quantity, $idshop);
              
                $res =  $product->update();
            } else {
                $res =  $product->save();

                StockAvailable::setQuantity((int)$product->id, 0, $product->quantity, $idshop);
            }
        }catch(Exception $e){
            $response['id_product'] = null;
            $response['Error'] = $e;
            $GLOBALS['IS_SF_CALL'] = False;
            return json_encode($response);
        }
        // print_r($response);die;
        if(isset($categoryResponse) && !empty($categoryResponse)){
            foreach($categoryResponse as $jsonValue){
                $json_decode = json_decode($jsonValue);
                $catAll[] =$json_decode->Category_id;
            }
        }
        if(isset($catAll) && !empty($catAll)){
            $product->addToCategories($catAll);
        }
        if($product->id){
            $productMappingData = array(
                'presta_product_id' => $product->id,
                'salesforce_product_id' => $proSfId,
                'id_shop' => $idshop,
                'map_error' => '',
                'date_upd' => date('Y-m-d H:i:s'),
            );
            $objProductsMapping->insertProductData($productMappingData);
            $response['id_product'] = (string)$product->id;
            $response['proSfId'] = $proSfId;
            if(isset($categoryResponse) && !empty($categoryResponse)){
                $response['productCategory'] = json_encode((object)$categoryResponse);
            }
            //Add Product Images

            if(isset($productData['productImageData']) && !empty($productData['productImageData'])){
                $imageProductData = json_decode(($productData['productImageData']));
                $id_product = $product->id;
                foreach($imageProductData as $key=>$value){
                    $i=1;
                    // echo'value = ';print_r($value);die;
                    foreach($value as $imgUrl){
                        $url=$imgUrl;
                        $image = new Image();
                        $image->id_product = $id_product;
                        $image->position =$id_product+ $i;
                        $image->cover = false; //true
                        if($i==1){
                            $image->cover = true;
                        }
                        if (($image->validateFields(false, true)) === true &&
                        ($image->validateFieldsLang(false, true)) === true && $image->add())
                        {
                
                            if (self::copyImg($id_product, $image->id, $url, 'products', false))
                            {
                               
                            }else{
                                // echo "fallido";
                                $image->delete();
                            }
                        }
                        $i++;
                    }                       
                }
            }
        }
        $GLOBALS['IS_SF_CALL'] = False;
        return json_encode($response);
    }
    
    /**
     *  public function wkCreateCustomerbyOrderData
     */
    public function wkCreateCustomerbyOrderData($customerData,$mapping_data){
        $objCustomerMapping = new WkSalesForceCustomerMapping();
        $sfId = $customerData->Id;
        if($customerData->webkul_ess_ps__Prestashop_Shop_Id__c){
            $sfShopId = $customerData->webkul_ess_ps__Prestashop_Shop_Id__c;
         
        }else{
            $configId = $customerData->webkul_ess_ps__eShopSync_Prestashop_Store__c;
           
            $sfShopId = $mapping_data->$configId->webkul_ess_ps__Prestashop_Store_Id__c;
           
        }
       
        try{          
            $query =  'SELECT * FROM `'. _DB_PREFIX_ . 'wk_salesforce_customer_mapping` WHERE `salesforce_account_id` = ' .'"'. $sfId .'"';
            $MappingTableData = DB::getInstance()->executeS($query);
            if(isset($MappingTableData) && !empty($MappingTableData)){
                        
                if(!empty($MappingTableData[0]['salesforce_account_id'])){
                    $IdExist = $MappingTableData[0]['presta_customer_id'];
                } 
            }

        }catch(Exception $e){

        }
        if(isset($customerData->IsPersonAccount) && $customerData->IsPersonAccount){
            if(isset($customerData->PersonEmail) && !empty($customerData->PersonEmail)){
                $customer=new Customer();
                $customer->email=$customerData->PersonEmail;
                $customer->lastname=$customerData->LastName;
                $customer->firstname=$customerData->FirstName;
                $customer->passwd='admin123';
                $customer->id_lang = 1;
                $field_map = json_decode(Configuration::get('WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP'));
                if (isset($field_map) && !empty($field_map)) {
                    foreach ($field_map as  $map) {
                        $pf_field_name = $map->ps_field;
                        $sf_field_name = $map->sf_field;
                        if (isset($customerData->$sf_field_name) && !empty($customerData->$sf_field_name)){
                            $customer->$pf_field_name = $customerData->$sf_field_name;
                        }
                    }
                }
                try{
                  
                    if(isset($IdExist) && !empty($IdExist)){
                        $customer->id = $IdExist;
                        $customer->update();
                    }elseif(isset($customerData->id) && !empty($customerData->id)){
                        $customer->id = $customerData->id;
                        $customer->update();
                    }else{
                        $customer->save();
                         // $customer->add();
                    }

                    $customerMapping = array(
                        'presta_customer_id' => $customer->id,
                        'salesforce_account_id' => $sfId,
                        'map_error' => '',
                        'date_upd' => date('Y-m-d H:i:s'),
                    );
                 
                    $res =  $objCustomerMapping->insertAccountData($customerMapping);

                    $response['Customer_id'] = $customer->id;
                    $response['sfCustomerId'] = $sfId;
                    $response['Error'] = '';
                    // echo'customer = ';print_r($customer);die;
                }catch(Exception $e){
                    $response['Category_id'] = null;
                    $response['Error'] = $e;
                }
               
            }
            
        }else{
            echo'business Account ';die;
        }
        $GLOBALS['IS_SF_CALL'] = False;
        return json_encode($response);
    }
    /**
     * Create order Programatically
     * 
     */

    public function wkCreateOrder2($orderData){
        $GLOBALS['IS_SF_CALL'] = True;
        $objOrderMapping = new WkSalesForceOrdersMapping();
        if(isset($orderData['orderData']) && !empty($orderData['orderData']) && isset($orderData['orderAccData']) && !empty($orderData['orderAccData']) && isset($orderData['orderItems']) && !empty($orderData['orderItems']) && isset($orderData['OrderProductList']) && !empty($orderData['OrderProductList']) && isset($orderData['mapPrestaConfig']) && !empty($orderData['mapPrestaConfig']) && isset($orderData['productMapPricebook']) && !empty($orderData['productMapPricebook']) ){
           
            $orderTriggerData = json_decode($orderData['orderData']);
            $productMapPricebook = json_decode($orderData['productMapPricebook']);
            $orderAccData = json_decode($orderData['orderAccData']);
            $orderItems = json_decode($orderData['orderItems']);
            $OrderProductList = json_decode($orderData['OrderProductList']);
            $mapPrestaConfig = json_decode($orderData['mapPrestaConfig']);
            if(isset($orderData['categoriesIdsList']) && !empty($orderData['categoriesIdsList']) && isset($orderData['wooCategoryList']) && !empty($orderData['wooCategoryList']) ){
                $categoriesIdsList = json_decode($orderData['categoriesIdsList']);
                $wooCategoryList = json_decode($orderData['wooCategoryList']);
            }
           
            if(isset($orderData['orderContactData']) && !empty($orderData['orderContactData'])){
                $accContactData = json_decode($orderData['orderContactData']);
            }
            // echo'productMapPricebook = ';print_r($productMapPricebook);
            // echo'orderAccData = ';print_r($orderAccData);
            // echo'categoriesIdsList = ';print_r($categoriesIdsList);
            // echo'wooCategoryList = ';print_r($wooCategoryList);
            // echo'mapPrestaConfig = ';print_r($mapPrestaConfig);//sizeof($orderItems)
            // echo'orderTriggerData = ';print_r($orderTriggerData);die;
            // echo'orderItems = ';print_r($orderItems);
        
            if(isset($orderTriggerData->webkul_ess_ps__eShopSync_Prestashop_Store__c)){
                $config_id =$orderTriggerData->webkul_ess_ps__eShopSync_Prestashop_Store__c;
            }else{
                $response['Error'] = 'Config Id can not be null';
                $GLOBALS['IS_SF_CALL'] = False;
                return json_encode($response);
            }
            if(isset($mapPrestaConfig->$config_id->webkul_ess_ps__Prestashop_Store_Id__c)){
                $setShopId = $mapPrestaConfig->$config_id->webkul_ess_ps__Prestashop_Store_Id__c;
            }else{
                $setShopId = 1;
            }
           
            /**
             * Create customer
             */
           

            if(isset($accContactData) && !empty($accContactData)){
                $customerJsonData= array();
                $customerJsonData['accountjson'] = json_encode($orderAccData);
                $customerJsonData['contactjson'] = json_encode($accContactData[0]);
                $customerJsonData['configjson'] = json_encode($mapPrestaConfig);
                $createCustomerResponse = self::wkCreateCustomerByBusinessAccount($customerJsonData);
                $customerResponseDecoded = json_decode($createCustomerResponse);
            }else{
                if($config_id == $orderAccData[0]->webkul_ess_ps__eShopSync_Prestashop_Store__c && isset($orderAccData[0]->webkul_ess_ps__eShopSync_Prestashop_Store__c)){
                    if(isset($orderAccData[0]->IsPersonAccount) && $orderAccData[0]->IsPersonAccount){
                        $createCustomerResponse = self::wkCreateCustomer($orderAccData[0],$setShopId);
                        $customerResponseDecoded = json_decode($createCustomerResponse);
                    }
                }else{
                    $response['Error'] = 'Account Config Id can not be null';
                    // return json_encode($response);    
                }
            }
            
          
            /**
             * Create Product
            */

            $jsonDecodeProductData = json_decode($orderData['OrderProductList']);
            $createProductResponseCollection = array();
            // $createProductResponseCollection = new stdClass;

            $orderProductData['wooCategoryList']=$orderData['wooCategoryList'];
            $orderProductData['productConfig']=json_encode($mapPrestaConfig->$config_id);
            $orderProductData['productMapPricebook']=$orderData['productMapPricebook'];
            $orderProductData['Product_Categories']=$orderData['categoriesIdsList'];
            $orderProductData['productCategoryImages']=$orderData['categoryImageMap']; 
            $orderProductData['productImageData']=$orderData['ProductImageMap'];
            
            foreach($jsonDecodeProductData as $key=>$value){

                if(isset($value->webkul_ess_ps__eShopSync_Prestashop_Store__c) && $value->webkul_ess_ps__eShopSync_Prestashop_Store__c != $config_id){
                    $response['Error'] = 'Product Config value should be same';
                }
                $orderProductData['productData']=json_encode($value);
                // $orderProductData['productMapPricebook']=$orderData['productMapPricebook'];
              
                $productResponse = self::wkCreateProduct($orderProductData);
              
                $createProductResponseCollection[] = $productResponse;
               
            }

            $query =  'SELECT * FROM `'. _DB_PREFIX_ . 'wk_salesforce_orders_mapping` WHERE `salesforce_order_id` = ' .'"'. $orderTriggerData->Id .'"';
            $orderExistdata = DB::getInstance()->executeS($query);
            if(isset($orderExistdata) && !empty($orderExistdata)){
                        
                if(!empty($orderExistdata[0]['presta_order_id'])){
                    $orderIdExist = $orderExistdata[0]['presta_order_id'];
                } 
            }
            // echo'orderIdExist ';print_r($orderIdExist);die;
            if(isset($orderIdExist) && !empty($orderIdExist)){
                $order_object = new Order($orderIdExist);
            }else if(isset($orderTriggerData->webkul_ess_ps__Prestashop_Order_ID__c) && !empty($orderTriggerData->webkul_ess_ps__Prestashop_Order_ID__c)){
                $order_object = new Order($orderTriggerData->webkul_ess_ps__Prestashop_Order_ID__c);

            }else{
                $order_object = new Order();
            }
          

            if(isset($order_object->id_cart) && !empty($order_object->id_cart)){
                $cart=new Cart($order_object->id_cart);
            }else{
                $cart=new Cart();
            }
            // $cart=new Cart(9);
            $cart->id_currency=1;
            $cart->id_lang=1;
            $cart->id_shop=$setShopId;
            $cart->id_customer= $customerResponseDecoded->Customer_id;
            $cart->conversion_rate=1;
           
            if(isset($order_object->id_cart) && !empty($order_object->id_cart)){

            }else{
                $cart->add();
            }       
        
            foreach($createProductResponseCollection as $productJson){
                $eachProductData = json_decode($productJson);
                $singleproductData = new Product((int)$eachProductData->id_product, null, null, $setShopId);
                          
                foreach($orderItems as $orderItemsKey=>$orderItemsValue){
                   
                    if($orderItemsValue->Product2Id == $eachProductData->proSfId){
                        
                        $cart->deleteProduct($eachProductData->id_product);
                        $check =  $cart->updateQty($orderItemsValue->Quantity, $eachProductData->id_product);
                        if(!$check){
                            $cart->delete();
                            $response['Error'] = 'Product Quantity should be equal or grater then the Order Product quantity';
                            return  $response;
                        }
                        try{
                            $cart->update();
                        }catch(Exception $e){
                            $response['OrderError'] = $e;
                        }
                       
                    }
                }
            }
            Shop::setContext(Shop::CONTEXT_SHOP,$setShopId);
            $context=Context::getContext();
            $currency_object = new CurrencyCore();
            $default_currency_object = $currency_object->getDefaultCurrency();
            $id_currency = $default_currency_object->id;
           
            $bank_wire_status = Configuration::get('PS_OS_BANKWIRE');
            $accepted_payment_status = Configuration::get('PS_OS_PAYMENT');
            $order_status = null;
            $custom_address_id = $this->context->cookie->custom_address_id;
        
            $order_object->id_address_delivery = (int)$customerResponseDecoded->Address_id;
            $order_object->id_address_invoice = (int)$customerResponseDecoded->Address_id;
            $order_object->id_cart = $cart->id;
            $carrier = null;         
           
            $order_object->id_carrier = 0;
            $id_carrier = 0;
            
            $order_object->id_currency = $id_currency;
            $order_object->id_customer = (int)$customerResponseDecoded->Customer_id;
            $CarrierObject = new CarrierCore();
            $CarrierObject->delay[1] = "2-4";
            $CarrierObject->active = 1;
            $CarrierObject->name = "Custom Order Function";
            $CarrierObject->add();
            $id_carrier = $CarrierObject->id;
            $order_object->id_carrier = $id_carrier;
            $order_object->payment = "Payment";
            $order_object->module = "dashboard";
            

          
            $products = $cart->getProducts();
           
            $order_object->product_list = $cart->getProducts();
                $order_object->valid = 1;
            $order_object->total_products = (float)$cart->getOrderTotal(false, Cart::ONLY_PRODUCTS, $order_object->product_list, $id_carrier);
            $order_object->total_products_wt = (float)$cart->getOrderTotal(true, Cart::ONLY_PRODUCTS, $order_object->product_list, $id_carrier);
            $order_object->total_discounts_tax_excl = (float)abs($cart->getOrderTotal(false, Cart::ONLY_DISCOUNTS, $order_object->product_list, $id_carrier));
            $order_object->total_discounts_tax_incl = (float)abs($cart->getOrderTotal(true, Cart::ONLY_DISCOUNTS, $order_object->product_list, $id_carrier));
            $order_object->total_discounts = $order_object->total_discounts_tax_incl;
            $order_object->total_shipping_tax_excl = (float)$cart->getPackageShippingCost((int)$id_carrier, false, null, $order_object->product_list);
            $order_object->total_shipping_tax_incl = (float)$cart->getPackageShippingCost((int)$id_carrier, true, null, $order_object->product_list);
            $order_object->total_shipping = $order_object->total_shipping_tax_incl;
        
            $order_object->id_customer = (int)$cart->id_customer;

          
            $order_object->id_address_invoice = $customerResponseDecoded->Address_id;
            $order_object->id_address_delivery = $customerResponseDecoded->Address_id;
            $order_object->id_currency = $id_currency;
            
            $order_object->id_lang = (int)$cart->id_lang;
            $order_object->id_cart = (int)$cart->id;
            $order_object->reference = Order::generateReference();

            
            $order_object->id_shop = (int)$setShopId;
            $order_object->id_shop_group = (int)$this->context->shop->id_shop_group;
           
            $order_object->secure_key = $this->context->customer->secure_key;
            
            $order_object->payment = 'Bank Wire'; 
            $order_object->current_state = (int)$bank_wire_status; 
            $order_status = (int)$bank_wire_status;
           
            $order_object->total_wrapping_tax_excl = (float)abs($cart->getOrderTotal(false, Cart::ONLY_WRAPPING, $order_object->product_list, $id_carrier));
            $order_object->total_wrapping_tax_incl = (float)abs($cart->getOrderTotal(true, Cart::ONLY_WRAPPING, $order_object->product_list, $id_carrier));
            $order_object->total_wrapping = $order_object->total_wrapping_tax_incl;
            $order_object->conversion_rate = 1;
            $order_object->total_paid_tax_excl = (float)Tools::ps_round((float)$cart->getOrderTotal(false, Cart::BOTH, $order_object->product_list, $id_carrier), _PS_PRICE_COMPUTE_PRECISION_);
            $order_object->total_paid_tax_incl = (float)Tools::ps_round((float)$cart->getOrderTotal(true, Cart::BOTH, $order_object->product_list, $id_carrier), _PS_PRICE_COMPUTE_PRECISION_);
            $order_object->total_paid = $order_object->total_paid_tax_incl;
            $order_object->total_paid_real =$order_object->total_paid_tax_incl;
            $order_object->round_mode = Configuration::get('PS_PRICE_ROUND_MODE');
            $order_object->round_type = Configuration::get('PS_ROUND_TYPE');
            $order_date = new \DateTime();
            $order_date = $order_date->format('Y-m-d H:i:s');
            $order_object->invoice_date = $order_date;
            $order_object->delivery_date = $order_date;

            $psStatusId = $objOrderMapping->getOrderStatusMapBySfStatus(
                $orderTriggerData->Status
            );
            if($psStatusId != null){
                $order_object->current_state = $psStatusId;
            }else{
                $order_object->current_state = 3;
            }

            //Order Field Mapping
            $field_map = json_decode(Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP'));
            if (isset($field_map) && !empty($field_map) && is_array($field_map)) {
                foreach ($field_map as  $map) {
                    $sf_field_name = $map->sf_field;
                    $pf_field_name = $map->ps_field;
                    if (isset($orderTriggerData->$sf_field_name) && !empty($orderTriggerData->$sf_field_name)){
                        $order_object->$pf_field_name = $orderTriggerData->$sf_field_name;
                    }                   
                }
            }
            try{
                $result = $order_object->save();
            }catch(Exception $e){
                $response['OrderError'] = $e;
            }
            $order_list[] = $order_object;
            //$this->dev($order->product_list);
            // Insert new Order detail list using cart for the current order
            $order_detail = new OrderDetail(null, null, $context);
            $order_detail->createList($order_object, $cart, $order_status, $order_object->product_list, 0, true);
            $order_detail_list[] = $order_detail;
            // Adding an entry in order_carrier table
            if (!is_null($carrier)) {
                $order_carrier = new OrderCarrier();
                $order_carrier->id_order = (int)$order_object->id;
                $order_carrier->id_carrier = (int)$id_carrier;
                $order_carrier->weight = (float)$order_object->getTotalWeight();
                $order_carrier->shipping_cost_tax_excl = (float)$order_object->total_shipping_tax_excl;
                $order_carrier->shipping_cost_tax_incl = (float)$order_object->total_shipping_tax_incl;
                $order_carrier->add();
            }
            $_GET['id_order'] = (int)$order_object->id; 
           
        }
        $orderMappingData = array(
            'presta_order_id' => $order_object->id,
            'salesforce_order_id' => $orderTriggerData->Id,
            'map_error' => '',
            'date_upd' => date('Y-m-d H:i:s')
        );
        if ($orderMappingData) {
            $objOrderMapping->insertOrderData($orderMappingData);
        }
        $response['order_id'] = $order_object->id;
        $response['sfOrderId'] = $orderTriggerData->Id;
        $response['sfOrderProductResponse'] = json_encode((object)$createProductResponseCollection);
        $response['sfOrderCustomerResponse'] = $createCustomerResponse;
        $GLOBALS['IS_SF_CALL'] = false;
     
        print_r(json_encode($response));
            die;
    }
   /* public function wkCreateOrder($orderData){
        $GLOBALS['IS_SF_CALL'] = True;
        if(isset($orderData['orderData']) && !empty($orderData['orderData']) && isset($orderData['orderAccData']) && !empty($orderData['orderAccData']) && isset($orderData['orderItems']) && !empty($orderData['orderItems']) && isset($orderData['OrderProductList']) && !empty($orderData['OrderProductList']) && isset($orderData['mapPrestaConfig']) && !empty($orderData['mapPrestaConfig']) && isset($orderData['productMapPricebook']) && !empty($orderData['productMapPricebook']) ){
           
            $orderTriggerData = json_decode($orderData['orderData']);
            $productMapPricebook = json_decode($orderData['productMapPricebook']);
            $orderAccData = json_decode($orderData['orderAccData']);
            $orderItems = json_decode($orderData['orderItems']);
            $OrderProductList = json_decode($orderData['OrderProductList']);
            $mapPrestaConfig = json_decode($orderData['mapPrestaConfig']);
            if(isset($orderData['categoriesIdsList']) && !empty($orderData['categoriesIdsList']) && isset($orderData['wooCategoryList']) && !empty($orderData['wooCategoryList']) ){
                $categoriesIdsList = json_decode($orderData['categoriesIdsList']);
                $wooCategoryList = json_decode($orderData['wooCategoryList']);
            }
           
            if(isset($orderData['orderContactData']) && !empty($orderData['orderContactData'])){
                $accContactData = json_decode($orderData['orderContactData']);
            }
            // echo'productMapPricebook = ';print_r($productMapPricebook);
            // echo'orderAccData = ';print_r($orderAccData);
            // echo'categoriesIdsList = ';print_r($categoriesIdsList);
            // echo'wooCategoryList = ';print_r($wooCategoryList);
            // echo'mapPrestaConfig = ';print_r($mapPrestaConfig);//sizeof($orderItems)
            // echo'orderTriggerData = ';print_r($orderTriggerData);die;
            // echo'orderItems = ';print_r($orderItems);
        
            if(isset($orderTriggerData->webkul_ess_ps__eShopSync_Prestashop_Store__c)){
                $config_id =$orderTriggerData->webkul_ess_ps__eShopSync_Prestashop_Store__c;
            }else{
                $response['Error'] = 'Config Id can not be null';
                $GLOBALS['IS_SF_CALL'] = False;
                return json_encode($response);
            }
            if(isset($mapPrestaConfig->$config_id->webkul_ess_ps__Prestashop_Store_Id__c)){
                $setShopId = $mapPrestaConfig->$config_id->webkul_ess_ps__Prestashop_Store_Id__c;
            }else{
                $setShopId = 1;
            }
           
           //Create customer

            if(isset($accContactData) && !empty($accContactData)){
                $customerJsonData= array();
                $customerJsonData['accountjson'] = json_encode($orderAccData);
                $customerJsonData['contactjson'] = json_encode($accContactData[0]);
                $customerJsonData['configjson'] = json_encode($mapPrestaConfig);
                $createCustomerResponse = self::wkCreateCustomerByBusinessAccount($customerJsonData);
                $customerResponseDecoded = json_decode($createCustomerResponse);
            }else{
                if($config_id == $orderAccData[0]->webkul_ess_ps__eShopSync_Prestashop_Store__c && isset($orderAccData[0]->webkul_ess_ps__eShopSync_Prestashop_Store__c)){
                    if(isset($orderAccData[0]->IsPersonAccount) && $orderAccData[0]->IsPersonAccount){
                        $createCustomerResponse = self::wkCreateCustomer($orderAccData[0],$setShopId);
                        $customerResponseDecoded = json_decode($createCustomerResponse);
                    }
                }else{
                    $response['Error'] = 'Account Config Id can not be null';
                    // return json_encode($response);    
                }
            }
            
          
             //Create Product

            $jsonDecodeProductData = json_decode($orderData['OrderProductList']);
            $createProductResponseCollection = array();
            // $createProductResponseCollection = new stdClass;

            $orderProductData['wooCategoryList']=$orderData['wooCategoryList'];
            $orderProductData['productConfig']=json_encode($mapPrestaConfig->$config_id);
            $orderProductData['productMapPricebook']=$orderData['productMapPricebook'];
            $orderProductData['Product_Categories']=$orderData['categoriesIdsList'];
            $orderProductData['productCategoryImages']=$orderData['categoryImageMap']; 
            $orderProductData['productImageData']=$orderData['ProductImageMap'];
            
            foreach($jsonDecodeProductData as $key=>$value){

                if(isset($value->webkul_ess_ps__eShopSync_Prestashop_Store__c) && $value->webkul_ess_ps__eShopSync_Prestashop_Store__c != $config_id){
                    $response['Error'] = 'Product Config value should be same';
                }
                $orderProductData['productData']=json_encode($value);
                // $orderProductData['productMapPricebook']=$orderData['productMapPricebook'];
              
                $productResponse = self::wkCreateProduct($orderProductData);
              
                $createProductResponseCollection[] = $productResponse;
               
            }
            if(isset($orderTriggerData->webkul_ess_ps__Prestashop_Order_ID__c) && !empty($orderTriggerData->webkul_ess_ps__Prestashop_Order_ID__c)){
                $order = new Order($orderTriggerData->webkul_ess_ps__Prestashop_Order_ID__c);
                
            }else{
                $order = new Order();
            }
          

            if(isset($order->id_cart) && !empty($order->id_cart)){
                $cart=new Cart($order->id_cart);
                // $cart=new Cart();
            }else{
                $cart=new Cart();
            }
            $cart->id_currency=1;
            $cart->id_lang=1;
            $cart->id_shop=$setShopId;
            $cart->id_customer= $customerResponseDecoded->Customer_id;
            $cart->conversion_rate=1;
           
            if(isset($order->id_cart) && !empty($order->id_cart)){

            }else{
                $cart->add();
            }       
        
            foreach($createProductResponseCollection as $productJson){
                $eachProductData = json_decode($productJson);
                $singleproductData = new Product((int)$eachProductData->id_product, null, null, $setShopId);
                          
                foreach($orderItems as $orderItemsKey=>$orderItemsValue){
                   
                    if($orderItemsValue->Product2Id == $eachProductData->proSfId){
                        
                        $cart->deleteProduct($eachProductData->id_product);
                        $check =  $cart->updateQty($orderItemsValue->Quantity, $eachProductData->id_product);
                        if(!$check){
                            $cart->delete();
                            $response['Error'] = 'Product Quantity should be equal or grater then the Order Product quantity';
                            return  $response;
                        }
                        try{
                            $cart->update();
                        }catch(Exception $e){
                            $response['OrderError'] = $e;
                        }
                       
                    }
                }
            }
            // echo'response = ';print_r($response);
            //   echo'cart = ';print_r($cart);die;
            $context=Context::getContext();
            if (Configuration::get('PS_TAX_ADDRESS_TYPE') == 'id_address_delivery') {
                $address = new Address((int)$customerResponseDecoded->Address_id);
                $context->country = new Country((int)$address->id_country, (int)$context->cart->id_lang);
                if (!$context->country->active) {
                    $response['OrderError'] ='The delivery address country is not active.';
                    // throw new PrestaShopException('The delivery address country is not active.');
                }
            }
           
            $carrier = null;
            if (!$context->cart->isVirtualCart() && isset($package['id_carrier'])) {
                $carrier = new Carrier((int)$package['id_carrier'], (int)$context->cart->id_lang);
                $order->id_carrier = (int)$carrier->id;
                $id_carrier = (int)$carrier->id;
            } else {
                $order->id_carrier = 1;
                $id_carrier = 1;
            }
          
            $order->id_customer = (int)$customerResponseDecoded->Customer_id;
            $order->id_address_invoice = (int)$customerResponseDecoded->Address_id;
            $order->id_address_delivery = (int)$customerResponseDecoded->Address_id;
            $order->id_currency = 1;
            $order->id_lang = 1;
            $order->id_cart = $cart->id;
            $order->reference = $reference;
            $order->id_shop = (int)$setShopId;
            
            // $order->id_shop_group = (int)$context->shop->id_shop_group;
    
           
            $order->secure_key = ($secure_key ? pSQL($secure_key) : pSQL($context->customer->secure_key));
            $order->payment = 'Bank transfer';
            $order->module = 'ps_wirepayment';
            $order->recyclable = $context->cart->recyclable;
            $order->gift = (int)$context->cart->gift;
            $order->gift_message = $context->cart->gift_message;
            $order->mobile_theme = $context->cart->mobile_theme;
            $order->conversion_rate = 1;
            $order->current_state = 6;
        
    
            $order->total_shipping_tax_excl = (float)$context->cart->getPackageShippingCost((int)$id_carrier, false, null, $order->product_list);
            $order->total_shipping_tax_incl = (float)$context->cart->getPackageShippingCost((int)$id_carrier, true, null, $order->product_list);
            $order->total_shipping = $order->total_shipping_tax_incl;
    
            if (!is_null($carrier) && Validate::isLoadedObject($carrier)) {
                $order->carrier_tax_rate = $carrier->getTaxesRate(new Address((int)$context->cart->{Configuration::get('PS_TAX_ADDRESS_TYPE')}));
            }
            $cart_total_paid =$orderTriggerData->TotalAmount;
            $amount_paid= $orderTriggerData->TotalAmount;
            $order->total_paid = $orderTriggerData->TotalAmount;
            $order->total_products_wt = $orderTriggerData->TotalAmount;
            $order->total_paid_real = $orderTriggerData->TotalAmount;
            $order->total_products =sizeof($orderItems);
            $order->invoice_date = '0000-00-00 00:00:00';
            $order->delivery_date = '0000-00-00 00:00:00';
            $objOrderMapping = new WkSalesForceOrdersMapping();
            $psStatusId = $objOrderMapping->getOrderStatusMapBySfStatus(
                $orderTriggerData->Status
            );
            if($psStatusId != null){
                $order->current_state = $psStatusId;
            }else{
                $order->current_state = 3;
            }

            //Order Field Mapping
            $field_map = json_decode(Configuration::get('WK_SALESFORCE_ORDER_FIELD_MAP'));
            if (isset($field_map) && !empty($field_map) && is_array($field_map)) {
                foreach ($field_map as  $map) {
                    $sf_field_name = $map->sf_field;
                    $pf_field_name = $map->ps_field;
                    if (isset($orderTriggerData->$sf_field_name) && !empty($orderTriggerData->$sf_field_name)){
                        $order->$pf_field_name = $orderTriggerData->$sf_field_name;
                    }                   
                }
            }
            try{
                $result = $order->save();
            }catch(Exception $e){
                $response['OrderError'] = $e;
            }
          
           
            if (!$result) {
                PrestaShopLogger::addLog('PaymentModule::validateOrder - Order cannot be created', 3, null, 'Cart', (int)$id_cart, true);
                throw new PrestaShopException('Can\'t save Order');
            }
    
           
            $order_list[] = $order;
    
            $logmsg = ' PaymentModule::validateOrder - OrderDetail is about to be added ' . (int)$id_cart;
            WkSalesForceREST::createLog('Debug', $logmsg);

            // Insert new Order detail list using cart for the current order
            $order_detail = new OrderDetail(null, null, $context);
            $order_detail->createList($order, $context->cart, $id_order_state, $order->product_list, 0, true, $package_list[$id_address][$id_package]['id_warehouse']);
            $order_detail_list[] = $order_detail;
        
            // Adding an entry in order_carrier table
            if (!is_null($carrier)) {
                $order_carrier = new OrderCarrier();
                $order_carrier->id_order = (int)$order->id;
                $order_carrier->id_carrier = (int)$id_carrier;
                $order_carrier->weight = (float)$order->getTotalWeight();
                $order_carrier->shipping_cost_tax_excl = (float)$order->total_shipping_tax_excl;
                $order_carrier->shipping_cost_tax_incl = (float)$order->total_shipping_tax_incl;
                $order_carrier->add();
            }
            $orderMappingData = array(
                'presta_order_id' => $order->id,
                'salesforce_order_id' => $orderTriggerData->Id,
                'map_error' => '',
                'date_upd' => date('Y-m-d H:i:s')
            );
            if ($orderMappingData) {
                $objOrderMapping->insertOrderData($orderMappingData);
            }
            $response['order_id'] = $order->id;
            $response['sfOrderId'] = $orderTriggerData->Id;
            $response['sfOrderProductResponse'] = json_encode((object)$createProductResponseCollection);
            $response['sfOrderCustomerResponse'] = $createCustomerResponse;
           
        }
        $GLOBALS['IS_SF_CALL'] = false;
        print_r(json_encode($response));
            die;

        
    }*/
    /**
     * wkCreateCategory function is to create category at prestashop end
     */
    public function wkCreateCategory($categoryData){
       
        $categoryTriggerData = json_decode($categoryData['categoryAllData']);
        $categoryImages =json_decode($categoryData['categoryImageData']);      
        $categoryconfig =json_decode($categoryData['categoryConfig']);
        if(isset($categoryconfig->webkul_ess_ps__Prestashop_Store_Id__c) && !empty($categoryconfig->webkul_ess_ps__Prestashop_Store_Id__c)){
            $idshop = $categoryconfig->webkul_ess_ps__Prestashop_Store_Id__c;
        }else{
            $idshop = 1;
        }
         try{
            $query =  'SELECT * FROM `'. _DB_PREFIX_ . 'wk_salesforce_categories_mapping` WHERE `salesforce_cat_id` = ' .'"'. $categoryTriggerData->Id .'"';
            $categoryMap = DB::getInstance()->executeS($query);
            if(isset($categoryMap) && !empty($categoryMap)){
                        
                if(!empty($categoryMap[0]['salesforce_cat_id'])){
                    $catIdExist = $categoryMap[0]['presta_cat_id'];
                }
                if(isset($categoryTriggerData->webkul_ess_ps__Category_ID__c) && empty($categoryTriggerData->webkul_ess_ps__Category_ID__c)){
                    $catIdExist = $categoryTriggerData->webkul_ess_ps__Category_ID__c;
                }   
            }

        }catch(Exception $e){

        }

      
        $GLOBALS['IS_SF_CALL'] = True;
        $context=Context::getContext();
        $objCategoriesMapping = new WkSalesForceCategoriesMapping();
        //simple we create blank object as of now
        $object = new Category();

        //we assign various fields value
        $object->name = array((int)Configuration::get('PS_LANG_DEFAULT') => $categoryTriggerData->Name);
        //Assign parent category
         $object->active = 1;
        $object->id_parent = 2;
        $object->link_rewrite = array((int)Configuration::get('PS_LANG_DEFAULT') => $categoryTriggerData->Name);
        $object->description = $categoryTriggerData->webkul_ess_ps__Category_Description__c;
        $object->id_shop_default = $categoryconfig->webkul_ess_ps__Prestashop_Store_Id__c;

        try{
            if(isset($catIdExist) && !empty($catIdExist)){
                $object->id = $catIdExist;
                $object->update();
            }else{
                $object->save();
            }
        }catch(Exception $e){
            $response['Category_id'] = null;
            $response['Error'] = $e;
        }
       
       
        // echo'condition ';pritn_r((isset($object->id) && !empty($object->id)));die;
        if(isset($object->id) && !empty($object->id)){
            $response['Category_id'] = $object->id;
            $response['sfCatId'] = $categoryTriggerData->Id;
            $response['Error'] = '';
            if(!empty($categoryImages) && isset($categoryImages)){
                $jsondecodeImageData = $categoryImages;
                $categoryImageId = $object->id;
                foreach($jsondecodeImageData as $key => $values){
                    $value = $values[0];
                    if($key==$categoryTriggerData->Id && isset($value) && !empty($value)){
                        $extension  = 'jpg';
                        $res = file_put_contents(dirname(__DIR__, 3).'/img/c/'.$categoryImageId.".".$extension, file_get_contents($value));

                        file_put_contents(dirname(__DIR__, 3).'/img/c/'.$categoryImageId."-category_default.".$extension, file_get_contents($value));
                        file_put_contents(dirname(__DIR__, 3).'/img/c/'.$categoryImageId."-small_default.".$extension, file_get_contents($value));                
                    }
                }
            }
            
            $categoryBulkData = array(
                'presta_cat_id' => $object->id,
                'salesforce_cat_id' => $categoryTriggerData->Id,
                'id_shop' =>  $categoryconfig->webkul_ess_ps__Prestashop_Store_Id__c,
                'map_error' => '',
                'date_upd' => $dateTime,
            );
            $objCategoriesMapping->addCategoryDataMapping($categoryBulkData);
        }
        $GLOBALS['IS_SF_CALL'] = False;
        return json_encode($response);
    }
    /***
     * 
     * Upload Image function
     */
    public function copyImgs($id_entity, $id_image = null, $url, $entity = 'products')
    {
        $tmpfile = tempnam(_PS_TMP_IMG_DIR_, 'ps_import');
        $watermark_types = explode(',', Configuration::get('WATERMARK_TYPES'));

        switch ($entity)
        {
            default:
            case 'products':
                $image_obj = new Image($id_image);
                $path = $image_obj->getPathForCreation();
            break;
            case 'categories':
                $path = _PS_CAT_IMG_DIR_.(int)$id_entity;
            break;
        }
        $url = str_replace(' ' , '%20', trim($url));
        // Evaluate the memory required to resize the image: if it's too much, you can't resize it.
        if (!ImageManager::checkImageMemoryLimit($url))
            return false;
        // 'file_exists' doesn't work on distant file, and getimagesize make the import slower.
        // Just hide the warning, the traitment will be the same.
        if (@copy($url, $tmpfile))
        {
            ImageManager::resize($tmpfile, $path.'.jpg');
            $images_types = ImageType::getImagesTypes($entity);
            foreach ($images_types as $image_type) 
            { 
                ImageManager::resize($tmpfile, $path.'-'.stripslashes($image_type['name']).'.jpg', $image_type['width'], $image_type['height']); 

                if (in_array($image_type['id_image_type'], $watermark_types)) 
                    Hook::exec('actionWatermark', array('id_image' => $id_image, 'id_product' => $id_entity)); 
            }

        }
        else
        {
            unlink($tmpfile);
            return false;
        }
        unlink($tmpfile);
        return true;
    }
    /**
     * This must be return a string with specific values as WebserviceRequest expects.
     *
     * @return string
     */
    public function getContent()
    {
        // echo '<pre> == ';var_dump($this->output);die;
        // dump($this->output);
        // die;
        header('Content-Type: application/json');
        echo $this->output;
        die;
        // return $this->objOutput->getObjectRender()->overrideContent($this->output);
    }
    public function getXMLFields($head = false)
    {
        // die('ddff');
        $putresource = fopen('php://input', 'r');
        $inputXML = '';
        while ($putData = fread($putresource, 1024)) {
            $inputXML .= $putData;
        }
        fclose($putresource);
        $headers = $this->getAllHeaders();
        //echo '<pre> headers- ';print_r($headers);echo '</pre>';//die;
        if (!isset($headers['Content-Type'])) {
            return null;
        }
        // echo '<pre> ggtt- ';print_r($headers);echo '</pre>';//die;
        if (('application/json;charset=UTF-8' == $headers['Content-Type']) || ('application/json' == $_SERVER['CONTENT_TYPE'])) {
            // If input type is json
            $array = Tools::jsonDecode($inputXML, true);
            //echo '<pre>  =array= ';print_r($array);echo '</pre>';die;
            // echo '<pre>  =cc= ';print_r(count($array));echo '</pre>';die;
            if (count($array) == 0) {
                return null;
            } else {
                return $array;
            }
            //
            if (isset($array['json']) && $array['json'] && isset($array[$head])) {
                return ($head ? $array[$head] : $array);
            } else {
                return WebserviceRequest::getInstance()->setError(500, 'Invalid json.', 127);
            }
        } else {
            // echo '<pre> ii- ';print_r($inputXML);echo '</pre>';die;
            // If input type is xml
            if (isset($inputXML) && strncmp($inputXML, 'xml=', 4) == 0) {
                $inputXML = Tools::substr($inputXML, 4);
            }
        }

        try {
            $xml = new SimpleXMLElement($inputXML);
        } catch (Exception $error) {

        }

        $xmlEntities = $xml->children();
        // Convert multi-dimention xml into an array
        $array = Tools::jsonDecode(Tools::jsonEncode($xmlEntities), true);
        return ($head ? $array[$head] : $array);
    }

    /**
     * Get request headers
     *
     * @return header array
     */
    public function getAllHeaders()
    {
        $retarr = array();
        $headers = array();

        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
        } else {
            $headers = array_merge($_ENV, $_SERVER);
            print_r($headers);
            foreach (array_keys($headers) as $key) {
                //we need this header
                if (strpos(Tools::strtolower($key), 'content-type') !== false) {
                    echo '=====';
                    continue;
                }
                if (Tools::strtoupper(Tools::substr($key, 0, 5)) != 'HTTP_') {
                    unset($headers[$key]);
                }
            }
        }
        // Normalize this array to Cased-Like-This structure.
        foreach ($headers as $key => $value) {
            $key = preg_replace('/^HTTP_/i', '', $key);
            $key = str_replace(' ', '-', ucwords(Tools::strtolower(str_replace(array('-', '_'), ' ', $key))));
            $retarr[$key] = $value;
        }
        ksort($retarr);
        return $retarr;
    }
}
