<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\ProductConfigurationGui\Communication\Controller;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConcreteTransfer;
use Spryker\Service\Container\Container;
use Spryker\Zed\ProductConfigurationGui\Communication\Controller\ConfiguratorSetupController;
use Spryker\Zed\ProductConfigurationGui\Communication\ProductConfigurationGuiCommunicationFactory;
use SprykerTest\Zed\ProductConfigurationGui\ProductConfigurationGuiCommunicationTester;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductConfigurationGui
 * @group Communication
 * @group Controller
 * @group ConfiguratorSetupControllerTest
 * Add your own group annotations below this line
 */
class ConfiguratorSetupControllerTest extends Unit
{
    protected const string SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS = 'configurator setup/download';

    protected const string CONTENT_DISPOSITION = 'attachment; filename=configurator_setup_download';

    protected const string XML_CONTENT_DISPOSITION = 'attachment; filename=configurator_setup_download.xml';

    protected const int ID_PRODUCT_CONCRETE_NOT_EXISTING = 2147483647;

    protected const string URL_PRODUCT_LIST = '/product-management';

    protected const string URL_PRODUCT_CONCRETE_EDIT = '/product-management/edit/variant?id-product=%d&id-product-abstract=%d';

    protected const string CACHE_CONTROL_PRIVATE_NO_CACHE = 'no-cache, private';

    protected const string EMPTY_DEFAULT_CONFIGURATION = '';

    protected ProductConfigurationGuiCommunicationTester $tester;

    public function testDownloadReturnsTheSavedConfigurationAsAnAttachmentNamedAfterTheSku(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfiguration(
            ProductConfigurationGuiCommunicationTester::VALID_CONTENT,
            [ProductConcreteTransfer::SKU => static::SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS],
        );

        // Act
        $response = $this->createController()->downloadAction($this->createRequest($productConcreteTransfer));

        // Assert
        $this->assertSame(ProductConfigurationGuiCommunicationTester::VALID_CONTENT, $response->getContent());
        $this->assertSame(ProductConfigurationGuiCommunicationTester::CONTENT_TYPE_DEFAULT, $response->headers->get('Content-Type'));
        $this->assertSame(static::CONTENT_DISPOSITION, $response->headers->get('Content-Disposition'));
    }

    public function testDownloadTemplateSendsTheTemplateInTheFileFormatOfItsConfigurator(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveConfigurationFileFormatPerConfigurator();
        $productConcreteTransfer = $this->tester->haveProduct([ProductConcreteTransfer::SKU => static::SKU_WITH_FORBIDDEN_FILE_NAME_CHARACTERS]);

        // Act
        $response = $this->createControllerWithTheFactoryOfTheTester()->downloadTemplateAction(
            $this->createRequest($productConcreteTransfer, ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY),
        );

        // Assert
        $this->assertSame(ProductConfigurationGuiCommunicationTester::CONTENT_TYPE_XML, $response->headers->get('Content-Type'));
        $this->assertSame(static::XML_CONTENT_DISPOSITION, $response->headers->get('Content-Disposition'));
    }

    public function testDownloadRedirectsToTheProductListForAnUnknownProduct(): void
    {
        // Arrange
        $request = Request::create('/', Request::METHOD_GET, [ConfiguratorSetupController::PARAM_ID_PRODUCT_CONCRETE => static::ID_PRODUCT_CONCRETE_NOT_EXISTING]);

        // Act
        $response = $this->createController()->downloadAction($request);

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertSame(static::URL_PRODUCT_LIST, $response->getTargetUrl());
    }

    public function testDownloadRedirectsToTheProductWhenNoConfigurationIsSaved(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProduct();

        // Act
        $response = $this->createController()->downloadAction($this->createRequest($productConcreteTransfer));

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertSame($this->getProductConcreteEditUrl($productConcreteTransfer), $response->getTargetUrl());
    }

