<?php
/**

 * NOTICE OF LICENSE

 *

 * This file is licenced under the Software License Agreement.

 * With the purchase or the installation of the software in your application

 * you accept the licence agreement.

 *

 * You must not modify, adapt or create derivative works of this source code

 *

 *  @author    OpenCartCity

 *  @copyright 2018-2023 OpenCartCity Software PVT. LTD.

 *  @license   LICENSE.txt  https://www.opencartcity.com/privacy

 */

if (!defined('_PS_VERSION_')) {
 exit;
}

class ZohoCrm
{
    public function __construct()
    {
        $this->context = Context::getContext();
    }

    public function updateAccessToken()
    {
        if (isset($this->context->cookie->zohocrm_access_token) && $this->context->cookie->zohocrm_access_token && isset($this->context->cookie->zohocrm_access_token_time) && $this->context->cookie->zohocrm_access_token_time && (time() - $this->context->cookie->zohocrm_access_token_time <= (30*60))) {
            $result = array();

            $result['access_token'] = $this->context->cookie->zohocrm_access_token;

            return $result;
        } else {
            $curl = curl_init();

            curl_setopt_array($curl, array(
              CURLOPT_URL => "https://accounts.zoho" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/oauth/v2/token?refresh_token=" . Configuration::get('OPCZOHOCRM_REFRESH_TOKEN') . "&client_id=" . Configuration::get('OPCZOHOCRM_CLIENT_ID') . "&client_secret=" . Configuration::get('OPCZOHOCRM_CLIENT_SECRET') . "&grant_type=refresh_token",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_SSL_VERIFYHOST => false,
              CURLOPT_SSL_VERIFYPEER => false,
            ));

            $result = json_decode(curl_exec($curl), 1);

            $err = curl_error($curl);

            curl_close($curl);

            if (isset($result['access_token']) && $result['access_token']) {
                $this->context->cookie->zohocrm_access_token = $result['access_token'];

                $this->context->cookie->zohocrm_access_token_time = time();
            }

            if (!$err) {
                return $result;
            }
        }

        return false;
    }

    public function executeCurl($url = '', $method = '', $data = array(), $params = '')
    {
        if ($url && $method) {
            $result = $this->updateAccessToken();

            if (isset($result['access_token']) && $result['access_token']) {
                $url = $url . $params;

                $curl = curl_init();

                if ($data) {
                    $post_data = json_encode(array('data' => array($data)));

                    curl_setopt_array($curl, array(
                      CURLOPT_URL => $url,
                      CURLOPT_RETURNTRANSFER => true,
                      CURLOPT_CUSTOMREQUEST => $method,
                      CURLOPT_SSL_VERIFYHOST => false,
                      CURLOPT_SSL_VERIFYPEER => false,
                      CURLOPT_POSTFIELDS =>  $post_data,
                      CURLOPT_HTTPHEADER => array(
                        "Authorization: Zoho-oauthtoken ". $result['access_token'],
                      ),
                    ));
                } else {
                    curl_setopt_array($curl, array(
                      CURLOPT_URL => $url,
                      CURLOPT_RETURNTRANSFER => true,
                      CURLOPT_CUSTOMREQUEST => $method,
                      CURLOPT_SSL_VERIFYHOST => false,
                      CURLOPT_SSL_VERIFYPEER => false,
                      CURLOPT_HTTPHEADER => array(
                        "Authorization: Zoho-oauthtoken ". $result['access_token'],
                      ),
                    ));
                }

                $response = json_decode(curl_exec($curl), 1);

                $err = curl_error($curl);

                curl_close($curl);

                if (!$err) {
                    return $response;
                } else {
                    return false;
                }
            }
        }

        return false;
    }

