<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Plugin\Product;

use Generated\Shared\Transfer\ProductConcreteTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\Product\Dependency\Plugin\ProductConcretePluginUpdateInterface;

/**
 * @method \Spryker\Zed\ProductConfigurationGui\Communication\ProductConfigurationGuiCommunicationFactory getFactory()
 * @method \Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiConfig getConfig()
 */
class ProductConfigurationProductConcretePostUpdatePlugin extends AbstractPlugin implements ProductConcretePluginUpdateInterface
{
    /**
     * {@inheritDoc}
     * - Does nothing when `ProductConcreteTransfer.productConfigurationFile` is not set.
     * - Determines the configurator key from the file content with `ProductConfigurationFacadeInterface::expandProductConfigurationCollectionWithConfiguratorKeys()`.
     * - Adds an error message and saves nothing when no configurator recognizes the file content.
     * - Saves the file content as the default configuration of the first product configuration of the product, or creates one, with the determined configurator key and `isComplete` set to `false`.
     * - Adds a success message with the file name and the summary description of the first applicable `ProductConfigurationSummaryRenderStrategyPluginInterface` plugin, or an error message per validation error.
     *
     * @api
     *
     * @return \Generated\Shared\Transfer\ProductConcreteTransfer
     */
    public function update(ProductConcreteTransfer $productConcreteTransfer)
    {
        return $this->getFactory()
            ->createProductConfigurationFileWriter()
            ->writeProductConfigurationFile($productConcreteTransfer);
    }
}
