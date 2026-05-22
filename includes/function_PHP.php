<?php
//-----------------------------------------------------------------------------//
	//Get Data like "Kashif => fazal => Danish => Faizan" and convert into in array
	function getDataInArray($str,$saprator){

		$array = array();
		$addLastString = true;

		//if str did not contain '=>' than just return single value array
		if(!(strstr($str,$saprator))){
				
				array_push($array, $str);
				return $array;

		}else{//otherwise split it

				while(true){
					$firWord = strstr($str,$saprator,true);

					if(empty($firWord)){
						$str = substr_replace($str,"",0,2);
							if(!(strstr($str,$saprator))){
								array_push($array, $str);
								//Donot insert last string, just return one valye
								$addLastString = false;
								break;
							}
						$firWord = strstr($str,$saprator,true);
					}

					$secondWord = strstr($str,$saprator);
					$secondWord = substr_replace($secondWord,"",0,strlen($saprator));
					$str = $secondWord;
					array_push($array, $firWord);
					if(!(strstr($secondWord,$saprator))){break;}
				}

				if($addLastString){
					array_push($array, $secondWord);
				}

				return $array;

		}//End str did not contain condition '=>'
	}
	//Get Data like "Kashif => fazal => Danish => Faizan" and convert into in array
//-----------------------------------------------------------------------------//
?>