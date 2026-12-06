<?php

namespace app\controllers;
use flight\Engine;

class ErrorController {
    protected Engine $app;

    public function __construct($app) 
    {
        $this->app = $app;
    }

    public function unauthorized() 
    {
        $this->app->response()->status(401);
        $this->app->render('errors/401');
    }

    public function forbidden() 
    {
        $this->app->response()->status(403);
        $this->app->render('errors/403');
    }   
}