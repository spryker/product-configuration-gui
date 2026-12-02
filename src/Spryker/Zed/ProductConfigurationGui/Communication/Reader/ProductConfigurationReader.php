<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Reader;

use Generated\Shared\Transfer\PaginationTransfer;
use Generated\Shared\Transfer\ProductConfigurationConditionsTransfer;
use Generated\Shared\Transfer\ProductConfigurationCriteriaTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Generated\Shared\Transfer\SortTransfer;
use Spryker\Zed\ProductConfiguration\Business\ProductConfigurationFacadeInterface;

class ProductConfigurationReader implements ProductConfigurationReaderInterface
{
    protected const int LIMIT_FIRST_RECORD = 1;

    protected const int OFFSET_FIRST_RECORD = 0;

    public function __construct(protected ProductConfigurationFacadeInterface $productConfigurationFacade)
    {
    }

    public function findProductConfigurationBySku(string $sku): ?ProductConfigurationTransfer
    {
        $productConfigurationCollectionTransfer = $this->productConfigurationFacade->getProductConfigurationCollection(
            (new ProductConfigurationCriteriaTransfer())
                ->setProductConfigurationConditions((new ProductConfigurationConditionsTransfer())->addSku($sku))
                ->addSort((new SortTransfer())->setField(ProductConfigurationTransfer::ID_PRODUCT_CONFIGURATION)->setIsAscending(true))
                ->setPagination((new PaginationTransfer())->setLimit(static::LIMIT_FIRST_RECORD)->setOffset(static::OFFSET_FIRST_RECORD)),
        );

        if ($productConfigurationCollectionTransfer->getProductConfigurations()->count() === 0) {
            return null;
        }

        return $productConfigurationCollectionTransfer->getProductConfigurations()->offsetGet(0);
    }
}
