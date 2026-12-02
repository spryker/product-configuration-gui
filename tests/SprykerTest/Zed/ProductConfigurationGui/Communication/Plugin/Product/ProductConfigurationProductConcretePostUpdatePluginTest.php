<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfigurationGui\Communication\Plugin\Product;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConfigurationFileTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Plugin\Product\ProductConfigurationProductConcretePostUpdatePlugin;
use SprykerTest\Zed\ProductConfigurationGui\ProductConfigurationGuiCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductConfigurationGui
 * @group Communication
 * @group Plugin
 * @group Product
 * @group ProductConfigurationProductConcretePostUpdatePluginTest
 * Add your own group annotations below this line
 */
class ProductConfigurationProductConcretePostUpdatePluginTest extends Unit
{
    protected const string MESSAGE_SAVED = 'Last upload validated & saved · configuration.json · test_configurator.summary.description';

    protected const string MESSAGE_SAVED_WITHOUT_SUMMARY = 'Last upload validated & saved · configuration.json';

    protected ProductConfigurationGuiCommunicationTester $tester;

    public function testCreatesTheProductConfigurationWithTheConfiguratorKeyOfTheUploadedContent(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveSummaryRenderStrategyPlugins();
        $this->tester->haveTranslatorWithModuleTranslationFiles();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfigurationCleanup()
            ->setProductConfigurationFile($this->createProductConfigurationFile(ProductConfigurationGuiCommunicationTester::VALID_CONTENT));
        $successMessageCount = $this->tester->countSuccessMessages();

        // Act
        $this->createPlugin()->update($productConcreteTransfer);

        // Assert
        $productConfigurationTransfer = $this->tester->findProductConfiguration($productConcreteTransfer);
        $this->assertSame(ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY, $productConfigurationTransfer->getConfiguratorKey());
        $this->assertSame(ProductConfigurationGuiCommunicationTester::VALID_CONTENT, $productConfigurationTransfer->getDefaultConfiguration());
        $this->assertFalse($productConfigurationTransfer->getIsComplete());
        $this->assertSame([static::MESSAGE_SAVED], $this->tester->getSuccessMessagesFrom($successMessageCount));
    }

    public function testAddsTheSuccessMessageWithoutSummaryWhenNoRenderStrategyPluginIsApplicable(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveTranslatorWithModuleTranslationFiles();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfigurationCleanup()
            ->setProductConfigurationFile($this->createProductConfigurationFile(ProductConfigurationGuiCommunicationTester::VALID_CONTENT));
        $successMessageCount = $this->tester->countSuccessMessages();

        // Act
        $this->createPlugin()->update($productConcreteTransfer);

        // Assert
        $this->assertSame([static::MESSAGE_SAVED_WITHOUT_SUMMARY], $this->tester->getSuccessMessagesFrom($successMessageCount));
    }

    public function testReplacesTheSavedProductConfigurationOfTheProduct(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveTranslatorWithModuleTranslationFiles();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfiguration(ProductConfigurationGuiCommunicationTester::TEMPLATE);
        $idProductConfiguration = $this->tester->findProductConfiguration($productConcreteTransfer)->getIdProductConfiguration();
        $productConcreteTransfer->setProductConfigurationFile($this->createProductConfigurationFile(ProductConfigurationGuiCommunicationTester::VALID_CONTENT));

        // Act
        $this->createPlugin()->update($productConcreteTransfer);

        // Assert
        $productConfigurationTransfer = $this->tester->findProductConfiguration($productConcreteTransfer);
        $this->assertSame($idProductConfiguration, $productConfigurationTransfer->getIdProductConfiguration());
        $this->assertSame(ProductConfigurationGuiCommunicationTester::VALID_CONTENT, $productConfigurationTransfer->getDefaultConfiguration());
    }

    public function testSavesNothingWithoutAnUploadedFile(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfigurationCleanup();

        // Act
        $this->createPlugin()->update($productConcreteTransfer);

        // Assert
        $this->assertNull($this->tester->findProductConfiguration($productConcreteTransfer));
    }

    public function testAddsAnErrorMessageAndSavesNothingWhenNoConfiguratorRecognizesTheContent(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveTranslatorWithModuleTranslationFiles();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfigurationCleanup()
            ->setProductConfigurationFile($this->createProductConfigurationFile(ProductConfigurationGuiCommunicationTester::UNKNOWN_CONTENT));
        $errorMessageCount = $this->tester->countErrorMessages();

        // Act
        $this->createPlugin()->update($productConcreteTransfer);

        // Assert
        $this->assertNull($this->tester->findProductConfiguration($productConcreteTransfer));
        $this->assertSame([ProductConfigurationGuiCommunicationTester::MESSAGE_CONFIGURATOR_NOT_FOUND], $this->tester->getErrorMessagesFrom($errorMessageCount));
    }

    public function testAddsAnErrorMessagePerValidationErrorAndSavesNothingForAnInvalidConfiguration(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveTranslatorWithModuleTranslationFiles();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfigurationCleanup()
            ->setProductConfigurationFile($this->createProductConfigurationFile(ProductConfigurationGuiCommunicationTester::INVALID_CONTENT));
        $errorMessageCount = $this->tester->countErrorMessages();

        // Act
        $this->createPlugin()->update($productConcreteTransfer);

        // Assert
        $this->assertNull($this->tester->findProductConfiguration($productConcreteTransfer));
        $this->assertSame(
            [
                sprintf('%s: %s', ProductConfigurationGuiCommunicationTester::ERROR_PATH_FIRST, ProductConfigurationGuiCommunicationTester::ERROR_MESSAGE),
                sprintf('%s: %s', ProductConfigurationGuiCommunicationTester::ERROR_PATH_SECOND, ProductConfigurationGuiCommunicationTester::ERROR_MESSAGE),
            ],
            $this->tester->getErrorMessagesFrom($errorMessageCount),
        );
    }

    protected function createPlugin(): ProductConfigurationProductConcretePostUpdatePlugin
    {
        $plugin = new ProductConfigurationProductConcretePostUpdatePlugin();
        $plugin->setFactory($this->tester->getFactory());

        return $plugin;
    }

    protected function createProductConfigurationFile(string $content): ProductConfigurationFileTransfer
    {
        return (new ProductConfigurationFileTransfer())
            ->setFileName(ProductConfigurationGuiCommunicationTester::FILE_NAME)
            ->setContent($content);
    }
}
