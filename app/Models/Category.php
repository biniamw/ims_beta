<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\{Product,Regitem};

class Category extends Model
{
    //use HasFactory;
    protected $table='categories';
    public $primarykey='id';
    public $timestamps=true;
    protected $fillable=['categories_id','Name','description','ActiveStatus','CreatedBy','CreatedDate','IsDeleted'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Inside App\Models\Category.php

public function services()
{
    // If services are stored in the products table
    return $this->hasMany(Regitem::class, 'CategoryId', 'id');
}
}
