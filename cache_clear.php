
<?php
require(dirname(__FILE__) . '/config/config.inc.php');



    Tools::clearSmartyCache();
    Tools::clearXMLCache();
    Media::clearCache();
    Tools::generateIndex();
    echo "Cache clear ended successfully.";
?>


