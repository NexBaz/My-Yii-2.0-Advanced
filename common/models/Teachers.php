<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "teachers".
 *
 * @property int $id
 * @property string $last_name
 * @property string $first_name
 * @property string $specialty
 * @property int|null $experience
 * @property string $birth_date
 * @property string $email
 * @property float|null $salary
 */
class Teachers extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'teachers';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['salary'], 'default', 'value' => 0],
            [['last_name', 'first_name', 'specialty', 'birth_date', 'email'], 'required'],
            [['experience'], 'default', 'value' => null],
            [['experience'], 'integer'],
            [['birth_date'], 'safe'],
            [['salary'], 'number'],
            [['last_name', 'first_name'], 'string', 'max' => 100],
            [['specialty'], 'string', 'max' => 200],
            [['email'], 'string', 'max' => 255],
            [['email'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'last_name' => 'Last Name',
            'first_name' => 'First Name',
            'specialty' => 'Specialty',
            'experience' => 'Experience',
            'birth_date' => 'Birth Date',
            'email' => 'Email',
            'salary' => 'Salary',
        ];
    }

}
