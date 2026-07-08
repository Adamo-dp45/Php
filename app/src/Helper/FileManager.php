<?php

    namespace App\Helper;

    class FileManager {

        /**
         * Permet de créer un dossier
         * @param mixed $path
         * @return void
         */
        public static function createDirectory(string $dirname, int $permissions = 0755): bool
        {
            if (!is_dir($dirname)) {
                return mkdir($dirname, $permissions, true);
            }
            return false;
        }

        /**
         * Permet de créer un fichier
         * @param mixed $path
         * @param mixed $content
         * @return void
         */
        public static function createFile(string $filename, string $content = ''): bool
        {
            return file_put_contents($filename, $content) !== false;
        }

        /**
         * Permet de renomer un dossier ou un fichier
         * @param mixed $oldName
         * @param mixed $newName
         * @return void
         */
        public static function renameItem($oldName, $newName) 
        {
            if (file_exists($oldName)) {
                rename($oldName, $newName);
                echo "Élément renommé de $oldName en $newName";
            } else {
                echo "L'élément à renommer n'existe pas.";
            }
        }

        /**
         * Permet de supprimer un fichier
         * @param mixed $path
         * @return void
         */
        public static function deleteFile(string $filename): bool
        {
            if (file_exists($filename)) {
                return unlink($filename);
            }
            return false;
        }

        /**
         * Permet de lire le contenu d'un fichier
         *
         * @param string $filename
         * @return string|false
         */
        public static function readFile(string $filename)
        {
            if (file_exists($filename)) {
                return file_get_contents($filename);
            }
            return false;
        }

        /**
         * Permet d'ecrire dans un fichier .. Rajouter le si APEND true il append
         *
         * @param string $filename
         * @param string $content
         * @return bool
         */
        public static function writeFile(string $filename, string $content): bool
        {
            if (file_exists($filename)) {
                return file_put_contents($filename, $content) !== false;
            }
            return false;
        }


        /**
         * Supprimer un dossier vide peut être fait avec `rmdir()`. Cependant, pour supprimer un dossier non vide, nous devons le faire récursivement.
         * @param mixed $path
         * @return void
         */
        public static function deleteDirectory(string $dirname): bool
        {
            if (is_dir($dirname)) {
                foreach (scandir($dirname) as $item) {
                    if ($item == '.' || $item == '..') {
                        continue;
                    }
                    $itemPath = $dirname . DIRECTORY_SEPARATOR . $item;
                    is_dir($itemPath) ? self::deleteDirectory($itemPath) : unlink($itemPath);
                }
                return rmdir($dirname);
            }
            return false;
        }

        /**
         * Une autre fonctionnalité utile est d'afficher la liste des fichiers et dossiers présents dans un répertoire
         * Liste des fichiers dans un répertoire
         */
        public static function listFiles(string $dirname)
        {
            if (is_dir($dirname)) {
                return array_diff(scandir($dirname), array('.', '..'));
            }
            return false;
        }

        /**
         * Check if a file or directory exists.
         *
         * @param string $path
         * @return bool
         */
        public static function exists(string $path): bool
        {
            return file_exists($path);
        }

        /**
         * Copy a file.
         *
         * @param string $source
         * @param string $destination
         * @return bool
         */
        public static function copy(string $source, string $destination): bool
        {
            if (self::exists($source)) {
                return copy($source, $destination);
            }
            return false;
        }

        /**
         * Create a new empty file.
         *
         * @param string $filename
         * @return bool
         */
        public static function touch(string $filename): bool
        {
            return touch($filename);
        }

        /**
         * Change the owner of a file or directory.
         *
         * @param string $path
         * @param string $owner
         * @return bool
         */
        public static function chown(string $path, string $owner): bool
        {
            return chown($path, $owner);
        }

        /**
         * Change the group of a file or directory.
         *
         * @param string $path
         * @param string $group
         * @return bool
         */
        public static function chgrp(string $path, string $group): bool
        {
            return chgrp($path, $group);
        }

        /**
         * Change the mode of a file or directory.
         *
         * @param string $path
         * @param int $mode
         * @return bool
         */
        public static function chmod(string $path, int $mode): bool
        {
            return chmod($path, $mode);
        }

        /**
         * Remove a file or directory.
         *
         * @param string $path
         * @return bool
         */
        public static function remove(string $path)
        {
            if (is_file($path)) {
                return unlink($path);
            } elseif (is_dir($path)) {
                return self::deleteDirectory($path);
            }
            return false;
        }

        /**
         * Rename a file or directory.
         *
         * @param string $oldName
         * @param string $newName
         * @return bool
         */
        public static function rename(string $oldName, string $newName): bool
        {
            return rename($oldName, $newName);
        }

        /**
         * Create a symbolic link.
         *
         * @param string $target
         * @param string $link
         * @return bool
         */
        public static function symlink(string $target, string $link): bool
        {
            return symlink($target, $link);
        }

        /**
         * Read the target of a symbolic link.
         *
         * @param string $link
         * @return string|false
         */
        public static function readlink(string $link)
        {
            return readlink($link);
        }

        /**
         * Make a path relative to another path.
         *
         * @param string $endPath
         * @param string $startPath
         * @return string
         */
        public static function makePathRelative(string $endPath, string $startPath): string
        {
            $endPath = realpath($endPath);
            $startPath = realpath($startPath);
            return str_replace($startPath . DIRECTORY_SEPARATOR, '', $endPath);
        }

            /**
         * Create a new directory.
         *
         * @param string $dirname
         * @param int $permissions
         * @return bool
         */
        public static function mkdir(string $dirname, int $permissions = 0755): bool
        {
            if (!is_dir($dirname)) {
                return mkdir($dirname, $permissions, true);
            }
            return false;
        }


        /**
         * Mirror a directory to another directory.
         *
         * @param string $sourceDir
         * @param string $targetDir
         * @return bool
         */
        public static function mirror(string $sourceDir, string $targetDir): bool
        {
            if (!is_dir($sourceDir)) {
                return false;
            }
            self::mkdir($targetDir);
            foreach (scandir($sourceDir) as $item) {
                if ($item == '.' || $item == '..') {
                    continue;
                }
                $sourceItem = $sourceDir . DIRECTORY_SEPARATOR . $item;
                $targetItem = $targetDir . DIRECTORY_SEPARATOR . $item;
                if (is_dir($sourceItem)) {
                    self::mirror($sourceItem, $targetItem);
                } else {
                    copy($sourceItem, $targetItem);
                }
            }
            return true;
        }

        /**
         * Check if a path is absolute.
         *
         * @param string $path
         * @return bool
         */
        public static function isAbsolutePath(string $path): bool
        {
            return $path[0] === DIRECTORY_SEPARATOR || preg_match('/^[A-Za-z]:\\\\/', $path);
        }

        /**
         * Create a temporary file.
         *
         * @param string $dir
         * @param string $prefix
         * @return string|false
         */
        public static function tempnam(string $dir, string $prefix)
        {
            return tempnam($dir, $prefix);
        }

        /**
         * Dump content to a file.
         *
         * @param string $filename
         * @param string $content
         * @return bool
         */
        public static function dumpFile(string $filename, string $content): bool
        {
            return file_put_contents($filename, $content) !== false;
        }

        /**
         * Append content to a file.
         *
         * @param string $filename
         * @param string $content
         * @return bool
         */
        public static function appendToFile(string $filename, string $content): bool
        {
            return file_put_contents($filename, $content, FILE_APPEND) !== false;
        }

        /**
         * Read the content of a file.
         *
         * @param string $filename
         * @return string|false
         */
        public static function readFiles(string $filename)
        {
            if (self::exists($filename)) {
                return file_get_contents($filename);
            }
            return false;
        }

        /**
         * Delete a directory and its contents.
         *
         * @param string $dirname
         * @return bool
         */
        private static function deleteDirector(string $dirname): bool
        {
            foreach (scandir($dirname) as $item) {
                if ($item === '.' || $item === '..') {
                    continue;
                }
                $itemPath = $dirname . DIRECTORY_SEPARATOR . $item;
                is_dir($itemPath) ? self::deleteDirector($itemPath) : unlink($itemPath);
            }
            return rmdir($dirname);
        }

    }


/*
    - **mkdir** : Crée un répertoire.
    - **exists** : Vérifie si un fichier ou un répertoire existe.
    - **copy** : Copie un fichier.
    - **touch** : Crée un fichier vide.
    - **chown** : Change le propriétaire d'un fichier ou répertoire.
    - **chgrp** : Change le groupe d'un fichier ou répertoire.
    - **chmod** : Change les permissions d'un fichier ou répertoire.
    - **remove** : Supprime un fichier ou répertoire.
    - **rename** : Renomme un fichier ou répertoire.
    - **symlink** : Crée un lien symbolique.
    - **readlink** : Lit la cible d'un lien symbolique.
    - **makePathRelative** : Rend un chemin relatif par rapport à un autre chemin.
    - **mirror** : Recopie tout le contenu d'un répertoire dans un autre.
    - **isAbsolutePath** : Vérifie si un chemin est absolu.
    - **tempnam** : Crée un fichier temporaire.
    - **dumpFile** : Écrit du contenu dans un fichier.
    - **appendToFile** : Ajoute du contenu à la fin d'un fichier.
    - **readFile** : Lit le contenu d'un fichier.
*/