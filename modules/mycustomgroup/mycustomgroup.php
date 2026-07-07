<?php
/**
 * @author Il Tuo Nome <la_tua_email@example.com>
 * @copyright 2025 Il Tuo Nome
 * @license http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class MyCustomGroup extends Module
{
    public function __construct()
    {
        $this->name = 'mycustomgroup';
        $this->tab = 'front_office_features'; // Categoria del modulo nel BO
        $this->version = '1.0.0';
        $this->author = 'Il Tuo Nome';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '1.7.0.0',
            'max' => _PS_VERSION_,
        ];
        $this->bootstrap = true; // Abilita l'uso di Bootstrap per il layout del modulo nel BO

        parent::__construct();

        $this->displayName = $this->l('Assegnazione Gruppo Registrazione Personalizzata');
        $this->description = $this->l('Assegna un gruppo cliente specifico ai nuovi utenti registrati, configurabile dal Back Office.');

        $this->confirmUninstall = $this->l('Sei sicuro di voler disinstallare il modulo? Tutte le configurazioni verranno perse.');
    }

    /**
     * Eseguito durante l'installazione del modulo.
     * Registra l'hook e salva un valore di configurazione iniziale.
     */
    public function install()
    {
        // Ottiene l'ID del gruppo 'Cliente' di default per PrestaShop (di solito 3)
        // Questo sarà il valore predefinito per il gruppo target configurabile.
        $defaultCustomerGroup = (int)Configuration::get('PS_CUSTOMER_GROUP');

        if (!parent::install() ||
            !$this->registerHook('actionCustomerAccountAdd') || // Registra il modulo all'hook
            // Salva l'ID del gruppo 'Cliente' come valore di configurazione predefinito
            !Configuration::updateValue('MYCUSTOMGROUP_TARGET_GROUP_ID', $defaultCustomerGroup)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Eseguito durante la disinstallazione del modulo.
     * Deregistra l'hook e pulisce i valori di configurazione.
     */
    public function uninstall()
    {
        if (!parent::uninstall() ||
            !Configuration::deleteByName('MYCUSTOMGROUP_TARGET_GROUP_ID') // Rimuove la configurazione salvata
        ) {
            return false;
        }

        return true;
    }

    /**
     * Questo metodo definisce il form di configurazione del modulo nel Back Office.
     */
    public function getContent()
    {
        $output = null;

        // Gestisce il salvataggio delle impostazioni quando il form viene inviato
        if (Tools::isSubmit('submit' . $this->name)) {
            $targetGroupId = (int)Tools::getValue('MYCUSTOMGROUP_TARGET_GROUP_ID');

            if ($targetGroupId > 0) {
                // Aggiorna il valore di configurazione nel database
                Configuration::updateValue('MYCUSTOMGROUP_TARGET_GROUP_ID', $targetGroupId);
                $output .= $this->displayConfirmation($this->l('Impostazioni aggiornate con successo.'));
            } else {
                $output .= $this->displayError($this->l('Seleziona un ID Gruppo valido.'));
            }
        }

        return $output . $this->displayForm();
    }

    /**
     * Genera il form HTML per la configurazione del modulo.
     */
    public function displayForm()
    {
        // Ottieni tutti i gruppi clienti disponibili per popolare il selettore
        $groups = Group::getGroups(Context::getContext()->language->id);
        $group_options = [];
        foreach ($groups as $group) {
            $group_options[] = [
                'id_option' => $group['id_group'],
                'name' => $group['name'],
            ];
        }

        // Definizione della struttura del form
        $form = [
            'form' => [
                'legend' => [
                    'title' => $this->l('Configurazione Assegnazione Gruppo al Registro'),
                    'icon' => 'icon-cogs',
                ],
                'input' => [
                    [
                        'type' => 'select',
                        'label' => $this->l('Gruppo da assegnare ai nuovi clienti:'),
                        'name' => 'MYCUSTOMGROUP_TARGET_GROUP_ID',
                        'required' => true,
                        'options' => [
                            'query' => $group_options, // Le opzioni generate dai gruppi
                            'id' => 'id_option',
                            'name' => 'name',
                        ],
                        'desc' => $this->l('Seleziona il gruppo a cui i nuovi clienti verranno assegnati dopo la registrazione. Il cliente manterrà anche il gruppo "Cliente" predefinito.'),
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Salva'),
                    'class' => 'btn btn-default pull-right',
                ],
            ],
        ];

        $helper = new HelperForm();

        // Configurazione del HelperForm
        $helper->module = $this;
        $helper->name_confirm = $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->default_form_language = (int)Configuration::get('PS_LANG_DEFAULT');

        // Imposta i valori predefiniti nel form dai valori di configurazione salvati
        $helper->fields_value['MYCUSTOMGROUP_TARGET_GROUP_ID'] = Configuration::get('MYCUSTOMGROUP_TARGET_GROUP_ID');

        return $helper->generateForm([$form]);
    }

    /**
     * Implementazione dell'hook actionCustomerAccountAdd.
     * Questo metodo viene chiamato da PrestaShop dopo la creazione di un nuovo account cliente.
     * @param array $params Contiene i dati del cliente appena creato ('newCustomer').
     */
    public function hookActionCustomerAccountAdd(array $params)
    {
        /** @var Customer $customer L'oggetto cliente appena creato. */
        $customer = $params['newCustomer'];

        // Recupera l'ID del gruppo target salvato nelle impostazioni del modulo
        $targetGroupId = (int)Configuration::get('MYCUSTOMGROUP_TARGET_GROUP_ID');

        // Controlla che l'ID del gruppo target sia valido (maggiore di 0)
        // e che il cliente non sia già in quel gruppo (per evitare duplicati o errori).
        if ($targetGroupId > 0 && !$customer->isInGroup($targetGroupId)) {
            // Aggiungi il cliente al gruppo desiderato.
            // Nota: per default, il cliente sarà anche nel gruppo "Cliente".
            // Se vuoi che appartenga SOLO a questo nuovo gruppo, dovresti
            // prima usare $customer->cleanGroups(); ma fai attenzione perché
            // questo rimuoverebbe TUTTI i gruppi, incluso il gruppo "Cliente" di default.
            $customer->addGroup($targetGroupId);

            // È importante chiamare update() per salvare le modifiche dei gruppi nel database.
            $customer->update();

            // Puoi aggiungere log per debugging, se necessario:
            // PrestaShopLogger::addLog('Cliente ' . $customer->id . ' assegnato al gruppo ' . $targetGroupId, 1, null, 'Customer');
        }
    }
}