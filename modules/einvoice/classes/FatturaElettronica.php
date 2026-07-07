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

class FatturaElettronica extends AbstractDocument
{
    const ROOT_TAG_PREFIX = 'p';
    const ROOT_TAG_NAME   = 'FatturaElettronica';
    const ROOT_NAMESPACE  = 'http://ivaservizi.agenziaentrate.gov.it/docs/xsd/fatture/v1.2';
    const SCHEMA_LOCATION = 'http://ivaservizi.agenziaentrate.gov.it/docs/xsd/fatture/v1.2 http://www.fatturapa.gov.it/export/fatturazione/sdi/fatturapa/v1.2/Schema_del_file_xml_FatturaPA_versione_1.2.xsd';

    protected static $allowedFormats = array('FPA12', 'FPR12');
    protected static $defaultPrefixPath = null;

    public static $templateArray = array(
        'FatturaElettronicaHeader' => array(
            'DatiTrasmissione' => array(
                'IdTrasmittente' => array(
                    'IdPaese' => '',
                    'IdCodice' => ''
                ),
                'ProgressivoInvio' => '',
                'FormatoTrasmissione' => '',
                'CodiceDestinatario' => '',
                'ContattiTrasmittente' => array(
                    'Telefono' => '',
                    'Email' => ''
                ),
                'PECDestinatario' => ''
            ),
            'CedentePrestatore' => array(
                'DatiAnagrafici' => array(
                    'IdFiscaleIVA' => array(
                        'IdPaese' => '',
                        'IdCodice' => ''
                    ),
                    'CodiceFiscale' => '',
                    'Anagrafica' => array(
                        'Denominazione' => '',
                        'Nome' => '',
                        'Cognome' => '',
                        'Titolo' => '',
                        'CodEORI' => ''
                    ),
                    'AlboProfessionale' => '',
                    'ProvinciaAlbo' => '',
                    'NumeroIscrizioneAlbo' => '',
                    'DataIscrizioneAlbo' => '',
                    'RegimeFiscale' => '',
                ),
                'Sede' => array(
                    'Indirizzo' => '',
                    'NumeroCivico' => '',
                    'CAP' => '',
                    'Comune' => '',
                    'Provincia' => '',
                    'Nazione' => ''
                ),
                'StabileOrganizzazione' => array(
                    'Indirizzo' => '',
                    'NumeroCivico' => '',
                    'CAP' => '',
                    'Comune' => '',
                    'Provincia' => '',
                    'Nazione' => ''
                ),
                'IscrizioneREA' => array(
                    'Ufficio' => '',
                    'NumeroREA' => '',
                    'CapitaleSociale' => '',
                    'SocioUnico' => '',
                    'StatoLiquidazione' => ''
                ),
                'Contatti' => array(
                    'Telefono' => '',
                    'Fax' => '',
                    'Email' => ''
                ),
                'RiferimentoAmministrazione' => ''
            ),
            'RappresentanteFiscale' => array(
                'DatiAnagrafici' => array(
                    'IdFiscaleIVA' => array(
                        'IdPaese' => '',
                        'IdCodice' => ''
                    ),
                    'CodiceFiscale' => '',
                    'Anagrafica' => array(
                        'Denominazione' => '',
                        'Nome' => '',
                        'Cognome' => '',
                        'Titolo' => '',
                        'CodEORI' => ''
                    ),
                ),
            ),
            'CessionarioCommittente' => array(
                'DatiAnagrafici' => array(
                    'IdFiscaleIVA' => array(
                        'IdPaese' => '',
                        'IdCodice' => ''
                    ),
                    'CodiceFiscale' => '',
                    'Anagrafica' => array(
                        'Denominazione' => '',
                        'Nome' => '',
                        'Cognome' => '',
                        'Titolo' => '',
                        'CodEORI' => ''
                    )
                ),
                'Sede' => array(
                    'Indirizzo' => '',
                    'NumeroCivico' => '',
                    'CAP' => '',
                    'Comune' => '',
                    'Provincia' => '',
                    'Nazione' => ''
                ),
                'StabileOrganizzazione' => array(
                    'Indirizzo' => '',
                    'NumeroCivico' => '',
                    'CAP' => '',
                    'Comune' => '',
                    'Provincia' => '',
                    'Nazione' => ''
                ),
                'RappresentanteFiscale' => array(
                    'IdFiscaleIVA' => array(
                        'IdPaese' => '',
                        'IdCodice' => ''
                    ),
                    'Denominazione' => '',
                    'Nome' => '',
                    'Cognome' => ''
                )
            ),
            'TerzoIntermediarioOSoggettoEmittente' => array(
                'DatiAnagrafici' => array(
                    'IdFiscaleIVA' => array(
                        'IdPaese' => '',
                        'IdCodice' => ''
                    ),
                    'CodiceFiscale' => '',
                    'Anagrafica' => array(
                        'Denominazione' => '',
                        'Nome' => '',
                        'Cognome' => '',
                        'Titolo' => '',
                        'CodEORI' => ''
                    )
                ),
            ),
            'SoggettoEmittente' => ''
        ),
        'FatturaElettronicaBody' => array(
            'DatiGenerali' => array(
                'DatiGeneraliDocumento' => array(
                    'TipoDocumento' => '',
                    'Divisa' => '',
                    'Data' => '',
                    'Numero' => '',
                    'DatiRitenuta' => array(
                        'TipoRitenuta' => '',
                        'ImportoRitenuta' => '',
                        'AliquotaRitenuta' => '',
                        'CausalePagamento' => ''
                    ),
                    'DatiBollo' => array(
                        'BolloVirtuale' => '',
                        'ImportoBollo' => ''
                    ),
                    'DatiCassaPrevidenziale' => array(
                        'TipoCassa' => '',
                        'AlCassa' => '',
                        'ImportoContributoCassa' => '',
                        'ImponibileCassa' => '',
                        'AliquotaIVA' => '',
                        'Ritenuta' => '',
                        'Natura' => '',
                        'RiferimentoAmministrazione' => ''
                    ),
                    'ScontoMaggiorazione' => array(
                        'Tipo' => '',
                        'Percentuale' => '',
                        'Importo' => ''
                    ),
                    'ImportoTotaleDocumento' => '',
                    'Arrotondamento' => '',
                    'Causale' => '',
                    'Art73' => ''
                ),
                'DatiOrdineAcquisto' => array(
                    'RiferimentoNumeroLinea' => '',
                    'IdDocumento' => '',
                    'Data' => '',
                    'NumItem' => '',
                    'CodiceCommessaConvenzione' => '',
                    'CodiceCUP' => '',
                    'CodiceCIG' => ''
                ),
                'DatiContratto' => array(
                    'RiferimentoNumeroLinea' => '',
                    'IdDocumento' => '',
                    'Data' => '',
                    'NumItem' => '',
                    'CodiceCommessaConvenzione' => '',
                    'CodiceCUP' => '',
                    'CodiceCIG' => ''
                ),
                'DatiConvenzione' => array(
                    'RiferimentoNumeroLinea' => '',
                    'IdDocumento' => '',
                    'Data' => '',
                    'NumItem' => '',
                    'CodiceCommessaConvenzione' => '',
                    'CodiceCUP' => '',
                    'CodiceCIG' => ''
                ),
                'DatiRicezione' => array(
                    'RiferimentoNumeroLinea' => '',
                    'IdDocumento' => '',
                    'Data' => '',
                    'NumItem' => '',
                    'CodiceCommessaConvenzione' => '',
                    'CodiceCUP' => '',
                    'CodiceCIG' => ''
                ),
                'DatiFattureCollegate' => array(
                    'RiferimentoNumeroLinea' => '',
                    'IdDocumento' => '',
                    'Data' => '',
                    'NumItem' => '',
                    'CodiceCommessaConvenzione' => '',
                    'CodiceCUP' => '',
                    'CodiceCIG' => ''
                ),
                'DatiSAL' => array(
                    'RiferimentoBase' => ''
                ),
                'DatiDDT' => array(
                    'NumeroDDT' => '',
                    'DataDDT' => '',
                    'RiferimentoNumeroLinea' => ''
                ),
                'DatiTrasporto' => array(
                    'DatiAnagraficiVettore' => array(
                        'IdFiscaleIVA' => array(
                            'IdPaese' => '',
                            'IdCodice' => ''
                        ),
                        'CodiceFiscale' => '',
                        'Anagrafica' => array(
                            'Denominazione' => '',
                            'Nome' => '',
                            'Cognome' => '',
                            'Titolo' => '',
                            'CodEORI' => ''
                        ),
                        'NumeroLicenzaGuida' => ''
                    ),
                    'MezzoTrasporto' => '',
                    'CausaleTrasporto' => '',
                    'NumeroColli' => '',
                    'Descrizione' => '',
                    'UnitaMisuraPeso' => '',
                    'PesoLordo' => '',
                    'PesoNetto' => '',
                    'DataOraRitiro' => '',
                    'DataInizioTrasporto' => '',
                    'TipoResa' => '',
                    'IndirizzoResa' => array(
                        'Indirizzo' => '',
                        'NumeroCivico' => '',
                        'CAP' => '',
                        'Comune' => '',
                        'Provincia' => '',
                        'Nazione' => ''
                    ),
                    'DataOraConsegna' => '',
                ),
                'FatturaPrincipale' => array(
                    'NumeroFatturaPrincipale' => '',
                    'DataFatturaPrincipale' => ''
                )
            ),
            'DatiBeniServizi' => array(
                'DettaglioLinee' => array(
                    'NumeroLinea' => '',
                    'TipoCessionePrestazione' => '',
                    'CodiceArticolo' => array(
                        'CodiceTipo' => '',
                        'CodiceValore' => ''
                    ),
                    'Descrizione' => '',
                    'Quantita' => '',
                    'UnitaMisura' => '',
                    'DataInizioPeriodo' => '',
                    'DataFinePeriodo' => '',
                    'PrezzoUnitario' => '',
                    'ScontoMaggiorazione' => array(
                        'Tipo' => '',
                        'Percentuale' => '',
                        'Importo' => ''
                    ),
                    'PrezzoTotale' => '',
                    'AliquotaIVA' => '',
                    'Ritenuta' => '',
                    'Natura' => '',
                    'RiferimentoAmministrazione' => '',
                    'AltriDatiGestionali' => array(
                        'TipoDato' => '',
                        'RiferimentoTesto' => '',
                        'RiferimentoNumero' => '',
                        'RiferimentoData' => ''
                    )
                ),
                'DatiRiepilogo' => array(
                    'AliquotaIVA' => '',
                    'Natura' => '',
                    'SpeseAccessorie' => '',
                    'Arrotondamento' => '',
                    'ImponibileImporto' => '',
                    'Imposta' => '',
                    'EsigibilitaIVA' => '',
                    'RiferimentoNormativo' => ''
                )
            ),
            'DatiVeicoli' => array(
                'Data' => '',
                'TotalePercorso' => ''
            ),
            'DatiPagamento' => array(
                'CondizioniPagamento' => '',
                'DettaglioPagamento' => array(
                    'Beneficiario' => '',
                    'ModalitaPagamento' => '',
                    'DataRiferimentoTerminiPagamento' => '',
                    'GiorniTerminiPagamento' => '',
                    'DataScadenzaPagamento' => '',
                    'ImportoPagamento' => '',
                    'CodUfficioPostale' => '',
                    'CognomeQuietanzante' => '',
                    'NomeQuietanzante' => '',
                    'CFQuietanzante' => '',
                    'TitoloQuietanzante' => '',
                    'IstitutoFinanziario' => '',
                    'IBAN' => '',
                    'ABI' => '',
                    'CAB' => '',
                    'BIC' => '',
                    'ScontoPagamentoAnticipato' => '',
                    'DataLimitePagamentoAnticipato' => '',
                    'PenalitaPagamentiRitardati' => '',
                    'DataDecorrenzaPenale' => '',
                    'CodicePagamento' => ''
                )
            ),
            'Allegati' => array(
                'NomeAttachment' => '',
                'AlgoritmoCompressione' => '',
                'FormatoAttachment' => '',
                'DescrizioneAttachment' => '',
                'Attachment' => ''
            )
        )
    );

