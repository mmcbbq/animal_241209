<?php

abstract class Animal
{

    public int $legs;
    private string $color;
    protected string $name;

    /**
     * @param string $color
     * @param int $legs
     * @param string $name
     */
    public function __construct(string $color, int $legs, string $name)
    {
        $this->color = $color;
        $this->legs = $legs;
        $this->name = $name;
    }


    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color): void
    {
        $this->color = $color;
    }

    public function getLegs(): int
    {
        return $this->legs;
    }

    public function setLegs(int $legs): void
    {
        $this->legs = $legs;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    abstract public function make_sound():void;


}

