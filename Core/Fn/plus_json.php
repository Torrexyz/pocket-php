<?php

/** Native _json_encode_ function using `JSON_NUMERIC_CHECK` flags */
function json_encode_plus(array $data): string|false {
  return json_encode($data, JSON_NUMERIC_CHECK);
}

?>
