<?php
class bankAccount{
    public $bank = "NMB";       //can be used anywhere
    private $name = "isaac";        //only used inside this class
    protected $pin = 123;           //used on this class + childrens only

    public function angaliaTaarifa(){       //using all properties inside this class
        echo "jina la bank:{$this->bank} <br> user name:{$this->name} <br> current pin:{$this->pin} <br>";
    }

    public function jina(){
        echo "jina la kwenye account yako ya {$this->bank} ni {$this->name}<br>";
    }
}

class agents extends bankAccount{
    public function changePin($new){        //using pritected pin in child class
    echo "your bank account has changed from {$this->pin} to {$new}<br>";
    $this->pin = $new;
    }
}
 
$bank1 = new bankAccount();
$bank1->angaliaTaarifa();
$bank1->jina();

$agent1 = new agents();
$agent1->changePin(1000);