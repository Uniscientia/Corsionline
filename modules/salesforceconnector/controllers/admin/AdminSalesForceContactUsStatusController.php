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

class AdminSalesForceContactUsStatusController extends ModuleAdminController
{
    public function __construct()
    {
        $this->table = 'wk_salesforce_contact_us_status_mapping';
        $this->className = 'WkSalesForceContactUsStatusMapping';
        $this->bootstrap = true;
        $this->lang = false;
        $this->list_no_link = true;
        $this->context = Context::getContext();
        $this->identifier = 'id';
        parent::__construct();

        $this->fields_list = array(
            'id' => array(
                'title' => $this->trans('ID'),
                'align' => 'left',
                'search' => false,
            ),
            'presta_id_status' => array(
                'title' => $this->trans('Prestashop Contact Us Status'),
                'align' => 'left',
                'callback' => 'prestashopStatus',
                'search' => false,
            ),
            'salesforce_lead_status_id' => array(
                'title' => $this->trans('SalesForce Lead Status Id'),
                'align' => 'left',
                // 'callback' => 'salesforceStatus',
                'search' => false,
            ),
            'salesforce_lead_status' => array(
                'title' => $this->trans('SalesForce Lead Status'),
                'align' => 'left',
                'search' => false,
            ),
        );

        $index = (count($this->_conf) + 1);
        $this->_conf[$index] = $this->trans('Lead created on salesforce successfully.');
    }

    public function initToolbar()
    {
        $this->page_header_toolbar_btn['map_status_btn'] = array(
            'href' => self::$currentIndex . '&add' . $this->table . '&token=' . $this->token,
            'desc' => $this->trans('Change Status Map'),
            'imgclass' => 'edit',
        );
        unset($this->toolbar_btn['new']);
    }

    public function prestashopStatus($ps_id_status)
    {
        switch ($ps_id_status) {
            case 1:
                return $this->trans('Open');
            case 2:
                return $this->trans('Closed');
            case 3:
                return $this->trans('Pending 1');
            case 4:
                return $this->trans('Pending 2');
        }

        return $this->trans('Some technical error');
    }

    /**
     * Function to get all salesforce status from the connected org
     *
     * @return void
     */
    public function getSalesforceStatusMap()
    {
        $query = 'SELECT Id,IsConverted,MasterLabel FROM LeadStatus';
        $leadStatuses = WkSalesForceREST::getSObject($query);
        $leadInfo = array();
        $leadName = array();
        if (isset($leadStatuses) && !empty($leadStatuses)) {
            foreach ($leadStatuses as $key => $leadStatus) {
                // $leadInfo[$leadStatus->Id] = $leadStatus->MasterLabel;
                $leadInfo[$key + 1]['id'] = $leadStatus->Id;
                $leadInfo[$key + 1]['label'] = $leadStatus->MasterLabel;
                $leadName[$leadStatus->Id] = $leadStatus->MasterLabel;
            }
        }


        if (isset($leadInfo)) {
            $this->context->smarty->assign('leadInfo', $leadInfo);
        }
        return $leadName;
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function renderForm()
    {
        $obj_status_map = new WkSalesForceContactUsStatusMapping();
        $sfLeadStatuses = $obj_status_map->getAllStatus();

        $status_map = array();

        foreach ($sfLeadStatuses as $key => $sfLeadStatus) {
            $status_map[$key + 1] = $sfLeadStatus['salesforce_lead_status_id'];
        }
        if ($status_map) {
            $this->context->smarty->assign('status_map', $status_map);
        }
        $this->fields_form = array(
            'submit' => array(
                'title' => $this->trans('Save'),
            )
        );
        $this->getSalesforceStatusMap();
        return parent::renderForm();
    }

    /**
     * Undocumented function
     *
     * @return void
     */
    public function postProcess()
    {

        if (Tools::isSubmit('submit_status_map')) {
            $for_open = Tools::getValue('for_open');
            $for_close = Tools::getValue('for_close');
            $for_pending1 = Tools::getValue('for_pending1');
            $for_pending2 = Tools::getValue('for_pending2');

            $leadName = $this->getSalesforceStatusMap();

            $statusMapping = array(
                '1' => $for_open,
                '2' => $for_close,
                '3' => $for_pending1,
                '4' => $for_pending2
            );

            $statusMapping = json_encode($statusMapping);
            Configuration::updateGlobalValue('WK_SALESFORCE_CONTACTUS_STATUS_MAPPING', $statusMapping);
            $obj_status_map = new WkSalesForceContactUsStatusMapping();
            $obj_status_map->updateSFStatusIdByPSStatusId(1, $for_open, $leadName[$for_open]);
            $obj_status_map->updateSFStatusIdByPSStatusId(2, $for_close, $leadName[$for_close]);
            $obj_status_map->updateSFStatusIdByPSStatusId(3, $for_pending1, $leadName[$for_pending1]);
            $obj_status_map->updateSFStatusIdByPSStatusId(4, $for_pending2, $leadName[$for_pending2]);
        }
        parent::postProcess();
    }
}
