<?php
/**
* This file will override class AdminCustomersControllerCore. Do not modify this file if you want to upgrade the module in future
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright  2017 Globo., Jsc
* @license   please read license in file license.txt
* @link	     http://www.globosoftware.net
*/

class AdminCustomersController extends AdminCustomersControllerCore{
    public $custom_data = array();
    public $split_key;
    public function __construct(){
        parent::__construct();
        if(Module::isInstalled('g_customfields') && Module::isEnabled('g_customfields'))
        {
            $show_in_lists = array();
            $sql = 'SELECT name FROM `'._DB_PREFIX_.'g_customfieldsfields` 
                    WHERE showinlistadmin = 1 AND FIND_IN_SET(id_g_customfieldsfields,
                        (
                            SELECT GROUP_CONCAT(fields SEPARATOR \',\') 
                            FROM `'._DB_PREFIX_.'g_customfields` 
                            WHERE typeform in (1,2) AND active = 1)
                        )';
            $showinlists = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);
            if($showinlists)
                foreach($showinlists as $field)
                    $show_in_lists[] = $field['name'];
            if(count($show_in_lists) > 0){
                // get label
                $this->_select .= ' ,gf.jsonrequest';
                $id_lang = (int)Context::getContext()->language->id;
                $id_shop = (int)Context::getContext()->shop->id;
                $pSql_name = array();
                foreach($show_in_lists as $show_in_list)
                    $pSql_name[] = '"'.pSql($show_in_list).'"';  // Validate all values in array: pSql
                $res = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
                    SELECT a.name,b.label,a.type,a.multi
                    FROM '._DB_PREFIX_.'g_customfieldsfields as a,
                         '._DB_PREFIX_.'g_customfieldsfields_lang as b,
                         '._DB_PREFIX_.'g_customfieldsfields_shop as c
                    WHERE a.id_g_customfieldsfields = b.id_g_customfieldsfields
                    AND a.id_g_customfieldsfields = c.id_g_customfieldsfields
                    AND c.id_shop = '.(int)$id_shop.'
                    AND b.id_lang = '.(int)$id_lang.'
                    AND a.showinlistadmin = 1 
                    AND a.name IN('.implode(',',$pSql_name).')'
                );
                $this->custom_data = array();
                if($res)
                    foreach($res as $label){
                        $this->custom_data[$label['name']] = array(
                            'label'=>$label['label'],
                            'type'=>$label['type'],
                            'multi'=>$label['multi'],
                        );
                    }
                 
                $extra_field_in_list = array();
                if($show_in_lists)
                    foreach($show_in_lists as $custom_field){
                        $this->_select .= ' ,IF(a.id_customer, "'.pSql($custom_field).'", "'.pSql($custom_field).'") "'.pSql($custom_field).'"';
                        $extra_field_in_list[pSql($custom_field)] = array(
                                'title' => (isset($this->custom_data[$custom_field]) ? $this->custom_data[$custom_field]['label'] : $custom_field),
                                'callback' => 'printCustomfieldVal',
                                'orderby' => false,
                                'search' => false,
                            );
                        if(isset($this->custom_data[$custom_field])){
                            if($this->custom_data[$custom_field]['type'] == 'product' || $this->custom_data[$custom_field]['type'] == 'fileupload'){
                                $extra_field_in_list[pSql($custom_field)]['remove_onclick'] = true;
                            }
                        }
                            
                    }
                $this->split_key = time();
                $this->_join .= 'LEFT JOIN (
                                    SELECT id_customer,GROUP_CONCAT(jsonrequest SEPARATOR \''.pSql($this->split_key).'\') jsonrequest 
                                    FROM `'._DB_PREFIX_.'g_customrequest` WHERE id_customer > 0  GROUP BY id_customer) as gf ON(a.id_customer = gf.id_customer)';
                if(count($extra_field_in_list) > 0)
                 $this->fields_list = array_merge($this->fields_list, $extra_field_in_list);
            }
        }
    }
    public function printCustomfieldVal($val,$row){
        $jsonrequest = array();
        $jsonrequest_array = explode($this->split_key,$row['jsonrequest']);
        if($jsonrequest_array)
            foreach($jsonrequest_array as $json){
                $jsonrequest_new = Tools::jsonDecode($json,true);
                if(is_array($jsonrequest_new))
                    $jsonrequest = array_merge($jsonrequest,$jsonrequest_new);
            }
        if(isset($jsonrequest['{'.$val.'}'])) 
        {
            if(isset($this->custom_data[$val])){
                $data = $this->custom_data[$val];
                $data['value'] = $jsonrequest['{'.$val.'}'];
                switch ($this->custom_data[$val]['type']) {
                case 'product':
                    {
                        $product_ids = array();
                        if($data['multi'] == 1)
                            $product_ids = explode(',',$data['value']);
                        else $product_ids = array($data['value']);
                        if($product_ids){
                            $data['value'] = array();
                            foreach($product_ids as $product_id){
                                $product_name=Product::getProductName((int)$product_id,null,(int)(int)$this->context->language->id);
                                $product_link=$this->context->link->getProductLink((int)$product_id,null,null,null,(int)(int)$this->context->language->id,(int)(int)$this->context->shop->id);
                                $data['value'][]= array('name'=>$product_name,'link'=>$product_link,'id'=>$product_id);
                            }
                        }
                        break;
                    }
                    case 'fileupload':
                    {
                        $extension = array('jpg','jpeg','gif','png');
                        $fileuploads = array();
                        if($data['multi'] == 1)
                            $fileuploads = explode(',',$data['value']);
                        else $fileuploads = array($data['value']);
                        $data['value'] = array();
                        foreach($fileuploads as $file){
                            if($file !='' && file_exists(_PS_UPLOAD_DIR_.$file)){
                                if(in_array(Tools::strtolower(Tools::substr($file, -3)), $extension) || 
                                    in_array(Tools::strtolower(Tools::substr($file, -4)), $extension)){
                                    $size = getimagesize(_PS_UPLOAD_DIR_.$file);
                                     $data['value'][] = array(
                                        'isImage'=>true,
                                        'name'=>$file,
                                        'width' =>(isset($size[0]) ? (int)$size[0] : -1),
                                        'height' =>(isset($size[1]) ? (int)$size[1] : -1)
                                     ); 
                                }else{
                                    $data['value'][] = array('isImage'=>false,'name'=>$file);
                                }
                            }
                                
                        }
                        break;
                    }
                    case 'imagethumb':
                    case 'colorchoose':
                    {
                        $data['value'] = explode(',',$data['value']);
                        break;
                    }
                    case 'htmlinput' :{
                        $data['value'] = htmlspecialchars_decode($data['value']);
                        break;
                    }
                }
                $useSSL = (Configuration::get('PS_SSL_ENABLED') || Tools::usingSecureMode()) ? true : false;
                $protocol_content = ($useSSL) ? 'https:/'.'/' : 'http:/'.'/';
                Context::getContext()->smarty->assign(array(
                    'baseUri'=>$protocol_content.Tools::getHttpHost().__PS_BASE_URI__,
        	        'field' => $data,
                    'requestdownload' =>$this->context->link->getAdminLink('AdminGcustomfieldrequest').'&'
                ));
                $tpl = _PS_MODULE_DIR_.'g_customfields/views/templates/admin/customviewinlist.tpl';
                return Context::getContext()->smarty->fetch($tpl);
            }
        }
        return '';
    }
}