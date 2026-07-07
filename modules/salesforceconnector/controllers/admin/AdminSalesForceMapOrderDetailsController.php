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

class AdminSalesForceMapOrderDetailsController extends ModuleAdminController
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

        $objOrderMapping = new WkSalesForceOrdersMapping();
        $this->context->smarty->assign(
            array(
                'WK_SALESFORCE_ORDER_STATUS_MAP' =>
                $objOrderMapping->getOrderStatusMap(Configuration::get('PS_LANG_DEFAULT')),
                'default_apyment_method' => Configuration::get('WK_SALESFORCE_DEFAULT_PAYMENT_METHOD'), 'WK_SALESFORCE_ORDER_FIELD_MAP' => $objOrderMapping->getFieldsMap(Configuration::get('PS_LANG_DEFAULT'))
            )
        );

        $defaultCarrier = Configuration::get('WK_SALESFORCE_DEFAULT_SHIPPING_METHOD');
        if ($defaultCarrier) {
            $obj_carrier = new Carrier($defaultCarrier);
            $this->context->smarty->assign('defaultCarrier', $obj_carrier->name);
        }


        if (Tools::getValue('changeOrderStatusMap') == 1) {
            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $ps_status_list = OrderState::getOrderStates(Configuration::get('PS_LANG_DEFAULT'));
                $already_mapped = Configuration::get('WK_SALESFORCE_ORDER_STATUS_MAP');
                $already_mapped_decode = json_decode($already_mapped, true);
                $create_array = array();
                $i = 0;
                if (is_array($already_mapped_decode))
                    foreach ($already_mapped_decode as $key => $value) {
                        $create_array[$i] = $value['ps_status'];
                        $i++;
                    }
                foreach ($ps_status_list as $key => $value) {

                    if (in_array($value['id_order_state'], $create_array)) {
                        unset($ps_status_list[$key]);
                    }
                }

                if ($ps_status_list) {
                    $sf_status_list = $objOrderMapping->getSalesForceStatusList();
                    if ($sf_status_list) {
                        $this->context->smarty->assign(
                            array(
                                'ps_status_list' => $ps_status_list,
                                'sf_status_list' => $sf_status_list,
                                'changeOrderStatusMap' => 1,
                            )
                        );
                    } else {
                        $this->errors[] = $this->trans('SalesForce order status list not found.');
                    }
                } else {
                    $this->errors[] = $this->trans('Prestashop order status list not found.');
                }
            } else {
                $this->errors[] = $this->trans('Connected to Your salesforce Org first.');
            }
        } elseif (Tools::getValue('change_default_shipping_method') == 1) {
            $carrier_list = Carrier::getCarriers(
                Configuration::get('PS_LANG_DEFAULT'),
                true,
                false,
                false,
                null,
                Carrier::ALL_CARRIERS
            );

            if ($carrier_list) {
                $this->context->smarty->assign('carrier_list', $carrier_list);
            }
            $this->context->smarty->assign('change_default_shipping_method', 1);
        } elseif (Tools::getValue('change_default_payment_method') == 1) {
            // $payment_method_list = PaymentModule::getInstalledPaymentModules();
            $paymentModules = PaymentModule::getInstalledPaymentModules();

            if ($paymentModules) {
                foreach ($paymentModules as $key => $payments) {
                    $moduleObj = Module::getInstanceByName($payments['name']);
                    if ($moduleObj) {
                        $paymentModules[$key]['displayname'] = $moduleObj->displayName;
                        $paymentModules[$key]['name'] = $moduleObj->name;
                    }
                }
            }

            if ($paymentModules) {
                $this->context->smarty->assign('payment_method_list', $paymentModules);
            }
            $this->context->smarty->assign('change_default_payment_method', 1);
        } elseif (Tools::getValue('changeOrderFieldMap') == 1) {
            if (isset($sfTokenData->access_token) && $sfTokenData->access_token) {
                $ps_fields_list = $objOrderMapping->getOrdersFieldsMap(Configuration::get('PS_LANG_DEFAULT'));

                if ($ps_fields_list) {
                    $sf_field_list = $objOrderMapping->getSalesForceOrderList();
                    if ($sf_field_list) {
                        $this->context->smarty->assign(
                            array(
                                'ps_fields_list' => $ps_fields_list,
                                'sf_field_list' => $sf_field_list,
                                'changeOrderFieldMap' => 1,
                            )
                        );
                    } else {
                        $this->errors[] = $this->trans('SalesForce Order Fields list not found.');
                    }
                } else {
                    $this->errors[] = $this->trans('Prestashop Order Fields list not found.');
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

        $objOrderMapping = new WkSalesForceOrdersMapping();
        if (Tools::isSubmit('submit_status_map')) {
            $psStatus = Tools::getValue('ps_status');
            $sfStatus = Tools::getValue('sf_status');

            if ($psStatus && $sfStatus) {
                $isMapFound = $objOrderMapping->getOrderStatusMapBySfStatus($sfStatus);
                if ($isMapFound) {
                    $this->errors[] = $this->trans('Map for this salesforce order state already exist. Please select another combination.');
                } else {
                    $objOrderMapping->saveOrderStatusMap($psStatus, $sfStatus);
                    Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceMapOrderDetails') . '&conf=3');
                }
            } else {
                $this->errors[] = $this->trans('Please select Prestashop and SalesForce status.');
            }
        } elseif (Tools::isSubmit('submit_default_carrier')) {
            $defaultCarrier = Tools::getValue('defaultCarrier');

            if ($defaultCarrier) {
                Configuration::updateGlobalValue('WK_SALESFORCE_DEFAULT_SHIPPING_METHOD', $defaultCarrier);
                Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceMapOrderDetails') . '&conf=3');
            } else {
                $this->errors[] = $this->trans('Please select carrier.');
            }
        } elseif (Tools::isSubmit('submit_default_payment_method')) {
            $default_payment_method = Tools::getValue('default_payment_method');

            $paymentModules = PaymentModule::getInstalledPaymentModules();
            foreach ($paymentModules as $payment_method) {

                if ($payment_method['name'] == $default_payment_method) {
                    $moduleObj = Module::getInstanceByName($payment_method['name']);
                    // $payment_method.displayname;
                    Configuration::updateGlobalValue('WK_SALESFORCE_DEFAULT_PAYMENT_METHOD', $moduleObj->displayName);
                }
            }

            if ($default_payment_method) {
                // Configuration::updateGlobalValue('WK_SALESFORCE_DEFAULT_PAYMENT_METHOD', $default_payment_method);
                Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceMapOrderDetails') . '&conf=3');
            } else {
                $this->errors[] = $this->trans('Please select payment method.');
            }
        } elseif (Tools::getValue('delete_status_map') == 1) {
            $sfStatus = Tools::getValue('sf_status');

            if ($sfStatus) {
                $deleted = $objOrderMapping->deleteOrderStatusMapBySfStatus($sfStatus);
                if ($deleted) {
                    Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceMapOrderDetails') . '&conf=1');
                } else {
                    $this->errors[] = $this->trans('There is some error.');
                }
            } else {
                $this->errors[] = $this->trans('We do not found details for this map.');
            }
        } elseif (Tools::isSubmit('submit_order_field_map')) {
            $psField = Tools::getValue('ps_field');
            $sfField = Tools::getValue('sf_field');

            if ($psField && $sfField) {
                $isMapFound = $objOrderMapping->getOrderMapBySfField($sfField);
                if ($isMapFound) {
                    $this->errors[] = $this->trans('Map for this salesforce order field already exist. Please select another combination.');
                } else {
                    $objOrderMapping->saveOrderMap($psField, $sfField);
                    Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceMapOrderDetails') . '&conf=3');
                }
            } else {
                $this->errors[] = $this->trans('Please select Prestashop and SalesForce Field.');
            }
        } elseif (Tools::getValue('delete_field_map') == 1) {
            $sfField = Tools::getValue('sf_field');

            if ($sfField) {
                $deleted = $objOrderMapping->deleteOrderMapBySfField($sfField);
                if ($deleted) {
                    Tools::redirectAdmin($this->context->link->getAdminLink('AdminSalesForceMapOrderDetails') . '&conf=1');
                } else {
                    $this->errors[] = $this->trans('There is some error.');
                }
            } else {
                $this->errors[] = $this->trans('We do not found details for this map.');
            }
        }
    }
}
