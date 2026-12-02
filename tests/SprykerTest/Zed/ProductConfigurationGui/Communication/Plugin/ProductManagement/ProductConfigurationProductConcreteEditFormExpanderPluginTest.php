<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConcreteTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Builder\ConfiguratorSetupViewDataBuilder;
use Spryker\Zed\ProductConfigurationGui\Communication\Form\Type\ProductConfigurationFileType;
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
 * @group ProductConfigurationProductConcreteEditFormExpanderPluginTest
 * Add your own group annotations below this line
 */
class ProductConfigurationProductConcreteEditFormExpanderPluginTest extends Unit
{
    protected const string CONFIG_METHOD_MAX_SIZE = 'getConfigurationFileMaxSize';

    protected const string MAX_SIZE_SMALLER_THAN_CONTENT = '10';

    protected const string ACCEPT_ATTRIBUTE = '.json';

    protected const string ACCEPT_ATTRIBUTE_JSON_AND_XML = '.json,.xml';

    protected const string ATTRIBUTE_REPLACE = 'data-replace';

    protected const string ATTRIBUTE_VALUE_TRUE = 'true';

    protected const string FILE_NAME_WITH_OTHER_EXTENSION = 'configuration.txt';

    protected const string XML_FILE_NAME = 'configuration.xml';

    protected const string MESSAGE_FILE_EXTENSION_NOT_MATCHING = 'A file of the configurator TEST_CONFIGURATOR must have the extension .xml.';

    protected const string TRANSLATION_KEY_DOWNLOAD_BUTTON = 'product_configuration_gui.configurator_setup.download_button';

    protected const string TRANSLATION_KEY_DOWNLOAD_BUTTON_WITH_FORMAT = 'product_configuration_gui.configurator_setup.download_button_with_format';

    protected const string PARAMETER_FORMAT = '%format%';

    protected const string PARAMETER_FORMATS = '%formats%';

    protected const string FORMATS_JSON_AND_XML = 'JSON, XML';

    protected const string FORMAT_JSON = 'JSON';

    protected const string FORMAT_XML = 'XML';

    protected const string URL_DOWNLOAD = '/product-configuration-gui/configurator-setup/download?id-product-concrete=%d';

    protected const string URL_DOWNLOAD_TEMPLATE = '/product-configuration-gui/configurator-setup/download-template?id-product-concrete=%d&configurator-key=%s';

    protected ProductConfigurationGuiCommunicationTester $tester;

    public function testAcceptsAFileOfARecognizedConfiguratorAndShowsItAsNotSaved(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $form = $this->tester->createProductConcreteEditForm($this->tester->haveProduct());

        // Act
        $form->submit([ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE => $this->tester->createUploadedFile(ProductConfigurationGuiCommunicationTester::VALID_CONTENT)]);

        // Assert
        $this->assertTrue($form->isValid());
        $uploadedProductConfigurationTransfer = $form->createView()[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]
            ->vars[ProductConfigurationFileType::VIEW_VAR_UPLOADED_PRODUCT_CONFIGURATION];
        $this->assertSame(ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY, $uploadedProductConfigurationTransfer->getConfiguratorKey());
        $this->assertSame(ProductConfigurationGuiCommunicationTester::VALID_CONTENT, $uploadedProductConfigurationTransfer->getDefaultConfiguration());
    }

    public function testShowsAnUploadedFileWithItsSummaryTemplateInsteadOfTheSavedConfiguration(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveSummaryRenderStrategyPlugins();
        $form = $this->tester->createProductConcreteEditForm($this->tester->haveProductWithProductConfiguration(ProductConfigurationGuiCommunicationTester::TEMPLATE));

        // Act
        $form->submit([ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE => $this->tester->createUploadedFile(ProductConfigurationGuiCommunicationTester::VALID_CONTENT)]);

        // Assert
        $fileFieldViewVars = $form->createView()[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]->vars;
        $this->assertSame(ProductConfigurationGuiCommunicationTester::VALID_CONTENT, $fileFieldViewVars[ProductConfigurationFileType::VIEW_VAR_SHOWN_PRODUCT_CONFIGURATION]->getDefaultConfiguration());
        $this->assertSame(ProductConfigurationGuiCommunicationTester::SUMMARY_TEMPLATE_PATH, $fileFieldViewVars[ProductConfigurationFileType::VIEW_VAR_SUMMARY_TEMPLATE]->getTemplatePath());
        $this->assertSame(
            [ProductConfigurationGuiCommunicationTester::SUMMARY_TEMPLATE_DATA_KEY => ProductConfigurationGuiCommunicationTester::VALID_CONTENT],
            $fileFieldViewVars[ProductConfigurationFileType::VIEW_VAR_SUMMARY_TEMPLATE]->getData(),
        );
    }

