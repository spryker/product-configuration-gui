<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement;

use Generated\Shared\Transfer\ProductConcreteTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\ProductManagementExtension\Dependency\Plugin\ProductConcreteFormEditDataProviderExpanderPluginInterface;

/**
 * @method \Spryker\Zed\ProductConfigurationGui\Communication\ProductConfigurationGuiCommunicationFactory getFactory()
 * @method \Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiConfig getConfig()
 */
class ProductConfigurationProductConcreteFormEditDataProviderExpanderPlugin extends AbstractPlugin implements ProductConcreteFormEditDataProviderExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Requires `ProductConcreteTransfer.idProductConcrete` and `ProductConcreteTransfer.sku`.
     * - Adds `productConfigurationSetup` to the form data: the keys of the configurators that provide a template, and the first product configuration of the product.
     *
     * @api
     *
     * @param array<string, mixed> $formData
     */
    public function expand(ProductConcreteTransfer $productConcrete, array &$formData): void
    {
        $formData = $this->getFactory()
            ->createProductConcreteFormDataExpander()
            ->expandFormData($productConcrete, $formData);
    }
}
