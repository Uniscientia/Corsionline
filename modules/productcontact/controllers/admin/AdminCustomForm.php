<?php
/**
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * @author    FMM Modules
 * @copyright Copyright 2018 © FMM Modules
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * @category  FMM Modules
 * @package   productcontact
 */

require_once _PS_MODULE_DIR_ . 'productcontact/models/customformmodel.php';
class AdminCustomFormController extends ModuleAdminController
{
    public function __construct()
    {
        $this->table = 'fmm_dynamic_form';
        $this->className = 'CustomFormModel';
        $this->identifier = 'id_form';
        $this->bootstrap = true;
        $this->lang = true;
        $this->show_toolbar = false;
        $this->context = Context::getContext();
        $this->addRowAction('edit');
        $this->addRowAction('delete');
        $this->position_identifier = 'position';
        $this->_orderBy = 'position';
        $this->fields_list = array(

            'id_form' => array(
                'title' => 'ID',
                'width' => 120,
                'type' => 'text',
                'search' => true,
                'filter' => true,
                'orderby' => false,
            ),

            'field_name' => array(
                'title' => 'Field Name',
                'width' => 100,
                'type' => 'text',
                'search' => false,
                'orderby' => false,
            ),
            'field_type' => array(
                'title' => 'Field Type',
                'width' => 100,
                'type' => 'text',
                'search' => false,
                'orderby' => false,
            ),

            'active' => array(
                'title' => 'status',
                'align' => 'text-center',
                'active' => 'status',
                'type' => 'bool',
                'orderby' => false,
                'filter_key' => 'a!active',
            ),

            'field_required' => array(
                'title' => 'Required field',
                'align' => 'text-center',
                //'field_required' => 'status',
                'type' => 'bool',
                'orderby' => false,
                'filter_key' => 'a!field_required',
            ),

            'position' => array(
                'title' => 'Position',
                'filter_key' => 'a!position',
                'align' => 'center',
                'class' => 'fixed-width-sm',
                'position' => 'position',
            ),

        );
        $this->bulk_actions = array(
            'delete' => array(
                'text' => 'Delete selected',
                'confirm' => 'Delete selected items?',
                'icon' => 'icon-trash',
            ),
        );
        parent::__construct();
    }

    protected function beforeAdd($object)
    {
        if (empty($object->position) || !CustomFormModel::positionOccupied($object->position)) {
            $object->position = CustomFormModel::getHigherPosition() + 1;
        }
        parent::beforeAdd($object);
    }

    public function renderForm()
    {
        $this->fields_form = array(
            'legend' => array(
                'title' => $this->l('Add Custom Form Fields'),
                'icon' => 'icon-globe',
            ),
            'input' => array(
                array(
                    'type' => 'switch',
                    'label' => 'Status',
                    'name' => 'active',
                    'required' => false,
                    'is_bool' => true,
                    'values' => array(
                        array(
                            'id' => 'active_on',
                            'value' => 1,
                            'label' => $this->l('Enabled'),
                        ),
                        array(
                            'id' => 'active_off',
                            'value' => 0,
                            'label' => $this->l('Disabled'),
                        ),
                    ),
                ),
                array(
                    'col' => '3',
                    'label' => $this->l('Field Name'),
                    'type' => 'text',
                    'name' => 'field_name',
                    'required' => true,
                    'lang' => true,

                ),
                array(
                    'type' => 'select',
                    'label' => $this->l('Field Type:'),
                    'name' => 'field_type',
                    'required' => true,
                    'options' => array(
                        'query' => array(
                            array(
                                'id_option' => 'text',
                                'name' => 'text',
                            ),
                            array(
                                'id_option' => 'textarea',
                                'name' => 'textarea',
                            ),
                        ),
                        'id' => 'id_option',
                        'name' => 'name',
                    ),
                ),
                array(
                    'type' => 'switch',
                    'label' => 'Required',
                    'name' => 'field_required',
                    'required' => false,
                    'is_bool' => true,
                    'values' => array(
                        array(
                            'id' => 'required_on',
                            'value' => 1,
                            'label' => $this->l('Enabled'),
                        ),
                        array(
                            'id' => 'required_off',
                            'value' => 0,
                            'label' => $this->l('Disabled'),
                        ),
                    ),
                ),
            ),
        );

        $this->fields_form['submit'] = array(
            'title' => $this->l('Save'),
        );

        return parent::renderForm();
    }

    public function postProcess()
    {
        parent::postProcess();
    }

    public function ajaxProcessUpdatePositions()
    {
        $way = (int) (Tools::getValue('way'));
        $id_form = (int) (Tools::getValue('id'));
        $positions = Tools::getValue('form');
        foreach ($positions as $position => $value) {
            $pos = explode('_', $value);

            if (isset($pos[2]) && (int) $pos[2] === $id_form) {
                if ($field = new CustomFormModel((int) $pos[2])) {
                    if (isset($position) && $field->updatePosition($way, $position)) {
                        echo 'ok position ' . (int) $position . ' for field ' . (int) $pos[1] . '\r\n';
                    } else {
                        echo '{"hasError" : true, "errors" : "Can not update field ' .
                            (int) $id_form . ' to position ' . (int) $position . ' "}';
                    }
                } else {
                    echo '{"hasError" : true, "errors" : "This field (' . (int) $id_form . ') can t be loaded"}';
                }
                break;
            }
        }
    }

    public function processPosition()
    {
        if (Tools::getIsset('update' . $this->table)) {
            $object = new CustomFormModel((int) Tools::getValue('id_form'));
            self::$currentIndex = self::$currentIndex . '&update' . $this->table;
        } else {
            $object = new CustomFormModel((int) Tools::getValue('id'));
        }
        if (!Validate::isLoadedObject($object)) {
            $this->errors[] = $this->l('An error occurred while updating the status for an object.') .
            ' <b>' . $this->table . '</b> ' . $this->l('(cannot load object)');
        } elseif (!$object->updatePosition((int) Tools::getValue('way'), (int) Tools::getValue('position'))) {
            $this->errors[] = $this->l('Failed to update the position.');
        } else {
            $id_identifier_str = ($id_identifier = (int) Tools::getValue($this->identifier)) ? '&' .
            $this->identifier . '=' . $id_identifier : '';
            $redirect = self::$currentIndex . '&' . $this->table . 'Orderby=position&' .
            $this->table . 'Orderway=asc&conf=5' . $id_identifier_str . '&token=' . $this->token;
            $this->redirect_after = $redirect;
        }
        return $object;
    }
}
