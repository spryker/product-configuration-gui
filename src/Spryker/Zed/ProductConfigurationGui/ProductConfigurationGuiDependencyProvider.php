<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui;

use Orm\Zed\Product\Persistence\SpyProductAbstractQuery;
use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;

/**
 * @method \Spryker\Zed\ProductConfigurationGui\ProductConfigurationGuiConfig getConfig()
 */
class ProductConfigurationGuiDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const PROPEL_QUERY_PRODUCT_ABSTRACT = 'PROPEL_QUERY_PRODUCT_ABSTRACT';

    public const string FACADE_PRODUCT_CONFIGURATION = 'FACADE_PRODUCT_CONFIGURATION';

    public const string FACADE_PRODUCT = 'FACADE_PRODUCT';

    public const string FACADE_MESSENGER = 'FACADE_MESSENGER';

    public const string FACADE_TRANSLATOR = 'FACADE_TRANSLATOR';

    public const string PLUGINS_PRODUCT_CONFIGURATION_SUMMARY_RENDER_STRATEGY = 'PLUGINS_PRODUCT_CONFIGURATION_SUMMARY_RENDER_STRATEGY';

    public function provideCommunicationLayerDependencies(Container $container): Container
    {
        $container = parent::provideCommunicationLayerDependencies($container);

        $container = $this->addProductConfigurationFacade($container);
        $container = $this->addProductFacade($container);
        $container = $this->addMessengerFacade($container);
        $container = $this->addTranslatorFacade($container);
        $container = $this->addProductConfigurationSummaryRenderStrategyPlugins($container);

        return $container;
    }

    /**
     * @return \Spryker\Zed\Kernel\Container
     */
    public function providePersistenceLayerDependencies(Container $container)
    {
        $container = $this->addProductAbstractPropelQuery($container);

        return $container;
    }

    protected function addProductAbstractPropelQuery(Container $container): Container
    {
        $container->set(static::PROPEL_QUERY_PRODUCT_ABSTRACT, $container->factory(function () {
            return SpyProductAbstractQuery::create();
        }));

        return $container;
    }

    protected function addProductConfigurationFacade(Container $container): Container
    {
        $container->set(static::FACADE_PRODUCT_CONFIGURATION, function (Container $container) {
            return $container->getLocator()->productConfiguration()->facade();
        });

        return $container;
    }

    protected function addProductFacade(Container $container): Container
    {
        $container->set(static::FACADE_PRODUCT, function (Container $container) {
            return $container->getLocator()->product()->facade();
        });

        return $container;
    }

    protected function addMessengerFacade(Container $container): Container
    {
        $container->set(static::FACADE_MESSENGER, function (Container $container) {
            return $container->getLocator()->messenger()->facade();
        });

        return $container;
    }

    protected function addTranslatorFacade(Container $container): Container
    {
        $container->set(static::FACADE_TRANSLATOR, function (Container $container) {
            return $container->getLocator()->translator()->facade();
        });

        return $container;
    }

    protected function addProductConfigurationSummaryRenderStrategyPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_PRODUCT_CONFIGURATION_SUMMARY_RENDER_STRATEGY, function () {
            return $this->getProductConfigurationSummaryRenderStrategyPlugins();
        });

        return $container;
    }

    /**
     * @return list<\Spryker\Zed\ProductConfigurationGui\Dependency\Plugin\ProductConfigurationSummaryRenderStrategyPluginInterface>
     */
    protected function getProductConfigurationSummaryRenderStrategyPlugins(): array
    {
        return [];
    }
}
