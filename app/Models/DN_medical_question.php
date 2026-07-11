<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DN_medical_question extends Model
{
    use HasFactory;
    protected $table = 'dn_medical_questions';

    protected $fillable = ['title', 'description', 'remark', 'statuses_id', 'service_type', 'users_id', 'categories_id', 'services_id', 'language'];

    // Relationships

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public static function actions($id)
    {
        // Define the relationship with the actions table
        // $actions = $this->hasMany(actions::class, 'pageid');

        // Join the users table to get the username or fullname
        return actions::where('pageid', '=', $id)
            ->where('pagename', 'like', '%spa_settings%')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }


    public function status()
    {
        return $this->belongsTo(status::class, 'statuses_id');
    }

    public function service()
    {
        return $this->belongsTo(service::class, 'services_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'categories_id');
    }

    public function entries()
    {
        return $this->hasMany(DN_medical_question_entry::class, 'concet_spas_id');
    }
}
