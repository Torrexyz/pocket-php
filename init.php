<?php

/** @var bool Production Mode Status */
const PRODUCTION_MODE = false;

/** @var string Cookie Session Name */
const COOKIE_SESSION_NAME = 'PHPSESSID';

/** @var int Max Session Duration (+6 months in seconds) */
const MAX_SESSION_DURATION = 15552000;

?>
<?php

error_reporting(E_ALL);

ini_set('log_errors', 'On');
ini_set('error_log', "{$_SERVER['DOCUMENT_ROOT']}/error.log");
ini_set('display_errors', !PRODUCTION_MODE ? 'On' : 'Off');
ini_set('display_startup_errors', !PRODUCTION_MODE ? 'On' : 'Off');

ini_set('session.cookie_lifetime', MAX_SESSION_DURATION);
ini_set('session.name', COOKIE_SESSION_NAME);

ini_set('max_execution_time', 180);
ini_set('date.timezone', 'America/Bogota');

session_set_cookie_params([
  'path'     => '/',
  'secure'   => PRODUCTION_MODE,
  'httponly' => true,
  'samesite' => 'Strict'
]);

?>
<?php

# AUTOLOAD_SCRIPT_INKOVE >> #
require_once('autoload.php');
# <<<<<<<<<<<<<<<<<<<<<<<<< #

# ROUTER_CONTROLLER_INVOKE >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>> #
require_once(PocketUtils\Foldernager::path('build:router'));
# <<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<< #

?>
