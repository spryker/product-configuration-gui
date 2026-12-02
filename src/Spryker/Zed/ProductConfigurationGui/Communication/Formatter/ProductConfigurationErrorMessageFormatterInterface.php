<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Formatter;

use Generated\Shared\Transfer\ErrorTransfer;

interface ProductConfigurationErrorMessageFormatterInterface
{
    public function formatErrorMessage(ErrorTransfer $errorTransfer): string;
}
