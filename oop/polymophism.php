<?php
class animals{
    public $name;

    public function __construct($name){
        $this->name = $name;
    }

    public function kula(){
        echo "{$this->name} anakula chakula <br>";
    }
}

class dog extends animals{
    public function kula(){
        echo "{$this->name} anakula mfupa <br>";
    }
}

class cat extends animals{
    public function kula(){
        echo "{$this->name} anakula samaki <br>";
    }
}

class kuku{
    public function kula(){
        echo "kuku wangu anakula chakula";
    }
}

$wanyama =[new animals("simba"),new dog("rex"),new cat("kitty"),new kuku()];
foreach($wanyama as $mnyama){
    $mnyama->kula();
}