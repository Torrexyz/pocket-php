<?php

namespace PocketUtils;

/** HTTP allowed methods */
interface HttpMethods {
  public const ALL_METHODS   = '*';
  public const GET_METHOD    = 'GET';
  public const POST_METHOD   = 'POST';
  public const PUT_METHOD    = 'PUT';
  public const DELETE_METHOD = 'DELETE';
}

?>
<?php
/** Initializes the `PocketRouter` and sets its environment for routes configuration */
final class PocketRouter implements HttpMethods {

  private const MIDDLEWARE_ROUTE_SEPARATOR = '#';
  private const API_ROUTE_SEPARATOR = '$';
  
  private const MIDDLEWARE_TYPE = 'MIDDLEWARE';
  private const BASIC_TYPE = 'BASIC';
  private const API_TYPE = 'API';
  
  #<><><><><><><><><><>#

  private static array $ROUTES_HISTORY = [];
  private static array $RENDER_SET = [];
  private static bool  $brakeState = false;
  private static bool  $URLqueryState = true;
  
  private static string $routesPath;
  private static string $viewsPath;
  private static string $baseRoute;

  private static string $defaultRedirect;
  private static string $error404Path;
  private static string $error500Path;

  #<><><><><><><><><><>#

  private array $ROUTES = [];
  private array $CONFIGS_BACKUP;

  private string $groupViewsPath;
  private string $groupBaseRoute;
  private string $groupDefaultRedirect;

  private string $groupName;
  private string $execRoute;
  private int    $cursorIndex;

  #<><><><><><><><><><>#
  
  /** __Gets__ or __Sets__ environment `routesPath` */
  public static function routesPath(?string $path = null) {
    if(!isset(static::$routesPath))
      static::$routesPath = "{$_SERVER['DOCUMENT_ROOT']}/routes";

    if(is_null($path)) {
      return static::$routesPath;
    } else { static::$routesPath = $path; }
  }

  /** __Gets__ or __Sets__ environment `viewsPath` */
  public static function viewsPath(?string $path = null) {
    if(!isset(static::$viewsPath))
      static::$viewsPath = $_SERVER['DOCUMENT_ROOT'];

    if(is_null($path)) {
      return static::$viewsPath;
    } else { static::$viewsPath = $path; }
  }

  /** __Gets__ or __Sets__ environment `baseRoute` */
  public static function baseRoute(?string $route = null) {
    if(!isset(static::$baseRoute))
      static::$baseRoute = '';

    if(is_null($route)) {
      return static::$baseRoute;
    } else { static::$baseRoute = $route; }
  }

  /** __Gets__ or __Sets__ environment `defaultRedirect` */
  public static function defaultRedirect(?string $route = null) {
    if(!isset(static::$defaultRedirect))
      static::baseRoute().static::$defaultRedirect = '';

    if(is_null($route)) {
      return static::$defaultRedirect;
    } else { static::$defaultRedirect = static::baseRoute().$route; }
  }

  /** Includes route files coming from `routesPath` */
  public static function loadRoutes(array $routes): array {
    if(!isset(static::$routesPath))
      static::routesPath();

    foreach($routes as $filename) {
      $routePath = static::$routesPath."/{$filename}.php";
      if(file_exists($routePath)) {
        include_once($routePath);
      } else { trigger_error("The routes file <u>{$filename}</u> was not found, check the ".'{$routesPath}', E_USER_WARNING); }
    }
    
    return $routes;
  }

  /**
   * Creates a new routes group environment
   * @param string $name Group name
   * @param array $configs Group settings indexes:
   * - views (*views for change complete path)
   * - base
   * - default
   * @param Closure $env Group context
   * @return callback|void
   */
  public static function createGroup(string $name, array $configs, \Closure $env) {
    if(!isset(static::$ROUTES_HISTORY[$name])) {
      static::$ROUTES_HISTORY[$name] = [];
      return $env(new self($name, $configs));
    } else { trigger_error("Group <u>{$name}</u> could not be created because it already exists", E_USER_ERROR); }
  }

  /** __Gets__ or __Sets__ environment `error404Path` */
  public static function error404Path(?string $route = null) {
    if(!isset(static::$error404Path))
      static::$error404Path = '';

    if(is_null($route)) {
      return static::$error404Path;
    } else { static::$error404Path = $route; }
  }

  /** __Gets__ or __Sets__ environment `error500Path` */
  public static function error500Path(?string $route = null) {
    if(!isset(static::$error500Path))
      static::$error500Path = '';

    if(is_null($route)) {
      return static::$error500Path;
    } else { static::$error500Path = $route; }
  }

