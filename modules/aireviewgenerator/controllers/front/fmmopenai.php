<?php
/**
* 2007-2019 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author    PrestaShop SA <contact@prestashop.com>
*  @copyright 2007-2019 PrestaShop SA
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

include_once(dirname(__FILE__) . '/../../models/AiCommentModel.php');
class AireviewgeneratorFmmopenaiModuleFrontController extends ModuleFrontController
{
    public function init()
    {
        parent::init();
        $model = new AiCommentModel();
        $all_rules = $model->getAllRules();
        $today = date("Y-m-d");
        $module_name = 'productcomments';
        $enable = Module::isInstalled($module_name);
        
        $cron_token =  Configuration::get('AIREVIEWGENERATOR_API_CRON_TOKEN');
        $input_token = Tools::getValue('token');
        if($cron_token != $input_token) {
        	dump('invalid Token');
        	exit();
        }
        
        if ($enable) {
	        foreach ($all_rules as $key => $value) {
	        	$id_aireviewgenerator_rule = $value['id_aireviewgenerator_rule'];
	        	$start_date = $value['start_date'];
	        	$end_date = $value['end_date'];
	        	$active = $value['active'];
	        	$total_review = $value['total_review'];
	        	$completed_review = $value['completed_review'];
	        	$rule_type = $value['rule_type'];
	        	$rule_value = $value['rule_value'];
	        	$keywords = $value['keywords'];
	        	$prompt = $value['prompt'];

	        	$min_rate = $value['min_rate'];
	        	$max_rate = $value['max_rate'];

	        	$min_word = $value['min_word'];
	        	$max_word = $value['max_word'];
	        	$review_lang = $value['review_lang'];
	        	$result = Language::getLanguage($review_lang);
	        	$review_lang = $result['name'];
	        	$selected_cat = array();
	            $selected_products = array();
	            
	        	if ($today >= $start_date && $today < $end_date && $active == 1) {
	        		if ($rule_type == 'category') {
		                $selected_cat = explode(',', $rule_value);
		                
		                $single_products = array_rand($selected_cat);
		            	$id_category = $selected_cat[$single_products];
		            	$id_language = $this->context->language->id;
		            	$category = new Category($id_category, $id_language);

	        			$products = $category->getProducts($id_language, 1, 1000);
	        			$single_cat = array_rand($products);
		            	$id_product = $products[$single_cat]['id_product'];
		            }
		            if ($rule_type == 'product') {
		                $rule_value = explode(',', $rule_value);
		                foreach ($rule_value as $key => $value) {
		                    $selected_products[] = $value;
		                }
		            	$single_products = array_rand($selected_products);
		            	$id_product = $selected_products[$single_products];
		            }
		            if ($completed_review < $total_review) {
		            	$last_comment = $model->getLastCommet($id_aireviewgenerator_rule);
		            	
		            	if (!$last_comment) {
		            		$productname = Product::getProductName($id_product, null, $this->context->language->id);
		            		$products_data = new Product($id_product, false, $this->context->language->id);
		            		$description_short = $products_data->description_short;
		            		$product_price = $products_data->price;
		            		$product_reference = $products_data->reference;
		            		$category = $products_data->category;

		            		if ($prompt) {
		            			$prompt = str_replace("[product_name]",$productname,$prompt);
		            			$prompt = str_replace("[description_short]",$description_short,$prompt);
		            			$prompt = str_replace("[product_price]",$product_price,$prompt);
		            			$prompt = str_replace("[product_reference]",$product_reference,$prompt);
		            			$prompt = str_replace("[product_category]",$category,$prompt);
					        	
		            		}

		            		$final_rate = rand($min_rate, $max_rate);
		            		$review_title = $this->initGPTReviewTitle($keywords, $productname, $final_rate);
		            		$data = json_encode($review_title, true);
					        $review_title = json_decode($data, true);

					        $review_title = $review_title['content']['response']['data'];

					        $review_title = str_replace(array("\r", "\n", "<br />"), '', $review_title);
					        $customer_review = $this->initGPTContent($keywords, $productname, $final_rate, $prompt, $min_word, $max_word, $review_lang);
					        $data = json_encode($customer_review, true);
					        $customer_review = json_decode($data, true);
					        $customer_review = $customer_review['content']['response']['data'];
					        $customer_review = str_replace(array("\r", "\n", "<br />"), '', $customer_review);
					        $customer_autoname = $this->initGPTName();
					        $data = json_encode($customer_autoname, true);
					        $customer_autoname = json_decode($data, true);
					        $customer_autoname = $customer_autoname['content']['response']['data'];
					        if (isset($review_title) && isset($customer_review) && isset($customer_autoname) && $review_title != 'error' && $customer_review != 'error' && $customer_autoname != 'error') {
					        	$content = $customer_review.'';
			            		$id_customer = 0;
			            		$id_guest = $this->context->cookie->id_guest;
			            		$title = $review_title;
			            		$customer_name = $customer_autoname;
			            		$grade = $final_rate;
			            		$validate = 1;
			            		$deleted = 0;
			            		$date_add = $today.' '.date("h:i:s");
			            		$add_comment = $model->addCustomerComment($id_product, $id_customer, $id_guest, $title, $content, $customer_name, $grade, $validate, $deleted, $date_add);
			            		$last_comment_id = (int)Db::getInstance()->Insert_ID();
			            		$updatecomment = $model->updateCommetData($id_aireviewgenerator_rule, $last_comment_id, $date_add);
			            		$model->updateCompletedReview($id_aireviewgenerator_rule, $completed_review);
					        } else {
					        	dump('Ticnical Error- Try Later');
					        }
		            	} else {
		            		$productname = Product::getProductName($id_product, null, $this->context->language->id);

		            		$products_data = new Product($id_product, false, $this->context->language->id);
		            		$description_short = $products_data->description_short;
		            		$product_price = $products_data->price;
		            		$product_reference = $products_data->reference;
		            		$category = $products_data->category;

		            		if ($prompt) {
		            			$prompt = str_replace("[product_name]",$productname,$prompt);
		            			$prompt = str_replace("[description_short]",$description_short,$prompt);
		            			$prompt = str_replace("[product_price]",$product_price,$prompt);
		            			$prompt = str_replace("[product_reference]",$product_reference,$prompt);
		            			$prompt = str_replace("[product_category]",$category,$prompt);
		            		}
		            		$final_rate = rand($min_rate, $max_rate);
		            		$review_title = $this->initGPTReviewTitle($keywords, $productname, $final_rate);

					        $data = json_encode($review_title, true);
					        $review_title = json_decode($data, true);
		            		
					        $review_title = $review_title['content']['response']['data'];
					        $review_title = str_replace(array("\r", "\n", "<br />"), '', $review_title);
					        $final_rate = rand($min_rate, $max_rate);
					        $customer_review = $this->initGPTContent($keywords, $productname, $final_rate, $prompt, $min_word, $max_word, $review_lang);
					        $data = json_encode($customer_review, true);
					        $customer_review = json_decode($data, true);
					        $customer_review = $customer_review['content']['response']['data'];
					        $customer_review = str_replace(array("\r", "\n", "<br />"), '', $customer_review);
					        $customer_autoname = $this->initGPTName();
					        $data = json_encode($customer_autoname, true);
					        $customer_autoname = json_decode($data, true);
					        $customer_autoname = $customer_autoname['content']['response']['data'];

					        if (isset($review_title) && isset($customer_review) && isset($customer_autoname) && $review_title != 'error' && $customer_review != 'error' && $customer_autoname != 'error') {
					        	$content = $customer_review.'';
			            		$id_customer = 0;
			            		$id_guest = $this->context->cookie->id_guest;
			            		$title = $review_title;
			            		$customer_name = $customer_autoname;
			            		$grade = $final_rate;
			            		$validate = 1;
			            		$deleted = 0;
			            		$date_add = $today.' '.date("h:i:s");
			            		$add_comment = $model->addCustomerComment($id_product, $id_customer, $id_guest, $title, $content, $customer_name, $grade, $validate, $deleted, $date_add);
			            		$last_comment_id = (int)Db::getInstance()->Insert_ID();
			            		$updatecomment = $model->updateCommetData($id_aireviewgenerator_rule, $last_comment_id, $date_add);
			            		$model->updateCompletedReview($id_aireviewgenerator_rule, $completed_review);
					        } else {
					        	dump('Ticnical Error- Try Later');
					        }
		            	}
		            }
	        	}
	        }
    	}
    	
    	echo ('Cron Successfully Completed ... ');
        exit;
    }

    public function initGPTReviewTitle($keywords, $product_name, $final_rate) {
    	$curl_call = $this->sendSaasRequestForTitle($keywords, $product_name, $final_rate);

        $final_ressult = json_decode($curl_call);
        return $final_ressult;
    }

    public function initGPTContent($keywords, $product_name, $final_rate, $prompt, $min_word, $max_word, $review_lang) {
    	$curl_call = $this->sendSaasRequestForReview($keywords, $product_name, $final_rate, $prompt, $min_word, $max_word, $review_lang);
        $final_ressult = json_decode($curl_call);
        return $final_ressult;
    }

    public function initGPTName() {
    	$curl_call = $this->sendSaasRequestForName();
        $final_ressult = json_decode($curl_call);
        return $final_ressult;
    }

    public function sendSaasRequest($keywords, $product_name) {
    	$saas_url = 'https://saas.bestprestashopmodules.net/saasapi?resource=FmmPsSaasCl';
    	$api_key =  Configuration::get('AIREVIEWGENERATOR_API_KEY');
    	$site_url = $_SERVER['HTTP_HOST'];
    	$data = [
	        'keywords' => $keywords,
	        'product_name' => $product_name,
	        'final_rate' => '4',
	        'api_key' => $api_key,
	        'site_url' => $site_url,
	    ];
	    $headers = [
        	'Accept: application/json',
        	'Content-Type: application/json',
        	'Authorization: Bearer '.$api_key,
        ];

    	$payload = json_encode($data);

    	$ch = curl_init($saas_url);
	    curl_setopt($ch, CURLOPT_POST, 1);
	    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	    $response = curl_exec($ch);

	    curl_close($ch);
    	return $response;
    }

    public function sendSaasRequestForName() {
    	$api_key =  Configuration::get('AIREVIEWGENERATOR_API_KEY');
        
        $saas_url = 'https://saas.bestprestashopmodules.net/saasapi?resource=FmmPsSaasCl';
        $site_url = $_SERVER['HTTP_HOST'];
    	$data = [
	        'api_key' => $api_key,
	        'action' => 'make_name',
	        'site_url' => $site_url,

	    ];
	    $headers = [
        	'Accept: application/json',
        	'Content-Type: application/json',
        	'Authorization: Bearer '.$api_key,
        ];

    	$payload = json_encode($data);

    	$ch = curl_init($saas_url);
	    curl_setopt($ch, CURLOPT_POST, 1);
	    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	    $response = curl_exec($ch);
	    curl_close($ch);
    	return $response;
    }

    public function sendSaasRequestForReview($keywords, $product_name, $final_rate, $prompt, $min_word, $max_word, $review_lang) {
    	$api_key =  Configuration::get('AIREVIEWGENERATOR_API_KEY');
        
        $saas_url = 'https://saas.bestprestashopmodules.net/saasapi?resource=FmmPsSaasCl';
        $site_url = $_SERVER['HTTP_HOST'];
    	$data = [
	        'keywords' => $keywords,
	        'product_name' => $product_name,
	        'api_key' => $api_key,
	        'final_rate' => $final_rate,
	        'prompt' => $prompt,
	        'action' => 'make_review',
	        'site_url' => $site_url,
	        'min_word' => $min_word,
	        'max_word' => $max_word,
	        'review_lang' => $review_lang,
	    ];
	    $headers = [
        	'Accept: application/json',
        	'Content-Type: application/json',
        	'Authorization: Bearer '.$api_key,
        ];

    	$payload = json_encode($data);

    	$ch = curl_init($saas_url);
	    curl_setopt($ch, CURLOPT_POST, 1);
	    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	    $response = curl_exec($ch);

	    curl_close($ch);
    	return $response;
    }

    public function sendSaasRequestForTitle($keywords, $product_name, $final_rate) {
    	$api_key =  Configuration::get('AIREVIEWGENERATOR_API_KEY');
        $api_model =  Configuration::get('AIREVIEWGENERATOR_API_MODEL');
        $api_max_token =  (int)Configuration::get('AIREVIEWGENERATOR_API_MAX_TOKEN');
        $api_temperature =  (float)Configuration::get('AIREVIEWGENERATOR_API_TEMPRATURE');
        
        $saas_url = 'https://saas.bestprestashopmodules.net/saasapi?resource=FmmPsSaasCl';
        $site_url = $_SERVER['HTTP_HOST'];
    	$data = [
	        'keywords' => $keywords,
	        'product_name' => $product_name,
	        'api_key' => $api_key,
	        'final_rate' => $final_rate,
	        'site_url' => $site_url,
	        'action' => 'make_title',
	    ];
	    $headers = [
        	'Accept: application/json',
        	'Content-Type: application/json',
        	'Authorization: Bearer '.$api_key,
        ];
        $payload = json_encode($data);
        
    	$ch = curl_init($saas_url);
	    curl_setopt($ch, CURLOPT_POST, 1);
	    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	    $response = curl_exec($ch);
	    curl_close($ch);
    	return $response;
    }
}
