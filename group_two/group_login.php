<?php
$conn=mysqli_connect("localhost","isaac","isaacisack206","isack");
if(!$conn){
    die ("sorry there is: ".mysqli_connect_error());
}
$sql="SELECT * FROM members";
$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
    while($row=mysqli_fetch_assoc($result)){
        echo "
<table border='1' style='border: 2px solid blue;background-color: royalblue;width: 900px;' cellpadding='8px' cellspacing='0'>
    <tr>
        <th>jina</th>
        <th>admission number</th>
        <th>age</th>
    </tr>
    <tr>
        <td>".$row["first_name"]."</td>
        <td>".$row['adno']."</td>
        <td>".$row['age']."</td>
    </tr>
</table>
";
echo "<br><br><hr><br><br>";
    }
}else{
    echo "oya hakuna kitu kwenye table ya members";
}
mysqli_close($conn);

?>