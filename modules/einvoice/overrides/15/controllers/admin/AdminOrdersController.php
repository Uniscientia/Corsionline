<?php
/**
 * E-Invoice
 *
 * @author    Ruggiero Marco
 * @copyright Copyright (c) 2019, PrestaBiz.com
 * @license   End User License Agreement (EULA)
 * @link      http://www.prestabiz.com
 * @email     info@prestabiz.com
 *
 * E' vietata la vendita, la distribuzione e la modifica anche parziale del codice sorgente
 * senza il consenso scritto del produttore.
 */

class AdminOrdersController extends AdminOrdersControllerCore
{
    public function __construct()
    {
        parent::__construct();

        if (isset($this->_select) && isset($this->fields_list['id_order'])) {
            $einvoice = Module::getInstanceByName('einvoice');
            if (isset($einvoice) && $einvoice->active) {
                foreach (array_keys($this->fields_list) as $key => $value) {
                    if ($value == 'id_pdf') {
                        break;
                    }
                }

                $part1 = array_slice($this->fields_list, 0, $key + 1);
                $part2 = array_slice($this->fields_list, $key + 1);

                $part1['id_xml'] = array(
                    'title' => $this->l('XML'),
                    'align' => 'text-center',
                    'orderby' => false,
                    'search' => false,
                    'remove_onclick' => true,
                    'callback' => 'getXMLIcons',
                    'callback_object' => $einvoice,
                );

                $this->fields_list = array_merge($part1, $part2);

                $this->_select .= ', a.`id_order` AS `id_xml` ';
            }
        }
    }
}
