<?php

namespace AssetsBundle\AssetFile\AssetFileFilter\ImageAssetFileFilter;

class PngAssetFileFilter extends AbstractImageAssetFileFilter
{
    /**
     * @var string
     */
    protected $assetFileFilterName = 'Png';

    /**
     * Compression level: from 0 (no compression) to 9.
     * @var int
     */
    protected $imageQuality = 9;

    /**
     * @param int $iImageQuality
     * @throws \InvalidArgumentException
     * @return \AssetsBundle\AssetFile\AssetFileFilter\ImageAssetFileFilter\PngAssetFileFilter
     */
    public function setImageQuality(
        int $iImageQuality
    ): \AssetsBundle\AssetFile\AssetFileFilter\ImageAssetFileFilter\PngAssetFileFilter {
        if ($iImageQuality < 0 || $iImageQuality > 9) {
            throw new \InvalidArgumentException(sprintf(
                '$iImageQuality expects int from 0 to 9 "%s" given',
                $iImageQuality
            ));
        }
        $this->imageQuality = (int) $iImageQuality;
        return $this;
    }

    /**
     * @return int
     */
    public function getImageQuality(): int
    {
        return $this->imageQuality;
    }

    /**
     * @param \GdImage $rImage
     * @return string
     * @throws \InvalidArgumentException
     */
    #[\Override]
    public function optimizeImage(\GdImage $rImage): string
    {
        ob_start();
        imagepng($rImage, null, $this->getImageQuality());
        return ob_get_clean();
    }
}
