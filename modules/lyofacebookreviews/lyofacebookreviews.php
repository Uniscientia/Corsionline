<?php
/**
 * 2011-2020 JUML69
 *
 *  @author    JUML69 <contact@lyondev.fr>
 *  @copyright 2011-2020 JUML69
 *  @license   One Domain Licence
 *  @version   Release:1.0.0
 */

if (! defined('_PS_VERSION_')) {
    exit();
}

require_once _PS_MODULE_DIR_ . 'lyofacebookreviews/classes/LyoFacebookReviews.php';
class Lyofacebookreviews extends Module
{

    protected $config_form = false;

    public function __construct()
    {
        $this->name = 'lyofacebookreviews';
        $this->tab = 'advertising_marketing';
        $this->version = '1.0.4';
        $this->author = 'LyonDev';
        $this->need_instance = 0;
        $this->module_key = '108d3f3b417f916cec7c40fdb604a93f';


        /**
         * Set $this->bootstrap to true if your module is compliant with bootstrap (PrestaShop 1.6)
         */
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Reviews of Your Facebook page');
        $this->description = $this->l('Module that shows facebook reviews of a page');

        $this->ps_versions_compliancy = array(
            'min' => '1.6',
            'max' => _PS_VERSION_
        );
    }

    public function install()
    {
        Configuration::updateValue('LYOFACEBOOK_IS_SHOW_HOME', true);
        Configuration::updateValue('LYOFACEBOOK_IS_SHOW_LEFT', true);
        Configuration::updateValue('LYOFACEBOOK_IS_SHOW_BOTTOM', true);

        return parent::install() && $this->installMenu() && $this->registerHook('displayHeader') && $this->registerHook('displayHome') && $this->registerHook('displayLeftColumn') && $this->registerHook('displayFooter') && $this->installSql();
    }
    public function installSql_1_0_2()
    {
        if (!include(dirname(__FILE__) . '/sql/upgrade_1_0_2.php')) {
            return false;
        }
        Configuration::updateValue("LYOFACEBOOK_REFRESH_DATE", 0);
        return true;
    }
    public function installMenu()
    {
        $tab = new Tab();

        foreach (Language::getLanguages(false) as $lang) {
            $tab->name[$lang['id_lang']] = $this->l('LyoFacebookReviews');
        }

        $tab->class_name = 'LyoFacebookReviews';
        $tab->id_parent = 0;
        $tab->module = $this->name;
        $tab->add();
        $tab = new Tab();
        foreach (Language::getLanguages(false) as $lang) {
            $tab->name[$lang['id_lang']] = $this->l('Settings');
        }
        $tab->class_name = 'LyoFacebookSettings';
        $tab->id_parent = Tab::getIdFromClassName('LyoFacebookReviews');
        $tab->module = $this->name;
        $tab->active = false;
        $tab->add();

        return true;
    }
    public function uninstall()
    {
        Configuration::deleteByName('LYOFACEBOOK_REFRESH_DATE');
        Configuration::deleteByName('LYOFACEBOOK_PAGE_ACCESS_TOKEN');
        Configuration::deleteByName('LYOFACEBOOK_IS_SHOW_HOME');
        Configuration::deleteByName('LYOFACEBOOK_IS_SHOW_LEFT');
        Configuration::deleteByName('LYOFACEBOOK_IS_SHOW_BOTTOM');

        return parent::uninstall();
    }

    public function installSql()
    {
        if (! (include(dirname(__FILE__) . '/sql/install.php'))) {
            return false;
        }
        return true;
    }

    public function hookHeader()
    {
        $this->context->controller->addJS($this->_path . "/vendors/carousel/owl.carousel.lyo.min.js");
        $this->context->controller->addCSS($this->_path . '/vendors/carousel/owl.carousel.css');
        $this->context->controller->addCSS($this->_path . '/vendors/carousel/owl.theme.css');

        $this->context->controller->addJS($this->_path . "/views/js/lyoFacebookReviews.js");
        $this->context->controller->addCSS($this->_path . '/views/css/lyoFacebookReviews.css');

        if (version_compare(_PS_VERSION_, '1.7', '<')) {
            $this->context->controller->addCSS("https://fonts.googleapis.com/icon?family=Material+Icons");
        }
    }

