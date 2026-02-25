<?php

const STRCHARCUT_LEFT  = 'L';
const STRCHARCUT_RIGHT = 'R';
/**
 * Cuts a string at a specified direction based on a matching character
 * @param string $input Evaluation string 
 * @param string $cut Cut orientation, `indexes`
 * * __left__ or __L__
 * * __right__ or __R__
 * @param string $separator Char separator criteria
 */
function strcharcut(string $input, string $cut = STRCHARCUT_RIGHT, string $separator = '#'): ?string {
  return match($cut) {
    'left',  'L' => trim(strstr($input, $separator) ?? '', $separator),
    'right', 'R' => strstr($input, $separator, true) ?? '',
    default => null
  };
}

/** Removes empty spaces from a string */
function strvoid(string $input): string {
  return str_replace(' ', '', $input);
}

/** Combination of functions `ucwords` and `strtolower` in addition to replacing specific characters with empty spaces */
function ucwords_plus(string $string, array $separators = ['_']): string {
  return ucwords(strtolower(str_replace($separators, ' ', $string)));
}

/** `number_format` function in a recurrent format */
function number_format_plus(float $num): string {
  return number_format($num, 0, ',', '.');
}

/** `sprintf` function but with arguments passed in an array */
function sprintf_array(string $format, array $values): string {
  return call_user_func_array('sprintf', array_merge((array) $format, $values));
}

/** Determines if something is empty or not to return null */
function nullval(mixed $input): ?string {
  return empty($input) ? null : $input;
}

?>
