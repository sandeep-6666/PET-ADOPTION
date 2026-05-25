<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['admin_id', 'title', 'content', 'image_path'])]
class Blog extends Model
{
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
