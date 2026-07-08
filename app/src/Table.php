<?php

namespace App;

use App\Application\Builder\QueryBuilder;
use App\Helper\URLHelper;
use Exception;

class Table {

    private $query;
    private $get;
    private $sortable = [];
    private $columns = [];
    private $perPage = 15;
    private $formaters = [];
    const SORT_KEY = 'sort';
    const DIR_KEY = 'dir';

    public function __construct(QueryBuilder $query, array $get)
    {
        $this->query = $query;
        $this->get = $get;
    }

    public function sortable(string ...$sortable): self
    {
        $this->sortable = $sortable;
        return $this;
    }

    public function columns(array $columns): self
    {
        $this->columns = $columns;
        return $this;
    }

    private function th (string $key) {
        if (!in_array($key, $this->sortable)) {
            return $this->columns[$key];
        }
        $sort = $this->get[self::SORT_KEY] ?? null;
        $direction = $this->get[self::DIR_KEY] ?? null;
        $icon = "";
        if ($sort === $key) {
            $icon = $direction === 'asc' ? "^" : 'v';
        }
        $url = URLHelper::withParams($this->get, [
            self::SORT_KEY => $key, 
            self::DIR_KEY => $direction === 'asc' && $sort === $key ? 'desc' : 'asc'
        ]);
        return <<<HTML
        <a href="?$url">{$this->columns[$key]} $icon</a>
HTML;
    }
    
    public function format(string $key, callable $function): self
    {
        $this->formaters[$key] = $function;
        return $this;
    }

    private function td(string $key, array $item)
    {
        if(isset($this->formaters[$key])) {
            return $this->formaters[$key]($item[$key]);
        }
        return $item[$key];
    }
    public function render()
    {
        $page = $this->getCurrentPage();
        $count = (clone $this->query)->count();
        $range = 2;

        if(!empty($this->get['sort']) && in_array($this->get['sort'], $this->sortable)) {
            $this->query->orderBy($this->get['sort'], $this->get['dir'] ?? 'asc');
        }
        $items = $this->query
            ->select(array_keys($this->columns))
            ->limit($this->perPage)
            ->page($page)
            ->fetchAll();
        $pages = ceil($count / $this->perPage);

        if($page > $pages) {
            throw new Exception("Cette page n\'existe pas");  
        } 

        ob_start();
        ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <?php foreach($this->columns as $key => $column): ?>
                        <th><?= $this->th($key) ?></th>
                    <?php endforeach ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                <tr>
                    <?php foreach($this->columns as $key => $column): ?>
                        <td><?= $this->td($key, $item) ?></td>
                    <?php endforeach ?>
                </tr>
                <?php endforeach; ?> 
            </tbody>
        </table>

        <div class="d-flex justify-content-center gap-1 my-5">

            <?php if($pages > 1 && $page > 1): ?>
                <a href="?<?= URLHelper::withParam($this->get, 'p', $page - 1) ?>" class="btn btn-primary">&laquo;</a>
            <?php endif; ?> 

            <?php if($pages <= 1): ?>
                <?php // Pas de pagination si une seule page ?>
            <?php elseif($pages <= 7): ?>

                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <?php if($i == $page): ?>
                        <a class='btn btn-light active'><?= $i ?></a> 
                    <?php else: ?>
                        <a  class='btn btn-primary' href="?<?= URLhelper::withParam($this->get, 'p', $i) ?>"><?= $i ?></a>
                    <?php endif ?>
                <?php endfor; ?>
            <?php else: ?>

                <?php if($page > 1 + $range): // Si plus de 7 pages ?>
                    <a class='btn btn-primary' href="?<?= URLhelper::withParam($this->get, 'p', 1) ?>">1</a>
                <?php endif; ?>
                <?php if($page > 2 + $range): ?>
                    <div>...</div>
                <?php endif; ?>

                <?php for($i = max(1, $page - $range); $i <= min($pages, $page + $range); $i++): ?>
                    <?php if($i == $page): ?>
                        <a class='btn btn-light active'><?= $i ?></a>
                    <?php else: ?>
                        <a class='btn btn-primary' href="?<?= URLhelper::withParam($this->get, 'p', $i) ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if($page < $pages - $range): ?>
                    <?php if($page < $pages - $range - 1): ?>
                        <div>...</div>
                    <?php endif; ?>
                    <a class='btn btn-primary' href="?<?= URLhelper::withParam($this->get, 'p', $pages) ?>"><?= $pages ?></a>";
                <?php endif; ?>

            <?php endif ?>

            <?php if($pages > 1 && $page < $pages): ?>
                <a href="?<?= URLhelper::withParam($this->get, 'p', $page + 1) ?>" class="btn btn-primary">&raquo;</a>
            <?php endif; ?> 

        </div>
        <?php
        return ob_get_clean();
    }

    private function getCurrentPage(): int
    {
        return self::getPositiveInt('p', 1);
    } 

    public static function getInt(string $name, ?int $default = null): ?int
    {
        if(!isset($_GET[$name])) return $default;
        if($_GET[$name] === '0') return 0;

        if(!filter_var($_GET[$name], FILTER_VALIDATE_INT)) {
            throw new Exception("Le paramètre dans l'url '$name' n'est pas un entier");
        }
        return (int)$_GET[$name];
    } 

    public static function getPositiveInt(string $name, ?int $default = null): ?int
    {
        $param = self::getInt($name, $default);
        if($param !== null && $param <= 0) {
            throw new Exception("Le paramètre dans l'url '$name' n'est pas un entier positif");
        }
        return $param;
    }

}