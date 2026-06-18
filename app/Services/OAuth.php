<?php

namespace App\Services;

use OAuth2\GrantType\UserCredentials;
use OAuth2\Server;
use OAuth2\Request;

class OAuth
{
    public $server;
    
    public function __construct()
    {
        $this->init();
    }

    public function init()
    {
        $dsn = 'mysql:dbname=' . $_ENV['database.default.database'] . ';host=' . $_ENV['database.default.hostname'];
        $storage = new MyPdo(array(
            'dsn' => $dsn, 
            'username' => $_ENV['database.default.username'], 
            'password' => $_ENV['database.default.password']
        ), array('user_table' => 'users'));
        $grantType = new UserCredentials($storage);
        $this->server = new Server($storage);
        $this->server->addGrantType($grantType);
    }

    public function isLoggedIn()
    {
        return $this->server->verifyResourceRequest(Request::createFromGlobals());
    }
}