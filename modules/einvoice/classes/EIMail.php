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

if (version_compare(_PS_VERSION_, '1.6.1.5', '<')) {
    include_once(_PS_SWIFT_DIR_.'Swift.php');
    include_once(_PS_SWIFT_DIR_.'Swift/Connection/SMTP.php');
    include_once(_PS_SWIFT_DIR_.'Swift/Connection/NativeMail.php');
    include_once(_PS_SWIFT_DIR_.'Swift/Plugin/Decorator.php');
} else {
    if (version_compare(_PS_VERSION_, '1.7', '<')) {
        include_once(_PS_SWIFT_DIR_.'swift_required.php');
    }
}

class EIMail
{
    public $mbox = null;

    public function mailLogin($host, $port, $protocol, $user, $pass, $security, $folder = "INBOX")
    {
        $ei = Module::getInstanceByName('einvoice');

        $ssl = "";
        $tls = "";
        if ($security == 'ssl') {
            $ssl = "/ssl";
        } elseif ($security == 'ssl-nvc') {
            $ssl = "/ssl/novalidate-cert";
        } elseif ($security == 'ssl-tls') {
            $ssl = "/ssl";
            $tls = "/tls";
        } elseif ($security == 'ssl-tls-nvc') {
            $ssl = "/ssl";
            $tls = "/tls/novalidate-cert";
        }

        if (empty($port)) {
            if ($protocol == 'pop3') {
                $port = !$ssl ? 110 : 995;
            } elseif ($protocol == 'imap') {
                $port = !$ssl ? 143 : 993;
            }
        }

        imap_timeout(IMAP_OPENTIMEOUT, 3);
        imap_timeout(IMAP_READTIMEOUT, 3);
        imap_timeout(IMAP_WRITETIMEOUT, 3);
        imap_timeout(IMAP_CLOSETIMEOUT, 3);
        ini_set('default_socket_timeout', 3);

        if ($mbox = @imap_open("{"."$host:$port"."/debug/".$protocol.$ssl.$tls."}".$folder, (string)$user, (string)$pass, null, 1, array('DISABLE_AUTHENTICATOR' => 'PLAIN'))) {
            $this->mbox = $mbox;
        }
        //$status = $this->mailStat($this->mbox);

        $status = imap_errors();
        if (!$status) {
            $status = array(
                'error' => false,
                'result' => $ei->l('Mail POP/IMAP parameters OK!')
            );
        } else {
            if (is_array($status)) {
                $res = '';
                foreach ($status as $stat) {
                    $res .= '- '.(string)$stat.'<br>';
                }
                $status = $res;
            }
            $status = array(
                'error' => true,
                'result' => $status
            );
        }

        return $status;
    }

    protected static function generateId($idstring = null)
    {
        $id_shop = Context::getContext()->shop->id;

        $domain = (string)Configuration::get('PS_SHOP_DOMAIN', null, null, $id_shop);

        $midparams = array(
            'utctime' => gmstrftime('%Y%m%d%H%M%S'),
            'randint' => mt_rand(),
            'customstr' => (preg_match("/^(?<!\\.)[a-z0-9\\.]+(?!\\.)\$/iD", $idstring) ? $idstring : "swift") ,
            'hostname' => (string)$domain,
        );
        return vsprintf("%s.%d.%s@%s", $midparams);
    }