    protected function getPicture($id){
        $graph_url = "https://graph.facebook.com/" . $id . "/picture?redirect=false&access_token=" . Configuration::get("LYOFACEBOOK_PAGE_ACCESS_TOKEN");

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $graph_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $output = curl_exec($ch);
        curl_close($ch);

        $results = json_decode($output, true);

        return $results['data']['url'];
    }
    protected function getData( $graph_url){
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $graph_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $output = curl_exec($ch);
        curl_close($ch);

        $results = json_decode($output, true);

        return $results;
    }
    protected function hydrateData($data){
      
        foreach ($data['data'] as $result) {
            $rating = new LyoFacebookReviewsRatings();
            $rating->hydrate($result);
            $rating->review_text = base64_encode($result['review_text']);
            if( $result['reviewer']['id']){
                $picture = $this->getPicture($result['reviewer']['id']);
                if(!empty($picture)){
                    $rating->reviewer_picture=$picture;
                }
            }
           

            if(!empty($result['reviewer'])){
                $rating->reviewer=$result['reviewer']['name'];
            }
          
          
           $rating->save();
          
          /*  $sql="insert into ps_lyoFacebookReviews (review_text) VALUES ('".base64_encode($result['review_text'])."')";
            Db::getInstance()->execute($sql); */
        }
    }
    protected function updateRatings()
    {
        $graph_url = "https://graph.facebook.com/me/ratings?access_token=" . Configuration::get("LYOFACEBOOK_PAGE_ACCESS_TOKEN");
        $isFirst=true;


        while ( $results = $this->getData($graph_url)){
            if($isFirst){
                LyoFacebookReviewsRatings::truncate();
                $isFirst=false;
            }
            $this->hydrateData($results);
            if(!empty($results['paging']['next'])){
                $graph_url = $results['paging']['next'];
            }else{
                $graph_url=null;
            }
        }



        return true;
    }

    protected function getRatings()
    {

        $results = LyoFacebookReviewsRatings::getRand();
        foreach($results as &$result){
            $result['review_text'] = base64_decode( $result['review_text']);
        }
        return $results;
    }

    public function hookHome($hookName = null, array $configuration = [], $nbItems = 3)
    {
        $ratings = $this->getRatings();
        $this->smarty->assign('ratings', $ratings);
        $this->smarty->assign('minRating', 1);
        $this->smarty->assign('nbItems', $nbItems);

        return $this->display(__FILE__, 'lyoFacebookHomeReviews.tpl');
    }

    public function hookLeftColumn($hookName = null, array $configuration = [], $nbItems = 1)
    {
        return $this->hookHome(null, [], $nbItems);
    }

    public function hookFooter($hookName = null, array $configuration = [], $nbItems = 1)
    {
        return $this->hookHome(null, [], $nbItems);
    }

    public function getContent()
    {
        $output="";
        /**
         * If values have been submitted in the form, process.
         */
        if (((bool) Tools::isSubmit('submitLyofacebookreviewsToken')) == true) {
           $output= $this->postProcessToken();
        }
        if (((bool) Tools::isSubmit('submitLyofacebookreviewsHooks')) == true) {
          $output=  $this->postProcessHooks();
        }

        if (Tools::getValue('action')=="refresh") {
          $this->updateRatings();
        }
        $configViews = null;
        $this->context->smarty->assign('module_dir', $this->_path);
        $output .= $this->context->smarty->fetch($this->local_path . 'views/templates/admin/configure.tpl');



        $is_logged = Configuration::get("LYOFACEBOOK_PAGE_ACCESS_TOKEN");

        if (! empty($is_logged)) {
            $getRatingsButton = $this->context->smarty->fetch($this->local_path . 'views/templates/admin/getRatings.tpl');
            $configViews = $this->renderConfigViewsForm();
        }
        return $output . $this->renderForm() . $getRatingsButton . $configViews;
    }

    protected function renderConfigViewsForm()
    {
        $helper = new HelperForm();

        $helper->show_toolbar = false;
        $helper->table = _DB_PREFIX_ . 'configuration';
        $helper->module = $this;
        $helper->default_form_language = $this->context->language->id;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG', 0);

        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submitLyofacebookreviewsHooks';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false) . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');

        $helper->tpl_vars = array(
            'fields_value' => $this->getConfigViewsFormValues(), /* Add values for your inputs */
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );

