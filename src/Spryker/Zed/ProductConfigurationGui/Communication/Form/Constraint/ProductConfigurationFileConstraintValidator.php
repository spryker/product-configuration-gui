<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Form\Constraint;

use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class ProductConfigurationFileConstraintValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ProductConfigurationFileConstraint) {
            throw new UnexpectedTypeException($constraint, ProductConfigurationFileConstraint::class);
        }

        if (!$value instanceof UploadedFile || !$value->isValid()) {
            return;
        }

        $productConfigurationSetupTransfer = $constraint->getProductConfigurationSetupTransfer();
        $errorCollectionTransfer = $constraint->getProductConfigurationFileValidator()->validate(
            (new ProductConfigurationTransfer())
                ->setFkProduct($productConfigurationSetupTransfer->getIdProductConcrete())
                ->setSku($productConfigurationSetupTransfer->getSku())
                ->setDefaultConfiguration($value->getContent()),
            $value->getClientOriginalName(),
        );

        foreach ($errorCollectionTransfer->getErrors() as $errorTransfer) {
            $this->context
                ->buildViolation($constraint->getProductConfigurationErrorMessageFormatter()->formatErrorMessage($errorTransfer))
                ->disableTranslation()
                ->addViolation();
        }
    }
}
