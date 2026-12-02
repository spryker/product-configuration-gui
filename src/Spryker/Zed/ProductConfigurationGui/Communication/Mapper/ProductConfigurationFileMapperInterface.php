<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Mapper;

use Generated\Shared\Transfer\ProductConcreteTransfer;

interface ProductConfigurationFileMapperInterface
{
    /**
     * @param array<string, mixed> $formData
     */
    public function mapFormDataToProductConcreteTransfer(array $formData, ProductConcreteTransfer $productConcreteTransfer): ProductConcreteTransfer;
}
