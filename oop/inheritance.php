<?php
class wanyama{
    public $name;
    public function __construct($jina){
        $this->name = $jina;
    }

    public function kula(){
        echo "{$this->name} anakula chakula sasa<br>";
    }
}

class dog extends wanyama{
    public function bark(){
        echo "{$this->name} anabweka wouf <br>";
    }
}

class cat extends wanyama{
    public function winda(){
        echo "{$this->name} anawinda panya sasa <br>";
    }
}

$wanyama1 = new wanyama("kuku");        //obj for parent class wanyama
$wanyama1->kula();

$mbwa = new dog("rex");     //obj for class dog
$mbwa->bark();
$mbwa->kula();


$paka = new cat("kitty");       //obj for class cat 
$paka->kula();
$paka->winda();