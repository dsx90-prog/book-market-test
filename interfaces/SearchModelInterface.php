<?php

namespace app\interfaces;

use yii\data\ActiveDataProvider;

interface SearchModelInterface
{
    public function rules(): array;

    public function search(array $params): ActiveDataProvider;
}