  /** __Gets__ environment `ROUTES_HISTORY` */
  public static function getRoutesHistory(): array {
    return static::$ROUTES_HISTORY;
  }

  /** __Gets__ environment `RENDER_SET` */
  public static function getRenderSet(): array {
    return static::$RENDER_SET;
  }

  #<><><><><><><><><><>#

  /** __Sets__ and __Configures__ the group properties */
  public function __construct(string $groupName, array $configs) {

    $this->groupViewsPath = static::viewsPath();
    $this->groupBaseRoute = static::baseRoute();

    $this->groupName   = $groupName;
    $this->execRoute   = '';
    $this->cursorIndex = 0;

    if(isset($configs['*views'])) {
      $this->groupViewsPath = $configs['views'] = $configs['*views'];
      unset($configs['*views']);
    } elseif(isset($configs['views']))
      $this->groupViewsPath.= $configs['views'];

    $this->groupBaseRoute.= $configs['base'] ?? null;
    
    if(isset($configs['default']))
      $this->groupDefaultRedirect = $this->groupBaseRoute.$configs['default'];
    
    $this->CONFIGS_BACKUP['views']   = $this->groupViewsPath ?? null;
    $this->CONFIGS_BACKUP['base']    = $this->groupBaseRoute ?? null;
    $this->CONFIGS_BACKUP['default'] = $this->groupDefaultRedirect ?? null;

    $routeGroupBases = array_map(function($route) {
      return $route[0] ?? null;
    }, static::$ROUTES_HISTORY);

    if(in_array($this->groupBaseRoute() ?: '/', $routeGroupBases))
      trigger_error('The group <u>'.array_search($this->groupBaseRoute() ?: '/', $routeGroupBases).'</u> already has ('.($this->groupBaseRoute() ?: '/').") as base route, you cannot repeat it for <u>$groupName</u>", E_USER_ERROR);

    static::$ROUTES_HISTORY[$groupName][] = $this->groupBaseRoute() ?: '/';

  }

  /**
   * Invokes a notice and stops the router
   * @param string $message Context description
   * @param bool $errorDetail Specifies whether the notice should be verbose
   */
  protected function notice(string $message, bool $errorDetail = true): void {
    $methodTrace = __METHOD__;
    
    print <<<HTML
      <title>$methodTrace</title>
      <div style="
        align-items:    center;
        box-shadow:     0 0 5px gray;
        border-radius:  4px;
        display:        flex;
        flex-direction: column;
        font-family:    monospace;
        font-weight:    bold;
        text-align:     center;
        margin-bottom:  15px;
        padding:        15px 20px 5px 20px;
        max-width:      360px
      ">
        <div style="color:#FF2F2E;text-align:left">
          <center style="font-size:1.2em;margin:5px 0">▼ [{$methodTrace}] ▼</center>
    HTML;

    if($errorDetail) {
      echo 
        "<br>Group : {$this->groupName}".
        '<br>Basee : '.($this->groupBaseRoute() ?: '/').
        '<br>Route : '.(str_replace($this->groupBaseRoute(), '', $this->execRoute)).
        "<br>Index : {$this->cursorIndex}".
        '<br>Views : {DOCUMENT_ROOT}'.(str_replace($_SERVER['DOCUMENT_ROOT'], '', $this->groupViewsPath()))
      ;
    }
    
    static::stopExec();
    exit(<<<HTML
        </div>
        <br>
        <p style="color:#1C1D1D;margin:10px 0 5px;max-width:300px">$message</p>
        <br>
      </div>
    HTML);
  }

  /** __Gets__ current environment request route */
  protected function requestURI(): string {
    $URI = $_SERVER['REQUEST_URI'] ?? '/';
    if(strstr($URI, '?', true))
      $URI = strstr($URI, '?', true);
    return $URI;
  }

  /** __Gets__ current group route coming from the router */
  public function getRoutes(): array {
    return $this->ROUTES[$this->groupName] ?? [];
  }

  /**
   * Creates a new sub group routes from a contextual group
   * @param ?string $groupBaseRoute Sub group context base route
   * @param ?string $groupViewsPath sUB group context views path
   * @param \Closure $env Current group context
   */
  public function subgroup(string $groupBaseRoute, string $groupViewsPath, \Closure $env): void {
    
    if(!is_null($groupBaseRoute))
      $this->groupBaseRoute($groupBaseRoute);
    if(!is_null($groupViewsPath))
      $this->groupViewsPath($groupViewsPath);
    
    $env($this);
    $this->restoreGroupSettings();
  }

