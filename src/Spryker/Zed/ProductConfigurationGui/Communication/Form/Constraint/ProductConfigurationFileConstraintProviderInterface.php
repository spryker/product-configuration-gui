<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Form\Constraint;

use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;

interface ProductConfigurationFileConstraintProviderInterface
{
    /**
     * @return list<\Symfony\Component\Validator\Constraint>
     */
    public function getConstraints(ProductConfigurationSetupTransfer $productConfigurationSetupTransfer): array;
}
