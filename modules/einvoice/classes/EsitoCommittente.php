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

class EsitoCommittente extends AbstractNotice
{
    /**
     * Constants for root element ("NotificaEsitoCommittente")
     */
    const ROOT_TAG_NAME   = 'NotificaEsitoCommittente';

    /**
     * Constants for "Esito"
     */
    const EC01 = 'EC01';
    const EC02 = 'EC02';

    /**
     * Notice elements
     */
    public static $templateArray = array(
        'IdentificativoSdI' => '',
        'RiferimentoFattura' => array(
            'NumeroFattura' => '',
            'AnnoFattura' => ''
        ),
        'Esito' => ''
    );

    /**
     * Populate notice values from invoice
     */
    public function setValuesFromInvoice($invoice, $body = 1)
    {
        $body = $invoice->getBody($body);
        $this->setValue('NumeroFattura', $invoice->getValue(".//DatiGeneraliDocumento/Numero", $body));

        $anno = Tools::substr($invoice->getValue('.//DatiGeneraliDocumento/Data', $body), 0, 4);
        $this->setValue('AnnoFattura', $anno);

        return $this;
    }
}
