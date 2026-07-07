<?php

/**
 * Prestashop Salesforce Connector
 * 
 * @category   Connector
 * @package    AdminSalesForceCustomerFieldMapping
 * @subpackage SalesForceConnector
 * @author     Webkul software private limited <support@webkul.com>
 * @copyright  2010 Webkul software, Inc. All rights reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @version    v3.2
 * @link       Technical Support:  Forum - https://webkul.uvdesk.com/
 **/

class AdminSalesForceCustomerFieldMappingController extends ModuleAdminController
{
    public function __construct()
    {
        $this->table = '';
        $this->className = '';
        $this->bootstrap = true;
        parent::__construct();
    }

    public function initContent()
    {
        $this->initToolbar();
        $this->display = '';
        $this->content .= $this->renderForm();

        $this->context->smarty->assign(array(
            'content' => $this->content,
        ));
        parent::initContent();
    }

    public function renderForm()
    {
        $sfTokenData = Configuration::get('WK_SALESFORCE_TOKEN_DATA');
        $sfTokenData = json_decode($sfTokenData);

        $customerMapp = new WkSalesForceCustomerMapping();
        $this->context->smarty->assign(
            array(
                'WK_SALESFORCE_CUSTOMER_FIELD_MAP' =>
                $customerMapp->getFieldsMap(Configuration::get('PS_LANG_DEFAULT')),
                'WK_SALESFORCE_CUSTOMER_ACCOUNT_FIELD_MAP' =>
                $customerMapp->getAccountFieldsMap(Configuration::get('PS_LANG_DEFAULT'))
            )
        );

        if (Tools::getValue('customerFieldMap') == 1) {
            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $ps_fields_list = $customerMapp->getCustomersFieldsMap(Configuration::get('PS_LANG_DEFAULT'));

                if ($ps_fields_list) {
                    $sf_field_list = $customerMapp->getSalesForceContactList();
                    if ($sf_field_list) {
                        $this->context->smarty->assign(
                            array(
                                'ps_fields_list' => $ps_fields_list,
                                'sf_field_list' => $sf_field_list,
                                'customerFieldMap' => 1,
                            )
                        );
                    } else {
                        $this->errors[] = $this->trans('SalesForce Contact Fields list not found.');
                    }
                } else {
                    $this->errors[] = $this->trans('Prestashop Customer Fields list not found.');
                }
            } else {
                $this->errors[] = $this->trans('Connected to Your salesforce Org first.');
            }
        }

        if (Tools::getValue('customerAccountFieldMap') == 1) {
            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $ps_fields_list = $customerMapp->getCustomersAccountFieldsMap(Configuration::get('PS_LANG_DEFAULT'));

                if ($ps_fields_list) {
                    $sf_field_list = $customerMapp->getSalesForceAccountList();
                    if ($sf_field_list) {
                        $this->context->smarty->assign(
                            array(
                                'ps_fields_list' => $ps_fields_list,
                                'sf_field_list' => $sf_field_list,
                                'customerAccountFieldMap' => 1,
                            )
                        );
                    } else {
                        $this->errors[] = $this->trans('SalesForce account Fields list not found.');
                    }
                } else {
                    $this->errors[] = $this->trans('Prestashop Customer Fields list not found.');
                }
            } else {
                $this->errors[] = $this->trans('Connected to Your salesforce Org first.');
            }
        }

        $this->fields_form = array(
            'submit' => array(
                'title' => $this->trans('Save'),
                'name' => 'apisettings',
            ),
        );


        return parent::renderForm();
    }

    public function postProcess()
    {
        $customerMapp = new WkSalesForceCustomerMapping();
        if (Tools::isSubmit('submit_customer_field_map')) {
            $psField = Tools::getValue('ps_field');
            $sfField = Tools::getValue('sf_field');

            if ($psField && $sfField) {
                $isMapFound = $customerMapp->getCustomerMapBySfField($sfField);
                if ($isMapFound) {
                    $this->errors[] = $this->trans('Map for this salesforce customer field already exist. Please select another combination.');
                } else {
                    $customerMapp->saveCustomerStatusMap($psField, $sfField);
                    Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceCustomerFieldMapping') . '&conf=3');
                }
            } else {
                $this->errors[] = $this->trans('Please select Prestashop and SalesForce Field.');
            }
        } elseif (Tools::isSubmit('submit_customer_account_field_map')) {
            $psField = Tools::getValue('ps_account_field');
            $sfField = Tools::getValue('sf_account_field');

            if ($psField && $sfField) {
                $isMapFound = $customerMapp->getCustomerAccountMapBySfField($sfField);

                if ($isMapFound) {
                    $this->errors[] = $this->trans('Map for this salesforce customer field already exist. Please select another combination.');
                } else {
                    $customerMapp->saveCustomerAccountStatusMap($psField, $sfField);
                    Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceCustomerFieldMapping') . '&conf=3');
                }
            } else {
                $this->errors[] = $this->trans('Please select Prestashop and SalesForce Field.');
            }
        } elseif (Tools::getValue('delete_field_map') == 1) {
            $sfField = Tools::getValue('sf_field');

            if ($sfField) {
                $deleted = $customerMapp->deleteCustomerMapBySfField($sfField);
                if ($deleted) {
                    Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceCustomerFieldMapping') . '&conf=1');
                } else {
                    $this->errors[] = $this->trans('There is some error.');
                }
            } else {
                $this->errors[] = $this->trans('We do not found details for this map.');
            }
        } elseif (Tools::getValue('delete_account_field_map') == 1) {
            $sfField = Tools::getValue('sf_field');

            if ($sfField) {
                $deleted = $customerMapp->deleteCustomerAccountMapBySfField($sfField);
                if ($deleted) {
                    Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceCustomerFieldMapping') . '&conf=1');
                } else {
                    $this->errors[] = $this->trans('There is some error.');
                }
            } else {
                $this->errors[] = $this->trans('We do not found details for this map.');
            }
        }
    }
}
