<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use common\models\User;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();

        $user = $auth->createRole('user');
        $auth->add($user);

        $admin = $auth->createRole('admin');
        $auth->add($admin);
        $auth->addChild($admin, $user);

        echo "RBAC roles created: user, admin\n";
    }

    public function actionAssign($role, $username)
    {
        $auth = Yii::$app->authManager;
        $user = User::findByUsername($username);
        if (!$user) {
            echo "User '$username' not found.\n";
            return;
        }

        $roleObj = $auth->getRole($role);
        if (!$roleObj) {
            echo "Role '$role' not found.\n";
            return;
        }

        $auth->assign($roleObj, $user->id);
        echo "Role '$role' assigned to '$username' (ID: $user->id).\n";
    }
    public function actionListUsers()
{
    $auth = Yii::$app->authManager;
    foreach (\common\models\User::find()->all() as $user) {
        $roles = $auth->getRolesByUser($user->id);
        $roleNames = $roles ? implode(', ', array_keys($roles)) : '(нет роли)';
        echo "{$user->username} (ID: {$user->id}) → {$roleNames}\n";
    }
}
}