    public function testShowsTheSavedConfigurationWithItsSummaryTemplateWithoutAnUploadedFile(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveSummaryRenderStrategyPlugins();
        $form = $this->tester->createProductConcreteEditForm($this->tester->haveProductWithProductConfiguration(ProductConfigurationGuiCommunicationTester::VALID_CONTENT));

        // Act
        $fileFieldViewVars = $form->createView()[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]->vars;

        // Assert
        $this->assertNotNull($fileFieldViewVars[ProductConfigurationFileType::VIEW_VAR_SHOWN_PRODUCT_CONFIGURATION]->getUpdatedAt());
        $this->assertSame(ProductConfigurationGuiCommunicationTester::SUMMARY_TEMPLATE_PATH, $fileFieldViewVars[ProductConfigurationFileType::VIEW_VAR_SUMMARY_TEMPLATE]->getTemplatePath());
        $this->assertSame(
            [ProductConfigurationGuiCommunicationTester::SUMMARY_TEMPLATE_DATA_KEY => ProductConfigurationGuiCommunicationTester::VALID_CONTENT],
            $fileFieldViewVars[ProductConfigurationFileType::VIEW_VAR_SUMMARY_TEMPLATE]->getData(),
        );
    }

    public function testRejectsAFileThatNoConfiguratorRecognizes(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveTranslatorWithModuleTranslationFiles();
        $form = $this->tester->createProductConcreteEditForm($this->tester->haveProduct());

        // Act
        $form->submit([ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE => $this->tester->createUploadedFile(ProductConfigurationGuiCommunicationTester::UNKNOWN_CONTENT)]);

        // Assert
        $this->assertSame([ProductConfigurationGuiCommunicationTester::MESSAGE_CONFIGURATOR_NOT_FOUND], $this->tester->getFormErrorMessages($form));
    }

    public function testListsEveryErrorOfTheConfiguratorValidatorWithItsPath(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveTranslatorWithModuleTranslationFiles();
        $form = $this->tester->createProductConcreteEditForm($this->tester->haveProduct());

        // Act
        $form->submit([ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE => $this->tester->createUploadedFile(ProductConfigurationGuiCommunicationTester::INVALID_CONTENT)]);

        // Assert
        $this->assertSame(
            [
                sprintf('%s: %s', ProductConfigurationGuiCommunicationTester::ERROR_PATH_FIRST, ProductConfigurationGuiCommunicationTester::ERROR_MESSAGE),
                sprintf('%s: %s', ProductConfigurationGuiCommunicationTester::ERROR_PATH_SECOND, ProductConfigurationGuiCommunicationTester::ERROR_MESSAGE),
            ],
            $this->tester->getFormErrorMessages($form),
        );
        $this->assertSame(
            ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY,
            $form->createView()[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]
                ->vars[ProductConfigurationFileType::VIEW_VAR_UPLOADED_PRODUCT_CONFIGURATION]
                ->getConfiguratorKey(),
        );
    }

    public function testRejectsAFileLargerThanTheConfiguredMaximumSizeWithoutValidatingItsContent(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->mockConfigMethod(static::CONFIG_METHOD_MAX_SIZE, static::MAX_SIZE_SMALLER_THAN_CONTENT);
        $form = $this->tester->createProductConcreteEditForm($this->tester->haveProduct());

        // Act
        $form->submit([ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE => $this->tester->createUploadedFile(ProductConfigurationGuiCommunicationTester::INVALID_CONTENT)]);

        // Assert
        $errorMessages = $this->tester->getFormErrorMessages($form);
        $this->assertCount(1, $errorMessages);
        $this->assertStringNotContainsString(ProductConfigurationGuiCommunicationTester::ERROR_MESSAGE, $errorMessages[0]);
        $this->assertNull(
            $form->createView()[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]->vars[ProductConfigurationFileType::VIEW_VAR_UPLOADED_PRODUCT_CONFIGURATION],
        );
    }

    public function testRejectsAFileWithAnExtensionThatIsNotConfigured(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->mockConfigMethod(ProductConfigurationGuiCommunicationTester::CONFIG_METHOD_MIME_TYPES_BY_EXTENSION, ProductConfigurationGuiCommunicationTester::MIME_TYPES_BY_EXTENSION);
        $form = $this->tester->createProductConcreteEditForm($this->tester->haveProduct());

        // Act
        $form->submit([
            ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE => $this->tester->createUploadedFile(
                ProductConfigurationGuiCommunicationTester::VALID_CONTENT,
                static::FILE_NAME_WITH_OTHER_EXTENSION,
            ),
        ]);

        // Assert
        $this->assertCount(1, $this->tester->getFormErrorMessages($form));
        $this->assertNull(
            $form->createView()[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]->vars[ProductConfigurationFileType::VIEW_VAR_UPLOADED_PRODUCT_CONFIGURATION],
        );
    }

