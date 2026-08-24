<?php
abstract class gari{
    public $name;
    public function __construct($name){
        $this->name = $name;
    }

    abstract public function drive();

    public function useRoad(){
        echo "{$this->name} is on the road to miami <br>";
    }
}

class tesla extends gari{
    public function drive(){
        echo "{$this->name} is using electricity to be driven <br>";
    }
}

class bus extends gari{
    public function drive(){
        echo "{$this->name} is using diesel to transfer from arusha to dar <br>";
    }
}

$tesla = new tesla("spaceX");
$tesla->drive();
$tesla->useRoad();

$bus = new bus("dar express");
$bus->drive();
$bus->useRoad();