<?php

namespace AssetsBundle\Factory;

use AssetsBundle\AssetFile\AssetFileFilter\AssetFileFilterInterface;
use Psr\Container\ContainerInterface;

class ServiceFactory implements \Laminas\ServiceManager\Factory\FactoryInterface
{
    /**
     * @see \Laminas\ServiceManager\Factory\FactoryInterface::__invoke()
     * @param \Psr\Container\ContainerInterface $oServiceLocator
     * @param string $sRequestedName
     * @param array $aOptions
     * @throws \UnexpectedValueException
     * @return \AssetsBundle\Service\Service
     */
    #[\Override]
    public function __invoke(
        \Psr\Container\ContainerInterface $oServiceLocator,
        $sRequestedName,
        ?array $aOptions = null
    ) {
        $aConfiguration = $oServiceLocator->get('Config');
        if (!isset($aConfiguration['assets_bundle'])) {
            throw new \UnexpectedValueException('AssetsBundle configuration is undefined');
        }

        // Initialize AssetsBundle service with options
        $oAssetsBundleService = new \AssetsBundle\Service\Service($oServiceLocator->get('AssetsBundleServiceOptions'));

        // Retrieve filters
        if (isset($aConfiguration['assets_bundle']['filters'])) {
            $aFilters = $aConfiguration['assets_bundle']['filters'];
            if ($aFilters instanceof \Traversable) {
                $aFilters = \Laminas\Stdlib\ArrayUtils::iteratorToArray($aFilters);
            } elseif (!is_array($aFilters)) {
                throw new \InvalidArgumentException(
                    'Assets bundle "filters" option expects an array or Traversable object; received "'
                        . (is_object($aFilters) ? get_class($aFilters) : gettype($aFilters))
                        . '"'
                );
            }

            $oAssetFilesManager = $oAssetsBundleService->getAssetFilesManager();

            if (!$oAssetFilesManager->hasAssetFileFiltersManager()) {
                $oAssetFileFiltersManager = new \AssetsBundle\AssetFile\AssetFileFiltersManager($oServiceLocator);
                $oAssetFilesManager->setAssetFileFiltersManager($oAssetFileFiltersManager);
            }

            $oAssetFileFiltersManager = $oAssetFilesManager->getAssetFileFiltersManager();
            foreach ($aFilters as $alias => $definition) {
                if ($definition === null) {
                    continue;
                }

                $filter = $this->resolveFilter($oServiceLocator, $definition);
                $name = $filter->getAssetFileFilterName();
                $oAssetFileFiltersManager->setService($name, $filter);
                if (!$oAssetFileFiltersManager->has($alias)) {
                    $oAssetFileFiltersManager->setAlias($alias, $name);
                }
            }
        }
        return $oAssetsBundleService;
    }

    private function resolveFilter(ContainerInterface $container, mixed $definition): AssetFileFilterInterface
    {
        if ($definition instanceof AssetFileFilterInterface) {
            return $definition;
        }

        if (is_string($definition)) {
            $definition = ['filter_name' => $definition];
        } elseif ($definition instanceof \Traversable) {
            $definition = \Laminas\Stdlib\ArrayUtils::iteratorToArray($definition);
        }

        $name = is_array($definition) ? ($definition['filter_name'] ?? null) : null;
        if (!is_string($name) || $name === '') {
            throw new \InvalidArgumentException('A filter definition requires a non-empty "filter_name".');
        }
        unset($definition['filter_name']);

        if ($container->has($name)) {
            $filter = $container->get($name);
        } elseif (class_exists($name)) {
            $filter = new $name($definition);
        } else {
            throw new \InvalidArgumentException(
                'Filter "' . $name . '" is not an available service or an existing class'
            );
        }

        if (!$filter instanceof AssetFileFilterInterface) {
            throw new \InvalidArgumentException(
                'Filter "' . $name . '" must implement ' . AssetFileFilterInterface::class
            );
        }
        return $filter;
    }
}
