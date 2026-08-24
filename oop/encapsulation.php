<?php
class student{
    private $marks;
    public function setMarks($marks){
        if($marks >=0 && $marks <= 100){
            $this->marks = $marks;
        }else{
            die("wrong marks [invalid marks]");
        }
    }

    public function getMarks(){
        echo "you score {$this->marks}% <br>";
    }
}

$s1 = new student();
$s1->setMarks(56);
$s1->getMarks();

$s2 = new student();
$s2->setMarks(99);
$s2->getMarks();

$s3 = new student();
$s3->setMarks(35);
$s3->getMarks();