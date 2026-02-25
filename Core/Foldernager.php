<?php

namespace PocketUtils;

?>
<?php
/** Root Folder Manager */
final class Foldernager {

  const BUILD_FOLDER  = '/Build';
  const CORE_BUILD    = '/Core';
  const DATA_FOLDER   = '/Data';
  const SRC_FOLDER    = self::BUILD_FOLDER.'/src';
  const VIEWS_FOLDER  = self::SRC_FOLDER.'/views';
  const PUBLIC_FOLDER = self::SRC_FOLDER.'/public';

  /**
   * @param string $target _All reference name in lower case, for example_ `build:router`
   * - __build__ + dir : (env, meta, modules, routes, src, views, public, tests, vendor)
   * - __build__ + file : (consts, path, router)
   * - __core__ + dir : (fn)
   * - __public__ + dir : (ajax, resources, scripts, styles)
   * - __data__
   */
  public static function path(string $target): string {
    return $_SERVER['DOCUMENT_ROOT'].match($target) {
      'build'         => self::BUILD_FOLDER,
      'build:env'     => self::BUILD_FOLDER.'/env',
      'build:meta'    => self::BUILD_FOLDER.'/meta',
      'build:modules' => self::BUILD_FOLDER.'/modules',
      'build:routes'  => self::BUILD_FOLDER.'/routes',
      'build:src'     => self::SRC_FOLDER,
      'build:views'   => self::VIEWS_FOLDER,
      'build:public'  => self::PUBLIC_FOLDER,
      'build:tests'   => self::BUILD_FOLDER.'/tests',
      'build:vendor'  => self::BUILD_FOLDER.'/vendor',
      'build:consts'  => self::BUILD_FOLDER.'/consts.php',
      'build:path'    => self::BUILD_FOLDER.'/path.php',
      'build:router'  => self::BUILD_FOLDER.'/router.php',
      'public'           => self::PUBLIC_FOLDER,
      'public:ajax'      => self::PUBLIC_FOLDER.'/ajax',
      'public:resources' => self::PUBLIC_FOLDER.'/resources',
      'public:scripts'   => self::PUBLIC_FOLDER.'/scripts',
      'public:styles'    => self::PUBLIC_FOLDER.'/styles',
      'core'    => self::CORE_BUILD,
      'core:fn' => self::CORE_BUILD.'/Fn',
      'data'    => self::DATA_FOLDER,
      default => trigger_error('{$target} not found', E_USER_ERROR)
    };
  }

  /*<><><><><><><><><><>*/

  /** Build-Folders Check */
  private static function buildsFolder(): void {
    if(!file_exists(self::path('build'))) {
      mkdir(self::path('build'));
      self::buildsFolder();
    } else {
      foreach(array(
        'env'     => self::path('build:env'),
        'meta'    => self::path('build:meta'),
        'modules' => self::path('build:modules'),
        'routes'  => self::path('build:routes'),
        'src'     => self::path('build:src'),
        'public'  => self::path('build:public'),
        'views'   => self::path('build:views'),
        'tests'   => self::path('build:tests'),
        'vendor'  => self::path('build:vendor'),
        'consts'  => self::path('build:consts'),
        'path'    => self::path('build:path'),
        'router'  => self::path('build:router'),
      ) as $path) {
        if(!file_exists($path)) {
          if(!isset(pathinfo($path)['extension'])) {
            mkdir($path);
          } else touch($path);
        }
      }
    }
  }

  /** Public-Folders Check */
  private static function publicFolders(): void {
    if(!file_exists(self::path('public'))) {
      mkdir(self::path('public'));
      self::publicFolders();
    } else {
      foreach(array(
        'ajax'      => self::path('public:ajax'),
        'resources' => self::path('public:resources'),
        'scripts'   => self::path('public:scripts'),
        'styles'    => self::path('public:styles')
      ) as $folder) { if(!file_exists($folder)) mkdir($folder); }
    }
  }

  /** Data-Folder Check */
  private static function dataFolder(): void {
    if(!file_exists(self::path('data')))
      mkdir(self::path('data'));
  }

  /*<><><><><><><><><><>*/

  /** Initializes a check of the root folders and files */
  public static function checkRootFolders(): void {
    self::buildsFolder();
    self::publicFolders();
    self::dataFolder();
  }

}
?>
