<?php

namespace app\controllers\api;

use yii\web\Controller;
use yii\web\Response;
use app\models\Client;

class UserController extends Controller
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
            1 => ['id' => 1, 'name' => 'John Doe', 'email' => 'john@test.com'],
            2 => ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@test.com'],
        ];
    }

}
