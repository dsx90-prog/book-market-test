<?php

declare(strict_types=1);

namespace app\interfaces;

use yii\data\DataProviderInterface;

interface SearchProviderInterface
{
    public function getSearchModel(): SearchModelInterface;
    public function getDataProvider(): DataProviderInterface;
}
