<?php
class mtu{
    public $name;
    public $umri;

    public function __construct($jina,$umri){
        $this->name = $jina;
        $this->umri = $umri;
    }

    public function jitolee(){
        echo "mimi ni {$this->name}, nina umri miaka {$this->umri}";
    }
}

$mimi = new mtu("isaac",20);
$mimi->jitolee();