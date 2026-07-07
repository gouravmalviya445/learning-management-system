<?php
session_start();
require_once 'config/database.php';
require_once 'app/helpers/functions.php';

// Simple autoloader
spl_autoload_register(function ($class_name) {
    if (file_exists('app/controllers/' . $class_name . '.php')) {
        require_once 'app/controllers/' . $class_name . '.php';
    } elseif (file_exists('app/models/' . $class_name . '.php')) {
        require_once 'app/models/' . $class_name . '.php';
    }
});

// Simple Router
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$script_dirname = dirname($_SERVER['SCRIPT_NAME']);
if ($script_dirname !== '/' && $script_dirname !== '\\') {
    if (strpos($request_uri, $script_dirname) === 0) {
        $request_uri = substr($request_uri, strlen($script_dirname));
    }
}
if ($request_uri == '' || $request_uri == 'index.php') {
    $request_uri = '/';
}

$routes = [
    '/' => ['controller' => 'AuthController', 'method' => 'index'],
    '/login' => ['controller' => 'AuthController', 'method' => 'login'],
    '/register' => ['controller' => 'AuthController', 'method' => 'register'],
    '/logout' => ['controller' => 'AuthController', 'method' => 'logout'],
    '/forgot-password' => ['controller' => 'AuthController', 'method' => 'forgotPassword'],
    '/reset-password' => ['controller' => 'AuthController', 'method' => 'resetPassword'],
    
    // Admin routes
    '/admin/dashboard' => ['controller' => 'AdminController', 'method' => 'dashboard'],
    '/admin/users' => ['controller' => 'AdminController', 'method' => 'users'],
    '/admin/users/create' => ['controller' => 'AdminController', 'method' => 'createUser'],
    '/admin/users/edit' => ['controller' => 'AdminController', 'method' => 'editUser'],
    '/admin/users/delete' => ['controller' => 'AdminController', 'method' => 'deleteUser'],
    '/admin/courses' => ['controller' => 'AdminController', 'method' => 'courses'],
    '/admin/courses/delete' => ['controller' => 'AdminController', 'method' => 'deleteCourse'],
    '/admin/categories' => ['controller' => 'AdminController', 'method' => 'categories'],
    '/admin/categories/create' => ['controller' => 'AdminController', 'method' => 'createCategory'],
    '/admin/categories/delete' => ['controller' => 'AdminController', 'method' => 'deleteCategory'],
    '/admin/enrollments' => ['controller' => 'AdminController', 'method' => 'enrollments'],
    '/admin/settings' => ['controller' => 'AdminController', 'method' => 'settings'],
    
    // Instructor routes
    '/instructor/dashboard' => ['controller' => 'InstructorController', 'method' => 'dashboard'],
    '/instructor/courses' => ['controller' => 'InstructorController', 'method' => 'courses'],
    '/instructor/courses/create' => ['controller' => 'InstructorController', 'method' => 'createCourse'],
    '/instructor/courses/delete' => ['controller' => 'InstructorController', 'method' => 'deleteCourse'],
    '/instructor/modules' => ['controller' => 'InstructorController', 'method' => 'modules'],
    '/instructor/modules/create' => ['controller' => 'InstructorController', 'method' => 'createModule'],
    '/instructor/modules/delete' => ['controller' => 'InstructorController', 'method' => 'deleteModule'],
    '/instructor/lessons' => ['controller' => 'InstructorController', 'method' => 'lessons'],
    '/instructor/lessons/create' => ['controller' => 'InstructorController', 'method' => 'createLesson'],
    '/instructor/lessons/delete' => ['controller' => 'InstructorController', 'method' => 'deleteLesson'],
    
    // Student routes
    '/student/dashboard' => ['controller' => 'StudentController', 'method' => 'dashboard'],
    '/student/courses' => ['controller' => 'StudentController', 'method' => 'courses'],
    '/student/course' => ['controller' => 'StudentController', 'method' => 'courseDetails'],
    '/student/lesson' => ['controller' => 'StudentController', 'method' => 'viewLesson'],
    '/student/lesson/complete' => ['controller' => 'StudentController', 'method' => 'completeLesson'],
];

if (array_key_exists($request_uri, $routes)) {
    $route = $routes[$request_uri];
    $controllerName = $route['controller'];
    $methodName = $route['method'];
    
    $controller = new $controllerName();
    $controller->$methodName();
} else {
    http_response_code(404);
    echo "<h1>404 Not Found</h1><p>Route: " . sanitize($request_uri) . "</p>";
}
