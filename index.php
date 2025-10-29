<?php

spl_autoload_register(function ($class){
    require_once $class.'.php';
});

$cat_1 = new Cat('red',4,'bob');
$mouse_1 = new Mouse('red','bob',4,4);
$mouse_2 = new Mouse('red','bob',4,4);
echo Mouse::$count;

$cat_1->eatMouse($mouse_1);
echo Mouse::$count;