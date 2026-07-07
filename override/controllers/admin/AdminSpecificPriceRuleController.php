<?php
/**
 * We offer the best and most useful modules PrestaShop and modifications for your online store.
 *
 * We are experts and professionals in PrestaShop
 *
 * @author    eKumba <hola@ekumba.es>
 * @copyright 2011-2017 eKumba
 * @license    http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 */
 
class AdminSpecificPriceRuleController extends AdminSpecificPriceRuleControllerCore
{
    /*
    * module: ekduplicatevoucher
    * date: 2021-09-20 11:57:03
    * version: 2.0.0
    */
    public function __construct()
    {
        $this->bootstrap = true;
        $this->table = 'specific_price_rule';
        $this->className = 'SpecificPriceRule';
        $this->lang = false;
        $this->multishop_context = Shop::CONTEXT_ALL;
        $this->cldr = Tools::getCldr(Context::getContext());
        AdminController::__construct();
        
        /* if $_GET['id_shop'] is transmitted, virtual url can be loaded in config.php,
         * so we wether transmit shop_id in herfs */
        if ($this->id_shop = (int)Tools::getValue('shop_id')) {
            $_GET['id_shop'] = $this->id_shop;
            $_POST['id_shop'] = $this->id_shop;
        }
        $this->list_reduction_type = array(
            'percentage' => $this->trans('Percentage', array(), 'Admin.Global'),
            'amount' => $this->trans('Amount', array(), 'Admin.Global')
        );
        $this->addRowAction('edit');
        $this->addRowAction('duplicate');
        $this->addRowAction('delete');
        $this->_select = 's.name shop_name, cu.iso_code as currency_iso_code, cl.name country_name, gl.name group_name';
        $this->_join = 'LEFT JOIN '._DB_PREFIX_.'shop s ON (s.id_shop = a.id_shop)
		LEFT JOIN '._DB_PREFIX_.'currency cu ON (cu.id_currency = a.id_currency)
		LEFT JOIN '._DB_PREFIX_.'country_lang cl ON (cl.id_country = a.id_country AND '
            . 'cl.id_lang='.(int)$this->context->language->id.')
		LEFT JOIN '._DB_PREFIX_.'group_lang gl ON '
            . '(gl.id_group = a.id_group AND gl.id_lang='.(int)$this->context->language->id.')';
        $this->_use_found_rows = false;
        $this->bulk_actions = array(
            'delete' => array(
                'text' => $this->trans('Delete selected', array(), 'Admin.Actions'),
                'confirm' => $this->trans('Delete selected items?', array(), 'Admin.Notifications.Warning'),
                'icon' => 'icon-trash'
            )
        );
        $this->fields_list = array(
            'id_specific_price_rule' => array(
                'title' => $this->trans('ID', array(), 'Admin.Global'),
                'align' => 'center',
                'class' => 'fixed-width-xs'
            ),
            'name' => array(
                'title' => $this->trans('Name', array(), 'Admin.Global'),
                'filter_key' => 'a!name',
                'width' => 'auto'
            ),
            'shop_name' => array(
                'title' => $this->trans('Shop', array(), 'Admin.Global'),
                'filter_key' => 's!name'
            ),
            'currency_name' => array(
                'title' => $this->trans('Currency', array(), 'Admin.Global'),
                'align' => 'center',
                'filter_key' => 'cu!name'
            ),
            'country_name' => array(
                'title' => $this->trans('Country', array(), 'Admin.Global'),
                'align' => 'center',
                'filter_key' => 'cl!name'
            ),
            'group_name' => array(
                'title' => $this->trans('Group', array(), 'Admin.Global'),
                'align' => 'center',
                'filter_key' => 'gl!name'
            ),
            'from_quantity' => array(
                'title' => $this->trans('From quantity', array(), 'Admin.Catalog.Feature'),
                'align' => 'center',
                'class' => 'fixed-width-xs'
            ),
            'reduction_type' => array(
                'title' => $this->trans('Reduction type', array(), 'Admin.Catalog.Feature'),
                'align' => 'center',
                'type' => 'select',
                'filter_key' => 'a!reduction_type',
                'list' => $this->list_reduction_type,
            ),
            'reduction' => array(
                'title' => $this->trans('Reduction', array(), 'Admin.Catalog.Feature'),
                'align' => 'center',
                'type' => 'decimal',
                'class' => 'fixed-width-xs'
            ),
            'from' => array(
                'title' => $this->trans('Beginning', array(), 'Admin.Catalog.Feature'),
                'align' => 'right',
                'type' => 'datetime',
            ),
            'to' => array(
                'title' => $this->trans('End', array(), 'Admin.Catalog.Feature'),
                'align' => 'right',
                'type' => 'datetime'
            ),
        );
    }
    
    /*
    * module: ekduplicatevoucher
    * date: 2021-09-20 11:57:03
    * version: 2.0.0
    */
    public function displayDuplicateLink($token, $id, $name)
    {
        $token .= '';
        $name .= '';
        
        $tpl = $this->createTemplate('helpers/list/list_action_edit.tpl');
        if (!array_key_exists('Duplicate', self::$cache_lang)) {
            self::$cache_lang['Duplicate'] = $this->trans('Duplicate', array(), 'Admin.Actions');
        }
        $tpl->assign(array(
            'href' => self::$currentIndex.'&token='.$this->token.'&'.$this->identifier.'='.
                $id.'&duplicate'.$this->table.'=1',
            'action' => self::$cache_lang['Duplicate'],
            'id' => $id
        ));
        return $tpl->fetch();
    }
    
    /*
    * module: ekduplicatevoucher
    * date: 2021-09-20 11:57:03
    * version: 2.0.0
    */
    public function initProcess()
    {
        parent::initProcess();
        if (Tools::getValue('duplicate'.$this->table)) {
            $specificPriceRule = new SpecificPriceRule($this->id_object);
            $conditions = $specificPriceRule->getConditions();
            $specificPriceRule->add();
            foreach ($conditions as $condition) {
                $specificPriceRule->addConditions($condition);
            }
            $specificPriceRule->applyAllRules();
        }
    }
}