    public function testDownloadTemplateStreamsTheTemplateFileOfTheRequestedConfigurator(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProduct();

        // Act
        $response = $this->createController()->downloadTemplateAction(
            $this->createRequest($productConcreteTransfer, ProductConfigurationGuiCommunicationTester::OTHER_CONFIGURATOR_KEY),
        );

        // Assert
        $this->assertInstanceOf(BinaryFileResponse::class, $response);
        $this->assertSame(ProductConfigurationGuiCommunicationTester::OTHER_TEMPLATE, $this->getSentContent($response));
    }

    public function testDownloadTemplateKeepsTheTemplateOutOfSharedCachesLikeTheSavedConfiguration(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProduct();

        // Act
        $response = $this->createController()->downloadTemplateAction(
            $this->createRequest($productConcreteTransfer, ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY),
        );

        // Assert
        $this->assertSame(static::CACHE_CONTROL_PRIVATE_NO_CACHE, $response->headers->get('Cache-Control'));
    }

    public function testDownloadTemplateRedirectsToTheProductForAConfiguratorWithoutTemplate(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProduct();

        // Act
        $response = $this->createController()->downloadTemplateAction(
            $this->createRequest($productConcreteTransfer, ProductConfigurationGuiCommunicationTester::UNKNOWN_CONFIGURATOR_KEY),
        );

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertSame($this->getProductConcreteEditUrl($productConcreteTransfer), $response->getTargetUrl());
    }

    public function testDownloadTemplateRedirectsToTheProductWhenTheTemplateFileIsNotReadable(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $this->tester->haveTemplatePluginWithoutReadableFile();
        $productConcreteTransfer = $this->tester->haveProduct();

        // Act
        $response = $this->createController()->downloadTemplateAction(
            $this->createRequest($productConcreteTransfer, ProductConfigurationGuiCommunicationTester::CONFIGURATOR_KEY),
        );

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertSame($this->getProductConcreteEditUrl($productConcreteTransfer), $response->getTargetUrl());
    }

    public function testDownloadRedirectsToTheProductWhenTheSavedConfigurationIsEmpty(): void
    {
        // Arrange
        $this->tester->haveConfiguratorPlugins();
        $productConcreteTransfer = $this->tester->haveProductWithProductConfiguration(static::EMPTY_DEFAULT_CONFIGURATION);

        // Act
        $response = $this->createController()->downloadAction($this->createRequest($productConcreteTransfer));

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertSame($this->getProductConcreteEditUrl($productConcreteTransfer), $response->getTargetUrl());
    }

    protected function createController(): ConfiguratorSetupController
    {
        $controller = new ConfiguratorSetupController();
        $controller->setApplication(new Container());

        return $controller;
    }

    protected function createControllerWithTheFactoryOfTheTester(): ConfiguratorSetupController
    {
        $controller = new class ($this->tester->getFactory()) extends ConfiguratorSetupController {
            public function __construct(ProductConfigurationGuiCommunicationFactory $productConfigurationGuiCommunicationFactory)
            {
                $this->factory = $productConfigurationGuiCommunicationFactory;
            }
        };
        $controller->setApplication(new Container());

        return $controller;
    }

    protected function createRequest(ProductConcreteTransfer $productConcreteTransfer, ?string $configuratorKey = null): Request
    {
        $parameters = [ConfiguratorSetupController::PARAM_ID_PRODUCT_CONCRETE => $productConcreteTransfer->getIdProductConcreteOrFail()];

        if ($configuratorKey !== null) {
            $parameters[ConfiguratorSetupController::PARAM_CONFIGURATOR_KEY] = $configuratorKey;
        }

        return Request::create('/', Request::METHOD_GET, $parameters);
    }

    protected function getSentContent(Response $response): string
    {
        ob_start();
        $response->sendContent();

        return (string)ob_get_clean();
    }

    protected function getProductConcreteEditUrl(ProductConcreteTransfer $productConcreteTransfer): string
    {
        return sprintf(
            static::URL_PRODUCT_CONCRETE_EDIT,
            $productConcreteTransfer->getIdProductConcreteOrFail(),
            $productConcreteTransfer->getFkProductAbstractOrFail(),
        );
    }
}
