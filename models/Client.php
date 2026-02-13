<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * Модель Client для таблицы `client`
 *
 * @property int $id
 * @property string $name
 * @property string $state
 * @property bool $status
 * @property string $created_at
 * @property string $updated_at
 */
class Client extends ActiveRecord
{
    public static function tableName()
    {
        return 'client';
    }

    public function rules()
    {
        return [
            [['name', 'state'], 'required'],
            [['status'], 'boolean'],
            [['name', 'state'], 'string', 'max' => 255],
        ];
    }
}
