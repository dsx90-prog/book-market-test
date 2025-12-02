<?php

declare(strict_types=1);

namespace app\controllers;

use app\services\AuthorService;
use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use app\models\Subscription;
use app\services\SubscriptionService;

class SubscriptionController extends Controller
{
    private SubscriptionService $subscriptionService;
    private AuthorService $authorService;

    public function __construct(
        $id,
        $module,
        SubscriptionService $subscriptionService,
        AuthorService $authorService,
        $config = []
    )
    {
        $this->subscriptionService = $subscriptionService;
        $this->authorService = $authorService;

        parent::__construct($id, $module, $config);
    }

    /**
     * @return array[]
     */
    public function behaviors(): array
    {
        return [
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
        $searchProvider = $this->subscriptionService->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel'   => $searchProvider->getSearchModel(),
            'dataProvider'  => $searchProvider->getDataProvider(),
            'authors'       => $this->authorService->getAuthors(),
        ]);
    }

    /**
     * @param int $id
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new Subscription();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($subscription = $this->subscriptionService->subscribe((int) $model->author_id, $model->phone)) {
                Yii::$app->session->setFlash('success', 'Подписка успешно создана.');
                return $this->redirect(['view', 'id' => $subscription->model->getPrimaryKey()]);
            }
            Yii::$app->session->setFlash('error', 'Не удалось создать подписку. Возможно, такая подписка уже существует.');
        }

        return $this->render('create', [
            'model' => $model,
            'authors' => $this->authorService->getAuthors()
        ]);
    }

    /**
     * @param int $id
     * @return Response
     */
    public function actionDelete(int $id): Response
    {
        if ($this->subscriptionService->delete($id)) {
            Yii::$app->session->setFlash('success', 'Подписка успешно удалена.');
        } else {
            Yii::$app->session->setFlash('error', 'Не удалось удалить подписку.');
        }

        return $this->redirect(['index']);
    }

    private function findModel(int $id): Subscription
    {
        $model = $this->subscriptionService->findById($id);

        if ($model === null) {
            throw new NotFoundHttpException('Запрашиваемая страница не существует.');
        }

        return $model;
    }
}
