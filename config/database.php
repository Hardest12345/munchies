<?php
require_once __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;

class Database {

    private $client;
    private $url;
    private $key;
    private $storageUrl;
    private $storageClient;

    public function __construct() {

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
        $dotenv->load();

        $this->url = $_ENV['SUPABASE_URL'] . "/rest/v1/";
        $this->key = $_ENV['SUPABASE_KEY'];
        $this->storageUrl = $_ENV['SUPABASE_URL'] . "/storage/v1/";

        $this->client = new Client([
            'base_uri' => $this->url,
            'headers' => [
                'apikey' => $this->key,
                'Authorization' => 'Bearer ' . $this->key,
                'Content-Type' => 'application/json'
            ]
        ]);

        // Client khusus untuk storage
        $this->storageClient = new Client([
            'base_uri' => $this->storageUrl,
            'headers' => [
                'apikey' => $this->key,
                'Authorization' => 'Bearer ' . $this->key
            ]
        ]);
    }

    public function select($table, $where = [], $order = null) {

        $url = $table;
        $params = [];

        // WHERE
        if (!empty($where)) {
            foreach ($where as $column => $value) {
                $params[] = $column . '=eq.' . $value;
            }
        }

        // ORDER
        if ($order) {
            $params[] = 'order=' . $order;
        }

        if (!empty($params)) {
            $url .= '?' . implode('&', $params);
        }

        $response = $this->client->get($url);
        return json_decode($response->getBody(), true);
    }

    public function insert($table, $data) {
        $response = $this->client->post($table, [
            'headers' => [
                'Prefer' => 'return=representation'
            ],
            'json' => $data
        ]);

        return json_decode($response->getBody(), true);
    }

    public function delete($table, $column, $value) {

        $response = $this->client->delete(
            $table . '?' . $column . '=eq.' . $value,
            [
                'headers' => [
                    'Prefer' => 'return=minimal'
                ]
            ]
        );

        return $response->getStatusCode() == 204 || $response->getStatusCode() == 200;
    }
    
    public function update($table, $data, $where) {
        try {
            $column = array_key_first($where);
            $value = $where[$column];
            
            // Hapus created_at dari data update jika ada
            unset($data['created_at']);
            
            // Tambahkan updated_at
            $data['updated_at'] = date('Y-m-d H:i:s');

            $response = $this->client->patch(
                $table . '?' . $column . '=eq.' . $value,
                [
                    'headers' => [
                        'Prefer' => 'return=representation'
                    ],
                    'json' => $data
                ]
            );

            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            error_log("Update error: " . $e->getMessage());
            return false;
        }
    }
    public function uploadImage($file, $folder = 'products') {
        try {
            // Validasi bucket
            $bucket = $_ENV['SUPABASE_BUCKET'] ?? 'product-images';
            
            // Generate unique filename
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $filename = uniqid() . '_' . time() . '.' . $extension;
            $filePath = $folder . '/' . $filename;

            // Baca file
            $fileContent = file_get_contents($file['tmp_name']);

            // PERBAIKAN: Gunakan endpoint yang benar untuk upload
            // Format: /object/{bucketName}/{filePath}
            $uploadUrl = 'object/' . $bucket . '/' . $filePath;
            
            error_log("Uploading to: " . $uploadUrl); // Untuk debugging

            // Upload ke Supabase Storage
            $response = $this->storageClient->post(
                $uploadUrl,
                [
                    'headers' => [
                        'Content-Type' => $file['type']
                    ],
                    'body' => $fileContent
                ]
            );

            $statusCode = $response->getStatusCode();
            $responseBody = $response->getBody()->getContents();
            
            error_log("Upload response: " . $statusCode . " - " . $responseBody); // Debug

            if ($statusCode == 200 || $statusCode == 201) {
                // Kembalikan URL publik
                return [
                    'success' => true,
                    'path' => $filePath,
                    'url' => $this->getPublicUrl($filePath)
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Gagal upload ke storage. Status: ' . $statusCode . ' - ' . $responseBody
                ];
            }
        } catch (Exception $e) {
            error_log("Upload error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // METHOD UNTUK MENDAPATKAN PUBLIC URL (PERBAIKAN)
    public function getPublicUrl($path) {
        $bucket = $_ENV['SUPABASE_BUCKET'] ?? 'product-images';
        // Format URL publik yang benar
        return $this->storageUrl . 'object/public/' . $bucket . '/' . $path;
    }

    // METHOD UNTUK CEK BUCKET
    public function checkBucket() {
        try {
            $bucket = $_ENV['SUPABASE_BUCKET'] ?? 'product-images';
            $response = $this->storageClient->get('bucket/' . $bucket);
            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            error_log("Check bucket error: " . $e->getMessage());
            return null;
        }
    }

    // METHOD UNTUK DELETE GAMBAR
    public function deleteImage($path) {
        try {
            $response = $this->storageClient->delete('object/' . $_ENV['SUPABASE_BUCKET'] . '/' . $path);
            return $response->getStatusCode() == 200;
        } catch (Exception $e) {
            error_log("Delete image error: " . $e->getMessage());
            return false;
        }
    }

    // METHOD UNTUK LIST GAMBAR DALAM FOLDER
    public function listImages($folder = 'products') {
        try {
            $response = $this->storageClient->get('object/list/' . $_ENV['SUPABASE_BUCKET'], [
                'json' => [
                    'prefix' => $folder . '/'
                ]
            ]);
            
            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            error_log("List images error: " . $e->getMessage());
            return [];
        }
    }
}
?>