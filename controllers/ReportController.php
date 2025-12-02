<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\services\AuthorService;
use yii\web\Controller;
use yii\data\ArrayDataProvider;

final class ReportController extends Controller
{
    private AuthorService $authorService;

    public function __construct(
        $id,
        $module,
        AuthorService $authorService,
        $config = []
    ) {
        $this->authorService = $authorService;
        parent::__construct($id, $module, $config);
    }

    public function actionTopAuthors(): string
    {
        $year = (int) Yii::$app->request->get('year', date('Y'));
        
        $authorsData = $this->authorService->getTopAuthorsByYear($year, 10);

        $dataProvider = new ArrayDataProvider([
            'allModels' => $authorsData,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'attributes' => ['books_count', 'full_name'],
            ],
        ]);

        return $this->render('top-authors', [
            'dataProvider' => $dataProvider,
            'year' => $year,
        ]);
    }
}