    public static function mailSend($to, $subject, $body, $file_attachment = false, $configuration = null)
    {
        $ei = Module::getInstanceByName('einvoice');

        $id_shop = Context::getContext()->shop->id;

        $logs = (int)Configuration::get('EI_MAIL_LOGS', null, null, $id_shop);
        //$external_smtp = (int)Configuration::get('EI_PEC_USE_SMTP', null, null, $id_shop);
        $external_smtp = true;

        if (!$configuration) {
            $configuration = Configuration::getMultiple(array(
                'EI_PEC_ADDRESS',
                'EI_PEC_SMTP_HOST',
                'EI_PEC_AUTH_USERNAME',
                'EI_PEC_AUTH_PASSWORD',
                'EI_PEC_AUTH_SECURITY',
                'EI_PEC_SMTP_PORT',
            ), null, null, $id_shop);
        }

        $from = $configuration['EI_PEC_ADDRESS'];

        if (!Validate::isEmail($from)) {
            if ($logs) {
                $ei->writeLog($ei->l('Invalid "from" address', 'eimail'));
            }
            return array('success' => false, 'text' => $ei->l('Invalid "from" address', 'eimail'));
        }

        if (!is_array($to) && !Validate::isEmail($to)) {
            if ($logs) {
                $ei->writeLog($ei->l('Invalid "to" address', 'eimail'));
            }
            return array('success' => false, 'text' => $ei->l('Invalid "to" address', 'eimail'));
        }

        if (!Validate::isMailSubject($subject)) {
            if ($logs) {
                $ei->writeLog($ei->l('Invalid e-mail subject', 'eimail'));
            }
            return array('success' => false, 'text' => $ei->l('Invalid e-mail subject', 'eimail'));
        }

        if ($external_smtp) {
            if ($configuration['EI_PEC_AUTH_SECURITY'] == 'none') {
                $configuration['EI_PEC_AUTH_SECURITY'] = false;
            } elseif ($configuration['EI_PEC_AUTH_SECURITY'] == 'ssl') {
                $configuration['EI_PEC_AUTH_SECURITY'] = 'ssl';
            } elseif ($configuration['EI_PEC_AUTH_SECURITY'] == 'ssl-tls') {
                $configuration['EI_PEC_AUTH_SECURITY'] = 'tls';
            }

            if (empty($configuration['EI_PEC_SMTP_HOST']) || empty($configuration['EI_PEC_SMTP_PORT'])) {
                if ($logs) {
                    $ei->writeLog($ei->l('Invalid SMTP server or SMTP port', 'eimail'));
                }
                return array('success' => false, 'text' => $ei->l('Invalid SMTP server or SMTP port', 'eimail'));
            }
        }

        try {
            if (version_compare(_PS_VERSION_, '1.6.1.5', '<')) {
                $to_list = new Swift_RecipientList();
                $to_list->addTo($to, $to);
                $to = $to_list;

                if ($external_smtp) {
                    $connection = new Swift_Connection_SMTP($configuration['EI_PEC_SMTP_HOST'], $configuration['EI_PEC_SMTP_PORT'], ($configuration['EI_PEC_AUTH_SECURITY'] ? ($configuration['EI_PEC_AUTH_SECURITY'] == 'tls' ? Swift_Connection_SMTP::ENC_TLS : Swift_Connection_SMTP::ENC_SSL) : Swift_Connection_SMTP::ENC_OFF));
                    $connection->setTimeout(10);

                    $connection->setUsername($configuration['EI_PEC_AUTH_USERNAME']);
                    $connection->setpassword(urldecode($configuration['EI_PEC_AUTH_PASSWORD']));
                } else {
                    $connection = new Swift_Connection_NativeMail();
                }

                if (!$connection) {
                    if ($logs) {
                        $ei->writeLog($ei->l('Cannot connect to the SMTP server', 'eimail'));
                    }
                    return array('success' => false, 'text' => $ei->l('Cannot connect to the SMTP server', 'eimail'));
                }

                try {
                    $swift = new Swift($connection, Configuration::get('PS_MAIL_DOMAIN', null, null, $id_shop));
                } catch (Exception $e) {
                    $ei->writeLog($e->getMessage());
                    return array('success' => false, 'text' => $e->getMessage());
                }

                $message = new Swift_Message($subject);
                $message->setCharset('utf-8');
                $message->setId(self::generateId());
                $message->headers->setEncoding('Q');

                ShopUrl::cacheMainDomainForShop((int)$id_shop);

                if ((Context::getContext()->link instanceof Link) === false) {
                    Context::getContext()->link = new Link();
                }

                $message->attach(new Swift_Message_Part($body, 'text/plain', '8bit', 'utf-8'));

                if ($file_attachment && !empty($file_attachment)) {
                    if (!is_array(current($file_attachment))) {
                        $file_attachment = array($file_attachment);
                    }
                    foreach ($file_attachment as $attachment) {
                        if (isset($attachment['content']) && isset($attachment['name']) && isset($attachment['mime'])) {
                            $message->attach(new Swift_Message_Attachment($attachment['content'], $attachment['name'], $attachment['mime']));
                        }
                    }
                }

                $swift->send($message, $to, new Swift_Address($from, $from));
                $swift->disconnect();
            } else {
                $logger = new Swift_Plugins_Loggers_ArrayLogger;

                if (version_compare(_PS_VERSION_, '1.7', '<')) {
                    $message = Swift_Message::newInstance();

                    if ($external_smtp) {
                        $connection = Swift_SmtpTransport::newInstance($configuration['EI_PEC_SMTP_HOST'], $configuration['EI_PEC_SMTP_PORT'], $configuration['EI_PEC_AUTH_SECURITY'])
                            ->setUsername($configuration['EI_PEC_AUTH_USERNAME'])
                            ->setPassword(urldecode($configuration['EI_PEC_AUTH_PASSWORD']));
                    } else {
                        $connection = new Swift_SendmailTransport();
                    }

                    if (!$connection) {
                        if ($logs) {
                            $ei->writeLog($ei->l('Cannot connect to the SMTP server', 'eimail'));
                        }
                        return array('success' => false, 'text' => $ei->l('Cannot connect to the SMTP server', 'eimail'));
                    }

                    $swift = Swift_Mailer::newInstance($connection);
                    $swift->registerPlugin(new Swift_Plugins_LoggerPlugin($logger));
                } else {
                    if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
                        $message = new Swift_Message();
                    } else {
                        $message = \Swift_Message::newInstance();
                    }

                    if ($external_smtp) {
                        if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
                            $connection = (new Swift_SmtpTransport(
                                $configuration['EI_PEC_SMTP_HOST'],
                                $configuration['EI_PEC_SMTP_PORT'],
                                $configuration['EI_PEC_AUTH_SECURITY']
                            ))
                                ->setUsername($configuration['EI_PEC_AUTH_USERNAME'])
                                ->setPassword(urldecode($configuration['EI_PEC_AUTH_PASSWORD']));
                        } else {
                            $connection = \Swift_SmtpTransport::newInstance($configuration['EI_PEC_SMTP_HOST'], $configuration['EI_PEC_SMTP_PORT'], $configuration['EI_PEC_AUTH_SECURITY'])
                                ->setUsername($configuration['EI_PEC_AUTH_USERNAME'])
                                ->setPassword(urldecode($configuration['EI_PEC_AUTH_PASSWORD']));
                        }
                    } else {
                        $connection = new \Swift_SendmailTransport();
                    }

                    if (!$connection) {
                        if ($logs) {
                            $ei->writeLog($ei->l('Cannot connect to the SMTP server', 'eimail'));
                        }
                        return array('success' => false, 'text' => $ei->l('Cannot connect to the SMTP server', 'eimail'));
                    }
    
                    if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
                        $swift = new Swift_Mailer($connection);
                    } else {
                        $swift = \Swift_Mailer::newInstance($connection);
                    }
                    $swift->registerPlugin(new \Swift_Plugins_LoggerPlugin($logger));
                }

