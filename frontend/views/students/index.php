<?php

use common\models\Students;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var frontend\models\StudentsSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Студенты';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="students-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'summary' => 'Показно {totalCount} записи',
        'columns' => [

        ['class' => 'yii\grid\SerialColumn'],
        
        'id',
        [
            'attribute' => 'first_name',
            'label' => 'Имя'
        ],
        [
            'attribute' => 'last_name',
            'label' => 'Фамилия'
        ],
        [
            'attribute' => 'group_name',
            'label' => 'Группа'
        ],
        [
            'attribute' => 'height',
            'label' => 'Рост'
        ],
        [
            'attribute' => 'scholarship',
            'label' => 'Стипендия'
        ],
        [
            'attribute' => 'birth_date',
            'label' => 'Дата рождения'
        ],
        [
            'attribute' => 'average_score',
            'label' => 'Средний балл'
        ],
    ],
]); ?>


</div>
