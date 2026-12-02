<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Validator;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\ProductConfiguration\Business\ProductConfigurationFacadeInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConfigurationExpanderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ConfigurationFileFormatResolverInterface;

class ProductConfigurationFileValidator implements ProductConfigurationFileValidatorInterface
{
    public const string ERROR_MESSAGE_CONFIGURATOR_NOT_FOUND = 'product_configuration_gui.configurator_setup.file.configurator_not_found';

    public const string ERROR_MESSAGE_FILE_EXTENSION_NOT_MATCHING = 'product_configuration_gui.configurator_setup.file.extension_not_matching';

    protected const string PARAMETER_CONFIGURATOR_KEY = '%configurator_key%';

    protected const string PARAMETER_FILE_EXTENSION = '%extension%';

    public function __construct(
        protected ProductConfigurationExpanderInterface $productConfigurationExpander,
        protected ProductConfigurationFacadeInterface $productConfigurationFacade,
        protected ConfigurationFileFormatResolverInterface $configurationFileFormatResolver
    ) {
    }

    public function validate(ProductConfigurationTransfer $productConfigurationTransfer, string $fileName): ErrorCollectionTransfer
    {
        $productConfigurationTransfer = $this->productConfigurationExpander->expandWithConfiguratorKey($productConfigurationTransfer);
        $configuratorKey = $productConfigurationTransfer->getConfiguratorKey();

        if ($configuratorKey === null) {
            return $this->createErrorCollection(static::ERROR_MESSAGE_CONFIGURATOR_NOT_FOUND);
        }

        $fileExtension = $this->configurationFileFormatResolver->findFileExtension($configuratorKey);

        if ($fileExtension !== null && !$this->hasFileExtension($fileName, $fileExtension)) {
            return $this->createErrorCollection(static::ERROR_MESSAGE_FILE_EXTENSION_NOT_MATCHING, [
                static::PARAMETER_CONFIGURATOR_KEY => $configuratorKey,
                static::PARAMETER_FILE_EXTENSION => $fileExtension,
            ]);
        }

        $productConfigurationCollectionResponseTransfer = $this->productConfigurationFacade->validateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsValidatorRequired(true)
                ->addProductConfiguration($productConfigurationTransfer),
        );

        return (new ErrorCollectionTransfer())->setErrors($productConfigurationCollectionResponseTransfer->getErrors());
    }

    protected function hasFileExtension(string $fileName, string $fileExtension): bool
    {
        return strcasecmp(pathinfo($fileName, PATHINFO_EXTENSION), $fileExtension) === 0;
    }

    /**
     * @param array<string, string> $parameters
     */
    protected function createErrorCollection(string $message, array $parameters = []): ErrorCollectionTransfer
    {
        return (new ErrorCollectionTransfer())->addError(
            (new ErrorTransfer())->setMessage($message)->setParameters($parameters),
        );
    }
}
