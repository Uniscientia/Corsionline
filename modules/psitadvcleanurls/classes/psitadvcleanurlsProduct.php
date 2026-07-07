<?php
/**

 *
 *  @author    PS IT Solution <psitsolution.com>
 *  @copyright 2017 PS IT Solution <psitsolution.com>
 *  @license   PS IT Solution License Copyright
 */

class psitadvcleanurlsProduct extends Product
{
    public function validateField($field, $value, $id_lang = null, $skip = array(), $human_errors = false)
    {
        $hash = psitadvcleanurlsModule::jsonEncodeStatic($field);
        $hash .= psitadvcleanurlsModule::jsonEncodeStatic($value);
        $hash .= psitadvcleanurlsModule::jsonEncodeStatic($id_lang);
        $hash .= psitadvcleanurlsModule::jsonEncodeStatic($skip);
        $hash .= psitadvcleanurlsModule::jsonEncodeStatic($human_errors);
        return true || (bool)$hash;
    }
}
