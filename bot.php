<?php
$token = ""; //token телеграм бота его надо получить у @botfather
$companyname = ""; // Имя вашей компании
$moduleID = ""; //ID модуля поиска туров
$siteurl = ""; //Ссылка на ваш сайт с протоколом http или https
$parse = ''; //Техническая переменная 
$mail = ''; //почта на которую должны прийти отбивки

$postData = file_get_contents('php://input');
$data = json_decode($postData, true);

$mess = $data['message']['text'];
$chat_id = $data['message']['chat']['id'];

$findme1 = "/start";
$findme2 = "найти туры";
$trig = 0;

class Requester
{
	Public function makecurl($url,$name,$type)
	{
		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
		));

		$response = curl_exec($curl);

		curl_close($curl);
		$response = json_decode($response);
		if($type == 'city'){
			foreach ($response->GetDepartCitiesResult->Data as $key => $value) {
				if(mb_stripos($name, $value->Name)!== false){
					return $value->Id;
					$triger=1;
					break;
				}
			}
			if($triger!=1){
				return 'Unfind';
			}
		}elseif($type == 'country'){
			foreach ($response->GetCountriesResult->Data as $key => $value) {
				if(mb_stripos($name, $value->Name)!== false){
					return $value->Id;
					$triger=1;
					break;
				}
			}
			if($triger!=1){
				return 'Unfind';
			}
		}
	}
}

if((mb_stripos($mess, $findme1)!== false)){
	$keyboard = array(
		'resize_keyboard' => true,
		'keyboard'=>array(
			array(
				array('text'=>'Найти туры'),
			)
		)
	);
	$otvet = "Добро пожаловать на борт! Я умный чат-бот от «".$companyname."». Я найду для вас отличные путешествия от 100+ туроператоров! Жмите 'Найти туры', я задам вам 5 вопросов и предложу варианты шикарных туров!";
}

if((mb_stripos($mess, $findme2)!== false)){
	if(!is_dir('chats')){
		mkdir('chats', 0700);
	}
	file_put_contents('chats/'.$chat_id.'.txt','');

	$keyboard = array(
		'resize_keyboard' => true,
		'keyboard'=>array(
			array(
				array('text'=>'Москва'),
				array('text'=>'Санкт-Петербург'),
				array('text'=>'Новосибирск'),
			),
			array(
				array('text'=>'Екатеринбург'),
				array('text'=>'Казань'),
				array('text'=>'Нижний Новгород'),
			),
			array(
				array('text'=>'Найти туры'),
			)
		)
	);
	mail($mail, "Новый клиент от бота telegram", "Имя: ".$data['message']['chat']['first_name']."
Фамилия: ".$data['message']['chat']['last_name']."
username: @".$data['message']['chat']['username']);
	$otvet = "Откуда мы начнём наш путь? Начните вводить название города вылета!";
}else{
	if(file_exists('chats/'.$chat_id.'.txt')){
		$filecontent=file_get_contents('chats/'.$chat_id.'.txt');
	}else{
		$otvet = "Не удалось вас понять, чтобы я помог вам найти туры жмите 'Найти туры', я задам вам 5 вопросов и предложу варианты шикарных туров!";
	}
	if(isset($filecontent)){
		if((mb_stripos($filecontent, 'Откуда')==false)&&($trig!=1)){
			$trig=1;
			$request = New Requester();
			$response=$request->makecurl("https://module.sletat.ru/Main.svc/GetDepartCities",$mess,'city');
			if($response!='Unfind'){
				$resultstr=' Откуда "'.$response.'"';
				file_put_contents('chats/'.$chat_id.'.txt', $resultstr);

				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'Египет'),
							array('text'=>'Турция'),
							array('text'=>'Таиланд'),
						),
						array(
							array('text'=>'ОАЭ'),
							array('text'=>'Куба'),
							array('text'=>'Мальдивы'),
						),
						array(
							array('text'=>'Найти туры'),
						)
					)
				);

				$otvet = "Теперь введите или выбирете из популярных напралвений страну в которой вы бы хотели отдохнуть";
			}else{
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'Москва'),
							array('text'=>'Санкт-Петербург'),
							array('text'=>'Новосибирск'),
						),
						array(
							array('text'=>'Екатеринбург'),
							array('text'=>'Казань'),
							array('text'=>'Нижний Новгород'),
						),
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$otvet = "К сожалению не удалось найти указанный вами город, пожалуйста, проверьте правильность введённого города вылета";
			}
		}
		if((mb_strpos($filecontent, 'Куда') == false)&&($trig!=1)){
			$trig=1;
			$request = New Requester();
			$response=$request->makecurl("https://module.sletat.ru/Main.svc/GetCountries",$mess,'country');
			if($response!='Unfind'){
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>date("d.m.Y",mktime(0, 0, 0, date("m")  , date("d")+1, date("Y")))),
							array('text'=>date("d.m.Y",mktime(0, 0, 0, date("m")  , date("d")+7, date("Y")))),
							array('text'=>date("d.m.Y",mktime(0, 0, 0, date("m")  , date("d")+14, date("Y")))),
						),
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$resultstr='Куда "'.$response.'"';
				file_put_contents('chats/'.$chat_id.'.txt', $resultstr,FILE_APPEND);
				$otvet = "Отличный выбор! В какие даты вы хотите отправиться в отдых мечты? Введите по примеру: 04.08.2023";
			}else{
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'Египет'),
							array('text'=>'Турция'),
							array('text'=>'Таиланд'),
						),
						array(
							array('text'=>'ОАЭ'),
							array('text'=>'Куба'),
							array('text'=>'Мальдивы'),
						),
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$otvet = "К сожалению не удалось найти указанное направление, пожалуйста, проверьте правильность введённого направления";
			}
		}
		if((mb_strpos($filecontent, 'Вылет') == false)&&($trig!=1)){
			$trig=1;
			$response = str_replace('.', '/', $mess);
			$resultstr='Вылет "'.$response.'"';
			$keyboard = array(
				'resize_keyboard' => true,
				'keyboard'=>array(
					array(
						array('text'=>'5'),
						array('text'=>'7'),
						array('text'=>'14'),
					),
					array(
						array('text'=>'Найти туры'),
					)
				)
			);
			file_put_contents('chats/'.$chat_id.'.txt', $resultstr,FILE_APPEND);
			$otvet = "Сколько ночей вы проведёте в отпуске? Введите число от 1";
		}
		if((mb_strpos($filecontent, 'Ночей') == false)&&($trig!=1)){
			$trig=1;
			if($mess > 0){
				$resultstr='Ночей "'.$mess.'"';
				file_put_contents('chats/'.$chat_id.'.txt', $resultstr,FILE_APPEND);
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'1'),
							array('text'=>'2'),
							array('text'=>'3'),
						),
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$otvet = "Последний вопрос! Сколько взрослых отправится в отпуск? Введите число :)";
			}else{
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'5'),
							array('text'=>'7'),
							array('text'=>'14'),
						),
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$otvet = "Пожалуйста, проверьте правильность введённого числа оно должно быть больше 0";
			}
		}
		if((mb_strpos($filecontent, 'Людей') == false)&&($trig!=1)){
			$trig=1;
			if($mess > 0){
				$resultstr='Людей "'.$mess.'"';
				file_put_contents('chats/'.$chat_id.'.txt', $resultstr,FILE_APPEND);
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'да'),
							array('text'=>'нет'),
						),
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$fromstart = strpos($filecontent,'"');
				$nowcut = substr($filecontent, $fromstart+1);
				$fromend = strpos($nowcut,'"');
				$from = substr($nowcut,0,$fromend);
				$nowcut = substr($nowcut,$fromend+1);
				$tostart = strpos($nowcut,'"');
				$nowcut = substr($nowcut,$tostart+1);
				$toend = strpos($nowcut,'"');
				$to =substr($nowcut,0,$toend);
				$nowcut = substr($nowcut,$toend+1);
				$atstart = strpos($nowcut, '"');
				$nowcut = substr($nowcut, $atstart+1);
				$atend = strpos($nowcut,'"');
				$at =substr($nowcut,0,$atend);
				$nowcut= substr($nowcut,$atend+1);
				$nightstart = strpos($nowcut,'"');
				$nowcut = substr($nowcut,$nightstart+1);
				$nightend = strpos($nowcut,'"');
				$night =substr($nowcut,0,$nightend);
				$nowcut = substr($nowcut,$nightend+1);
				$adultsstart = strpos($nowcut,'"');
				$nowcut = substr($nowcut,$adultsstart+1);
				$adultsend = strpos($nowcut,'"');
				$adults =substr($nowcut,0,$adultsend);
				$nowcut = substr($nowcut,$adultsend+1);
				$otvet = "".$adults."Будет исполнено! Держите несколько вариантов, подобранных на основе ваших предпочтений:
