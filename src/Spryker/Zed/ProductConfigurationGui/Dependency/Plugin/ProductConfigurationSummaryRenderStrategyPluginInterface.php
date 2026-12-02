<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Dependency\Plugin;

use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\ProductConfigurationSummaryTemplateTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;

/**
 * Use this plugin to summarize a product configuration in the Configurator Setup tab of the concrete product edit page and in the message after saving it.
 */
interface ProductConfigurationSummaryRenderStrategyPluginInterface
{
    /**
     * Specification:
     * - Checks if this plugin is applicable for the product configuration.
     * - Hint: mostly the check should be done by `ProductConfigurationTransfer.configuratorKey`.
     *
     * @api
     */
    public function isApplicable(ProductConfigurationTransfer $productConfigurationTransfer): bool;

    /**
     * Specification:
     * - Returns the Twig template that renders the summary of `ProductConfigurationTransfer.defaultConfiguration`, and the data of the template.
     * - Works on a default configuration that was not validated and never fails: unreadable parts are left out.
     * - The template receives `ProductConfigurationSummaryTemplateTransfer.data` as `data` and the product configuration as `productConfiguration`.
     *
     * @api
     */
    public function getTemplate(ProductConfigurationTransfer $productConfigurationTransfer): ProductConfigurationSummaryTemplateTransfer;

    /**
     * Specification:
     * - Returns a one-line summary of `ProductConfigurationTransfer.defaultConfiguration` as a translation key with its parameters.
     * - The message after saving the configuration shows the summary next to the file name.
     * - Returns `null` when the default configuration has nothing to summarize.
     * - Works on a default configuration that was not validated and never fails.
     *
     * @api
     */
    public function findDescription(ProductConfigurationTransfer $productConfigurationTransfer): ?MessageTransfer;
}
