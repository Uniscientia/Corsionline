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

class AdminManageRegistrationCustomFieldController extends ModuleAdminController
{
    public function __construct()
    {
        $this->bootstrap = true;
        $this->table = 'wk_registration_custom_field';
        $this->className = 'RegistrationCustomField';
        $this->identifier = 'id';
        $this->context = Context::getContext();
        $this->_join =
            'Left join `'._DB_PREFIX_.'wk_registration_custom_field_type` wrcf ON (wrcf.`id` = a.`inputtype`)';
        $this->_join .= 'Left join `'._DB_PREFIX_.'wk_registration_custom_field_lang` wkrcfl on (a.`id` = wkrcfl.`id`)';
        $this->_where = 'AND wkrcfl.`id_lang` = '.(int) $this->context->language->id;
        $this->_select = '
            wrcf.`field_type`,
            wkrcfl.`default_value` as default_value,
            wkrcfl.`label_name` as label_name';

        $this->addRowAction('edit');
        $this->addRowAction('delete');

        parent::__construct();

        $this->fields_list = array(
                'id' => array(
                    'title' => $this->l('Id') ,
                    'align' => 'center',
                ),
                'field_type' => array(
                    'title' => $this->l('Input Type') ,
                    'align' => 'center',
                ),
                'label_name' => array(
                    'title' => $this->l('Label Name') ,
                    'align' => 'center',
                ),
                'default_value' => array(
                    'title' => $this->l('Default Value') ,
                    'align' => 'center',
                ),
                'active' => array(
                    'title' => $this->l('Status'),
                    'active' => 'status',
                    'align' => 'center',
                    'type' => 'bool',
                    'orderby' => false,
                ),
            );

        $this->bulk_actions = array(
            'delete' => array(
                'text' => $this->l('Delete selected'),
                'confirm' => $this->l('Delete selected items?')
            )
        );
    }

    public function setMedia($isNewTheme = false)
    {
        parent::setMedia($isNewTheme);
        Media::addJsDef(
            array(
                'custom_field_controller' => $this->context->link->getAdminLink('AdminManageRegistrationCustomField')
            )
        );
        $this->addJS(array(_MODULE_DIR_.$this->module->name.'/views/js/customform.js'));
        $this->addCSS(array(_MODULE_DIR_.$this->module->name.'/views/css/customform.css'));
    }

    public function initToolbar()
    {
        parent::initToolbar();
        if (empty($this->display)) {
            $this->page_header_toolbar_btn['new'] = array(
                'href' => self::$currentIndex.'&add'.$this->table.'&token='.$this->token,
                'desc' => $this->l('Add Custom Field'),
            );
        }
    }

    public function initContent()
    {
        // download code start
        if (Tools::getValue('source_image')) {
            $download_id = Tools::getValue('source_image');
            $this->module->downloadMediaContent($download_id);
        }
        parent::initContent();
    }

