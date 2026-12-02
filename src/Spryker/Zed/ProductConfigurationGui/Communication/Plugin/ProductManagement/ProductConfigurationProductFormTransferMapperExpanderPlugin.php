<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement;

use Generated\Shared\Transfer\ProductConcreteTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\ProductManagementExtension\Dependency\Plugin\ProductFormTransferMapperExpanderPluginInterface;

/**
 * @method \Spryker\Zed\ProductConfigurationGui\Communication\ProductConfigurationGuiCommunicationFactory getFactory()
 * @method \Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiConfig getConfig()
 */
class ProductConfigurationProductFormTransferMapperExpanderPlugin extends AbstractPlugin implements ProductFormTransferMapperExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Maps the uploaded configuration file of the `product_configuration_file` field to `ProductConcreteTransfer.productConfigurationFile`.
     * - Returns the product concrete unchanged when the form has no uploaded file.
     *
     * @api
     *
     * @param array<string, mixed> $formData
     */
    public function map(ProductConcreteTransfer $productConcrete, array $formData): ProductConcreteTransfer
    {
        return $this->getFactory()
            ->createProductConfigurationFileMapper()
            ->mapFormDataToProductConcreteTransfer($formData, $productConcrete);
    }
}
