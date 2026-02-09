<?php

/**
 * Router Class
 * Handles route registration and dispatching
 */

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

    /**
     * Add route to routes array
     */
    private function addRoute($method, $uri, $callback) {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'callback' => $callback,
            'middlewares' => []
        ];
    }

    /**
     * Apply middleware to the last registered route
     */
    // public function middleware($middleware) {
    //     $lastIndex = count($this->routes) - 1;
    //     if ($lastIndex >= 0) {
    //         $this->routes[$lastIndex]['middlewares'][] = $middleware;
    //     }
    //     return $this;
    // }
    public function middleware($middleware): self {
    $lastIndex = count($this->routes) - 1;
    if ($lastIndex >= 0) {
        $this->routes[$lastIndex]['middlewares'][] = $middleware;
    }
    return $this;
}

    /**
     * Apply global middleware
     */
    // public function globalMiddleware($middleware) {
    //     $this->middlewares[] = $middleware;
    //     return $this;
    // }
public function globalMiddleware($middleware): self {
    $this->middlewares[] = $middleware;
    return $this;
}
    /**
     * Dispatch the request
     * 
     */
   
    /** @var array $request */
   

    public function dispatch(): void {
         $request = [];
        $method = $_SERVER['REQUEST_METHOD'];
        // $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove project folder path
$basePath = '/restapi_jwt/public';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

        
        // Remove trailing slash
        $uri = rtrim($uri, '/');
        if ($uri === '') {
            $uri = '/';
        }

        // Execute global middlewares
        $request = [];
        foreach ($this->middlewares as $middleware) {
            // $request = $middleware($request);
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

    /**
     * Match route pattern
     */
    private function matchRoute($route, $method, $uri, &$params) {
        $params = [];

        if ($route['method'] !== $method) {
            return false;
        }

        // Convert route pattern to regex
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $route['uri']);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $uri, $matches)) {
            array_shift($matches); // Remove full match
            $params = $matches;
            return true;
        }

        return false;
    }
}