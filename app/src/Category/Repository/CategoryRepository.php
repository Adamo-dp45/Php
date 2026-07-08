<?php

namespace App\Category\Repository;

use App\Application\Abstract\AbstractRepository;
use App\Category\Category;
use PDO;

final class CategoryRepository extends AbstractRepository {

    protected $table = "category";
    protected $class = Category::class;

    /*
        public function delete(int $id): void {
            $query = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
            $ok = $query->execute(['id' => $id]);
            if($ok === false) {
                throw new \Exception("Impossible de supprimer l'enregistrement $id dans la table {$this->table}");
            }
        }
    */

    /**
     * Hydrate les categories dans les tablaux d'articles
     */
    public function hydratePosts(array $posts): void
    {
        $postByID = [];
        foreach($posts as $post) {
            $post->setCategories([]);
            $postByID[$post->getID()] = $post;
        }
        $categories = $this->pdo->query('SELECT c.*, pc.post_id
            FROM post_category pc
            JOIN category c ON c.id = pc.category_id
            WHERE pc.post_id IN (' . implode(',', array_keys($postByID)) .')'
        )->fetchAll(PDO::FETCH_CLASS, Category::class);
        foreach($categories as $catego) {
            $postByID[$catego->getPostID()]->addCategory($catego);
        }
    }
    public function create(Category $category): void {
        $query = $this->pdo->prepare("INSERT INTO {$this->table}(name, slug) VALUES (:name, :slug)");
        $query->execute([
            'name' => $category->getName(),
            'slug' => $category->getSlug()
        ]);
    }
    public function update(Category $category): void {
        $up = $this->pdo->prepare("UPDATE {$this->table} SET name = :name, slug = :slug WHERE id = :id");
        $up->execute([
            'name' => $category->getName(),
            'id' => $category->getID(),
            'slug' => $category->getSlug()
        ]);
    }
    public function list(): array
    {
        $categories = $this->findAll();
        $result = [];
        foreach($categories as $category) {
            $result[$category->getID()] = $category->getName(); 
        }
        return $result;
    }

    /*
        public function find(int $id): Category
        { 
            $query = $this->pdo->prepare("SELECT * FROM category WHERE id = :id");
            $query->execute(['id' => $id]);
            $query->fetch(PDO::FETCH_CLASS, Category::class);
            $result = $query->fetch();
            if($result === false) {
                throw new Except('category', $id);
            }
            return $result;
        }  
    */
}