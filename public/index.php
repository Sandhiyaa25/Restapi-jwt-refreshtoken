<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/config.php';
Config::load();

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Router.php';

require_once __DIR__ . '/../app/helpers/Response.php';
require_once __DIR__ . '/../app/helpers/JWT.php';

require_once __DIR__ . '/../app/middleware/JsonMiddleware.php';
require_once __DIR__ . '/../app/middleware/AuthMiddleware.php';

require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Patient.php';

require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/PatientController.php';

$router = new Router();


$router->globalMiddleware([JsonMiddleware::class, 'handle']);



// Health check
$router->get('/', function($request) {
    Response::success([
        'api' => 'REST API with JWT Authentication',
        'version' => '1.0.0',
        'status' => 'running'
    ], 'API is running');
});


$router->post('/api/register', [AuthController::class, 'register']);
$router->post('/api/login', [AuthController::class, 'login']);

$router->post('/api/refresh', [AuthController::class, 'refresh']);
$router->get('/api/me', [AuthController::class, 'me'])
       ->middleware([AuthMiddleware::class, 'handle']);

// Patient routes
$router->get('/api/patients', [PatientController::class, 'index'])
       ->middleware([AuthMiddleware::class, 'handle']);

$router->get('/api/patients/{id}', [PatientController::class, 'show'])
       ->middleware([AuthMiddleware::class, 'handle']);

$router->post('/api/patients', [PatientController::class, 'store'])
       ->middleware([AuthMiddleware::class, 'handle']);

$router->put('/api/patients/{id}', [PatientController::class, 'update'])
       ->middleware([AuthMiddleware::class, 'handle']);

$router->patch('/api/patients/{id}', [PatientController::class, 'patch'])
       ->middleware([AuthMiddleware::class, 'handle']);

$router->delete('/api/patients/{id}', [PatientController::class, 'destroy'])
       ->middleware([AuthMiddleware::class, 'handle']);

$router->dispatch();