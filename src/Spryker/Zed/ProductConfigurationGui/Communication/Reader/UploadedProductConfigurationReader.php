<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Reader;

use Generated\Shared\Transfer\ProductConfigurationSetupTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Expander\ProductConfigurationExpanderInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\ConstraintViolationInterface;

class UploadedProductConfigurationReader implements UploadedProductConfigurationReaderInterface
{
    public function __construct(protected ProductConfigurationExpanderInterface $productConfigurationExpander)
    {
    }

    public function findUploadedProductConfiguration(
        FormInterface $configurationFileForm,
        ProductConfigurationSetupTransfer $productConfigurationSetupTransfer
    ): ?ProductConfigurationTransfer {
        $uploadedFile = $configurationFileForm->getData();

        if (!$uploadedFile instanceof UploadedFile || !$uploadedFile->isValid() || $this->isRejectedByFileConstraint($configurationFileForm)) {
            return null;
        }

        return $this->productConfigurationExpander->expandWithConfiguratorKey(
            (new ProductConfigurationTransfer())
                ->setFkProduct($productConfigurationSetupTransfer->getIdProductConcrete())
                ->setSku($productConfigurationSetupTransfer->getSku())
                ->setDefaultConfiguration($uploadedFile->getContent()),
        );
    }

    protected function isRejectedByFileConstraint(FormInterface $configurationFileForm): bool
    {
        foreach ($configurationFileForm->getErrors() as $formError) {
            if ($formError instanceof FormError && $this->isFileConstraintViolation($formError->getCause())) {
                return true;
            }
        }

        return false;
    }

    protected function isFileConstraintViolation(mixed $cause): bool
    {
        return $cause instanceof ConstraintViolationInterface && $cause->getConstraint() instanceof File;
    }
}
