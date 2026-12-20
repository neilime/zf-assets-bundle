<?php

namespace AssetsBundleTest\AssetFile;

use AssetsBundle\AssetFile\AssetFile;
use PHPUnit\Framework\TestCase;

final class AssetFileTest extends TestCase
{
    public function testComparisonChecksBytesBeyondTheFirstBlockAndStopsAtEndOfFile(): void
    {
        $left = tmpfile();
        $right = tmpfile();
        $prefix = str_repeat('a', 4096);
        $first = (new AssetFile())->setAssetFilePath(stream_get_meta_data($left)['uri']);
        $second = (new AssetFile())->setAssetFilePath(stream_get_meta_data($right)['uri']);
        $first->setAssetFileContents($prefix . '1', false);
        $second->setAssetFileContents($prefix . '2', false);

        self::assertFalse($first->assetFileContentEquals($second));

        $second->setAssetFileContents($prefix . '1', false);
        self::assertTrue($first->assetFileContentEquals($second));
    }

    public function testComparisonUsesCachedBytesAfterTheFileIsRemoved(): void
    {
        $left = tmpfile();
        $right = tmpfile();
        $first = (new AssetFile())->setAssetFilePath(stream_get_meta_data($left)['uri']);
        $second = (new AssetFile())->setAssetFilePath(stream_get_meta_data($right)['uri']);
        $first->setAssetFileContents('0', false);
        $second->setAssetFileContents('0', false);
        fclose($left);

        self::assertTrue($first->assetFileContentEquals($second));
        $second->setAssetFileContents('1', false);
        self::assertFalse($second->assetFileContentEquals($first));
    }
}
