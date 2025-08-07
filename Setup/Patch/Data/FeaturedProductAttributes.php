/**
 * FeaturedProductAttributes.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FeaturedProducts\Setup\Patch\Data;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Type;
use Psr\Log\LoggerInterface;
use Magento\Catalog\Model\Config;
use Magento\Eav\Api\AttributeManagementInterface;

    /**
     * FeaturedProductAttributes class
     * @implements DataPatchInterface
     */
class FeaturedProductAttributes implements DataPatchInterface
{
    private ModuleDataSetupInterface $moduleDataSetup;
    private EavSetupFactory $eavSetupFactory;
    private LoggerInterface $logger;
    private Config $config;
    private AttributeManagementInterface $attributeManagement;
    
        /**
         * __construct method
         *
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @param EavSetupFactory $eavSetupFactory
         * @param Config $config
         * @param AttributeManagementInterface $attributeManagement
         * @param LoggerInterface $logger
         * @return void
         */
public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory,
        Config $config,
        AttributeManagementInterface $attributeManagement,
        LoggerInterface $logger
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
        $this->logger = $logger;
        $this->config = $config;
        $this->attributeManagement = $attributeManagement;
    }
    
        /**
         * apply method
         * @return void
         */
public function apply()
    {
        $this->moduleDataSetup->startSetup();
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]); // Set variable value
        $groupName = 'SHOP'; // Set variable value
        $attributes = [
            [
                'code' => 'shop_x_is_homepage_featured',
                'label' => 'Featured on homepage',
                'type' => 'int',
                'input' => 'boolean',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                'default' => '0',
                'sort_order' => 10,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_homepage_featured_date_start',
                'label' => 'Featured on homepage start date',
                'type' => 'datetime',
                'input' => 'date',
                'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\Datetime',
                'sort_order' => 20,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => false,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_homepage_featured_date_end',
                'label' => 'Featured on homepage end date',
                'type' => 'datetime',
                'input' => 'date',
                'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\Datetime',
                'sort_order' => 30,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => false,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_is_monthly_special_featured',
                'label' => 'Monthly special featured',
                'type' => 'int',
                'input' => 'boolean',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                'default' => '0',
                'sort_order' => 40,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_monthly_special_amount',
                'label' => 'Monthly special discount amount',
                'type' => 'decimal',
                'input' => 'text',
                'backend' => 'Magento\Catalog\Model\Product\Attribute\Backend\Price',
                'sort_order' => 50,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => false,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_monthly_special_date_start',
                'label' => 'Monthly special start date',
                'type' => 'datetime',
                'input' => 'date',
                'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\Datetime',
                'sort_order' => 60,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => false,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_monthly_special_date_end',
                'label' => 'Monthly special end date',
                'type' => 'datetime',
                'input' => 'date',
                'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\Datetime',
                'sort_order' => 70,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => false,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_is_nav_featured',
                'label' => 'Featured on nav',
                'type' => 'int',
                'input' => 'boolean',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                'default' => '0',
                'sort_order' => 80,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_nav_featured_main',
                'label' => 'Featured on nav main',
                'type' => 'int',
                'input' => 'boolean',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                'default' => '0',
                'sort_order' => 90,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_nav_featured_date_start',
                'label' => 'Featured on nav start date',
                'type' => 'datetime',
                'input' => 'date',
                'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\Datetime',
                'sort_order' => 100,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => false,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_nav_featured_date_end',
                'label' => 'Featured on nav end date',
                'type' => 'datetime',
                'input' => 'date',
                'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\Datetime',
                'sort_order' => 110,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => false,
                'required' => false,
                'user_defined' => true,
            ],
            [
                'code' => 'shop_x_section',
                'label' => 'Featured Product Settings',
                'type' => 'text',
                'input' => 'text',
                'sort_order' => 999,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => false,
                'required' => false,
                'user_defined' => true,
            ],
        ]; // Set variable value
        foreach($attributes as $attrib){ // Iterate through items
            $eavSetup->addAttribute(Product::ENTITY, $attrib['code'], $attrib);
            $entityTypeId    = $eavSetup->getEntityTypeId(Product::ENTITY); // Set variable value
            $attributeSetIds = $eavSetup->getAllAttributeSetIds($entityTypeId); // Set variable value
            foreach ($attributeSetIds as $attributeSetId) { // Iterate through items
                if ($attributeSetId) { // Check condition
                    $group_id = $this->config->getAttributeGroupId($attributeSetId, $groupName); // Set variable value
                    if($group_id) { // Check condition
                        $this->attributeManagement->assign(
                            Product::ENTITY,
                            $attributeSetId,
                            $group_id,
                            $attrib['code'],
                            999
                        );
                    }
                }
            }
        }
        $this->moduleDataSetup->endSetup();
    }
    
        /**
         * revert method
         * @return void
         */
public function revert()
    {
        $this->moduleDataSetup->startSetup();
        $this->moduleDataSetup->endSetup();
    }
    
        /**
         * getAliases method
         * @return void
         */
public function getAliases()
    {
        return [];
    }
    
        /**
         * getDependencies method
         * @return void
         */
public static function getDependencies()
    {
        return [];
    }
}
