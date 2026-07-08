<?php

namespace App;

use App\Helper\URLHelper;

class PaginatedQuery {

    private $query;
    private $queryCount;
    private $pdo;
    private $perPage;
    private $count;
    private $items;

    public function __construct(
        string $query,
        string $queryCount,
        ?\PDO $pdo = null,
        int $perPage = 10
    )
    {
        $this->query = $query;
        $this->queryCount = $queryCount;
        $this->pdo = $pdo ?: App::getPDO(); // Si pdo n'est pas definie alors on fait la connexion
        $this->perPage = $perPage; 
    }

    public function getItem(string $classMapping): array
    {
        if($this->items === null) { // Ceci me permet de faire un appel a la requette une seule fois
            // dump("Je suis appelé");
            $currentPage = $this->getCurrentPage();
            $pages = $this->getPages();
            if($currentPage > $pages) {
                throw new \Exception("Cette page n\'existe pas");
            }
            $offset = $this->perPage * ($currentPage - 1);
            $this->items = $this->pdo->query($this->query .
            " LIMIT {$this->perPage} OFFSET $offset")
            ->fetchAll(\PDO::FETCH_CLASS, $classMapping);
        }
        return $this->items;
    }

    public function previousLink(string $link): ?string
    {
        $currentPage = $this->getCurrentPage();
        if($currentPage <= 1) return null;
        if($currentPage > 2) $link .= '?page=' . ($currentPage - 1);  
        return <<<HTML
            <a href="{$link}" class="btn btn-primary">&laquo;</a>
HTML;
    }

    public function chiffre() 
    {
        $range = 2;
        $pages = $this->getPages();
        $page = $this->getCurrentPage();
        if ($pages <= 1) {
            // Pas de pagination si une seule page
        } elseif ($pages <= 7) {
            // Afficher toutes les pages si moins de 7
            for ($i = 1; $i <= $pages; $i++) {
                echo ($i == $page) ? "<a class='btn btn-light active'>$i</a> " : "<a  class='btn btn-primary' href=\"?page=$i\">$i</a>";
            }
        } else {
            // Si plus de 7 pages
            if ($page > 1 + $range) {
                echo "<a class='btn btn-primary' href=\"?page=1\">1</a>";
                if ($page > 2 + $range) {
                    echo "<div>...</div>";
                }
            }

            for ($i = max(1, $page - $range); $i <= min($pages, $page + $range); $i++) {
                echo ($i == $page) ? "<a class='btn btn-light active'>$i</a> " : "<a class='btn btn-primary' href=\"?page=$i\">$i</a>";
            }

            if ($page < $pages - $range) {
                if ($page < $pages - $range - 1) {
                    echo "<div>...</div>";
                }
                echo "<a class='btn btn-primary' href=\"?page=$pages\">$pages</a>";
            }
        }
    }

    public function nextLink(string $link): ?string
    {
        $currentPage = $this->getCurrentPage();
        $pages = $this->getPages();
        if($currentPage >= $pages) return null;
        $link .= '?page=' . ($currentPage + 1);  
        return <<<HTML
            <a href="{$link}" class="btn btn-primary ml-auto">&raquo;</a>
HTML;
    }

    private function getCurrentPage(): int
    {
        return URLHelper::getPositiveInt('page', 1);
    }

    private function getPages(): int 
    {
        if($this->count === null) {
            $this->count = (int)$this->pdo
            ->query($this->queryCount)
            ->fetch(\PDO::FETCH_NUM)[0];
        }
        return ceil($this->count /$this->perPage);
    }
}