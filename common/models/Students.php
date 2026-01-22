<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "students".
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $group_name
 * @property float|null $height
 * @property float|null $scholarship
 * @property string $birth_date
 * @property float|null $average_score
 */
class Students extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'students';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['height', 'scholarship', 'average_score'], 'default', 'value' => null],
            [['first_name', 'last_name', 'group_name', 'birth_date'], 'required'],
            [['height', 'scholarship', 'average_score'], 'number'],
            [['birth_date'], 'safe'],
            [['first_name', 'last_name'], 'string', 'max' => 100],
            [['group_name'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'group_name' => 'Group Name',
            'height' => 'Height',
            'scholarship' => 'Scholarship',
            'birth_date' => 'Birth Date',
            'average_score' => 'Average Score',
        ];
    }

}
