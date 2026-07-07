<?php
/**
* 2010-2021 Webkul.
*
* NOTICE OF LICENSE
*
* All right is reserved,
* Please go through LICENSE.txt file inside our module
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade this module to newer
* versions in the future. If you wish to customize this module for your
* needs please refer to CustomizationPolicy.txt file inside our module for more information.
*
* @author Webkul IN
* @copyright 2010-2021 Webkul IN
* @license LICENSE.txt
*/

if (!defined('_PS_VERSION_')) {
    exit;
}

include_once 'classes/RegistrationIncludeFile.php';

class WkCustomRegistrationField extends Module
{
    public $doc_type = array('pdf', 'doc', 'docx', 'xlsx', 'zip'); // file format
    public $img_type = array('gif', 'png', 'jpg', 'jpeg');  // image format

    public function __construct()
    {
        $this->name = 'wkcustomregistrationfield';
        $this->tab = 'front_office_features';
        $this->version = '5.2.1';
        $this->module_key = '7ee78e6ce3129b1cb5ae54b2d9d9c16f';
        $this->author = 'Webkul';
        $this->bootstrap = 'true';
        parent::__construct();

        $this->displayName = $this->l('Registration Custom Field');
        $this->description = $this->l('Add custom field in the registration form');
        $this->ps_versions_compliancy = array('min' => '1.7', 'max' => _PS_VERSION_);
    }

    // If customer is getting delete then we are updating seller with anonymous information
    public function hookActionDeleteGDPRCustomer($customer)
    {
        $objCustomData = new RegistrationCustomFieldValues();
        $result = $objCustomData->deleteCustomerData($customer['id']);
        if (!$result) {
            return json_encode($this->l('Registration Custom Information : Unable to delete Customer information.'));
        }
    }

    // Showing seller information based on customer ID
    public function hookActionExportGDPRData($customer)
    {
        if (!Tools::isEmpty($customer['id'])) {
            $objCustomData = new RegistrationCustomFieldValues();
            $result = $objCustomData->getCustomFieldValueBasedOnCustomer($customer['id']);
            if ($result) {
                return json_encode($result);
            }
            return json_encode($this->l('Newsletter subscription: Unable to export customer using email.'));
        }
    }

    public function install()
    {
        $objModuleDb = new RegistrationFieldDb();
        if (!parent::install()
            || !$objModuleDb->createTables()
            || !$this->callInstallTab()
            || !$this->registerHooks()
            || !$this->addDefaultFieldType()
            || !$this->addDefaultValidationType()
        ) {
            return false;
        }

        return true;
    }

    public function registerHooks()
    {
        return $this->registerHook(
            array(
                'createAccountForm',
                'actionCustomerAccountAdd',
                'displayAdminCustomers',
                'additionalCustomerFormFields',
                'validateCustomerFormFields',
                'actionFrontControllerSetMedia',
                'actionCustomerAccountUpdate',
                'registerGDPRConsent',
                'actionDeleteGDPRCustomer',
                'actionExportGDPRData'
            )
        );
    }

    public function callInstallTab()
    {
        $this->installTab('AdminCustomField', 'Custom Field');
        $this->installTab('AdminRegistrationCustomField', 'Registration Custom Field', 'AdminCustomField');
        $this->installTab('AdminManageRegistrationCustomField', 'Manage Custom Field', 'AdminRegistrationCustomField');

        return true;
    }

    public function installTab($className, $tab_name, $tabParentName = false)
    {
        $tab = new Tab();
        $tab->active = 1;
        $tab->class_name = $className;
        $tab->name = array();

        if ($className == 'AdminRegistrationCustomField') { //Tab name for which you want to add icon
            $tab->icon = 'assignment'; //Material Icon name
        }

        foreach (Language::getLanguages(true) as $lang) {
            $tab->name[$lang['id_lang']] = $tab_name;
        }

        if ($tabParentName) {
            $tab->id_parent = (int) Tab::getIdFromClassName($tabParentName);
        } else {
            $tab->id_parent = 0;
        }
        $tab->module = $this->name;

        return $tab->add();
    }

    /**
     * [addDefaultFieldType -> Adding deafult input type into database].
     */
    public function addDefaultFieldType()
    {
        $field_type = array(
            '1' => 'Textbox',
            '2' => 'Textarea',
            '3' => 'Radio button',
            '4' => 'Checkbox',
            '5' => 'File',
            '6' => 'Dropdown', );        // Default values for input type field
        foreach ($field_type as $type) {
            $is_insert = Db::getInstance()->insert(
                'wk_registration_custom_field_type',
                array('field_type' => pSQL($type), 'active' => 1)
            );

            if (!$is_insert) {
                return false;
            }
        }

        return true;
    }

    /**
     * [addDefaultValidationType -> Adding default validation type into database].
     */
    public function addDefaultValidationType()
    {
        $validation_type = array(
            '1' => 'None',
            '2' => 'Email',
            '3' => 'Text',
            '4' => 'Number', );          // Default values for textbox validation
        foreach ($validation_type as $type) {
            $is_insert = Db::getInstance()->insert(
                'wk_registration_custom_field_validation',
                array('validation_type' => pSQL($type))
            );
            if (!$is_insert) {
                return false;
            }
        }

        return true;
    }

    public function uninstall()
    {
        $objModuleDb = new RegistrationFieldDb();
        if (!parent::uninstall()
            || !$objModuleDb->dropTables()
            || !$this->uninstallTab()
        ) {
            return false;
        }

        return true;
    }

    public function uninstallTab()
    {
        $moduleTabs = Tab::getCollectionFromModule($this->name);
        if (!empty($moduleTabs)) {
            foreach ($moduleTabs as $moduleTab) {
                $moduleTab->delete();
            }

            return true;
        }

        return false;
    }

