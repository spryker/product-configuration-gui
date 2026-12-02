<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Builder;

use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;

interface ConfiguratorSetupViewDataBuilderInterface
{
    /**
     * @return array<string, mixed>
     */
    public function buildViewData(ProductConfigurationSetupTransfer $productConfigurationSetupTransfer): array;
}
