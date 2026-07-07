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
class AdminAICommentListController extends ModuleAdminController
{
    protected $auction_status = array();

    public function __construct()
    {
        $this->table = 'aicomment_list';
        $this->className = 'AiRulesModel';
        $this->identifier = 'id_ai_list';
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

        $model = new AiCommentModel();
        $all_reviews = $model->getAllReviews();
        $moduleName = 'productcomments';
        $adminConfigurationUrl = $this->context->link->getAdminLink('AdminModules', true). '&configure=' . urlencode($moduleName);
        
        $final_reviews = array();
        if ($all_reviews) {
            foreach ($all_reviews as $key => $value) {
                $id_aireviewgenerator_comment = $value['id_aireviewgenerator_comment'];
                $id_aireviewgenerator_rule = $value['id_aireviewgenerator_rule'];
                $id_comment = $value['id_comment'];
                $date = $value['date'];
                $presta_review = $model->getPrestaReviewsById($id_comment);
                $id_product = $presta_review['id_product'];
                $pname = Product::getProductName($id_product);

                $presta_review['product_name'] = $pname;
                $is_review = $model->getPrestaReviewsById($id_comment);
                if (isset($is_review) and $is_review != false) {
                    $final_reviews[] = $presta_review;
                }
            }
        }

        $this->context->smarty->assign(array(
            'final_reviews' => $final_reviews,
            'adminConfigurationUrl' => $adminConfigurationUrl,
        ));
       
        $this->content =
        $this->context->smarty->fetch(_PS_MODULE_DIR_.'aireviewgenerator/views/templates/admin/commentlist.tpl');
        $this->context->smarty->assign(array(
            'content' => $this->content,
        ));
    }
}