  /** __Sets__ or __Gets__ environment `groupViewsPath` */
  public function groupViewsPath(?string $path = null) {
    if(is_null($path)) {
      return $this->groupViewsPath;
    } else { $this->groupViewsPath.= $path; }
  }

  /** __Sets__ or __Gets__ environment `groupBaseRoute` */
  public function groupBaseRoute(?string $route = null) {
    if(is_null($route)) {
      return $this->groupBaseRoute;
    } else { $this->groupBaseRoute.= $route[-1] === '/' ? rtrim($route, '/') : $route; }
  }

  /** Restore group settings with `CONFIGS_BACKUP` */
  public function restoreGroupSettings(): void {

    $this->groupViewsPath = $this->CONFIGS_BACKUP['views'];
    $this->groupBaseRoute = $this->CONFIGS_BACKUP['base'];
    
    if(isset($this->groupDefaultRedirect))
      $this->groupDefaultRedirect = $this->CONFIGS_BACKUP['default'];
  }

  /** Redirects a route to another existing of the context group */
  public function redirect302($route, $redirect): void {
    $route = "{$this->groupBaseRoute()}$route";
    $redirect = "{$this->groupBaseRoute()}$redirect";
    if(in_array($redirect, $this->getRoutes()['GET'] ?? [])) {
      if($this->requestURI() === $route) {
        static::stopExec();
        header("Location: {$redirect}");
      }
    } else { $this->notice("<u>{$redirect}</u> redirect does not exist in <u>{$this->groupName}</u> group <u>GET</u> routes", false); }
  }

  /** Adds content of render for the current route */
  private function addToRenderSet(string $index, array|string|bool $value): void {
    if(!isset(static::$RENDER_SET[$this->execRoute]))
      static::$RENDER_SET[$this->execRoute] = (object) [];
    static::$RENDER_SET[$this->execRoute]->$index = $value;
  }

  #<><><><><><><><><><>#

