<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Expander;

use Generated\Shared\Transfer\TabItemTransfer;
use Generated\Shared\Transfer\TabsViewTransfer;

class ProductConcreteFormEditTabsExpander implements ProductConcreteFormEditTabsExpanderInterface
{
    protected const string TAB_NAME = 'configurator-setup';

    protected const string TAB_TITLE = 'Configurator Setup';

    protected const string TAB_TEMPLATE = '@ProductConfigurationGui/ConfiguratorSetup/_partials/configurator-setup-tab.twig';

    public function expandTabs(TabsViewTransfer $tabsViewTransfer): TabsViewTransfer
    {
        return $tabsViewTransfer->addTab(
            (new TabItemTransfer())
                ->setName(static::TAB_NAME)
                ->setTitle(static::TAB_TITLE)
                ->setTemplate(static::TAB_TEMPLATE),
        );
    }
}
