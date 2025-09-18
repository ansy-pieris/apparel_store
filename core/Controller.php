<?php
namespace Core;

class Controller
{
    public function model($model)
    {
        require_once __DIR__ . '/../app/Models/' . $model . '.php';
        $modelClass = 'App\\Models\\' . $model;
        return new $modelClass();
    }

    public function view($view, $data = [])
    {
        extract($data);
        require_once __DIR__ . '/../app/Views/' . $view . '.php';
    }
}
