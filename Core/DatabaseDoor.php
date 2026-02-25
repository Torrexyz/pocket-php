<?php

namespace PocketUtils;

?>
<?php
/** PDO connection interface interceptor class */
final class PocketPDO extends \PDO {

  public function __construct(string $dsn, ?string $username = null, ?string $password = null, array $options = []) {
    parent::__construct($dsn, $username, $password, $options);
  }

  public function prepare(string $query, array $options = []): \PDOStatement|false {
    array_push(DatabaseDoor::$QUERY_HISTORY, $query);
    return parent::prepare($query, $options);
  }

}
?>
<?php
/** Creates a new door to the MySQL database with PDO */
final class DatabaseDoor {
  
  public    ?object $CONN   = null;
  protected ?object $config = null;
  protected bool    $status = false;
  protected string  $notice = '';

  public static int   $connCount = 0;
  public static array $QUERY_HISTORY = [];

  public function __construct() {
    $this->config = (object) [];
    $this->status = false;
    $this->notice = '[WAITING_INITIAL_CONFIG...]';
  }

  #<><><><><><><><><><>#

  /**
   * Sets current connection settings
   * @param object $config Connection indexes:
   * - server
   * - name
   * - user
   * - password
   */
  public function setConfig(object $config): void {
    $this->config->server   = $config->server   ?? null;
    $this->config->name     = $config->name     ?? null;
    $this->config->user     = $config->user     ?? null;
    $this->config->password = $config->password ?? null;
    $this->notice = '[WAITING_FOR_ATTEMPT_TO_START_THE_CONNECTION...]';
  }

  /** Opens the current connection with the previous configuration */
  public function open(): void {
    $DSN = "mysql:host={$this->config->server};dbname={$this->config->name}";
    try {
      
      $this->CONN   = new PocketPDO($DSN, $this->config->user, $this->config->password);
      $this->status = true;
      $this->notice = '[DATABASE_CONNECTION_SUCCESSFUL]';
      static::$connCount++;
      unset($_ENV['DB__SERVER'], $_ENV['DB__NAME'], $_ENV['DB__USER'], $_ENV['DB__PASSWORD']);

    } catch (\PDOException $error) {
      $this->CONN   = null;
      $this->status = false;
      $this->notice = $error->getMessage();
    }
  }

  /** Closes the current connection */
  public function close(): void {
    $this->CONN   = null;
    $this->status = true;
    $this->notice = '[DATABASE_CONNECTION_CLOSED]';
    static::$connCount--;
  }

  /** Renders in HTML the connection state in a stylized way */
  public function check(): void {
    $styles = '
      border:          1px solid;
      border-radius:   10px;
      display:         flex;
      flex-direction:  column;
      font-family:     monospace;
      justify-content: center;
      padding:         10px 20px;
      width:           max-content;
    ';

    $notice = "
      <title>DATABASE CHECK</title>
      ".(!$this->status ? $this->notice : null)."
      <div style='{$styles}'>
        <h3 style='text-align:center'>Database Connection</h3>
    ";

    foreach($this->config as $key => $value)
      $notice.= "<p style='margin:5px'># <u>{$key}</u> => [{$value}]</p>";

    $notice.=
        '<h4 style="text-align:center">CONN-STATUS<br>
          <span style="color: '.($this->status ? 'green">(TRUE)' : 'red">(FALSE)').'
          </span>
        </h4>
      </div>
      <br>
    ';

    exit("<p style='font-style:oblique'>{$notice}<p>");
  }

  /** Gets current database connection status */
  public function getStatus(): bool {
    return $this->status;
  }

  #<><><><><><><><><><>#

  /**
   * Inserts a new row into a table of the database
   * @param PDO $CONN PDO connection to the database
   * @param string $table Query table name
   * @param array $columns Statement columns
   * @param array $values Statement values
   * @param null &$lastRowId Sets __lastInsertId__ to the variable passed by reference
   */
  public static function insertInto(\PDO $CONN, string $table, array $columns, array $values, &$lastRowId = null): bool {
    if(count($columns) > 0 ? (count($columns) !== count($values)) : true)
      return false;
    $statement = sprintf_array("INSERT INTO %s(%s) VALUES (%s)", [$table, '`'.implode('`,`', $columns).'`', rtrim(str_pad('', count($values)*2, '?,'), ',')]);
    
    $QUERY = $CONN->prepare($statement);
    $commit_state = $QUERY->execute(array_values($values));

    $lastRowId = $CONN->lastInsertId();
    return $commit_state;
  }

  /**
   * Selects rows into a table of the database
   * @param PDO $CONN PDO connection to the database
   * @param string $table Query table name
   * @param array $columns Columns selection
   * @param string $where Query condition
   * @param string $complex Statement complement
   */
  public static function select(\PDO $CONN, string $table, array|string $columns = '*', ?string $where = null, ?string $complex = null): array {
    if(is_array($columns))
      $columns = '`'.implode('`, `', $columns).'`';

    if(!is_null($where))
      $where = "WHERE {$where}";

    $statement = "SELECT {$columns} FROM {$table} {$where} {$complex}";
    $QUERY = $CONN->prepare($statement);
    $QUERY->execute();

    return $QUERY->fetchAll(\PDO::FETCH_ASSOC);
  }

  /**
   * Updates a cell into a table of the database
   * @param PDO $CONN PDO connection to the database
   * @param string $table Query table name
   * @param string $column Column selection
   * @param string $value Statement value
   * @param string $where Query condition
   */
  public static function update(\PDO $CONN, string $table, string $column, string $value, string $where): ?bool {
    $statement = "UPDATE $table SET `$column` = '$value' WHERE $where";
    $QUERY = $CONN->prepare($statement);
    return !is_null($QUERY->execute()) ? $QUERY->rowCount() > 0 : null;
  }

  /**
   * Deletes a row into a table of the database
   * @param PDO $CONN PDO connection to the database
   * @param string $table Query table name
   * @param string $where Query condition
   */
  public static function delete(\PDO $CONN, string $table, string $where): ?bool {
    $statement = "DELETE FROM $table WHERE $where";
    $QUERY = $CONN->prepare($statement);
    return !is_null($QUERY->execute()) ? $QUERY->rowCount() > 0 : null;
  }

}
?>