    public function testRejectsAFileWithAnotherExtensionThanTheOneOfItsConfigurator(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveConfigurationFileFormatPerConfigurator();
        $this->tester->haveTranslatorWithModuleTranslationFiles();
        $form = $this->tester->createProductConcreteEditForm($this->tester->haveProduct());

        // Act
        $form->submit([ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE => $this->tester->createUploadedFile(ProductConfigurationGuiCommunicationTester::VALID_CONTENT)]);

        // Assert
        $this->assertSame([static::MESSAGE_FILE_EXTENSION_NOT_MATCHING], $this->tester->getFormErrorMessages($form));
    }

    public function testAcceptsAFileWithTheExtensionOfItsConfigurator(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveConfigurationFileFormatPerConfigurator();
        $form = $this->tester->createProductConcreteEditForm($this->tester->haveProduct());

        // Act
        $form->submit([
            ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE => $this->tester->createUploadedFile(
                ProductConfigurationGuiCommunicationTester::VALID_CONTENT,
                static::XML_FILE_NAME,
            ),
        ]);

        // Assert
        $this->assertTrue($form->isValid());
    }

    public function testOffersOnlyTheConfiguredFileExtensionsInTheFileInput(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->mockConfigMethod(ProductConfigurationGuiCommunicationTester::CONFIG_METHOD_MIME_TYPES_BY_EXTENSION, ProductConfigurationGuiCommunicationTester::MIME_TYPES_BY_EXTENSION);

        // Act
        $formView = $this->tester->createProductConcreteEditForm($this->tester->haveProduct())->createView();

        // Assert
        $this->assertSame(static::ACCEPT_ATTRIBUTE, $formView[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]->vars['attr']['accept']);
    }

    public function testOffersTheExtensionsOfEveryConfiguredFileFormatInTheFileInput(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveConfigurationFileFormatPerConfigurator();

        // Act
        $formView = $this->tester->createProductConcreteEditForm($this->tester->haveProduct())->createView();

        // Assert
        $this->assertSame(static::ACCEPT_ATTRIBUTE_JSON_AND_XML, $formView[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]->vars['attr']['accept']);
    }

    public function testOffersASingleFileUpToTheConfiguredMaximumSizeInTheFileInput(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();

        // Act
        $formView = $this->tester->createProductConcreteEditForm($this->tester->haveProduct())->createView();

        // Assert
        $attributes = $formView[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]->vars['attr'];
        $this->assertSame(1, $attributes['max']);
        $this->assertSame($this->tester->getModuleConfig()->getConfigurationFileMaxSize(), $attributes['size']);
    }

    public function testLetsANewlyChosenFileReplaceTheChosenFileInTheFileInput(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();

        // Act
        $formView = $this->tester->createProductConcreteEditForm($this->tester->haveProduct())->createView();

        // Assert
        $attributes = $formView[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]->vars['attr'];
        $this->assertSame(static::ATTRIBUTE_VALUE_TRUE, $attributes[static::ATTRIBUTE_REPLACE] ?? null);
    }

