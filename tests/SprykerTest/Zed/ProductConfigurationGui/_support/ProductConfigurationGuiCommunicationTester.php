<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfigurationGui;

use Codeception\Actor;
use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\ProductConcreteTransfer;
use Generated\Shared\Transfer\ProductConfigurationConditionsTransfer;
use Generated\Shared\Transfer\ProductConfigurationCriteriaTransfer;
use Generated\Shared\Transfer\ProductConfigurationSummaryTemplateTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Shared\Translator\TranslatorConstants;
use Spryker\Zed\Locale\LocaleDependencyProvider;
use Spryker\Zed\Messenger\MessengerDependencyProvider;
use Spryker\Zed\MessengerExtension\Dependency\Plugin\TranslationPluginInterface;
use Spryker\Zed\ProductConfiguration\ProductConfigurationDependencyProvider;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationConfiguratorKeyResolverPluginInterface;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationTemplatePluginInterface;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement\ProductConfigurationProductConcreteEditFormExpanderPlugin;
use Spryker\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement\ProductConfigurationProductConcreteFormEditDataProviderExpanderPlugin;
use Spryker\Zed\ProductConfigurationGui\Dependency\Plugin\ProductConfigurationSummaryRenderStrategyPluginInterface;
use Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiDependencyProvider;
use Spryker\Zed\Translator\Business\TranslatorFacadeInterface;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\HttpFoundation\HttpFoundationExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\Forms;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Validation;

/**
 * Inherited Methods
 *
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method \Codeception\Lib\Friend haveFriend($name, $actorClass = NULL)
 * @method \Spryker\Zed\ProductConfigurationGui\Communication\ProductConfigurationGuiCommunicationFactory getFactory()
 *
 * @SuppressWarnings(PHPMD)
 */
class ProductConfigurationGuiCommunicationTester extends Actor
{
    use _generated\ProductConfigurationGuiCommunicationTesterActions;

    public const string CONFIGURATOR_KEY = 'TEST_CONFIGURATOR';

    public const string OTHER_CONFIGURATOR_KEY = 'OTHER_CONFIGURATOR';

    public const string VALID_CONTENT = 'TEST_CONFIGURATOR: valid';

    public const string INVALID_CONTENT = 'TEST_CONFIGURATOR: invalid';

    public const string UNKNOWN_CONTENT = 'unknown format';

    public const string TEMPLATE = 'TEST_CONFIGURATOR: template';

    public const string OTHER_TEMPLATE = 'OTHER_CONFIGURATOR: template';

    public const string FILE_NAME = 'configuration.json';

    public const string SUMMARY_TEMPLATE_PATH = '@TestConfigurator/_partials/summary.twig';

    public const string OTHER_SUMMARY_TEMPLATE_PATH = '@OtherConfigurator/_partials/summary.twig';

    public const string SUMMARY_TEMPLATE_DATA_KEY = 'content';

    public const string SUMMARY_DESCRIPTION = 'test_configurator.summary.description';

    public const string ERROR_MESSAGE = 'test_configurator.validation.option_not_found';

    public const string ERROR_PATH_FIRST = 'groups[0].default';

    public const string ERROR_PATH_SECOND = 'rules[1].then';

    public const string LOCALE_NAME = 'en_US';

    public const string UNKNOWN_CONFIGURATOR_KEY = 'UNKNOWN_CONFIGURATOR';

    public const string MESSAGE_CONFIGURATOR_NOT_FOUND = 'The file does not match the format of any configurator.';

    public const string CONFIG_METHOD_MIME_TYPES_BY_EXTENSION = 'getConfigurationFileMimeTypesByExtension';

    /**
     * @var array<string, list<string>>
     */
    public const array MIME_TYPES_BY_EXTENSION = ['json' => ['application/json', 'text/plain']];

    public const string CONFIG_METHOD_EXTENSIONS_BY_CONFIGURATOR_KEY = 'getConfigurationFileExtensionsByConfiguratorKey';

    public const string CONTENT_TYPE_JSON = 'application/json';

    public const string CONTENT_TYPE_XML = 'application/xml';

    public const string CONTENT_TYPE_DEFAULT = 'application/octet-stream';

    /**
     * @var array<string, list<string>>
     */
    public const array JSON_AND_XML_MIME_TYPES_BY_EXTENSION = self::MIME_TYPES_BY_EXTENSION + ['xml' => [self::CONTENT_TYPE_XML, 'text/plain']];

