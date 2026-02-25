<?php

/** checks the execution platform of the user */
function user_agent_platform(): object {
  $platform = 'desktop';
  
  if(preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', strtolower($_SERVER['HTTP_USER_AGENT'])))
    $platform = 'tablet';
  
  if(preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile)/i', strtolower($_SERVER['HTTP_USER_AGENT'])))
    $platform = 'mobile';
  
  if((strpos(strtolower($_SERVER['HTTP_ACCEPT']),'application/vnd.wap.xhtml+xml') > 0) or ((isset($_SERVER['HTTP_X_WAP_PROFILE']) or isset($_SERVER['HTTP_PROFILE']))))
    $platform = 'mobile';

  if(in_array(strtolower(substr($_SERVER['HTTP_USER_AGENT'], 0, 4)), array(
    'w3c ','acs-','alav','alca','amoi','audi','avan','benq','bird','blac',
    'blaz','brew','cell','cldc','cmd-','dang','doco','eric','hipt','inno',
    'ipaq','java','jigs','kddi','keji','leno','lg-c','lg-d','lg-g','lge-',
    'maui','maxo','midp','mits','mmef','mobi','mot-','moto','mwbp','nec-',
    'newt','noki','palm','pana','pant','phil','play','port','prox',
    'qwap','sage','sams','sany','sch-','sec-','send','seri','sgh-','shar',
    'sie-','siem','smal','smar','sony','sph-','symb','t-mo','teli','tim-',
    'tosh','tsm-','upg1','upsi','vk-v','voda','wap-','wapa','wapi','wapp',
    'wapr','webc','winw','winw','xda ','xda-'
  ))) $platform = 'mobile';
  
  if(strpos(strtolower($_SERVER['HTTP_USER_AGENT']),'opera mini') > 0) {
    $platform = 'mobile';
    if(preg_match('/(tablet|ipad|playbook)|(android(?!.*mobile))/i', strtolower(isset($_SERVER['HTTP_X_OPERAMINI_PHONE_UA']) ? $_SERVER['HTTP_X_OPERAMINI_PHONE_UA'] : (isset($_SERVER['HTTP_DEVICE_STOCK_UA']) ? $_SERVER['HTTP_DEVICE_STOCK_UA'] : ''))))
      $platform = 'tablet';
  }

  return (object) array(
    'isTable'   => $platform === 'table',
    'isMobile'  => $platform === 'mobile',
    'isDesktop' => $platform === 'desktop'
  );
}

/**
 * Dynamic byte converter
 * @return string _Units:_
 * - __B__ (byte)
 * - __KB__ (kilobyte)
 * - __MB__ (megabyte)
 * - __GB__ (gigabyte)
 * - __TB__ (terabyte)
 * - __PB__ (petabyte)
 */
function byte_convert(float $size): string {
  $unit = array('B','KB','MB','GB','TB','PB');
  return @round($size/pow(1024, ($i = floor(log($size, 1024)))), 2)." {$unit[$i]}";
}

?>