  /**
   * Creates and process a new group route
   * @param string $route Query route
   * @param string $res Route response as text
   * @param Closure $res Route response as environment
   * @param array|string $methods Request methods
   */
  public function route(string $route, string|\Closure $res, string ...$methods): void {
    
    # ROUTE_FIT
    ['type' => $type, 'route' => $route] = (strstr($route, self::MIDDLEWARE_ROUTE_SEPARATOR, true) !== false) ?
      array(
        'type'  => self::MIDDLEWARE_TYPE,
        'route' => $this->groupBaseRoute().ltrim($route, self::MIDDLEWARE_ROUTE_SEPARATOR)
      ) : array(
        'type'  => self::BASIC_TYPE,
        'route' => $this->groupBaseRoute().$route
      )
    ;

    # ROUTES_HISTORY
    static::$ROUTES_HISTORY[$this->groupName][++$this->cursorIndex] = $this->execRoute = $route;
    
    # CHECK_RESPONSE_TYPE
    $isCallbackResponse = is_callable($res);
    
    # ROUTE_BASIC_STRUCTURE_CHECK
    if($type !== self::MIDDLEWARE_TYPE) {
      if(empty($route))
        $this->notice('The route cannot be empty');
      if($route[0] !== '/')
        $this->notice('The routes must start with (/)');
    } elseif(!$isCallbackResponse) { $this->notice('The middleware response must be a function'); }
    
    # ROUTE_LOGIC
    if(!static::$brakeState) {

      # ROUTE_RENDER_SET
      $this->addToRenderSet('return', $isCallbackResponse ? '(callback)' : '(text)');

      # ROUTE_TYPE
      if($type !== self::MIDDLEWARE_TYPE) {
        if(strstr($route, self::API_ROUTE_SEPARATOR)) {
          $this->addToRenderSet('type', $type = self::API_TYPE);
        } else { $this->addToRenderSet('type', $type); }
      } else { $this->addToRenderSet('type', $type); }

      # ROUTE_METHOD_CHECK
      $methodCheck = false;
      if(count($methods) > 0) {
        foreach($methods as $method) {
          if($method !== self::ALL_METHODS) {

            if($type !== self::MIDDLEWARE_TYPE) {
              if(!in_array($route, $this->getRoutes()[$method] ?? [])) {
                $this->ROUTES[$this->groupName][$method][] = $route;
                $this->addToRenderSet('method', implode('|',$methods));
              } else { $this->notice("The <u>route</u> already exists in this group with the <u>{$method}</u> method"); }
            }
            
          } else {

            if(count($methods) === 1) {
              if(!in_array($route, $this->getRoutes()[self::ALL_METHODS] ?? [])) {
          
                $allMethodsAsString = null;
                $reflectionPocketHttpMethods = new \ReflectionClass(HttpMethods::class);
                
                foreach($reflectionPocketHttpMethods->getConstants() as $constantValue) {
                  if($constantValue !== '*') {
                    $allMethodsAsString.= $constantValue.'|';
                  }
                }
                
                $allMethodsAsString = substr($allMethodsAsString, 0, -1);
                $this->ROUTES[$this->groupName][self::ALL_METHODS][] = $route;
                $this->addToRenderSet('method', "(ALL) $allMethodsAsString");

                if(!$isCallbackResponse)
                  $this->notice('To use any methods with the route the context must be a function');

                $methodCheck = true;
                unset($allMethodsAsString, $reflectionPocketHttpMethods);
      
              } else { $this->notice('The <u>'.($type !== self::MIDDLEWARE_TYPE ? 'route' : 'middlware').'</u> already exists in this group with the <u>ALL</u> method'); }
            } else { $this->notice('You cannot use the <u>ALL</u> method as part of a set of methods'); }

          }
        }
        
        # REAL_ROUTE_METHOD_CHECK
        if(in_array($_SERVER['REQUEST_METHOD'], $methods)) $methodCheck = true;
      }

      # QUERY_ROUTE_CHECK
      $queryRouteCheck = false;
      if($methodCheck) {

        $URL_FRAGMS = array_merge(array_filter(explode('/', $this->requestURI())));
        $ROUTE_FRAGMS = array_merge(array_filter(explode('/', $route)));

        if($type === self::MIDDLEWARE_TYPE) {
          
          if($route !== '/') {
            foreach($ROUTE_FRAGMS as $index => $routeFragm) {
              if($routeFragm !== ($URL_FRAGMS[$index] ?? null)) {
                $queryRouteCheck = false;
                break;
              } else { $queryRouteCheck = true; }
            }
          } else { $queryRouteCheck = true; }

        } else {
         
          if(count($ROUTE_FRAGMS) === count($URL_FRAGMS)) {
            for($i = 0; $i < count($URL_FRAGMS); $i++) {
              if(($type === self::API_TYPE) ? ($ROUTE_FRAGMS[$i][0] !== self::API_ROUTE_SEPARATOR) : true) {
                if(($ROUTE_FRAGMS[$i] ?? null) !== $URL_FRAGMS[$i]) {
                  $queryRouteCheck = false; break;
                } else { $queryRouteCheck = true; }
              } else { $_GET[substr($ROUTE_FRAGMS[$i], 1)] = rawurldecode($URL_FRAGMS[$i]); }
            }
          }

        }
      }
      
      # QUERY_ROUTE_RETURN
      if(static::$URLqueryState && $queryRouteCheck) {
        
        # DISABLE_GROUP_SEARCH_IF_NOT_IS_MIDDLEWARE
        if($type !== self::MIDDLEWARE_TYPE)
          static::$URLqueryState = false;

        # ROUTE_RENDER_SET
        $this->addToRenderSet('groupName', $this->groupName);
        $this->addToRenderSet('index', $this->cursorIndex);
        $this->addToRenderSet('relativeViewsPath', $this->CONFIGS_BACKUP['views']);
        $this->addToRenderSet('absoluteViewsPath', $this->groupViewsPath());
        $this->addToRenderSet('canonicalRoute', $route);

        # FINAL_RETURN
        if($isCallbackResponse) {
          $res($this);
        } else { $this->render($res); }

      } else { unset(static::$RENDER_SET[$route]); }

    }
  }

  /**
   * Creates and process a new group middleware
   * @param string $route Query route
   * @param string $res Route response as text
   * @param Closure $res Route response as environment
   * @param array|string $methods Request methods
   */
  public function middleware(string $route, string|\Closure $res, string ...$methods): void {
    $this->route(self::MIDDLEWARE_ROUTE_SEPARATOR.$route, $res, ...$methods);
  }

  /**
   * Sets a new response render for the context route
   * @param string $res Response as file from views folder
   * @param array $configs Render Options
   */
  public function render(string $res, array $configs = []): void {
    $renderPath = "{$this->groupViewsPath()}/{$res}";

    if(file_exists($renderPath)) {
      if(__FILE__ !== $renderPath) {
        
        if($PARAMS = $configs['params'] ?? []) {
          if(count($PARAMS) > 0 && $_SERVER['REQUEST_METHOD'] === 'GET') {
            foreach($PARAMS as $index => $value)
              $_GET[$index] = $value;
          }
        }

        $this->addToRenderSet('isRenderView', true);
        $this->addToRenderSet('response', $res);
        $this->addToRenderSet('configs', $configs);

      } else { $this->notice('The view file cannot be the root file running the environment'); }
    } else { $this->notice("The view file could not be found ($res)"); }
  }