    /**
     * @var array<string, string>
     */
    public const array FILE_EXTENSIONS_BY_CONFIGURATOR_KEY = [
        self::CONFIGURATOR_KEY => 'xml',
        self::OTHER_CONFIGURATOR_KEY => 'json',
    ];

    protected const string CONFIGURATOR_KEY_SEPARATOR = ':';

    protected const string OPTION_DATA = 'data';

    protected const string UPLOADED_FILE_DIRECTORY = 'product-configuration-gui';

    protected const string TEMPLATE_FILE_DIRECTORY = 'product-configuration-gui-templates';

    protected const string TRANSLATION_FILE_PATH_PATTERN = '%s/data/translation/Zed/[a-z][a-z]_[A-Z][A-Z].csv';

    protected const string TRANSLATOR_CACHE_DIRECTORY = 'product-configuration-gui-translator';

    public function haveConfiguratorPlugins(): void
    {
        $this->setDependency(
            ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_CONFIGURATOR_KEY_RESOLVER,
            [$this->createConfiguratorKeyResolverPlugin(static::CONFIGURATOR_KEY)],
        );
        $this->setDependency(
            ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_VALIDATOR_STRATEGY,
            [$this->createValidatorStrategyPlugin(static::CONFIGURATOR_KEY)],
        );
        $this->setDependency(ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_TEMPLATE, [
            $this->createTemplatePlugin(static::CONFIGURATOR_KEY, $this->createTemplateFile(static::CONFIGURATOR_KEY, static::TEMPLATE)),
            $this->createTemplatePlugin(static::OTHER_CONFIGURATOR_KEY, $this->createTemplateFile(static::OTHER_CONFIGURATOR_KEY, static::OTHER_TEMPLATE)),
        ]);
    }

    public function haveTemplatePluginWithoutReadableFile(): void
    {
        $this->setDependency(ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_TEMPLATE, [
            $this->createTemplatePlugin(static::CONFIGURATOR_KEY, sprintf('%s/%s', sys_get_temp_dir(), uniqid(static::TEMPLATE_FILE_DIRECTORY, true))),
        ]);
    }

    public function haveSummaryRenderStrategyPlugins(): void
    {
        $this->setDependency(ProductConfigurationGuiDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_SUMMARY_RENDER_STRATEGY, [
            $this->createSummaryRenderStrategyPlugin(static::OTHER_CONFIGURATOR_KEY, static::OTHER_SUMMARY_TEMPLATE_PATH),
            $this->createSummaryRenderStrategyPlugin(static::CONFIGURATOR_KEY, static::SUMMARY_TEMPLATE_PATH),
        ]);
    }

    public function haveConfigurationFileFormatPerConfigurator(): void
    {
        $this->mockConfigMethod(static::CONFIG_METHOD_MIME_TYPES_BY_EXTENSION, static::JSON_AND_XML_MIME_TYPES_BY_EXTENSION);
        $this->mockConfigMethod(static::CONFIG_METHOD_EXTENSIONS_BY_CONFIGURATOR_KEY, static::FILE_EXTENSIONS_BY_CONFIGURATOR_KEY);
    }

    public function haveTranslatorWithModuleTranslationFiles(): void
    {
        $this->setDependency(LocaleDependencyProvider::LOCALE_CURRENT, static::LOCALE_NAME);
        $this->setConfig(TranslatorConstants::TRANSLATION_ZED_FILE_PATH_PATTERNS, [
            sprintf(static::TRANSLATION_FILE_PATH_PATTERN, dirname(__DIR__, 5)),
        ]);
        $this->setConfig(TranslatorConstants::TRANSLATION_ZED_CACHE_DIRECTORY, sprintf('%s/%s', sys_get_temp_dir(), static::TRANSLATOR_CACHE_DIRECTORY));
        $this->setConfig(TranslatorConstants::TRANSLATION_ZED_DEBUG_ENABLED, true);

        $translatorFacade = $this->getLocator()->translator()->facade();
        $translatorFacade->setLocale(static::LOCALE_NAME);

        $this->setDependency(ProductConfigurationGuiDependencyProvider::FACADE_TRANSLATOR, $translatorFacade);
        $this->setDependency(MessengerDependencyProvider::PLUGINS_TRANSLATION, [$this->createTranslationPlugin($translatorFacade)]);
    }

