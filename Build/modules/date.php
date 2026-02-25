<?php

/**
 * Calculates a date based on increments or decrements of time
 * @param string $criteria Textual increase; examples:
 * * +1 hour
 * * +2 weeks
 * * +5 days
 * @param string $date Input date
 * @param string $format Output date format
 */
function date_calculator(string $criteria, string $date, string $format = 'Y-m-d H:i:s'): string {
  return date($format, strtotime($criteria, strtotime($date)));
}

/** Gets the current datetime */
function get_datetime(): string {
  return date('Y-m-d H:i:s');
}

/** Returns an array data of the current date */
function get_dateset(): array {
  return array(
    'timestamp' => strtotime('now'),
    'year'   => date('Y'),
    'month'  => date('m'),
    'day'    => date('d'),
    'hour24' => date('H'),
    'hour12' => date('h'),
    'minute' => date('i'),
    'second' => date('s'),
    'period' => date('A')
  );
}

/** Translates into Spanish the numerical code of a month */
function textual_month(?int $reference = null): string|false {
  return match($reference ?? intval(date('m'))) {
    1 => 'Enero',
    2 => 'Febrero',
    3 => 'Marzo',
    4 => 'Abril',
    5 => 'Mayo',
    6 => 'Junio',
    7 => 'Julio',
    8 => 'Agosto',
    9 => 'Septiembre',
    10 => 'Octubre',
    11 => 'Noviembre',
    12 => 'Diciembre',
    default => false
  };
}

/** Translates into Spanish the numerical code of a day */
function textual_day(?int $reference = null): string|false {
  return match($reference ?? intval(date('N'))) {
    1 => 'Lunes',
    2 => 'Martes',
    3 => 'Miercoles',
    4 => 'Jueves',
    5 => 'Viernes',
    6 => 'Sabado',
    7 => 'Domingo',
    default => false
  };
}

?>
