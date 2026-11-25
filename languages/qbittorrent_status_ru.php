<?php
$dictionary=array(
'QBITTORRENT_STATUS_ENDPOINT'=>'Адрес API',
'QBITTORRENT_STATUS_METHOD'=>'HTTP-метод',
'QBITTORRENT_STATUS_TOKEN'=>'Токен доступа',
'QBITTORRENT_STATUS_REGION'=>'Регион / маршрут',
'QBITTORRENT_STATUS_TRACKING'=>'Номер отправления',
'QBITTORRENT_STATUS_PAYLOAD'=>'Шаблон POST-запроса',
'QBITTORRENT_STATUS_HINT'=>'Локальный модуль. Данные не отправляются, пока сценарий не вызовет api().',
'QBITTORRENT_STATUS_LAST'=>'Последний результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}