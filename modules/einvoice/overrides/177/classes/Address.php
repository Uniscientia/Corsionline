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

class Address extends AddressCore
{
    /** @var int Customer Type */
    public $eicustomertype;

    /** @var string SDI */
    public $eisdi;

    /** @var string PEC */
    public $eipec;

    /** @var int PA */
    public $eipa;

    public function __construct($id_address = null, $id_lang = null)
    {
        parent::__construct($id_address, $id_lang);

        $einvoice = Module::getInstanceByName('einvoice');
        if (isset($einvoice) && isset($einvoice->active) && $einvoice->active) {
            $eiaddress = new EIAddress((int)$this->id);
            if (isset($eiaddress) && $eiaddress->id_address) {
                $this->eisdi = (string)$eiaddress->sdi_code;
                $this->eipec = (string)$eiaddress->pec_email;
                $this->eipa = (int)$eiaddress->is_pa;
            }
            unset($eiaddress);
        }
    }
}
