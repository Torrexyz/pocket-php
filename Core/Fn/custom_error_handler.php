<?php
/** Custom error handler */
function custom_error_handler(int $errno, string $errstr, string $errfile, int $errline): bool {

  if(!(error_reporting() & $errno))
    return false;

  if(defined('PRODUCTION_MODE') ? PRODUCTION_MODE : false)
    return true;

  $errtrace = null;
  $backtrace = array_reverse(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
  
  foreach($backtrace as $index => $track) {
    if(!in_array($track['function'], [__FUNCTION__, 'trigger_error']))
      $errtrace.= '<b style="font-size:0.9em">&gt; ('.($track['line'] ?? null).')'.str_pad('', 3-strlen($track['line'])).' ['.($track['class'] ?? null).($track['type'] ?? null).($track['function'] ?? null).']'.' '.(str_replace(['\\', $_SERVER['DOCUMENT_ROOT']], ['/', null], $track['file'] ?? ''))."</b>\n";

    if(count($backtrace) == $index+1 && isset($track['file']))
      $errtrace.= '<b style="font-size:0.9em">&gt; ('.$errline.')'.(str_pad('', 3-strlen($errline))).' [syntax_error] '.(str_replace(['\\', "{$_SERVER['DOCUMENT_ROOT']}/"], ['/', null], $errfile ?? ''))."</b>\n";
    
    if($track['function'] === 'trigger_error') {
      $errfile = $backtrace[$index-1]['file'];
      $errline = $backtrace[$index-1]['line'];
    }
  }

  $errcode = str_replace('?', '<span>&#63;</span>', file($errfile)[$errline-1]);
  $errfile = str_replace(['\\', $_SERVER['DOCUMENT_ROOT']], ['/', null], $errfile);
  $errtype = match($errno) {
    E_USER_ERROR                    => '<b style="background:#FB5958">Fatal Run-time Error</b>',
    E_NOTICE,     E_USER_NOTICE     => '<b style="background:#0181FF">Run-Time Notice</b>',
    E_WARNING,    E_USER_WARNING    => '<b style="background:#FF8101">Run-Time Warning</b>',
    E_DEPRECATED, E_USER_DEPRECATED => '<b style="background:#8E4544">Run-Time Deprecated</b>',
    default                         => "<b style='background:#FAFAFA;color:#434342'>#{$errno}</b>"
  };

  $errorHandlerStyles = <<<CSS
    .errorHandler {
      background: #D8D8D8;
      border: 1px solid #BDBDBD;
      box-shadow: inset 0 0 15px #BDBDBD;
      border-radius: 5px;
      display: flex;
      flex-direction: column;
      font-family: system-ui;
      margin: 15px auto;
      padding: 10px 15px;
      width: 370px;
      position: relative;
      z-index: 1;
    }
    .errorHandler > h2 {
      background: #BDBDBD;
      border-radius: 5px;
      color: #2F2E2F;
      display: block;
      margin: 5px 0 15px;
      padding: 5px;
      padding-left: 10px;
    }
    .errorHandler > p {
      align-items: center;
      display: inline-flex;
      margin: 0 0 10px;
      width: 100%;
    }
    .errorHandler > p > i {
      display: table;
      font-size: 0.85em;
      text-decoration: underline;
      margin-right: 10px;
      padding-left: 10px;
      width: 22%;
    }
    .errorHandler > p > span {
      align-items: center;
      display: flex;
      width: 78%;
    }
    .errorHandler > p > span > b {
      background: white;
      border-radius: 5px;
      font: bold 1em monospace;
      padding: 5px;
      overflow-x: scroll;
    }
    .errorHandler > p > span > b:last-child:not(:only-child) {
      background: #434342;
      border-radius: 0;
      color: #FAFAFA;
      display: table;
    }
    .errorHandler > code {
      align-items: center;
      background: #434342;
      border-right: 3px solid coral;
      color: #FAFAFA;
      display: flex;
      font-family: monospace;
      margin-top: 5px;
      padding: 5px;
      white-space: pre;
      overflow-x: scroll;
      width: auto;
    }
    .errorHandler > code::-webkit-scrollbar,
    .errorHandler > p > span > b::-webkit-scrollbar {
      display: none;
      -webkit-appearance: none;
    }
  CSS;

  echo <<<HTML
    <notice class="errorHandler">
      <style>{$errorHandlerStyles}</style>
      <h2>Trigger Detected</h2>
      <p>
        <i>Type</i>
        <span style="color:white">{$errtype}</span>
      </p>
      <p>
        <i>Details</i>
        <span><b>{$errstr}</b></span>
      </p>
      <p>
        <i>Backtrace</i>
        <span style="
          align-items: flex-start;
          background: white;
          flex-direction: column;
          white-space: pre;
          overflow-x: scroll;
        ">{$errtrace}</span>
      </p>
      <code>{$errcode}</code>
    </notice>
  HTML;

  return $errno !== E_USER_ERROR;

}
?>
<?php set_error_handler('custom_error_handler') ?>
