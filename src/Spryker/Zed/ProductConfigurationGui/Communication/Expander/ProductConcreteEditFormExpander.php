<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Expander;

use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Builder\ConfiguratorSetupViewDataBuilderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Form\Constraint\ProductConfigurationFileConstraintProviderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Form\Type\ProductConfigurationFileType;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\UploadedProductConfigurationReaderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ConfigurationFileFormatResolverInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ProductConfigurationSummaryResolverInterface;
use Symfony\Component\Form\FormBuilderInterface;

class ProductConcreteEditFormExpander implements ProductConcreteEditFormExpanderInterface
{
    protected const string OPTION_DATA = 'data';

    protected const string OPTION_CONSTRAINTS = 'constraints';

    protected const string OPTION_ATTR = 'attr';

    public function __construct(
        protected ProductConfigurationFileConstraintProviderInterface $productConfigurationFileConstraintProvider,
        protected ConfigurationFileFormatResolverInterface $configurationFileFormatResolver,
        protected ConfiguratorSetupViewDataBuilderInterface $configuratorSetupViewDataBuilder,
        protected UploadedProductConfigurationReaderInterface $uploadedProductConfigurationReader,
        protected ProductConfigurationSummaryResolverInterface $productConfigurationSummaryResolver
    ) {
    }

    /**
     * @param array<string, mixed> $options
     */
    public function expandForm(FormBuilderInterface $builder, array $options): FormBuilderInterface
    {
        $productConfigurationSetupTransfer = $options[static::OPTION_DATA][ProductConfigurationFileType::FORM_DATA_KEY_PRODUCT_CONFIGURATION_SETUP] ?? null;

        if (!$productConfigurationSetupTransfer instanceof ProductConfigurationSetupTransfer) {
            return $builder;
        }

        return $builder->add(ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE, ProductConfigurationFileType::class, [
            ProductConfigurationFileType::OPTION_PRODUCT_CONFIGURATION_SETUP => $productConfigurationSetupTransfer,
            ProductConfigurationFileType::OPTION_CONFIGURATOR_SETUP_VIEW_DATA => $this->configuratorSetupViewDataBuilder->buildViewData($productConfigurationSetupTransfer),
            ProductConfigurationFileType::OPTION_UPLOADED_PRODUCT_CONFIGURATION_READER => $this->uploadedProductConfigurationReader,
            ProductConfigurationFileType::OPTION_PRODUCT_CONFIGURATION_SUMMARY_RESOLVER => $this->productConfigurationSummaryResolver,
            static::OPTION_CONSTRAINTS => $this->productConfigurationFileConstraintProvider->getConstraints($productConfigurationSetupTransfer),
            static::OPTION_ATTR => $this->configurationFileFormatResolver->getFileInputAttributes(),
        ]);
    }
}
