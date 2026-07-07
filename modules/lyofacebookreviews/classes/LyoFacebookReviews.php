<?php
/**
 * 2011-2020 JUML69
 *
 *  @author    JUML69 <contact@lyondev.fr>
 *  @copyright 2011-2020 JUML69
 *  @license   One Domain Licence
 *  @version   Release:1.0.0
 */

class LyoFacebookReviewsRatings extends ObjectModel
{

    public $id;

    public $created_time;

    public $recommendation_type;

    public $review_text;

    public $rating;

    /**
     *
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'lyoFacebookReviews',
        'primary' => 'id_lyoFacebookReviews',
        'fields' => array(
            'created_time' => array(
                'type' => self::TYPE_STRING,
                'lang' => false
            ),
            'recommendation_type' => array(
                'type' => self::TYPE_STRING,
                'lang' => false,
                'size' => 255
            ),
            'review_text' => array(
                'type' => self::TYPE_HTML,
             
                'lang' => false
            ),
            'reviewer' => array(
                'type' => self::TYPE_STRING,
                'validate' => 'isString',
                'lang' => false
            )
            ,
            'rating' => array(
                'type' => self::TYPE_INT,
                'lang' => false
            ),
            'reviewer_picture' => array(
                'type' => self::TYPE_STRING
            )
        )

    );
    public function setReview_text($data){
        $this->review_text = base64_encode($data);
    }
    public function getReview_text(){
        return base64_decode($this->review_text);
    }
    public static function truncate()
    {
        $query = 'TRUNCATE ' . _DB_PREFIX_ . 'lyoFacebookReviews';
        if (Db::getInstance()->execute($query) == false) {
            return false;
        }
        return true;
    }

    public static function getRand()
    {
        $query = 'select * from ' . _DB_PREFIX_ . 'lyoFacebookReviews where review_text <> "" order by RAND() limit 0,10';

        return Db::getInstance()->executeS($query);
    }
}
