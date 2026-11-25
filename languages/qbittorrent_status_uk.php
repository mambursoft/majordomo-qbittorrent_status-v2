<?php
$dictionary=array(
'QBITTORRENT_STATUS_ENDPOINT'=>'Адреса API',
'QBITTORRENT_STATUS_METHOD'=>'HTTP-метод',
'QBITTORRENT_STATUS_TOKEN'=>'Токен доступу',
'QBITTORRENT_STATUS_REGION'=>'Регіон / маршрут',
'QBITTORRENT_STATUS_TRACKING'=>'Номер відправлення',
'QBITTORRENT_STATUS_PAYLOAD'=>'Шаблон POST-запиту',
'QBITTORRENT_STATUS_HINT'=>'Локальний модуль. Дані не надсилаються, доки сценарій не викличе api().',
'QBITTORRENT_STATUS_LAST'=>'Останній результат'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}