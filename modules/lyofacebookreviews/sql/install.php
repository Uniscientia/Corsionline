<?php
/**
 * 2011-2020 JUML69
 *
 *  @author    JUML69 <contact@lyondev.fr>
 *  @copyright 2011-2020 JUML69
 *  @license   One Domain Licence
 *  @version   Release:1.0.0
 */

$sql = array();

$sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'lyoFacebookReviews` (
    `id_lyoFacebookReviews` int(11) NOT NULL AUTO_INCREMENT,
    `created_time` datetime,
    `recommendation_type` varchar(255),
    `review_text` text,
    `reviewer` varchar(255),
    `rating` tinyInt(1),
    `reviewer_picture` tinytext,
    PRIMARY KEY  (`id_lyoFacebookReviews`)
) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8;';

foreach ($sql as $query) {
    if (Db::getInstance()->execute($query) == false) {
        return false;
    }
}
