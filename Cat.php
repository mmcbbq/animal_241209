<?php
class Cat extends Animal
{

    public static int $count =0;
    public int $mouseCount=0;

    public function __construct(string $color, int $legs, string $name)
    {
        parent::__construct($color, $legs, $name);
        self::$count ++;

    }


    public function make_sound():void
    {
        echo 'miau';
    }

    public function eatMouse(Mouse &$methodenvar):void
    {
        $methodenvar = null;
        $this->mouseCount ++;

    }

}


