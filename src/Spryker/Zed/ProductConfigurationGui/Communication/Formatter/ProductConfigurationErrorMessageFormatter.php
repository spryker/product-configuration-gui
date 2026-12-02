<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Formatter;

use Generated\Shared\Transfer\ErrorTransfer;
use Spryker\Zed\Translator\Business\TranslatorFacadeInterface;

class ProductConfigurationErrorMessageFormatter implements ProductConfigurationErrorMessageFormatterInterface
{
    /**
     * @uses \Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface::validate()
     */
    protected const string PARAMETER_PATH = '%path%';

    protected const string FORMAT_PATH_AND_MESSAGE = '%s: %s';

    public function __construct(protected TranslatorFacadeInterface $translatorFacade)
    {
    }

    public function formatErrorMessage(ErrorTransfer $errorTransfer): string
    {
        $parameters = $errorTransfer->getParameters();
        $message = $this->translatorFacade->trans($errorTransfer->getMessageOrFail(), $parameters);
        $path = (string)($parameters[static::PARAMETER_PATH] ?? '');

        if ($path === '') {
            return $message;
        }

        return sprintf(static::FORMAT_PATH_AND_MESSAGE, $path, $message);
    }
}
