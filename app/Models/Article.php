<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Temporarily mock findOrFail for demo binding
    public static function findOrFail($id)
    {
        // Return a mock Article instance with demo data
        $article = new self();
        $article->id = $id;
        $article->title = "Demo Article Title #$id";
        $article->content = "This is the content of the demo article with ID $id.";
        return $article;
    }
}
