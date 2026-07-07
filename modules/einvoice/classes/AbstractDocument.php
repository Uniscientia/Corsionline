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

abstract class AbstractDocument
{
    /**
     * DOMDocument object
     */
    protected $dom = null;

    /**
     * Filename
     */
    protected $filename = null;

    /**
     * Optional prefix path where to save this document
     */
    protected $prefixPath = null;

    /**
     * Optional stylesheet href.
     *
     * If not null, the "xml-stylesheet" element will be prepended before
     * the first node.
     */
    protected $stylesheetHref = null;

    /**
     * Constructor
     */
    public function __construct($file = null)
    {
        $this->dom = new \DOMDocument('1.0', 'UTF-8');
        $this->dom->formatOutput = true;

        if (null === $file) {
            $root = $this->dom->createElementNS(static::ROOT_NAMESPACE, static::ROOT_TAG_PREFIX.':'.static::ROOT_TAG_NAME);
            $root->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:ds', 'http://www.w3.org/2000/09/xmldsig#');
            $root->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:xsi', 'http://www.w3.org/2001/XMLSchema-instance');
            $root->setAttributeNS('http://www.w3.org/2001/XMLSchema-instance', 'schemaLocation', static::SCHEMA_LOCATION);

            if (false === is_a($root, '\DOMElement')) {
                throw new \Exception('Method createRootElement must return a \DOMElement');
            }

            if (false === is_array(static::$templateArray)) {
                throw new \Exception('static templateArray must be an array');
            }

            $this->addElementsFromArray($root, static::$templateArray);
            $this->dom->appendChild($root);
        } elseif (is_readable($file)) {
            $this->load($file);
        } else {
            throw new \Exception("File '$file' not found or not readable");
        }
    }

    /**
     * Returns document class name
     *
     * @return string
     */
    protected function getClassName()
    {
        $classArray = explode('\\', get_class($this));
        return array_pop($classArray);
    }

    protected function insertStylesheet()
    {
        if (empty($this->stylesheetHref)) {
            throw new \Exception("Cannot add stylesheet because href is empty or null");
        }

        $firstChild = $this->dom->firstChild;

        if ($firstChild->nodeName !== 'xml-stylesheet') {
            $fragment = $this->dom->createDocumentFragment();
            $fragment->appendXML("<?xml-stylesheet type=\"text/xsl\" href=\"{$this->stylesheetHref}\"?>");
            $this->dom->insertBefore($fragment, $this->dom->documentElement);
        } else {
            $firstChild->nodeValue = "type=\"text/xsl\" href=\"{$this->stylesheetHref}\"";
        }

        return $this;
    }

    protected function removeStylesheet()
    {
        $firstChild = $this->dom->firstChild;

        if ($firstChild->nodeName === 'xml-stylesheet') {
            $this->dom->removeChild($firstChild);
        }

        return $this;
    }

    public function setStylesheet($href)
    {
        $this->stylesheetHref = (string)$href;

        return $this;
    }

    public function unsetStylesheet()
    {
        $this->stylesheetHref = null;

        return $this;
    }

    /**
     * DOMDOCUMENT, DOMXPATH, XML
     ***************************************************************************
     */

    /**
     * Returns the document as XML
     */
    public function asXML($normalize = true)
    {
        if (true === (bool)$normalize) {
            $this->normalize();
        }

        if (false === empty($this->stylesheetHref)) {
            $this->insertStylesheet();
        } else {
            $this->removeStylesheet();
        }

        return $this->dom->saveXML(null, LIBXML_NOEMPTYTAG);
    }

    /**
     * Returns the DOMDocument object
     *
     * @return \DOMDocument
     */
    public function getDOM()
    {
        return $this->dom;
    }

    /**
     * Removes empty elements
     */
    public function normalize()
    {
        // TODO: recursive
        for ($i = 0; $i < 4; $i++) {
            //foreach ($this->query('//*[not(node())]') as $node) {
            foreach ($this->query('//*[not(normalize-space())]') as $node) {
                $node->parentNode->removeChild($node);
            }
        }

        return $this;
    }

    /**
     * Query for elements.
     *
     * - Absolute paths: omit root element (for example p:FatturaElettronica)
     * - Tags are prefixed with "(.)//"
     * - Relative paths are prefixed with "(.)//"
     *
     * $context can be a string or a \DOMNode
     *
     * @return \DOMNodeList
     */
    public function query($expr, $context = null, $registerNodeNS = true)
    {
        $strpos = strpos((string)$expr, '/');
        
        if (false === $strpos) {
            $expr = "//$expr";
            
            if (null !== $context) {
                $expr = ".$expr";
            }
        } elseif ($strpos === 0) {
            // Absolute path cannot have a context
            if (null !== $context) {
                throw new \Exception("Cannot specify a context with an absolute path ($expr)");
            }

            if ($expr === '/') {
                $expr = '';
            }

            $expr = '/'.static::ROOT_TAG_PREFIX.':'.static::ROOT_TAG_NAME.$expr;
        } elseif ($strpos > 1) {
            $expr = "//$expr";

            if (null !== $context) {
                $expr = ".$expr";
            }
        }

        if (null !== $context) {
            $context = $this->getElement($context);
        }

        $xpath = new \DOMXpath($this->dom);
        return $xpath->query($expr, $context, (bool)$registerNodeNS);
    }

