<?php
/**
 * 2007-2021 PrestaShop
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
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright 2007-2021 PrestaShop SA
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 *  International Registered Trademark & Property of PrestaShop SA
 */

/**
 * Class Productlistadding
 */
class Productlistadding extends Module
{

    public function __construct()
    {
        $this->name = 'productlistadding';
        $this->tab = 'front_office_features';
        $this->version = '1.1.2';
        $this->module_key = '29fadcafcbcd8e0bca7a7c9530225680';
        $this->author = 'Evolutive Group';
        $this->need_instance = 0;
        $this->bootstrap = true;
        parent::__construct();
        $this->displayName = $this->l('Add to cart with combination from product list');
        $this->description = $this->l('Allow your customer to chose a combination and add quantity to shopping cart directly from product list');
        $this->confirmUninstall = $this->l('Are you sure you want to uninstall the module?');
        $this->ps_versions_compliancy = array('min' => '1.6', 'max' => _PS_VERSION_);
    }

    /**
     * @return bool
     */
    public function install()
    {
        Configuration::updateValue('PS_SHOW_QUANTITY', 1);
        Configuration::updateValue('PS_SHOW_ADD', 1);
        Configuration::updateValue('PS_SHOW_ATTRIBUTES', 1);
        Configuration::updateValue('PS_SHOW_ONLY_ATTRIBUTE', 1);
        Configuration::updateValue('PS_ANIMATION_TOGGLE_ZOOM', 1);
        Configuration::updateValue('PS_SHOW_HOVER', 1);
        if (!parent::install() || !$this->registerHook('header') || !$this->registerHook('displayProductListReviews') || !$this->registerHook('actionAdminControllerSetMedia')) {
            Tools::clearSmartyCache();
            return false;
        }
        Tools::clearSmartyCache();
        return true;
    }

    /**
     * @return bool
     */
    public function uninstall()
    {
        Configuration::deleteByName('PS_SHOW_QUANTITY');
        Configuration::deleteByName('PS_SHOW_ADD');
        Configuration::deleteByName('PS_SHOW_ATTRIBUTES');
        Configuration::deleteByName('PS_SHOW_ONLY_ATTRIBUTE');
        Configuration::deleteByName('PS_ANIMATION_TOGGLE_ZOOM');
        Configuration::deleteByName('PS_SHOW_HOVER');
        Tools::clearSmartyCache();
        return parent::uninstall();
    }

    public function disable($force_all = false)
    {
        Tools::clearSmartyCache();
        return parent::disable();
    }

    public function enable($force_all = false)
    {
        Tools::clearSmartyCache();
        return parent::enable();
    }

    public function getContent()
    {
        $this->context->controller->addCSS($this->_path . 'views/css/quantity.css');
        $output = '';
        if (Tools::isSubmit('submitForm')) {
            $output .= $this->postProcess();
        }
        $output .= $this->renderForm();
        return $output;
    }

    /**
     * @return HelperForm
     */
    public function initHelperForm()
    {
        $helper = new HelperForm();
        $helper->module = $this;
        $helper->show_toolbar = false;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->default_form_language = $this->context->language->id;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG', 0);
        $helper->identifier = $this->identifier;
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false)
            . '&configure=' . $this->name . '&tab_module=' . $this->tab . '&module_name=' . $this->name;

