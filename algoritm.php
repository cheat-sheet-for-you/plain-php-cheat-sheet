<?php
$values = ["a","b","c","a","d","b","a"];

$seen =[];
$dublicate=[];


for($i=0;$i<count($values);$i<$i++)
{
	
	$value = $values[$i];
	
	if(isset($seen[$value])){
		
		$dublicate[]= $value;

	}else{
		$seen[$value] =true;
	
	}
	
}

for($i=0;$i<count($dublicate);$i<$i++)
{
	
}


print_r($dublicate);

?>