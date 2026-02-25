<?php

namespace PocketUtils;

?>
<?php
/** Dynamic Path Generator */
class Pathing {

  protected const BUILD_ROOT  = 1;
  protected const DATA_ROOT   = 2;
  protected const PUBLIC_ROOT = 3;

  public function __construct() {
    if(!defined('PUBLIC_HTML'))
      trigger_error('const:[PUBLIC_HTML] not defined', E_USER_ERROR);
    if(!defined('DATA_PATH'))
      trigger_error('const:[DATA_PATH] not defined', E_USER_ERROR);
  }

  #<><><><><><><><><><>#

  /**
   * Gets the base path of the level
   * @param parent::const $level
   */
  protected static function root(int $level): string|null {
    return match($level) {
      self::BUILD_ROOT  => Foldernager::path('build'),
      self::DATA_ROOT   => DATA_PATH,
      self::PUBLIC_ROOT => PUBLIC_HTML,
      default => null
    };
  }

  /**
   * Creates a new routing scheme
   * @param array $guide Paths branching pattern
   * @param array $guide _index:_`@reroot` ; Subdirective to __modify__ to the context root path of the submap
   * @param array $guide _index:_`@root` ; Subdirective to __add__ to the context root path of the submap
   */
  protected static function scheme(array $guide): object {
    if(count($guide) == 1 ? is_array(current($guide)) : false) {

      $map['root'] = key($guide);
      $root = key($guide) !== '/' ? key($guide) : null;

      foreach(current($guide) as $key => $value) {
        if(is_array($value)) {
          $map[$key] = self::mapping($value, "{$root}/{$key}");
        } else { $map[!is_string($key) ? $value : $key] = "{$root}/{$value}"; }
      }

    } else { trigger_error('The first {$guide} dimension should only have one level as root path', E_USER_ERROR); }
    return array_to_object($map ?? []);
  }

  /**
   * Path mapping and assignment to contextual schema
   * @param array $guide Target contextual map
   * @param string|null $root Base inherited path base
   */
  private static function mapping(array $guide, ?string $root = null): array {
    if(is_array($guide)) {

      $map['root'] = $guide['root'] = $root;

      if(isset($guide['@reroot'])) {
        $map['root'] = $root = "/{$guide['@reroot']}";
        unset($guide['@reroot']);
      }

      if(isset($guide['@root']))
        $map['root'] = $root.= "/{$guide['@root']}";
      
      foreach($guide as $key => $value) {
        if(in_array('@root', [$key, $value])) continue;
        if($key !== 'root') {
          if(is_array($value)) {
            $map[$key] = self::mapping($value, "{$root}/{$key}");
          } else { $map[!is_string($key) ? $value : $key] = "{$root}/{$value}"; }
        }
      }
      
      return $map;
    } else { return $guide; }
  }

  #<><><><><><><><><><>#

  /** Gets all registered routes */
  public static function getAll(): object {
    try {
      foreach(array_diff(get_class_methods(static::class), get_class_methods(self::class)) as $routes) {
        if(strlen($routes) > 2) {
          if(substr($routes, 0, 2) === '__') continue;
        } $PRINT[$routes] = @(static::class)::$routes() ?? [];
      } return (object) ($PRINT ?? []);
    } catch (\Throwable $th) { trigger_error($th->getMessage(), E_USER_ERROR); }
  }

}
?>
