<?php
// =============================================
// BASE CONTROLLER
// =============================================

class Controller {
    
    // Load view (inatumia public folder moja kwa moja)
    public function view($view, $data = []) {
        // Make sure current_page is set for navbar
        if (!isset($data['current_page'])) {
            $data['current_page'] = $view;
        }
        
        extract($data);
        
        // View ziko kwenye folder ya public (index, about, contact, login)
        $viewPath = APP_ROOT . '/public/' . $view . '.php';
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("View not found: {$view}");
        }
    }
    
    // Load model
    public function model($model) {
        $modelPath = APP_ROOT . '/app/models/' . $model . '.php';
        
        if (file_exists($modelPath)) {
            require_once $modelPath;
            return new $model();
        } else {
            die("Model not found: {$model}");
        }
    }
    
    // =============================================
    // PAGE METHODS
    // =============================================
    
    // Home page
    public function home() {
        $songModel = $this->model('Song');
        $featured_song = $songModel->getFeatured();
        $latest_songs = $songModel->getLatest(8);
        $site_stats = $songModel->getStats();
        
        $this->view('home', [
            'page_title' => 'Home',
            'current_page' => 'home',
            'featured_song' => $featured_song,
            'latest_songs' => $latest_songs,
            'site_stats' => $site_stats
        ]);
    }
    
    // About page
    public function about() {
        $this->view('about', [
            'page_title' => 'About Us',
            'current_page' => 'about'
        ]);
    }
    
    // Contact page
    public function contact() {
        $this->view('contact', [
            'page_title' => 'Contact Us',
            'current_page' => 'contact'
        ]);
    }
    
    // Music catalogue page
    // Music catalogue page
    public function music() {
        $songModel = $this->model('Song');
        $songs = $songModel->all('release_date DESC');  // Tumia all() method
        
        $this->view('music', [
            'page_title' => 'Music Catalogue',
            'current_page' => 'music',
            'songs' => $songs
        ]);
    }

    
    
    // Videos page
    // Videos page
    public function videos() {
        $videoModel = $this->model('Video');
        $videos = $videoModel->getAll();
        
        $this->view('videos', [
            'page_title' => 'Videos',
            'current_page' => 'videos',
            'videos' => $videos
        ]);
    }
    
    // Login page
    public function login() {
        if (isset($_SESSION['admin_id'])) {
            $this->redirect('admin');
        }
        
        $this->view('login', [
            'page_title' => 'Admin Login',
            'current_page' => 'login'
        ]);
    }
    
    // =============================================
    // HELPER METHODS
    // =============================================
    
    // Redirect to another page
    public function redirect($url) {
        header("Location: " . APP_URL . "/?page=" . $url);
        exit();
    }
    
    // JSON response
    public function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
    
    // Return JSON error
    public function jsonError($message, $statusCode = 400) {
        $this->json(['error' => true, 'message' => $message], $statusCode);
    }
    
    // Return JSON success
    public function jsonSuccess($data = [], $message = 'Success') {
        $this->json(['error' => false, 'message' => $message, 'data' => $data], 200);
    }
    
    // Check if request is AJAX
    public function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    }
    
    // Get request method
    public function getMethod() {
        return $_SERVER['REQUEST_METHOD'];
    }
    
    // Check if POST request
    public function isPost() {
        return $this->getMethod() === 'POST';
    }
    
    // Check if GET request
    public function isGet() {
        return $this->getMethod() === 'GET';
    }
    
    // Get posted data (JSON or form)
    public function getPostData() {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        
        if (strpos($contentType, 'application/json') !== false) {
            $input = file_get_contents('php://input');
            return json_decode($input, true);
        }
        
        return $_POST;
    }
    
    // Sanitize input
    public function sanitize($input) {
        if (is_array($input)) {
            return array_map([$this, 'sanitize'], $input);
        }
        
        return htmlspecialchars(strip_tags(trim($input)));
    }
    
    // Validate required fields
    public function validateRequired($data, $fields) {
        $errors = [];
        
        foreach ($fields as $field) {
            if (empty($data[$field])) {
                $errors[$field] = ucfirst($field) . " is required";
            }
        }
        
        return $errors;
    }
    
    // Set flash message
    public function setFlash($key, $message, $type = 'success') {
        $_SESSION[SESSION_PREFIX . 'flash_' . $key] = [
            'message' => $message,
            'type' => $type
        ];
    }
    
    // Get flash message
    public function getFlash($key) {
        $flashKey = SESSION_PREFIX . 'flash_' . $key;
        
        if (isset($_SESSION[$flashKey])) {
            $flash = $_SESSION[$flashKey];
            unset($_SESSION[$flashKey]);
            return $flash;
        }
        
        return null;
    }
    
    // Display flash message HTML
    public function displayFlash($key) {
        $flash = $this->getFlash($key);
        
        if ($flash) {
            $type = $flash['type'];
            $message = $flash['message'];
            
            $bgColor = $type === 'success' ? 'bg-success' : ($type === 'error' ? 'bg-danger' : 'bg-info');
            
            return "<div class='{$bgColor} text-white p-3 rounded mb-4'>{$message}</div>";
        }
        
        return '';
    }


}
?>