<?php

namespace App\Post\Repository;

use App\Application\Abstract\AbstractRepository;
use App\Category\Repository\CategoryRepository;
use App\PaginatedQuery;
use App\Post\Post;

final class PostRepository extends AbstractRepository {

    protected $table = "post";
    protected $class = Post::class;

    public function findPaginated() 
    {
        $paginatedQuery = new PaginatedQuery(
            "SELECT * FROM post ORDER BY created_at DESC",
            "SELECT COUNT(id) FROM post",
            $this->pdo
        );
        $posts = $paginatedQuery->getItem(Post::class); 
        (new CategoryRepository($this->pdo))->hydratePosts($posts);
        return [$posts, $paginatedQuery];
    }
    public function findPaginatedForCategory(int $categoryID) 
    {
        $paginatedQuery = new PaginatedQuery(
            "SELECT p.*
            FROM post p
            JOIN post_category pc ON pc.post_id = p.id
            WHERE pc.category_id = {$categoryID}
            ORDER BY created_at DESC",
            "SELECT COUNT(category_id) FROM post_category WHERE category_id = {$categoryID}"
        );
        $posts = $paginatedQuery->getItem(Post::class);
        (new CategoryRepository($this->pdo))->hydratePosts(posts: $posts); 
        return [$posts, $paginatedQuery];
    }

    /*
        public function delete(int $id): void {
            $query = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
            $ok = $query->execute(['id' => $id]);
            if($ok === false) {
                throw new \Exception("Impossible de supprimer l'enregistrement $id dans la table {$this->table}");
            }
        }
    */

    public function create(Post $post /*array $categories*/): void {
        $query = $this->pdo->prepare("INSERT INTO {$this->table}(name, slug, content, created_at, image) VALUES (:name, :slug, :content, :created_at, :image)");
        $query->execute([
            'name' => $post->getName(),
            'slug' => $post->getSlug(),
            'content' => $post->getContent(),
            'created_at' => $post->getCreatedAt()->format('Y-m-d H:i:s'),
            'image' => $post->getImage()
        ]);
        $post->setID($this->pdo->lastInsertId());
        /*
            $this->pdo->exec('DELETE FROM post_category WHERE post_id = ' . $post->getID());
            $query = $this->pdo->prepare("INSERT INTO post_category SET post_id = ?, category_id = ?");
            foreach($categories as $category) {
                $query->execute([$post->getID(), $category]);
            } -- On peut aussi le mettre dans une méthode séparer
        */
    }
    public function update(Post $post /*array $categories*/): void 
    {
        $up = $this->pdo->prepare("UPDATE {$this->table} SET name = :name, slug = :slug, content = :content, created_at = :created_at, image = :image WHERE id = :id");
        $up->execute([
            'name' => $post->getName(),
            'id' => $post->getID(),
            'slug' => $post->getSlug(),
            'content' => $post->getContent(),
            'created_at' => $post->getCreatedAt()->format('Y-m-d H:i:s'),
            'image' => $post->getImage(),
        ]);
        /*
            $this->pdo->exec('DELETE FROM post_category WHERE post_id = ' . $post->getID());
            $query = $this->pdo->prepare("INSERT INTO post_category SET post_id = ?, category_id = ?");
            foreach($categories as $category) {
                $query->execute([$post->getID(), $category]);
            }
        */
    }
    public function attachCategories(int $id, array $categories)
    {
        $this->pdo->exec('DELETE FROM post_category WHERE post_id = ' . $id);
        $query = $this->pdo->prepare("INSERT INTO post_category SET post_id = ?, category_id = ?");
        foreach($categories as $category) {
            $query->execute([$id, $category]);
        } 
    }
}