<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Reader;

use Generated\Shared\Transfer\ProductConcreteTransfer;
use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;

class ProductConfigurationSetupReader implements ProductConfigurationSetupReaderInterface
{
    public function __construct(
        protected ProductConfigurationReaderInterface $productConfigurationReader,
        protected ProductConfigurationTemplateReaderInterface $productConfigurationTemplateReader
    ) {
    }

    public function getProductConfigurationSetup(ProductConcreteTransfer $productConcreteTransfer): ProductConfigurationSetupTransfer
    {
        $productConfigurationSetupTransfer = (new ProductConfigurationSetupTransfer())
            ->setIdProductConcrete($productConcreteTransfer->getIdProductConcreteOrFail())
            ->setSku($productConcreteTransfer->getSkuOrFail())
            ->setTemplateConfiguratorKeys($this->productConfigurationTemplateReader->getTemplateConfiguratorKeys());

        return $productConfigurationSetupTransfer->setProductConfiguration(
            $this->productConfigurationReader->findProductConfigurationBySku($productConcreteTransfer->getSkuOrFail()),
        );
    }
}
