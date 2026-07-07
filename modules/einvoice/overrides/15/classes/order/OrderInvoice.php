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

class OrderInvoice extends OrderInvoiceCore
{
    public function getProductsDetail()
    {
        $products = parent::getProductsDetail();

        $einvoice = Module::getInstanceByName('einvoice');
        if (isset($einvoice) && isset($einvoice->active) && $einvoice->active) {
            $types = array(
                1 => $einvoice->l('Dispositivo medico o Dispositivo diagnostico in vitro'),
                2 => $einvoice->l('Sistema o kit assemblato')
            );
            foreach ($products as $key => $product) {
                $option_medical_type = 0;
                $option_medical_ref = null;

                $options = EIProductOptions::getProductOptions((int)$product['product_id']);
                if (!empty($options)) {
                    $option_medical_type = (int)$options['medical_type'];
                    $option_medical_ref = (int)$options['medical_ref'];
                }
                if ($option_medical_type != 0) {
                    $products[$key]['product_name'] = $products[$key]['product_name']."\n(".(string)$option_medical_ref.' - '.(string)$types[(string)$option_medical_type].')';
                }
            }
        }

        return $products;
    }
}
