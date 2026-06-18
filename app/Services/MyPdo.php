<?php

namespace App\Services;

use OAuth2\Storage\Pdo;

class MyPdo extends Pdo
{
    public function __construct($connection, $config = array())
    {

        if (!isset($config['user_table'])) {
            $config['user_table'] = 'oauth_users';
        }
        parent::__construct($connection, $config);
    }

    public function getUser($username)
    {
        $stmt = $this->db->prepare(sprintf('SELECT * from %s where username = :username', $this->config['user_table']));
        $stmt->execute(array('username' => $username));

        if (!$userInfo = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            return false;
        }

        return array_merge($userInfo, array(
            'user_id'  => $userInfo['username'], 
            'password' => $userInfo['password']
        ));
    }

    protected function checkPassword($user, $password): bool
    {
        if ($user['password'] === $password) {
            return true;
        }
        return password_verify($password, $user['password']);
    }
}