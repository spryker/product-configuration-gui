<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement;

use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\ProductManagementExtension\Dependency\Plugin\ProductConcreteEditFormExpanderPluginInterface;
use Symfony\Component\Form\FormBuilderInterface;

/**
 * @method \Spryker\Zed\ProductConfigurationGui\Communication\ProductConfigurationGuiCommunicationFactory getFactory()
 * @method \Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiConfig getConfig()
 */
class ProductConfigurationProductConcreteEditFormExpanderPlugin extends AbstractPlugin implements ProductConcreteEditFormExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Expects `productConfigurationSetup` in the form data, see `ProductConfigurationProductConcreteFormEditDataProviderExpanderPlugin`.
     * - Adds the optional file field `product_configuration_file`.
     * - Validates the uploaded file on submit: size and format from the module configuration, then the content with the validator strategy plugin of the configurator that recognizes it.
     * - Adds a form error when no configurator recognizes the file content.
     * - Shows the uploaded file, or else the saved product configuration, with the summary template of the first applicable `ProductConfigurationSummaryRenderStrategyPluginInterface` plugin.
     *
     * @api
     *
     * @param array<string, mixed> $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $this->getFactory()
            ->createProductConcreteEditFormExpander()
            ->expandForm($builder, $options);
    }
}
