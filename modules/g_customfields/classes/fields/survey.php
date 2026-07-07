<?php
/**
* The file is Field Config of module. Do not modify the file if you want to upgrade the module in future
* 
* @author    Globo Software Solution JSC <contact@globosoftware.net>
* @copyright  2017 Globo., Jsc
* @license   please read license in file license.txt
* @link	     http://www.globosoftware.net
*/

class Surveyfield
{
    public  function getInfo()
	{
		return array(
                'label' => $this->l('Survey'),
                'desc' => $this->l('../modules/g_customfields/views/img/survey.png'),
                'possition' =>10
                );
	}
    public function getConfig()
	{
	   $label_pos = array(
            array('value' => '0','name' => 'Top'),
            array('value' => '1','name' => 'Left'),
            array('value' => '2','name' => 'Right'),
            array('value' => '3','name' => 'Hidden'),
        );
		$inputs = array(
            array(
				'type' => 'hidden',
				'name' => 'type',
			),
            array(
				'type' => 'text',
				'name' => 'label',
                'lang'=>true,
				'label' => $this->l('Label'),
                'required'=>true,
                'class'=>'gvalidate  gvalidate_isRequired',
			),
			array(
				'type' => 'text',
				'name' => 'name',
				'label' => $this->l('Name'),
                'class'=>'gvalidate gvalidate_isName gvalidate_isRequired',
                'required'=>true
			),
            array(
                'type' => (version_compare(_PS_VERSION_,'1.6') == -1) ? 'radio' : 'switch',
                'label' => $this->l('Required field'),
                'name' => 'required',
                'required' => false,
                'is_bool' => true,
                'values' => array(array(
                        'id' => 'required_on',
                        'value' => 1,
                        'label' => $this->l('Yes')), array(
                        'id' => 'required_off',
                        'value' => 0,
                        'label' => $this->l('No')))),
            array(
                'type' => 'select',
                'label' => $this->l('Label position'),
                'name' => 'labelpos',
                'required' => false,
                'lang' => false,
                'options' => array(
                    'query' => $label_pos,
                    'id' => 'value',
                    'name' => 'name'
                )),
            array(
				'type' => 'multival',
				'name' => 'value',
                'id' => 'value',
                'lang' => true,
				'label' => $this->l('Options'),
			),
            array(
				'type' => 'multival',
				'name' => 'description',
                'id' => 'description',
                'lang' => true,
				'label' => $this->l('Colurms'),
			),
            array(
				'type' => 'text',
				'name' => 'classatt',
				'label' => $this->l('Class'),
                'class'=>'gvalidate gvalidate_isClass',
			),
            array(
                'type' => (version_compare(_PS_VERSION_,'1.6') == -1) ? 'radio' : 'switch',
                'label' => $this->l('Show the fields as a column on admin list'),
                'name' => 'showinlistadmin',
                'required' => false,
                'is_bool' => true,
                'values' => array(array(
                        'id' => 'showinlistadmin_on',
                        'value' => 1,
                        'label' => $this->l('Yes')), array(
                        'id' => 'showinlistadmin_off',
                        'value' => 0,
                        'label' => $this->l('No')))),
            array(
                'type' => (version_compare(_PS_VERSION_,'1.6') == -1) ? 'radio' : 'switch',
                'label' => $this->l('Editable by Customer'),
                'name' => 'usercanedit',
                'desc' => $this->l('Only use for Registration field'),
                'required' => false,
                'is_bool' => true,
                'values' => array(array(
                        'id' => 'usercanedit_on',
                        'value' => 1,
                        'label' => $this->l('Yes')), array(
                        'id' => 'usercanedit_off',
                        'value' => 0,
                        'label' => $this->l('No')))),
		);
		return $inputs;
	}
    public function l($string, $specific = false)
	{
		return Translate::getModuleTranslation('g_customfields', $string, ($specific) ? $specific : 'g_customfields');
	}
}