<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\ProductConfigurationGui\Communication\Controller;

use Generated\Shared\Transfer\ProductConcreteTransfer;
use Generated\Shared\Transfer\ProductConfigurationFileTransfer;
use Spryker\Zed\Kernel\Communication\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

/**
 * @method \Spryker\Zed\ProductConfigurationGui\Communication\ProductConfigurationGuiCommunicationFactory getFactory()
 * @method \Spryker\Zed\ProductConfigurationGui\Persistence\ProductConfigurationGuiRepositoryInterface getRepository()
 */
class ConfiguratorSetupController extends AbstractController
{
    public const string PARAM_ID_PRODUCT_CONCRETE = 'id-product-concrete';

    public const string PARAM_CONFIGURATOR_KEY = 'configurator-key';

    /**
     * @uses \Spryker\Zed\ProductManagement\Communication\Controller\IndexController::indexAction()
     */
    protected const string URL_PRODUCT_LIST = '/product-management';

    /**
     * @uses \Spryker\Zed\ProductManagement\Communication\Controller\EditController::variantAction()
     */
    protected const string URL_PRODUCT_CONCRETE_EDIT = '/product-management/edit/variant';

    /**
     * @uses \Spryker\Zed\ProductManagement\Communication\Controller\EditController::PARAM_ID_PRODUCT
     */
    protected const string PARAM_ID_PRODUCT = 'id-product';

    /**
     * @uses \Spryker\Zed\ProductManagement\Communication\Controller\EditController::PARAM_ID_PRODUCT_ABSTRACT
     */
    protected const string PARAM_ID_PRODUCT_ABSTRACT = 'id-product-abstract';

    protected const string URL_WITH_QUERY = '%s?%s';

    protected const string MESSAGE_PRODUCT_NOT_FOUND = 'product_configuration_gui.configurator_setup.download.product_not_found';

    protected const string MESSAGE_FILE_NOT_AVAILABLE = 'product_configuration_gui.configurator_setup.download.not_available';

    protected const string HEADER_CONTENT_TYPE = 'Content-Type';

    protected const string HEADER_CONTENT_DISPOSITION = 'Content-Disposition';

    protected const string CACHE_CONTROL_DIRECTIVE_NO_CACHE = 'no-cache';

    public function downloadAction(Request $request): Response
    {
        $productConcreteTransfer = $this->findProductConcrete($request);

        if ($productConcreteTransfer === null) {
            return $this->createProductNotFoundResponse();
        }

        return $this->createDownloadResponse(
            $productConcreteTransfer,
            $this->getFactory()->createProductConfigurationFileReader()->findSavedProductConfigurationFile($productConcreteTransfer),
        );
    }

    public function downloadTemplateAction(Request $request): Response
    {
        $productConcreteTransfer = $this->findProductConcrete($request);

        if ($productConcreteTransfer === null) {
            return $this->createProductNotFoundResponse();
        }

        return $this->createDownloadResponse(
            $productConcreteTransfer,
            $this->getFactory()->createProductConfigurationFileReader()->findTemplateProductConfigurationFile(
                $productConcreteTransfer,
                $request->query->getString(static::PARAM_CONFIGURATOR_KEY),
            ),
        );
    }

    protected function findProductConcrete(Request $request): ?ProductConcreteTransfer
    {
        return $this->getFactory()
            ->getProductFacade()
            ->findProductConcreteById($this->castId($request->query->get(static::PARAM_ID_PRODUCT_CONCRETE)));
    }

    protected function createProductNotFoundResponse(): RedirectResponse
    {
        $this->addErrorMessage(static::MESSAGE_PRODUCT_NOT_FOUND);

        return $this->redirectResponse(static::URL_PRODUCT_LIST);
    }

    protected function createDownloadResponse(
        ProductConcreteTransfer $productConcreteTransfer,
        ?ProductConfigurationFileTransfer $productConfigurationFileTransfer
    ): Response {
        if ($productConfigurationFileTransfer === null) {
            $this->addErrorMessage(static::MESSAGE_FILE_NOT_AVAILABLE);

            return $this->createProductConcreteEditRedirectResponse(
                $productConcreteTransfer->getIdProductConcreteOrFail(),
                $productConcreteTransfer->getFkProductAbstractOrFail(),
            );
        }

        return $this->createFileResponse($productConfigurationFileTransfer);
    }

    protected function createFileResponse(ProductConfigurationFileTransfer $productConfigurationFileTransfer): Response
    {
        $response = $this->createFileContentResponse($productConfigurationFileTransfer);
        $response->headers->set(static::HEADER_CONTENT_TYPE, $productConfigurationFileTransfer->getContentTypeOrFail());
        $response->headers->set(
            static::HEADER_CONTENT_DISPOSITION,
            $response->headers->makeDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $productConfigurationFileTransfer->getFileNameOrFail()),
        );

        return $response;
    }

    protected function createFileContentResponse(ProductConfigurationFileTransfer $productConfigurationFileTransfer): Response
    {
        $filePath = $productConfigurationFileTransfer->getFilePath();

        if ($filePath === null) {
            return new Response($productConfigurationFileTransfer->getContentOrFail());
        }

        $binaryFileResponse = new BinaryFileResponse($filePath);
        $binaryFileResponse->setPrivate();
        $binaryFileResponse->headers->addCacheControlDirective(static::CACHE_CONTROL_DIRECTIVE_NO_CACHE);

        return $binaryFileResponse;
    }

    protected function createProductConcreteEditRedirectResponse(int $idProductConcrete, int $idProductAbstract): RedirectResponse
    {
        return $this->redirectResponse(sprintf(static::URL_WITH_QUERY, static::URL_PRODUCT_CONCRETE_EDIT, http_build_query([
            static::PARAM_ID_PRODUCT => $idProductConcrete,
            static::PARAM_ID_PRODUCT_ABSTRACT => $idProductAbstract,
        ])));
    }
}
