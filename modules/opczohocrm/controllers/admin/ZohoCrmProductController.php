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

class ZohoCrmProductController extends ModuleAdminController
{
    public static $definition = array(
      'table' => 'zohocrm_product',
    );

    public function __construct()
    {
        $this->context = Context::getContext();

        $this->bootstrap = true;

        $this->list_no_link = true;

        $this->table = 'zohocrm_product';

        $this->className = 'ZohoCrmProductController';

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
            'confirm' => $this->l('Delete selected items?'),
            'icon' => 'icon-trash'
          )
        );

        $this->_select .= 'p.price, p.active, pl.name';

        $this->_join = 'LEFT JOIN `'._DB_PREFIX_.'product` p ON (a.prs_id_product = p.id_product) LEFT JOIN `'._DB_PREFIX_.'product_lang` pl ON (a.prs_id_product = pl.id_product AND pl.id_lang = ' . (int)$this->context->language->id . ')';

        $this->fields_list = array(
          'prs_id_product' => array(
            'title' => $this->l('PrestaShop Product ID'),
          ),
          'zohocrm_id_product' => array(
            'title' => $this->l('ZohoCrm Product ID'),
          ),
          'name' => array(
              'title' => $this->l('Name')
          ),
          'price' => array(
              'title' => $this->l('Price (Tax Excl.)')
          ),
          'active' => array(
              'title' => $this->l('Status')
          ),
        );

        $this->_defaultOrderBy = 'a.prs_id_product';

        if (Tools::isSubmit('export') || Tools::isSubmit('submitBulkexport'.$this->table) || Tools::isSubmit('updatezohocrm_product')) {
            if (Tools::getValue('zohocrm_productBox')) {
                $count = $this->export(Tools::getValue('zohocrm_productBox'));
            } elseif (Tools::getValue('id_zohocrm_product')) {
                $count = $this->export(array(Tools::getValue('id_zohocrm_product')));
            } else {
                $count = $this->export();
            }

            $this->context->cookie->success = $this->l($count . ' Products have been synced successfully!');

            Tools::redirectAdmin(Context::getContext()->link->getAdminLink('ZohoCrmProduct'));
        } elseif (Tools::isSubmit('import')) {
            $count = 0;

            $zohocrm = new ZohoCrm();

            if (Configuration::get('OPCZOHOCRM_CLIENT_ID') && Configuration::get('OPCZOHOCRM_CLIENT_SECRET')) {
                $count = $zohocrm->importProductFromZohoCrm();
            }

            $this->context->cookie->success = $this->l($count . ' Products have been imported successfully!');

            Tools::redirectAdmin(Context::getContext()->link->getAdminLink('ZohoCrmProduct'));
        } elseif (Tools::isSubmit('submitBulkdelete'.$this->table) || Tools::isSubmit('deletezohocrm_product')) {
            $count = 0;

            $zohocrm = new ZohoCrm();

            if (Tools::getValue('zohocrm_productBox')) {
                $count = $zohocrm->deleteProductFromZohoCrm(Tools::getValue('zohocrm_productBox'));
            } elseif (Tools::getValue('id_zohocrm_product')) {
                $count = $zohocrm->deleteProductFromZohoCrm(array(Tools::getValue('id_zohocrm_product')));
            }

            $this->context->cookie->success = $this->l($count . ' Products have been deleted successfully!');

            Tools::redirectAdmin(Context::getContext()->link->getAdminLink('ZohoCrmProduct'));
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

            $this->page_header_toolbar_btn['import'] = array(
              'href' => self::$currentIndex.'&import&token='.$this->token,
              'desc' => $this->l('Import'),
              'icon' => 'process-icon-import'
            );
        }

        parent::initPageHeaderToolbar();
    }

    public function renderList()
    {
        unset($this->toolbar_btn['new']);

        return parent::renderList();
    }

    public function update()
    {
    }

    public function export($data = array())
    {
        $count = 0;

        if (Configuration::get('OPCZOHOCRM_CLIENT_ID') && Configuration::get('OPCZOHOCRM_CLIENT_SECRET')) {
            $zohocrm = new ZohoCrm();

            while (1) {
                $products = $zohocrm->getProductsToSync($data);

                if (!$products) {
                    break;
                } else {
                    $count += $zohocrm->syncProductsToZohoCrm($products);
                }

                if ($data) {
                    break;
                }
            }
        }

        return $count;
    }
}
