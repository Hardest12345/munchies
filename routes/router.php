<?php
class Router {
    private $routes = [];
    private $params = [];
    private $notFoundCallback;

    public function add($route, $callback, $method = 'GET') {
        $this->routes[] = [
            'route' => $route,
            'callback' => $callback,
            'method' => strtoupper($method)
        ];
    }

    public function get($route, $callback) {
        $this->add($route, $callback, 'GET');
    }

    public function post($route, $callback) {
        $this->add($route, $callback, 'POST');
    }

    public function put($route, $callback) {
        $this->add($route, $callback, 'PUT');
    }

    public function delete($route, $callback) {
        $this->add($route, $callback, 'DELETE');
    }

    public function setNotFound($callback) {
        $this->notFoundCallback = $callback;
    }

    public function run() {
        $url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
        $url = filter_var($url, FILTER_SANITIZE_URL);
        $urlParts = explode('/', $url);

        $requestMethod = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            $routeParts = explode('/', trim($route['route'], '/'));
            
            // Cek method HTTP
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            // Cek jumlah segment
            if (count($urlParts) !== count($routeParts)) {
                continue;
            }

            $params = [];
            $match = true;

            for ($i = 0; $i < count($routeParts); $i++) {
                // Jika parameter (diawali dengan {})
                if (preg_match('/^{(.+)}$/', $routeParts[$i], $matches)) {
                    $params[$matches[1]] = $urlParts[$i];
                } 
                // Jika bukan parameter, harus sama persis
                elseif ($routeParts[$i] !== $urlParts[$i]) {
                    $match = false;
                    break;
                }
            }

            if ($match) {
                $this->params = $params;
                
                if (is_callable($route['callback'])) {
                    call_user_func_array($route['callback'], $params);
                } elseif (is_string($route['callback'])) {
                    $this->callController($route['callback'], $params);
                }
                return;
            }
        }

        // 404 Not Found
        if ($this->notFoundCallback) {
            call_user_func($this->notFoundCallback);
        } else {
            header("HTTP/1.0 404 Not Found");
            echo "404 - Halaman tidak ditemukan";
        }
    }

    private function callController($controllerString, $params = []) {
        list($controllerName, $method) = explode('@', $controllerString);
        
        $controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                
                if (method_exists($controller, $method)) {
                    call_user_func_array([$controller, $method], $params);
                } else {
                    die("Method $method tidak ditemukan di controller $controllerName");
                }
            } else {
                die("Class $controllerName tidak ditemukan");
            }
        } else {
            die("Controller file $controllerFile tidak ditemukan");
        }
    }

    public function getParams() {
        return $this->params;
    }
}
?>