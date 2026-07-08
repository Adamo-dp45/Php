<?php

    namespace App\Helper;

    class Cache {

        public $dirname;
        public $duration; // Ici la durée de vie du cache sera en minutes
        public $buffer;

        public function __construct($dirname, $duration) {
            $this->dirname = $dirname;
            $this->duration = $duration;
        }

        public function write($filename, $content) {
            return file_put_contents($this->dirname.'/'.$filename, $content);
        }

        public function read($filename) {
            $file = $this->dirname.'/'.$filename;
            if(!file_exists($file)) {
                return false;
            }
            $lifetime = (time() - filemtime($file)) / 60;
            if($lifetime > $this->duration) {
                return false; // Ici je n'ai pas de cache qui correspond, mon cache est trop vieux
            }
            return file_get_contents($file);
        }

        public function delete($filename) {
            $file = $this->dirname.'/'.$filename; // Si il y'a modification on doit pouvoir le supprimer automatiquement
            if(file_exists($file)) {
                unlink($file);
            }
        }

        public function clear() {
            $files = glob($this->dirname.'/*'); // Ici l'étoile va chercher tous les fichiers qui correspond a ce patern
            foreach($files as $file) {
                unlink($file);
            }
        }

        public function inc($file, $cachename = null) {
            if(!$cachename) {
                $cachename = basename($file);
            }
            if($contenu = $this->read($cachename)) {
                echo $contenu;
                return true;
            }
            ob_start();
            require $file;
            $contenu = ob_get_clean();
            $this->write($cachename, $contenu);
            echo $contenu;
            return true;
        }

        public function start($cachename) {
            if($contenu = $this->read($cachename)) {
                echo $contenu;
                $this->buffer = false;
                return true;
            }
            ob_start();
            $this->buffer = $cachename;
        }

        public function end() {
            if(!$this->buffer) {
                return false;
            }
            $contenu = ob_get_clean();
            echo $contenu;
            $this->write($this->buffer, $contenu);
        }

    }