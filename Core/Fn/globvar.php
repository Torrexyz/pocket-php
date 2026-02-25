<?php

/** Sets a global variable */
function setvar(string $varName, mixed $value): void {
  if(isset($GLOBALS[$varName]) ? is_array(getvar($varName)) : false) {
    if(!is_array($value)) {
      $GLOBALS[$varName][] = $value;
    } else { $GLOBALS[$varName][key($value)] = current($value); }
  } else { $GLOBALS[$varName] = $value; }
}

/** Gets a global variable */
function getvar(?string $varName = null): mixed {
  return !is_null($varName) ? ($GLOBALS[$varName] ?? null) : $GLOBALS;
}

?>
