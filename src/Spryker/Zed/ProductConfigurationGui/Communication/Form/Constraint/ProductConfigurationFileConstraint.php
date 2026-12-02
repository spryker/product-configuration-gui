<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Form\Constraint;

use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Formatter\ProductConfigurationErrorMessageFormatterInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Validator\ProductConfigurationFileValidatorInterface;
use Symfony\Component\Validator\Constraint;

class ProductConfigurationFileConstraint extends Constraint
{
    /**
     * @param array<string>|null $groups
     */
    public function __construct(
        protected ProductConfigurationSetupTransfer $productConfigurationSetupTransfer,
        protected ProductConfigurationFileValidatorInterface $productConfigurationFileValidator,
        protected ProductConfigurationErrorMessageFormatterInterface $productConfigurationErrorMessageFormatter,
        ?array $groups = null,
        mixed $payload = null
    ) {
        parent::__construct(null, $groups, $payload);
    }

    public function getProductConfigurationSetupTransfer(): ProductConfigurationSetupTransfer
    {
        return $this->productConfigurationSetupTransfer;
    }

    public function getProductConfigurationFileValidator(): ProductConfigurationFileValidatorInterface
    {
        return $this->productConfigurationFileValidator;
    }

    public function getProductConfigurationErrorMessageFormatter(): ProductConfigurationErrorMessageFormatterInterface
    {
        return $this->productConfigurationErrorMessageFormatter;
    }
}
