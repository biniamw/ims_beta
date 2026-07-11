<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class DN_medical_question_option extends Model
{
use HasFactory;
protected $table = 'dn_medical_question_options';
protected $fillable = ['name', 'concet_spa_questions_id', 'required', 'is_visible', 'type', 'statuses_id', 'users_id', 'remark'];
// Relationships
use SoftDeletes;
protected $dates = ['deleted_at'];
public function question()
{
    return $this->belongsTo(DN_medical_question::class, 'concet_spa_questions_id');
}

// public function status()
// {
//   return $this->belongsTo(Status::class, 'statuses_id');
// }

public function user()
{
    return $this->belongsTo(User::class, 'users_id');
}

    public function entry()
    {
        return $this->belongsTo(DN_medical_question_entry::class, 'concet_spa_questions_id');
    }

    public function questionEntry(): BelongsTo
    {
        return $this->belongsTo(DN_medical_question_entry::class, 'concet_spa_questions_id');
    }
}
