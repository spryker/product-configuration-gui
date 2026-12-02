<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Resolver;

use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\ProductConfigurationSummaryTemplateTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\ProductConfigurationGui\Dependency\Plugin\ProductConfigurationSummaryRenderStrategyPluginInterface;

class ProductConfigurationSummaryResolver implements ProductConfigurationSummaryResolverInterface
{
    /**
     * @param list<\Spryker\Zed\ProductConfigurationGui\Dependency\Plugin\ProductConfigurationSummaryRenderStrategyPluginInterface> $productConfigurationSummaryRenderStrategyPlugins
     */
    public function __construct(protected array $productConfigurationSummaryRenderStrategyPlugins)
    {
    }

    public function findSummaryTemplate(ProductConfigurationTransfer $productConfigurationTransfer): ?ProductConfigurationSummaryTemplateTransfer
    {
        return $this->findProductConfigurationSummaryRenderStrategyPlugin($productConfigurationTransfer)
            ?->getTemplate($productConfigurationTransfer);
    }

    public function findDescription(ProductConfigurationTransfer $productConfigurationTransfer): ?MessageTransfer
    {
        return $this->findProductConfigurationSummaryRenderStrategyPlugin($productConfigurationTransfer)
            ?->findDescription($productConfigurationTransfer);
    }

    protected function findProductConfigurationSummaryRenderStrategyPlugin(
        ProductConfigurationTransfer $productConfigurationTransfer
    ): ?ProductConfigurationSummaryRenderStrategyPluginInterface {
        foreach ($this->productConfigurationSummaryRenderStrategyPlugins as $productConfigurationSummaryRenderStrategyPlugin) {
            if ($productConfigurationSummaryRenderStrategyPlugin->isApplicable($productConfigurationTransfer)) {
                return $productConfigurationSummaryRenderStrategyPlugin;
            }
        }

        return null;
    }
}
