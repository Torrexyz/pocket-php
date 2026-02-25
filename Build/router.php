<?php

use PocketUtils\PocketRouter;
use PocketUtils\Foldernager;

?>
<?php

PocketRouter::routesPath(
  Foldernager::path('build:routes')
);

#PocketRouter::baseRoute(
#  '/toplevel'
#);

PocketRouter::viewsPath(
  Foldernager::path('build:views')
);

PocketRouter::loadRoutes(['main']);

?>
