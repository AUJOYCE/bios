<?php

//echo ord('省').' ' .chr(64).'&#1757;';
$b = '<br>'; $s = ' '; $_ = '_'; $msg_e = ''; $mctm = microtime(true); 

$inmsg = $_GET['ctn'];   

//var_dump($_SERVER['REQUEST_METHOD']);
function sprintabl($str){ 
	global $b,$s,$_;
	$isprintabl = 3;
	$str = (trim($str));
	$slong = strlen($str);
	if($slong>0){
	$s_arr = str_split($str);
	for($i = 0; $i<$slong;$i++){
		$chr = ord($s_arr[$i]);  
		
		//$isprintabl = ($chr<127 && $chr>31) ? 5 : 7;
		
		if($chr<127 && $chr>31){ $isprintabl = 5; // vrai
		}else{ $isprintabl = 7;   //faux
		}
	}
	return $isprintabl.$_.ceil($slong/160); 
	}else return $isprintabl.$_.ceil($slong/160); 
}
function msgOTP($lngg = 1 ){
	$lang = ['fr','ki','en','sw'];    $motp = '';
	$kotp = rand(100000,999999);
	if($lngg == 0)
	$motp = '['.$lang[$lngg].']Veuillez tiliser le code '.$kotp.' ou on vous l a demande. Sinon Ignorez le. Expire a   '.date('H:i:s',microtime(true)+120);
	else if($lngg == 1)
	$motp = '['.$lang[$lngg].']Koresha '.$kotp.' aho isabwe. Atayo wasavye yihoze. Yikoreshe imbere ya  '. date('H:i:s',microtime(true)+120);
	else {}
	return $motp;
}
function lumitelsendsms(){}
function envoisms($msg, $sndr, $rcvr, $sendtm, $typ=1,$pys,$lg=1){
	if($typ == 1){
		$messg = $msg;
	}
	else{$messg = msgOTP($lg); }
	$kde = rand(100000,999999);	$stt = 2587; $mctm = (int)$mctm;
	$ses = 'myUID'; 
	//sauvegarde DB
	//requetes MySQL
	
	//Envoie msg:
		//lumitelsendsms($tokens, $api_id,$sms_sender, $sms_receiver, $messg) 
	
}


$rawmsg = sprintabl($inmsg);
echo $rawmsg;

$rma = explode('_',$rawmsg); 
$msgvalid = $rma[0];
$msgvide = $rma[1] == 0 ? 100 :147; 
$onemsg = $rma[1] == 1 ? 777: 111;
//$msg_e = $msgvide;

if($msgvide == 100){
	$msg_e = $b.'You cannot send an Empty msg....';
}
if($msgvide == 147){
	if($msgvalid == 5 && $onemsg == 777){
		$msg_e = $b.'envoie message ...'.$b.'Nombre de Messages = '.$rma[1].$b;

	}
	else if($onemsg == 111){
	$msg_e = $b.'Contenu de ton sms excede 1 sms!';}
	else{
		$msg_e = $b.'Revoir le contenu de ton message. ...';
	}
}else {
	$msg_e = $b.'Contenu de ton sms excede 1 sms!';
}

echo $msg_e;
?>
