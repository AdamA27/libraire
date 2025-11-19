<?php
namespace App\Core;
use PDO, PDOException;
final class Database {
  private static ?PDO $pdo = null;
  public static function pdo(): PDO {
    if (!self::$pdo) {
      $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET;
      $opt = [ PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC ];
      try { self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $opt); }
      catch(PDOException $e){ if(APP_DEBUG) throw $e; die('DB error'); }
    }
    return self::$pdo;
  }
  public static function exists(string $table, int $id): bool {
    $sql = "SELECT 1 FROM {$table} WHERE id = :id LIMIT 1";
    $st  = self::pdo()->prepare($sql);
    $st->execute(['id'=>$id]);
    return (bool)$st->fetchColumn();
  }
}
