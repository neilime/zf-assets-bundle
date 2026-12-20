<?php

namespace AssetsBundleTest\Factory;

use AssetsBundle\AssetFile\AssetFileFilter\StyleAssetFileFilter\CssAssetFileFilter;
use AssetsBundle\Service\ServiceOptions;
use Laminas\ServiceManager\ServiceManager;

class ServiceFactoryTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @var array
     */
    protected $configuration;

    protected $requestTimeFloat;

    /**
     * @var \AssetsBundle\Factory\ServiceFactory
     */
    protected $serviceFactory;

    /**
     * @see PHPUnit\Framework\TestCase::setUp()
     */
    #[\Override]
    public function setUp(): void
    {
        $this->requestTimeFloat = $_SERVER['REQUEST_TIME_FLOAT'];
        $this->serviceFactory = new \AssetsBundle\Factory\ServiceFactory();
        $this->configuration = \AssetsBundleTest\Bootstrap::getServiceManager()->get('Config');
    }

    public function testFilterInstanceIsRegisteredUnderItsNameAndAlias(): void
    {
        $filter = new CssAssetFileFilter();
        $container = $this->containerWithFilters(['styles' => $filter]);

        $service = ($this->serviceFactory)($container, 'AssetsBundleService');
        $filters = $service->getAssetFilesManager()->getAssetFileFiltersManager();

        self::assertSame($filter, $filters->get('css'));
        self::assertSame($filter, $filters->get('styles'));
    }

    public function testMissingFilterNameCannotReuseThePreviousFilter(): void
    {
        $container = $this->containerWithFilters(['css' => CssAssetFileFilter::class, 'js' => []]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('filter_name');
        ($this->serviceFactory)($container, 'AssetsBundleService');
    }

    private function containerWithFilters(array $filters): ServiceManager
    {
        return new ServiceManager(['services' => [
            'Config' => ['assets_bundle' => ['filters' => $filters]],
            'AssetsBundleServiceOptions' => new ServiceOptions(),
        ]]);
    }

    public function testCreateServiceWithoutBaseUrl()
    {
        $aConfiguration = $this->configuration;
        unset($aConfiguration['assets_bundle']['baseUrl']);

        $oServiceManager = \AssetsBundleTest\Bootstrap::getServiceManager();
        $oServiceManager->setAllowOverride(true);
        $oServiceManager->setService('Config', $aConfiguration);
        $oServiceManager->setAllowOverride(false);

        $this->assertInstanceOf(
            '\AssetsBundle\Service\Service',
            $this->serviceFactory->__invoke(\AssetsBundleTest\Bootstrap::getServiceManager(), 'AssetsBundleService')
        );
    }

    public function testCreateServiceWithClassnameFilter()
    {
        $aConfiguration = $this->configuration;
        $aConfiguration['assets_bundle']['filters']['css'] =
            'AssetsBundle\AssetFile\AssetFileFilter\StyleAssetFileFilter\CssAssetFileFilter';

        $oServiceManager = \AssetsBundleTest\Bootstrap::getServiceManager();
        $oServiceManager->setAllowOverride(true);
        $oServiceManager->setService('Config', $aConfiguration);
        $oServiceManager->setAllowOverride(false);

        $this->assertInstanceOf(
            '\AssetsBundle\Service\Service',
            $this->serviceFactory->__invoke(\AssetsBundleTest\Bootstrap::getServiceManager(), 'AssetsBundleService')
        );
    }

    public function testCreateServiceWithClassnameRendererToStrategy()
    {
        $aConfiguration = $this->configuration;
        $aConfiguration['assets_bundle']['rendererToStrategy']['zendviewrendererphprenderer'] =
            '\AssetsBundle\View\Strategy\ViewHelperStrategy';

        $oServiceManager = \AssetsBundleTest\Bootstrap::getServiceManager();
        $oServiceManager->setAllowOverride(true);
        $oServiceManager->setService('Config', $aConfiguration);
        $oServiceManager->setAllowOverride(false);

        $this->assertInstanceOf(
            '\AssetsBundle\Service\Service',
            $this->serviceFactory->__invoke(\AssetsBundleTest\Bootstrap::getServiceManager(), 'AssetsBundleService')
        );
    }

    public function testCreateServiceWithoutAssetsPath()
    {
        $aConfiguration = $this->configuration;
        unset($aConfiguration['assets_bundle']['assetsPath']);

        $oServiceManager = \AssetsBundleTest\Bootstrap::getServiceManager();
        $oServiceManager->setAllowOverride(true);
        $oServiceManager->setService('Config', $aConfiguration);
        $oServiceManager->setAllowOverride(false);

        $this->assertInstanceOf(
            '\AssetsBundle\Service\Service',
            $this->serviceFactory->__invoke(\AssetsBundleTest\Bootstrap::getServiceManager(), 'AssetsBundleService')
        );
    }

    #[\Override]
    public function tearDown(): void
    {
        $_SERVER['REQUEST_TIME_FLOAT'] = $this->requestTimeFloat;
        $oServiceManager = \AssetsBundleTest\Bootstrap::getServiceManager();
        $oServiceManager->setAllowOverride(true);
        $oServiceManager->setService('Config', $this->configuration);
        $oServiceManager->setAllowOverride(false);
    }
}