    /**
     * @param array<string, mixed> $productConcreteSeed
     */
    public function haveProductWithProductConfiguration(?string $defaultConfiguration, array $productConcreteSeed = []): ProductConcreteTransfer
    {
        $productConcreteTransfer = $this->haveProductWithProductConfigurationCleanup($productConcreteSeed);
        $this->haveProductConfigurationTransferPersisted([
            ProductConfigurationTransfer::FK_PRODUCT => $productConcreteTransfer->getIdProductConcreteOrFail(),
            ProductConfigurationTransfer::CONFIGURATOR_KEY => static::CONFIGURATOR_KEY,
            ProductConfigurationTransfer::DEFAULT_CONFIGURATION => $defaultConfiguration,
        ]);

        return $productConcreteTransfer;
    }

    /**
     * @param array<string, mixed> $productConcreteSeed
     */
    public function haveProductWithProductConfigurationCleanup(array $productConcreteSeed = []): ProductConcreteTransfer
    {
        $productConcreteTransfer = $this->haveProduct($productConcreteSeed);
        $this->addProductConfigurationCleanupForProductConcrete($productConcreteTransfer->getIdProductConcreteOrFail());

        return $productConcreteTransfer;
    }

    public function findProductConfiguration(ProductConcreteTransfer $productConcreteTransfer): ?ProductConfigurationTransfer
    {
        $productConfigurationCollectionTransfer = $this->getLocator()->productConfiguration()->facade()->getProductConfigurationCollection(
            (new ProductConfigurationCriteriaTransfer())->setProductConfigurationConditions(
                (new ProductConfigurationConditionsTransfer())->addSku($productConcreteTransfer->getSkuOrFail()),
            ),
        );

        if ($productConfigurationCollectionTransfer->getProductConfigurations()->count() === 0) {
            return null;
        }

        return $productConfigurationCollectionTransfer->getProductConfigurations()->offsetGet(0);
    }

    public function createUploadedFile(string $content, string $fileName = self::FILE_NAME): UploadedFile
    {
        $path = $this->writeOutputFile(static::UPLOADED_FILE_DIRECTORY, uniqid(static::UPLOADED_FILE_DIRECTORY, true), $content);

        return new UploadedFile($path, $fileName, null, null, true);
    }

    public function createProductConcreteEditForm(ProductConcreteTransfer $productConcreteTransfer): FormInterface
    {
        $formData = [];
        $dataProviderExpanderPlugin = new ProductConfigurationProductConcreteFormEditDataProviderExpanderPlugin();
        $dataProviderExpanderPlugin->setFactory($this->getFactory());
        $dataProviderExpanderPlugin->expand($productConcreteTransfer, $formData);

        $formBuilder = Forms::createFormFactoryBuilder()
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addExtension(new HttpFoundationExtension())
            ->getFormFactory()
            ->createBuilder(FormType::class, $formData);

        $editFormExpanderPlugin = new ProductConfigurationProductConcreteEditFormExpanderPlugin();
        $editFormExpanderPlugin->setFactory($this->getFactory());
        $editFormExpanderPlugin->buildForm($formBuilder, [static::OPTION_DATA => $formData]);

        return $formBuilder->getForm();
    }

    /**
     * @return list<string>
     */
    public function getFormErrorMessages(FormInterface $form): array
    {
        $errorMessages = [];

        foreach ($form->getErrors(true) as $formError) {
            $errorMessages[] = $formError->getMessage();
        }

        return $errorMessages;
    }

    public function countSuccessMessages(): int
    {
        return count($this->getLocator()->messenger()->facade()->getStoredMessages()->getSuccessMessages());
    }

    public function countErrorMessages(): int
    {
        return count($this->getLocator()->messenger()->facade()->getStoredMessages()->getErrorMessages());
    }

    /**
     * @return list<string>
     */
    public function getSuccessMessagesFrom(int $offset): array
    {
        return array_values(array_slice($this->getLocator()->messenger()->facade()->getStoredMessages()->getSuccessMessages(), $offset));
    }

    /**
     * @return list<string>
     */
    public function getErrorMessagesFrom(int $offset): array
    {
        return array_values(array_slice($this->getLocator()->messenger()->facade()->getStoredMessages()->getErrorMessages(), $offset));
    }

    protected function createConfiguratorKeyResolverPlugin(string $configuratorKey): ProductConfigurationConfiguratorKeyResolverPluginInterface
    {
        return new class ($configuratorKey . static::CONFIGURATOR_KEY_SEPARATOR, $configuratorKey) implements ProductConfigurationConfiguratorKeyResolverPluginInterface {
            public function __construct(protected string $contentPrefix, protected string $configuratorKey)
            {
            }

            public function findConfiguratorKey(ProductConfigurationTransfer $productConfigurationTransfer): ?string
            {
                if (!str_starts_with((string)$productConfigurationTransfer->getDefaultConfiguration(), $this->contentPrefix)) {
                    return null;
                }

                return $this->configuratorKey;
            }
        };
    }

