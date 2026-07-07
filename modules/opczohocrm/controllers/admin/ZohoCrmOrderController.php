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

include_once _PS_MODULE_DIR_.'/opczohocrm/classes/ZohoCrm.php';

class ZohoCrmOrderController extends ModuleAdminController
{
    public static $definition = array(
      'table' => 'zohocrm_order',
    );

    public function __construct()
    {
        $this->context = Context::getContext();

        $this->bootstrap = true;

        $this->list_no_link = true;

        $this->table = 'zohocrm_order';

        $this->className = 'ZohoCrmOrderController';

        parent::__construct();

        $this->addRowAction('edit');

        $this->addRowAction('delete');

        $this->bulk_actions = array(
          'export' => array(
            'text' => $this->l('Export selected'),
            'icon' => 'icon-export'
          ),
          'delete' => array(
            'text' => $this->l('Delete selected'),
            'confirm' => $this->l('Delete selected orders?'),
            'icon' => 'icon-trash'
          )
        );

        $this->_select .= 'o.total_paid_tax_incl, o.date_add';

        $this->_join = 'LEFT JOIN `'._DB_PREFIX_.'orders` o ON (a.prs_id_order = o.id_order)';

        $this->fields_list = array(
          'prs_id_order' => array(
            'title' => $this->l('PrestaShop Order ID'),
          ),
          'zohocrm_id_order' => array(
            'title' => $this->l('ZohoCrm Order ID'),
          ),
          'total_paid_tax_incl' => array(
              'title' => $this->l('Total'),
              'align' => 'text-right',
              'type' => 'price',
              'currency' => true,
              'badge_success' => true
          ),
          'date_add' => array(
            'title' => $this->l('Date'),
            'align' => 'text-right',
            'type' => 'datetime',
          ),
        );

        $this->_defaultOrderBy = 'a.prs_id_order';

        if (Tools::isSubmit('export') || Tools::isSubmit('submitBulkexport'.$this->table) || Tools::isSubmit('updatezohocrm_order')) {
            if (Tools::getValue('zohocrm_orderBox')) {
                $count = $this->export(Tools::getValue('zohocrm_orderBox'));
            } elseif (Tools::getValue('id_zohocrm_order')) {
                $count = $this->export(array(Tools::getValue('id_zohocrm_order')));
            } else {
                $count = $this->export();
            }

            $this->context->cookie->success = $this->l($count . ' Orders have been synced successfully!');

            Tools::redirectAdmin(Context::getContext()->link->getAdminLink('ZohoCrmOrder'));
        } elseif (Tools::isSubmit('submitBulkdelete'.$this->table) || Tools::isSubmit('deletezohocrm_order')) {
            $count = 0;

            $zohocrm = new ZohoCrm();

            if (Tools::getValue('zohocrm_orderBox')) {
                $count = $zohocrm->deleteOrderFromZohoCrm(Tools::getValue('zohocrm_orderBox'));
            } elseif (Tools::getValue('id_zohocrm_order')) {
                $count = $zohocrm->deleteOrderFromZohoCrm(array(Tools::getValue('id_zohocrm_order')));
            }

            $this->context->cookie->success = $this->l($count . ' Orders have been deleted successfully!');

            Tools::redirectAdmin(Context::getContext()->link->getAdminLink('ZohoCrmOrder'));
        }

        if (isset($this->context->cookie->success) && $this->context->cookie->success) {
            $this->displayInformation($this->context->cookie->success);

            $this->context->cookie->success = '';
        }
    }

    public function initPageHeaderToolbar()
    {
        if (empty($this->display)) {
            $this->page_header_toolbar_btn['export'] = array(
              'href' => self::$currentIndex.'&export&token='.$this->token,
              'desc' => $this->l('Export'),
              'icon' => 'process-icon-export'
            );
        }

        parent::initPageHeaderToolbar();
    }

    public function renderList()
    {
        unset($this->toolbar_btn['new']);

        return parent::renderList();
    }

    public function export($data = array())
    {
        $count = 0;

        if (Configuration::get('OPCZOHOCRM_CLIENT_ID') && Configuration::get('OPCZOHOCRM_CLIENT_SECRET')) {
            $zohocrm = new ZohoCrm();

            while (1) {
                $orders = $zohocrm->getOrdersToSync($data);

                if (!$orders) {
                    break;
                } else {
                    $count += $zohocrm->syncOrdersToZohoCrm($orders);
                }

                if ($data) {
                    break;
                }
            }
        }

        return $count;
    }
}
