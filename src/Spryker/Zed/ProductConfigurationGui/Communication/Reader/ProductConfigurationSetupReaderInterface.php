<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Reader;

use Generated\Shared\Transfer\ProductConcreteTransfer;
use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;

interface ProductConfigurationSetupReaderInterface
{
    public function getProductConfigurationSetup(ProductConcreteTransfer $productConcreteTransfer): ProductConfigurationSetupTransfer;
}
