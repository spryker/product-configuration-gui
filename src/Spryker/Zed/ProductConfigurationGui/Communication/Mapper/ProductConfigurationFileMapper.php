<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Mapper;

use Generated\Shared\Transfer\ProductConcreteTransfer;
use Generated\Shared\Transfer\ProductConfigurationFileTransfer;
use Spryker\Zed\ProductConfigurationGui\Communication\Form\Type\ProductConfigurationFileType;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ProductConfigurationFileMapper implements ProductConfigurationFileMapperInterface
{
    /**
     * @param array<string, mixed> $formData
     */
    public function mapFormDataToProductConcreteTransfer(array $formData, ProductConcreteTransfer $productConcreteTransfer): ProductConcreteTransfer
    {
        $uploadedFile = $formData[ProductConfigurationFileType::FIELD_PRODUCT_CONFIGURATION_FILE] ?? null;

        if (!$uploadedFile instanceof UploadedFile || !$uploadedFile->isValid()) {
            return $productConcreteTransfer;
        }

        return $productConcreteTransfer->setProductConfigurationFile(
            (new ProductConfigurationFileTransfer())
                ->setFileName($uploadedFile->getClientOriginalName())
                ->setContent($uploadedFile->getContent()),
        );
    }
}
