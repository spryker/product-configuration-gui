<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Resolver;

interface ConfigurationFileFormatResolverInterface
{
    /**
     * @return array<string, string|int>
     */
    public function getFileInputAttributes(): array;

    public function getDownloadContentType(string $configuratorKey): string;

    public function getDownloadFileName(string $sku, string $configuratorKey): string;

    public function findFileExtension(string $configuratorKey): ?string;
}