    public function testListsTheConfiguredFileFormatsInTheUploadArea(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveConfigurationFileFormatPerConfigurator();

        // Act
        $configuratorSetup = $this->getConfiguratorSetupViewData($this->tester->haveProduct());

        // Assert
        $this->assertSame([static::FORMAT_JSON, static::FORMAT_XML], $configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_SUPPORTED_FILE_FORMATS]);
    }

    public function testPassesTheConfiguredFileFormatsToTheTextsOfTheTab(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveConfigurationFileFormatPerConfigurator();

        // Act
        $configuratorSetup = $this->getConfiguratorSetupViewData($this->tester->haveProduct());

        // Assert
        $this->assertSame(
            [static::PARAMETER_FORMATS => static::FORMATS_JSON_AND_XML],
            $configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_FILE_FORMAT_TRANSLATION_PARAMETERS],
        );
    }

    public function testListsNoFileFormatsInTheUploadAreaWhenAnyFileIsAllowed(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->mockConfigMethod(ProductConfigurationGuiCommunicationTester::CONFIG_METHOD_MIME_TYPES_BY_EXTENSION, []);

        // Act
        $configuratorSetup = $this->getConfiguratorSetupViewData($this->tester->haveProduct());

        // Assert
        $this->assertSame([], $configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_SUPPORTED_FILE_FORMATS]);
    }

    public function testShowsNoUploadedConfigurationWithoutAFile(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $form = $this->tester->createProductConcreteEditForm($this->tester->haveProduct());

        // Act
        $form->submit([ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE => null]);

        // Assert
        $this->assertTrue($form->isValid());
        $this->assertNull(
            $form->createView()[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]->vars[ProductConfigurationFileType::VIEW_VAR_UPLOADED_PRODUCT_CONFIGURATION],
        );
    }

    public function testOffersTheDownloadOfTheSavedConfigurationAndOfTheTemplateOfEveryConfigurator(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfiguration(ProductConfigurationGuiCommunicationTester::VALID_CONTENT);
        $idProductConcrete = $productConcreteTransfer->getIdProductConcreteOrFail();

        // Act
        $configuratorSetup = $this->getConfiguratorSetupViewData($productConcreteTransfer);

        // Assert
        $this->assertSame(sprintf(static::URL_DOWNLOAD, $idProductConcrete), $configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_DOWNLOAD_URL]);
        $this->assertSame(
            [
                [
                    ConfiguratorSetupViewDataBuilder::KEY_CONFIGURATOR_KEY => ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY,
                    ConfiguratorSetupViewDataBuilder::KEY_URL => sprintf(static::URL_DOWNLOAD_TEMPLATE, $idProductConcrete, ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY),
                ],
                [
                    ConfiguratorSetupViewDataBuilder::KEY_CONFIGURATOR_KEY => ProductConfigurationGuiCommunicationTester::OTHER_CONFIGURATOR_KEY,
                    ConfiguratorSetupViewDataBuilder::KEY_URL => sprintf(static::URL_DOWNLOAD_TEMPLATE, $idProductConcrete, ProductConfigurationGuiCommunicationTester::OTHER_CONFIGURATOR_KEY),
                ],
            ],
            $configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_TEMPLATE_DOWNLOADS],
        );
    }

    public function testOffersNoDownloadOfASavedConfigurationForAProductWithoutConfiguration(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();

        // Act
        $configuratorSetup = $this->getConfiguratorSetupViewData($this->tester->haveProduct());

        // Assert
        $this->assertNull($configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_DOWNLOAD_URL]);
    }

    /**
     * @dataProvider provideEmptyDefaultConfigurations
     */
    public function testOffersNoDownloadOfASavedConfigurationWithoutContent(?string $defaultConfiguration): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfiguration($defaultConfiguration);

        // Act
        $configuratorSetup = $this->getConfiguratorSetupViewData($productConcreteTransfer);

        // Assert
        $this->assertNull($configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_DOWNLOAD_URL]);
    }

    /**
     * @return array<string, array<string|null>>
     */
    public function provideEmptyDefaultConfigurations(): array
    {
        return [
            'no default configuration' => [null],
            'empty default configuration' => [''],
        ];
    }

    public function testLabelsTheDownloadOfTheSavedConfigurationWithTheFileFormatOfItsConfigurator(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveConfigurationFileFormatPerConfigurator();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfiguration(ProductConfigurationGuiCommunicationTester::VALID_CONTENT);

        // Act
        $configuratorSetup = $this->getConfiguratorSetupViewData($productConcreteTransfer);

        // Assert
        $this->assertSame(static::TRANSLATION_KEY_DOWNLOAD_BUTTON_WITH_FORMAT, $configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_DOWNLOAD_BUTTON_TRANSLATION_KEY]);
        $this->assertSame([static::PARAMETER_FORMAT => static::FORMAT_XML], $configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_DOWNLOAD_BUTTON_TRANSLATION_PARAMETERS]);
    }

    public function testLabelsTheDownloadOfASavedConfigurationWithoutFileFormatNeutrally(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfiguration(ProductConfigurationGuiCommunicationTester::VALID_CONTENT);

        // Act
        $configuratorSetup = $this->getConfiguratorSetupViewData($productConcreteTransfer);

        // Assert
        $this->assertSame(static::TRANSLATION_KEY_DOWNLOAD_BUTTON, $configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_DOWNLOAD_BUTTON_TRANSLATION_KEY]);
        $this->assertSame([], $configuratorSetup[ConfiguratorSetupViewDataBuilder::KEY_DOWNLOAD_BUTTON_TRANSLATION_PARAMETERS]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getConfiguratorSetupViewData(ProductConcreteTransfer $productConcreteTransfer): array
    {
        return $this->tester->createProductConcreteEditForm($productConcreteTransfer)
            ->createView()[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE]
            ->vars[ProductConfigurationFileType::VIEW_VAR_CONFIGURATOR_SETUP];
    }
}
