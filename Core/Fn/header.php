<?php

/** Backend redirect using header */
function redirect(string $route = 'refresh'): void {
  if($route === 'refresh')
    $route = $_SERVER['REQUEST_URI'];
  header("Location: $route");
  exit(0);
}

?>
