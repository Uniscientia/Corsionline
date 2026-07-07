<?php

/**
 * 2010-2022 Webkul.
 *
 * NOTICE OF LICENSE
 *
 * All right is reserved,
 * Please go through this link for complete license : https://store.webkul.com/license.html
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade this module to newer
 * versions in the future. If you wish to customize this module for your
 * needs please refer to https://store.webkul.com/customisation-guidelines/ for more information.
 *
 *  @author    Webkul IN <support@webkul.com>
 *  @copyright 2010-2022 Webkul IN
 *  @license   https://store.webkul.com/license.html
 */

class WkSalesForceContactUsStatusMapping extends ObjectModel
{
    public $id;
    public $presta_id_status;
    public $salesforce_lead_status_id;
    public $date_add;
    public $date_upd;

    public static $definition = array(
        'table' => 'wk_salesforce_contact_us_status_mapping',
        'primary' => 'id',
        'fields' => array(
            'presta_id_status' => array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt', 'required' => true),
            'salesforce_lead_status_id' => array('type' => self::TYPE_STRING, 'required' => true),
            'salesforce_lead_status' => array('type' => self::TYPE_STRING, 'required' => true),
            'date_add' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat', 'required' => false),
            'date_upd' => array('type' => self::TYPE_DATE, 'validate' => 'isDateFormat', 'required' => false)
        )
    );

    // public function getSalesForceStatusTextById($status_id)
    // {
    //     if ($status_id == 1) {
    //         return 'Open - Not Contacted';
    //     } elseif ($status_id == 2) {
    //         return 'Closed - Converted';
    //     } elseif ($status_id == 3) {
    //         return 'Working - Contacted';
    //     } elseif ($status_id == 4) {
    //         return 'Closed - Not Converted';
    //     }

    //     return false;
    // }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function getAllStatus()
    {
        return DB::getInstance()->executeS('SELECT salesforce_lead_status_id FROM `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_status_mapping`');
    }

    /**
     * Undocumented function
     *
     * @param [type] $psIdStatus presta staus id
     * 
     * @return void
     */
    public static function getInfoByPSIdStatus($psIdStatus)
    {
        return DB::getInstance()->getRow(
            'SELECT * FROM `' . _DB_PREFIX_ . 'wk_salesforce_contact_us_status_mapping`
            WHERE `presta_id_status` = ' . (int) $psIdStatus
        );
    }

    /**
     * Function for updating salesforce lead in mapping table
     *
     * @param [type] $psIdStatus     prestashop status id
     * @param [type] $sfLeadStatusId salesforce status id
     * @param [type] $label          salesforce status Label
     * 
     * @return void
     */
    public function updateSFStatusIdByPSStatusId($psIdStatus, $sfLeadStatusId, $label)
    {

        return DB::getInstance()->update(
            'wk_salesforce_contact_us_status_mapping',
            array('salesforce_lead_status_id' => pSQL($sfLeadStatusId), 'salesforce_lead_status' => $label),
            '`presta_id_status` = ' . (int) $psIdStatus
        );
    }
}
