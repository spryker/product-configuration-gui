<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\TabItemTransfer;
use Generated\Shared\Transfer\TabsViewTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Plugin\ProductManagement\ProductConfigurationProductConcreteFormEditTabsExpanderPlugin;
use SprykerTest\Zed\ProductConfigurationGui\ProductConfigurationGuiCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductConfigurationGui
 * @group Communication
 * @group Plugin
 * @group ProductManagement
 * @group ProductConfigurationProductConcreteFormEditTabsExpanderPluginTest
 * Add your own group annotations below this line
 */
class ProductConfigurationProductConcreteFormEditTabsExpanderPluginTest extends Unit
{
    protected const string TAB_NAME_EXISTING = 'price_and_stock';

    protected const string TAB_NAME_CONFIGURATOR_SETUP = 'configurator-setup';

    protected const string TAB_TEMPLATE_CONFIGURATOR_SETUP = '@ProductConfigurationGui/ConfiguratorSetup/_partials/configurator-setup-tab.twig';

    protected ProductConfigurationGuiCommunicationTester $tester;

    public function testAddsTheConfiguratorSetupTabAfterTheExistingTabs(): void
    {
        // Arrange
        $tabsViewTransfer = (new TabsViewTransfer())->addTab((new TabItemTransfer())->setName(static::TAB_NAME_EXISTING));
        $plugin = new ProductConfigurationProductConcreteFormEditTabsExpanderPlugin();
        $plugin->setFactory($this->tester->getFactory());

        // Act
        $tabsViewTransfer = $plugin->expand($tabsViewTransfer);

        // Assert
        $this->assertCount(2, $tabsViewTransfer->getTabs());
        $this->assertSame(static::TAB_NAME_CONFIGURATOR_SETUP, $tabsViewTransfer->getTabs()->offsetGet(1)->getName());
        $this->assertSame(static::TAB_TEMPLATE_CONFIGURATOR_SETUP, $tabsViewTransfer->getTabs()->offsetGet(1)->getTemplate());
    }
}
