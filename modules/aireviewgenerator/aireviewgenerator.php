<?php
/**
* 2007-2023 PrestaShop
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
*  @copyright 2007-2023 PrestaShop SA
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once 'vendor/autoload.php';
use PrestaShop\PrestaShop\Core\Addon\Module\ModuleManagerBuilder;
class Aireviewgenerator extends Module
{
    protected $config_form = false;
    public $container;

    public function __construct()
    {
        $this->name = 'aireviewgenerator';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'FMM Modules';
        $this->need_instance = 0;
        $this->module_key = 'bffe1f0f3d54f0984f05e59af3d79091';
        $this->author_address = '0xcC5e76A6182fa47eD831E43d80Cd0985a14BB095';
        /**
         * Set $this->bootstrap to true if your module is compliant with bootstrap (PrestaShop 1.6)
         */
        $this->bootstrap = true;

        parent::__construct();

        if (defined('_PS_ADMIN_DIR_') && strpos($_SERVER['SCRIPT_FILENAME'], _PS_ADMIN_DIR_) !== false) {
            // The current context is the backend (admin)
            if ($this->container === null) {
                $this->container = new \PrestaShop\ModuleLibServiceContainer\DependencyInjection\ServiceContainer(
                    $this->name,
                    $this->getLocalPath()
                );
            }
        }

        $this->displayName = $this->l('AI Review Generator');
        $this->description = $this->l('Prestashop AI Review Generator - Generate and add reviews to all products based on AI');

        $this->confirmUninstall = $this->l('Are you Sure ?');

        $this->ps_versions_compliancy = array('min' => '1.7', 'max' => _PS_VERSION_);
    }

    /**
     * Don't forget to create update methods if needed:
     * http://doc.prestashop.com/display/PS16/Enabling+the+Auto-Update
     */

    public function install()
    {
        $this->installDependencies();
        include(dirname(__FILE__).'/sql/install.php');
        Configuration::updateValue('AIREVIEWGENERATOR_LIVE_MODE', false);
        $this->installTabs();
        return parent::install() &&
            $this->registerHook('header') &&
            $this->registerHook('ModuleRoutes') &&
            $this->registerHook('displayBackOfficeHeader');
    }

    public function installDependencies()
    {
        $this->getService('aireviewgenerator.ps_accounts_installer')->install();
        $mboStatus = (new Prestashop\ModuleLibMboInstaller\Presenter)->present();
        if(!$mboStatus["isInstalled"])
        {
            try {
                $mboInstaller = new Prestashop\ModuleLibMboInstaller\Installer(_PS_VERSION_);
                /** @var boolean */
               $result = $mboInstaller->installModule();
            } catch (\Exception $e) {
                // Some errors can happen, i.e during initialization or download of the module
                $this->context->controller->errors[] = $e->getMessage();
                return 'Error during MBO installation';
            }
        }
        return true;
    }

    public function getService($serviceName)
    {
        return $this->container->getService($serviceName);
    }

    public function uninstall()
    {
        include(dirname(__FILE__).'/sql/uninstall.php');
        Configuration::deleteByName('AIREVIEWGENERATOR_LIVE_MODE');
        $this->removeTab();
        return parent::uninstall();
    }

    public function installTabs()
    {
        $tab = new Tab();
        $tab->id_parent = 0;
        $tab->module = $this->name;
        $tab->class_name = 'AdminAIComment';
        $tab->name[(int) Configuration::get('PS_LANG_DEFAULT')] = $this->displayName;

        if ($tab->add()) {
            $subtab1 = new Tab();
            $subtab1->id_parent = $tab->id;
            $subtab1->module = $this->name;
            $subtab1->class_name = 'AdminAICommentRules';
            $languages = Language::getLanguages(false);
            foreach ($languages as $lang) {
                $subtab1->name[$lang['id_lang']] = $this->l('AI Comment Rules');
            }
            $subtab1->add();
            $subtab2 = new Tab();
            $subtab2->id_parent = $tab->id;
            $subtab2->module = $this->name;
            $subtab2->class_name = 'AdminAICommentList';
            $languages = Language::getLanguages(false);
            foreach ($languages as $lang) {
                $subtab2->name[$lang['id_lang']] = $this->l('AI Comments List');
            }
            $subtab2->add();
            return true;
        }
        return false;
    }

    private function removeTab()
    {
        $res = true;

        $id_tab0 = Tab::getIdFromClassName('AdminAIComment');
        if ($id_tab0 != 0) {
            $tab = new Tab($id_tab0);
            $res = $tab->delete();
        }

        $id_tab1 = Tab::getIdFromClassName('AdminAICommentRules');
        if ($id_tab1 != 0) {
            $tab = new Tab($id_tab1);
            $res = $tab->delete();
        }

        $id_tab2 = Tab::getIdFromClassName('AdminAICommentList');
        if ($id_tab2 != 0) {
            $tab = new Tab($id_tab2);
            $res = $tab->delete();
        }

        return $res;
    }
    /**
     * Load the configuration form
     */
    public function getContent()
    {
        /**
         * If values have been submitted in the form, process.
         */
        if (((bool)Tools::isSubmit('submitAireviewgeneratorModule')) == true) {
            $api_key = Tools::getValue('api_key');
            $api_model = Tools::getValue('api_model');
            $api_max_token = Tools::getValue('api_max_token');
            $api_temperature = Tools::getValue('api_temperature');
            $cron_token = Tools::getValue('cron_token');

            Configuration::updateValue('AIREVIEWGENERATOR_API_KEY', $api_key);
            Configuration::updateValue('AIREVIEWGENERATOR_API_MODEL', $api_model);
            Configuration::updateValue('AIREVIEWGENERATOR_API_MAX_TOKEN', $api_max_token);
            Configuration::updateValue('AIREVIEWGENERATOR_API_TEMPRATURE', $api_temperature);
            Configuration::updateValue('AIREVIEWGENERATOR_API_CRON_TOKEN', $cron_token);
            $this->context->controller->confirmations[]= $this->l('Successfully Updated');
        }

        $params = array(
            'token' => 'token_value',
        );

        $crol_url = $this->context->link->getModuleLink('aireviewgenerator', 'fmmopenai', $params);
        
        $api_key =  Configuration::get('AIREVIEWGENERATOR_API_KEY');
        $api_model =  Configuration::get('AIREVIEWGENERATOR_API_MODEL');
        $api_max_token =  Configuration::get('AIREVIEWGENERATOR_API_MAX_TOKEN');
        $api_temperature =  Configuration::get('AIREVIEWGENERATOR_API_TEMPRATURE');
        $cron_token =  Configuration::get('AIREVIEWGENERATOR_API_CRON_TOKEN');

        $this->context->smarty->assign('module_dir', $this->_path);
        $this->context->smarty->assign('crol_url', $crol_url);

        $this->context->smarty->assign('api_key', $api_key);
        $this->context->smarty->assign('api_model', $api_model);
        $this->context->smarty->assign('api_max_token', $api_max_token);
        $this->context->smarty->assign('api_temperature', $api_temperature);
        $this->context->smarty->assign('cron_token', $cron_token);


        /*********************
        * PrestaShop Account *
        * *******************/

        $accountsService = null;

        try {
            $accountsFacade = $this->getService('aireviewgenerator.ps_accounts_facade');
            $accountsService = $accountsFacade->getPsAccountsService();
        } catch (\PrestaShop\PsAccountsInstaller\Installer\Exception\InstallerException $e) {
            $accountsInstaller = $this->getService('aireviewgenerator.ps_accounts_installer');
            $accountsInstaller->install();
            $accountsFacade = $this->getService('aireviewgenerator.ps_accounts_facade');
            $accountsService = $accountsFacade->getPsAccountsService();
        }

        try {
            Media::addJsDef([
                'contextPsAccounts' => $accountsFacade->getPsAccountsPresenter()
                    ->present($this->name),
            ]);

            // Retrieve the PrestaShop Account CDN
            $this->context->smarty->assign('urlAccountsCdn', $accountsService->getAccountsCdn());

        } catch (Exception $e) {
            $this->context->controller->errors[] = $e->getMessage();
            return '';
        }
        $moduleManager = ModuleManagerBuilder::getInstance()->build();

        if ($moduleManager->isInstalled("ps_eventbus")) {
            $eventbusModule =  \Module::getInstanceByName("ps_eventbus");
            if (version_compare($eventbusModule->version, '1.9.0', '>=')) {

                $eventbusPresenterService = $eventbusModule->getService('PrestaShop\Module\PsEventbus\Service\PresenterService');

                $this->context->smarty->assign('urlCloudsync', "https://assets.prestashop3.com/ext/cloudsync-merchant-sync-consent/latest/cloudsync-cdc.js");
                $entitites = ['info', 'modules', 'themes', 'orders'];
                Media::addJsDef([
                    'contextPsEventbus' => $eventbusPresenterService->expose($this, $entitites)
                ]);
            }
        }

        /**********************
         * PrestaShop Billing *
         * *******************/

        // Load the context for PrestaShop Billing
        $billingFacade = $this->getService('aireviewgenerator.ps_billings_facade');
        $partnerLogo = $this->getLocalPath() . 'views/img/fmm_logo.png';

        // Retrieve the subscritpion for this module
        $subscription = $this->getService('aireviewgenerator.ps_billings_service')->getCurrentSubscription();
        $this->hasSubscription = ($subscription && true == $subscription['success']);
        // PrestaShop Billing
        Media::addJsDef($billingFacade->present([
            'logo' => $partnerLogo,
            'tosLink' => 'https://www.fmemodules.com/en/content/1-terms-conditions',
            'privacyLink' => 'https://www.fmemodules.com/en/content/3-privacy-policy',
            'emailSupport' => 'info@fmemodules.com',
            'currentSubscription' => $subscription,
        ]));
        $shopUuid = $this->getShopKeyId();

        $this->context->smarty->assign([
            'urlBilling' => 'https://unpkg.com/@prestashopcorp/billing-cdc/dist/bundle.js',
        ]);

        $output = $this->context->smarty->fetch($this->local_path.'views/templates/admin/configure.tpl');

        return $output;
    }

    public function getShopKeyId()
    {
        $psService = \Module::getInstanceByName('ps_accounts')
            ->getService('PrestaShop\Module\PsAccounts\Service\PsAccountsService');

        if (method_exists($psService, 'getShopUuid')) {
            return $psService->getShopUuid();
        }

        return $psService->getShopUuidV4();
    }

    /**
     * Create the structure of your form.
     */
    protected function getConfigForm()
    {
        return array(
            'form' => array(
                'legend' => array(
                'title' => $this->l('Settings'),
                'icon' => 'icon-cogs',
                ),
                'input' => array(
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Live mode'),
                        'name' => 'AIREVIEWGENERATOR_LIVE_MODE',
                        'is_bool' => true,
                        'desc' => $this->l('Use this module in live mode'),
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => true,
                                'label' => $this->l('Enabled')
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => false,
                                'label' => $this->l('Disabled')
                            )
                        ),
                    ),
                    array(
                        'col' => 3,
                        'type' => 'text',
                        'prefix' => '<i class="icon icon-envelope"></i>',
                        'desc' => $this->l('Enter a valid email address'),
                        'name' => 'AIREVIEWGENERATOR_ACCOUNT_EMAIL',
                        'label' => $this->l('Email'),
                    ),
                    array(
                        'type' => 'password',
                        'name' => 'AIREVIEWGENERATOR_ACCOUNT_PASSWORD',
                        'label' => $this->l('Password'),
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                ),
            ),
        );
    }

    /**
    * Add the CSS & JavaScript files you want to be loaded in the BO.
    */
    public function hookDisplayBackOfficeHeader()
    {
        if (Tools::getValue('configure') == $this->name) {
            $this->context->controller->addJS($this->_path.'views/js/back.js');
            $this->context->controller->addCSS($this->_path.'views/css/back.css');
        }
    }

    /**
     * Add the CSS & JavaScript files you want to be added on the FO.
     */
    public function hookHeader()
    {
        $this->context->controller->addJS($this->_path.'/views/js/front.js');
        $this->context->controller->addCSS($this->_path.'/views/css/front.css');
    }

    public function hookModuleRoutes()
    {
        return array(
            'module-'.$this->name.'-fmmopenai' => array(
                'controller' => 'fmmopenai',
                'rule' => 'fmmopenai',
                'keywords' => array(),
                'params' => array(
                    'fc' => 'module',
                    'module' => $this->name,
                ),
            )
        );
    }
}
