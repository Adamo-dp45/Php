<?php

    namespace App\Helper;

    /**
     * La classe `Logger` prend en charge plusieurs niveaux de log et enregistre les messages dans un fichier spécifique
    */
    class Logger {

        private $logDir;
        private $logFile;
        private $logLevels = ['DEBUG', 'INFO', 'WARNING', 'ERROR', 'CRITICAL'];
    
        public function __construct($logDir = 'logs', $logFile = 'application.log') {
            $this->logDir = $logDir;
            $this->logFile = $this->logDir . '/' . $logFile;
    
            if (!is_dir($this->logDir)) {
                mkdir($this->logDir, 0777, true);
            }
        }
    
        public function log($level, $message, $context = []) {
            if (!in_array(strtoupper($level), $this->logLevels)) {
                $level = 'INFO';
            }
    
            $logMessage = $this->formatMessage($level, $message, $context);
            file_put_contents($this->logFile, $logMessage, FILE_APPEND);
        }
    
        public function debug($message, $context = []) {
            $this->log('DEBUG', $message, $context);
        }
    
        public function info($message, $context = []) {
            $this->log('INFO', $message, $context);
        }
    
        public function warning($message, $context = []) {
            $this->log('WARNING', $message, $context);
        }
    
        public function error($message, $context = []) {
            $this->log('ERROR', $message, $context);
        }
    
        public function critical($message, $context = []) {
            $this->log('CRITICAL', $message, $context);
        }
    
        private function formatMessage($level, $message, $context) {
            $date = date('Y-m-d H:i:s');
            $contextString = !empty($context) ? json_encode($context) : '';
            return "[$date] [$level] $message $contextString" . PHP_EOL;
        }
    
    }
    /*
    $logger = new Logger();

// Enregistrer des messages de différents niveaux
$logger->debug('Ceci est un message de débogage');
$logger->info('Ceci est un message d\'information');
$logger->warning('Ceci est un message d\'avertissement');
$logger->error('Ceci est un message d\'erreur');
$logger->critical('Ceci est un message critique');

// Enregistrer un message avec contexte
$logger->error('Une erreur s\'est produite', ['file' => 'example.php', 'line' => 42]);

    */


    /*
### 3. **Explications**

- **Répertoire de Logs** : La classe vérifie et crée le répertoire des logs si nécessaire.
- **Niveaux de Log** : Les niveaux standard tels que DEBUG, INFO, WARNING, ERROR, et CRITICAL sont pris en charge.
- **Contexte** : Les données de contexte supplémentaires sont converties en JSON et ajoutées au message de log.
- **Formatage des Messages** : Chaque message de log inclut la date, le niveau, le message, et éventuellement le contexte.

### 4. **Optimisations et Extensions**

- **Rotation des Logs** : Implémentez la rotation des fichiers de log pour éviter qu'un fichier unique ne devienne trop volumineux.
- **Envoi de Logs** : Ajoutez une fonctionnalité pour envoyer des logs critiques par email ou vers un système de gestion des journaux centralisé.
- **Verbosité** : Ajoutez une option pour configurer les niveaux de verbosité afin de contrôler quels types de messages sont enregistrés.
    */