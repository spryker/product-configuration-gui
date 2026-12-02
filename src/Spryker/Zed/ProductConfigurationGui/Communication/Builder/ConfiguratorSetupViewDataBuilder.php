<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Builder;

use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Controller\ConfiguratorSetupController;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ConfigurationFileFormatResolverInterface;
use Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiConfig;

class ConfiguratorSetupViewDataBuilder implements ConfiguratorSetupViewDataBuilderInterface
{
    public const string KEY_INTRO_TRANSLATION_KEY = 'intro_translation_key';

    public const string KEY_STEP_TRANSLATION_KEYS = 'step_translation_keys';

    public const string KEY_NOTE_TRANSLATION_KEY = 'note_translation_key';

    public const string KEY_DOWNLOAD_BUTTON_TRANSLATION_KEY = 'download_button_translation_key';

    public const string KEY_DOWNLOAD_BUTTON_TRANSLATION_PARAMETERS = 'download_button_translation_parameters';

    public const string KEY_DOWNLOAD_URL = 'download_url';

    public const string KEY_TEMPLATE_DOWNLOADS = 'template_downloads';

    public const string KEY_CONFIGURATOR_KEY = 'configurator_key';

    public const string KEY_URL = 'url';

    public const string KEY_MAX_FILE_SIZE = 'max_file_size';

    public const string KEY_SUPPORTED_FILE_FORMATS = 'supported_file_formats';

    public const string KEY_FILE_FORMAT_TRANSLATION_PARAMETERS = 'file_format_translation_parameters';

    /**
     * @uses \Spryker\Zed\ProductConfigurationGui\Communication\Controller\ConfiguratorSetupController::downloadAction()
     */
    protected const string URL_DOWNLOAD = '/product-configuration-gui/configurator-setup/download';

    /**
     * @uses \Spryker\Zed\ProductConfigurationGui\Communication\Controller\ConfiguratorSetupController::downloadTemplateAction()
     */
    protected const string URL_DOWNLOAD_TEMPLATE = '/product-configuration-gui/configurator-setup/download-template';

    protected const string URL_WITH_QUERY = '%s?%s';

    protected const string TRANSLATION_KEY_DOWNLOAD_BUTTON = 'product_configuration_gui.configurator_setup.download_button';

    protected const string TRANSLATION_KEY_DOWNLOAD_BUTTON_WITH_FORMAT = 'product_configuration_gui.configurator_setup.download_button_with_format';

    protected const string PARAMETER_FORMAT = '%format%';

    protected const string PARAMETER_FORMATS = '%formats%';

    protected const string FORMATS_SEPARATOR = ', ';

    public function __construct(
        protected ProductConfigurationGuiConfig $productConfigurationGuiConfig,
        protected ConfigurationFileFormatResolverInterface $configurationFileFormatResolver
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function buildViewData(ProductConfigurationSetupTransfer $productConfigurationSetupTransfer): array
    {
        $savedFileExtension = $this->findSavedFileExtension($productConfigurationSetupTransfer);
        $supportedFileFormats = $this->getSupportedFileFormats();

        return [
            static::KEY_INTRO_TRANSLATION_KEY => $this->productConfigurationGuiConfig->getConfiguratorSetupIntroTranslationKey(),
            static::KEY_STEP_TRANSLATION_KEYS => $this->productConfigurationGuiConfig->getConfiguratorSetupStepTranslationKeys(),
            static::KEY_NOTE_TRANSLATION_KEY => $this->productConfigurationGuiConfig->getConfiguratorSetupNoteTranslationKey(),
            static::KEY_DOWNLOAD_BUTTON_TRANSLATION_KEY => $savedFileExtension === null ? static::TRANSLATION_KEY_DOWNLOAD_BUTTON : static::TRANSLATION_KEY_DOWNLOAD_BUTTON_WITH_FORMAT,
            static::KEY_DOWNLOAD_BUTTON_TRANSLATION_PARAMETERS => $this->getDownloadButtonTranslationParameters($savedFileExtension),
            static::KEY_DOWNLOAD_URL => $this->findDownloadUrl($productConfigurationSetupTransfer),
            static::KEY_TEMPLATE_DOWNLOADS => $this->getTemplateDownloads($productConfigurationSetupTransfer),
            static::KEY_MAX_FILE_SIZE => $this->productConfigurationGuiConfig->getConfigurationFileMaxSize(),
            static::KEY_SUPPORTED_FILE_FORMATS => $supportedFileFormats,
            static::KEY_FILE_FORMAT_TRANSLATION_PARAMETERS => [static::PARAMETER_FORMATS => implode(static::FORMATS_SEPARATOR, $supportedFileFormats)],
        ];
    }

    /**
     * @return list<string>
     */
    protected function getSupportedFileFormats(): array
    {
        return array_map(
            static fn (int|string $extension): string => strtoupper((string)$extension),
            array_keys($this->productConfigurationGuiConfig->getConfigurationFileMimeTypesByExtension()),
        );
    }

    protected function findSavedFileExtension(ProductConfigurationSetupTransfer $productConfigurationSetupTransfer): ?string
    {
        $productConfigurationTransfer = $productConfigurationSetupTransfer->getProductConfiguration();

        if ($productConfigurationTransfer === null) {
            return null;
        }

        return $this->configurationFileFormatResolver->findFileExtension($productConfigurationTransfer->getConfiguratorKeyOrFail());
    }

    /**
     * @return array<string, string>
     */
    protected function getDownloadButtonTranslationParameters(?string $savedFileExtension): array
    {
        if ($savedFileExtension === null) {
            return [];
        }

        return [static::PARAMETER_FORMAT => strtoupper($savedFileExtension)];
    }

    protected function findDownloadUrl(ProductConfigurationSetupTransfer $productConfigurationSetupTransfer): ?string
    {
        $productConfigurationTransfer = $productConfigurationSetupTransfer->getProductConfiguration();

        if ($productConfigurationTransfer === null || (string)$productConfigurationTransfer->getDefaultConfiguration() === '') {
            return null;
        }

        return $this->buildUrl(static::URL_DOWNLOAD, [
            ConfiguratorSetupController::PARAM_ID_PRODUCT_CONCRETE => $productConfigurationSetupTransfer->getIdProductConcrete(),
        ]);
    }

    /**
     * @return list<array<string, string>>
     */
    protected function getTemplateDownloads(ProductConfigurationSetupTransfer $productConfigurationSetupTransfer): array
    {
        $templateDownloads = [];

        foreach ($productConfigurationSetupTransfer->getTemplateConfiguratorKeys() as $configuratorKey) {
            $templateDownloads[] = [
                static::KEY_CONFIGURATOR_KEY => $configuratorKey,
                static::KEY_URL => $this->buildUrl(static::URL_DOWNLOAD_TEMPLATE, [
                    ConfiguratorSetupController::PARAM_ID_PRODUCT_CONCRETE => $productConfigurationSetupTransfer->getIdProductConcrete(),
                    ConfiguratorSetupController::PARAM_CONFIGURATOR_KEY => $configuratorKey,
                ]),
            ];
        }

        return $templateDownloads;
    }

    /**
     * @param array<string, mixed> $queryParameters
     */
    protected function buildUrl(string $path, array $queryParameters): string
    {
        return sprintf(static::URL_WITH_QUERY, $path, http_build_query($queryParameters));
    }
}
