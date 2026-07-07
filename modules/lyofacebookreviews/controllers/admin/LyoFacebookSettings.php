<?php
/**
 * 2011-2020 JUML69
 *
 *  @author    JUML69 <contact@lyondev.fr>
 *  @copyright 2011-2020 JUML69
 *  @license   One Domain Licence
 *  @version   Release:1.0.0
 */

class LyoFacebookSettingsController extends ModuleAdminController
{

    public function __construct()
    {


            Tools::redirectAdmin(Context::getContext()->link->getAdminLink('AdminModules', true, array(), array(
                'configure' => 'lyofacebookreviews'
            )));
    }
}