    /**
     * FILENAME, PATH, LOAD/SAVE FILE
     ***************************************************************************
     */

    /**
     * Get destination dir
     */
    public static function getDefaultPrefixPath()
    {
        return static::$defaultPrefixPath;
    }
    
    /**
     * Get filename
     */
    public function getFilename()
    {
        return $this->filename;
    }
    
    /**
     * Set filename
     */
    public function setFilename($filename)
    {
        $this->filename = (string)$filename;
        return $this;
    }

    /**
     * Set destination dir (common prefix path when saving invoices)
     */
    public static function setDefaultPrefixPath($dir)
    {
        $dir = realpath((string)$dir);

        if (false === $dir) {
            throw new \Exception("Cannot access to '$dir'");
        }
        if (false === is_writeable($dir)) {
            throw new \Exception("Directory '$dir' is not writeable");
        }

        static::$defaultPrefixPath = $dir;
    }

    /**
     * Get prefix path for current object
     */
    public function getPrefixPath()
    {
        return $this->prefixPath;
    }

    /**
     * Load a document from file
     */
    protected function load($filename, $options = 0)
    {
        if (false === $this->dom->load((string)$filename, (int)$options)) {
            throw new \Exception("Cannot load file '$filename'");
        }

        return $this;
    }

    /**
     * Save document to file.
     * If set, prepend static::$defaultPrefixPath to path.
     * Overwrite existing file if $overwrite is true.
     */
    public function save($overwrite = false, $normalize = true)
    {
        $prefixPath = '.';
        if (null !== $this->prefixPath) {
            $prefixPath = $this->prefixPath;
        } elseif (null !== static::$defaultPrefixPath) {
            $prefixPath = static::$defaultPrefixPath;
        }
        $prefixPath = realpath($prefixPath);

        if (false === $prefixPath) {
            throw new \Exception("Cannot set a valid prefixPath ('$prefixPath')");
        }
        
        $filename = $this->getFilename();

        if (false === is_string($filename) || empty($filename)) {
            throw new \Exception("Filename '$filename' empty or invalid");
        }

        $dest = $prefixPath . DIRECTORY_SEPARATOR . $filename;

        $className = $this->getClassName();

        if (file_exists($dest) && false === (bool)$overwrite) {
            throw new \Exception("$className '$dest' already exists");
        }

        if (true === (bool)$normalize) {
            $this->normalize();
        }

        if (false === empty($this->stylesheetHref)) {
            $this->insertStylesheet();
        } else {
            $this->removeStylesheet();
        }

        // if (false === $this->dom->save($dest, LIBXML_NOEMPTYTAG)) {
        if (false === $this->dom->save($dest)) {
            throw new \Exception("Cannot save $className to '$dest'");
        }

        return $this;
    }

    /**
     * Set optional destination dir for current object
     */
    public function setPrefixPath($dir)
    {
        $dir = realpath((string)$dir);

        if (false === $dir) {
            throw new \Exception("Cannot access to '$dir'");
        }
        if (false === is_writeable($dir)) {
            throw new \Exception("Directory '$dir' is not writeable");
        }

        $this->prefixPath = $dir;

        return $this;
    }

    /**
     * ELEMENTS
     ***************************************************************************
     */

    /**
     * Add an element
     */
    public function addElement($element, $parent, $beforeRef = null)
    {
        $parent = $this->getElement($parent);

        if (is_string($element)) {
            $element = $this->dom->createElement($element);
        } elseif (false === $element instanceof \DOMNode) {
            throw new \Exception('Invalid $element parameter');
        }

        if (null === $beforeRef) {
            $parent->appendChild($element);
        } else {
            $beforeRef = $this->getElement($beforeRef);
            $parent->insertBefore($element, $beforeRef);
        }

        return $element;
    }

    /**
     * Recursively adds elements from array
     */
    public function addElementsFromArray($parent, $array)
    {
        $parent = $this->getElement($parent);
        
        foreach ($array as $k => $v) {
            if (true === is_array($v)) {
                $node = $this->dom->createElement($k);
                $this->addElementsFromArray($node, $v);
            } else {
                $node = $this->dom->createElement($k, $v);
            }
            $parent->appendChild($node);
        }
    }

    /**
     * Query document for specified element.
     *
     * Throws an exception if query returns 0 or N>1 elements.
     */
    public function getElement($expr, $context = null)
    {
        if ($expr instanceof \DOMNode) {
            return $expr;
        } elseif (false === is_string($expr)) {
            throw new \Exception('Invalid param $expr');
        }

        if (null !== $context) {
            $context = $this->getElement($context);
        }
        
        $elements = $this->query($expr, $context);
        $count = $elements->length;

        if ($count !== 1) {
            $errSuffix = null === $context ? "" : " (context: {$context->nodeName})";
        }

        if ($count > 1) {
            $nodeValues = 'values:';
            foreach ($elements as $element) {
                $nodeValues .= " {$element->nodeName}:{$element->nodeValue},";
            }
            throw new \Exception("Element '$expr' returns $count elements ($nodeValues)$errSuffix");
        } elseif ($count === 0) {
            throw new \Exception("Element not found ($expr)$errSuffix");
        }

        return $elements->item(0);
    }

