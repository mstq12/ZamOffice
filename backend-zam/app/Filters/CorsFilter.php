<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class CorsFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Basic headers CORS
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header('Access-Control-Allow-Credentials: true');

        // Logging ke file
        try {
            $logFile = APPPATH . 'Logs/cors_debug.log';
            $method = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';
            $headers = json_encode(getallheaders(), JSON_PRETTY_PRINT);
            $log = "[" . date('Y-m-d H:i:s') . "] Method: $method" . PHP_EOL . "Headers: $headers" . PHP_EOL . str_repeat('-', 60) . PHP_EOL;
            file_put_contents($logFile, $log, FILE_APPEND);
        } catch (\Throwable $e) {
            // Biarkan kosong agar tidak ganggu eksekusi utama
        }

        // Untuk preflight
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            header("HTTP/1.1 200 OK");
            exit;
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}