    protected $validator = null;

    /**
     * Constructor
     */
    public function __construct($arg)
    {
        $format = Tools::strtoupper((string)$arg);

        if (true === in_array($format, self::$allowedFormats)) {
            // New invoice
            parent::__construct();
            $this->dom->documentElement->setAttribute('versione', $format);
            $this->setValue('FormatoTrasmissione', $format);
        } else {
            // Load invoice from file
            parent::__construct((string)$arg);
        }
    }

    /**
     * Retrieve invoice filename from current element values
     * if $this->filename is not set
     */
    public function getFilename()
    {
        if (null !== $this->filename) {
            return $this->filename;
        }

        $progressivoInvio = $this->getValue('ProgressivoInvio');
        $codice = $this->getValue('IdCodice', 'CedentePrestatore');
        $paese = $this->getValue('IdPaese', 'CedentePrestatore');

        if (empty($progressivoInvio)) {
            throw new \Exception(__FUNCTION__ . ': ProgressivoInvio is empty');
        }
        if (empty($paese)) {
            throw new \Exception(__FUNCTION__ . ': IdPaese is empty');
        }
        if (empty($codice)) {
            throw new \Exception(__FUNCTION__ . ': IdCodice is empty');
        }

        return "{$paese}{$codice}_$progressivoInvio.xml";
    }