    public function hookAdditionalCustomerFormFields($params)
    {
        if ($this->context->cookie->logged) {
            $customerId = $this->context->cookie->id_customer;
            $customFieldValues = new RegistrationCustomFieldValues();
            $customFieldValue = $customFieldValues->getCustomFieldValueBasedOnCustomer($customerId);
            if ($customFieldValue) {
                $fieldValue = array_column($customFieldValue, 'field_value', 'field_id');
                $fieldValueId = array_column($customFieldValue, 'id', 'field_id');
            }
        }

        $customField = $this->findCustomField();
        $fileField = array();
        $checkBoxFieldId = array();
        $multipleSelect = array();
        $multiSelectValue = array();
        $format = array();
        if ($customField) {
            foreach ($customField as $field) {
                if (1 == $field['type']) {
                    $showAccountInfo = true;
                    if ($this->context->controller->php_self === 'identity') {
                        $showAccountInfo = $field['value']['show_in_ac_info'];
                    }

                    if ($showAccountInfo) {
                        $label = $this->trans(
                            $field['value']['label_name'],
                            array(),
                            'Modules.WkCustomRegistrationField.Shop'
                        );

                        if ($field['value']['validation_type'] == 3) {
                            $type = 'text';
                        } elseif ($field['value']['validation_type'] == 2) {
                            $type = 'email';
                        } elseif ($field['value']['validation_type'] == 4) {
                            $type = 'number';
                        }
                        $placeholder = null;
                        if ($field['value']['asplaceholder']) {
                            $placeholder = $field['value']['default_value'];
                            $field['value']['default_value'] = '';
                        }

                        if (isset($fieldValue[$field['value']['id']])) {
                            $field['value']['default_value'] = $fieldValue[$field['value']['id']];
                        }

                        $format[$field['value']['attribute_name']] = (new FormField())
                                ->setName($field['value']['attribute_name'])
                                ->setType($type)
                                ->setValue($field['value']['default_value'])
                                ->setMaxLength($field['value']['char_limit'])
                                ->setRequired($field['value']['field_req'])
                                ->setLabel($label);

                        if (isset($placeholder)) {
                            $format[$field['value']['attribute_name']]->addAvailableValue('placeholder', $placeholder);
                        }
                    }
                } elseif (2 == $field['type']) {
                    $showAccountInfo = true;
                    if ($this->context->controller->php_self === 'identity') {
                        $showAccountInfo = $field['value']['show_in_ac_info'];
                    }

                    if ($showAccountInfo) {
                        $label = $this->trans(
                            $field['value']['label_name'],
                            array(),
                            'Modules.WkCustomRegistrationField.Shop'
                        );
                        $placeholder = null;
                        if ($field['value']['asplaceholder']) {
                            $placeholder = $field['value']['default_value'];
                            $field['value']['default_value'] = '';
                        }

                        if (isset($fieldValue[$field['value']['id']])) {
                            $field['value']['default_value'] = $fieldValue[$field['value']['id']];
                        }

                        $format[$field['value']['attribute_name']] = (new FormField())
                            ->setName($field['value']['attribute_name'])
                            ->setType('textarea')
                            ->setValue($field['value']['default_value'])
                            ->setMaxLength($field['value']['char_limit'])
                            ->setRequired($field['value']['field_req'])
                            ->setLabel($label);
                        if (isset($placeholder)) {
                            $format[$field['value']['attribute_name']]->addAvailableValue('placeholder', $placeholder);
                        }
                    }
                } elseif (3 == $field['type']) {
                    $showAccountInfo = true;
                    if ($this->context->controller->php_self === 'identity') {
                        $showAccountInfo = $field['value']['show_in_ac_info'];
                    }

                    if ($showAccountInfo) {
                        $label = $this->trans(
                            $field['value']['label_name'],
                            array(),
                            'Modules.WkCustomRegistrationField.Shop'
                        );

                        if (isset($fieldValue[$field['value']['id']]) && $fieldValue[$field['value']['id']]) {
                            $field['value']['default_value'] = $fieldValue[$field['value']['id']];
                        }

                        $format[$field['value']['attribute_name']] = (new FormField())
                                ->setName($field['value']['attribute_name'])
                                ->setType('radio-buttons')
                                ->setLabel($label)
                                ->setValue($field['value']['default_value'])
                                ->addAvailableValue($field['radio'][0]['left_value'])
                                ->addAvailableValue($field['radio'][0]['right_value'])
                                ->setRequired($field['value']['field_req']);
                    }
                } elseif (4 == $field['type']) {
                    $showAccountInfo = true;
                    if ($this->context->controller->php_self === 'identity') {
                        $showAccountInfo = $field['value']['show_in_ac_info'];
                    }

                    if ($showAccountInfo) {
                        $label = $this->trans(
                            $field['value']['label_name'],
                            array(),
                            'Modules.WkCustomRegistrationField.Shop'
                        );

                        $format[$field['value']['attribute_name'].'_'.$field['value']['id']] = (new FormField())
                                ->setName('wkcheckbox_'.$field['value']['id'])
                                ->setLabel($label)
                                ->setValue($field['value']['attribute_name'])
                                ->setRequired($field['value']['field_req'])
                                ->setRequired($field['value']['field_req']);

                        $checkBoxFieldId[$field['value']['id']] = '';
                        if (isset($fieldValue[$field['value']['id']]) && $fieldValue[$field['value']['id']]) {
                            $checkBoxFieldId[$field['value']['id']] = explode(',', $fieldValue[$field['value']['id']]);
                        }

                        foreach ($field['checkbox'] as $checkbox) {
                            $format[$checkbox['id']] = (new FormField())
                                ->setName($field['value']['attribute_name'].'_'.$checkbox['id'])
                                ->setType('checkbox')
                                ->setLabel($checkbox['display_value']);
                        }
                    }
                } elseif (5 == $field['type']) {
                    $showAccountInfo = true;
                    if ($this->context->controller->php_self === 'identity') {
                        $showAccountInfo = $field['value']['show_in_ac_info'];
                    }

                    if ($showAccountInfo) {
                        $label = $this->trans(
                            $field['value']['label_name'],
                            array(),
                            'Modules.WkCustomRegistrationField.Shop'
                        );

                        if (isset($fieldValue[$field['value']['id']]) && $fieldValue[$field['value']['id']]) {
                            if (Tools::getValue('source_image')) {
                                $download_id = Tools::getValue('source_image');
                                $this->downloadMediaContent($download_id);
                            }
                            array_push($fileField, $fieldValueId[$field['value']['id']]);
                            $format['download_'.$field['value']['id']] = (new FormField())
                                ->setName('wkdownload_'.$fieldValueId[$field['value']['id']])
                                ->setType('button')
                                ->setValue('Download')
                                ->setRequired(true)
                                ->setLabel($label);

                            $format['delete_'.$field['value']['id']] = (new FormField())
                                ->setName('wkdelete_'.$fieldValueId[$field['value']['id']])
                                ->setType('button')
                                ->setValue('Delete file')
                                ->setRequired(true)
                                ->setLabel($label);
                        } else {
                            $format[$field['value']['attribute_name']] = (new FormField())
                                    ->setName($field['value']['attribute_name'])
                                    ->setType('file')
                                    ->setValue($field['value']['file_type'])
                                    ->setLabel($label)
                                    ->setRequired($field['value']['field_req']);

                            if (1 == $field['value']['file_type']) {
                                $format[$field['value']['attribute_name']]->addAvailableValue(
                                    'comment',
                                    $this->l('Valid image extensions are jpg,jpeg and png')
                                );
                            } elseif (2 == $field['value']['file_type']) {
                                $format[$field['value']['attribute_name']]->addAvailableValue(
                                    'comment',
                                    $this->l('Valid image extensions are doc,zip and pdf')
                                );
                            } elseif (3 == $field['value']['file_type']) {
                                $format[$field['value']['attribute_name']]->addAvailableValue(
                                    'comment',
                                    $this->l('Valid extensions are jpg,jpeg,png,gif,zip,pdf,doc.')
                                );
                            }
                        }
                    }
                } elseif (6 == $field['type']) {
                    $showAccountInfo = true;
                    if ($this->context->controller->php_self === 'identity') {
                        $showAccountInfo = $field['value']['show_in_ac_info'];
                    }
                    if ($showAccountInfo) {
                        $label = $this->trans(
                            $field['value']['label_name'],
                            array(),
                            'Modules.WkCustomRegistrationField.Shop'
                        );

                        if ($field['value']['multiple']) {
                            $multipleSelect[$field['value']['attribute_name']] = $field['value']['id'];
                            $field['value']['attribute_name'] = $field['value']['attribute_name'].'[]';
                        }

                        if (isset($fieldValue[$field['value']['id']]) && $fieldValue[$field['value']['id']]) {
                            if ($field['value']['multiple']) {
                                $multiSelectValue[] = explode(',', $fieldValue[$field['value']['id']]);
                            } else {
                                $field['value']['default_value'] = $fieldValue[$field['value']['id']];
                            }
                        }

                        $format[$field['value']['attribute_name']] = (new FormField())
                                ->setName($field['value']['attribute_name'])
                                ->setType('select')
                                ->setValue($field['value']['default_value'])
                                ->setLabel($label)
                                ->setRequired($field['value']['field_req']);

                        foreach ($field['dropdown'] as $dropdown) {
                            $format[$field['value']['attribute_name']]->addAvailableValue(
                                $dropdown['id'],
                                $dropdown['display_value']
                            );
                        }
                    }
                }
            }
            $multiSelectValueNew = array();
            if (!empty($multiSelectValue)) {
                foreach ($multiSelectValue as $val) {
                    foreach ($val as $v) {
                        $multiSelectValueNew[] = $v;
                    }
                }
            }
            Media::addJsDef(array(
                'fileField' => $fileField,
                'checkBoxFieldId' => $checkBoxFieldId,
                'multipleSelect' => $multipleSelect,
                'multiSelectValue' => $multiSelectValueNew,
            ));

            return $format;
        }

        return array();
    }

