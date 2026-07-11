<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;

class DN_medical_question_entry extends Model
{
use HasFactory;
protected $table = 'dn_medical_question_entries';

protected $fillable = ['question', 'required', 'concet_spas_id', 'type', 'statuses_id','is_visible', 'users_id'];

// Relationships
use SoftDeletes;

    protected $dates = ['deleted_at'];

public function concent()
{
    return $this->belongsTo(DN_medical_question::class, 'concet_spas_id');
}

// public function status()
// {
//   return $this->belongsTo(Status::class, 'statuses_id');
// }

public function user()
{
    return $this->belongsTo(User::class, 'users_id');
}

//   public function options()
//   {
//     return $this->hasMany(DN_medical_question_option::class, 'concet_spa_questions_id');
//   }

    public function question()
    {
        return $this->belongsTo(DN_medical_question::class, 'concet_spas_id');
    }

    public function options()
    {
        return $this->hasMany(DN_medical_question_option::class, 'concet_spa_questions_id');
    }

    public function medicalQuestion(): BelongsTo
    {
        return $this->belongsTo(DN_medical_question::class, 'concet_spas_id');
    }

    //     public function options(): HasMany
    // {
    //     return $this->hasMany(DN_medical_question_option::class, 'concet_spa_questions_id');
    // }

}