    public function renderForm()
    {
        $obj_custom_field_type = new RegistrationCustomInputFieldType();
        $obj_custom_field_validation = new RegistrationCustomFieldValidation();
        $input_type_field = $obj_custom_field_type->getCustomInputTypeField();
        $input_validation = $obj_custom_field_validation->getCustomFieldValidation();
        $this->context->smarty->assign('inputtypefield', $input_type_field);
        $this->context->smarty->assign('inputvalidation', $input_validation);

        $this->context->smarty->assign(
            array(
                'languages' => Language::getLanguages(),
                'json_languages' => json_encode(Language::getLanguages()),
                'total_languages' => count(Language::getLanguages()),
                'current_lang' => Language::getLanguage((int)Configuration::get('PS_LANG_DEFAULT')),
                'json_current_lang' => json_encode(Language::getLanguage((int)Configuration::get('PS_LANG_DEFAULT'))),
                'set' => 0,
            )
        );

        Media::addJsDef(
            array(
                'languages' => Language::getLanguages(),
                'total_languages' => count(Language::getLanguages()),
                'current_lang' => Language::getLanguage((int)Configuration::get('PS_LANG_DEFAULT')),
                'displayValue' => $this->l('Display Value'),
                'remove' => $this->l('Remove'),
            )
        );

        if ($this->display == 'add') {
            $this->context->smarty->assign(
                array(
                    'set' => 1,
                )
            );
        } elseif ($this->display == 'edit') {
            $id = Tools::getValue('id');
            $obj_custom = new RegistrationCustomField($id);
            $obj_custom_field_option = new RegistrationCustomFieldOptions();
            $obj_custom_field_dropdown = new RegistrationCustomMultipleOptions();
            $values = $obj_custom_field_option->getCustomFieldOptions($id);
            $multiple_values = $obj_custom_field_dropdown->getCustomDropdownOptions($id);

            if ($multiple_values) {
                $i = 1;
                $options = array();
                for ($x = 0; $x < count($multiple_values); $x++) {
                    $options[] = $i;
                    $i++;
                }
                $edit_max_options = implode($options, ',');

                if ($edit_max_options) {
                    $this->context->smarty->assign('edit_max_options', $edit_max_options);
                }
            }
            $fieldValueIds = array();
            if (!empty($multiple_values)) {
                foreach ($multiple_values as $val) {
                    $fieldValueIds[] = $val['id'];
                }
            }

            $this->context->smarty->assign('custom_field', $obj_custom);
            $this->context->smarty->assign('custom_field_values', $values[0]);
            $this->context->smarty->assign('custom_multiple_field_values', $multiple_values);
            $this->context->smarty->assign('custom_multiple_field_creatd_val', $fieldValueIds);
        }
        $this->fields_form = array(
            'submit' => array(
                'title' => $this->l('Save'),
            ),
        );

        return parent::renderForm();
    }