    /**
     * Override normalize to check for "Causale" length
     */
    public function normalize()
    {
        $bodies = $this->getBodies();

        foreach ($bodies as $body) {
            // Split "Causale" if needed
            $causaleCount = $this->query('DatiGeneraliDocumento/Causale', $body)->length;
            if ($causaleCount === 1) {
                $this->splitElement('DatiGeneraliDocumento/Causale', 200, $body);
            }
        }
        
        return parent::normalize();
    }

    public function validate()
    {
        if (null === $this->validator) {
            $this->validator = new \SlamFatturaElettronica\Validator();
        }

        $this->validator->assertValidXml($this->asXML());

        return $this;
    }

    /**
     * BODY
     ***************************************************************************
     */

    /**
     * Add body (invoice lot)
     */
    public function addBody($n = 1)
    {
        if ($n < 1) {
            return $this;
        }

        $body = $this->getBody();
        
        for ($i = 0; $i < $n; $i++) {
            $this->addElement($body->cloneNode(true), '/');
        }

        return $this;
    }

    /**
     * Retrieve all bodies as \DOMNodeList
     */
    public function getBodies()
    {
        return $this->query('FatturaElettronicaBody');
    }

    /**
     * Get body
     */
    public function getBody($bodyIndex = 1)
    {
        return $this->getElement("FatturaElettronicaBody[$bodyIndex]");
    }

