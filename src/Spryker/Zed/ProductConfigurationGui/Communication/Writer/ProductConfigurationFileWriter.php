<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Writer;

use ArrayObject;
use Generated\Shared\Transfer\ErrorTransfer;
use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\ProductConcreteTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationCollectionResponseTransfer;
use Generated\Shared\Transfer\ProductConfigurationFileTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\Messenger\Business\MessengerFacadeInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfigurationFacadeInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConfigurationExpanderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Formatter\ProductConfigurationErrorMessageFormatterInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Reader\ProductConfigurationReaderInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Resolver\ProductConfigurationSummaryResolverInterface;
use Spryker\Zed\ProductConfigurationGui\Communication\Validator\ProductConfigurationFileValidator;
use Spryker\Zed\Translator\Business\TranslatorFacadeInterface;

class ProductConfigurationFileWriter implements ProductConfigurationFileWriterInterface
{
    protected const string MESSAGE_SAVED_WITH_SUMMARY = 'product_configuration_gui.configurator_setup.upload.saved';

    protected const string MESSAGE_SAVED = 'product_configuration_gui.configurator_setup.upload.saved_without_summary';

    protected const string PARAMETER_FILE_NAME = '%file_name%';

    protected const string PARAMETER_SUMMARY = '%summary%';

    public function __construct(
        protected ProductConfigurationFacadeInterface $productConfigurationFacade,
        protected ProductConfigurationReaderInterface $productConfigurationReader,
        protected ProductConfigurationExpanderInterface $productConfigurationExpander,
        protected ProductConfigurationSummaryResolverInterface $productConfigurationSummaryResolver,
        protected MessengerFacadeInterface $messengerFacade,
        protected TranslatorFacadeInterface $translatorFacade,
        protected ProductConfigurationErrorMessageFormatterInterface $productConfigurationErrorMessageFormatter
    ) {
    }

    public function writeProductConfigurationFile(ProductConcreteTransfer $productConcreteTransfer): ProductConcreteTransfer
    {
        $productConfigurationFileTransfer = $productConcreteTransfer->getProductConfigurationFile();

        if ($productConfigurationFileTransfer === null) {
            return $productConcreteTransfer;
        }

        $productConfigurationTransfer = $this->productConfigurationExpander->expandWithConfiguratorKey(
            (new ProductConfigurationTransfer())
                ->setFkProduct($productConcreteTransfer->getIdProductConcreteOrFail())
                ->setSku($productConcreteTransfer->getSkuOrFail())
                ->setDefaultConfiguration($productConfigurationFileTransfer->getContentOrFail())
                ->setIsComplete(false),
        );

        if ($productConfigurationTransfer->getConfiguratorKey() === null) {
            $this->addErrorMessages(new ArrayObject([
                (new ErrorTransfer())->setMessage(ProductConfigurationFileValidator::ERROR_MESSAGE_CONFIGURATOR_NOT_FOUND),
            ]));

            return $productConcreteTransfer;
        }

        $productConfigurationCollectionResponseTransfer = $this->saveProductConfiguration($productConfigurationTransfer);

        if ($productConfigurationCollectionResponseTransfer->getErrors()->count() > 0) {
            $this->addErrorMessages($productConfigurationCollectionResponseTransfer->getErrors());

            return $productConcreteTransfer;
        }

        $this->addSuccessMessage(
            $productConfigurationFileTransfer,
            $productConfigurationCollectionResponseTransfer->getProductConfigurations()->offsetGet(0),
        );

        return $productConcreteTransfer;
    }

    protected function saveProductConfiguration(ProductConfigurationTransfer $productConfigurationTransfer): ProductConfigurationCollectionResponseTransfer
    {
        $productConfigurationCollectionRequestTransfer = (new ProductConfigurationCollectionRequestTransfer())
            ->setIsTransactional(true)
            ->setIsValidatorRequired(true);

        $persistedProductConfigurationTransfer = $this->productConfigurationReader->findProductConfigurationBySku($productConfigurationTransfer->getSkuOrFail());

        if ($persistedProductConfigurationTransfer === null) {
            return $this->productConfigurationFacade->createProductConfigurationCollection(
                $productConfigurationCollectionRequestTransfer->addProductConfiguration($productConfigurationTransfer),
            );
        }

        return $this->productConfigurationFacade->updateProductConfigurationCollection(
            $productConfigurationCollectionRequestTransfer->addProductConfiguration(
                $productConfigurationTransfer->setIdProductConfiguration($persistedProductConfigurationTransfer->getIdProductConfigurationOrFail()),
            ),
        );
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ErrorTransfer> $errorTransfers
     */
    protected function addErrorMessages(ArrayObject $errorTransfers): void
    {
        foreach ($errorTransfers as $errorTransfer) {
            $this->messengerFacade->addErrorMessage(
                (new MessageTransfer())->setValue($this->productConfigurationErrorMessageFormatter->formatErrorMessage($errorTransfer)),
            );
        }
    }

    protected function addSuccessMessage(
        ProductConfigurationFileTransfer $productConfigurationFileTransfer,
        ProductConfigurationTransfer $productConfigurationTransfer
    ): void {
        $descriptionMessageTransfer = $this->productConfigurationSummaryResolver->findDescription($productConfigurationTransfer);

        if ($descriptionMessageTransfer === null) {
            $this->messengerFacade->addSuccessMessage((new MessageTransfer())
                ->setValue(static::MESSAGE_SAVED)
                ->setParameters([static::PARAMETER_FILE_NAME => $productConfigurationFileTransfer->getFileNameOrFail()]));

            return;
        }

        $this->messengerFacade->addSuccessMessage((new MessageTransfer())
            ->setValue(static::MESSAGE_SAVED_WITH_SUMMARY)
            ->setParameters([
                static::PARAMETER_FILE_NAME => $productConfigurationFileTransfer->getFileNameOrFail(),
                static::PARAMETER_SUMMARY => $this->translatorFacade->trans(
                    $descriptionMessageTransfer->getValueOrFail(),
                    $descriptionMessageTransfer->getParameters(),
                ),
            ]));
    }
}
