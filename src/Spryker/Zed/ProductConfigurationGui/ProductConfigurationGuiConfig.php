<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui;

use Spryker\Zed\Kernel\AbstractBundleConfig;

class ProductConfigurationGuiConfig extends AbstractBundleConfig
{
    protected const string CONFIGURATION_FILE_MAX_SIZE = '1M';

    protected const string TRANSLATION_KEY_INTRO = 'product_configuration_gui.configurator_setup.intro';

    /**
     * @var list<string>
     */
    protected const array TRANSLATION_KEYS_STEPS = [
        'product_configuration_gui.configurator_setup.step.download',
        'product_configuration_gui.configurator_setup.step.edit',
        'product_configuration_gui.configurator_setup.step.upload',
    ];

    protected const string TRANSLATION_KEY_NOTE = 'product_configuration_gui.configurator_setup.note';

    /**
     * Specification:
     * - Returns the maximum size of an uploaded configuration file, in the format of the Symfony `File` constraint (for example `1M`).
     *
     * @api
     */
    public function getConfigurationFileMaxSize(): string
    {
        return static::CONFIGURATION_FILE_MAX_SIZE;
    }

    /**
     * Specification:
     * - Returns the allowed file extensions of a configuration file and the MIME types allowed for each.
     * - The uploaded file must have one of the extensions and one of its MIME types.
     * - The file input offers only the extensions, the MIME types are checked on the server.
     * - A downloaded configuration file is sent with the first MIME type of the extension of its configurator, see `getConfigurationFileExtensionsByConfiguratorKey()`.
     * - Returns an empty array to accept any file.
     *
     * @api
     *
     * @return array<string, list<string>>
     */
    public function getConfigurationFileMimeTypesByExtension(): array
    {
        return [];
    }

    /**
     * Specification:
     * - Returns the file extension of the configuration files of each configurator, indexed by configurator key.
     * - A downloaded saved configuration or template is named `<sku>.<extension>` after the extension of its configurator.
     * - It is sent with the first MIME type `getConfigurationFileMimeTypesByExtension()` allows for that extension, `application/octet-stream` when there is none.
     * - A configuration file of a configurator without an extension is downloaded without extension as `application/octet-stream`.
     *
     * @api
     *
     * @return array<string, string>
     */
    public function getConfigurationFileExtensionsByConfiguratorKey(): array
    {
        return [];
    }

    /**
     * Specification:
     * - Returns the translation key of the text above the setup steps of the Configurator Setup tab.
     * - The text receives the supported file formats as `%formats%`, for example `JSON`.
     *
     * @api
     */
    public function getConfiguratorSetupIntroTranslationKey(): string
    {
        return static::TRANSLATION_KEY_INTRO;
    }

    /**
     * Specification:
     * - Returns the translation keys of the texts of the three setup steps of the Configurator Setup tab, in this order: get a file, edit it, upload and save it.
     * - The tab shows the first three keys. A step without a key shows the default text of the module.
     * - Each text receives the supported file formats as `%formats%`, for example `JSON`.
     *
     * @api
     *
     * @return list<string>
     */
    public function getConfiguratorSetupStepTranslationKeys(): array
    {
        return static::TRANSLATION_KEYS_STEPS;
    }

    /**
     * Specification:
     * - Returns the translation key of the note in the upload step (step 3) of the Configurator Setup tab.
     * - The text receives the supported file formats as `%formats%`, for example `JSON`.
     *
     * @api
     */
    public function getConfiguratorSetupNoteTranslationKey(): string
    {
        return static::TRANSLATION_KEY_NOTE;
    }
}
