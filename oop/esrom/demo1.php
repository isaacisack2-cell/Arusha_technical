<?php
class student{

    public $id;
    public $name;
    public $age ;

    public function __construct($id,$jina,$umri){
        $this->id = $id;
        $this->name = $jina;
        $this->age = $umri;
    }

    public function study(){
        echo("<br>student $this->name is studying<br>");
    }

    public function details(){
        echo("Name: {$this->name} <hr>Age: {$this->age} <hr>ID: {$this->id} <hr>");
    }

    public function place($address){
        echo("$this->name live at $address");
    }

}

$p1 = new student(101,"alec",20);
echo"<br> $p1->id <br>";

$p1->study();
$p1->details();
$eneo = "USA";
$p1->place($eneo);