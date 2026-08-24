<?php
trait message1{
    public function msg1(){
        echo "php is fun<br>";
    }

    public function salimia1($jina){
        echo "hello $jina this is from first trait<br>";
    }
}

trait message2{
    public function msg2(){
        echo "php is easy<br>";
    }

    public function salimia2($jina){
        echo "hello $jina this is second trait<br>";
    }
}

class ujumbe1{
    use message1;
}

class ujumbe2{
    use message1,message2;
}


$msg1 = new ujumbe1();
$msg1 -> msg1();
$msg1 -> salimia1("isaac");

echo "<br>";
echo "<br>";
$msg2 = new ujumbe2();
$msg2 -> msg1();
$msg2 -> salimia1("isack");
$msg2 -> msg2();
$msg2 -> salimia2("isaka");