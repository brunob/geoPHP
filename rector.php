<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\LogicalAnd\LogicalToBooleanRector;
use Rector\Config\RectorConfig;
use Rector\Php81\Rector\FuncCall\NullToStrictStringFuncCallArgRector;

return RectorConfig::configure()
    ->withPaths([__DIR__ . '/geoPHP.inc', __DIR__ . '/lib'])
    ->withRootFiles()
    ->withPhpSets(php84: true)
    ->withRules([LogicalToBooleanRector::class])
    ->withSkip([NullToStrictStringFuncCallArgRector::class]);
