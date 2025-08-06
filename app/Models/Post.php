<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// using eloquent to connect model to database 
class Post extends Model
{
    use HasFactory;
    
    // if the table name is not the plural of model name, then using this code to customize table name
    // protected table = 'name_of_custom_table'


    protected $fillable = ['title', 'author', 'slug', 'body'];
    /*
    to avoid mess assignment, lets define some colom using 2 method
    1st method is using $fillable that point some coloms that can fill
    2nd method is using $guarded that point some coloms that can not fill */


    // Eager Loading Example in Model using $with
    protected $with = ['author', 'category'];

    // Eloquent Relationships Inverese of User 
    public function author():BelongsTo
    {
        return  $this->belongsTo(User::class);
    }
    // Eloquent Relationships Inverese of Category 

    public function category():BelongsTo
    {
        return  $this->belongsTo(Category::class);
    }


    // query scope eloquent  
    public function scopeFilter(Builder $query, array $filters): void
    {
        //general filter (only by title of post)
        $query->when($filters['search'] ?? false, function($query, $search)
        {
            return $query->where('title', 'like','%' . $search . '%');
        });

        //filter when in category page
        $query->when($filters['category'] ?? false, function($query, $category)
        {
            return $query->whereHas('category', function(Builder $query) use ($category){
                $query->where('slug', $category);
            });
        });

        //filter when in author page
        $query->when($filters['author'] ?? false, function($query, $author)
        {
            return $query->whereHas('author', function(Builder $query) use ($author){
                $query->where('username', $author);
            });
        });


    }
}
