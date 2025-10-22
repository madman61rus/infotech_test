<?php

namespace app\controllers;

use Yii;
use app\models\Book;
use app\models\BookSearch;
use app\models\Author;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * BookController implements the CRUD actions for Book model.
 */
class BookController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['catalog', 'view', 'rating'],
                        'roles' => ['?', '@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'create', 'update', 'delete', 'search-authors'],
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
     * Lists all Book models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Public catalog view for guests and users
     * @return mixed
     */
    public function actionCatalog()
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        // Сортировка по названию по умолчанию
        $dataProvider->sort->defaultOrder = ['title' => SORT_ASC];

        return $this->render('catalog', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Authors rating page
     * @return mixed
     */
    public function actionRating()
    {
        $year = Yii::$app->request->get('year', date('Y'));
        
        // Получаем топ 10 авторов по количеству книг за выбранный год
        $query = Author::find()
            ->select(['authors.*', 'COUNT(books.id) as book_count'])
            ->innerJoin('book_author', 'authors.id = book_author.author_id')
            ->innerJoin('books', 'book_author.book_id = books.id')
            ->where(['books.year_of_release' => $year])
            ->groupBy('authors.id')
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10);
            
        $topAuthors = $query->all();

        return $this->render('rating', [
            'topAuthors' => $topAuthors,
            'selectedYear' => $year,
        ]);
    }

    /**
     * Displays a single Book model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Для гостей показываем публичную версию
        if (Yii::$app->user->isGuest) {
            return $this->render('public-view', [
                'model' => $model,
            ]);
        }
        
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new Book model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Book();

        if ($model->load(Yii::$app->request->post())) {
            // Загружаем файл если он был загружен
            $model->photoFile = \yii\web\UploadedFile::getInstance($model, 'photoFile');
            
            if ($model->save()) {
                // Загружаем фото после сохранения модели
                $model->uploadPhoto();
                $model->save(false); // Сохраняем имя файла
                
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Book model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            // Загружаем файл если он был загружен
            $model->photoFile = \yii\web\UploadedFile::getInstance($model, 'photoFile');
            
            if ($model->save()) {
                // Загружаем фото после сохранения модели
                if ($model->photoFile) {
                    $model->uploadPhoto();
                    $model->save(false); // Сохраняем имя файла
                }
                
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Soft deletes an existing Book model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->softDelete();

        return $this->redirect(['index']);
    }

    /**
     * AJAX action to search authors
     * @return array JSON response
     */
    public function actionSearchAuthors()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $q = Yii::$app->request->get('q');
        
        if (empty($q) || strlen($q) < 2) {
            return ['results' => []];
        }
        
        $authors = Author::find()
            ->where(['or',
                ['like', 'name', $q],
                ['like', 'lastname', $q],
                ['like', 'surname', $q]
            ])
            ->limit(20)
            ->all();
            
        $results = [];
        foreach ($authors as $author) {
            $results[] = [
                'id' => $author->id,
                'text' => $author->getFullName()
            ];
        }
        
        return ['results' => $results];
    }

    /**
     * Finds the Book model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Book the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрашиваемая страница не существует.');
    }
}
