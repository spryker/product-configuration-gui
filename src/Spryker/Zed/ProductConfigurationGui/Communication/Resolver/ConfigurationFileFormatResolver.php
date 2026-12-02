<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Resolver;

use Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiConfig;

class ConfigurationFileFormatResolver implements ConfigurationFileFormatResolverInterface
{
    protected const string ATTRIBUTE_ACCEPT = 'accept';

    protected const string ATTRIBUTE_MAX_FILE_COUNT = 'max';

    protected const string ATTRIBUTE_MAX_FILE_SIZE = 'size';

    protected const string ATTRIBUTE_REPLACE_FILES = 'data-replace';

    protected const string ATTRIBUTE_VALUE_TRUE = 'true';

    protected const int MAX_FILE_COUNT = 1;

    protected const string ACCEPT_SEPARATOR = ',';

    protected const string EXTENSION_PREFIX = '.';

    protected const string CONTENT_TYPE_DEFAULT = 'application/octet-stream';

    protected const string FILE_NAME_WITH_EXTENSION = '%s.%s';

    protected const string FILE_NAME_FORBIDDEN_CHARACTERS_PATTERN = '/[^A-Za-z0-9._-]/';

    protected const string FILE_NAME_REPLACEMENT_CHARACTER = '_';

    public function __construct(protected ProductConfigurationGuiConfig $productConfigurationGuiConfig)
    {
    }

    /**
     * @return array<string, string|int>
     */
    public function getFileInputAttributes(): array
    {
        return array_merge([
            static::ATTRIBUTE_MAX_FILE_COUNT => static::MAX_FILE_COUNT,
            static::ATTRIBUTE_MAX_FILE_SIZE => $this->productConfigurationGuiConfig->getConfigurationFileMaxSize(),
            static::ATTRIBUTE_REPLACE_FILES => static::ATTRIBUTE_VALUE_TRUE,
        ], $this->getAcceptAttribute());
    }

    /**
     * @return array<string, string>
     */
    protected function getAcceptAttribute(): array
    {
        $mimeTypesByExtension = $this->productConfigurationGuiConfig->getConfigurationFileMimeTypesByExtension();

        if ($mimeTypesByExtension === []) {
            return [];
        }

        $acceptedExtensions = [];
        foreach (array_keys($mimeTypesByExtension) as $extension) {
            $acceptedExtensions[] = static::EXTENSION_PREFIX . $extension;
        }

        return [static::ATTRIBUTE_ACCEPT => implode(static::ACCEPT_SEPARATOR, $acceptedExtensions)];
    }

    public function getDownloadContentType(string $configuratorKey): string
    {
        $extension = $this->findFileExtension($configuratorKey);

        if ($extension === null) {
            return static::CONTENT_TYPE_DEFAULT;
        }

        return $this->productConfigurationGuiConfig->getConfigurationFileMimeTypesByExtension()[$extension][0] ?? static::CONTENT_TYPE_DEFAULT;
    }

    public function getDownloadFileName(string $sku, string $configuratorKey): string
    {
        $fileName = (string)preg_replace(static::FILE_NAME_FORBIDDEN_CHARACTERS_PATTERN, static::FILE_NAME_REPLACEMENT_CHARACTER, $sku);
        $extension = $this->findFileExtension($configuratorKey);

        if ($extension === null) {
            return $fileName;
        }

        return sprintf(static::FILE_NAME_WITH_EXTENSION, $fileName, $extension);
    }

    public function findFileExtension(string $configuratorKey): ?string
    {
        return $this->productConfigurationGuiConfig->getConfigurationFileExtensionsByConfiguratorKey()[$configuratorKey] ?? null;
    }
}
