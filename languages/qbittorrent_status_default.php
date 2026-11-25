<?php
$dictionary=array(
'QBITTORRENT_STATUS_ENDPOINT'=>'API endpoint',
'QBITTORRENT_STATUS_METHOD'=>'HTTP method',
'QBITTORRENT_STATUS_TOKEN'=>'Access token',
'QBITTORRENT_STATUS_REGION'=>'Region / route',
'QBITTORRENT_STATUS_TRACKING'=>'Tracking number',
'QBITTORRENT_STATUS_PAYLOAD'=>'POST payload template',
'QBITTORRENT_STATUS_HINT'=>'Local-first module. No data leaves the system until api() is called.',
'QBITTORRENT_STATUS_LAST'=>'Last result'
);
foreach($dictionary as $k=>$v){if(!defined('LANG_'.$k))define('LANG_'.$k,$v);}