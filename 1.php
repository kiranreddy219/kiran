<?php

use Tests\Support\Helper\DateTimeManipulations;

spl_autoload_register(function ($class_name) {
    include $class_name . '.php';
});


$date = new \DateTime('2024-01-01 10:00:00');
DateTimeManipulations::getWebTime();
// $dateObject->setDevDate($date);

// use Tests\Support\Helper\echoToConsole;
// use Tests\Support\Helper\globalVars;
// use Tests\Support\Helper\Logging\Notifications;
use Tests\Support\Helper\systemFunctions;
// use Tests\Support\Page\Acceptance\APIfunctions;

// Notifications::sendMessageInTelegram('<b>Black text on dark green background</b>');

// echo "";
// echo "\033[30m \033[42m black text on dark green background \033[0m" . PHP_EOL;
// echo "\033[37m \033[42m white text on dark green background \033[0m" . PHP_EOL;

// //echo all possible text color combinations on all green backgrounds with the given format: "\033[3Xm \033[4Ym text \033[0m"
// for ($i = 30; $i <= 37; $i++) {
//     for ($j = 42; $j <= 46; $j++) {
//         echo "033[" . $i . "m 033[" . $j . "m black text on dark green background 033[0m \n";
//         echo "\033[" . $i . "m \033[" . $j . "m black text on dark green background \033[0m\n";
//     }
// }
// Loop through Unicode values for emojis (U+1F600 to U+1FAFF)
// for ($i = 0x1F600; $i <= 0x1FAFF; $i++) {
//     // Convert the Unicode value to a UTF-8 character
//     echo html_entity_decode('&#x' . dechex($i) . ';');
//     echo '  ';
// }

// $datetimeAndIDprefix = '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d+Z \d+ /';
// $errorMessageShort = "2025-06-21T07:31:39.751110Z 14 [Warning] [MY-013360] [Server] Plugin mysql_native_password reported: 'mysql_native_password' is deprecated and will be removed in a future release. Please use caching_sha2_password instead";
// $errorMessageShort = preg_replace(
//     pattern: $datetimeAndIDprefix,
//     replacement: '',
//     subject: $errorMessageShort
// );
// echo $errorMessageShort;


// try {
//     $takeOwnership = 'takeown /f C:\Windows\System32\wuaueng.dll /a';
//     systemFunctions::runWithAdminRights($takeOwnership);

//     $fullRights = 'icacls C:\Windows\System32\wuaueng.dll /grant test:F';
//     systemFunctions::runWithAdminRights($fullRights);

//     $batFile = globalVars::get_GITFolder() . '\\LoanDB-Test\\rename_wuaueng.bat';
//     $cmd = 'powershell -Command "Start-Process cmd -ArgumentList \'/c ""' . $batFile . '""\' -Verb RunAs"';
//     exec($cmd, $output, $return_var);

//     echoToConsole::info('Renamed WU dll file successfully');
// } catch (\Throwable $th) {
//     echoToConsole::error('failed to rename WU dll files: ' . $th->getMessage());
//     //throw $th;
// }

// $api = new APIfunctions();
// $api->bankSyncToMySQL();

// $sf = new systemFunctions;
// $sf->runPowerShellScriptNew('tests\env.acceptance\disableWindowsUpdate1.ps1');