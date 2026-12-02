<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Expander;

use Generated\Shared\Transfer\ProductConcreteTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Form\Type\ProductConfigurationFileType;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\ProductConfigurationSetupReaderInterface;

class ProductConcreteFormDataExpander implements ProductConcreteFormDataExpanderInterface
{
    public function __construct(protected ProductConfigurationSetupReaderInterface $productConfigurationSetupReader)
    {
    }

    /**
     * @param array<string, mixed> $formData
     *
     * @return array<string, mixed>
     */
    public function expandFormData(ProductConcreteTransfer $productConcreteTransfer, array $formData): array
    {
        $formData[ProductConfigurationFileType::FORM_DATA_KEY_PRODUCT_CONFIGURATION_SETUP] = $this->productConfigurationSetupReader
            ->getProductConfigurationSetup($productConcreteTransfer);

        return $formData;
    }
}
