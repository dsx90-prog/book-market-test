<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\Author;
use app\models\Subscription;
use app\services\AuthorService;
use app\services\SubscriptionService;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Response;

final class AuthorController extends Controller
{
    private AuthorService $authorService;
    private SubscriptionService $subscriptionService;

    public function __construct(
        $id,
        $module,
        AuthorService $authorService,
        SubscriptionService $subscriptionService,
        $config = []
    ) {
        $this->authorService = $authorService;
        $this->subscriptionService = $subscriptionService;
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * @return string
     */
    public function actionIndex(): string
    {
        $searchProvider = $this->authorService->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchProvider->getSearchModel(),
            'dataProvider' => $searchProvider->getDataProvider(),
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string|Response
    {
        $model = $this->findModel($id);
        $subscriptionModel = new Subscription();
        $subscriptionModel->author_id = $id;

        return $this->render('view', [
            'model' => $model,
            'subscriptionModel' => $subscriptionModel,
        ]);
    }

    /**
     * @return string|Response
     */
    public function actionCreate(): string|Response
    {
        $model = new Author();

        if ($model->load($this->request->post()) && $this->authorService->create($model)) {
            Yii::$app->session->setFlash('success', 'Автор успешно создан.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        if ($model->load($this->request->post()) && $model->validate() && $this->authorService->update($model)) {
            Yii::$app->session->setFlash('success', 'Автор успешно обновлен.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        
        if ($this->authorService->delete($model)) {
            Yii::$app->session->setFlash('success', 'Автор успешно удален.');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка при удалении автора.');
        }

        return $this->redirect(['index']);
    }

    /**
     * @throws NotFoundHttpException
     */
    private function findModel(int $id): Author
    {
        $model = $this->authorService->findById($id);
        
        if ($model === null) {
            throw new NotFoundHttpException('Запрашиваемая страница не существует.');
        }

        return $model;
    }
}


