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
class AdminCartRulesController extends AdminCartRulesControllerCore
{
    /*
    * module: ekduplicatevoucher
    * date: 2021-09-20 11:57:04
    * version: 2.0.0
    */
    public function __construct()
    {
        $this->bootstrap = true;
        $this->table = 'cart_rule';
        $this->className = 'CartRule';
        $this->lang = true;
        $this->addRowAction('edit');
        $this->addRowAction('duplicate');
        $this->addRowAction('delete');
        $this->_orderWay = 'DESC';
        AdminController::__construct();
        $this->bulk_actions = array(
            'delete' => array(
                'text' => $this->trans('Delete selected', array(), 'Admin.Actions'),
                'icon' => 'icon-trash',
                'confirm' => $this->trans('Delete selected items?', array(), 'Admin.Notifications.Warning')
                )
            );
        $this->fields_list = array(
            'id_cart_rule' => array(
                'title' => $this->trans('ID', array(), 'Admin.Global'),
                'align' => 'center', 'class' => 'fixed-width-xs'
                ),
            'name' => array('title' => $this->trans('Name', array(), 'Admin.Global')),
            'priority' => array(
                'title' => $this->trans('Priority', array(), 'Admin.Global'),
                'align' => 'center', 'class' => 'fixed-width-xs'
                ),
            'code' => array('title' => $this->trans('Code', array(), 'Admin.Global'), 'class' => 'fixed-width-sm'),
            'quantity' => array(
                'title' => $this->trans('Quantity', array(), 'Admin.Catalog.Feature'),
                'align' => 'center', 'class' => 'fixed-width-xs'
                ),
            'date_to' => array(
                'title' => $this->trans('Expiration date', array(), 'Admin.Catalog.Feature'),
                'type' => 'datetime', 'class' => 'fixed-width-lg'
                ),
            'active' => array(
                'title' => $this->trans('Status', array(), 'Admin.Global'),
                'active' => 'status',
                'type' => 'bool',
                'align' => 'center',
                'class' => 'fixed-width-xs',
                'orderby' => false
                ),
        );
    }
    /*
    * module: ekduplicatevoucher
    * date: 2021-09-20 11:57:04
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
    * date: 2021-09-20 11:57:04
    * version: 2.0.0
    */
    public function initProcess()
    {
        parent::initProcess();
        if (Tools::getValue('duplicate'.$this->table)) {
            $cartRule = new CartRule($this->id_object);
            $cartRule->add();
            $cartRule->copyConditions($this->id_object, $cartRule->id);
        }
    }
}
