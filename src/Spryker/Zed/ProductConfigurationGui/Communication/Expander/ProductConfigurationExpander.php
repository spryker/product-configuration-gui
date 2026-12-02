<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Expander;

use Generated\Shared\Transfer\ProductConfigurationCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\ProductConfiguration\Business\ProductConfigurationFacadeInterface;

class ProductConfigurationExpander implements ProductConfigurationExpanderInterface
{
    public function __construct(protected ProductConfigurationFacadeInterface $productConfigurationFacade)
    {
    }

    public function expandWithConfiguratorKey(ProductConfigurationTransfer $productConfigurationTransfer): ProductConfigurationTransfer
    {
        return $this->productConfigurationFacade
            ->expandProductConfigurationCollectionWithConfiguratorKeys($this->createProductConfigurationCollection($productConfigurationTransfer))
            ->getProductConfigurations()
            ->offsetGet(0);
    }

    protected function createProductConfigurationCollection(
        ProductConfigurationTransfer $productConfigurationTransfer
    ): ProductConfigurationCollectionTransfer {
        return (new ProductConfigurationCollectionTransfer())->addProductConfiguration($productConfigurationTransfer);
    }
}
