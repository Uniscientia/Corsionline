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

class Ekduplicatevoucher extends Module
{

    public function __construct()
    {
        $this->name = 'ekduplicatevoucher';
        $this->tab = 'pricing_promotion';
        $this->version = '2.0.0';
        $this->author = 'eKumba';
        $this->need_instance = 0;
        $this->module_key = '498ac5764f6d23aa7c93caf4c7a92a47';

        /**
         * Set $this->bootstrap to true if your module is compliant with bootstrap (PrestaShop 1.6)
         */
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->trans('Duplicate Cart Rule', array(), 'Modules.Ekduplicatevoucher.Admin');
        $this->description = $this->trans(
            'Just click on Duplicate and a copy is created instantly!',
            array(),
            'Modules.Ekduplicatevoucher.Admin'
        );
    }

    /**
     * Don't forget to create update methods if needed:
     * http://doc.prestashop.com/display/PS16/Enabling+the+Auto-Update
     */
    public function install()
    {
        return parent::install() &&
            $this->registerHook('backOfficeHeader');
    }

    public function uninstall()
    {
        return parent::uninstall();
    }
    
    /**
     * Load the configuration form
     */
    public function getContent()
    {
        $this->context->smarty->assign('module_dir', $this->_path);

        $output = $this->context->smarty->fetch($this->local_path.'views/templates/admin/configure.tpl');

        return $output;
    }
    
    /**
    * Add the CSS & JavaScript files you want to be loaded in the BO.
    */
    public function hookBackOfficeHeader()
    {
        if (Tools::getValue('module_name') == $this->name) {
            $this->context->controller->addCSS($this->_path.'views/css/back.css');
        }
    }
}