  /**
   * Sets a new response text for the context route
   * @param string $res Response as text from `route`
   */
  public function sendText(string $res, ?string $contentType = null): void {
    header('Content-Type: '.match($contentType) {
      'JSON'  => 'application/json',
      'XML'   => 'application/xml',
      'PLAIN' => 'text/plain',
      default => 'text/html'
    }.'; charset=utf-8');
    $this->addToRenderSet('isRenderView', false);
    print($res);
  }

  #<><><><><><><><><><>#

  /** Runs queued renders */
  private static function runViews(): void {
    if(count(static::$RENDER_SET) > 0) {
      foreach(static::$RENDER_SET as $VIEW) {

        if($VIEW->isRenderView ?? null && $VIEW->type !== self::MIDDLEWARE_TYPE && !defined('__DOCUMENT_ID_')) {
          $DOCUMENT_ID = strtoupper(ltrim(str_replace([static::viewsPath(), '/'], ['', ':'], $VIEW->relativeViewsPath), ':')).'#';

          foreach(explode('/', str_replace($VIEW->relativeViewsPath, '', $VIEW->absoluteViewsPath)) as $pathFragm) {
            if(!empty($pathFragm))
              $DOCUMENT_ID.= strtoupper($pathFragm).'.';
          }

          $DOCUMENT_ID.= strtoupper(pathinfo($VIEW->response, PATHINFO_FILENAME));
          define('__DOCUMENT_ID__', $DOCUMENT_ID);
          define('__DOCUMENT_PATH__', "{$VIEW->absoluteViewsPath}/{$VIEW->response}");
          define('__DOCUMENT_ROUTE__', str_replace(array_map(function($TItem) { return '$'.$TItem; }, array_keys($_GET)), array_values($_GET), $VIEW->canonicalRoute));

        }

        $SETTGS = $VIEW->configs ?? false;
        if(isset($SETTGS['statusCode'])) http_response_code($SETTGS['statusCode']);
        if(isset($SETTGS['contentType'])) header("Content-Type: {$SETTGS['contentType']}");

        if($VIEW->isRenderView ?? false) {
          include_once("{$VIEW->absoluteViewsPath}/{$VIEW->response}");
        } else { @print($VIEW->response); }

      }
    }
  }

  /** Checks whether a group should be processed by its `groupBaseRoute` by `requestURI()` */
  private function checkGroupBase(): bool {
    
    $URL_FRAGMS  = array_filter(explode('/', $this->requestURI()));
    $BASE_FRAGMS = array_filter(explode('/', $this->groupBaseRoute));

    if(substr_count($this->requestURI(), '/') > substr_count($this->groupBaseRoute, '/')) {
      if(!empty($this->groupBaseRoute)) {
        return empty(array_diff($BASE_FRAGMS, $URL_FRAGMS));
      }
    }

    return false;
  }

  /** Stops the router from running */
  public static function stopExec(): void {
    static::$URLqueryState = false;
    static::$brakeState = true;
  }

  /** Checks if router is stopped */
  public static function isStopped(): bool {
    return static::$brakeState;
  }

  /** Invokes defined 404 error page */
  public static function error404Invoke(): void {
    static::stopExec();
    http_response_code(404);

    if(!empty(static::error404Path()) ? !file_exists(static::error404Path()) : true) {
      print <<<HTML
        <p style="font-family:monospace">Error 404, Page not found<p>
      HTML;
    } else include_once(static::error404Path());
  }

  #<><><><><><><><><><>#

  /** Contextual check and router response */
  public function __destruct() {
    if(!static::$brakeState) {
      if(static::$URLqueryState) {

        if($this->checkGroupBase()) {
          if(in_array($this->groupDefaultRedirect ?? null, $this->getRoutes()['GET'] ?? [])) {
            static::stopExec();
            header("Location: {$this->groupDefaultRedirect}");
          } else static::error404Invoke();
        }

      } else {
        static::stopExec();
        static::runViews();
      }
    }
  }

  public function __call($name, $args) {
    trigger_error("<u>{$name}</u> function does not exist", E_USER_WARNING);
    static::stopExec();
  }

  public static function __callStatic($name, $args) {
    trigger_error("<u>{$name}</u> static function does not exist", E_USER_WARNING);
    static::stopExec();
  }
  
}

/*<><><><><><><><><><>*/

register_shutdown_function(function() {
  if(!PocketRouter::isStopped()) {
    if(!empty(PocketRouter::defaultRedirect())) {
      header('Location: '.PocketRouter::defaultRedirect());
    } else { PocketRouter::error404Invoke(); }
  }
});

?>
