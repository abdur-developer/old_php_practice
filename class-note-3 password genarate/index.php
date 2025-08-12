<h1>index.php</h1>
<h4>password Genarete</h4>
<?php
$all_key = array('a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z','!','@','#','%','^','&','*','?');

$length = array('6','7','8','9','10','11','12','13');

shuffle($length);
$str = "";

for($i= 0; $i <= $length[0]; $i++){
	shuffle($all_key);
$str .= $all_key[0];
}
echo "length : $length[0]<br> password : $str";
?>