                $message->addTo($to, $to);

                $message->setSubject($subject);
                $message->setCharset('utf-8');
                $message->setId(self::generateId());
                $message->setReplyTo($from);

                ShopUrl::cacheMainDomainForShop((int)$id_shop);

                if ((Context::getContext()->link instanceof Link) === false) {
                    Context::getContext()->link = new Link();
                }

                $body = strip_tags(html_entity_decode($body, null, 'utf-8'));

                $message->addPart($body, 'text/plain', 'utf-8');

                if ($file_attachment && !empty($file_attachment)) {
                    if (!is_array(current($file_attachment))) {
                        $file_attachment = array($file_attachment);
                    }
                    foreach ($file_attachment as $attachment) {
                        if (isset($attachment['content']) && isset($attachment['name']) && isset($attachment['mime'])) {
                            if (version_compare(_PS_VERSION_, '1.7', '<')) {
                                $message->attach(Swift_Attachment::newInstance()->setFilename($attachment['name'])->setContentType($attachment['mime'])->setBody($attachment['content']));
                            } else {
                                if (version_compare(_PS_VERSION_, '1.7.7', '>=')) {
                                    $message->attach((new Swift_Attachment())->setFilename($attachment['name'])->setContentType($attachment['mime'])->setBody($attachment['content']));
                                } else {
                                    $message->attach(\Swift_Attachment::newInstance()->setFilename($attachment['name'])->setContentType($attachment['mime'])->setBody($attachment['content']));
                                }
                            }
                        }
                    }
                }

