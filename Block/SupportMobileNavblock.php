/**
 * SupportMobileNavblock.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\FeaturedProducts\Block;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\CategoryFactory;
class SupportMobileNavblock extends \Magento\Framework\View\Element\Template
{
     protected $_template = 'Kensium_FeaturedProducts::account_menu_options.phtml'; // Set variable value
    
        /**
         * __construct method
         *
         * @param \Magento\Backend\Block\Template\Context $context
         * @param CategoryCollectionFactory $categoryCollection
         * @param CategoryFactory $categoryFactory
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        CategoryCollectionFactory $categoryCollection,
        CategoryFactory $categoryFactory,
        array $data = []
    ) {
        parent::__construct($context, $data); // Set variable value
        $this->categoryCollection = $categoryCollection;
        $this->categoryFactory    = $categoryFactory;
    }
    
        /**
         * getCategoriesWithLevel method
         *
         * @param $level
         * @return void
         */
public function getCategoriesWithLevel($level){
        $categoryCollection = $this->categoryCollection->create(); // Set variable value
        $categoryCollection->addAttributeToSelect('*');
        $categoryCollection->addFieldToFilter('level' , $level);
        $categoryCollection->addAttributeToFilter('parent_id',['eq'=> 74]);
        $categoryCollection->addAttributeToFilter('include_in_menu', 1);
        $categoryCollection->addAttributeToSort('position');
        return $categoryCollection;
    }
    
        /**
         * getChildCategories method
         *
         * @param $category
         * @return void
         */
public function getChildCategories($category){
        $childCategories = $category->getChildrenCategories(); // Set variable value
        if(!empty($childCategories)){
            return $childCategories;
        }
        return null;
    }
}
