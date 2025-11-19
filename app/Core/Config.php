<?php
namespace App\Core;
final class Config {
  public static function init(): void {
    defined('DB_HOST') || define('DB_HOST','127.0.0.1');
    defined('DB_NAME') || define('DB_NAME','library_oop');
    defined('DB_USER') || define('DB_USER','root');
    defined('DB_PASS') || define('DB_PASS','Chat12345!@30');
    defined('DB_CHARSET') || define('DB_CHARSET','utf8mb4');
    defined('APP_DEBUG') || define('APP_DEBUG',true);
  }
}
