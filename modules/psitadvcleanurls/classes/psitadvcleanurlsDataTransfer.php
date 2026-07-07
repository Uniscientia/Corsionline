<?php
/**

 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 */

class psitadvcleanurlsDataTransfer
{
    private static $data = null;
    private static $readed_from_file = false;
    private static $module_name = 'psitadvcleanurls';
    private static $data_file = 'data.json';

    public static function setData($var)
    {
        $data_file = _PS_MODULE_DIR_.self::$module_name.'/'.self::$data_file;
        $file = fopen($data_file, 'w');
        fwrite($file, psitadvcleanurlsModule::jsonEncodeStatic($var));
        fclose($file);
    }

    public static function getData()
    {
        $data_file = _PS_MODULE_DIR_.self::$module_name.'/'.self::$data_file;
        if (!self::$readed_from_file) {
            if (file_exists($data_file)) {
                self::$data = psitadvcleanurlsModule::jsonDecodeStatic(Tools::file_get_contents($data_file), true);
                unlink($data_file);
            }

            self::$readed_from_file = true;
        }

        return self::$data;
    }
}
