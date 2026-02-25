<?php

use PocketUtils\Pathing;
use PocketUtils\Foldernager;

?>
<?php
/** Local System of _(Path + Rout)ing_ */
final class PATH extends Pathing {

  /**
   * `Routes` for the __ajax__ requests
   * @return object `Indexes:`
   * - __root__
   */
  public static function ajax(): object {
    return parent::scheme([
      parent::root(parent::PUBLIC_ROOT).'ajax' => array()
    ]);
  }

  /**
   * `Routes` for the __rsrc__ content
   * @return object `Indexes:`
   * - __root__
   */
  public static function rsrc(): object {
    return parent::scheme([
      parent::root(parent::PUBLIC_ROOT).'resources' => array()
    ]);
  }

  /**
   * `Routes` for the __javascript__ files
   * @return object `Indexes:`
   * - __root__
   */
  public static function js(): object {
    return parent::scheme([
      parent::root(parent::PUBLIC_ROOT).'scripts' => array()
    ]);
  }

  /**
   * `Routes` for the __css__ files
   * @return object `Indexes:`
   * - __root__
   */
  public static function css(): object {
    return parent::scheme([
      parent::root(parent::PUBLIC_ROOT).'styles' => array()
    ]);
  }

  #<><><><><><><><><><>#

  /**
   * `Paths` for the __meta__ content
   * @return object `Indexes:`
   * - __root__
   */
  public static function meta(): object {
    return parent::scheme([
      Foldernager::path('build:meta') => array()
    ]);
  }

  /**
   * `Paths` for the __data__ content
   * @return object `Indexes:`
   * - __root__
   */
  public static function data(): object {
    return parent::scheme([
      parent::root(self::DATA_ROOT) => array()
    ]);
  }
  
}
?>
