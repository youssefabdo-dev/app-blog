<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Category extends Model
{
    // يسمح باستعمال Category::factory()
    use HasFactory;
 
    // الحقول المسموح بتعبئتها دفعة واحدة
    protected $fillable = ['name', 'slug'];
 
    // الرابط يستعمل slug بدل id
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
 
    // التصنيف له مقالات كثيرة
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
 