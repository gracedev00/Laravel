<?php
/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $content
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
        protected $fillable = ['title', 'slug', 'content'];

}