<a href='".$siteurl."/#module6?action=search&moduleId=".$moduleID."&country=".$to."&city=".$from."&adults=".$adults."&dateFrom=".$at."&dateTo=".$at."&minNights=".$night."&maxNights=".$night."&minHotelRating=0&currency=RUB&tourFormRequiredFields=1&isOnlyCharter=false&isOnlyRegular=false&isOnlyAccommodation=false&isRailwaySupported=false&ticketsIncluded=true'>Ссылка на поиск</a>
Нашли, что искали? да/нет";
				$parse = 'HTML';
				$contacts = file_get_contents('chats/'.$chat_id.'.txt');
			}else{
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'1'),
							array('text'=>'2'),
							array('text'=>'3'),
						),
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$otvet = "Пожалуйста, проверьте правильность введённого числа оно должно быть больше 0";
			}
		}
		if((mb_strpos($filecontent, 'Людей') == true)&&($trig!=1)&&(mb_strpos($filecontent, 'Ok') == false)){
			if(strtolower($mess) == 'найти туры'){
			}else{
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'да'),
							array('text'=>'нет'),
						),
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$otvet = "Не удалось вас понять, пожалуйста, уточните вам удалось найти то что искали? да/нет";
			}
			if(mb_strtolower($mess) == 'Да'){
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$otvet = "Ура! Желаем вам великолепного отдыха!";
			}
			if(mb_strtolower($mess) == 'Нет'){
				file_put_contents('chats/'.$chat_id.'.txt', ' Ok',FILE_APPEND);
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'Свяжитесь'),
						),
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$otvet = "Давайте попробуем ещё раз или вы хотите, чтобы мы с вами связалась?";
			}
		}
		if((mb_strpos($filecontent, 'Ok') == true)&&($trig!=1)){
			if(mb_strtolower($mess) == 'свяжитесь'){
				$keyboard = array(
					'resize_keyboard' => true,
					'keyboard'=>array(
						array(
							array('text'=>'Найти туры'),
						)
					)
				);
				$otvet = "Мы свяжемся с вами в ближайшее время";
			}
		}
	}
}

$response = array(
	'chat_id' => $chat_id,
	'text' => $otvet,
	'parse_mode' => $parse,
	'reply_markup' => json_encode($keyboard)
);
$ch = curl_init('https://api.telegram.org/bot' . $token . '/sendMessage');  
curl_setopt($ch, CURLOPT_POST, 1);  
curl_setopt($ch, CURLOPT_POSTFIELDS, $response);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);
curl_exec($ch);
curl_close($ch);