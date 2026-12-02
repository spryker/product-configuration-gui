<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Form\Type;

use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\UploadedProductConfigurationReaderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ProductConfigurationSummaryResolverInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductConfigurationFileType extends AbstractType
{
    public const string FIELD_PRODUCT_CONFIGURATION_FILE = 'product_configuration_file';

    public const string FORM_DATA_KEY_PRODUCT_CONFIGURATION_SETUP = 'productConfigurationSetup';

    public const string OPTION_PRODUCT_CONFIGURATION_SETUP = 'product_configuration_setup';

    public const string OPTION_CONFIGURATOR_SETUP_VIEW_DATA = 'configurator_setup_view_data';

    public const string OPTION_UPLOADED_PRODUCT_CONFIGURATION_READER = 'uploaded_product_configuration_reader';

    public const string OPTION_PRODUCT_CONFIGURATION_SUMMARY_RESOLVER = 'product_configuration_summary_resolver';

    public const string VIEW_VAR_CONFIGURATOR_SETUP = 'configurator_setup';

    public const string VIEW_VAR_UPLOADED_PRODUCT_CONFIGURATION = 'uploaded_product_configuration';

    public const string VIEW_VAR_SHOWN_PRODUCT_CONFIGURATION = 'shown_product_configuration';

    public const string VIEW_VAR_SUMMARY_TEMPLATE = 'summary_template';

    protected const string OPTION_LABEL = 'label';

    protected const string OPTION_REQUIRED = 'required';

    protected const string LABEL = 'product_configuration_gui.configurator_setup.file.label';

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setRequired([
            static::OPTION_PRODUCT_CONFIGURATION_SETUP,
            static::OPTION_CONFIGURATOR_SETUP_VIEW_DATA,
            static::OPTION_UPLOADED_PRODUCT_CONFIGURATION_READER,
            static::OPTION_PRODUCT_CONFIGURATION_SUMMARY_RESOLVER,
        ]);
        $resolver->setAllowedTypes(static::OPTION_PRODUCT_CONFIGURATION_SETUP, ProductConfigurationSetupTransfer::class);
        $resolver->setAllowedTypes(static::OPTION_CONFIGURATOR_SETUP_VIEW_DATA, 'array');
        $resolver->setAllowedTypes(static::OPTION_UPLOADED_PRODUCT_CONFIGURATION_READER, UploadedProductConfigurationReaderInterface::class);
        $resolver->setAllowedTypes(static::OPTION_PRODUCT_CONFIGURATION_SUMMARY_RESOLVER, ProductConfigurationSummaryResolverInterface::class);

        $resolver->setDefaults([
            static::OPTION_LABEL => static::LABEL,
            static::OPTION_REQUIRED => false,
        ]);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $productConfigurationSetupTransfer = $options[static::OPTION_PRODUCT_CONFIGURATION_SETUP];
        $uploadedProductConfigurationTransfer = $options[static::OPTION_UPLOADED_PRODUCT_CONFIGURATION_READER]
            ->findUploadedProductConfiguration($form, $productConfigurationSetupTransfer);
        $shownProductConfigurationTransfer = $uploadedProductConfigurationTransfer ?? $productConfigurationSetupTransfer->getProductConfiguration();

        $view->vars[static::VIEW_VAR_CONFIGURATOR_SETUP] = $options[static::OPTION_CONFIGURATOR_SETUP_VIEW_DATA];
        $view->vars[static::VIEW_VAR_UPLOADED_PRODUCT_CONFIGURATION] = $uploadedProductConfigurationTransfer;
        $view->vars[static::VIEW_VAR_SHOWN_PRODUCT_CONFIGURATION] = $shownProductConfigurationTransfer;
        $view->vars[static::VIEW_VAR_SUMMARY_TEMPLATE] = $shownProductConfigurationTransfer !== null
            ? $options[static::OPTION_PRODUCT_CONFIGURATION_SUMMARY_RESOLVER]->findSummaryTemplate($shownProductConfigurationTransfer)
            : null;
    }

    public function getParent(): string
    {
        return FileType::class;
    }
}
