<?php

namespace app\controllers;

use Yii;
use app\models\Author;
use app\models\AuthorSearch;
use app\models\Subscription;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * AuthorController implements the CRUD actions for Author model.
 */
class AuthorController extends Controller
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
                        'actions' => ['catalog', 'view', 'subscribe'],
                        'roles' => ['?', '@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'create', 'update', 'delete'],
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
     * Lists all Author models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new AuthorSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Public catalog view for authors
     * @return mixed
     */
    public function actionCatalog()
    {
        $searchModel = new AuthorSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        // Сортировка по умолчанию - по фамилии
        $dataProvider->sort->defaultOrder = ['lastname' => SORT_ASC];

        return $this->render('catalog', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Author model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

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
     * Subscribe to author notifications
     * @param integer $id
     * @return mixed
     */
    public function actionSubscribe($id)
    {
        $model = $this->findModel($id);
        $phone = Yii::$app->request->post('phone');
        
        if (!$phone) {
            Yii::$app->session->setFlash('error', 'Номер телефона не указан');
            return $this->redirect(['view', 'id' => $id]);
        }
        
        // Валидация российского номера телефона
        $phone = preg_replace('/[^0-9+]/', '', $phone);
        if (!preg_match('/^\+7\d{10}$/', $phone)) {
            Yii::$app->session->setFlash('error', 'Некорректный российский номер телефона. Формат: +7XXXXXXXXXX');
            return $this->redirect(['view', 'id' => $id]);
        }
        
        // Получаем ID пользователя (null для гостей)
        $userId = Yii::$app->user->isGuest ? null : Yii::$app->user->id;
        
        // Проверяем, не подписан ли уже пользователь
        if (Subscription::isSubscribed($userId, $id)) {
            Yii::$app->session->setFlash('warning', 'Вы уже подписаны на уведомления этого автора');
            return $this->redirect(['view', 'id' => $id]);
        }
        
        // Создаем подписку
        $subscription = new Subscription();
        $subscription->user_id = $userId;
        $subscription->phone = $phone;
        $subscription->author_id = $id;
        
        if ($subscription->save()) {
            Yii::$app->session->setFlash('success', 'Подписка оформлена! Вы будете получать уведомления о новых книгах этого автора.');
        } else {
            Yii::$app->session->setFlash('error', 'Ошибка создания подписки: ' . implode(', ', $subscription->getFirstErrors()));
        }
        
        return $this->redirect(['view', 'id' => $id]);
    }
    

    /**
     * Creates a new Author model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Author();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Author model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Soft deletes an existing Author model.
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
     * Finds the Author model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Author the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Author::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрашиваемая страница не существует.');
    }
}