    public function hookActionFrontControllerSetMedia($params)
    {
        if ('authentication' === $this->context->controller->php_self
            || 'identity' === $this->context->controller->php_self
            || 'order' === $this->context->controller->php_self
        ) {
            $this->context->controller->registerJavascript(
                'form-js',
                'modules/'.$this->name.'/views/js/form.js',
                array(
                  'position' => 'bottom',
                  'priority' => 900,
                )
            );

            Media::addJsDef(array(
                'mediaLink' => $this->context->link->getModuleLink('wkcustomregistrationfield', 'mediadownload'),
                'maxSizeAllowed' => Configuration::get('PS_ATTACHMENT_MAXIMUM_SIZE'),
                'largefileerror' => $this->l('File is too large. It must be less than ').
                Configuration::get('PS_ATTACHMENT_MAXIMUM_SIZE').$this->l('MB')
            ));
        }
    }

    /**
     * [findCustomField -> fetching all active input custom field created by admin and assigning into smarty variable].
     *
     * @return [type] [description]
     */
    public function findCustomField()
    {
        $custom_obj = new RegistrationCustomField();
        $obj_custom_option = new RegistrationCustomFieldOptions();
        $obj_custom_dropdown = new RegistrationCustomMultipleOptions();
        $field = $custom_obj->getCustomFieldData($this->context->language->id);

        $data = array();
        $count = 0;
        $this->context->smarty->assign('setinput', $field);
        if ($field) {
            foreach ($field as $custom) {
                if ($custom['inputtype'] == 3) {
                    $radio_values = $obj_custom_option->getCustomFieldRadioOptions(
                        $custom['id'],
                        $this->context->language->id
                    );
                    $data[$count] = array('type' => $custom['inputtype'],
                        'value' => array(
                        'label_name' => $custom['label_name'],
                        'attribute_name' => $custom['attribute_name'],
                        'validation_type' => $custom['validation_type'],
                        'char_limit' => $custom['char_limit'],
                        'multiple' => $custom['multiple'],
                        'file_type' => $custom['file_type'],
                        'default_value' => $custom['default_value'],
                        'asplaceholder' => $custom['asplaceholder'],
                        'field_req' => $custom['field_req'],
                        'active' => $custom['active'],
                        'id' => $custom['id'],
                        'show_in_ac_info' => $custom['show_in_ac_info'],
                        ),
                        'radio' => $radio_values, );
                } elseif ($custom['inputtype'] == 4) {
                    $checkbox_label = $obj_custom_dropdown->getCustomFieldOptionByInputId(
                        $custom['id'],
                        $this->context->language->id
                    );
                    $data[$count] = array('type' => $custom['inputtype'],
                        'value' => array(
                        'label_name' => $custom['label_name'],
                        'attribute_name' => $custom['attribute_name'],
                        'validation_type' => $custom['validation_type'],
                        'char_limit' => $custom['char_limit'],
                        'multiple' => $custom['multiple'],
                        'file_type' => $custom['file_type'],
                        'default_value' => $custom['default_value'],
                        'asplaceholder' => $custom['asplaceholder'],
                        'field_req' => $custom['field_req'],
                        'active' => $custom['active'],
                        'id' => $custom['id'],
                        'show_in_ac_info' => $custom['show_in_ac_info'],
                        ),
                        'checkbox' => $checkbox_label, );
                } elseif ($custom['inputtype'] == 5) {
                    $data[$count] = array('type' => $custom['inputtype'],
                        'value' => array(
                        'label_name' => $custom['label_name'],
                        'attribute_name' => $custom['attribute_name'],
                        'validation_type' => $custom['validation_type'],
                        'char_limit' => $custom['char_limit'],
                        'multiple' => $custom['multiple'],
                        'file_type' => $custom['file_type'],
                        'default_value' => $custom['default_value'],
                        'asplaceholder' => $custom['asplaceholder'],
                        'field_req' => $custom['field_req'],
                        'active' => $custom['active'],
                        'id' => $custom['id'],
                        'show_in_ac_info' => $custom['show_in_ac_info'],
                        ),
                    );
                } elseif ($custom['inputtype'] == 6) {
                    $dropdown_values = $obj_custom_dropdown->getCustomFieldOptionByInputId(
                        $custom['id'],
                        $this->context->language->id
                    );
                    $data[$count] = array('type' => $custom['inputtype'],
                        'value' => array(
                        'label_name' => $custom['label_name'],
                        'attribute_name' => $custom['attribute_name'],
                        'validation_type' => $custom['validation_type'],
                        'char_limit' => $custom['char_limit'],
                        'multiple' => $custom['multiple'],
                        'file_type' => $custom['file_type'],
                        'default_value' => $custom['default_value'],
                        'asplaceholder' => $custom['asplaceholder'],
                        'field_req' => $custom['field_req'],
                        'active' => $custom['active'],
                        'id' => $custom['id'],
                        'show_in_ac_info' => $custom['show_in_ac_info'],
                        ),
                        'dropdown' => $dropdown_values, );
                } else {
                    $data[$count] = array('type' => $custom['inputtype'], 'value' => array(
                        'label_name' => $custom['label_name'],
                        'attribute_name' => $custom['attribute_name'],
                        'validation_type' => $custom['validation_type'],
                        'char_limit' => $custom['char_limit'],
                        'multiple' => $custom['multiple'],
                        'file_type' => $custom['file_type'],
                        'default_value' => $custom['default_value'],
                        'asplaceholder' => $custom['asplaceholder'],
                        'field_req' => $custom['field_req'],
                        'active' => $custom['active'],
                        'id' => $custom['id'],
                        'show_in_ac_info' => $custom['show_in_ac_info'],
                        ),
                    );
                }
                ++$count;
            }
        }

        return $data;
    }

