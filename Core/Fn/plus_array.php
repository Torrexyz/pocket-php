<?php

/** Creates an array with respect to a string in an object access format like javascript */
function array_ladder(string $guideKey, mixed $evalValue): array {
  $indexes   = array_filter(explode(".", $guideKey));
  $ladder    = [];
  $push_eval = 'array(';

  for($i = 1; $i < count($indexes)+1; $i++)
    $push_eval.= ('"'.$indexes[$i-1].'"').'=>'.(($i==count($indexes))?($evalValue):('array(')).'';
  $push_eval = str_pad($push_eval, strlen($push_eval)+($i-1), ')');

  eval('$ladder='.$push_eval.';');
  return $ladder;
}

/** Removes values from an array and reset the numeric indexes */
function array_remove(array $array, mixed $some = ''): array {
  foreach($array as $key => $value)
    if($value === $some) unset($array[$key]);
  return array_merge($array, []);
}

/** Converts an array to an object */
function array_to_object(array $input): object {
  return json_decode(json_encode($input));
}

/** Converts an object to an array */
function object_to_array(object $input): array {
  return json_decode(json_encode($input), true);
}

?>
