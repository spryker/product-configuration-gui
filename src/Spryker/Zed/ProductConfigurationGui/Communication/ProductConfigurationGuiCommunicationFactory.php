<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication;

use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use Spryker\Zed\Messenger\Business\MessengerFacadeInterface;
use Spryker\Zed\Product\Business\ProductFacadeInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfigurationFacadeInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Builder\ConfiguratorSetupViewDataBuilder;
use Spryker\Zed\ProductConfigurationGui\Communication\Builder\ConfiguratorSetupViewDataBuilderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConcreteEditFormExpander;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConcreteEditFormExpanderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConcreteFormDataExpander;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConcreteFormDataExpanderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConcreteFormEditTabsExpander;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConcreteFormEditTabsExpanderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConfigurationExpander;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConfigurationExpanderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConfigurationTableDataExpander;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConfigurationTableDataExpanderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Form\Constraint\ProductConfigurationFileConstraintProvider;
use Spryker\Zed\ProductConfigurationGui\Communication\Form\Constraint\ProductConfigurationFileConstraintProviderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Formatter\ProductConfigurationErrorMessageFormatter;
use Spryker\Zed\ProductConfigurationGui\Communication\Formatter\ProductConfigurationErrorMessageFormatterInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Mapper\ProductConfigurationFileMapper;
use Spryker\Zed\ProductConfigurationGui\Communication\Mapper\ProductConfigurationFileMapperInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\ProductConfigurationFileReader;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\ProductConfigurationFileReaderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\ProductConfigurationReader;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\ProductConfigurationReaderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\ProductConfigurationSetupReader;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\ProductConfigurationSetupReaderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\ProductConfigurationTemplateReader;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\ProductConfigurationTemplateReaderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\UploadedProductConfigurationReader;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\UploadedProductConfigurationReaderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ConfigurationFileFormatResolver;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ConfigurationFileFormatResolverInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ProductConfigurationSummaryResolver;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ProductConfigurationSummaryResolverInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Validator\ProductConfigurationFileValidator;
use Spryker\Zed\ProductConfigurationGui\Communication\Validator\ProductConfigurationFileValidatorInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Writer\ProductConfigurationFileWriter;
use Spryker\Zed\ProductConfigurationGui\Communication\Writer\ProductConfigurationFileWriterInterface;
use Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiDependencyProvider;
use Spryker\Zed\Translator\Business\TranslatorFacadeInterface;

/**
 * @method \Spryker\Zed\ProductConfigurationGui\Persistence\ProductConfigurationGuiRepositoryInterface getRepository()
 * @method \Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiConfig getConfig()
 */
class ProductConfigurationGuiCommunicationFactory extends AbstractCommunicationFactory
{
    public function createProductConfigurationTableDataExpander(): ProductConfigurationTableDataExpanderInterface
    {
        return new ProductConfigurationTableDataExpander($this->getRepository());
    }

    public function createProductConcreteFormEditTabsExpander(): ProductConcreteFormEditTabsExpanderInterface
    {
        return new ProductConcreteFormEditTabsExpander();
    }

    public function createProductConcreteFormDataExpander(): ProductConcreteFormDataExpanderInterface
    {
        return new ProductConcreteFormDataExpander(
            $this->createProductConfigurationSetupReader(),
        );
    }

    public function createProductConcreteEditFormExpander(): ProductConcreteEditFormExpanderInterface
    {
        return new ProductConcreteEditFormExpander(
            $this->createProductConfigurationFileConstraintProvider(),
            $this->createConfigurationFileFormatResolver(),
            $this->createConfiguratorSetupViewDataBuilder(),
            $this->createUploadedProductConfigurationReader(),
            $this->createProductConfigurationSummaryResolver(),
        );
    }

    public function createProductConfigurationSetupReader(): ProductConfigurationSetupReaderInterface
    {
        return new ProductConfigurationSetupReader(
            $this->createProductConfigurationReader(),
            $this->createProductConfigurationTemplateReader(),
        );
    }

    public function createProductConfigurationReader(): ProductConfigurationReaderInterface
    {
        return new ProductConfigurationReader(
            $this->getProductConfigurationFacade(),
        );
    }

