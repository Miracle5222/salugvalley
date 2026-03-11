<?php

class View {
    private $viewPath;
    private $viewData = [];
    private $layoutPath = null;

    public function __construct($path = null) {
        if ($path) {
            // Handle both full paths and relative paths
            if (strpos($path, __DIR__) === 0) {
                // Full path provided, convert to relative
                $this->viewPath = str_replace(__DIR__ . '/views/', '', $path);
                $this->viewPath = str_replace('.php', '', $this->viewPath);
            } else {
                // Relative path provided
                $this->viewPath = $path;
            }
        }
    }

    public function data($data = []) {
        $this->viewData = $data;
        return $this;
    }

    public function layout($layoutPath) {
        $this->layoutPath = $layoutPath;
        $this->render();
        return $this;
    }

    private function render() {
        // Extract data into variables
        extract($this->viewData);
        $data = $this->viewData;
        
        // Set up paths
        $viewPath = __DIR__ . '/views/' . $this->viewPath . '.php';
        
        // Buffer the view content
        ob_start();
        
        // Include the view file
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            echo "<!-- View not found: " . htmlspecialchars($viewPath) . " -->";
        }
        
        $content = ob_get_clean();
        
        // If we have a layout, wrap the content in it
        if ($this->layoutPath) {
            $layoutPath = __DIR__ . '/views/' . $this->layoutPath . '.php';
            
            if (file_exists($layoutPath)) {
                ob_start();
                include $layoutPath;
                ob_end_flush();
            } else {
                // If layout not found, just output content
                echo $content;
            }
        } else {
            // No layout specified, just output the view
            echo $content;
        }
    }
}