    /**
     * Remove an element
     */
    public function removeElement($element)
    {
        $element = $this->getElement($element);
        $parent = $element->parentNode;
        $parent->removeChild($element);

        return $this;
    }

    /**
     * Set element count
     */
    public function setElementCount($expr, $n, $context = null)
    {
        $currentList = $this->query($expr, $context);
        $currentCount = $currentList->length;

        if (0 === $currentCount) {
            throw new \Exception("Cannot find an element with expr/context: $expr/$context");
        }

        if ($currentCount === (int)$n) {
            return $this;
        }

        if ($currentCount > (int)$n) {
            //$exceeding = $currentCount - (int)$n;

            for ($i = $currentCount; --$i >= (int)$n;) {
                $cur = $currentList->item($i);
                $cur->parentNode->removeChild($cur);
            }
        } else {
            $adding = (int)$n - $currentCount;
            $element = $currentList->item(0);
            $nextSibling = $currentList->item($currentCount - 1);

            for ($i = 0; $i < $adding; $i++) {
                $this->addElement($element->cloneNode(true), $element->parentNode, $nextSibling);
            }
        }
        
        return $this;
    }

    /**
     * Split an element if its value (as string) is > $splitLen characters.
     */
    public function splitElement($element, $splitLen, $context = null)
    {
        $element = $this->getElement($element, $context);
        $nextSibling = $element->nextSibling;
        $value = $this->getValue($element);
        $strlen = Tools::strlen((string)$value);

        if ($strlen <= (int)$splitLen) {
            return $this;
        }

        $chunks = str_split($value, (int)$splitLen);
        $first = array_shift($chunks);

        $this->setValue($element, $first);

        foreach ($chunks as $chunk) {
            $newElement = $this->addElement($element->nodeName, $element->parentNode, $nextSibling);
            $newElement->nodeValue = $chunk;
        }
    }

    /**
     * VALUES
     ***************************************************************************
     */

    /**
     * Get value
     */
    public function getValue($expr, $context = null)
    {
        return $this->getElement($expr, $context)->nodeValue;
    }

    /**
     * Set value for a given element, if the element is unique (by tag or xpath).
     * Throws an exception otherwise.
     */
    public function setValue($expr, $value, $context = null)
    {
        $this->getElement($expr, $context)->nodeValue = $this->sanitize($value);

        return $this;
    }

    /**
     * Set same value $value to all elements retrieved through $expr
     */
    public function setValueToAll($expr, $value, $context = null)
    {
        $elements = $this->query($expr, $context);

        foreach ($elements as $element) {
            $element->nodeValue = $this->sanitize($value);
        }

        return $this;
    }

    /**
     * Set values from an associative array. Keys must return just one element.
     * Array keys are relative to $expr/$context.
     */
    public function setValues($expr, $array, $context = null)
    {
        $element = $this->getElement($expr, $context);
        
        foreach ($array as $k => $v) {
            $this->setValue($k, $this->sanitize($v), $element);
        }

        return $this;
    }

    /**
     * Recursively set values from array
     */
    public function setValuesFromArray($expr, $array, $context = null)
    {
        $parent = $this->getElement($expr, $context);
        
        foreach ($array as $k => $v) {
            if (true === is_array($v)) {
                $node = $this->getElement($k, $parent);
                $this->setValuesFromArray($node, $this->sanitize($v));
            } else {
                $this->setValue($k, $this->sanitize($v), $parent);
            }
        }
    }

    /**
     * Set values from an associative array. Keys may return N elements.
     * Array keys are relative to $expr/$context.
     */
    public function setValuesToAll($expr, $array, $context = null)
    {
        $element = $this->getElement($expr, $context);
        
        foreach ($array as $k => $v) {
            $this->setValueToAll($k, $this->sanitize($v), $element);
        }

        return $this;
    }

    private function sanitize($str)
    {
        $c1 = array('À', 'Á', 'Â', 'Ã', 'Ä', 'Å', 'Æ', 'Ç', 'È', 'É', 'Ê', 'Ë', 'Ì', 'Í', 'Î', 'Ï', 'Ð', 'Ñ', 'Ò', 'Ó', 'Ô', 'Õ', 'Ö', 'Ù', 'Ú', 'Û', 'Ü', 'Ý', 'ß', 'à', 'á', 'â', 'ã', 'ä', 'å', 'æ', 'ç', 'è', 'é', 'ê', 'ë', '&', 'ì', 'í', 'î', 'ï', 'ñ', 'ò', 'ó', 'ô', 'õ', 'ö', 'ù', 'ú', 'û', 'ü', 'ý', 'ÿ', '#');
        $c2 = array('A', 'A', 'A', 'A', 'A', 'A', 'A', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'D', 'N', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 'B', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'c', 'e', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y', '');

        $str = str_replace($c1, $c2, $str);
        $str = preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $str);

        return $str;
    }
}
