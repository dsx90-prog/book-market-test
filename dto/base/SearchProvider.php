<?php

declare(strict_types=1);

namespace app\dto\base;

use app\interfaces\SearchModelInterface;
use app\interfaces\SearchProviderInterface;
use yii\data\ActiveDataProvider;

final class SearchProvider implements SearchProviderInterface
{
    public function __construct(
        private SearchModelInterface $searchModel,
        private ActiveDataProvider $dataProvider
    ){
    }

    public function getSearchModel(): SearchModelInterface
    {
        return $this->searchModel;
    }

    public function getDataProvider(): ActiveDataProvider
    {
        return $this->dataProvider;
    }
}