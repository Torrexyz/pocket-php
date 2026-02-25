<?php

/** Generates a random string especially useful for naming files */
function strandomizer(int $limit = 16): string {
  return rtrim(strtr(base64_encode(random_bytes($limit)), '+/', '-_'), '=');
}

/** Converts a char to its ASCII equivalent within the range of [a-z][A-Z][0-9] */
function ascii_translator(string $char): int|false {
  return preg_match('/^[a-zA-Z0-9]+$/', $char) ? ord($char) : false;
}

/**
 * Generates a random string
 * @param int $length String size
 * @param string $base Characters range
 * @param string $reference Initial string id
 */
function random_id(int $length, string $base, string $reference = ''): string {
  for($i = 0; $i < $length; $i++) {
    $reference .= $base[rand(0,strlen($base)-1)];
  } return $reference;
}

/**
 * Generates a random string without repeating a set
 * @param int $length String size
 * @param string $base Characters
 * @param array $restriction Strings that should not be repeated
 */
function plus_id(int $length, string $base, array $restriction): string|false {
  $loop_limit = 1000000;
  for($i = 0; $i < $loop_limit+1; $i++) {
    $id = random_id($length, $base);
    if(!in_array($id, $restriction)) return $id;
  } return false;
}

/** Transforms a string to its ASCII equivalent */
function ascii_encrypt(string $string): string|false {
  $ASCII = array();
  for($i = 0; $i < strlen($string); $i++) {
    $char = ascii_translator($string[$i]);
    if($char) {
      $ASCII[] = $char;
    } else { return false; }
  } return implode('', $ASCII);
}

/**
 * Generates a string based on the consecutive characters of the data as a reference, as a sandwich of them
 * @param array $data Input reference
 * @param bool $strict Sets whether the number of characters in each reference should be equal
 * @param string $pad String that fills in the missing spaces of the process of the reference
 */
function layer_id(array $data, bool $strict = true, string $pad = 'x'): string|false|null {
  if(count($data) >= 2) {

    if($strict) {

      for($i = 0; $i < count($data); $i++) {
        if(isset($data[$i+1])) {
          if(strlen($data[$i]) != strlen($data[$i+1])) return false;
        } else { if(strlen($data[$i]) != strlen($data[$i-1])) return false; }
      } $loop = strlen(current($data));

    } else {

      $loop = '';
      foreach ($data as $id) {
        if(strlen($id) > strlen($loop)) $loop = $id;
      } $loop = strlen($loop);

    }

    $coding = null;
    for($i = 0; $i < $loop; $i++) {
      foreach($data as $id) {
        $coding.= $id[$i] ?? $pad;
      }
    }

    return $coding;
  } else { return null; }
}

?>
