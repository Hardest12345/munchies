<?php
class Router {
    private $routes = [];
    private $params = [];
    private $notFoundCallback;
    private $basePath = '';

    public function __construct($basePath = '') {
        $this->basePath = rtrim($basePath, '/');
    }

    public function add($route, $callback, $method = 'GET') {
        $route = ltrim($route, '/');
        $this->routes[] = [
            'route' => $route,
            'callback' => $callback,
            'method' => strtoupper($method)
        ];
    }

    public function get($route, $callback) {
        $this->add($route, $callback, 'GET');
    }

    public function setNotFound($callback) {
        $this->notFoundCallback = $callback;
    }

    public function run() {
        // Dapatkan URL dari query string
        $url = isset($_GET['url']) ? $_GET['url'] : '';
        
        // Jika tidak ada parameter url, parse dari REQUEST_URI
        if (empty($url)) {
            $requestUri = $_SERVER['REQUEST_URI'];
            $scriptName = $_SERVER['SCRIPT_NAME'];
            
            // Hapus script name dan base path dari URI
            $url = str_replace($scriptName, '', $requestUri);
            $url = str_replace('/munchiesv2', '', $url);
            $url = strtok($url, '?');
            $url = ltrim($url, '/');
        }
        
        // Bersihkan URL
        $url = trim($url, '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);
        
        // Split URL
        $urlParts = empty($url) ? [] : explode('/', $url);
        $requestMethod = $_SERVER['REQUEST_METHOD'];

        // Debug (hapus setelah selesai)
        // echo "<!-- Debug: URL='$url', Method='$requestMethod' -->\n";

        foreach ($this->routes as $route) {
            $routePath = $route['route'];
            $routeParts = empty($routePath) ? [] : explode('/', $routePath);
            
            // Cek method
            if ($route['method'] !== $requestMethod && $route['method'] !== 'ANY') {
                continue;
            }

            // Cek jumlah segment
            if (count($urlParts) !== count($routeParts)) {
                continue;
            }

            $params = [];
            $match = true;

            for ($i = 0; $i < count($routeParts); $i++) {
                if (preg_match('/^{(.+)}$/', $routeParts[$i], $matches)) {
                    $params[$matches[1]] = $urlParts[$i];
                } elseif ($routeParts[$i] !== $urlParts[$i]) {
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
                return true;
            }
        }

        $this->handleNotFound();
        return false;
    }

    private function handleNotFound() {
        if ($this->notFoundCallback) {
            call_user_func($this->notFoundCallback);
        } else {
            header("HTTP/1.0 404 Not Found");
            echo "<h1>404 - Halaman tidak ditemukan</h1>";
        }
    }

    private function callController($controllerString, $params = []) {
        list($controllerName, $method) = explode('@', $controllerString);
        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                if (method_exists($controller, $method)) {
                    call_user_func_array([$controller, $method], $params);
                }
            }
        }
    }
}
?>