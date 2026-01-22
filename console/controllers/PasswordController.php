<?php

namespace console\controllers;

use yii\console\Controller;
use common\models\User;
use Yii;

class PasswordController extends Controller
{
    /**
     * Вывод всех пользователей с их хэшами паролей.
     * @param string $format Формат вывода (text, json)
     */
    public function actionHashes($format = 'text')
    {
        $auth = Yii::$app->authManager;
        $users = User::find()->all();
        $data = [];

        foreach ($users as $user) {
            $roles = $auth->getRolesByUser($user->id);
            $roleNames = $roles ? implode(', ', array_keys($roles)) : '(нет роли)';
            
            $item = [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'roles' => $roleNames,
                'password_hash' => $user->password_hash,
                'status' => $user->status,
                'created_at' => date('Y-m-d H:i:s', $user->created_at),
            ];
            
            $data[] = $item;
        }

        if ($format === 'json') {
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        } else {
            $this->outputText($data);
        }
    }

    /**
     * Вывод в текстовом формате
     */
    private function outputText($data)
    {
        echo "=== Пользователи и хэши паролей ===\n\n";
        foreach ($data as $item) {
            echo "ID: {$item['id']}\n";
            echo "Username: {$item['username']}\n";
            echo "Email: {$item['email']}\n";
            echo "Roles: {$item['roles']}\n";
            echo "Password Hash: {$item['password_hash']}\n";
            echo "Status: {$item['status']}\n";
            echo "Created: {$item['created_at']}\n";
            echo str_repeat("-", 50) . "\n";
        }
        echo "Total users: " . count($data) . "\n";
    }

    /**
     * Вывод только логинов и хэшей (кратко)
     */
    public function actionShort()
    {
        $users = User::find()->all();
        foreach ($users as $user) {
            echo "{$user->username}: {$user->password_hash}\n";
        }
    }
}

