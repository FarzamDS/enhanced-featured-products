/**
 * Get.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\FeaturedProducts\Controller\Category;
class Get extends \Magento\Framework\App\Action\Action
{
	private $resultJsonFactory;
	protected $categoryCollectionFactory;
	protected $request;
	protected $categoryFactory;
	
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
         * @param \Magento\Catalog\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory
         * @param \Magento\Catalog\Model\CategoryFactory $categoryFactory
         * @param \Magento\Framework\App\RequestInterface $request
         * @return void
         */
public function __construct(
		\Magento\Framework\App\Action\Context $context,
		\Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
		\Magento\Catalog\Model\ResourceModel\Category\CollectionFactory $categoryCollectionFactory,
		\Magento\Catalog\Model\CategoryFactory $categoryFactory,
		\Magento\Framework\App\RequestInterface $request
	)
	{
		$this->request = $request;
		$this->resultJsonFactory = $resultJsonFactory;
		$this->categoryCollectionFactory = $categoryCollectionFactory;
		$this->categoryFactory = $categoryFactory;
		return parent::__construct($context);
	}
	
        /**
         * execute method
         * @return void
         */
public function execute()
	{
		$catId = $this->request->getParam('cat_id'); // Set variable value
		$category = $this->categoryFactory->create()->load($catId); // Set variable value
		if(!empty($category)){
			$childrenCategories = $category->getChildrenCategories(); // Set variable value
			$childrenCategories->addAttributeToSelect('name');
			if(!empty($childrenCategories)){
				$resultJson = $this->resultJsonFactory->create(); // Set variable value
        		return $resultJson->setData(['categories' => json_encode($childrenCategories->getData())]);
			}
		}
		return $this->_pageFactory->create();
	}
}
