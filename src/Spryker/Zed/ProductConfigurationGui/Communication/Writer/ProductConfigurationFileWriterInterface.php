<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Writer;

use Generated\Shared\Transfer\ProductConcreteTransfer;

interface ProductConfigurationFileWriterInterface
{
    public function writeProductConfigurationFile(ProductConcreteTransfer $productConcreteTransfer): ProductConcreteTransfer;
}
