<?php
/**
 * ---------------------------------------------------------------------------
 * COWORK — Asterope / Uniscientia
 * 20/04/2026 — AEKW-T5 Meta Pixel Advanced Matching
 *
 * Override di FrontController che espone via Smarty la variabile $amatch
 * con i dati utente già hashati SHA-256 pronti per Meta Advanced Matching.
 *
 * Destinazione:
 *   override/classes/controller/FrontController.php
 *
 * Dopo il deploy:
 *   1. Svuotare la cache PrestaShop (admin -> Parametri avanzati -> Prestazioni -> Svuota cache)
 *   2. Eliminare il file cache/class_index.php se presente
 *   3. Verificare l'override su una scheda prodotto con utente loggato
 *
 * Rollback:
 *   Rinominare questo file in FrontController.php.bak, svuotare cache.
 *   La variabile $amatch non sarà più assegnata; il head.tpl modificato
 *   rileva l'assenza con isset() e torna al pixel init senza Advanced Matching.
 * ---------------------------------------------------------------------------
 */

class FrontController extends FrontControllerCore
{
    /**
     * Override: popola la variabile Smarty $amatch con hash SHA-256 dei dati
     * cliente per Meta Advanced Matching.
     */
    public function initContent()
    {
        parent::initContent();

        $amatchData = [
            'em' => '',
            'ph' => '',
            'fn' => '',
            'ln' => '',
            'ct' => '',
            'zp' => '',
            'ge' => '',
        ];

        try {
            if (isset($this->context->customer) && $this->context->customer->isLogged()) {
                $c = $this->context->customer;

                $amatchData['em'] = $this->hashAmatch($c->email);
                $amatchData['fn'] = $this->hashAmatch($c->firstname);
                $amatchData['ln'] = $this->hashAmatch($c->lastname);

                // Gender: Meta vuole 'm' o 'f' in lowercase hashati
                if ((int) $c->id_gender === 1) {
                    $amatchData['ge'] = $this->hashAmatch('m');
                } elseif ((int) $c->id_gender === 2) {
                    $amatchData['ge'] = $this->hashAmatch('f');
                }

                // Recupera indirizzo di fatturazione / default per ph, ct, zp
                $addresses = $c->getAddresses((int) $this->context->language->id);
                if (!empty($addresses) && is_array($addresses)) {
                    $a = $addresses[0];

                    // Telefono: solo numeri, senza prefissi internazionali con +
                    $rawPhone = !empty($a['phone']) ? $a['phone'] : (!empty($a['phone_mobile']) ? $a['phone_mobile'] : '');
                    if (!empty($rawPhone)) {
                        $cleanPhone = preg_replace('/[^0-9]/', '', $rawPhone);
                        // Meta raccomanda formato E.164 senza +. Per IT: se parte con 3 (mobile) o 0 (fisso), prepend 39
                        if (!empty($cleanPhone) && (substr($cleanPhone, 0, 2) !== '39' || strlen($cleanPhone) < 11)) {
                            $cleanPhone = '39' . ltrim($cleanPhone, '0');
                        }
                        $amatchData['ph'] = $this->hashAmatch($cleanPhone);
                    }

                    if (!empty($a['city'])) {
                        // Rimuovi spazi, lowercase
                        $amatchData['ct'] = $this->hashAmatch(preg_replace('/\s+/', '', $a['city']));
                    }

                    if (!empty($a['postcode'])) {
                        $amatchData['zp'] = $this->hashAmatch($a['postcode']);
                    }
                }
            }
        } catch (Exception $e) {
            // In caso di errore non blocchiamo la pagina: variabili restano vuote,
            // il head.tpl ripiega su init senza Advanced Matching.
            if (defined('_PS_MODE_DEV_') && _PS_MODE_DEV_) {
                error_log('[AEKW-T5] Advanced Matching error: ' . $e->getMessage());
            }
        }

        $this->context->smarty->assign('amatch', $amatchData);
    }

    /**
     * Hash SHA-256 di una stringa in forma normalizzata come richiesto da Meta:
     *   - trim whitespace
     *   - lowercase UTF-8
     *   - SHA-256 hex digest
     *
     * Riferimento: https://developers.facebook.com/docs/marketing-api/conversions-api/parameters/customer-information-parameters
     */
    private function hashAmatch($value)
    {
        if (empty($value)) {
            return '';
        }
        $normalized = trim(mb_strtolower((string) $value, 'UTF-8'));
        if ($normalized === '') {
            return '';
        }
        return hash('sha256', $normalized);
    }
}