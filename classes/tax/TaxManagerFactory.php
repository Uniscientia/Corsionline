<?php
class TaxManagerFactoryCore
{
    protected static $cache_tax_manager;

    public static function getManager(Address $address, $type)
    {
        $cache_id = TaxManagerFactory::getCacheKey($address) . '-' . $type;
        if (!isset(TaxManagerFactory::$cache_tax_manager[$cache_id])) {
            // Saltiamo completamente gli hook che causano il crash
            $tax_manager = new TaxRulesTaxManager($address, $type);
            TaxManagerFactory::$cache_tax_manager[$cache_id] = $tax_manager;
        }
        return TaxManagerFactory::$cache_tax_manager[$cache_id];
    }

    public static function execHookTaxManagerFactory(Address $address, $type)
    {
        return false;
    }

    public static function resetStaticCache()
    {
        TaxManagerFactory::$cache_tax_manager = null;
    }

    protected static function getCacheKey(Address $address)
    {
        return $address->id_country . '-'
                . (int) $address->id_state . '-'
                . $address->postcode . '-'
                . $address->vat_number . '-'
                . $address->dni;
    }
}