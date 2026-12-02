<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConcreteTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Form\Type\ProductConfigurationFileType;
use Spryker\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement\ProductConfigurationProductFormTransferMapperExpanderPlugin;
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
 * @group ProductConfigurationProductFormTransferMapperExpanderPluginTest
 * Add your own group annotations below this line
 */
class ProductConfigurationProductFormTransferMapperExpanderPluginTest extends Unit
{
    protected ProductConfigurationGuiCommunicationTester $tester;

    public function testMapsTheUploadedFileToTheProductConfigurationFileOfTheProduct(): void
    {
        // Arrange
        $formData = [
            ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE => $this->tester->createUploadedFile(ProductConfigurationGuiCommunicationTester::VALID_CONTENT),
        ];

        // Act
        $productConcreteTransfer = $this->createPlugin()->map(new ProductConcreteTransfer(), $formData);

        // Assert
        $productConfigurationFileTransfer = $productConcreteTransfer->getProductConfigurationFileOrFail();
        $this->assertSame(ProductConfigurationGuiCommunicationTester::FILE_NAME, $productConfigurationFileTransfer->getFileName());
        $this->assertSame(ProductConfigurationGuiCommunicationTester::VALID_CONTENT, $productConfigurationFileTransfer->getContent());
    }

    public function testLeavesTheProductUnchangedForFormDataWithoutTheConfigurationFile(): void
    {
        // Act
        $productConcreteTransfer = $this->createPlugin()->map(new ProductConcreteTransfer(), []);

        // Assert
        $this->assertNull($productConcreteTransfer->getProductConfigurationFile());
    }

    protected function createPlugin(): ProductConfigurationProductFormTransferMapperExpanderPlugin
    {
        $plugin = new ProductConfigurationProductFormTransferMapperExpanderPlugin();
        $plugin->setFactory($this->tester->getFactory());

        return $plugin;
    }
}