    public function createUploadedProductConfigurationReader(): UploadedProductConfigurationReaderInterface
    {
        return new UploadedProductConfigurationReader(
            $this->createProductConfigurationExpander(),
        );
    }

    public function createProductConfigurationTemplateReader(): ProductConfigurationTemplateReaderInterface
    {
        return new ProductConfigurationTemplateReader(
            $this->getProductConfigurationFacade(),
        );
    }

    public function createProductConfigurationExpander(): ProductConfigurationExpanderInterface
    {
        return new ProductConfigurationExpander(
            $this->getProductConfigurationFacade(),
        );
    }

    public function createProductConfigurationSummaryResolver(): ProductConfigurationSummaryResolverInterface
    {
        return new ProductConfigurationSummaryResolver(
            $this->getProductConfigurationSummaryRenderStrategyPlugins(),
        );
    }

    public function createProductConfigurationFileValidator(): ProductConfigurationFileValidatorInterface
    {
        return new ProductConfigurationFileValidator(
            $this->createProductConfigurationExpander(),
            $this->getProductConfigurationFacade(),
            $this->createConfigurationFileFormatResolver(),
        );
    }

    public function createProductConfigurationFileReader(): ProductConfigurationFileReaderInterface
    {
        return new ProductConfigurationFileReader(
            $this->createProductConfigurationReader(),
            $this->createProductConfigurationTemplateReader(),
            $this->createConfigurationFileFormatResolver(),
        );
    }

    public function createProductConfigurationFileConstraintProvider(): ProductConfigurationFileConstraintProviderInterface
    {
        return new ProductConfigurationFileConstraintProvider(
            $this->getConfig(),
            $this->createProductConfigurationFileValidator(),
            $this->createProductConfigurationErrorMessageFormatter(),
        );
    }

    public function createConfigurationFileFormatResolver(): ConfigurationFileFormatResolverInterface
    {
        return new ConfigurationFileFormatResolver(
            $this->getConfig(),
        );
    }

    public function createConfiguratorSetupViewDataBuilder(): ConfiguratorSetupViewDataBuilderInterface
    {
        return new ConfiguratorSetupViewDataBuilder(
            $this->getConfig(),
            $this->createConfigurationFileFormatResolver(),
        );
    }

    public function createProductConfigurationErrorMessageFormatter(): ProductConfigurationErrorMessageFormatterInterface
    {
        return new ProductConfigurationErrorMessageFormatter(
            $this->getTranslatorFacade(),
        );
    }

    public function createProductConfigurationFileMapper(): ProductConfigurationFileMapperInterface
    {
        return new ProductConfigurationFileMapper();
    }

    public function createProductConfigurationFileWriter(): ProductConfigurationFileWriterInterface
    {
        return new ProductConfigurationFileWriter(
            $this->getProductConfigurationFacade(),
            $this->createProductConfigurationReader(),
            $this->createProductConfigurationExpander(),
            $this->createProductConfigurationSummaryResolver(),
            $this->getMessengerFacade(),
            $this->getTranslatorFacade(),
            $this->createProductConfigurationErrorMessageFormatter(),
        );
    }

    public function getProductConfigurationFacade(): ProductConfigurationFacadeInterface
    {
        return $this->getProvidedDependency(ProductConfigurationGuiDependencyProvider::FACADE_PRODUCT_CONFIGURATION);
    }

    public function getProductFacade(): ProductFacadeInterface
    {
        return $this->getProvidedDependency(ProductConfigurationGuiDependencyProvider::FACADE_PRODUCT);
    }

    public function getMessengerFacade(): MessengerFacadeInterface
    {
        return $this->getProvidedDependency(ProductConfigurationGuiDependencyProvider::FACADE_MESSENGER);
    }

    public function getTranslatorFacade(): TranslatorFacadeInterface
    {
        return $this->getProvidedDependency(ProductConfigurationGuiDependencyProvider::FACADE_TRANSLATOR);
    }

    /**
     * @return list<\Spryker\Zed\ProductConfigurationGui\Dependency\Plugin\ProductConfigurationSummaryRenderStrategyPluginInterface>
     */
    public function getProductConfigurationSummaryRenderStrategyPlugins(): array
    {
        return $this->getProvidedDependency(ProductConfigurationGuiDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_SUMMARY_RENDER_STRATEGY);
    }
}