    public function getCustomersToSync($data = array())
    {
        $sql = "SELECT c.id_customer, gl.name as salutation, c.firstname, c.lastname, c.email, c.company, a.phone, a.phone_mobile, a.address1, a.address2, a.city, a.postcode, cl.name as country, s.name as state, c.active, a.dni, c.birthday FROM " . _DB_PREFIX_ . "customer c LEFT JOIN " . _DB_PREFIX_ . "gender_lang gl ON (c.id_gender = gl.id_gender AND gl.id_lang = " . (int)$this->context->language->id . ") LEFT JOIN " . _DB_PREFIX_ . "address a ON (c.id_customer = a.id_customer) LEFT JOIN " . _DB_PREFIX_ . "country_lang cl ON (cl.id_country = a.id_country AND cl.id_lang = " . (int)$this->context->language->id . ") LEFT JOIN " . _DB_PREFIX_ . "state s ON (s.id_state = a.id_state) WHERE 1";

        if (isset($data['id_customer']) && $data['id_customer']) {
            $sql .= " AND c.id_customer = " . (int)$data['id_customer'];
        } elseif ($data) {
            $ids = implode(', ', array_map('intval', $data));

            $sql .= " AND c.id_customer IN (SELECT prs_id_customer FROM `" . _DB_PREFIX_ . "zohocrm_customer` WHERE id_zohocrm_customer IN ($ids))";
        } else {
            if (isset($this->context->cookie->max_id_customer) && $this->context->cookie->max_id_customer) {
                $sql .= " AND c.id_customer > " . (int)$this->context->cookie->max_id_customer;
            }

            $sql .= " AND c.id_customer NOT IN (SELECT prs_id_customer FROM " . _DB_PREFIX_ . "zohocrm_customer)";
        }

        $sql .= " GROUP BY c.id_customer ORDER BY c.id_customer ASC LIMIT 0,20";

        $query = Db::getInstance()->ExecuteS($sql);

        return $query;
    }

    public function syncCustomerToZohoCrm($customers = array())
    {
        $count = 0;

        try {
            if ($customers) {
                foreach ($customers as $customer) {
                    $this->context->cookie->max_id_customer = $customer['id_customer'];

                    $data = array(
                        'Contact_Name' => $customer['firstname'] . ' ' . $customer['lastname'],
                        'Account_Name' => $customer['firstname'] . ' ' . $customer['lastname'],
                        'Email' => $customer['email'],
                        'First_Name' => $customer['firstname'],
                        'Home_Phone' => $customer['telephone'],
                        'Last_Name' => $customer['lastname'],
                        'Mailing_Street' => $customer['address1'],
                        'Mailing_City' => $customer['city'],
                        'Mailing_State' => $customer['state'],
                        'Mailing_Country' => $customer['country'],
                        'Mailing_Zip' => $customer['postcode'],
                        'Mobile' => $customer['phone_mobile'],
                        'Codicefiscale' => $customer['dni'],
                        'Phone' => $customer['phone'],
                        'Lead_Source' => 'Iscritto da corsi on line',
                    );

                    if (isset($customer['birthday']) && $customer['birthday'] === '0000-00-00') {
                        //data non valida
                    } else {
                       
                        $data['Date_of_Birth'] = $customer['birthday'];
                    }

                    

                    $custom_fields = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "wk_registration_custom_field_values WHERE cust_id = " . $customer['id_customer']);

                    if ($custom_fields) {
                        foreach ($custom_fields as $custom_field) {
                            if ($custom_field['field_id'] == 2) {
                                $data['CITTA2'] = $custom_field['field_value'];
                            } elseif ($custom_field['field_id'] == 4) {
                                //$data['CONSENSO_MARKETING_C'] = $custom_field['field_value'];

                                if ($custom_field['field_value'] == 'NEGO IL CONSENSO') {
                                    $data['CONSENSO_MARKETING_C'] = (bool)false;
                                } else {
                                    $data['CONSENSO_MARKETING_C'] = (bool)true;
                                }
                            }
                        }
                    }

                    $zohocrm_customer = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_customer WHERE prs_id_customer = " . (int)$customer['id_customer']);

                    if (isset($zohocrm_customer[0]['zohocrm_id_customer']) && $zohocrm_customer[0]['zohocrm_id_customer']) {
                        $data['id'] = $zohocrm_customer[0]['zohocrm_id_customer'];
                    }

                    $response = $this->executeCurl("https://www.zohoapis" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/crm/v2/Contacts/upsert", "POST", $data);

                    if (isset($response['data'][0]['details']['id']) && $response['data'][0]['details']['id']) {
                        $this->saveSyncCustomer($customer['id_customer'], $response['data'][0]['details']['id']);

                        $count++;
                    } else {
                        if (isset($response['code']) && isset($response['message'])) {
                            Db::getInstance()->insert('log', array(
                                'severity' => 3,
                                'error_code' => pSQL($response['code']),
                                'message' => pSQL($response['message']),
                                'object_type' => 'Zoho Crm Customer',
                                'object_id' => (int)$customer['id_customer'],
                                'date_add' => date('Y-m-d H:i:s'),
                                'date_upd' => date('Y-m-d H:i:s'),
                            ));
                        }
                    }
                }
            }
        } catch (\Exception $e) {
        }

        return $count;
    }

