<?php
require_once 'Animal.php';
class Mouse extends Animal
{
    private int $cheese;
    public static int $count =0;

    public function __construct( string $color, string $name, int $leg, int $cheese)
    {
        parent::__construct($color, $leg, $name);
        $this->cheese = $cheese;
        self::$count ++;

    }

    public function __destruct()
    {
        self::$count --;
    }



    public function make_sound():void
    {
        echo 'squeak';
    }

}
