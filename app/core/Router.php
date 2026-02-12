<?php
/**
 * Router Class
 * Simple routing system untuk handle URL mapping
 */

class Router
{
    private $controller = 'AuthController';
    private $method = 'login';
    private $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // DEBUG
        error_log("Parsed URL: " . print_r($url, true));
        error_log("Default controller: " . $this->controller);
        error_log("Default method: " . $this->method);

        // Check controller only if URL is not empty
        if (!empty($url) && isset($url[0]) && file_exists(__DIR__ . '/../controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
            error_log("Controller changed to: " . $this->controller);

            // Reset method to 'index' when controller changes
            $this->method = 'index';
        }

        // Require controller file
        require_once __DIR__ . '/../controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller;

        // Check method
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
                error_log("Method changed to: " . $this->method);
            }
        }

        error_log("Final controller: " . get_class($this->controller));
        error_log("Final method: " . $this->method);

        // Get params
        $this->params = $url ? array_values($url) : [];

        // Call controller method with params
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * Parse URL
     */
    private function parseUrl()
    {
        if (isset($_GET['url'])) {
            $url = explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
            // Remove empty elements
            $url = array_filter($url, function ($value) {
                return $value !== '';
            });
            // Re-index array
            return array_values($url);
        }
        return [];
    }
}
