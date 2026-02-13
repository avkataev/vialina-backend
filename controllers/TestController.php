<?php
namespace app\controllers;

use yii\web\Controller;
use yii\web\Response;

class TestController extends Controller
{
    public function behaviors()
    {
        return [
            'corsFilter' => [
                'class' => \yii\filters\Cors::class,
            ],
        ];
    }

    public function actionIndex()
    {
        \Yii::$app->response->format = Response::FORMAT_JSON;

        return [
            'status' => 'ok',
            'message' => 'Yii2 API работает'
        ];
    }
}