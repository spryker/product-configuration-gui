<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Form\Constraint;

use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Formatter\ProductConfigurationErrorMessageFormatterInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Validator\ProductConfigurationFileValidatorInterface;
use Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiConfig;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Sequentially;

class ProductConfigurationFileConstraintProvider implements ProductConfigurationFileConstraintProviderInterface
{
    public function __construct(
        protected ProductConfigurationGuiConfig $productConfigurationGuiConfig,
        protected ProductConfigurationFileValidatorInterface $productConfigurationFileValidator,
        protected ProductConfigurationErrorMessageFormatterInterface $productConfigurationErrorMessageFormatter
    ) {
    }

    /**
     * @return list<\Symfony\Component\Validator\Constraint>
     */
    public function getConstraints(ProductConfigurationSetupTransfer $productConfigurationSetupTransfer): array
    {
        return [
            new Sequentially(constraints: [
                $this->createFileConstraint(),
                new ProductConfigurationFileConstraint(
                    $productConfigurationSetupTransfer,
                    $this->productConfigurationFileValidator,
                    $this->productConfigurationErrorMessageFormatter,
                ),
            ]),
        ];
    }

    protected function createFileConstraint(): File
    {
        $mimeTypesByExtension = $this->productConfigurationGuiConfig->getConfigurationFileMimeTypesByExtension();

        if ($mimeTypesByExtension === []) {
            return new File(maxSize: $this->productConfigurationGuiConfig->getConfigurationFileMaxSize());
        }

        return new File(
            maxSize: $this->productConfigurationGuiConfig->getConfigurationFileMaxSize(),
            extensions: $mimeTypesByExtension,
        );
    }
}
