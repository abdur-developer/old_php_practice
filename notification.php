<?php

	$token = 'd1zdx8IKRbK1h71TPCBGc2:APA91bGGz7jdNoWwiBxWLTAhtQCdbdPID6M--ZJCxrkmbEb59w99xsvWvLN3ShZylSvSIEbpjNvtKTQotjwZcR2K4imwW8vMw1wM2nKKDEoqyWzsvHOxOwG-gwLfYAxtAd1CAc03RGHf' ;
	$title = "কি খবর তোমাদের?";
    $body = "ভালো আছি ভালো থেকো, আকাশের ঠিকানায় চিঠি লিখো........" ;		
	
    //>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
	$url = "https://fcm.googleapis.com/fcm/send";
    $serverKey = 'AAAAvJ7ZXAM:APA91bFh4KxwAJagR00ER8sPSieAqP0sFsz5fKX_EN0KnEpCcW250YyZiz1zvfm0ffKvJ2TyAn44JwtedtlDtDo-og_Obgwn9xuqzVsP_F17f6QwuT0bE_qmX5pS53kX6pxmYae97xXA';
	//>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
	

$datamsg = array(
    'title'   => $title,
    'body'  => $body
);

    $arrayToSend = array('to' => $token,'priority'=>'high', 'data'=> $datamsg);
    $json = json_encode($arrayToSend);
    $headers = array();
    $headers[] = 'Content-Type: application/json';
    $headers[] = 'Authorization: key='. $serverKey;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
    curl_setopt($ch, CURLOPT_HTTPHEADER,$headers);
    //Send the request
    $response = curl_exec($ch);
    //Close request
    if ($response === FALSE) {
    die('FCM Send Error: ' . curl_error($ch));
    }
    curl_close($ch);
	
	
	
?>