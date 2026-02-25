<?php

use PocketUtils\PocketRouter;
use PocketUtils\HttpMethods;

?>
<?php PocketRouter::createGroup('_MAIN_', [], function($CONTEXT) {

  $CONTEXT->route('/index',
    'index.php',
  HttpMethods::GET_METHOD);

}); ?>
