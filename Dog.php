<?php
require_once 'Animal.php';
class Dog extends Animal
{
    private int $ball;
    public static int $count =0;

    public function __construct(string $color, int $legs, string $name, int $ball)
    {
       parent::__construct($color, $legs,$name);
       $this->ball = $ball;
       self::$count ++;

    }

    public function getBall(): int
    {
        return $this->ball;
    }

    public function setBall(int $ball): void
    {
        $this->ball = $ball;
    }




    public function make_sound(): void
    {
        echo 'Wuff';
    }
}




