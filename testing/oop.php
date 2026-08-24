<?php
class police{
    public function __construct($name,$stars){
        $this->name = $name;
        $this->stars = $stars;
    }

    public function job(){
        echo "my name is {$this->name} my main job here is to deal with gangstars <br>";
    }
}

final class spy extends police{
    protected function job1($country){
        echo "name:{$this->name} job:spy country:{$country}<br>";
    }

    public function kazi(){
        $this->job1("CANADA");
        $mda = date("Y-M-d H:i:s");
        echo "i started since 1990 untill now {$mda}<br>";
    }
}





$p1 = new police("isaac",5);
$s1 = new spy("cater",4.5);
$s1->kazi();