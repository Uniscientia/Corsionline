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

abstract class AbstractNotice extends AbstractDocument
{
    /**
     * Constants for root notice element
     */
    const ROOT_TAG_PREFIX = 'types';
    const ROOT_NAMESPACE  = 'http://www.fatturapa.gov.it/sdi/messaggi/v1.0';
    const SCHEMA_LOCATION = 'http://www.fatturapa.gov.it/sdi/messaggi/v1.0 MessaggiTypes_v1.0.xsd ';

    /**
     * Default destination dir where to save documents
     */
    protected static $defaultPrefixPath = null;

    /**
     * Constructor
     */
    public function __construct($file = null)
    {
        parent::__construct($file);

        if (null === $file) {
            $this->dom->documentElement->setAttribute('versione', '1.0');
        }
    }

    public function setFilenameFromInvoice($invoice, $suffix)
    {
        $filename = basename($invoice->getFilename(), '.xml').(string)$suffix.'.xml';
        return $this->setFilename($filename);
    }

    /**
     * Populate some notice values from invoice
     */
    abstract public function setValuesFromInvoice($invoice, $body = 1);
}