    public function processSave()
    {
        if (Tools::isSubmit('SubmitAddCustomField')) {
            $obj_custom = new RegistrationCustomField();

            $id = Tools::getValue('id');
            $inputtype = Tools::getValue('inputtype');
            $attribute_name = trim(Tools::getValue('attribute_name'));
            $field_req = Tools::getValue('field_req');
            $show_in_ac_info = Tools::getValue('show_in_account');
            $status_info = Tools::getValue('status_info');
            $char_limit = Tools::getValue('char_limit');
            $alreadySavedValue = Tools::getValue('wk_custom_values');

            if ($inputtype != ('1' || '2')) {
                $default_value = 'N/A';
            }

            $as_placeholder = Tools::getValue('as_placeholder');
            $validationtype = Tools::getValue('validationtype');
            $multiple = Tools::getValue('multiple');
            $file_type = 0;
            if ($as_placeholder == 'on') {
                $as_placeholder = '1';
            } else {
                $as_placeholder = '0';
            }

            if (!$id) {
                if (empty($inputtype)) {
                    $this->errors[] = $this->l('Please select input type');
                }
                $exist_attr_name = $obj_custom->getExistAttrName($attribute_name);
                if ($attribute_name == '') {
                    $this->errors[] = $this->l('Attribute name is required field');
                } elseif (!$this->validateHtml($attribute_name)) {
                    $this->errors[] = $this->l('Attribute name is not valid');
                } else {
                    if ($exist_attr_name) {
                        $this->errors[] = $this->l('Attribute name already exist');
                    }
                }
            }

            if ($inputtype == 1) {
                // textbox input type
                if ($char_limit > 250) {
                    $this->errors[] = $this->l('Maximum character limit is 250');
                } elseif ($char_limit < 10) {
                    $this->errors[] = $this->l('Character length must be 10 or above');
                }
                if (empty($validationtype) || $validationtype == 1) {
                    $this->errors[] = $this->l('Invalid validation type');
                }
            }

            if ($inputtype == 2) {
                // textbox and textarea input type
                if (empty($char_limit)) {
                    $this->errors[] = $this->l('Specify character limit');
                } elseif ($char_limit < 10) {
                    $this->errors[] = $this->l('Character length must be 10 or above');
                } elseif ($char_limit > 1000) {
                    $this->errors[] = $this->l('Maximum character limit is 1000');
                }
            }

            $languages = Language::getLanguages();
            $langId = $this->context->language->id;
            if (!Tools::getValue('label_name_'.$langId)) {
                if (1 < count($languages)) {
                    $this->errors[] =
                        $this->l('Label name is required in ').$this->context->language->name;
                } else {
                    $this->errors[] = $this->l('Label name is required');
                }
            } else {
                $label_name_error = 0;
                $default_value_error = 0;
                foreach ($languages as $language) {
                    if (is_numeric(Tools::getValue('label_name_'.$language['id_lang']))) {
                        $label_name_error = 1;
                    } elseif (Tools::strlen(Tools::getValue('label_name_'.$language['id_lang'])) > 25) {
                        $label_name_error = 2;
                    } elseif (!$this->validateHtml(Tools::getValue('label_name_'.$language['id_lang']))) {
                        $label_name_error = 3;
                    }

                    if (Tools::getValue('default_value_'.$language['id_lang'])) {
                        $default_value = Tools::getValue('default_value_'.$language['id_lang']);
                        if (Tools::strlen($default_value) > $char_limit) {
                            $default_value_error = 1;
                        } elseif ($inputtype == 1 && $validationtype == 2 && !Validate::isEmail($default_value)) {
                            $default_value_error = 2;
                        } elseif ($inputtype == 1 && $validationtype == 4 && !is_numeric($default_value)) {
                            $default_value_error = 3;
                        } elseif ($inputtype == 1 && $validationtype == 3 && !Validate::isName($default_value)) {
                            $default_value_error = 4;
                        }
                    }
                }

                if ($label_name_error == 1) {
                    $this->errors[] = $this->l('Label name should be string type');
                } elseif ($label_name_error == 2) {
                    $this->errors[] = $this->l('Label name can not be more than 25 character');
                } elseif ($label_name_error == 3) {
                    $this->errors[] = $this->l('Label name is not valid');
                }

                if ($default_value_error == 1) {
                    $this->errors[] =
                        $this->l('Default value can not be more than character limit');
                } elseif ($default_value_error == 2) {
                    $this->errors[] =
                        $this->l('Default value must be email type');
                } elseif ($default_value_error == 3) {
                    $this->errors[] = $this->l('Default value must be numeric type');
                } elseif ($default_value_error == 4) {
                    $this->errors[] = $this->l('Default value must be string type');
                } elseif ($default_value_error == 5) {
                    $this->errors[] = $this->l('Default value must be less than 128 characters');
                }

                if (empty($attribute_name)) {
                    $this->errors[] = $this->l('Provide attribute name for input type');
                } elseif (!preg_match(
                    Tools::cleanNonUnicodeSupport('/^[^0-9!<>,;?=+()@#"°{}$%:]*$/u'),
                    Tools::stripslashes($attribute_name)
                )) {
                    $this->errors[] = $this->l('Attribute name should be string type');
                } elseif (Tools::strlen($attribute_name) > 15) {
                    $this->errors[] =
                        $this->l('Attribute name can not be more than 15 character');
                }
                $attribute_name = str_replace(' ', '_', $attribute_name);
            }

            if ($inputtype == 3) {
                // Radio input type
                $radioBoxError = 0;
                if (!Tools::getValue('radio_left_value_'.$langId)) {
                    if (1 < count($languages)) {
                        $this->errors[] =
                            $this->l('Enter radio button value in ').$this->context->language->name;
                    } else {
                        $this->errors[] = $this->l('Enter radio button value.');
                    }
                    foreach ($languages as $language) {
                        if (Tools::getValue('radio_left_value_'.$language['id_lang'])) {
                            $radioLeft = Tools::getValue('radio_left_value_'.$language['id_lang']);
                            if (!$this->validateHtml($radioLeft)) {
                                $radioBoxError = 1;
                            }
                        }
                    }
                } elseif (!Tools::getValue('radio_right_value_'.$langId)) {
                    if (1 < count($languages)) {
                        $this->errors[] =
                            $this->l('Enter radio button value in ').$this->context->language->name;
                    } else {
                        $this->errors[] = $this->l('Enter radio button value.');
                    }
                    foreach ($languages as $language) {
                        if (Tools::getValue('radio_right_value_'.$language['id_lang'])) {
                            $radioRight = Tools::getValue('radio_right_value_'.$language['id_lang']);
                            if (!$this->validateHtml($radioRight)) {
                                $radioBoxError = 1;
                            }
                        }
                    }
                }
                if ($radioBoxError) {
                    $this->errors[] = $this->l('Checkbox value are not valid.');
                }
            }

            if ($inputtype == 4) {
                // Checkbox input type
                $checkboxError = 0;
                $max_options = explode(',', Tools::getValue('max_options'));
                foreach ($max_options as $option) {
                    if (!Tools::getValue('mp_check_val_'.$option.'_'.$langId)) {
                        if (1 < count($languages)) {
                            $this->errors[] =
                                $this->l('Enter Checkbox label in ').$this->context->language->name;
                        } else {
                            $this->errors[] = $this->l('Enter Checkbox label.');
                        }
                    }
                    foreach ($languages as $language) {
                        if (Tools::getValue('mp_check_val_'.$language['id_lang'])) {
                            $checkVal = Tools::getValue('mp_check_val_'.$language['id_lang']);
                            if (!$this->validateHtml($checkVal)) {
                                $checkboxError = 1;
                            }
                        }
                    }
                }
                if ($checkboxError) {
                    $this->errors[] = $this->l('Enter Checkbox are not valid.');
                }
            }

            if ($inputtype == 5) {
                // File input type

                $file_image = Tools::getValue('file_image');
                $file_doc = Tools::getValue('file_doc');

                if ($file_image && $file_doc) {
                    $file_type = 3;
                } elseif ($file_image && !$file_doc) {
                    $file_type = $file_image;
                } elseif (!$file_image && $file_doc) {
                    $file_type = $file_doc;
                }

                if (empty($file_image) && empty($file_doc)) {
                    $this->errors[] = $this->l('Select atleast one file type');
                }
            }

            if ($inputtype == 6) {
                // Dropdown input type
                $dropDownError = 0;
                $max_options = explode(',', Tools::getValue('max_options'));
                foreach ($max_options as $option) {
                    if (!Tools::getValue('display_value_'.$option.'_'.$langId)) {
                        if (1 < count($languages)) {
                            $this->errors[] =
                                $this->l('Drop Down Value is required in ').$this->context->language->name;
                        } else {
                            $this->errors[] = $this->l('Drop Down Value is required');
                        }
                    }
                    foreach ($languages as $language) {
                        if (Tools::getValue('display_value_'.$language['id_lang'])) {
                            $dropVal = Tools::getValue('display_value_'.$language['id_lang']);
                            if (!$this->validateHtml($dropVal)) {
                                $dropDownError = 1;
                            }
                        }
                    }
                }
                if ($dropDownError) {
                    $this->errors[] = $this->l('Drop Down Values are not valid');
                }
            }

            if (empty($this->errors)) {
                if ($id) {
                    $obj_custom = new RegistrationCustomField($id);
                } else {
                    $obj_custom = new RegistrationCustomField();
                }
                $obj_custom->inputtype = $inputtype;
                //$obj_custom->label_name = $label_name;
                $obj_custom->attribute_name = $attribute_name;
                $obj_custom->validation_type = $validationtype;
                $obj_custom->char_limit = $char_limit;
                $obj_custom->field_req = $field_req;
                $obj_custom->file_type = $file_type;
                $obj_custom->multiple = $multiple;
                //$obj_custom->default_value = $default_value;
                $obj_custom->asplaceholder = $as_placeholder;
                $obj_custom->show_in_ac_info = $show_in_ac_info;
                $obj_custom->active = $status_info;

                foreach (Language::getLanguages(false) as $language) {
                    $label_name_lang_id = $language['id_lang'];
                    $default_value_lang_id = $language['id_lang'];

                    if (!Tools::getValue('label_name_'.$language['id_lang'])) {
                        $label_name_lang_id = $langId;
                    }

                    if (!Tools::getValue('default_value_'.$language['id_lang'])) {
                        $default_value_lang_id = $langId;
                    }

                    $obj_custom->label_name[$language['id_lang']] = Tools::getValue('label_name_'.$label_name_lang_id);
                    $obj_custom->default_value[$language['id_lang']] =
                        Tools::getValue('default_value_'.$default_value_lang_id);
                }

                $result = $obj_custom->save();
                if ($result) {
                    $is_inserted = $obj_custom->id;
                    if ($is_inserted) {
                        if ($inputtype == 3) {
                            // Radio input type processing
                            $obj_customfield_option = new RegistrationCustomFieldOptions();
                            if ($id) {
                                $fieldOptionId = $obj_customfield_option->getCustomFieldOptionIdByCustomFieldId(
                                    $is_inserted
                                );
                                if ($fieldOptionId) {
                                    unset($obj_customfield_option);
                                    $obj_customfield_option = new RegistrationCustomFieldOptions($fieldOptionId);
                                }
                            }

                            $obj_customfield_option->inputtype_id = $is_inserted;

                            foreach (Language::getLanguages(false) as $language) {
                                $radio_left_lang_id = $language['id_lang'];
                                $radio_right_lang_id = $language['id_lang'];

                                if (!Tools::getValue('radio_left_value_'.$language['id_lang'])) {
                                    $radio_left_lang_id = $langId;
                                }

                                if (!Tools::getValue('radio_right_value_'.$language['id_lang'])) {
                                    $radio_right_lang_id = $langId;
                                }

                                $obj_customfield_option->left_value[$language['id_lang']] = Tools::getValue(
                                    'radio_left_value_'.$radio_left_lang_id
                                );
                                $obj_customfield_option->right_value[$language['id_lang']] = Tools::getValue(
                                    'radio_right_value_'.$radio_right_lang_id
                                );
                            }

                            $obj_customfield_option->save();
                            unset($obj_customfield_option);
                        }

                        if ($inputtype == 4) {
                            //  Checkbox input type processing
                            if ($id) {
                                $obj_customdropdown_option = new RegistrationCustomMultipleOptions();
                                $obj_customdropdown_option->deleteCustomDropDownField($is_inserted, $alreadySavedValue);
                            }

                            $max_options = explode(',', Tools::getValue('max_options'));
                            foreach ($max_options as $option) {
                                $oldOptId = Tools::getValue('old_value_'.$option);
                                $obj_customdropdown_option = new RegistrationCustomMultipleOptions($oldOptId);
                                $obj_customdropdown_option->inputtype_id = $is_inserted;

                                foreach (Language::getLanguages(false) as $language) {
                                    $display_value_lang_id = $language['id_lang'];
                                    if (!Tools::getValue('mp_check_val_'.$option.'_'.$language['id_lang'])) {
                                        $display_value_lang_id = $langId;
                                    }

                                    $obj_customdropdown_option->display_value[$language['id_lang']] = Tools::getValue(
                                        'mp_check_val_'.$option.'_'.$display_value_lang_id
                                    );
                                }

                                $obj_customdropdown_option->save();

                                unset($obj_customdropdown_option);
                            }
                        }
                        if ($inputtype == 6) {
                            // Dropdown type input processing
                            if ($id) {
                                $obj_customdropdown_option = new RegistrationCustomMultipleOptions();
                                $obj_customdropdown_option->deleteCustomDropDownField(
                                    $is_inserted,
                                    $alreadySavedValue
                                );
                            }
                            $max_options = explode(',', Tools::getValue('max_options'));
                            foreach ($max_options as $option) {
                                $oldOptId = Tools::getValue('old_value_'.$option);
                                $obj_customdropdown_option = new RegistrationCustomMultipleOptions($oldOptId);
                                foreach (Language::getLanguages(false) as $language) {
                                    $display_value_lang_id = $language['id_lang'];
                                    $obj_customdropdown_option->inputtype_id = $is_inserted;
                                    if (!Tools::getValue('display_value_'.$option.'_'.$language['id_lang'])) {
                                        $display_value_lang_id = $langId;
                                    }

                                    $obj_customdropdown_option->display_value[$language['id_lang']] = Tools::getValue(
                                        'display_value_'.$option.'_'.$display_value_lang_id
                                    );
                                }
                                $obj_customdropdown_option->save();
                                unset($obj_customdropdown_option);
                            }
                        }
                    }
                }
                Tools::redirectAdmin(self::$currentIndex.'&conf=4&token='.$this->token);
            } else {
                if ($id) {
                    $this->display = 'edit';
                } else {
                    $this->display = 'add';
                }
            }
        }
    }

    public function ajaxProcessChangeOptionValue()
    {
        $optionId = Tools::getValue('optionId');
        $langId = Tools::getValue('langId');
        $value = Tools::getValue('option');
        if (RegistrationCustomMultipleOptions::updateDropdownOptionValue($optionId, $langId, $value)) {
            die(json_encode(array('success' => 1)));
        }
        die(json_encode(array('success' => 0)));
    }


    private function validateHtml($value)
    {
        if (preg_match('/<[\s]*script/ims', $value) || preg_match('/.*script\:/ims', $value)) {
            return false;
        }
        return true;
    }
}
