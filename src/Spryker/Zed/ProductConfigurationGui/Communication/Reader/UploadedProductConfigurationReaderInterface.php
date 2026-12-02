<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Reader;

use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Symfony\Component\Form\FormInterface;

interface UploadedProductConfigurationReaderInterface
{
    public function findUploadedProductConfiguration(
        FormInterface $configurationFileForm,
        ProductConfigurationSetupTransfer $productConfigurationSetupTransfer
    ): ?ProductConfigurationTransfer;
}
