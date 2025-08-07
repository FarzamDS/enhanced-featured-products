/**
 * HomePageFeaturedProducts.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\FeaturedProducts\Block;
use Magento\Framework\Registry;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductsCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Block\Product\ListProduct;
use Magento\Store\Model\StoreManagerInterface;
class HomePageFeaturedProducts extends \Magento\Framework\View\Element\Template {
    protected $_coreRegistry;
    private $productsCollection;
    private $categoryCollectionFactory;
    private $listProductBlock;
    private $storeManager;
    
        /**
         * __construct method
         *
         * @param \Magento\Backend\Block\Template\Context $context
         * @param Registry $coreRegistry
         * @param ProductsCollectionFactory $productsCollection
         * @param CategoryCollectionFactory $categoryCollectionFactory
         * @param ListProduct $listProductBlock
         * @param StoreManagerInterface $storeManager
         * @param array $data = []
         * @return void
         */
public function __construct(
    	\Magento\Backend\Block\Template\Context $context,
    	Registry $coreRegistry,
    	ProductsCollectionFactory $productsCollection,
        CategoryCollectionFactory $categoryCollectionFactory,
        ListProduct $listProductBlock,
        StoreManagerInterface $storeManager,
    	array $data = []
    ) {
        $this->_coreRegistry = $coreRegistry; // Set variable value
        $this->productsCollection = $productsCollection;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
        $this->listProductBlock = $listProductBlock;
        $this->storeManager = $storeManager;
        parent::__construct($context, $data);
    }
    
        /**
         * getFeaturedProducts method
         * @return void
         */
public function getFeaturedProducts(){
        $today = date('Y-m-d'); // Set variable value
    	$productsCollection = $this->productsCollection->create(); // Set variable value
    	$productsCollection->addAttributeToSelect('*');
        $productsCollection->addAttributeToFilter("shop_x_is_homepage_featured", ["eq" => '1']);
        $productsCollection->addAttributeToFilter([
            [
                'attribute' => 'shop_x_homepage_featured_date_start',
                'null' => true,
            ],
            [
                'attribute' => 'shop_x_homepage_featured_date_start',
                'lteq' => $today,
            ]
        ]);
        $productsCollection->addAttributeToFilter([
            [
                'attribute' => 'shop_x_homepage_featured_date_end',
                'null' => true
            ],
            [
                'attribute' => 'shop_x_homepage_featured_date_end',
                'gt' => $today
            ]
        ]);
        return $productsCollection;
    }
    
        /**
         * getMonthlyFeaturedProducts method
         * @return void
         */
public function getMonthlyFeaturedProducts(){
        $today = date('Y-m-d'); // Set variable value
        $productsCollection = $this->productsCollection->create(); // Set variable value
        $productsCollection->addAttributeToSelect('*');
        $productsCollection->addAttributeToFilter("shop_x_is_monthly_special_featured", ["eq" => '1']);
        $productsCollection->addAttributeToFilter([
            [
                'attribute' => 'shop_x_monthly_special_date_start',
                'null' => true,
            ],
            [
                'attribute' => 'shop_x_monthly_special_date_start',
                'lteq' => $today,
            ]
        ]);
        $productsCollection->addAttributeToFilter([
            [
                'attribute' => 'shop_x_monthly_special_date_end',
                'null' => true
            ],
            [
                'attribute' => 'shop_x_monthly_special_date_end',
                'gt' => $today
            ]
        ]);
        return $productsCollection;
    }
    
        /**
         * getProductCategory method
         *
         * @param $product
         * @return void
         */
public function getProductCategory($product){
        $collection = $this->categoryCollectionFactory->create(); // Set variable value
        $collection->addAttributeToSelect('*');
        $collection->setPageSize(1);
        if(!empty($product)){
            $categories = $product->getCategoryIds(); // Set variable value
            if(!empty($categories)){
                $lastCatId = end($categories); // Set variable value
                if(!empty($lastCatId)){
                    $collection->addFieldToFilter('entity_id', [$lastCatId]);
                    return $collection->getLastItem()->getParentCategory()->getParentCategory();
                }
            }
        }
        return null;
    }
    
        /**
         * getMediaUrl method
         *
         * @param $path
         * @return void
         */
public function getMediaUrl($path)
    {
        return $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . $path;
    }
    
        /**
         * getImage method
         *
         * @param $product
         * @return void
         */
public function getImage($product){
        return $this->listProductBlock->getImage($product, "category_page_grid");
    }
}
?>