    public function deleteCustomerFromZohoCrm($customers = array())
    {
        $count = 0;

        try {
            if ($customers) {
                foreach ($customers as $customer) {
                    $zohocrm_customer = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_customer WHERE id_zohocrm_customer = " . (int)$customer);

                    if (isset($zohocrm_customer[0]['zohocrm_id_customer']) && $zohocrm_customer[0]['zohocrm_id_customer']) {
                        $response = $this->executeCurl("https://www.zohoapis" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/crm/v2/contacts?ids=" . $zohocrm_customer[0]['zohocrm_id_customer'], "DELETE");

                        if (isset($response['data'][0]['status']) && $response['data'][0]['status'] == 'success') {
                            Db::getInstance()->delete('zohocrm_customer', 'id_zohocrm_customer = ' . (int)$customer);

                            $count++;
                        } else {
                            if (isset($response['code']) && isset($response['message'])) {
                                Db::getInstance()->insert('log', array(
                                    'severity' => 3,
                                    'error_code' => pSQL($response['code']),
                                    'message' => pSQL($response['message']),
                                    'object_type' => 'Zoho Crm Customer',
                                    'object_id' => (int)$customer,
                                    'date_add' => date('Y-m-d H:i:s'),
                                    'date_upd' => date('Y-m-d H:i:s'),
                                ));
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
        }

        return $count;
    }

    public function importCustomerFromZohoCrm()
    {
        $count = 0;

        try {
            $page = 1;

            while (1) {
                $allCustomers = $this->executeCurl("https://www.zohoapis" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/crm/v2/contacts", "GET", array(), "?per_page=20&page=" . $page);

                if (isset($allCustomers['data']) && $allCustomers['data']) {
                    foreach ($allCustomers['data'] as $oneCustomer) {
                        if (isset($oneCustomer['id']) && $oneCustomer['id'] && isset($oneCustomer['Email']) && $oneCustomer['Email']) {
                            if (!Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_customer WHERE zohocrm_id_customer = '" . pSQL($oneCustomer['id']) . "'")) {
                                $customer_details = Db::getInstance()->ExecuteS("SELECT id_customer FROM " . _DB_PREFIX_ . "customer WHERE email = '" . pSQL($oneCustomer['Email']) . "'");

                                if ($customer_details) {
                                    $this->saveSyncCustomer($customer_details[0]['id_customer'], $oneCustomer['id']);

                                    $count++;
                                } else {
                                    $data = array(
                                        'id_default_group' => Configuration::get('PS_CUSTOMER_GROUP'),
                                        'firstname' => $oneCustomer['First_Name'],
                                        'lastname' => $oneCustomer['Last_Name'],
                                        'email' => $oneCustomer['Email'],
                                        'passwd' => Tools::encrypt($oneCustomer['First_Name'] . '' . $oneCustomer['Last_Name'], _COOKIE_KEY_),
                                        'active' => 1,
                                    );

                                    $id_customer = $this->addCustomer($data);

                                    if ($id_customer) {
                                        $this->saveSyncCustomer($id_customer, $oneCustomer['id']);

                                        $count++;
                                    }
                                }
                            }
                        }
                    }
                }

                if (isset($allCustomers['info']['more_records']) && !$allCustomers['info']['more_records']) {
                    break;
                } else {
                    $page++;
                }
            }
        } catch (\Exception $e) {
        }

        return $count;
    }

    public function saveSyncCustomer($prs_id_customer = 0, $zohocrm_id_customer = 0)
    {
        if ($zohocrm_id_customer) {
            Db::getInstance()->delete('zohocrm_customer', 'prs_id_customer = ' . (int)$prs_id_customer);

            Db::getInstance()->insert('zohocrm_customer', array(
              'prs_id_customer'    => (int)$prs_id_customer,
              'zohocrm_id_customer'  => pSQL($zohocrm_id_customer),
            ));
        }
    }

    public function addCustomer($data)
    {
        $id_customer = 0;

        Db::getInstance()->insert('customer', array(
          'id_default_group' => (int)$data['id_default_group'],
          'firstname' => pSQL($data['firstname']),
          'lastname' => pSQL($data['lastname']),
          'email' => pSQL($data['email']),
          'passwd' => pSQL($data['passwd']),
          'active' => (int)$data['active'],
        ));

        $id_customer = (int)Db::getInstance()->Insert_ID();

        return $id_customer;
    }

    public function getProductsToSync($data = array())
    {
        $sql = "SELECT p.id_product, p.reference, p.price, sa.quantity, p.upc, p.ean13, pl.name, pl.description, p.active, p.date_add FROM " . _DB_PREFIX_ . "product p LEFT JOIN " . _DB_PREFIX_ . "product_lang pl ON (p.id_product = pl.id_product) LEFT JOIN " . _DB_PREFIX_ . "stock_available sa ON (p.id_product = sa.id_product) WHERE pl.id_lang = '" . (int)$this->context->language->id . "'";

        if (isset($data['id_product']) && $data['id_product']) {
            $sql .= " AND p.id_product = " . (int)$data['id_product'];
        } elseif ($data) {
            $ids = implode(', ', array_map('intval', $data));

            $sql .= " AND p.id_product IN (SELECT prs_id_product FROM " . _DB_PREFIX_ . "zohocrm_product WHERE id_zohocrm_product IN ($ids))";
        } else {
            if (isset($this->context->cookie->max_id_product) && $this->context->cookie->max_id_product) {
                $sql .= " AND p.id_product > " . (int)$this->context->cookie->max_id_product;
            }

            $sql .= " AND p.id_product NOT IN (SELECT prs_id_product FROM " . _DB_PREFIX_ . "zohocrm_product)";
        }

        $sql .= " GROUP BY p.id_product ORDER BY p.id_product ASC LIMIT 0,20";

        $query = Db::getInstance()->ExecuteS($sql);

        return $query;
    }

    public function syncProductsToZohoCrm($products = array())
    {
        $count = 0;

        try {
            if ($products) {
                foreach ($products as $product) {
                    $this->context->cookie->max_id_product = $product['id_product'];

                    if ($product['name']) {
                        $data = array(
                            "Description" => Tools::substr(strip_tags(html_entity_decode($product['description'])), 0, 6000),
                            "Product_Active" => true,
                            "Product_Code" => $product['reference'],
                            "Product_Name" => $product['name'],
                            "Qty_in_Stock" => $product['quantity'],
                            "Unit_Price" => $product['price'],
                        );

                        $zohocrm_product = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_product WHERE prs_id_product = " . (int)$product['id_product']);

                        if (isset($zohocrm_product[0]['zohocrm_id_product']) && $zohocrm_product[0]['zohocrm_id_product']) {
                            $data['id'] = $zohocrm_product[0]['zohocrm_id_product'];
                        }

                        $response = $this->executeCurl("https://www.zohoapis" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/crm/v2/Products/upsert", "POST", $data);

                        if (isset($response['data'][0]['details']['id']) && $response['data'][0]['details']['id']) {
                            $this->saveSyncProduct($product['id_product'], $response['data'][0]['details']['id']);

                            $count++;
                        } else {
                            if (isset($response['code']) && isset($response['message'])) {
                                Db::getInstance()->insert('log', array(
                                    'severity' => 3,
                                    'error_code' => pSQL($response['code']),
                                    'message' => pSQL($response['message']),
                                    'object_type' => 'Zoho Crm Product',
                                    'object_id' => (int)$product['id_product'],
                                    'date_add' => date('Y-m-d H:i:s'),
                                    'date_upd' => date('Y-m-d H:i:s'),
                                ));
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
        }

        return $count;
    }

    public function deleteProductFromZohoCrm($products = array())
    {
        $count = 0;

        try {
            if ($products) {
                foreach ($products as $product) {
                    $zohocrm_product = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_product WHERE id_zohocrm_product = " . (int)$product);

                    if (isset($zohocrm_product[0]['zohocrm_id_product']) && $zohocrm_product[0]['zohocrm_id_product']) {
                        $response = $this->executeCurl("https://www.zohoapis" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/crm/v2/Products?ids=" . $zohocrm_product[0]['zohocrm_id_product'], "DELETE");

                        if (isset($response['data'][0]['status']) && $response['data'][0]['status'] == 'success') {
                            Db::getInstance()->delete('zohocrm_product', 'id_zohocrm_product = ' . (int)$product);

                            $count++;
                        } else {
                            if (isset($response['code']) && isset($response['message'])) {
                                Db::getInstance()->insert('log', array(
                                    'severity' => 3,
                                    'error_code' => pSQL($response['code']),
                                    'message' => pSQL($response['message']),
                                    'object_type' => 'Zoho Crm Product',
                                    'object_id' => (int)$product,
                                    'date_add' => date('Y-m-d H:i:s'),
                                    'date_upd' => date('Y-m-d H:i:s'),
                                ));
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
        }

        return $count;
    }

    public function importProductFromZohoCrm()
    {
        $count = 0;

        try {
            $page = 1;

            while (1) {
                $allProducts = $this->executeCurl("https://www.zohoapis" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/crm/v2/Products", "GET", array(), "?per_page=20&page=" . $page);

                if (isset($allProducts['data']) && $allProducts['data']) {
                    foreach ($allProducts['data'] as $oneProduct) {
                        if (isset($oneProduct['id']) && $oneProduct['id']) {
                            if (!Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_product WHERE zohocrm_id_product = '" . pSQL($oneProduct['id']) . "'")) {
                                $product_details = Db::getInstance()->ExecuteS("SELECT id_product FROM " . _DB_PREFIX_ . "product_lang WHERE id_lang = '" . (int)$this->context->language->id . "' AND name = '" . pSQL($oneProduct['Product_Name']) . "'");

                                if ($product_details) {
                                    $this->saveSyncProduct($product_details[0]['id_product'], $oneProduct['id']);

                                    $count++;
                                } else {
                                    $data = array(
                                        'quantity' => $oneProduct['Qty_in_Stock'],
                                        'price' => $oneProduct['Unit_Price'],
                                        'active' => $oneProduct['Product_Active'],
                                        'name' => $oneProduct['Product_Name'],
                                        'description' => $oneProduct['Description'],
                                        'upc' => $oneProduct['Product_Code'],
                                        'ean13' => $oneProduct['Product_Code'],
                                        'reference' => $oneProduct['Product_Code'],
                                    );

                                    $id_product = $this->addProduct($data);

                                    $this->saveSyncProduct($id_product, $oneProduct['id']);

                                    $count++;
                                }
                            }
                        }
                    }
                }

                if (isset($allProducts['info']['more_records']) && !$allProducts['info']['more_records']) {
                    break;
                } else {
                    $page++;
                }
            }
        } catch (\Exception $e) {
        }

        return $count;
    }

    public function saveSyncProduct($prs_id_product = 0, $zohocrm_id_product = 0)
    {
        if ($zohocrm_id_product) {
            Db::getInstance()->delete('zohocrm_product', 'prs_id_product = ' . (int)$prs_id_product);

            Db::getInstance()->insert('zohocrm_product', array(
              'prs_id_product'    => (int)$prs_id_product,
              'zohocrm_id_product'  => pSQL($zohocrm_id_product),
            ));
        }
    }

    public function addProduct($data)
    {
        $id_product = 0;

        Db::getInstance()->insert('product', array(
          'id_shop_default' => (int)$this->context->shop->id,
          'reference' => pSQL($data['reference']),
          'ean13' => pSQL($data['ean13']),
          'upc' => pSQL($data['upc']),
          'active' => (int)$data['active'],
          'indexed' => 1,
          'date_add' => date('Y-m-d H:i:s'),
          'date_upd' => date('Y-m-d H:i:s'),
        ));

        $id_product = (int)Db::getInstance()->Insert_ID();

        Db::getInstance()->insert('product_lang', array(
          'id_product' => (int)$id_product,
          'id_shop' => (int)$this->context->shop->id,
          'id_lang' => (int)$this->context->language->id,
          'description' => pSQL($data['description']),
          'description_short' => pSQL($data['description']),
          'name' => pSQL($data['name']),
        ));

        Db::getInstance()->insert('product_shop', array(
          'id_product' => (int)$id_product,
          'id_shop' => (int)$this->context->shop->id,
          'price' => (float)$data['price'],
          'active' => (int)$data['active'],
          'indexed' => 1,
          'date_add' => date('Y-m-d H:i:s'),
          'date_upd' => date('Y-m-d H:i:s'),
        ));

        Db::getInstance()->insert('stock_available', array(
          'id_product' => (int)$id_product,
          'id_shop' => (int)$this->context->shop->id,
          'quantity' => (int)$data['quantity'],
        ));

        return $id_product;
    }

    public function getOrdersToSync($data = array())
    {
        $sql = "SELECT o.module AS payment, o.id_order, o.id_customer, o.id_address_delivery, o.id_address_invoice, o.date_add, o.total_discounts, o.total_shipping, o.total_wrapping, c.name AS shipping_method, cu.email, cur.iso_code AS currency_code, osl.name AS order_status FROM `" . _DB_PREFIX_ . "orders` o LEFT JOIN " . _DB_PREFIX_ . "carrier c ON (o.id_carrier = c.id_carrier) LEFT JOIN " . _DB_PREFIX_ . "customer cu ON (o.id_customer = cu.id_customer) LEFT JOIN " . _DB_PREFIX_ . "currency cur ON (o.id_currency = cur.id_currency) LEFT JOIN " . _DB_PREFIX_ . "order_state_lang osl ON (o.current_state	 = osl.id_order_state) WHERE 1 AND osl.id_lang = " . (int)$this->context->language->id;

        if (isset($data['id_order']) && $data['id_order']) {
            $sql .= " AND o.id_order = " . (int)$data['id_order'];
        } elseif ($data) {
            $ids = implode(', ', array_map('intval', $data));

            $sql .= " AND o.id_order IN (SELECT prs_id_order FROM `" . _DB_PREFIX_ . "zohocrm_order` WHERE id_zohocrm_order IN ($ids))";
        } else {
            if (isset($this->context->cookie->max_id_order) && $this->context->cookie->max_id_order) {
                $sql .= " AND o.id_order > " . (int)$this->context->cookie->max_id_order;
            }

            $sql .= " AND o.id_order NOT IN (SELECT prs_id_order FROM " . _DB_PREFIX_ . "zohocrm_order)";
        }

        if (Configuration::get('OPCZOHOCRM_DATE')) {
            $sql .= " AND DATE(o.date_add) >= DATE('" . Configuration::get('OPCZOHOCRM_DATE') . "')";
        }

        if (Configuration::get('OPCZOHOCRM_ORDER_STATE')) {
            $sql .= " AND o.current_state IN (" . Configuration::get('OPCZOHOCRM_ORDER_STATE') . ")";
        }

        $sql .= " GROUP BY o.id_order ORDER BY o.id_order ASC LIMIT 0,20";

        $query = Db::getInstance()->ExecuteS($sql);

        return $query;
    }

    public function syncOrdersToZohoCrm($orders = array())
    {
        $count = 0;

        try {
            if ($orders) {
                foreach ($orders as $order) {
                    $this->context->cookie->max_id_order = $order['id_order'];

                    if (isset($order['id_customer'])) {
                        $zohocrm_id_customer = 0;

                        if ($order['id_customer']) {
                            $this->syncCustomerToZohoCrm($this->getCustomersToSync(array('id_customer' => $order['id_customer'])));

                            $zohocrm_customer = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_customer WHERE prs_id_customer = " . (int)$order['id_customer']);

                            if (isset($zohocrm_customer[0]['zohocrm_id_customer']) && $zohocrm_customer[0]['zohocrm_id_customer']) {
                                $zohocrm_id_customer = $zohocrm_customer[0]['zohocrm_id_customer'];
                            }
                        }

                        if (!$zohocrm_id_customer) {
                            $get_customer = $this->getCustomersToSync(array('id_customer' => $order['id_customer']));

                            $customer_by_email = $this->executeCurl("https://www.zohoapis" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/crm/v2/contacts", "GET", array(), "?contact_type=customer&email=" . $get_customer[0]['email']);

                            if (isset($customer_by_email['data'][0]['id']) && $customer_by_email['data'][0]['id']) {
                                $zohocrm_id_customer = $customer_by_email['data'][0]['id'];
                            } else {
                                $contact_data = array(
                                    "contact_name" => $get_customer[0]['firstname'] . ' ' . $get_customer[0]['lastname'],
                                    "company_name" => $get_customer[0]['company'],
                                    "first_name" => $get_customer[0]['firstname'],
                                    "last_name" => $get_customer[0]['lastname'],
                                    "email" => $get_customer[0]['email'],
                                    "phone" => $get_customer[0]['phone'],
                                    "contact_persons" => array(array(
                                        "salutation" => $get_customer[0]['salutation'],
                                        "first_name" => $get_customer[0]['firstname'],
                                        "last_name" => $get_customer[0]['lastname'],
                                        "phone" => $get_customer[0]['phone'],
                                        "mobile" => $get_customer[0]['phone_mobile'],
                                        "is_primary_contact" => true,
                                        "email" => $get_customer[0]['email'],
                                    )),
                                );

                                $response = $this->executeCurl("https://www.zohoapis" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/crm/v2/contacts", "POST", $contact_data);

                                if (isset($response['data'][0]['details']['id']) && $response['data'][0]['details']['id']) {
                                    $zohocrm_id_customer = $response['data'][0]['details']['id'];
                                }
                            }
                        }

                        if ($zohocrm_id_customer) {
                            $line_items = array();

                            $products = Db::getInstance()->ExecuteS("SELECT od.product_id, od.product_name, od.product_ean13, od.unit_price_tax_incl, od.product_quantity, od.total_price_tax_incl FROM `" . _DB_PREFIX_ . "order_detail` od WHERE id_order = " . (int)$order['id_order']);

                            if ($products) {
                                foreach ($products as $product) {
                                    $update_product = $this->getProductsToSync(array('id_product' => $product['product_id']));

                                    $update_product[0]['price'] = $product['unit_price_tax_incl'];

                                    $this->syncProductsToZohoCrm($update_product);

                                    $zohocrm_product = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_product WHERE prs_id_product = " . (int)$product['product_id']);

                                    if (isset($zohocrm_product[0]['zohocrm_id_product']) && $zohocrm_product[0]['zohocrm_id_product']) {
                                        $line_items[] = array(
                                            "product" => array(
                                              "id" => $zohocrm_product[0]['zohocrm_id_product'],
                                            ),
                                            "quantity" => (double)$product['product_quantity'],
                                            "product_description" => $product['product_ean13'],
                                            "Unit_Price" => $product['unit_price_tax_incl'],
                                        );
                                    }
                                }
                            }

                            if ($line_items) {
                                $data = array(
                                    "Subject" => 'Ordine : ' . $order['id_order'],
                                    "Carrier" => $order['shipping_method'],
                                    "Contact_Name" => $zohocrm_id_customer,
                                    "Customer_No" => $zohocrm_id_customer,
                                    "Product_Details" => $line_items,
                                    "Status" => $order['order_status'],
                                    "METODO_PAGAMENTO" => $order['payment'],
                                );

                                $custom_fields = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "wk_registration_custom_field_values WHERE cust_id = " . $order['id_customer']);

                                if ($custom_fields) {
                                    foreach ($custom_fields as $custom_field) {
                                        if ($custom_field['field_id'] == 7) {
                                            //$data['Fattura'] = $custom_field['field_value'];

                                            if ($custom_field['field_value'] == 'Non richiedo fattura') {
                                                $data['Fattura'] = (bool)false;
                                            } else {
                                                $data['Fattura'] = (bool)true;
                                            }

                                            break;
                                        }
                                    }
                                }



                                $custom_product = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "order_detail WHERE id_order = " . (int)$order['id_order']);

                                if ($custom_product) {
                                    foreach ($custom_product as $custom_field) {
                                       
                                          
                                                $data['PRODOTTO_ACQUISTATO_C'] .= $custom_field['product_name'] . " ";
                                        
                                    }
                                }

                               $email_order = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "customer WHERE id_customer = " . (int)$order['id_customer']);

                               if (isset($email_order[0]) && $email_order[0]) {
                                    $data['E_MAIL_C'] = $email_order[0]['email'];
                                }


                                


                                

                                if ($order['id_address_delivery']) {
                                    $sql = "SELECT a.firstname, a.lastname, a.phone, a.phone_mobile, a.address1, a.address2, a.city, a.postcode, cl.name as country, s.name as state FROM " . _DB_PREFIX_ . "address a LEFT JOIN " . _DB_PREFIX_ . "country_lang cl ON (cl.id_country = a.id_country AND cl.id_lang = " . (int)$this->context->language->id . ") LEFT JOIN " . _DB_PREFIX_ . "state s ON (s.id_state = a.id_state) WHERE a.id_address = " . (int)$order['id_address_delivery'];

                                    $query = Db::getInstance()->ExecuteS($sql);

                                    if (isset($query[0]) && $query[0]) {
                                        $data["Shipping_City"] = $query[0]['city'];
                                        $data["Shipping_Code"] = $query[0]['postcode'];
                                        $data["Shipping_Country"] = $query[0]['country'];
                                        $data["Shipping_State"] = $query[0]['state'];
                                        $data["Shipping_Street"] = $query[0]['address1'];
                                    }
                                }

                                if ($order['id_address_invoice']) {
                                    $sql = "SELECT a.phone, a.phone_mobile, a.address1, a.address2, a.city, a.postcode, cl.name as country, s.name as state FROM " . _DB_PREFIX_ . "address a LEFT JOIN " . _DB_PREFIX_ . "country_lang cl ON (cl.id_country = a.id_country AND cl.id_lang = " . (int)$this->context->language->id . ") LEFT JOIN " . _DB_PREFIX_ . "state s ON (s.id_state = a.id_state) WHERE a.id_address = " . (int)$order['id_address_invoice'];

                                    $query = Db::getInstance()->ExecuteS($sql);

                                    if (isset($query[0]) && $query[0]) {
                                        $data["Billing_City"] = $query[0]['city'];
                                        $data["Billing_Code"] = $query[0]['postcode'];
                                        $data["Billing_Country"] = $query[0]['country'];
                                        $data["Billing_State"] = $query[0]['state'];
                                        $data["Billing_Street"] = $query[0]['address1'];
                                    }
                                }


                               $discount_order = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "order_cart_rule WHERE id_order = " . (int)$order['id_order']);

                               if (isset($discount_order[0]) && $discount_order[0]) {
                                    $data['Codice_Sconto'] = $discount_order[0]['name'];
                                }
                                

                                if ($order['total_discounts'] > 0) {
                                    $data['Discount'] = $order['total_discounts'];
                                }

                                if ($order['total_shipping'] + $order['total_wrapping'] > 0) {
                                    $data['Adjustment'] = $order['total_shipping'] + $order['total_wrapping'];
                                }

                                if (Configuration::get('OPCZOHOCRM_MAPPING') == 'Sales_Orders') {
                                  $data['SO_Number'] = $order['id_order'];
                                } else {
                                  $data['Invoice_Number'] = $order['id_order'];
                                }

                                $zohocrm_order = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_order WHERE prs_id_order = " . (int)$order['id_order']);

                                if (isset($zohocrm_order[0]['zohocrm_id_order']) && $zohocrm_order[0]['zohocrm_id_order']) {
                                    $data['id'] = $zohocrm_order[0]['zohocrm_id_order'];
                                }

                                $response = $this->executeCurl("https://www.zohoapis" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/crm/v2/" . Configuration::get('OPCZOHOCRM_MAPPING') . "/upsert", "POST", $data, "?ignore_auto_number_generation=true");

                                if (isset($response['data'][0]['details']['id']) && $response['data'][0]['details']['id']) {
                                    $this->saveSyncOrder($order['id_order'], $response['data'][0]['details']['id']);

                                    $count++;
                                } else {
                                    if (isset($response['code']) && isset($response['message'])) {
                                        Db::getInstance()->insert('log', array(
                                            'severity' => 3,
                                            'error_code' => pSQL($response['code']),
                                            'message' => pSQL($response['message']),
                                            'object_type' => 'Zoho Crm Order',
                                            'object_id' => (int)$order['id_order'],
                                            'date_add' => date('Y-m-d H:i:s'),
                                            'date_upd' => date('Y-m-d H:i:s'),
                                        ));
                                    }
                                }
                            } else {
                                Db::getInstance()->insert('log', array(
                                    'severity' => 3,
                                    'error_code' => '404',
                                    'message' => 'Product(s) is not syncing for this order.',
                                    'object_type' => 'Zoho Crm Order',
                                    'object_id' => (int)$order['id_order'],
                                    'date_add' => date('Y-m-d H:i:s'),
                                    'date_upd' => date('Y-m-d H:i:s'),
                                ));
                            }
                        } else {
                            Db::getInstance()->insert('log', array(
                                'severity' => 3,
                                'error_code' => '404',
                                'message' => 'Customer is not syncing for this order.',
                                'object_type' => 'Zoho Crm Order',
                                'object_id' => (int)$order['id_order'],
                                'date_add' => date('Y-m-d H:i:s'),
                                'date_upd' => date('Y-m-d H:i:s'),
                            ));
                        }
                    }
                }
            }
        } catch (\Exception $e) {
        }

        return $count;
    }

    public function deleteOrderFromZohoCrm($orders = array())
    {
        $count = 0;

        try {
            if ($orders) {
                foreach ($orders as $order) {
                    $zohocrm_order = Db::getInstance()->ExecuteS("SELECT * FROM " . _DB_PREFIX_ . "zohocrm_order WHERE id_zohocrm_order = " . (int)$order);

                    if (isset($zohocrm_order[0]['zohocrm_id_order']) && $zohocrm_order[0]['zohocrm_id_order']) {
                        $url = "https://www.zohoapis" . Configuration::get('OPCZOHOCRM_DOMAIN') . "/crm/v2/" . Configuration::get('OPCZOHOCRM_MAPPING') . "?ids=" . $zohocrm_order[0]['zohocrm_id_order'];

                        $response = $this->executeCurl($url, "DELETE");

                        if (isset($response['data'][0]['status']) && $response['data'][0]['status'] == 'success') {
                            Db::getInstance()->delete('zohocrm_order', 'id_zohocrm_order = ' . (int)$order);

                            $count++;
                        } else {
                            if (isset($response['code']) && isset($response['message'])) {
                                Db::getInstance()->insert('log', array(
                                    'severity' => 3,
                                    'error_code' => pSQL($response['code']),
                                    'message' => pSQL($response['message']),
                                    'object_type' => 'Zoho Crm Order',
                                    'object_id' => (int)$order,
                                    'date_add' => date('Y-m-d H:i:s'),
                                    'date_upd' => date('Y-m-d H:i:s'),
                                ));
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
        }

        return $count;
    }

    public function saveSyncOrder($prs_id_order = 0, $zohocrm_id_order = 0)
    {
        if ($zohocrm_id_order) {
            Db::getInstance()->delete('zohocrm_order', 'prs_id_order = ' . (int)$prs_id_order);

            Db::getInstance()->insert('zohocrm_order', array(
              'prs_id_order'    => (int)$prs_id_order,
              'zohocrm_id_order'  => pSQL($zohocrm_id_order),
            ));
        }
    }
}
