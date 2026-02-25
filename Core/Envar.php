<?php

namespace PocketUtils;

?>
<?php
/** Processes `.env` Files As Environment Variables */
final class Envar {

  /** Loads all environment variables from a folder */
  public static function load(string $folderPath) {
    if(file_exists($folderPath)) {
      foreach(FilesPlus::scandir(Foldernager::path('build:env')) as $envFile) {
        if(pathinfo($envFile, PATHINFO_EXTENSION) === 'env')
          Envar::decode("{$folderPath}/{$envFile}");
      }        
    } else { trigger_error('The env folder path could not be loaded', E_USER_ERROR); }
  }

  private static function typeCasting(): array {
    return array(
      'string' => function(string $value): string {
        return $value;
      },
      'int' => function(string $value, string $name, string $filename): int {
        if($value != intval($value)) {
          trigger_error("In ($filename) in the variable ($name) the value does not correspond to a integer data type", E_USER_ERROR);
        } else { return (int) $value; }
      },
      'float' => function(string $value, string $name, string $filename): float {
        if($value != floatval($value)) {
          trigger_error("In ($filename) in the variable ($name) the value does not correspond to a decimal data type", E_USER_ERROR);
        } else { return (float) $value; }
      },
      'bool' => function(string $value, string $name, string $filename): bool {
        return match(strtoupper($value)) {
          'TRUE'  => true,
          'FALSE' => false,
          default => trigger_error("In ($filename) in the variable ($name) the value does not correspond to a boolean data type", E_USER_ERROR)
        };
      }
    );
  }

  /** Parses and decodes an .env file for use in the environment */
  private static function decode(string $envFile): void {
    if(is_file($envFile)) {
      if(pathinfo($envFile, PATHINFO_EXTENSION) === 'env') {

        foreach(file($envFile) as $index => $line) {
          $line = trim($line);

          if(!empty($line) ? $line[0] !== '#' : false) {
            $VAR = explode('=', str_replace(' ', '', $line), 2);

            if(($type = strstr($VAR[0], ':')) !== false) {

              $name = explode(':', $VAR[0])[0];
              $value = $VAR[1];

              if(array_key_exists($type = ltrim($type, ':'), static::typeCasting())) {
                $_ENV[$name] = static::typeCasting()[$type]($value, $name, pathinfo($envFile, PATHINFO_BASENAME)) ?? null;
              } else { trigger_error("In (".pathinfo($envFile, PATHINFO_BASENAME).") in the variable ($name) the type does not correspond to a valid type casting", E_USER_ERROR); }

            } elseif(count($VAR) == 2) {

              if(!empty($VAR[0])) {
                $_ENV[$VAR[0]] = $VAR[1];
              } else { trigger_error('In ('.pathinfo($envFile, PATHINFO_BASENAME).') in the line ('.($index+1).') the variable cannot be empty', E_USER_ERROR); }

            }

          }
        }

      }
    }
  }
 
}
?>
