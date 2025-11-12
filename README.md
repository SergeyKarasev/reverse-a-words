# reverse-a-words
### docker
сбилдить и поднять docker контейнер с php сервисом `docker compose up -d`  
зайти в консоль php сервиса `docker compose exec -it php bash`  
### index.php
приложение запускается только в командной строке.  
приложение работает только с первым аргументом.  
при выполнении `php index.php "Test"` результатом будет
```
original string(4) "Test"
  result string(4) "Tset"
```
### Test.php
перед запуском тестов выполнить `composer install` для установки phpunit  
для запуска тестов выполнить `vendor/bin/phpunit Test.php`