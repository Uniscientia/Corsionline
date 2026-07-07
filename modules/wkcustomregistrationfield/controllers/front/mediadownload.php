<?php
/**
* 2010-2021 Webkul.
*
* NOTICE OF LICENSE
*
* All right is reserved,
* Please go through LICENSE.txt file inside our module
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade this module to newer
* versions in the future. If you wish to customize this module for your
* needs please refer to CustomizationPolicy.txt file inside our module for more information.
*
* @author Webkul IN
* @copyright 2010-2021 Webkul IN
* @license LICENSE.txt
*/

class WkCustomRegistrationFieldMediaDownloadModuleFrontController extends ModuleFrontController
{
    public function initContent()
    {
        if (Tools::getValue('id_attachment')) {
            $download_id = Tools::getValue('id_attachment');
            $this->downloadContent($download_id);
        } elseif (Tools::getValue('id_delete')) {
            $download_id = Tools::getValue('id_delete');
            $this->deleteContent($download_id);
        }
        parent::initContent();
    }

    /**
     * [downloadContent -> download media content].
     *
     * @param [type] $download_id [file id]
     *
     * @return [type] [description]
     */
    public function downloadContent($download_id)
    {

        $custom_values = new RegistrationCustomFieldValues();
        $get_data = $custom_values->getDownloadData($download_id);
        $file_path = _PS_MODULE_DIR_.'wkcustomregistrationfield/views/img/'.$get_data[0]['field_value'];
        if (!file_exists($file_path)) {
            $this->context->controller->errors[] = Tools::displayError('Image Not exist');
        } else {
            set_time_limit(0);
            $this->downloadFile($file_path, ''.$get_data[0]['field_value'].'');
        }
    }

    /**
     * [downloadFile -> php download code].
     *
     * @param [type] $file      [file]
     * @param [type] $name      [name of file]
     * @param string $mime_type [file type (format)]
     *
     * @return [type] [description]
     */
    public function downloadFile($file, $name, $mime_type = '')
    {
        if (!is_readable($file)) {
            die('File not found or inaccessible!');
        }
        $name = rawurldecode($name);
        $known_mime_types = array(
            'pdf' => 'application/pdf',
            'txt' => 'text/plain',
            'html' => 'text/html',
            'htm' => 'text/html',
            'exe' => 'application/octet-stream',
            'zip' => 'application/zip',
            'doc' => 'application/msword',
            'xls' => 'application/vnd.ms-excel',
            'ppt' => 'application/vnd.ms-powerpoint',
            'gif' => 'image/gif',
            'png' => 'image/png',
            'jpeg' => 'image/jpg',
            'jpg' => 'image/jpg',
            'php' => 'text/plain',
        );
        if ($mime_type == '') {
            $file_extension = Tools::strtolower(Tools::substr(strrchr($file, '.'), 1));
            if (array_key_exists($file_extension, $known_mime_types)) {
                $mime_type = $known_mime_types[$file_extension];
            } else {
                $mime_type = 'application/force-download';
            }
        }
        @ob_end_clean();
        if (ini_get('zlib.output_compression')) {
            ini_set('zlib.output_compression', 'Off');
        }

        header('Content-Type: '.$mime_type);
        header('Content-Disposition: attachment; filename="'.$name.'"');
        header('Content-Transfer-Encoding: binary');
        header('Content-Length: '.filesize($file));
        header('Accept-Ranges: bytes');
        header('Cache-control: private');
        header('Pragma: private');
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');

        @set_time_limit(0);
        $fp = fopen($file, 'rb');

        if ($fp && is_resource($fp)) {
            while (!feof($fp)) {
                echo fgets($fp, 16384);
            }
        }

        exit;
    }

    /**
     * [deleteContent ->update file field value with 0].
     *
     * @param [type] $delete_id [file id]
     *
     * @return [type] [description]
     */
    public function deleteContent($delete_id)
    {
        $link = new Link();
        $custom_values = new RegistrationCustomFieldValues();
        $delete_id = Tools::getValue('id_delete');
        $get_data = $custom_values->getDownloadData($delete_id);
        $file_path = _PS_MODULE_DIR_.'wkcustomregistrationfield/views/img/'.$get_data[0]['field_value'];

        if (!file_exists($file_path)) {
            $this->context->controller->errors[] = Tools::displayError('Image Not exist');
        } else {
            $id_delete = $custom_values->deleteDownloadData($delete_id);
        }

        if ($id_delete) {
            if (unlink($file_path)) {
                Tools::redirect($link->getPageLink('identity'));
            }
        } else {
            echo '1';
        }

        die;
    }
}
