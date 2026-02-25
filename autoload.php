<?php

use PocketUtils\Foldernager,
    PocketUtils\FilesPlus,
    PocketUtils\Envar;

?>
<?php

# Core Class Register
spl_autoload_register(function($className): void {
  $path = "{$_SERVER['DOCUMENT_ROOT']}/".str_replace(
    ['\\', 'PocketUtils'],
    ['/', 'Core'],
    "{$className}.php"
  );
  if(file_exists($path))
    require_once($path);
});

# Root Folders Checking
Foldernager::checkRootFolders();

# Get Core Functions
if(file_exists(Foldernager::path('core:fn'))) {
  foreach(FilesPlus::scandir(Foldernager::path('core:fn')) as $Fn)
    require_once(Foldernager::path('core:fn')."/{$Fn}");
  unset($Fn);
}

# Load Environment .env Files
Envar::load(Foldernager::path('build:env'));

# Get Main Constanst File
if(file_exists(Foldernager::path('build:consts')))
  require_once(Foldernager::path('build:consts'));

# Get Routing Controller File
if(file_exists(Foldernager::path('build:path')))
  require_once(Foldernager::path('build:path'));

?>
