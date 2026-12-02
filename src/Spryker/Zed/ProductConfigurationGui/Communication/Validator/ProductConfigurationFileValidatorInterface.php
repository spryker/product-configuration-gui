<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Validator;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;

interface ProductConfigurationFileValidatorInterface
{
    public function validate(ProductConfigurationTransfer $productConfigurationTransfer, string $fileName): ErrorCollectionTransfer;
}
