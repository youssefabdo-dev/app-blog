<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
 
class Tag extends Model
{
    // يسمح باستعمال Tag::factory()
    use HasFactory;
 
    protected $fillable = ['name', 'slug'];
 
    // الرابط يستعمل slug بدل id
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
 
    // متعدد إلى متعدد عبر الجدول post_tag
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
 