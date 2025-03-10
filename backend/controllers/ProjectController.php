<?php

namespace backend\controllers;

use backend\models\ProjectSearch as ModelsProjectSearch;
use backend\models\TestimonialSearch;
use common\models\Project;
use common\models\ProjectImage;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;

class ProjectController extends Controller
{

    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'actions' => ['view'],
                            'allow' => true,
                            'roles' => ['viewProject']
                        ],
                        [
                            'allow' => true,
                            'roles' => ['manageProjects']
                        ]
                    ]

                ],
                'verbs' => [
                    'class' => VerbFilter::class,
                    'actions' => [
                        'delete' => ['POST'],
                        'delete-project-image' => ['POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        $searchModel = new ModelsProjectSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    public function actionView($id)
    {
        $searchModel = new TestimonialSearch();
        $searchModel->project_id = $id;
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('view', [
            'model' => $this->findModel($id),
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'projects' => ArrayHelper::map(Project::find()->all(), 'id', 'name'),
        ]);




    }


    public function actionCreate()
    {
        $model = new Project();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $model->loadUploadedImagesFiles();
              if ($model->save()){
                $model->saveImages();
                    Yii::$app->session->setFlash('success', 'sucessfuly created');
                    return $this->redirect(['view', 'id' => $model->id]);

              }

            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }


    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) ) {
            $model->loadUploadedImagesFiles();
            if($model->save()){
                $model->saveImages();
                Yii::$app->session->setFlash('success', 'sucessfuly updated');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
        return $this->render('update', [
            'model' => $model,
        ]);
    }


    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('danger', 'Sucessfuly Deleted ');
        return $this->redirect(['index']);
    }

    // delete unique image
    public function actionDeleteProjectImage(){
        $image = ProjectImage::findOne($this->request->post('key'));
        if(!$image){
            throw new NotFoundHttpException();
        }
        if ($image->file->delete()) {
            return \json_encode(null);
        }
        return json_encode(['error'=>true]);

    }


    protected function findModel($id)
    {
        if (($model = Project::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
