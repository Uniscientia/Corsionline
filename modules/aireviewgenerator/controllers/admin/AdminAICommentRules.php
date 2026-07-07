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

include_once(dirname(__FILE__) . '/../../models/AiCommentModel.php');
class AdminAICommentRulesController extends ModuleAdminController
{
    protected $auction_status = array();

    public function __construct()
    {
        $this->table = 'aicomment_rules';
        $this->className = 'AiRulesModel';
        $this->identifier = 'id_ai_rule';
        $this->lang = false;
        $this->deleted = false;
        $this->colorOnBackground = false;
        $this->bootstrap = true;
        $this->show_form_cancel_button = true;

        parent::__construct();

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

    public function initContent()
    {
        parent::initContent();
        $id_aireviewgenerator_rule = Tools::getValue('id_aireviewgenerator_rule');
            
        $this->context->smarty->assign('languages', $this->context->controller->getLanguages());

        $url = $this->context->link->getAdminLink('AdminAICommentRules', true);
        $this->context->smarty->assign('action_url', $url);
        $action = Tools::getValue('action');
        if ($action == 'searchProducts') {
            $this->searchProducts();
            exit();
        }
        
        if ((Tools::isSubmit('submitAddrestrictcustomergroup') == 1 && $id_aireviewgenerator_rule) || (Tools::isSubmit('submitAddrestrictcustomergroup') == 1)) {
            $this->saveAiRule();
            $model = new AiCommentModel();
            $all_rules = $model->getAllRules();
            $this->context->smarty->assign('all_rules', $all_rules);

            $this->content =
            $this->context->smarty->fetch(_PS_MODULE_DIR_.'aireviewgenerator/views/templates/admin/commentrules.tpl');
            $this->context->smarty->assign(array(
                'content' => $this->content,
            ));
            $this->confirmations[] = $this->trans('Data submitted successfully.', [], 'Admin.Notifications.Success');
            return true;


        } else if (Tools::isSubmit('addnewrule') == 1) {
            $all_categories = Category::getSimpleCategories($this->context->language->id);
            $this->context->smarty->assign(array(
                'all_categories' => $all_categories,
            ));
        
            $this->content =
            $this->context->smarty->fetch(_PS_MODULE_DIR_.'aireviewgenerator/views/templates/admin/newrules.tpl');
            $this->context->smarty->assign(array(
                'content' => $this->content,
            ));
        } else {
            $model = new AiCommentModel();
            $all_rules = $model->getAllRules();
            $this->context->smarty->assign('all_rules', $all_rules);
            $this->content =
            $this->context->smarty->fetch(_PS_MODULE_DIR_.'aireviewgenerator/views/templates/admin/commentrules.tpl');
            $this->context->smarty->assign(array(
                'content' => $this->content,
            ));
        }
        if (Tools::isSubmit('editrule') == 1) {
            $id_aireviewgenerator_rule = Tools::getValue('id_aireviewgenerator_rule');
            $this->editAiRule($id_aireviewgenerator_rule);
            $all_categories = Category::getSimpleCategories($this->context->language->id);
            $this->context->smarty->assign(array(
                'all_categories' => $all_categories,
            ));

            $this->content =
            $this->context->smarty->fetch(_PS_MODULE_DIR_.'aireviewgenerator/views/templates/admin/newrules.tpl');
            $this->context->smarty->assign(array(
                'content' => $this->content,
            ));
            return true;
        }
        if (Tools::isSubmit('deleterule') == 1) {
            $id_aireviewgenerator_rule = Tools::getValue('id_aireviewgenerator_rule');
            $model = new AiCommentModel();
            $delete_rule = $model->deleteRule($id_aireviewgenerator_rule);
            $this->confirmations[] = $this->trans('Data submitted Deleted.', [], 'Admin.Notifications.Success');
            $model = new AiCommentModel();
            $all_rules = $model->getAllRules();
            $this->context->smarty->assign('all_rules', $all_rules);
            $this->content =
            $this->context->smarty->fetch(_PS_MODULE_DIR_.'aireviewgenerator/views/templates/admin/commentrules.tpl');
            $this->context->smarty->assign(array(
                'content' => $this->content,
            ));
            return true;
        }
    }

    public function editAiRule($id_aireviewgenerator_rule) {
        $model = new AiCommentModel();
        $getRule = $model->getRuleById($id_aireviewgenerator_rule);
        foreach ($getRule as $key => $value) {

            $id_aireviewgenerator_rule = $value['id_aireviewgenerator_rule'];
            $title = $value['title'];
            $active = $value['active'];
            $min_rate = $value['min_rate'];
            $max_rate = $value['max_rate'];
            $min_word = $value['min_word'];
            $max_word = $value['max_word'];
            $review_lang = $value['review_lang'];
            $customer_only = $value['customer_only'];
            $keywords = $value['keywords'];
            $prompt = $value['prompt'];
            $start_date = $value['start_date'];
            $total_review = $value['total_review'];
            $end_date = $value['end_date'];

            $rule_type = $value['rule_type'];
            $rule_value = $value['rule_value'];
            $selected_cat = array();
            $selected_products = array();
            if ($rule_type == 'category') {
                $selected_cat = explode(',', $rule_value);
            }
            if ($rule_type == 'product') {
                $rule_value = explode(',', $rule_value);
                foreach ($rule_value as $key => $value) {
                    $key = $key;
                    $p_rule = new Product($value, false, $this->context->language->id);
                    $cover_img = Product::getCover($p_rule->id);
                    if (!is_array($cover_img)) {
                        $cover_img = Product::getCover($p_rule->id);
                    }
                    $p_rule->id_image = $cover_img['id_image'];
                    $selected_products[] = $p_rule;
                }
            }



            $this->context->smarty->assign('selected_products', $selected_products);
            $this->context->smarty->assign('selected_cat', $selected_cat);
            //assign here 
            $this->context->smarty->assign('id_aireviewgenerator_rule', $id_aireviewgenerator_rule);
            $this->context->smarty->assign('title', $title);
            $this->context->smarty->assign('active', $active);
            $this->context->smarty->assign('min_rate', $min_rate);
            $this->context->smarty->assign('max_rate', $max_rate);
            $this->context->smarty->assign('min_word', $min_word);
            $this->context->smarty->assign('max_word', $max_word);
            $this->context->smarty->assign('review_lang', $review_lang);
            $this->context->smarty->assign('customer_only', $customer_only);
            $this->context->smarty->assign('keywords', $keywords);
            $this->context->smarty->assign('prompt', $prompt);
            $this->context->smarty->assign('start_date', $start_date);
            $this->context->smarty->assign('total_review', $total_review);
            $this->context->smarty->assign('end_date', $end_date);
            $this->context->smarty->assign('comment_rule_type', $rule_type);
            $this->context->smarty->assign('rule_value', $rule_value);
        }
    }

    public function saveAiRule() {
        $comment_rule_products = Tools::getValue('related_products');
        $comment_rule_value = Tools::getValue('comment_rule_value');
        $comment_rule_type = Tools::getValue('comment_rule_type');
        $id_aireviewgenerator_rule = Tools::getValue('id_aireviewgenerator_rule');
        $title = Tools::getValue('title');
        $active = Tools::getValue('active');
        $min_rate = Tools::getValue('min_rate');
        $max_rate = Tools::getValue('max_rate');
        $customer_only = Tools::getValue('customer_only');
        $keywords = Tools::getValue('keywords');
        $prompt = Tools::getValue('prompt');
        $min_word = Tools::getValue('min_word');
        $max_word = Tools::getValue('max_word');
        $review_lang = Tools::getValue('review_lang');
        $start_date = Tools::getValue('start_date');
        $total_review = Tools::getValue('total_review');
        $end_date = Tools::getValue('end_date');

        $category = Tools::getValue('category');
        if ($comment_rule_type == 'product') {
            $comment_rule_products = implode(",", $comment_rule_products);
            $comment_rule_value = $comment_rule_products;
        }
        if ($comment_rule_type == 'category') {
            $category = implode(",", $category);
            $comment_rule_value = $category;
        }

        if ($id_aireviewgenerator_rule) {
            $model = new AiCommentModel();
            $addrules = $model->updateRuleData($id_aireviewgenerator_rule, $title, $active, $min_rate, $max_rate, $customer_only, $keywords, $total_review, $start_date, $end_date, $comment_rule_type, $comment_rule_value, $prompt, $min_word, $max_word, $review_lang);
        } else {
            $model = new AiCommentModel();
            $addrules = $model->addRuleData($title, $active, $min_rate, $max_rate, $customer_only, $keywords, $total_review, $start_date, $end_date, $comment_rule_type, $comment_rule_value, $prompt, $min_word, $max_word, $review_lang);
        }
    }

    protected function searchProducts()
    {
        $query = Tools::getValue('q', false);
        if (!$query || $query == '' || Tools::strlen($query) < 1) {
            die(json_encode($this->l('Found Nothing.')));
        }

        if ($pos = strpos($query, ' (ref:')) {
            $query = Tools::substr($query, 0, $pos);
        }

        $excludeIds = Tools::getValue('excludeIds', false);
        if ($excludeIds && $excludeIds != 'NaN') {
            $excludeIds = implode(',', array_map('intval', explode(',', $excludeIds)));
        } else {
            $excludeIds = '';
        }

        $forceJson = Tools::getValue('forceJson', false);
        $disableCombination = Tools::getValue('disableCombination', false);
        $excludeVirtuals = (bool) Tools::getValue('excludeVirtuals', true);
        $exclude_packs = (bool) Tools::getValue('exclude_packs', true);

        $context = Context::getContext();

        $sql = 'SELECT p.`id_product`, pl.`link_rewrite`, p.`reference`,pl.`name`, image_shop.`id_image` id_image,
        il.`legend`, p.`cache_default_attribute`
                FROM `' . _DB_PREFIX_ . 'product` p
                ' . Shop::addSqlAssociation('product', 'p') . '
                LEFT JOIN `' . _DB_PREFIX_ . 'product_lang`
                pl ON (pl.id_product = p.id_product AND pl.id_lang = ' .
                (int) $context->language->id . Shop::addSqlRestrictionOnLang('pl') . ')
                LEFT JOIN `' . _DB_PREFIX_ . 'image_shop` image_shop
                    ON (image_shop.`id_product` =
                        p.`id_product` AND image_shop.cover=1 AND image_shop.id_shop=' . (int) $context->shop->id . ')
                LEFT JOIN `' . _DB_PREFIX_ . 'image_lang` il ON (image_shop.`id_image` =
                    il.`id_image` AND il.`id_lang` = ' . (int) $context->language->id . ')
                WHERE (pl.name LIKE \'%' . pSQL($query) . '%\' OR p.reference LIKE \'%' . pSQL($query) . '%\')' .
            (!empty($excludeIds) ? ' AND p.id_product NOT IN (' . $excludeIds . ') ' : ' ') .
            ($excludeVirtuals ? 'AND NOT EXISTS (SELECT 1 FROM `' .
                _DB_PREFIX_ . 'product_download` pd WHERE (pd.id_product = p.id_product))' : '') .
            ($exclude_packs ? 'AND (p.cache_is_pack IS NULL OR p.cache_is_pack = 0)' : '') .
            ' GROUP BY p.id_product';

        $items = Db::getInstance()->executeS($sql);
        if ($items && ($disableCombination || $excludeIds)) {
            $results = array();
            foreach ($items as $item) {
                if (!$forceJson) {
                    $item['name'] = str_replace('|', '&#124;', $item['name']);
                    $results[] = trim($item['name']) .
                    (!empty($item['reference']) ? ' (ref: ' . $item['reference'] . ')' : '') . '|' .
                    (int) $item['id_product'];
                } else {
                    $cover = Product::getCover($item['id_product']);
                    $results[] = array(
                        'id' => $item['id_product'],
                        'name' => $item['name'] .
                        (!empty($item['reference']) ? ' (ref: ' . $item['reference'] . ')' : ''),
                        'ref' => (!empty($item['reference']) ? $item['reference'] : ''),
                        'image' => str_replace(
                            'http://',
                            Tools::getShopProtocol(),
                            $context->link->getImageLink(
                                $item['link_rewrite'],
                                (($item['id_image']) ? $item['id_image'] : $cover['id_image']),
                                $this->getCompleteName('home')
                            )
                        ),
                    );
                }
            }

            if (!$forceJson) {
                echo implode("\n", $results);
            } else {
                echo json_encode($results);
            }
        } elseif ($items) {
            // packs
            $results = array();
            foreach ($items as $item) {
                // check if product have combination
                if (Combination::isFeatureActive() && $item['cache_default_attribute']) {
                    $sql = 'SELECT pa.`id_product_attribute`, pa.`reference`, ag.`id_attribute_group`,
                    pai.`id_image`, agl.`name` AS group_name, al.`name` AS attribute_name,
                                a.`id_attribute`
                            FROM `' . _DB_PREFIX_ . 'product_attribute` pa
                            ' . Shop::addSqlAssociation('product_attribute', 'pa') . '
                            LEFT JOIN `' . _DB_PREFIX_ .
                            'product_attribute_combination` pac ON pac.`id_product_attribute` =
                            pa.`id_product_attribute`
                            LEFT JOIN `' . _DB_PREFIX_ .
                            'attribute` a ON a.`id_attribute` = pac.`id_attribute`
                            LEFT JOIN `' . _DB_PREFIX_ .
                            'attribute_group` ag ON ag.`id_attribute_group` = a.`id_attribute_group`
                            LEFT JOIN `' . _DB_PREFIX_ .
                            'attribute_lang` al ON (a.`id_attribute` = al.`id_attribute` AND al.`id_lang` = ' .
                            (int) $context->language->id . ')
                            LEFT JOIN `' . _DB_PREFIX_ .
                            'attribute_group_lang` agl ON (ag.`id_attribute_group` =
                                agl.`id_attribute_group` AND agl.`id_lang` = ' . (int) $context->language->id . ')
                            LEFT JOIN `' . _DB_PREFIX_ .
                            'product_attribute_image` pai ON pai.`id_product_attribute` = pa.`id_product_attribute`
                            WHERE pa.`id_product` = ' .
                            (int) $item['id_product'] . '
                            GROUP BY pa.`id_product_attribute`, ag.`id_attribute_group`
                            ORDER BY pa.`id_product_attribute`';

                    $combinations = Db::getInstance()->executeS($sql);
                    if (!empty($combinations)) {
                        foreach ($combinations as $k => $combination) {
                            $k = $k;
                            $cover = Product::getCover($item['id_product']);
                            $results[$combination['id_product_attribute']]['id'] = $item['id_product'];
                            $results[$combination['id_product_attribute']]['id_product_attribute'] =
                            $combination['id_product_attribute'];
                            !empty($results[$combination['id_product_attribute']]['name']) ?
                            $results[$combination['id_product_attribute']]['name'] .=
                            ' ' . $combination['group_name'] . '-' . $combination['attribute_name']
                            : $results[$combination['id_product_attribute']]['name'] =
                            $item['name'] . ' ' . $combination['group_name'] . '-' . $combination['attribute_name'];
                            if (!empty($combination['reference'])) {
                                $results[$combination['id_product_attribute']]['ref'] =
                                $combination['reference'];
                            } else {
                                $results[$combination['id_product_attribute']]['ref'] =
                                !empty($item['reference']) ? $item['reference'] : '';
                            }
                            if (empty($results[$combination['id_product_attribute']]['image'])) {
                                $results[$combination['id_product_attribute']]['image'] =
                                str_replace(
                                    'http://',
                                    Tools::getShopProtocol(),
                                    $context->link->getImageLink(
                                        $item['link_rewrite'],
                                        (($combination['id_image']) ? $combination['id_image'] : $cover['id_image']),
                                        $this->getCompleteName('home')
                                    )
                                );
                            }
                        }
                    } else {
                        $results[] = array(
                            'id' => $item['id_product'],
                            'name' => $item['name'],
                            'ref' => (!empty($item['reference']) ? $item['reference'] : ''),
                            'image' => str_replace(
                                'http://',
                                Tools::getShopProtocol(),
                                $context->link->getImageLink(
                                    $item['link_rewrite'],
                                    $item['id_image'],
                                    $this->getCompleteName('home')
                                )
                            ),
                        );
                    }
                } else {
                    $results[] = array(
                        'id' => $item['id_product'],
                        'name' => $item['name'],
                        'ref' => (!empty($item['reference']) ? $item['reference'] : ''),
                        'image' => str_replace(
                            'http://',
                            Tools::getShopProtocol(),
                            $context->link->getImageLink(
                                $item['link_rewrite'],
                                $item['id_image'],
                                $this->getCompleteName('home')
                            )
                        ),
                    );
                }
            }
            echo json_encode(array_values($results));
        } else {
            echo json_encode(array());
        }
    }

    public function getCompleteName($name)
    {
        $theme_name = Context::getContext()->shop->theme_name;
        $name_without_theme_name = str_replace(
            array('_' . $theme_name, $theme_name . '_'),
            '',
            $name
        );
        //check if the theme name is already in $name if yes only return $name
        if (strstr($name, $theme_name) && ImageType::getByNameNType($name, 'products')) {
            return $name;
        } elseif (ImageType::getByNameNType(
            $name_without_theme_name . '_' . $theme_name,
            'products'
        )) {
            return $name_without_theme_name . '_' . $theme_name;
        } elseif (ImageType::getByNameNType(
            $theme_name . '_' . $name_without_theme_name,
            'products'
        )) {
            return $theme_name . '_' . $name_without_theme_name;
        } else {
            return $name_without_theme_name . '_default';
        }
    }
}