        return $helper->generateForm(array(
            $this->getConfigViewsForm()
        ));
    }

    /**
     * Create the form that will be displayed in the configuration of your module.
     */
    protected function renderForm()
    {
        $helper = new HelperForm();

        $helper->show_toolbar = false;
        $helper->table = _DB_PREFIX_ . 'configuration';
        $helper->module = $this;
        $helper->default_form_language = $this->context->language->id;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG', 0);

        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submitLyofacebookreviewsToken';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false) . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');

        $helper->tpl_vars = array(
            'fields_value' => $this->getConfigFormValues(), /* Add values for your inputs */
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );

        return $helper->generateForm(array(
            $this->getConfigForm()
        ));
    }

    /**
     * Create the structure of your form.
     */
    protected function getConfigForm()
    {
        Media::addJsDef(array(
            'ajaxrequest' => Context::getContext()->link->getAdminLink('LyoFacebookSettings', true) . '&ajax=1&action=addData'
        ));
        return array(
            'form' => array(
                'legend' => array(
                    'title' => $this->l('2) Access Token'),
                    'icon' => 'icon-cogs'
                ),
                'input' => array(

                    array(
                        'type' => 'text',
                        'label' => $this->l('ACCESS TOKEN'),
                        'name' => 'LYOFACEBOOK_PAGE_ACCESS_TOKEN',
                        'required' => true
                    )
                ),
                'submit' => array(
                    'title' => $this->l('Save')
                )
            )
        );
    }

    protected function getConfigViewsForm()
    {
        return array(
            'form' => array(
                'legend' => array(
                    'title' => '3) ' . $this->l('Config views'),
                    'icon' => 'icon-cogs'
                ),
                'input' => array(

                    array(
                        'type' => 'switch',
                        'label' => $this->l('Show Home'),
                        'name' => 'LYOFACEBOOK_IS_SHOW_HOME',
                        'is_bool' => true,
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
                        )
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Show Left Column'),
                        'name' => 'LYOFACEBOOK_IS_SHOW_LEFT',
                        'is_bool' => true,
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
                        )
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Show Bottom'),
                        'name' => 'LYOFACEBOOK_IS_SHOW_BOTTOM',
                        'is_bool' => true,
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
                        )
                    )
                ),
                'submit' => array(
                    'title' => $this->l('Save')
                )
            )
        );
    }

    /**
     * Set values for the inputs.
     */
    protected function getConfigFormValues()
    {
        return array(
            'LYOFACEBOOK_PAGE_ACCESS_TOKEN' => Configuration::get('LYOFACEBOOK_PAGE_ACCESS_TOKEN')
        );
    }

    protected function getConfigViewsFormValues()
    {
        return array(
            'LYOFACEBOOK_IS_SHOW_HOME' => Configuration::get('LYOFACEBOOK_IS_SHOW_HOME'),
            'LYOFACEBOOK_IS_SHOW_LEFT' => Configuration::get('LYOFACEBOOK_IS_SHOW_LEFT'),
            'LYOFACEBOOK_IS_SHOW_BOTTOM' => Configuration::get('LYOFACEBOOK_IS_SHOW_BOTTOM')
        );
    }

    /**
     * Save form data.
     */
    protected function postProcessToken()
    {
        $form_values = $this->getConfigFormValues();

        foreach (array_keys($form_values) as $key) {
            Configuration::updateValue($key, Tools::getValue($key));
        }
        return $this->displayConfirmation($this->l('The settings have been updated.'));

    }

    /**
     * Save form data.
     */
    protected function postProcessHooks()
    {
        $view_form_values = $this->getConfigViewsFormValues();

        foreach (array_keys($view_form_values) as $key) {
            Configuration::updateValue($key, Tools::getValue($key));

            switch ($key) {
                case "LYOFACEBOOK_IS_SHOW_HOME":
                    if (Tools::getValue($key) == true) {
                        $this->registerHook('displayHome');
                    } else {
                        $this->unregisterHook('displayHome');
                    }
                    break;
                case "LYOFACEBOOK_IS_SHOW_LEFT":
                    if (Tools::getValue($key) == true) {
                        $this->registerHook('displayLeftColumn');
                    } else {
                        $this->unregisterHook('displayLeftColumn');
                    }
                    break;
                case "LYOFACEBOOK_IS_SHOW_BOTTOM":
                    if (Tools::getValue($key) == true) {
                        $this->registerHook('displayFooter');
                    } else {
                        $this->unregisterHook('displayFooter');
                    }
                    break;
            }
        }
        return $this->displayConfirmation($this->l('The settings have been updated.'));

    }
}
