<?php

namespace PocketUtils;

?>
<?php
/** Upgrade and Extension of Methods for Files or Folders */
final class FilesPlus {

  public const FILE_WRITE_TOTAL_LINE = 0;
  public const FILE_WRITE_LEFT_LINE = -1;
  public const FILE_WRITE_RIGHT_LINE = 1;

  /*<><><><><><><><><><>*/

  /**
   * Gets the contents of a folder by deleting the stubs
   * @param string $path Directory Path
   * @param bool $force If is __true__, always returns an array
   */
  public static function scandir(string $path, bool $force = true): array|false {
    if(!is_file($path)) {
      if(file_exists($path)) {

        $DIR = array_diff(scandir($path), array('..', '.'));
        
        usort($DIR, function($a, $b) use ($path) {
          return filectime("{$path}/{$b}") <=> filectime("{$path}/{$a}");
        });
        
        if(count($DIR) > 0)
          return $DIR;

      } return $force ? [] : false;
    } else { trigger_error('{$path} has to be a folder', E_USER_ERROR); }
  }

  /** Native __file__ function using the `FILE_IGNORE_NEW_LINES` and `FILE_SKIP_EMPTY_LINES` flags and __file_exists__ function */
  public static function file(string $path): array|false {
    if(file_exists($path)) {
      if(is_file($path)) {
        return file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
      } else { trigger_error('{$path} has to be a file', E_USER_ERROR); }
    } else { return false; }
  }

  /**
   * Rewrites a line of a file
   * @param string $filename File Path
   * @param int $line Numeric position of the line
   * @param string $data Line Content
   * @param int $flag Rewrite direction
   */
  public static function file_write_line(string $filename, int $line, string $data, int $flag = self::FILE_WRITE_TOTAL_LINE): bool {
    if(file_exists($filename) ? is_writable($filename) : false) {
      if($FILE = @file($filename) ?? false) {
        if($FILE[$line] ?? false) {
    
          $FILE[$line] = match($flag) {
            self::FILE_WRITE_LEFT_LINE  => $data.$FILE[$line],
            self::FILE_WRITE_TOTAL_LINE => $data.PHP_EOL,
            self::FILE_WRITE_RIGHT_LINE => trim($FILE[$line]).$data.PHP_EOL,
            default => false
          }; return boolval(file_put_contents($filename, implode($FILE)));
    
        }
      }
    } else { trigger_error('{$filename} not writable', E_USER_ERROR); }
    return false;
  }

  /** Native __file_put_contents__ function using the `FILE_APPEND` and `LOCK_EX` flags */
  public static function file_put_contents(string $filename, string $data): int|false {
    if(file_exists($filename) ? is_writable($filename) : true) {
      return file_put_contents($filename, $data.PHP_EOL, FILE_APPEND | LOCK_EX);
    } else { trigger_error('{$filename} not writable', E_USER_ERROR); }
  }

  /** Recursive folder deletion */
  public static function delete_directory($dir_path) {
    if(!$dir_handler = @opendir($dir_path))
      return;

    while(($filename = readdir($dir_handler)) !== false) {
      if($filename != '.' && $filename != '..') {
        $subpath = "{$dir_path}/{$filename}";
        if(!@unlink($subpath))
          static::delete_directory($subpath);
      }
    }

    closedir($dir_handler);
    @rmdir($dir_path);
  }

}
?>
