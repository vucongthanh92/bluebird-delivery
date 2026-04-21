# bluebird-delivery

## Overview


## Features

#### Modules
- AdminModule
- AuthManagement
- BusinessManagement
- ChattingManagement
- FareManagement
- Gateways
- ParcelManagement
- PromotionManagement
- ReviewModule
- TransactionManagement
- TripManagement
- UserManagement
- VehicleManagement
- ZoneManagement

## Requirements

- PHP 7.4 or higher
- Laravel 8.x or higher
- Composer
- Node.js and npm
- Redis
- MySQL or compatible database
- Docker

## Installation

#### Clone the repository:
   ```
   git clone
   
   cd bluebird-delivery
   ```


#### Install PHP Macos:
   ```
   brew --version

   brew install php

   php -v
   ```

#### Install Composer and Laravel:
   ```
   curl -sS https://getcomposer.org/installer | php sudo mv composer.phar /usr/local/bin/composer

   composer --version

   composer global require laravel/installer

   export PATH="$PATH:$HOME/.composer/vendor/bin"

   source ~/.zshrc
   ```

#### Install PHP dependencies and JavaScript dependencies:
   ```
   composer install

   npm install
   ```

#### Create a copy of the `.env.example` file and rename it to `.env`:
   ```
   cp .env.dev .env
   ```

#### Configure your database and redis settings in the `.env` file:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_username
   DB_PASSWORD=your_database_password
   
   REDIS_HOST=127.0.0.1
   REDIS_PASSWORD=
   REDIS_PORT=6380
   ```

#### Run database migrations:
   ```
   php artisan migrate
   ```


## Project Structure

```
bluebird-delivery/
├── app/
│   ├── Broadcasting/
│   ├── Console/
│   ├── Enums/
│   ├── Events/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Kernel.php
│   ├── Jobs/
│   ├── Lib/
│   ├── Library/
│   ├── Listeners/
│   ├── Models/
│   ├── Notifications/
│   ├── Providers/
│   ├── Repositories/
│   ├── Traits/
│   ├── WebSockets/
│   └── Services/
├── bootstrap/
├── certificates/
│   ├── live/
│   ├── test/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── installation/
├── Modules/
│   ├── AdminModule/
│   ├── AuthManagement/
│   ├── BusinessManagement/
│   ├── ChattingManagement/
│   ├── FareManagement/
│   ├── Gateways/
│   ├── ParcelManagement/
│   ├── PromotionManagement/
│   ├── ReviewModule/
│   ├── TransactionManagement/
│   ├── TripManagement/
│   ├── UserManagement/
│   ├── VehicleManagement/
│   └── ZoneManagement/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   ├── lang/
│   └── views/
├── routes/
│   ├── api.php
│   ├── channels.php
│   ├── console.php
│   └── web.php
├── storage/
├── tests/
│   ├── Feature
│   ├── Unit
│   └── TestCase.php
├── vendor/
├── .env
├── .env.dev
├── .env.dev-deploy
├── .env.stag
├── .env.testing
├── .htaccess
├── artisan
├── composer.json
├── package.json
├── docker-compose.yaml
├── Dockerfile
├── entrypoint.sh
├── firebase-messaging-sw.js
├── index.php
├── local-start.sh
├── modules_statuses.json
├── server.php
├── webpack.mix.js
└── README.md
```

## Starting the Project Locally

#### With Dockerfile and Docker Composer:

   - we recommend using file docker-compose to install components as database, redis... etc. it ensures that you have all components to launch a laravel application locally. we will update as soon as posible if there are any change to setting or configuration.

   - Let check and make sure two file **Dockerfile** and **docker-compose.yaml** is exist in project folder. Then install docker and docker-compose.

   ```
   docker compose up -d
   ```

#### With base script:
   ```
   ./local-start.sh
   ```

#### Start manually:
   - start Laravel
   ```
   php artisan serve
   ```

   - start queue message
   ```
   php artisan queue:work
   ```
   
   Ensure Redis is running on your local machine. Access the application in your web browser at `http://localhost:8000`.


## Create and Run Test

#### Setup Test Env

- it will use variable in .env to run testing cases. For deployment on environments as dev, if **APP_DEBUG** is true, it will run all unit test otherwise it will skip.

```
APP_DEBUG=true
```



- In .env.testing, it will implement at and when you run unit test at local

```
TEST_DB_CONNECTION=mysql
TEST_DB_HOST=127.0.0.1
TEST_DB_PORT=3307
TEST_DB_DATABASE=test_bluebird_delivery
TEST_DB_USERNAME=
TEST_DB_PASSWORD=

DB_CONNECTION="${TEST_DB_CONNECTION}"
DB_HOST="${TEST_DB_HOST}"
DB_PORT="${TEST_DB_PORT}"
DB_DATABASE="${TEST_DB_DATABASE}"
DB_USERNAME="${TEST_DB_USERNAME}"
DB_PASSWORD="${TEST_DB_PASSWORD}"
```

#### Create file test

- Create Feature file when you want to test a feature, an API, or a full flow. Laravel will launch the test environment as an application.

```
php artisan make:test ExampleTest
```

- Create Unit Test file when you want test a specific function or part of flow. It can be a function in controller, services, helpers or specific modules... etc
```
php artisan make:test ExampleTest --unit
```

#### Run test manually

- Run all with command line of laravel, it will all test cases in both Feature and Unit.

```
php artisan run:test
```

- Run test cases automatically and send notifications to Slack

```
// run with format text
php artisan run:test --format=text

// or unit test with format html, to build report at tests/Report
php artisan run:test --format=html
```

#### Run unit test on codeship
```
php artisan run:test --format=xml
```

#### Update Run Unit Test In ENV ArgoCD
Follow by updated Infra team, we will setup a dockerfile and entrypoint to run unit test in ArgoCD instead of Codeship which will stop working soon.
Some new changed in code:
```
bluebird-delivery/tests/docker/test-dockerfile
bluebird-delivery/tests/argo-test/test-entrypoint.sh
```
To build a image with test dockerfile
```
docker build -f DockerfileTestCI -t test-bluebird:latest .
```
To run docker container with new image
```
docker run --rm -it \
  test-bluebird:latest \
  /bin/bash argo-test/test1.sh
```
Version Test Image:
```

```

## Generate API Document

#### Find endpoint and create API document
```
php artisan scribe:generate
```

#### Access API document on local
```
http://localhost:8000/docs
```

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
