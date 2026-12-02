<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Reader;

use Generated\Shared\Transfer\ProductConcreteTransfer;
use Generated\Shared\Transfer\ProductConfigurationFileTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ConfigurationFileFormatResolverInterface;

class ProductConfigurationFileReader implements ProductConfigurationFileReaderInterface
{
    public function __construct(
        protected ProductConfigurationReaderInterface $productConfigurationReader,
        protected ProductConfigurationTemplateReaderInterface $productConfigurationTemplateReader,
        protected ConfigurationFileFormatResolverInterface $configurationFileFormatResolver
    ) {
    }

    public function findSavedProductConfigurationFile(ProductConcreteTransfer $productConcreteTransfer): ?ProductConfigurationFileTransfer
    {
        $productConfigurationTransfer = $this->productConfigurationReader->findProductConfigurationBySku($productConcreteTransfer->getSkuOrFail());

        if ($productConfigurationTransfer === null || (string)$productConfigurationTransfer->getDefaultConfiguration() === '') {
            return null;
        }

        return $this->createProductConfigurationFile($productConcreteTransfer, $productConfigurationTransfer->getConfiguratorKeyOrFail())
            ->setContent($productConfigurationTransfer->getDefaultConfigurationOrFail());
    }

    public function findTemplateProductConfigurationFile(
        ProductConcreteTransfer $productConcreteTransfer,
        string $configuratorKey
    ): ?ProductConfigurationFileTransfer {
        $templateFilePath = $this->productConfigurationTemplateReader->findTemplateFilePath($configuratorKey);

        if ($templateFilePath === null) {
            return null;
        }

        return $this->createProductConfigurationFile($productConcreteTransfer, $configuratorKey)
            ->setFilePath($templateFilePath);
    }

    protected function createProductConfigurationFile(
        ProductConcreteTransfer $productConcreteTransfer,
        string $configuratorKey
    ): ProductConfigurationFileTransfer {
        return (new ProductConfigurationFileTransfer())
            ->setFileName($this->configurationFileFormatResolver->getDownloadFileName($productConcreteTransfer->getSkuOrFail(), $configuratorKey))
            ->setContentType($this->configurationFileFormatResolver->getDownloadContentType($configuratorKey));
    }
}
