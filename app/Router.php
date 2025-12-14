<?php
class Router {
private array $get = [];
private array $post = [];

public function get(string $path, callable $h){ $this->get[$path] = $h; }
public function post(string $path, callable $h){ $this->post[$path] = $h; }

public function dispatch(): void {
$route = $_GET['r'] ?? 'home';
$method = $_SERVER['REQUEST_METHOD'];
$map = $method === 'POST' ? $this->post : $this->get;
if (isset($map[$route])) { $map[$route](); return; }
http_response_code(404); echo "Route not found";
}
}
