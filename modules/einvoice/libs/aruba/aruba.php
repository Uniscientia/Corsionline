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

class Aruba
{
    const USER_AGENT = 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)';

    private $token = null;

    public function getAuthorizzation($user, $pass)
    {
        $data = array(
            'grant_type' => 'password',
            'username' => (string)$user,
            'password' => (string)$pass
        );

        $this->_call('/auth/signin', $data);
    }

    function _call($action, $data = null)
    {
        if (!isset($this->token)) {
            $header = array(
                'Content-Type: application/json',
                'Authorization: Bearer '.(string)$this->token
            );
        } else {
            $header = array(
                'Content-Type: application/x-www-form-urlencoded;charset=UTF-8',
            );
        }

        $url = ''.(string)$action;

        $post = json_encode($data);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_USERAGENT, self::USER_AGENT);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST , true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $this->lastRequestBody);

        $result = curl_exec($ch);

        if ( false === $result) {
            $err_num  = curl_errno($ch);
            $err_desc = curl_error($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            curl_close($ch);

            throw new \Exception('[HTTP:'.$httpcode.'] '.$err_desc, $err_num);
        }

        curl_close($ch);

        return json_decode($result); // Return the received data
    }
}
