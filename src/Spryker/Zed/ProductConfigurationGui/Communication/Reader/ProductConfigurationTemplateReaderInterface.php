<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Reader;

interface ProductConfigurationTemplateReaderInterface
{
    /**
     * @return list<string>
     */
    public function getTemplateConfiguratorKeys(): array;

    public function findTemplateFilePath(string $configuratorKey): ?string;
}