    /**
     * Set number of bodies (invoice lot)
     */
    public function setBodyCount($n)
    {
        return $this->addBody($n - 1);
    }

    /**
     * LINE ITEMS
     ***************************************************************************
     */

    /**
     * Add line item
     */
    public function addLineItem($n, $bodyIndex = 1)
    {
        if ($n < 1) {
            return $this;
        }

        if ($bodyIndex < 1) {
            throw new \Exception("Invalid body index '$bodyIndex'");
        }

        $body = $this->getBody($bodyIndex);
        $line = $this->getElement('DettaglioLinee', $body);
        $parent = $this->getElement('DatiBeniServizi', $body);
        $beforeRef = $this->getElement('DatiRiepilogo', $body);

        for ($i = 0; $i < $n; $i++) {
            $this->addElement($line->cloneNode(true), $parent, $beforeRef);
        }

        return $this;
    }

    /**
     * Get line item i
     */
    public function getLineItem($i, $bodyIndex = 1)
    {
        $body = $this->getBody($bodyIndex);
        return $this->getElement("DettaglioLinee[$i]", $body);
    }

    /**
     * Set number of line items
     */
    public function setLineItemCount($n, $bodyIndex = 1)
    {
        return $this->addLineItem($n - 1, $bodyIndex);
    }
}