    /**
     * [hookValidateCustomerFormFields -> Validating all the field entered by user].
     *
     * @return [type] [description]
     */
    public function hookValidateCustomerFormFields($params)
    {
        foreach ($params['fields'] as $formField) {
            if ($formField->getType() != 'file') {
                if ($formField->isRequired() && strstr($formField->getName(), '_', true) == 'wkcheckbox') {
                    $objCustomField = new RegistrationCustomField();
                    $checkBoxField = $objCustomField->getCustomFieldDataByInputType(4);
                    $error = true;
                    if ($checkBoxField) {
                        foreach ($checkBoxField as $boxField) {
                            if ('wkcheckbox_'.$boxField['id'] == $formField->getName()) {
                                $objCustomDropdown = new RegistrationCustomMultipleOptions();
                                $checkboxLabel = $objCustomDropdown->getCustomFieldOptionByInputId(
                                    $boxField['id'],
                                    $this->context->language->id
                                );
                                if ($checkboxLabel) {
                                    foreach ($checkboxLabel as $label) {
                                        if (Tools::getValue($boxField['attribute_name'].'_'.$label['id'])) {
                                            $error = false;
                                        }
                                    }
                                }
                                break;
                            }
                        }
                    }
                    if ($error) {
                        $formField->addError($formField->getLabel().' is empty');
                    }
                }

                if ('select' == $formField->getType() && $formField->isRequired()) {
                    if (strpos($formField->getName(), '[]')) {
                        $multiSelect = strstr($formField->getName(), '[]', true);
                        if (!Tools::getValue($multiSelect)) {
                            $formField->addError($formField->getLabel().' is empty');
                        } else {
                            $formField->setValue(Tools::getValue($multiSelect));
                        }
                    } elseif (empty($formField->getValue())) {
                        $formField->addError($formField->getLabel().' is empty');
                    }
                }

                if ($formField->isRequired() && empty($formField->getValue()) && 'select' != $formField->getType()) {
                    $formField->addError($formField->getLabel().' is empty');
                } elseif ($formField->getValue()) {
                    if ('text' == $formField->getType()
                        && !Validate::isString($formField->getValue())
                        && strstr($formField->getName(), '_', true) !== 'wkcheckbox'
                    ) {
                        $formField->addError('Invalid input');
                    } elseif ('email' == $formField->getType() && !Validate::isEmail($formField->getValue())) {
                        $formField->addError('Email is not valid');
                    } elseif ('number' == $formField->getType() && !is_numeric($formField->getValue())) {
                        $formField->addError('Please enter only numbers');
                    } elseif ($formField->getMaxLength()
                        &&  'textarea' == $formField->getType()
                        && Tools::strlen($formField->getValue()) > $formField->getMaxLength()) {
                        $formField->addError('Maximum character limit is exceed for textbox');
                    } elseif ($formField->getMaxLength()
                        && Tools::strlen($formField->getValue()) > $formField->getMaxLength()
                    ) {
                        $formField->addError('Maximum character limit is exceed for textarea');
                    }
                }
            } elseif ('file' == $formField->getType() && !empty($_FILES[$formField->getName()]['tmp_name'])) {
                $filename = $_FILES[$formField->getName()]['name'];
                $ext = Tools::strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                if (!function_exists('mime_content_type')) {
                    $memType = @mime_content_type($filename);
                } else {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeType = finfo_file($finfo, $_FILES[$formField->getName()]['tmp_name']);
                    finfo_close($finfo);
                    $memType = $mimeType;
                }
                if (basename($memType) == 'jpeg') {
                    $ext = 'jpeg';
                }
                if ($ext != basename($memType)) {
                    $formField->addError('File type is invalid!');
                }
                if ('1' == $formField->getValue()) {
                    if (!in_array($ext, $this->img_type)) {
                        $formField->addError('File type is invalid!');
                    } elseif ($_FILES[$formField->getName()]['size'] > (
                        Configuration::get('PS_ATTACHMENT_MAXIMUM_SIZE') * 1024 * 1024
                    )) {
                        $formField->addError('File is too large');
                    }
                } elseif ('2' == $formField->getValue()) {
                    if (!in_array($ext, $this->doc_type)) {
                        $formField->addError('File type is invalid!');
                    } elseif ($_FILES[$formField->getName()]['size'] > (
                        Configuration::get('PS_ATTACHMENT_MAXIMUM_SIZE') * 1024 * 1024
                    )) {
                        $formField->addError('File is too large');
                    }
                } elseif ('3' == $formField->getValue()) {
                    $allowed = array_merge($this->img_type, $this->doc_type);
                    if (!in_array($ext, $allowed)) {
                        $formField->addError('File type is invalid!');
                    } elseif ($_FILES[$formField->getName()]['size'] > (
                        Configuration::get('PS_ATTACHMENT_MAXIMUM_SIZE') * 1024 * 1024
                    )) {
                        $formField->addError('File is too large');
                    }
                }
            } elseif ('file' == $formField->getType()
                && $formField->isRequired()
                && empty($_FILES[$formField->getName()]['tmp_name'])
            ) {
                $formField->addError('File is missing');
            }
        }
    }

