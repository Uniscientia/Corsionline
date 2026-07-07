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

include_once(dirname(__FILE__) . '/../../vendor/autoload.php');

use PrestaShop\PrestaShop\Core\Addon\Module\ModuleManagerBuilder;
include_once(dirname(__FILE__) . '/../../models/AiCommentModel.php');
class AdminAICommentBillingController extends ModuleAdminController
{
    protected $auction_status = array();
    protected $config_form = false;
    public $container;

    public function __construct()
    {
        $this->name = 'aireviewgenerator';
        $this->table = 'aicomment_billing';
        $this->className = 'AiRulesModel';
        $this->identifier = 'id_ai_rule';
        $this->lang = false;
        $this->deleted = false;
        $this->colorOnBackground = false;
        $this->bootstrap = true;
        $this->show_form_cancel_button = true;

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
        $this->bulk_actions = array(
            'delete' => array(
                'text' => $this->l('Delete selected'),
                'confirm' => $this->l('Delete selected items?'),
            ),
        );

        if (Shop::isFeatureActive()) {
            Shop::addTableAssociation(
                $this->table,
                ['type' => 'shop']
            );
        }
    }

    public function getLocalPath() {
        return _PS_ROOT_DIR_.'/modules/aireviewgenerator/controllers/admin';
    }

    public function initContent()
    {
        parent::initContent();

        $url = $this->context->link->getAdminLink('AdminAICommentRules', true);
        $this->context->smarty->assign('action_url', $url);
        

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

        $this->content =
        $this->context->smarty->fetch(_PS_MODULE_DIR_.'aireviewgenerator/views/templates/admin/commentbilling.tpl');
        $this->context->smarty->assign(array(
            'content' => $this->content,
        ));
    }

    public function getService($serviceName)
    {
        return $this->container->getService($serviceName);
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
}
