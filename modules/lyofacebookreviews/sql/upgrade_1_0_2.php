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

$sql[] = 'ALTER TABLE `' . _DB_PREFIX_ . 'lyoFacebookReviews` ADD `reviewer_picture` TINYTEXT NULL AFTER `rating`;';

foreach ($sql as $query) {
    if (Db::getInstance()->execute($query) == false) {
        return false;
    }
}
