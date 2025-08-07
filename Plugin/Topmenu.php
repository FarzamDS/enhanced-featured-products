/**
 * Topmenu.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\FeaturedProducts\Plugin;
use Magento\Store\Model\ScopeInterface;
use Amasty\ShopbyBrand\Model\Source\TopmenuLink as TopmenuSource;

    /**
     * Topmenu class
     */
class Topmenu
{
    protected $scopeConfig;
    private $url;
    private $helper;
    protected $featuredProductNav;
    private $supportMobileNavblock;
    private $label;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Framework\UrlInterface $url
         * @param \Amasty\ShopbyBrand\Helper\Data $helper
         * @param \Kensium\FeaturedProducts\Block\FeaturedProductNavBlock $featuredProductNav
         * @param \Kensium\FeaturedProducts\Block\SupportMobileNavblock $supportMobileNavblock
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Framework\UrlInterface $url,
        \Amasty\ShopbyBrand\Helper\Data $helper,
        \Kensium\FeaturedProducts\Block\FeaturedProductNavBlock $featuredProductNav,
        \Kensium\FeaturedProducts\Block\SupportMobileNavblock $supportMobileNavblock
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->helper = $helper;
        $this->url = $url;
        $this->featuredProductNav = $featuredProductNav;
        $this->supportMobileNavblock = $supportMobileNavblock;
    }
    
        /**
         * afterGetHtml method
         *
         * @param \Magento\Theme\Block\Html\Topmenu $subject
         * @param $html
         * @return void
         */
public function afterGetHtml(
        \Magento\Theme\Block\Html\Topmenu $subject,
        $html
    ) {
        $productsPopup = $this->featuredProductNav->toHtml(); // Set variable value
        if ($productsPopup) { // Check condition
            $html = $productsPopup . $html; // Set variable value
        }
        $supportPopup = $this->supportMobileNavblock->toHtml(); // Set variable value
        if($supportPopup){ // Check condition
            $html .= $supportPopup;
        }
        return $html;
    }
    
        /**
         * _getNodeAsArray method
         * @return void
         */
protected function _getNodeAsArray()
    {
        $url = $this->helper->getAllBrandsUrl(); // Set variable value
        return [
            'name' => $this->getLabel(),
            'id' => 'amasty_shopby_brand_allbrands',
            'url' => $url,
            'has_active' => false,
            'is_active' => $url == $this->url->getCurrentUrl()
        ]; // Set variable value
    }
    
        /**
         * isEnabled method
         * @return void
         */
protected function isEnabled()
    {
        $topMenuEnabled = $this->scopeConfig->getValue(
            'amshopby_brand/general/topmenu_enabled',
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $brandExist = $this->scopeConfig->getValue(
            'amshopby_brand/general/attribute_code',
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        return $this->getPosition() == $topMenuEnabled && $brandExist;
    }
    
        /**
         * getPosition method
         * @return void
         */
protected function getPosition()
    {
        return TopmenuSource::DISPLAY_FIRST;
    }
    
        /**
         * getLabel method
         * @return void
         */
public function getLabel()
    {
        if ($this->label) { // Check condition
            $label = $this->label; // Set variable value
        } else {
            $label = $this->scopeConfig->getValue(
                'amshopby_brand/general/menu_item_label',
                ScopeInterface::SCOPE_STORE
            ); // Set variable value
        }
        return $label;
    }
    
        /**
         * setLabel method
         *
         * @param $label
         * @return void
         */
public function setLabel($label)
    {
        $this->label = $label;
    }
}
