<?php
require_once('./assets/api/incl/_bdn08.php');
$alluz = [];
$utta = $pdo->prepare('select * from abnywny');
$utta->execute();

while($uzr = $utta->fetchObject()){
    $ui = ['id'=>$uzr->id, 'code'=>$uzr->kd,'tm'=>$uzr->tm,
    'birthday'=>date('Y-m-d',$uzr->dnaiss)];
    array_push($alluz,$ui);
}
//print_r($alluz[0]);

?>



<div>
    <h4>User Information </h4>
    <table>
        <tr>
            <td>ID:</td><td><?= @$alluz[0]['id'] ?></td>
        </tr>
        <tr>
            <td>CODE:</td><td><?= @$alluz[0]['code'] ?></td>
        </tr>
        <tr>
            <td>Date Naissance:</td><td><?= @$alluz[0]['birthday'] ?></td>
        </tr>
        <tr>
            <td>Registered:</td><td><?= @$alluz[0]['tm'] ?></td>
        </tr>
    </table>
</div>