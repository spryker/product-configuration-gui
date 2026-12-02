<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfigurationGui\Communication\Reader;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConcreteTransfer;
use SprykerTest\Zed\ProductConfigurationGui\ProductConfigurationGuiCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductConfigurationGui
 * @group Communication
 * @group Reader
 * @group ProductConfigurationFileReaderTest
 * Add your own group annotations below this line
 */
class ProductConfigurationFileReaderTest extends Unit
{
    protected const string SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS = 'configurator setup/sku';

    protected const string FILE_NAME_OF_SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS = 'configurator_setup_sku';

    protected const string XML_FILE_NAME_OF_SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS = 'configurator_setup_sku.xml';

    protected const string JSON_FILE_NAME_OF_SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS = 'configurator_setup_sku.json';

    protected ProductConfigurationGuiCommunicationTester $tester;

    public function testReadsTheSavedConfigurationOfTheProduct(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfiguration(ProductConfigurationGuiCommunicationTester::VALID_CONTENT);

        // Act
        $productConfigurationFileTransfer = $this->tester->getFactory()
            ->createProductConfigurationFileReader()
            ->findSavedProductConfigurationFile($productConcreteTransfer);

        // Assert
        $this->assertSame(ProductConfigurationGuiCommunicationTester::VALID_CONTENT, $productConfigurationFileTransfer->getContent());
    }

    public function testReadsNoSavedConfigurationForAProductWithoutConfiguration(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();

        // Act
        $productConfigurationFileTransfer = $this->tester->getFactory()
            ->createProductConfigurationFileReader()
            ->findSavedProductConfigurationFile($this->tester->haveProduct());

        // Assert
        $this->assertNull($productConfigurationFileTransfer);
    }

    public function testReadsThePathOfTheTemplateFileOfTheRequestedConfiguratorInsteadOfItsContent(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();

        // Act
        $productConfigurationFileTransfer = $this->tester->getFactory()
            ->createProductConfigurationFileReader()
            ->findTemplateProductConfigurationFile($this->tester->haveProduct(), ProductConfigurationGuiCommunicationTester::OTHER_CONFIGURATOR_KEY);

        // Assert
        $this->assertSame(ProductConfigurationGuiCommunicationTester::OTHER_TEMPLATE, file_get_contents($productConfigurationFileTransfer->getFilePathOrFail()));
        $this->assertNull($productConfigurationFileTransfer->getContent());
    }

    public function testReadsNoTemplateForAConfiguratorWithoutTemplate(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();

        // Act
        $productConfigurationFileTransfer = $this->tester->getFactory()
            ->createProductConfigurationFileReader()
            ->findTemplateProductConfigurationFile($this->tester->haveProduct(), ProductConfigurationGuiCommunicationTester::UNKNOWN_CONFIGURATOR_KEY);

        // Assert
        $this->assertNull($productConfigurationFileTransfer);
    }

    /**
     * @dataProvider provideConfiguratorFileFormats
     */
    public function testReadsTheTemplateInTheFileFormatOfItsConfigurator(
        string $configuratorKey,
        string $expectedFileName,
        string $expectedContentType
    ): void {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveConfigurationFileFormatPerConfigurator();
        $productConcreteTransfer = $this->tester->haveProduct([ProductConcreteTransfer::SKU => static::SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS]);

        // Act
        $productConfigurationFileTransfer = $this->tester->getFactory()
            ->createProductConfigurationFileReader()
            ->findTemplateProductConfigurationFile($productConcreteTransfer, $configuratorKey);

        // Assert
        $this->assertSame($expectedFileName, $productConfigurationFileTransfer->getFileName());
        $this->assertSame($expectedContentType, $productConfigurationFileTransfer->getContentType());
    }

    /**
     * @return array<string, list<string>>
     */
    public function provideConfiguratorFileFormats(): array
    {
        return [
            'XML configurator' => [
                ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY,
                static::XML_FILE_NAME_OF_SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS,
                ProductConfigurationGuiCommunicationTester::CONTENT_TYPE_XML,
            ],
            'JSON configurator' => [
                ProductConfigurationGuiCommunicationTester::OTHER_CONFIGURATOR_KEY,
                static::JSON_FILE_NAME_OF_SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS,
                ProductConfigurationGuiCommunicationTester::CONTENT_TYPE_JSON,
            ],
        ];
    }

    public function testReadsTheSavedConfigurationInTheFileFormatOfItsConfigurator(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveConfigurationFileFormatPerConfigurator();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfiguration(
            ProductConfigurationGuiCommunicationTester::VALID_CONTENT,
            [ProductConcreteTransfer::SKU => static::SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS],
        );

        // Act
        $productConfigurationFileTransfer = $this->tester->getFactory()
            ->createProductConfigurationFileReader()
            ->findSavedProductConfigurationFile($productConcreteTransfer);

        // Assert
        $this->assertSame(static::XML_FILE_NAME_OF_SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS, $productConfigurationFileTransfer->getFileName());
        $this->assertSame(ProductConfigurationGuiCommunicationTester::CONTENT_TYPE_XML, $productConfigurationFileTransfer->getContentType());
    }

    public function testReadsAConfigurationOfAConfiguratorWithoutFileExtensionWithoutExtensionAsOctetStream(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->mockConfigMethod(ProductConfigurationGuiCommunicationTester::CONFIG_METHOD_MIME_TYPES_BY_EXTENSION, ProductConfigurationGuiCommunicationTester::JSON_AND_XML_MIME_TYPES_BY_EXTENSION);
        $productConcreteTransfer = $this->tester->haveProduct([ProductConcreteTransfer::SKU => static::SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS]);

        // Act
        $productConfigurationFileTransfer = $this->tester->getFactory()
            ->createProductConfigurationFileReader()
            ->findTemplateProductConfigurationFile($productConcreteTransfer, ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY);

        // Assert
        $this->assertSame(static::FILE_NAME_OF_SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS, $productConfigurationFileTransfer->getFileName());
        $this->assertSame(ProductConfigurationGuiCommunicationTester::CONTENT_TYPE_DEFAULT, $productConfigurationFileTransfer->getContentType());
    }
}
