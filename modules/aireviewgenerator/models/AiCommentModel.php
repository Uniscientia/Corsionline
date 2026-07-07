<?php
/**
 * FMM Advancefaqs Module
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * @author    FMM Modules
 * @copyright FMM Modules
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * @category   FMM Modules
 * @package    APP
 */

class AiCommentModel
{
    public $id_aireviewgenerator_rule;
    public $title;
    public $active;
    public $min_rate;
    public $max_rate;
    public $customer_only;
    public $keywords;
    public $total_review;
    public $start_date;
    public $end_date;
    public $rule_type;
    public $rule_value;
    public $prompt;
    public $min_word;
    public $max_word;
    public $review_lang;
    
    public static function addRuleData($title, $active, $min_rate, $max_rate, $customer_only, $keywords, $total_review, $start_date, $end_date, $rule_type, $rule_value, $prompt, $min_word, $max_word, $review_lang)
    {
        return Db::getInstance()->insert('aireviewgenerator_rules',array(
            'title'=>pSQL($title),
            'active'=>pSQL($active), 
            'min_rate'=>pSQL($min_rate), 
            'max_rate'=>pSQL($max_rate), 
            'customer_only'=>pSQL($customer_only), 
            'keywords'=>pSQL($keywords), 
            'total_review'=>pSQL($total_review), 
            'start_date'=>pSQL($start_date), 
            'end_date'=>pSQL($end_date), 
            'rule_type'=>pSQL($rule_type), 
            'rule_value'=>pSQL($rule_value),
            'min_rate'=>pSQL($min_rate),
            'prompt'=>pSQL($prompt),
            'min_word'=>pSQL($min_word),
            'max_word'=>pSQL($max_word),
            'review_lang'=>pSQL($review_lang),
        ));
    }

    public static function updateRuleData($id_aireviewgenerator_rule, $title, $active, $min_rate, $max_rate, $customer_only, $keywords, $total_review, $start_date, $end_date, $rule_type, $rule_value, $prompt, $min_word, $max_word, $review_lang)
    {
        return Db::getInstance()->update('aireviewgenerator_rules',array(
            'title'=>pSQL($title),
            'active'=>pSQL($active), 
            'min_rate'=>pSQL($min_rate), 
            'max_rate'=>pSQL($max_rate), 
            'customer_only'=>pSQL($customer_only), 
            'keywords'=>pSQL($keywords), 
            'total_review'=>pSQL($total_review), 
            'start_date'=>pSQL($start_date), 
            'end_date'=>pSQL($end_date), 
            'rule_type'=>pSQL($rule_type), 
            'rule_value'=>pSQL($rule_value),
            'min_rate'=>pSQL($min_rate),
            'prompt'=>pSQL($prompt),
            'min_word'=>pSQL($min_word),
            'max_word'=>pSQL($max_word),
            'review_lang'=>pSQL($review_lang)
        ), 'id_aireviewgenerator_rule = '.pSQL((int)$id_aireviewgenerator_rule));
    }

    public static function getAllRules() {
        $sql = true;
        $sql = Db::getInstance()->executeS('
            SELECT *
            FROM `'._DB_PREFIX_.'aireviewgenerator_rules`');

        return $sql;
    }

    public static function getRuleById($id) {
        $sql = new DbQuery();
        $sql->select('*');
        $sql->from('aireviewgenerator_rules');
        $sql->where('id_aireviewgenerator_rule = '.(int)$id);
        return Db::getInstance()->executeS($sql);

    }

    public static function deleteRule($id) {
        $sql = 'DELETE FROM '._DB_PREFIX_.'aireviewgenerator_rules WHERE `id_aireviewgenerator_rule` = '.pSQL($id);
        return Db::getInstance()->execute($sql);

    }

    public static function getLastCommet($id) {
        $sql = new DbQuery();
        $sql->select('*');
        $sql->from('aireviewgenerator_comments');
        $sql->where('id_aireviewgenerator_rule = '.(int)$id);
        return Db::getInstance()->executeS($sql);

    }

    public static function addCustomerComment($id_product, $id_customer, $id_guest, $title, $content, $customer_name, $grade, $validate, $deleted, $date_add) {
        return Db::getInstance()->insert('product_comment',array(
            'id_product'=>pSQL($id_product),
            'id_customer'=>pSQL($id_customer), 
            'id_guest'=>pSQL($id_guest), 
            'title'=>pSQL($title), 
            'content'=>pSQL($content), 
            'customer_name'=>pSQL($customer_name), 
            'grade'=>pSQL($grade), 
            'validate'=>pSQL($validate), 
            'deleted'=>pSQL($deleted), 
            'date_add'=>pSQL($date_add)
        ));
    }

    public static function updateCommetData($id_aireviewgenerator_rule, $id_comment, $date) {
        return Db::getInstance()->insert('aireviewgenerator_comments',array(
            'id_aireviewgenerator_rule'=>pSQL($id_aireviewgenerator_rule),
            'id_comment'=>pSQL($id_comment),
            'date'=>pSQL($date)
        ));
    }

    public static function updateCompletedReview($id_aireviewgenerator_rule, $completed_review) {
        $completed_review = $completed_review+1;
        return Db::getInstance()->update('aireviewgenerator_rules', array('completed_review'=>pSQL($completed_review)), 'id_aireviewgenerator_rule = '.pSQL((int)$id_aireviewgenerator_rule));
    }

    public static function getAllReviews() {
        $sql = true;
        $sql = Db::getInstance()->executeS('
            SELECT *
            FROM `'._DB_PREFIX_.'aireviewgenerator_comments`');

        return $sql;
    }

    public static function getPrestaReviewsById($id) {
        $sql = new DbQuery();
        $sql->select('*');
        $sql->from('product_comment');
        $sql->where('id_product_comment = '.(int)$id);
        return Db::getInstance()->getRow($sql);
    }
}
