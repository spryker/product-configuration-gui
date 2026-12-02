<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Reader;

use Generated\Shared\Transfer\ProductConfigurationTemplateConditionsTransfer;
use Generated\Shared\Transfer\ProductConfigurationTemplateCriteriaTransfer;
use Spryker\Zed\ProductConfiguration\Business\ProductConfigurationFacadeInterface;

class ProductConfigurationTemplateReader implements ProductConfigurationTemplateReaderInterface
{
    public function __construct(protected ProductConfigurationFacadeInterface $productConfigurationFacade)
    {
    }

    /**
     * @return list<string>
     */
    public function getTemplateConfiguratorKeys(): array
    {
        $configuratorKeys = [];
        $productConfigurationTemplateCollectionTransfer = $this->productConfigurationFacade->getProductConfigurationTemplateCollection(
            new ProductConfigurationTemplateCriteriaTransfer(),
        );

        foreach ($productConfigurationTemplateCollectionTransfer->getProductConfigurationTemplateFiles() as $productConfigurationTemplateFileTransfer) {
            $configuratorKeys[] = $productConfigurationTemplateFileTransfer->getConfiguratorKeyOrFail();
        }

        return $configuratorKeys;
    }

    public function findTemplateFilePath(string $configuratorKey): ?string
    {
        $productConfigurationTemplateCollectionTransfer = $this->productConfigurationFacade->getProductConfigurationTemplateCollection(
            (new ProductConfigurationTemplateCriteriaTransfer())->setProductConfigurationTemplateConditions(
                (new ProductConfigurationTemplateConditionsTransfer())->addConfiguratorKey($configuratorKey),
            ),
        );

        if ($productConfigurationTemplateCollectionTransfer->getProductConfigurationTemplateFiles()->count() === 0) {
            return null;
        }

        $templateFilePath = $productConfigurationTemplateCollectionTransfer->getProductConfigurationTemplateFiles()->offsetGet(0)->getFilePathOrFail();

        if (!is_file($templateFilePath) || !is_readable($templateFilePath)) {
            return null;
        }

        return $templateFilePath;
    }
}
