<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use yii\base\InvalidConfigException;
use yii\db\Exception;
use yii\web\NotFoundHttpException;
use app\exceptions\BookException;
use app\models\Book;
use app\services\BookService;
use app\services\AuthorService;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Response;
use yii\web\UploadedFile;
use yii\helpers\ArrayHelper;

final class BookController extends Controller
{
    private BookService $bookService;
    private AuthorService $authorService;

    public function __construct(
        $id,
        $module,
        BookService $bookService,
        AuthorService $authorService,
        $config = []
    ) {
        $this->bookService = $bookService;
        $this->authorService = $authorService;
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

    public function actionIndex(): string
    {
        $searchProvider = $this->bookService->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchProvider->getSearchModel(),
            'dataProvider' => $searchProvider->getDataProvider(),
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
            'bookService' => $this->bookService,
        ]);
    }

    /**
     * @return Response|string
     */
    public function actionCreate(): Response|string
    {
        $model = new Book();
        $model->loadDefaultValues();

        if ($model->load(Yii::$app->request->post())) {
            $imageFile = UploadedFile::getInstance($model, 'imageFile');
            
            if ($model->validate()) {
                $authorIds = Yii::$app->request->post('Book')['author_ids'] ?? [];
                
                try {
                    if ($this->bookService->create($model, $authorIds, $imageFile)) {
                        Yii::$app->session->setFlash('success', 'Книга успешно создана.');
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                    
                    throw new BookException('Ошибка при создании книги.');
                } catch (BookException $e) {
                    Yii::error($e->getMessage());
                    Yii::$app->session->setFlash('error', $e->getMessage());
                } catch (\Exception $e) {
                    Yii::error('Unexpected error: ' . $e->getMessage());
                    Yii::$app->session->setFlash('error', 'Произошла непредвиденная ошибка. Пожалуйста, попробуйте позже.');
                }
            }
        }

        return $this->render('create', [
            'model' => $model,
            'authors' => ArrayHelper::map($this->authorService->getAuthors(), 'id', 'full_name'),
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);
        // Load author_ids for the existing book
        $model->author_ids = $model->getAuthorIds();

        if ($model->load(Yii::$app->request->post())) {
            $imageFile = UploadedFile::getInstance($model, 'imageFile');
            $authorIds = Yii::$app->request->post('Book')['author_ids'] ?? [];

            try {
                if ($this->bookService->update($model, $authorIds, $imageFile)) {
                    Yii::$app->session->setFlash('success', 'Книга успешно обновлена.');
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } catch (InvalidConfigException $e) {
                Yii::error($e->getMessage());
                Yii::$app->session->setFlash('error', $e->getMessage());
            } catch (Exception $e) {
                Yii::error('Unexpected error: ' . $e->getMessage());
                Yii::$app->session->setFlash('error', 'Произошла непредвиденная ошибка. Пожалуйста, попробуйте позже.');
            }

            Yii::$app->session->setFlash('error', 'Ошибка при обновлении книги.');
        }

        return $this->render('update', [
            'model' => $model,
            'authors' => ArrayHelper::map($this->authorService->findAll(), 'id', 'full_name'),
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionDelete($id): Response
    {
        $model = $this->findModel($id);
        
        try {
            if ($this->bookService->delete($model)) {
                Yii::$app->session->setFlash('success', 'Книга успешно удалена.');
            } else {
                throw new BookException('Ошибка при удалении книги.');
            }
        } catch (BookException $e) {
            Yii::error($e->getMessage());
            Yii::$app->session->setFlash('error', $e->getMessage());
        } catch (\Exception $e) {
            Yii::error('Unexpected error: ' . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Произошла непредвиденная ошибка. Пожалуйста, попробуйте позже.');
        }

        return $this->redirect(['index']);
    }


    private function findModel(int $id): Book
    {
        $model = $this->bookService->findById($id);
        
        if ($model === null) {
            throw new NotFoundHttpException('Запрашиваемая страница не существует.');
        }

        return $model;
    }
}


