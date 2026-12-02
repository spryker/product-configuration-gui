<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Reader;

use Generated\Shared\Transfer\ProductConfigurationTransfer;

interface ProductConfigurationReaderInterface
{
    public function findProductConfigurationBySku(string $sku): ?ProductConfigurationTransfer;
}