                $message->setFrom(array($from => $from));

                $swift->send($message);
            }

            ShopUrl::resetMainDomainCache();

            return array('success' => true);
        } catch (Swift_SwiftException $e) {
            if ($logs && version_compare(_PS_VERSION_, '1.6.1.5', '>=')) {
                $ei->writeLog($logger->dump());
                return array('success' => false, 'error' => '<pre>'.print_r($logger->dump(), true).'</pre>');
            } else {
                return array('success' => false, 'error' => $e->getMessage());
            }
        }
    }

    public function mailStat()
    {
        if (!isset($this->mbox)) {
            return false;
        }

        $check = imap_mailboxmsginfo($this->mbox);
        return ((array)$check);
    }

    public function mailList($message = false)
    {
        if (!isset($this->mbox)) {
            return false;
        }

        $result = array();
        if ($message) {
            $range = $message;
        } else {
            $mc = imap_check($this->mbox);
            $range = "1:".$mc->Nmsgs;
        }
        $response = imap_fetch_overview($this->mbox, $range);
        foreach ($response as $msg) {
            $result[$msg->msgno] = (array)$msg;
        }

        return $result;
    }

    public function mailSearch($search)
    {
        if (!isset($this->mbox)) {
            return false;
        }

        //return imap_fetch_overview($this->mbox, "1:*", 0);

        return imap_search($this->mbox, 'UNDELETED FROM "'.(string)$search.'"');
    }

    public function mailRetr($mid)
    {
        return imap_fetchheader($this->mbox, $mid, FT_PREFETCHTEXT);
    }

    public function mailParseHeaders($headers)
    {
        $result = array();
        $headers = preg_replace('/\r\n\s+/m', '', $headers);
        preg_match_all('/([^: ]+): (.+?(?:\r\n\s(?:.+?))*)?\r\n/m', $headers, $matches);
        foreach ($matches[1] as $key => $value) {
            $result[$value] = $matches[2][$key];
        }
        return $result;
    }

    public function mailMimeToArray($mid, $parse_headers = false)
    {
        $mail = imap_fetchstructure($this->mbox, $mid);
        $overview = imap_headerinfo($this->mbox, $mid);
        $reply_to = (string)$overview->reply_toaddress;

        $mail = $this->mailGetParts($mid, $mail, 0);

        if ($parse_headers) {
            $mail[0]['parsed'] = $this->mailParseHeaders($mail[0]['data']);
        }
        $mail[0]['reply_to'] = $reply_to;

        return $mail;
    }

    public function mailGetParts($mid, $part, $prefix)
    {
        $attachments = array();
        $attachments[$prefix] = $this->mailDecodePart($mid, $part, $prefix);

        if (isset($part->parts)) { // multipart
            $prefix = $prefix == "0" ? "" : "$prefix.";
            foreach ($part->parts as $number => $subpart) {
                $attachments = array_merge($attachments, $this->mailGetParts($mid, $subpart, $prefix.($number + 1)));
            }
        }
        return $attachments;
    }

    public function mailDecodePart($mid, $part, $prefix)
    {
        $attachment = array(
            'is_attachment' => false,
            'filename' => '',
            'name' => '',
            'data' => '',
            'encoding' => ''
        );

        if ($part->ifdparameters) {
            foreach ($part->dparameters as $object) {
                $attachment[Tools::strtolower($object->attribute)] = $object->value;
                if (Tools::strtolower($object->attribute) == 'filename') {
                    $attachment['is_attachment'] = true;
                    $attachment['filename'] = $object->value;
                }
            }
        }

        if ($part->ifparameters) {
            foreach ($part->parameters as $object) {
                $attachment[Tools::strtolower($object->attribute)] = $object->value;
                if (Tools::strtolower($object->attribute) == 'name') {
                    $attachment['is_attachment'] = true;
                    $attachment['name'] = $object->value;
                }
            }
        }

        if ($attachment['is_attachment']) {
            $attachment['data'] = imap_fetchbody($this->mbox, $mid, $prefix);
            $attachment['encoding'] = $part->encoding;

//            switch ($part->encoding) {
//                case 0:
//                    $attachment['data'] = imap_8bit($attachment['data']);
//                case 1:
//                    $attachment['data'] = imap_8bit($attachment['data']);
//                case 2:
//                    $attachment['data'] = imap_binary($attachment['data']);
//                case 3:
//                    $attachment['data'] = imap_base64($attachment['data']);
//                case 4:
//                    $attachment['data'] = quoted_printable_decode($attachment['data']);
//                case 5:
//                default:
//                    $attachment['data'] = $attachment['data'];
//            }

            if ($part->encoding == 0) {
                $attachment['data'] = quoted_printable_decode($attachment['data']);
            } elseif ($part->encoding == 1) {
                $attachment['data'] = imap_8bit($attachment['data']);
            } elseif ($part->encoding == 2) {
                $attachment['data'] = imap_binary($attachment['data']);
            } elseif ($part->encoding == 3) {
                $attachment['data'] = imap_base64($attachment['data']);
            } elseif ($part->encoding == 4) {
                //$attachment['data'] = imap_qprint($attachment['data']);
                $attachment['data'] = quoted_printable_decode($attachment['data']);
            }
        }

        //file_put_contents($attachment['filename'], $attachment['attachment']);

        return $attachment;
    }

    public function mailDelete($mid)
    {
        if (!isset($this->mbox)) {
            return false;
        }

        return imap_delete($this->mbox, $mid, FT_UID);
    }

    public function mailClose()
    {
        $id_shop = Context::getContext()->shop->id;

        if ((int)Configuration::get('EI_PEC_CLEAR_MAILBOX', null, null, $id_shop) == 1) {
            @imap_close($this->mbox, CL_EXPUNGE);
        } else {
            @imap_close($this->mbox);
        }
    }

    public function imapTest($server, $port, $dir, $username, $passw, $protocol)
    {
        imap_timeout(IMAP_OPENTIMEOUT, 3);
        imap_timeout(IMAP_READTIMEOUT, 3);
        imap_timeout(IMAP_WRITETIMEOUT, 3);
        imap_timeout(IMAP_CLOSETIMEOUT, 3);
        ini_set('default_socket_timeout', 3);

        $options = array();
        $options[] = array('debug');
        if ($protocol == 'pop') {
            $options[] = array('pop3');
        } elseif ($protocol == 'imap') {
            $options[] = array('imap', 'imap2', 'imap2bis', 'imap4', 'imap4rev1');
        }
        $options[] = array('', 'norsh');
        $options[] = array('', 'ssl');
        $options[] = array('', 'validate-cert', 'novalidate-cert');
        $options[] = array('', 'tls', 'notls');

        $configOptions = $this->imapConfig($options);

        foreach ($configOptions as $c) {
            $mbox = @imap_open("{".$server.":".$port.$c."}".$dir, $username, $passw, null, 1, array('DISABLE_AUTHENTICATOR' => 'PLAIN'));
            echo "<b>{".$server.":".$port.$c."}".$dir."</b> ... ";
            if (false !== $mbox) {
                echo '<span style="color: green"> success</span>';
            } else {
                $status = imap_errors();
                if ($status) {
                    if (is_array($status)) {
                        foreach ($status as $stat) {
                            echo '- '.(string)$stat.' ... ';
                        }
                    }
                }
                echo '<span style="color: red"> failed</span>';
            }
            echo '<br>';
        }
    }

    private function imapConfig($options, $i = 0, $till = array())
    {
        if (sizeof($options) == $i) {
            return $till;
        }

        if (sizeof($till) == 0) {
            $till[] = '';
        }

        $opt = $options[$i];
        $new = array();
        foreach ($till as $t) {
            foreach ($opt as $o) {
                if (Tools::strlen($o) == 0) {
                    $new[] = $t;
                } else {
                    $new[] = $t.'/'.$o;
                }
            }
        }
        return $this->imapConfig($options, $i+1, $new);
    }
}
