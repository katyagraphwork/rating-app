<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Services\OAuth;

class OAuthController extends ResourceController
{
    public function Authorize()
    {
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        $this->response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE');
        $this->response->setHeader('Access-Control-Allow-Headers', 'X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Authorization');

        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            return $this->response->setStatusCode(200);
        }

        $oauth = new OAuth();
        $oauthServer = $oauth->init(); 

        $request = \OAuth2\Request::createFromGlobals();
        $response = new \OAuth2\Response();

        if (!$oauthServer->handleTokenRequest($request, $response)) {

            return $this->response
                ->setStatusCode($response->getStatusCode())
                ->setJSON($response->getParameters());
        }

        return $this->response
            ->setStatusCode(200)
            ->setJSON($response->getParameters());
    }
}