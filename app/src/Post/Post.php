<?php

namespace App\Post;

use App\Category\Category;
use App\Helper\TextHelper;
use DateTime;

class Post {

    private $id;
    private $name;
    private $slug;
    private $content;
    private $created_at;
    private $image;
    private $oldimage;
    private $pendingUpload = false;
    private $categories = [];

    public function getID(): ?string
    {
        return $this->id;
    }

    public function setID(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self // Le self signifie que ça retourne l'objet courant
    {
        $this->name = $name;
        return $this;
    }

    public function getExcerpt(): ?string
    {
        if($this->content === null) {
            return null;
        }
        return nl2br(strip_tags(TextHelper::excerpt($this->content, 70)));
    }

    public function getContent(): ?string
    {
        return strip_tags(nl2br($this->content)); // Le nl3br vient avant le htmlentities 
    }

    public function getFormatContent(): ?string
    {
        return nl2br(strip_tags($this->content)); // Le nl2br vient avant le htmlentities 
    }

    /*
        public function getMarkdownDescription(): ?string
        {
            $parseDown = new Parsedown();
            $parseDown->setSafeMode(true);
            return $parseDown->text($this->description);
        }

        public function getExcerpt(): ?string
        {
            if($this->description === null) {
                return null;
            }
            $parseDown = new Parsedown();
            $parseDown->setSafeMode(true);
            $text = $parseDown->text($this->description);
            return TextHelper::excerpt(nl2br(strip_tags($text)), 80);
        }
    */

    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    public function getCreatedAt(): DateTime
    {
        return new DateTime($this->created_at);
    }

    public function setCreatedAt($dateTime): self
    {
        $this->created_at = $dateTime;
        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): self
    {
        $this->slug = $slug;
        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage($image): self
    {
        if(is_array($image) && !empty($image['tmp_name'])) {
            if(!empty($this->image)) {
                $this->oldimage = $this->image;
            }
            $this->pendingUpload = true;
            $this->image = $image['tmp_name'];
        }
        if(is_string($image) && !empty($image)) {
            $this->image = $image;
        }
        return $this;
    }

    public function getOldImage(): ?string
    {
        return $this->oldimage;
    }

    public function shouldUpload(): bool
    {
        return $this->pendingUpload;
    }

    public function getImageURL(string $format): ?string
    {
        if(empty($this->getImage())) {
            return null;
        }
        return '/uploads/posts/' . $this->image . '_' . $format . '.jpg';
    }

    public function getCategories(): array {
        return $this->categories;
    }
    public function setCategories(array $categories): self {
        $this->categories = $categories;
        return $this;
    }
    public function getCategoriesIds(): array {
        $ids = [];
        foreach($this->categories as $category) {
            $ids[] = $category->getID();
        }
        return $ids;
    }
    public function addCategory(Category $category): void {
        $this->categories[] = $category;
        $category->setPost($this);
    }

}