        return $helper;
    }

    /**
     * @return string
     */
    public function renderForm()
    {
        $helper = $this->initHelperForm();
        $helper->submit_action = 'submitForm';
        $helper->name_controller = 'quantityListForm';
        $fieldsValue = $this->getConfigFieldsValues();
        $helper->tpl_vars = array(
            'fields_value' => $fieldsValue,
        );
        $form = array(
            'form' => array(
                'legend' => array(
                    'title' => $this->l('configure', 'productlistadding'),
                    'icon' => 'icon-cogs',
                ),
                'input' => array(
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Display the add to cart button ?', 'productlistadding'),
                        'name' => 'show_add',
                        'form_group_class' => 'add_button_toggle',
                        'is_bool' => true,
                        'col' => '5',
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Display the add to cart button only on product that not have features ?', 'productlistadding'),
                        'name' => 'show_only_attribute',
                        'form_group_class' => 'add_button',
                        'is_bool' => true,
                        'col' => '5',
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Toggle a zoom animation when mouse hover the add to cart button ?', 'productlistadding'),
                        'name' => 'animation_toggle_zoom',
                        'form_group_class' => 'add_button',
                        'is_bool' => true,
                        'col' => '5',
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Display an input quantity besides the add to cart button ?', 'productlistadding'),
                        'name' => 'show_quantity',
                        'form_group_class' => 'add_button',
                        'is_bool' => true,
                        'col' => '5',
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Display the combination selector above the add to cart button ?', 'productlistadding'),
                        'name' => 'show_attributes',
                        'is_bool' => true,
                        'col' => '5',
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Display attributes, quantity input and add to cart button on product card hover ?', 'productlistadding'),
                        'name' => 'show_hover',
                        'is_bool' => true,
                        'col' => '5',
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Enabled'),
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('Disabled'),
                            ),
                        ),
                    ),

                ),
                'submit' => array(
                    'title' => $this->l('Save'),
                ),
            ),
        );
        $helperHtml = $helper->generateForm(array($form));
        return $helperHtml;
    }

    /**
     * @return array
     */
    public function getConfigFieldsValues()
    {
        return array(
            'show_quantity' => Configuration::get('PS_SHOW_QUANTITY'),
            'show_attributes' => Configuration::get('PS_SHOW_ATTRIBUTES'),
            'show_only_attribute' => Configuration::get('PS_SHOW_ONLY_ATTRIBUTE'),
            'show_add' => Configuration::get('PS_SHOW_ADD'),
            'animation_toggle_zoom' => Configuration::get('PS_ANIMATION_TOGGLE_ZOOM'),
            'show_hover' => Configuration::get('PS_SHOW_HOVER'),
        );
    }

    public function postProcess()
    {
        $show_quantity = (int) Tools::getValue('show_quantity');
        $show_attributes = (int) Tools::getValue('show_attributes');
        $show_only_attribute = (int) Tools::getValue('show_only_attribute');
        $show_add = (int) Tools::getValue('show_add');
        $animation_toggle_zoom = (int) Tools::getValue('animation_toggle_zoom');
        $show_hover = (int) Tools::getValue('show_hover');
        Configuration::updateValue('PS_SHOW_QUANTITY', $show_quantity);
        Configuration::updateValue('PS_SHOW_ATTRIBUTES', $show_attributes);
        Configuration::updateValue('PS_SHOW_ONLY_ATTRIBUTE', $show_only_attribute);
        Configuration::updateValue('PS_SHOW_ADD', $show_add);
        Configuration::updateValue('PS_ANIMATION_TOGGLE_ZOOM', $animation_toggle_zoom);
        Configuration::updateValue('PS_SHOW_HOVER', $show_hover);
        Tools::clearSmartyCache();
        return $this->displayConfirmation($this->l('Successfully saved settings'));
    }

    public function getInfoProducts()
    {
        $available_products = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('SELECT p.id_product, ps.minimal_quantity FROM ' . _DB_PREFIX_ . 'product p LEFT JOIN `' . _DB_PREFIX_ . 'product_shop` ps ON ps.`id_product` = p.`id_product` WHERE ps.id_shop = ' . (int) $this->context->shop->id);
        $infoProducts = array();

        foreach ($available_products as $product) {
            /* get stock info */
            $total_qte = 0;
            $quantityProducts = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
                SELECT product_attribute_shop.`id_product_attribute`,
					IFNULL(stock.quantity, 0) as quantity, pa.`minimal_quantity`
                FROM `' . _DB_PREFIX_ . 'product_attribute` pa
				' . Shop::addSqlAssociation('product_attribute', 'pa') . '
				' . Product::sqlStock('pa', 'pa') . '
                WHERE pa.`id_product` = ' . (int) $product['id_product'] . '
                GROUP BY id_product_attribute');
            if (empty($quantityProducts)) {
                $quantity = Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
			SELECT  quantity
			FROM ' . _DB_PREFIX_ . 'stock_available
			WHERE id_product = ' . (int) $product['id_product'] . '
			AND id_shop =' . (int) $this->context->shop->id);
                $total_qte = (int) $quantity;
                $infoProducts[$product['id_product']]['0']['quantity'] = $quantity;
                $infoProducts[$product['id_product']]['0']['minimal_quantity'] = (int) $product['minimal_quantity'];
            } else {
                foreach ($quantityProducts as $row) {
                    $total_qte += (int) $row['quantity'];
                    $infoProducts[$product['id_product']][$row['id_product_attribute']]['quantity'] = $row['quantity'];
                    $infoProducts[$product['id_product']][$row['id_product_attribute']]['minimal_quantity'] = (int) $row['minimal_quantity'];
                }
            }
            $infoProducts[$product['id_product']]['total_qte'] = $total_qte;
            /* get combinations info */
            $combinations = $this->getCombinations((int) $product['id_product']);
            $infoProducts[$product['id_product']]['info'] = $combinations;
        }

        return $infoProducts;
    }

    /**
     * get product combinations
     */
    protected function getCombinations($id_product)
    {
        $combinations = array();
        $attributesGroups = array();
        $product = new Product((int) $id_product);
        $attributes_groups = $product->getAttributesGroups($this->context->language->id);
        $attributes = array();
        if (is_array($attributes_groups) && $attributes_groups) {
            foreach ($attributes_groups as $row) {
                $attributes[$row['id_product_attribute']]['attributes'][] = (int) $row['id_attribute'];
            }
            foreach ($attributes as $id_product_attribute => $att) {
                $attribute_list = '';
                foreach ($att['attributes'] as $id_attribute) {
                    $attribute_list .= '' . (int) $id_attribute . ',';
                }
                $attribute_list = rtrim($attribute_list, ',');
                $attributes[$id_product_attribute]['list'] = $attribute_list;
                $combinations[$id_product_attribute]['liste'] = $attribute_list;
            }
            $attributesGroups['combinations'] = $combinations;
        }
        return $attributesGroups;
    }

    protected function assignAttributesGroups($product)
    {
        $colors = array();
        $groups = array();
        $combinations = array();
        $this->product = $product;
        $attributes_groups = $product->getAttributesGroups($this->context->language->id);
        if (is_array($attributes_groups) && !empty($attributes_groups)) {
            foreach ($attributes_groups as $row) {
                // Color management
                if (isset($row['is_color_group']) && $row['is_color_group'] && (isset($row['attribute_color']) && $row['attribute_color']) || (file_exists(_PS_COL_IMG_DIR_ . $row['id_attribute'] . '.jpg'))) {
                    $colors[$row['id_attribute']]['value'] = $row['attribute_color'];
                    $colors[$row['id_attribute']]['name'] = $row['attribute_name'];
                    if (!isset($colors[$row['id_attribute']]['attributes_quantity'])) {
                        $colors[$row['id_attribute']]['attributes_quantity'] = 0;
                    }
                    $colors[$row['id_attribute']]['attributes_quantity'] += (int) $row['quantity'];
                }
                if (!isset($groups[$row['id_attribute_group']])) {
                    $groups[$row['id_attribute_group']] = array(
                        'group_name' => $row['group_name'],
                        'name' => $row['public_group_name'],
                        'group_type' => $row['group_type'],
                        'default' => -1,
                    );
                }
                $groups[$row['id_attribute_group']]['attributes'][$row['id_attribute']] = $row['attribute_name'];
                if ($row['default_on'] && $groups[$row['id_attribute_group']]['default'] == -1) {
                    $groups[$row['id_attribute_group']]['default'] = (int) $row['id_attribute'];
                }
                if (!isset($groups[$row['id_attribute_group']]['attributes_quantity'][$row['id_attribute']])) {
                    $groups[$row['id_attribute_group']]['attributes_quantity'][$row['id_attribute']] = 0;
                }
                $groups[$row['id_attribute_group']]['attributes_quantity'][$row['id_attribute']] += (int) $row['quantity'];
                $combinations[$row['id_product_attribute']]['attributes_values'][$row['id_attribute_group']] = $row['attribute_name'];
                $combinations[$row['id_product_attribute']]['attributes'][] = (int) $row['id_attribute'];
                $combinations[$row['id_product_attribute']]['price'] = (float) Tools::convertPriceFull($row['price'], null, Context::getContext()->currency, false);

                $combinations[$row['id_product_attribute']]['ecotax'] = (float) $row['ecotax'];
                $combinations[$row['id_product_attribute']]['weight'] = (float) $row['weight'];
                $combinations[$row['id_product_attribute']]['quantity'] = (int) $row['quantity'];
                $combinations[$row['id_product_attribute']]['reference'] = $row['reference'];
                $combinations[$row['id_product_attribute']]['unit_impact'] = Tools::convertPriceFull($row['unit_price_impact'], null, Context::getContext()->currency, false);
                $combinations[$row['id_product_attribute']]['minimal_quantity'] = $row['minimal_quantity'];
                if ($row['available_date'] != '0000-00-00' && Validate::isDate($row['available_date'])) {
                    $combinations[$row['id_product_attribute']]['available_date'] = $row['available_date'];
                    $combinations[$row['id_product_attribute']]['date_formatted'] = Tools::displayDate($row['available_date']);
                } else {
                    $combinations[$row['id_product_attribute']]['available_date'] = $combinations[$row['id_product_attribute']]['date_formatted'] = '';
                }
            }

            // wash attributes list (if some attributes are unavailables and if allowed to wash it)
            if (!Product::isAvailableWhenOutOfStock($product->out_of_stock) && Configuration::get('PS_DISP_UNAVAILABLE_ATTR') == 0) {
                foreach ($groups as &$group) {
                    foreach ($group['attributes_quantity'] as $key => &$quantity) {
                        if ($quantity <= 0) {
                            unset($group['attributes'][$key]);
                        }
                    }
                }
                foreach ($colors as $key => $color) {
                    if ($color['attributes_quantity'] <= 0) {
                        unset($colors[$key]);
                    }
                }
            }
            foreach ($combinations as $id_product_attribute => $comb) {
                $attribute_list = '';
                foreach ($comb['attributes'] as $id_attribute) {
                    $attribute_list .= '\'' . (int) $id_attribute . '\',';
                }
                $attribute_list = rtrim($attribute_list, ',');
                $combinations[$id_product_attribute]['list'] = $attribute_list;
            }

            $this->context->smarty->assign(array(
                'groups' => $groups,
                'colors' => (count($colors)) ? $colors : false,
                'combinations' => $combinations,
            ));
        }
        $this->context->smarty->assign(array(
            'groups' => $groups,
        ));
    }

    public function hookHeader($param)
    {
        $this->context->controller->addCSS($this->_path . 'views/css/quantity.css');
        $this->context->controller->addJqueryPlugin('fancybox');
        $button = '';
        $error_stock = $this->l('out of stock.');
        $error_combination = $this->l('Product available with other options.');
        if (version_compare(_PS_VERSION_, '1.7.0', '>=') === true) {
            $this->context->controller->addJS($this->_path . 'views/js/frontv7.js');
            $button = $this->l('Add to cart');
        } else {
            $error_combination = addslashes($this->l('Product available with other options.'));
            $this->context->controller->addJS($this->_path . 'views/js/frontv6.js');
        }
        if ((int) Configuration::get('PS_SHOW_ATTRIBUTES') == 1) {
            $this->context->controller->addCSS($this->_path . 'views/css/attributes.css');
        }
        $config_fields = $this->getConfigFieldsValues();
        $page = $this->context->link->getPageLink('cart');
        $products = $this->getInfoProducts();
        $img_col_dir = _THEME_COL_DIR_;
        Media::addJsDef(array('static_token' => Tools::getToken(false), 'products' => $products, 'error_stock' => $error_stock, 'error_combination' => $error_combination, 'page' => $page, 'button' => $button, 'config_fields' => $config_fields, 'img_col_dir' => $img_col_dir,'api_url_listadding' => $this->context->link->getModuleLink($this->name, 'api')));
    }

    public function hookActionAdminControllerSetMedia()
    {
        if (Tools::getValue('module_name') == $this->name || Tools::getValue('configure') == $this->name) {
            $this->context->controller->addJS($this->_path . 'views/js/back.js');
        }
    }

    /**
     * @param $params
     */
    public function hookDisplayProductListReviews($params)
    {
        if ((int) Configuration::get('PS_SHOW_ATTRIBUTES') == 1) {
            $this->context->controller->addCSS($this->_path . 'views/css/attributes.css');
        }
        if (_PS_VERSION_ >= '1.7.0') {
            $productId = (int) $params['product']['id'];
        } else {
            $productId = (int) $params['product']['id_product'];
        }
        $product = new Product((int) $productId);
        $this->assignAttributesGroups($product);

        $this->context->smarty->assign(
            array(
                'product' => $params['product'],
                'id_product' => $productId,
                'col_img_dir' => _PS_COL_IMG_DIR_,
                'col_theme_dir' => _THEME_COL_DIR_,
                'show_attributes' => (int) Configuration::get('PS_SHOW_ATTRIBUTES'),
                'show_quantity' => (int) Configuration::get('PS_SHOW_QUANTITY'),
                'configure_quantity' => (int) Configuration::get('PS_CONFIGURE_QUANTITY'),
                'is_stock_management' => Configuration::get('PS_STOCK_MANAGEMENT'),
                'show_only_attribute' => Configuration::get('PS_SHOW_ONLY_ATTRIBUTE'),
                'show_add' => Configuration::get('PS_SHOW_ADD'),
                'animation_toggle_zoom' => Configuration::get('PS_ANIMATION_TOGGLE_ZOOM'),
                'show_hover' => Configuration::get('PS_SHOW_HOVER'),
            )
        );
        if (_PS_VERSION_ >= '1.7.0') {
            return $this->display(__FILE__, 'hookDisplayProductListReviews.tpl');
        } else {
            return $this->display(__FILE__, 'hookDisplayProductListReviewsV6.tpl');
        }
    }
}
