<?php
class shape{
    public function area(){
        echo "sijui area yangu mimi <br>";
    }
}

class circle{
    private $radius;
    public function __construct($radius){
        if($radius >= 0){
            $this->radius = $radius;
        }else{echo "invalid radius bro <br>";}
    }

    public function area(){
        $area = PI() * $this->radius**2;
        echo "area of circle with radius of {$this->radius}m is {$area}m² <br>";
    }
}

class rectangle{
    private $length;
    private $width;

    public function __construct($l,$w){
        if($l >= 0 && $w >= 0){
            $this->length = $l;
            $this->width = $w;
        }else{
            echo "invalid length or width bro <br>";
        }
    }

    public function area(){
        $area = $this->length * $this->width;
        echo "area of rectangle {$this->length}X{$this->width} is {$area}m²";
    }
}

$maumbo = [new shape(),new circle(7),new rectangle(2,4)];
foreach($maumbo as $umbo){
    $umbo->area();
}