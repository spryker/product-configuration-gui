<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Resolver;

use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\ProductConfigurationSummaryTemplateTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;

interface ProductConfigurationSummaryResolverInterface
{
    public function findSummaryTemplate(ProductConfigurationTransfer $productConfigurationTransfer): ?ProductConfigurationSummaryTemplateTransfer;

    public function findDescription(ProductConfigurationTransfer $productConfigurationTransfer): ?MessageTransfer;
}
