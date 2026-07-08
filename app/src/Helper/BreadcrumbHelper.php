<?php

namespace App\Helper;

class BreadcrumbHelper {

    private $crumbs = [];

    /**
     * Permet d'ajouter un crumb
     * @param string $title
     * @param string $url
     * @return BreadcrumbHelper
     */
    public function addCrumb(string $title, string $url): self
    {
        $this->crumbs[] = ['title' => $title, 'url' => $url];
        return $this;
    }

    /**
     * Permet de rendre le breadcrumb
     * @return string
     */
    public function render(): string
    {
        $html = '<nav aria-label="breadcrumb"><ol class="breadcrumb breadcrumb-chevron p-3 rounded-3">';
        foreach ($this->crumbs as $index => $crumb) {
            if ($index === count($this->crumbs) - 1) {
                $html .= '<li class="breadcrumb-item my-active" aria-current="page">' . htmlspecialchars($crumb['title']) . '</li>';
            } else {
                $html .= '<li class="breadcrumb-item"><a href="' . htmlspecialchars($crumb['url']) . '">' . htmlspecialchars($crumb['title']) . '</a></li>';
            }
        }
        $html .= '</ol></nav>';
        return $html;
    }

}