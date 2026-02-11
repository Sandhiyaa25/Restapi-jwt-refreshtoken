<?php
class Router {
    private $routes = [];
    private $middlewares = [];

   public function get($uri, $callback): self {
    $this->addRoute('GET', $uri, $callback);
    return $this;
}

public function post($uri, $callback): self {
    $this->addRoute('POST', $uri, $callback);
    return $this;
}

public function put($uri, $callback): self {
    $this->addRoute('PUT', $uri, $callback);
    return $this;
}

public function patch($uri, $callback) {
    $this->addRoute('PATCH', $uri, $callback);
    return $this;
}

public function delete($uri, $callback): self {
    $this->addRoute('DELETE', $uri, $callback);
    return $this;
}


    private function addRoute($method, $uri, $callback) {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'callback' => $callback,
            'middlewares' => []
        ];
    }

    
    public function middleware($middleware): self {
    $lastIndex = count($this->routes) - 1;
    if ($lastIndex >= 0) {
        $this->routes[$lastIndex]['middlewares'][] = $middleware;
    }
    return $this;
}

  
public function globalMiddleware($middleware): self {
    $this->middlewares[] = $middleware;
    return $this;
}
   
   
public function dispatch(): void {
         $request = [];
        $method = $_SERVER['REQUEST_METHOD'];
      $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$basePath = '/restapi_jwt/public';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

      
        $request = [];
        foreach ($this->middlewares as $middleware) {
           $request = call_user_func($middleware, $request);

        }

        // Find matching route
        foreach ($this->routes as $route) {
            if ($this->matchRoute($route, $method, $uri, $params)) {
                // Execute route-specific middlewares
                foreach ($route['middlewares'] as $middleware) {
                    // $request = $middleware($request);
                    $request = call_user_func($middleware, $request);

                }

                // Execute callback
                if (is_array($route['callback'])) {
                    [$controller, $action] = $route['callback'];
                    $controllerInstance = new $controller();
                    call_user_func_array([$controllerInstance, $action], array_merge([$request], $params));
                } else {
                    call_user_func_array($route['callback'], array_merge([$request], $params));
                }
                return;
            }
        }

        // 404 Not Found
        Response::error('Route not found', 404);
    }

   
    private function matchRoute($route, $method, $uri, &$params) {
        $params = [];

        if ($route['method'] !== $method) {
            return false;
        }

        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $route['uri']);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $uri, $matches)) {
            array_shift($matches); 
            $params = $matches;
            return true;
        }

        return false;
    }
}