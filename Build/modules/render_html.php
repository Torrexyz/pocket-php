<?php

use PocketUtils\Foldernager;

?>
<?php

/**
 * Returns a string with a hash for versioning a front-end resource
 * @param string $symbolicFileRoute Public symbolic resource: Path _(Back)_ >> Route _(Front)_
 */
function html_assettag_hash(string $symbolicFileRoute, bool $onlyHash = false): ?string {
  $canonicalFilePath = Foldernager::path('public')."{$symbolicFileRoute}";

  if(file_exists($canonicalFilePath)) {
    $publicFileRoute = str_replace(Foldernager::path('public'), '', $canonicalFilePath);
    $fileHash = substr(md5_file($canonicalFilePath), 0, 8);
    return $onlyHash ? $fileHash : "{$publicFileRoute}?v={$fileHash}";
  }
  
  return null;
}

/** Simple javascript code minifier */
function simple_js_minitfy(string $code): string {
  $strings = array();
  $i = 0;
  
  $code = preg_replace_callback('/(["\'`])(?:\\\\.|.)*?\1/', function($matches) use (&$strings, &$i) {
    $strings[$i] = $matches[0];
    return '__STRING_'.($i++).'__';
  }, $code);

  $minify = preg_replace(['/\/\*[\s\S]*?\*\//', '/\/\/.*$/m'], '', $code);
  $minify = preg_replace(['/\s+/', '/\s?([{}()\[\];=+,<>])\s?/'], [' ', '$1'], $minify);
  $minify = trim($minify);

  $minify = preg_replace_callback('/__STRING_(\d+)__/', function($matches) use ($strings) {
    return $strings[$matches[1]];
  }, $minify);

  return $minify;
}

/**
 * Gets contextual `__DOCUMENT_ID__`
 * @param true $getGroup Returns current document group
 * @param false $getGroup Returns current document name
 */
function document_ref(bool $getGroup = true): string|false {
  if(defined('__DOCUMENT_ID__')) {
    return $getGroup ? strcharcut(__DOCUMENT_ID__) : strcharcut(__DOCUMENT_ID__, STRCHARCUT_LEFT);
  } else return false;
}

?>
<?php

/** Sets the language metadata for the html document */
function html_lang(): string {
  return 'es-CO';
}

/** Prints the html header contextual tags */
function html_headbasics(): string {
  $HEAD_TAGS = array(
    
    '<meta charset="UTF-8">',
    '<meta http-equiv="X-UA-Compatible" content="IE=edge">',
    '<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">',
    '<link rel="shortcut icon" href="'.PATH::rsrc()->root.'/favicon.png" type="image/x-icon">',

    # Other tags or scripts

  );

  # Auto-include styles and scripts relatives render route
  if(defined('__DOCUMENT_PATH__')) {

    $doc_style_autoload = str_replace([Foldernager::path('build:views'), '_', '.php'], ['', '-', '.css'], __DOCUMENT_PATH__);
    if(file_exists(Foldernager::path('public:styles').$doc_style_autoload))
      $HEAD_TAGS[] = '<link rel="stylesheet" href="'.html_assettag_hash(PATH::css()->root.$doc_style_autoload).'">';

    $doc_script_autoload = str_replace([Foldernager::path('build:views'), '_', '.php'], ['', '-', '.js'], __DOCUMENT_PATH__);
    if(file_exists(Foldernager::path('public:scripts').$doc_script_autoload))
      $HEAD_TAGS[] = '<script src="'.html_assettag_hash(PATH::js()->root.$doc_script_autoload).'"></script>';
    
  }

  return "\n\t<!--START_HEADBASICS-->\n\t".implode("\n\t", $HEAD_TAGS)."\n\t<!--END_HEADBASICS-->\n\n";
}

/**
 * Dynamic HTML content concatenator
 * @param callable $innerHTML Text string representing the HTML code to be rendered
 * @param bool $styleID Determines whether or not to use the style identifier
 * @param string|null $cssPath Contextual path to the CSS file
 * @param string|null $jsPath Contextual path to the JavaScript file
 */
function html_concat(callable $innerHTML, bool $styleID = true, ?string $cssPath = null, ?string $jsPath = null): void {

  $__FILE__ = str_replace('\\', '/', current(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1))['file']);

  $CONCAT__css  = '/* CSS@[FILE_NOT_DEFINED] */';
  $CONCAT__js   = '// JAVASCRIPT@[FILE_NOT_DEFINED]';
  $CONCAT__name = str_replace('_', '-', pathinfo($__FILE__, PATHINFO_FILENAME));

  $cssPath = is_null($cssPath) ? Foldernager::path('public:styles').str_replace([Foldernager::path('build:views'), '_', '.php'], ['', '-', '.css'], $__FILE__) : $cssPath;
  if(file_exists($cssPath)) {

    $cssGotoPattern = '/GOTO_START(.*?)GOTO_END/s';
    $cssPath = file_get_contents($cssPath);
    $cssIndex = "concat[name={$CONCAT__name}] ";
    preg_match_all($cssGotoPattern, $cssPath, $cssGotoMatches);

    $CONCAT__css = ($styleID ? $cssIndex : null).rtrim(preg_replace(
      ['/}/', '/\/\*.*?\*\//s', $cssGotoPattern],
      ["}\n\t".($styleID ? $cssIndex : null), '', ''],
      str_replace(["\r", "\n"], '', $cssPath)
    ), "\n\t{$cssIndex}")."\n\t".str_replace(["\r", "\n"], '', implode($cssGotoMatches[1]));

  }

  $jsPath = is_null($jsPath) ? Foldernager::path('public:scripts').str_replace([Foldernager::path('build:views'), '_', '.php'], ['', '-', '.js'], $__FILE__) : $jsPath;
  if(file_exists($jsPath)) {
    $CONCAT__js = simple_js_minitfy(file_get_contents($jsPath));
  }

  echo <<<HTML
    \n<!--START_CONCAT-->
    <concat name="{$CONCAT__name}">
      <style>\n\t{$CONCAT__css}\n\t</style>
      <inner>\n
  HTML; $innerHTML();
  echo <<<HTML
      </inner>
      <script>{$CONCAT__js}</script>
    </concat>
    <!--END_CONCAT-->\n
  HTML;
  
}

?>