    protected function createValidatorStrategyPlugin(string $configuratorKey): ProductConfigurationValidatorStrategyPluginInterface
    {
        return new class ($configuratorKey) implements ProductConfigurationValidatorStrategyPluginInterface {
            public function __construct(protected string $configuratorKey)
            {
            }

            public function isApplicable(ProductConfigurationTransfer $productConfigurationTransfer): bool
            {
                return $productConfigurationTransfer->getConfiguratorKey() === $this->configuratorKey;
            }

            public function validate(ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer
            {
                $errorCollectionTransfer = new ErrorCollectionTransfer();

                if ($productConfigurationTransfer->getDefaultConfiguration() !== ProductConfigurationGuiCommunicationTester::INVALID_CONTENT) {
                    return $errorCollectionTransfer;
                }

                foreach ([ProductConfigurationGuiCommunicationTester::ERROR_PATH_FIRST, ProductConfigurationGuiCommunicationTester::ERROR_PATH_SECOND] as $path) {
                    $errorCollectionTransfer->addError(
                        (new ErrorTransfer())
                            ->setMessage(ProductConfigurationGuiCommunicationTester::ERROR_MESSAGE)
                            ->setParameters(['%path%' => $path]),
                    );
                }

                return $errorCollectionTransfer;
            }
        };
    }

    protected function createSummaryRenderStrategyPlugin(
        string $configuratorKey,
        string $templatePath
    ): ProductConfigurationSummaryRenderStrategyPluginInterface {
        return new class ($configuratorKey, $templatePath) implements ProductConfigurationSummaryRenderStrategyPluginInterface {
            public function __construct(protected string $configuratorKey, protected string $templatePath)
            {
            }

            public function isApplicable(ProductConfigurationTransfer $productConfigurationTransfer): bool
            {
                return $productConfigurationTransfer->getConfiguratorKey() === $this->configuratorKey;
            }

            public function getTemplate(ProductConfigurationTransfer $productConfigurationTransfer): ProductConfigurationSummaryTemplateTransfer
            {
                return (new ProductConfigurationSummaryTemplateTransfer())
                    ->setTemplatePath($this->templatePath)
                    ->setData([ProductConfigurationGuiCommunicationTester::SUMMARY_TEMPLATE_DATA_KEY => $productConfigurationTransfer->getDefaultConfiguration()]);
            }

            public function findDescription(ProductConfigurationTransfer $productConfigurationTransfer): ?MessageTransfer
            {
                return (new MessageTransfer())->setValue(ProductConfigurationGuiCommunicationTester::SUMMARY_DESCRIPTION);
            }
        };
    }

    protected function createTemplatePlugin(string $configuratorKey, string $templateFilePath): ProductConfigurationTemplatePluginInterface
    {
        return new class ($configuratorKey, $templateFilePath) implements ProductConfigurationTemplatePluginInterface {
            public function __construct(protected string $configuratorKey, protected string $templateFilePath)
            {
            }

            public function getConfiguratorKey(): string
            {
                return $this->configuratorKey;
            }

            public function getTemplateFilePath(): string
            {
                return $this->templateFilePath;
            }
        };
    }

    protected function createTemplateFile(string $configuratorKey, string $content): string
    {
        return $this->writeOutputFile(static::TEMPLATE_FILE_DIRECTORY, $configuratorKey, $content);
    }

    protected function writeOutputFile(string $directoryName, string $fileName, string $content): string
    {
        $directory = codecept_output_dir($directoryName);

        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $path = sprintf('%s/%s', $directory, $fileName);
        file_put_contents($path, $content);

        return $path;
    }

    protected function createTranslationPlugin(TranslatorFacadeInterface $translatorFacade): TranslationPluginInterface
    {
        return new class ($translatorFacade, static::LOCALE_NAME) implements TranslationPluginInterface {
            public function __construct(protected TranslatorFacadeInterface $translatorFacade, protected string $localeName)
            {
            }

            /**
             * @param string $keyName
             */
            public function hasKey($keyName): bool
            {
                return $this->translatorFacade->has($keyName, $this->localeName);
            }

            /**
             * @param string $keyName
             * @param array<string, mixed> $data
             */
            public function translate($keyName, array $data = []): string
            {
                return $this->translatorFacade->trans($keyName, $data, null, $this->localeName);
            }
        };
    }
}
