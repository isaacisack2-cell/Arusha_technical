<?php
require_once "connection.php";

class csv_file {
    public String $filePath;
    public ?String $message = null;
    public ?String $error = null;
    public PDO $pdo;

    public function __construct(String $filePath,PDO $pdo) {
        $this -> filePath = $filePath;
        $this->pdo = $pdo;
    }

    public function print(): void {
        if($this->error != null){
            echo "<kbd style='color:#990000;'>" . htmlspecialchars($this->error) . "</kbd>";
        }

        if($this->message != null){
            $f = fopen("php://output","w");
            fwrite($f,$this->message);
            fclose($f);
        }
    }

    public function import(): void {
        $handle = fopen($this->filePath,"r");
        if($handle == false){
            $this -> error = "Cant open ".$this -> filePath;
            return;
        }

        $head = fgetcsv($handle);
            
        $stmt = $this -> pdo -> prepare("INSERT INTO csv_members(name,age,gender,phone) VALUES (:name, :age, :gender, :phone)");
        $this -> pdo -> beginTransaction();

        try{
            $inserted = 0;
            $skipped = 0;
            while(($row = fgetcsv($handle,0,",",'"')) != false){
                if($row == [null] || count($row) < 4) {
                    $skipped++;
                    continue;
                }

                $stmt->execute([
                    ":name" => trim((String)$row[0]),
                    ":age"  => trim((String)$row[1]),
                    ":gender"   =>  trim((String)$row[2]),
                    ":phone"    => trim((String)$row[3])
                ]);
                $inserted++;
            }

            $this -> message = "File: " . $this -> filePath . "<br />Skipped: " . $skipped . " rows<br />Imported: " . $inserted . " rows<br />";
            $this -> pdo -> commit();
        }catch(Throwable $e) {
            if($this -> pdo -> inTransaction()){
                $this -> pdo -> rollBack();
            }
            $this->error = "Error during reading a file " . $this -> filePath . "(^_^) " . $e -> getMessage();
        }finally{
            fclose($handle);
        }
    }

    public function export($append = false):void {
        $handle = $append ? fopen($this -> filePath,"a") : fopen($this->filePath,"w");
        if($handle == false) {
            $this -> error = "Failed to open a file ".$this -> filePath;
            return;
        }

        $head = array("name","age","gender","phone");

        $stmt = $this -> pdo -> prepare("SELECT name, age, gender, phone FROM csv_members");
        $stmt->execute();
        try{
            $result = $stmt -> fetchAll();
            $no = 0;
            fputcsv($handle,$head);
            foreach ($result as $row) {
                $line = array($row["name"],$row["age"],$row["gender"],$row["phone"]);
                fputcsv($handle,$line,",");
                $no++;
            }
            $this -> message = "exported: ".$no." rows";
        }catch(Throwable $e) {
            $this -> error = $e -> getMessage();
        }finally {
            fclose($handle);
        }
    }
}

$membersfile = new csv_file(__DIR__."\members.csv",$pdo);
$membersfile->export();
$membersfile->print();

?>