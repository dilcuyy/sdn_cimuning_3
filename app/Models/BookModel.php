<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table            = 'books';
    protected $primaryKey       = 'id_book';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'title', 'author', 'category', 'grade_class', 'cover_image', 'pdf_file', 'price', 'qty', 'is_available'
    ];
}
