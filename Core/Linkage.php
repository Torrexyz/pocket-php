<?php

namespace PocketUtils;

?>
<?php
/** Data Link For Contextual Environment */
final class Linkage {

  /** Gets connection settings for database */
  public static function dbconnConfig(): object {
    return (object) array(
      'server'   => $_ENV['DB__SERVER'],
      'name'     => $_ENV['DB__NAME'],
      'user'     => $_ENV['DB__USER'],
      'password' => $_ENV['DB__PASSWORD']
    );
  }

}
?>
