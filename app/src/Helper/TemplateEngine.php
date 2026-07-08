<?php

    namespace App\Helper;

    class TemplateEngine {

        private array $blocks = [];
        private string $layout;

        public function extend(string $layout) {
            $this->layout = $layout;
        }

        public function startBlock(string $name) {
            ob_start();
            $this->blocks[$name] = null; // Initialize block
        }

        public function endBlock(string $name) {
            $this->blocks[$name] = ob_get_clean();
        }

        public function renderBlock(string $name, string $default = ''): string {
            return $this->blocks[$name] ?? $default;
        }

        public function render(string $view, array $data = []) {
            extract($data); // Extract variables to be accessible in templates
            ob_start();
            require $view;
            $content = ob_get_clean();
            if (isset($this->layout)) {
                require $this->layout;
            } else {
                echo $content;
            }
        }
    }

    /*
        $template = new TemplateEngine();
        $r->map('GET', '/about', function () use ($template) {
            $template->render(dirname(__DIR__) . '/templates/about.php');
        });
    */