<?php

namespace PocketUtils;

?>
<?php
/** Module Import Manager */
final class Modulink {

  private static array $MODULES_TRACK = array('summon'=>[], 'track'=>[]);

  /** Returns a record of all modules called */
  public static function get_invoked_modules(): array {
    return static::$MODULES_TRACK;
  }

  /*<><><><><><><><><><>*/

  /**
   * Calls one or multiple modules dynamically
   * @param string $reference _Ways of calling modules:_
   * - __Folder__ : *$FolderName
   * - __Single__ : $moduleName
   * - __Sequence__ : $moduleName, $moduleName, ...
   */
  public static function get(string ...$reference): void {
    $MODULES = [];

    foreach(str_replace('.', '/', $reference) as $module) {
      if(is_string($module)) {
        if(($module[0] ?? null) === '*') {
          foreach(FilesPlus::scandir(Foldernager::path('build:modules').'/'.substr($module, 1)) as $file) {
            if(pathinfo($file, PATHINFO_FILENAME) !== 'main')
              $MODULES[] = ltrim($module, '*').'/'.pathinfo($file, PATHINFO_FILENAME);
          } unset($file);
        } else { $MODULES[] = $module; }
      }
    }
    
    if(count($MODULES) > 0) {
      foreach($MODULES as $module) {
        if(!in_array($module, static::get_invoked_modules()['summon']) ? true : $module[0] === '*') {
          if(file_exists($path = Foldernager::path('build:modules')."/{$module}.php")) {
            static::$MODULES_TRACK['summon'][] = $module;
            static::$MODULES_TRACK['track'][$module] = ltrim(debug_backtrace()[0]['file'] ?? 'undefined', __DIR__);
            require_once($path);
          } else { trigger_error("Module <u>{$module}</u> not found", E_USER_ERROR); }
        } else { static::$MODULES_TRACK['summon'][] = "{$module} (repeated)"; }
      }
    }
  }

}
?>