    /**
     * [hookActionCustomerAccountAdd -> saving custom field values into database after validating all the field].
     *
     * @return [type] [description]
     */
    public function hookActionCustomerAccountAdd($params)
    {
        $customerId = (int) $params['newCustomer']->id;                    // Registered Customer ID
        $objCustomField = new RegistrationCustomField();
        $obj_custom_dropdown = new RegistrationCustomMultipleOptions();
        $field = $objCustomField->getCustomFieldData($this->context->language->id);
        if ($field && $customerId) {
            foreach ($field as $custom_field) {
                // Fetching Active Field
                $attribute_name = $custom_field['attribute_name'];                   // Field Attribute Name
                $inputtype = $custom_field['inputtype'];                             // Field Input type
                $field_id = $custom_field['id'];
                $field_value = Tools::getValue($attribute_name);
                if (is_array($field_value)) {
                    $field_value = implode(',', $field_value);
                } else {
                    $field_value = trim($field_value);
                }
                $custom_values = new RegistrationCustomFieldValues();
                if ($inputtype == 4) {
                    $checkbox_label = $obj_custom_dropdown->getCustomFieldOptionByInputId(
                        $custom_field['id'],
                        $this->context->language->id
                    );
                    $chackBoxArray = array();
                    foreach ($checkbox_label as $checkbox) {
                        if (Tools::getValue($attribute_name.'_'.$checkbox['id'])) {
                            array_push($chackBoxArray, $checkbox['id']);
                        }
                    }
                    $field_value = implode(',', $chackBoxArray);
                    if (!empty($field_value)) {
                        $custom_values->insertCustomFieldValue($customerId, $inputtype, $field_id, $field_value);
                        //unset($this->context->cookie->$custom_field['attribute_name']);
                    }
                } elseif ($inputtype != 5 && !empty($field_value)) {
                    $custom_values->insertCustomFieldValue($customerId, $inputtype, $field_id, $field_value);
                //unset($this->context->cookie->$custom_field['attribute_name']);
                } elseif ($inputtype == 6 && !empty($field_value)) {
                    $custom_values->insertCustomFieldValue($customerId, $inputtype, $field_id, $field_value);
                //unset($this->context->cookie->$custom_field['attribute_name']);
                } elseif ($inputtype == 5 && !empty($_FILES[$attribute_name]['tmp_name'])) {
                    // Processing values for file type

                    if (is_uploaded_file($_FILES[$attribute_name]['tmp_name'])) {
                        $file = $_FILES[$attribute_name];
                        $pathinfo = pathinfo($file['name']);
                        $fileName = Tools::str2url($pathinfo['filename']);
                        $img_name = $fileName.'_'.$attribute_name.'_'.$customerId.'.'.$pathinfo['extension'];

                        if ($custom_field['file_type'] == 1) {
                            // saving image type file into views/img folder
                            if ($pathinfo['extension'] == 'gif') {
                                $extension = 'gif';
                                if ($extension == 'gif') {
                                    $temp = explode('.', $_FILES[$attribute_name]['name']);
                                    $moduleImagePath = 'modules/wkcustomregistrationfield/views/img/';
                                    $new_folder = $moduleImagePath.$temp['0'].'_'.$attribute_name.'_'.$customerId;
                                    $new_folder = $new_folder.'.'.$extension;
                                    $filename = $temp['0'].'_'.$attribute_name.'_'.$customerId.'.'.$extension;
                                    if (move_uploaded_file($_FILES[$attribute_name]['tmp_name'], $new_folder)) {
                                        $custom_values->updateCustomFieldValue(
                                            $customerId,
                                            $inputtype,
                                            $field_id,
                                            $filename
                                        );
                                    }
                                }
                            } else {
                                if (is_array($file)
                                    && ($tmp_name = tempnam(_PS_TMP_IMG_DIR_, 'PS'))
                                    && move_uploaded_file($file['tmp_name'], $tmp_name)
                                ) {
                                    if (ImageManager::resize($tmp_name, dirname(__FILE__).'/views/img/'.$img_name)) {
                                        $custom_values->insertCustomFieldValue(
                                            $customerId,
                                            $inputtype,
                                            $field_id,
                                            $img_name
                                        );
                                    }
                                }
                            }
                        }

                        if ($custom_field['file_type'] == 2) {
                            // Saving doc type file into views/img folder

                            $temp = explode('.', $_FILES[$attribute_name]['name']);
                            $extension = end($temp);
                            if (in_array($extension, $this->doc_type)) {
                                $moduleImagePath = 'modules/wkcustomregistrationfield/views/img/';
                                $new_folder = $moduleImagePath.$temp['0'].'_'.$attribute_name.'_'.$customerId;
                                $new_folder = $new_folder.'.'.$extension;
                                $filename = $temp['0'].'_'.$attribute_name.'_'.$customerId.'.'.$extension;
                                if (move_uploaded_file($_FILES[$attribute_name]['tmp_name'], $new_folder)) {
                                    $custom_values->insertCustomFieldValue(
                                        $customerId,
                                        $inputtype,
                                        $field_id,
                                        $filename
                                    );
                                }
                            }
                        }

                        if ($custom_field['file_type'] == 3) {
                            // Saving image and doc type file into views/img folder

                            if (in_array($pathinfo['extension'], $this->doc_type)) {
                                $temp = explode('.', $_FILES[$attribute_name]['name']);
                                $extension = end($temp);
                                $moduleImagePath = 'modules/wkcustomregistrationfield/views/img/';
                                $new_folder = $moduleImagePath.$temp['0'].'_'.$attribute_name.'_'.$customerId;
                                $new_folder = $new_folder.'.'.$extension;
                                $filename = $temp['0'].'_'.$customerId.'.'.$extension;
                                $filename = $temp['0'].'_'.$attribute_name.'_'.$customerId.'.'.$extension;
                                if (move_uploaded_file($_FILES[$attribute_name]['tmp_name'], $new_folder)) {
                                    $custom_values->insertCustomFieldValue(
                                        $customerId,
                                        $inputtype,
                                        $field_id,
                                        $filename
                                    );
                                }
                            }

                            if (in_array($pathinfo['extension'], $this->img_type)) {
                                if ($pathinfo['extension'] == 'gif') {
                                    $extension = 'gif';
                                    if ($extension == 'gif') {
                                        $temp = explode('.', $_FILES[$attribute_name]['name']);
                                        $moduleImagePath = 'modules/wkcustomregistrationfield/views/img/';
                                        $new_folder = $moduleImagePath.$temp['0'].'_'.$attribute_name.'_'.$customerId;
                                        $new_folder = $new_folder.'.'.$extension;
                                        $filename = $temp['0'].'_'.$attribute_name.'_'.$customerId.'.'.$extension;
                                        if (move_uploaded_file($_FILES[$attribute_name]['tmp_name'], $new_folder)) {
                                            $custom_values->updateCustomFieldValue(
                                                $customerId,
                                                $inputtype,
                                                $field_id,
                                                $filename
                                            );
                                        }
                                    }
                                } else {
                                    if (is_array($file)
                                        && ($tmp_name = tempnam(_PS_TMP_IMG_DIR_, 'PS'))
                                        && move_uploaded_file($file['tmp_name'], $tmp_name)
                                    ) {
                                        if (ImageManager::resize(
                                            $tmp_name,
                                            dirname(__FILE__).'/views/img/'.$img_name
                                        )
                                        ) {
                                            $custom_values->insertCustomFieldValue(
                                                $customerId,
                                                $inputtype,
                                                $field_id,
                                                $img_name
                                            );
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    /**
     * [hookDisplayAdminCustomers -> Display additional or custom information entered by user into
     *  customer page in admin side].
     *
     * @return [type] [description]
     */
    public function hookDisplayAdminCustomers($params)
    {
        if (isset($params['id_customer'])) {
            $id_customer = $params['id_customer'];
        } else {
            $id_customer = Tools::getValue('id_customer');
        }

        $custom_values = new RegistrationCustomFieldValues();
        $custom_field_details = new RegistrationCustomField();
        $obj_cust_field_opt = new RegistrationCustomFieldOptions();
        $obj_custom_dropdown = new RegistrationCustomMultipleOptions();
        //Fetching all data based on cust id
        $cust_values = $custom_values->getCustomFieldValueBasedOnCustomer($id_customer);
        $data = array();

        $count = 0;
        if ($cust_values) {
            foreach ($cust_values as $field_value) {
                $field_details = $custom_field_details->getCustomFieldDetails(
                    $field_value['field_id'],
                    $this->context->language->id,
                    false
                );
                // fetching all data information/attribute information based on customer inputtype id
                if ($field_details) {
                    foreach ($field_details as $field_value_option) {
                        $field_values = $custom_values->getCustomFieldValueBasedOnId($field_value['id']);
                        $data[$count] = array('field_info' => $field_value_option);
                        if ($field_value_option['inputtype'] == 3) {
                            $radio_values = $obj_cust_field_opt->getCustomFieldRadioOptions(
                                $field_value_option['id'],
                                $this->context->language->id
                            );
                            $data[$count] = array(
                                'field_info' => $field_value_option,
                                'radio_value' => $radio_values,
                                'cust_values' => $field_values
                            );
                        } elseif ($field_value_option['inputtype'] == 4) {
                            $checkbox_values = $obj_custom_dropdown->getCustomFieldOptionByInputId(
                                $field_value_option['id'],
                                $this->context->language->id
                            );
                            $data[$count] = array(
                                'field_info' => $field_value_option,
                                'checkbox_value' => $checkbox_values,
                                'cust_values' => $field_values
                            );
                        } elseif ($field_value_option['inputtype'] == 6) {
                            $dropdown_values = $obj_custom_dropdown->getCustomFieldOptionByInputId(
                                $field_value_option['id'],
                                $this->context->language->id
                            );
                            $data[$count] = array(
                                'field_info' => $field_value_option,
                                'dropdown_value' => $dropdown_values,
                                'cust_values' => $field_values,
                                );
                        } elseif ($field_value_option['inputtype'] == 5) {
                            // download code shifted due compatiblity issue
                            $link = new Link();
                            $download_link = $link->getAdminLink('AdminManageRegistrationCustomField');
                            $this->context->smarty->assign(
                                'download_link',
                                $download_link.'&id_customer='.$id_customer.'&viewcustomer'
                            );
                            $data[$count] = array('field_info' => $field_value_option,
                                'cust_values' => $field_values,
                                'source_image' => $field_values[0]['id'], );
                        } else {
                            $data[$count] = array('field_info' => $field_value_option, 'cust_values' => $field_values);
                        }
                    }
                    ++$count;
                }
            }

            $this->context->smarty->assign('user_additional_info', $data);
            if (_PS_VERSION_ >= '1.7.6.0') {
                return $this->display(__FILE__, 'displaycustomfield2.tpl');
            } else {
                return $this->display(__FILE__, 'displaycustomfield.tpl');
            }
        }
    }

    /**
     * [hookActionCustomerAccountUpdate -> updating all the custom field values into database from my
     * personal information page].
     *
     * @return [type] [description]
     */
    public function hookActionCustomerAccountUpdate($params)
    {
        $customerId = (int) $params['customer']->id;
        $objCustomField = new RegistrationCustomField();
        $obj_custom_dropdown = new RegistrationCustomMultipleOptions();
        $field = $objCustomField->getCustomFieldData($this->context->language->id);
        if ($field && $customerId) {
            foreach ($field as $custom_field) {
                $attribute_name = $custom_field['attribute_name'];
                $inputtype = $custom_field['inputtype'];
                $field_id = $custom_field['id'];
                $field_value = Tools::getValue($attribute_name);
                if (is_array($field_value)) {
                    $field_value = implode(',', $field_value);
                } else {
                    $field_value = trim($field_value);
                }
                $custom_values = new RegistrationCustomFieldValues();
                if ($inputtype == 4) {
                    $checkboxLabel = $obj_custom_dropdown->getCustomFieldOptionByInputId(
                        $custom_field['id'],
                        $this->context->language->id
                    );
                    $chackBoxArray = array();
                    foreach ($checkboxLabel as $checkbox) {
                        if (Tools::getValue($attribute_name.'_'.$checkbox['id'])) {
                            array_push($chackBoxArray, $checkbox['id']);
                        }
                    }
                    $field_value = implode(',', $chackBoxArray);
                    $custom_values->updateCustomFieldValue($customerId, $inputtype, $field_id, $field_value);
                //unset($this->context->cookie->$custom_field['attribute_name']);
                } elseif ($inputtype != 5) {
                    $custom_values->updateCustomFieldValue($customerId, $inputtype, $field_id, $field_value);
                //unset($this->context->cookie->$custom_field['attribute_name']);
                } elseif ($inputtype == 5 && !empty($_FILES[$attribute_name]['tmp_name'])) {
                    // Processing values for file type
                    if (is_uploaded_file($_FILES[$attribute_name]['tmp_name'])) {
                        $file = $_FILES[$attribute_name];
                        $pathinfo = pathinfo($file['name']);
                        $fileName = Tools::str2url($pathinfo['filename']);
                        $img_name = $fileName.'_'.$attribute_name.'_'.$customerId.'.'.$pathinfo['extension'];

                        if ($custom_field['file_type'] == 1) {
                            // saving image type file into views/img folder
                            if ($pathinfo['extension'] == 'gif') {
                                $extension = 'gif';
                                if ($extension == 'gif') {
                                    $temp = explode('.', $_FILES[$attribute_name]['name']);
                                    $moduleImagePath = 'modules/wkcustomregistrationfield/views/img/';
                                    $new_folder = $moduleImagePath.$temp['0'].'_'.$attribute_name.'_'.$customerId;
                                    $new_folder = $new_folder.'.'.$extension;
                                    $filename = $temp['0'].'_'.$attribute_name.'_'.$customerId.'.'.$extension;
                                    if (move_uploaded_file($_FILES[$attribute_name]['tmp_name'], $new_folder)) {
                                        $custom_values->updateCustomFieldValue(
                                            $customerId,
                                            $inputtype,
                                            $field_id,
                                            $filename
                                        );
                                    }
                                }
                            } else {
                                if (is_array($file)
                                    && ($tmp_name = tempnam(_PS_TMP_IMG_DIR_, 'PS'))
                                    && move_uploaded_file($file['tmp_name'], $tmp_name)
                                ) {
                                    if (ImageManager::resize(
                                        $tmp_name,
                                        dirname(__FILE__).'/views/img/'.$img_name
                                    )
                                    ) {
                                        $custom_values->updateCustomFieldValue(
                                            $customerId,
                                            $inputtype,
                                            $field_id,
                                            $img_name
                                        );
                                    }
                                }
                            }
                        }

                        if ($custom_field['file_type'] == 2) {
                            // Saving doc type file into views/img folder
                            $temp = explode('.', $_FILES[$attribute_name]['name']);
                            $extension = end($temp);
                            if (in_array($extension, $this->doc_type)) {
                                $moduleImagePath = 'modules/wkcustomregistrationfield/views/img/';
                                $new_folder = $moduleImagePath.$temp['0'].'_'.$attribute_name.'_'.$customerId;
                                $new_folder = $new_folder.'.'.$extension;
                                $filename = $temp['0'].'_'.$attribute_name.'_'.$customerId.'.'.$extension;
                                if (move_uploaded_file($_FILES[$attribute_name]['tmp_name'], $new_folder)) {
                                    $custom_values->updateCustomFieldValue(
                                        $customerId,
                                        $inputtype,
                                        $field_id,
                                        $filename
                                    );
                                }
                            }
                        }

                        if ($custom_field['file_type'] == 3) {
                            // Saving image and doc type file into views/img folder

                            if (in_array($pathinfo['extension'], $this->doc_type)) {
                                $temp = explode('.', $_FILES[$attribute_name]['name']);
                                $extension = end($temp);
                                $moduleImagePath = 'modules/wkcustomregistrationfield/views/img/';
                                $new_folder = $moduleImagePath.$temp['0'].'_'.$attribute_name.'_'.$customerId;
                                $new_folder = $new_folder.'.'.$extension;
                                $filename = $temp['0'].'_'.$customerId.'.'.$extension;
                                $filename = $temp['0'].'_'.$attribute_name.'_'.$customerId.'.'.$extension;
                                if (move_uploaded_file($_FILES[$attribute_name]['tmp_name'], $new_folder)) {
                                    $custom_values->updateCustomFieldValue(
                                        $customerId,
                                        $inputtype,
                                        $field_id,
                                        $filename
                                    );
                                }
                            }

                            if (in_array($pathinfo['extension'], $this->img_type)) {
                                $extension = 'gif';
                                if ($extension == 'gif') {
                                    $temp = explode('.', $_FILES[$attribute_name]['name']);
                                    $moduleImagePath = 'modules/wkcustomregistrationfield/views/img/';
                                    $new_folder = $moduleImagePath.$temp['0'].'_'.$attribute_name.'_'.$customerId;
                                    $new_folder = $new_folder.'.'.$extension;
                                    $filename = $temp['0'].'_'.$attribute_name.'_'.$customerId.'.'.$extension;
                                    if (move_uploaded_file($_FILES[$attribute_name]['tmp_name'], $new_folder)) {
                                        $custom_values->updateCustomFieldValue(
                                            $customerId,
                                            $inputtype,
                                            $field_id,
                                            $filename
                                        );
                                    }
                                } else {
                                    if (is_array($file)
                                        && ($tmp_name = tempnam(_PS_TMP_IMG_DIR_, 'PS'))
                                        && move_uploaded_file($file['tmp_name'], $tmp_name)
                                    ) {
                                        if (ImageManager::resize(
                                            $tmp_name,
                                            dirname(__FILE__).'/views/img/'.$img_name
                                        )
                                        ) {
                                            $custom_values->updateCustomFieldValue(
                                                $customerId,
                                                $inputtype,
                                                $field_id,
                                                $img_name
                                            );
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    /**
     * [downloadMediaContent -> download media content].
     *
     * @param [type] $download_id [image or file id]
     *
     * @return [type] [description]
     */
    public function downloadMediaContent($download_id)
    {
        $custom_values = new RegistrationCustomFieldValues();
        $get_data = $custom_values->getDownloadData($download_id);
        $file_path = _PS_MODULE_DIR_.'wkcustomregistrationfield/views/img/'.$get_data[0]['field_value'];
        if (!file_exists($file_path)) {
            $this->context->controller->errors[] = Tools::displayError('Image Not exist');
        } else {
            set_time_limit(0);
            $this->outputFile($file_path, ''.$get_data[0]['field_value'].'', 'text/plain');
        }
    }

    /**
     * [outputFile -> php code for download content].
     *
     * @param [type] $file      [file which force to download]
     * @param [type] $name      [name of the file]
     * @param string $mime_type [type of the file]
     *
     * @return [type] [description]
     */
    public function outputFile($file, $name, $mime_type = '')
    {
        if (!is_readable($file)) {
            die('File not found or inaccessible!');
        }

        $name = rawurldecode($name);
        $known_mime_types = array(
            'pdf' => 'application/pdf',
            'txt' => 'text/plain',
            'html' => 'text/html',
            'htm' => 'text/html',
            'exe' => 'application/octet-stream',
            'zip' => 'application/zip',
            'doc' => 'application/msword',
            'xls' => 'application/vnd.ms-excel',
            'ppt' => 'application/vnd.ms-powerpoint',
            'gif' => 'image/gif',
            'png' => 'image/png',
            'jpeg' => 'image/jpg',
            'jpg' => 'image/jpg',
            'php' => 'text/plain',
            );
        if ($mime_type == '') {
            $file_extension = Tools::strtolower(Tools::substr(strrchr($file, '.'), 1));
            if (array_key_exists($file_extension, $known_mime_types)) {
                $mime_type = $known_mime_types[$file_extension];
            } else {
                $mime_type = 'application/force-download';
            }
        }
        @ob_end_clean();
        if (ini_get('zlib.output_compression')) {
            ini_set('zlib.output_compression', 'Off');
        }

        header('Content-Type: '.$mime_type);
        header('Content-Disposition: attachment; filename="'.$name.'"');
        header('Content-Transfer-Encoding: binary');
        header('Content-Length: '.filesize($file));
        header('Accept-Ranges: bytes');
        header('Cache-control: private');
        header('Pragma: private');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');

        @set_time_limit(0);
        $fp = fopen($file, 'rb');

        if ($fp && is_resource($fp)) {
            while (!feof($fp)) {
                echo fgets($fp, 16384);
            }
        }

        exit;
    }
}
