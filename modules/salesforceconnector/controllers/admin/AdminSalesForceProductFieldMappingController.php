<?php

/**
 * Prestashop Salesforce Connector
 * 
 * @category   Connector
 * @package    AdminSalesForceProductFieldMapping
 * @subpackage SalesForceConnector
 * @author     Webkul software private limited <support@webkul.com>
 * @copyright  2010 Webkul software, Inc. All rights reserved.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @version    v3.2
 * @link       Technical Support:  Forum - https://webkul.uvdesk.com/
 **/

class AdminSalesForceProductFieldMappingController extends ModuleAdminController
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

        $productMapp = new WkSalesForceProductsMapping();
        $this->context->smarty->assign(
            array(
                'WK_SALESFORCE_PRODUCT_FIELD_MAP' =>
                $productMapp->getFieldsMap(Configuration::get('PS_LANG_DEFAULT'))
            )
        );

        if (Tools::getValue('productFieldMap') == 1) {
            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $ps_fields_list = $productMapp->getProductsFieldsMap(Configuration::get('PS_LANG_DEFAULT'));

                if ($ps_fields_list) {
                    $sf_field_list = $productMapp->getSalesForceProductList();
                    if ($sf_field_list) {
                        $this->context->smarty->assign(
                            array(
                                'ps_fields_list' => $ps_fields_list,
                                'sf_field_list' => $sf_field_list,
                                'productFieldMap' => 1,
                            )
                        );
                    } else {
                        $this->errors[] = $this->trans('SalesForce Product Fields list not found.');
                    }
                } else {
                    $this->errors[] = $this->trans('Prestashop Product Fields list not found.');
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
        $productMapp = new WkSalesForceProductsMapping();
        if (Tools::isSubmit('submit_product_field_map')) {
            $psField = Tools::getValue('ps_field');
            $sfField = Tools::getValue('sf_field');

            if ($psField && $sfField) {
                $isMapFound = $productMapp->getProductMapBySfField($sfField);
                if ($isMapFound) {
                    $this->errors[] = $this->trans('Map for this salesforce product field already exist. Please select another combination.');
                } else {
                    $productMapp->saveProductStatusMap($psField, $sfField);
                    Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceProductFieldMapping') . '&conf=3');
                }
            } else {
                $this->errors[] = $this->trans('Please select Prestashop and SalesForce Field.');
            }
        } elseif (Tools::getValue('delete_field_map') == 1) {
            $sfField = Tools::getValue('sf_field');

            if ($sfField) {
                $deleted = $productMapp->deleteProductMapBySfField($sfField);
                if ($deleted) {
                    Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceProductFieldMapping') . '&conf=1');
                } else {
                    $this->errors[] = $this->trans('There is some error.');
                }
            } else {
                $this->errors[] = $this->trans('We do not found details for this map.');
            }
        }
    }
}
