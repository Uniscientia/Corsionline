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

class ClearOverrides
{
    public static function clear($module_name)
    {
        if (!is_dir(_PS_ROOT_DIR_.'/override')) {
            return true;
        }

        $files = array(
            'address',
            'addressformat',
            'customer',
            'htmltemplateinvoice',
            'htmltemplateorderslip',
            'orderinvoice',
            'adminaddressescontroller',
            'adminorderscontroller',
            'customeraddressformatter',
        );

        $result = true;
        foreach (Tools::scandir(_PS_ROOT_DIR_.'/override', 'php', '', true) as $file) {
            $class = basename($file, '.php');

            if (in_array(Tools::strtolower($class), $files)) {
                if (PrestaShopAutoload::getInstance()->getClassPath($class . 'Core') || Module::getModuleIdByName($class)) {
                    $result &= self::removeOverride($class, $module_name);
                }
            }
        }

        return $result;
    }

    private static function removeOverride($classname, $module_name)
    {
        $orig_path = $path = PrestaShopAutoload::getInstance()->getClassPath($classname.'Core');

        if ($orig_path && !$file = PrestaShopAutoload::getInstance()->getClassPath($classname)) {
            return true;
        } elseif (!$orig_path && Module::getModuleIdByName($classname)) {
            $path = 'modules'.DIRECTORY_SEPARATOR.$classname.DIRECTORY_SEPARATOR.$classname.'.php';
        }

        // Check if override file is writable
        if ($orig_path) {
            $override_path = _PS_ROOT_DIR_.'/'.$file;
        } else {
            $override_path = _PS_OVERRIDE_DIR_.$path;
        }

        if (!is_file($override_path)) {
            return true;
        }

        if (!is_writable($override_path)) {
            return false;
        }

        file_put_contents($override_path, preg_replace('#(\r\n|\r)#ism', "\n", Tools::file_get_contents($override_path)));

        if ($orig_path) {
            // Get a uniq id for the class, because you can override a class (or remove the override) twice in the same session and we need to avoid redeclaration
            do {
                $uniq = uniqid();
            } while (class_exists($classname.'OverrideOriginal_remove', false));

            $module_file = file(_PS_MODULE_DIR_.'../override/'.$path);
            eval(preg_replace(['#^\s*<\?(?:php)?#', '#class\s+'.$classname.'(\s+extends\s+([a-z0-9_]+)(\s+implements\s+([a-z0-9_]+))?)?#i'], [' ', 'class '.$classname.'Override_remove'.$uniq], implode('', $module_file)));
            $module_class = new ReflectionClass($classname.'Override_remove'.$uniq);

            // Remove methods from override file
            foreach ($module_class->getMethods() as $method) {
                $module_method = $module_class->getMethod($method->getName());
                //$module_length = $module_method->getEndLine() - $module_method->getStartLine() + 1;

                if (preg_match('/\* module: ('.$module_name.')/ism', $module_file[$method->getStartLine() - 5])) {
                    $module_file[$method->getStartLine() - 6] = $module_file[$method->getStartLine() - 5] = $module_file[$method->getStartLine() - 4] = $module_file[$method->getStartLine() - 3] = $module_file[$method->getStartLine() - 2] = '#--remove--#';

                    for ($i = $module_method->getStartLine() - 1; $i < $module_method->getEndLine(); $i++) {
                        $module_file[$i] = '#--remove--#';
                    }
                } else {
                    return true;
                }
            }

            // Remove properties from override file
            foreach ($module_class->getProperties() as $property) {
                // Replace the declaration line by #--remove--#
                foreach ($module_file as $line_number => &$line_content) {
                    if (preg_match('/(public|private|protected)\s+(static\s+)?(\$)?'.$property->getName().'/i', $line_content)) {
                        if (preg_match('/\* module: ('.$module_name.')/ism', $module_file[$line_number - 4])) {
                            $property_end = $line_number;
                            for ($i = $line_number; $i <= count($module_file); $i++) {
                                if (preg_match('/\)\;/ism', trim($module_file[$i]))) {
                                    $property_end = $i;
                                    break;
                                }
                            }

                            $module_file[$line_number - 5] = $module_file[$line_number - 4] = $module_file[$line_number - 3] = $module_file[$line_number - 2] = $module_file[$line_number - 1] = '#--remove--#';

                            if ($property_end > $line_number) {
                                for ($i = $line_number; $i <= $property_end; $i++) {
                                    $module_file[$i] = '#--remove--#';
                                }
                            }
                            $line_content = '#--remove--#';
                        }
                        break;
                    }
                }
            }

            // Remove properties from override file
            foreach ($module_class->getConstants() as $constant => $value) {
                // Replace the declaration line by #--remove--#
                foreach ($module_file as $line_number => &$line_content) {
                    if (preg_match('/(const)\s+(static\s+)?(\$)?'.$constant.'/i', $line_content)) {
                        if (preg_match('/\* module: ('.$module_name.')/ism', $module_file[$line_number - 4])) {
                            $module_file[$line_number - 5] = $module_file[$line_number - 4] = $module_file[$line_number - 3] = $module_file[$line_number - 2] = $module_file[$line_number - 1] = '#--remove--#';
                        }
                        $line_content = '#--remove--#';

                        break;
                    }
                }
            }

            $count = count($module_file);
            for ($i = 0; $i < $count; ++$i) {
                if (preg_match('/(^\s*\/\/.*)/i', $module_file[$i])) {
                    $module_file[$i] = '#--remove--#';
                } elseif (preg_match('/(^\s*\/\*)/i', $module_file[$i])) {
                    if (!preg_match('/(^\s*\* module:)/i', $module_file[$i + 1])
                        && !preg_match('/(^\s*\* date:)/i', $module_file[$i + 2])
                        && !preg_match('/(^\s*\* version:)/i', $module_file[$i + 3])
                        && !preg_match('/(^\s*\*\/)/i', $module_file[$i + 4])) {
                        for (; $module_file[$i] && !preg_match('/(.*?\*\/)/i', $module_file[$i]); ++$i) {
                            $module_file[$i] = '#--remove--#';
                        }
                        $module_file[$i] = '#--remove--#';
                    }
                }
            }

            // Rewrite nice code
            $code = '';
            foreach ($module_file as $line) {
                if ($line == '#--remove--#') {
                    continue;
                }

                $code .= $line;
            }

            $to_delete = preg_match('/<\?(?:php)?\s+(?:abstract|interface)?\s*?class\s+'.$classname.'\s+extends\s+'.$classname.'Core\s*?[{]\s*?[}]/ism', $code);
        }

        if (!isset($to_delete) || $to_delete) {
            unlink($override_path);
        } else {
            file_put_contents($override_path, $code);
        }

        // Re-generate the class index
        Tools::generateIndex();

        return true;
    }
}
