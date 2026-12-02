<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConcreteTransfer;
use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Form\Type\ProductConfigurationFileType;
use Spryker\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement\ProductConfigurationProductConcreteFormEditDataProviderExpanderPlugin;
use SprykerTest\Zed\ProductConfigurationGui\ProductConfigurationGuiCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductConfigurationGui
 * @group Communication
 * @group Plugin
 * @group ProductManagement
 * @group ProductConfigurationProductConcreteFormEditDataProviderExpanderPluginTest
 * Add your own group annotations below this line
 */
class ProductConfigurationProductConcreteFormEditDataProviderExpanderPluginTest extends Unit
{
    protected ProductConfigurationGuiCommunicationTester $tester;

    public function testExpandsTheFormDataWithTheConfiguratorsThatOfferATemplateForAProductWithoutConfiguration(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProduct();

        // Act
        $productConfigurationSetupTransfer = $this->expandFormData($productConcreteTransfer);

        // Assert
        $this->assertSame($productConcreteTransfer->getIdProductConcrete(), $productConfigurationSetupTransfer->getIdProductConcrete());
        $this->assertSame($productConcreteTransfer->getSku(), $productConfigurationSetupTransfer->getSku());
        $this->assertSame(
            [ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY, ProductConfigurationGuiCommunicationTester::OTHER_CONFIGURATOR_KEY],
            $productConfigurationSetupTransfer->getTemplateConfiguratorKeys(),
        );
        $this->assertNull($productConfigurationSetupTransfer->getProductConfiguration());
    }

    public function testExpandsTheFormDataWithTheSavedProductConfiguration(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfiguration(ProductConfigurationGuiCommunicationTester::VALID_CONTENT);

        // Act
        $productConfigurationTransfer = $this->expandFormData($productConcreteTransfer)->getProductConfigurationOrFail();

        // Assert
        $this->assertSame(ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY, $productConfigurationTransfer->getConfiguratorKey());
        $this->assertNotNull($productConfigurationTransfer->getUpdatedAt());
        $this->assertSame(ProductConfigurationGuiCommunicationTester::VALID_CONTENT, $productConfigurationTransfer->getDefaultConfiguration());
    }

    protected function expandFormData(ProductConcreteTransfer $productConcreteTransfer): ProductConfigurationSetupTransfer
    {
        $formData = [];
        $plugin = new ProductConfigurationProductConcreteFormEditDataProviderExpanderPlugin();
        $plugin->setFactory($this->tester->getFactory());

        $plugin->expand($productConcreteTransfer, $formData);

        return $formData[ProductConfigurationFileType::FORM_DATA_KEY_PRODUCT_CONFIGURATION_SETUP];
    }
}
