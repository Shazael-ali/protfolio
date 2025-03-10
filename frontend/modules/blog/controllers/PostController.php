<?php

namespace frontend\modules\blog\controllers;

use common\models\Post;
use frontend\models\PostSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;


class PostController extends Controller
{

    public function actionIndex()
    {
        $searchModel = new PostSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single post model.
     * @param string $slug slug
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */

    public function actionView($slug)
    {
        return $this->render('view', [
            'model' => $this->findModel($slug),
        ]);
    }


    protected function findModel($slug)
    {
        if (($model = Post::findOne(['slug' => $slug])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
