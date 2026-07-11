<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class DN_patient_medical_question_answer extends Model
{
use HasFactory;
protected $table = 'dn_patient_medical_question_answers';

protected $fillable = [
    'client_concents_id',
    'concet_spa_questions_id',
    'concet_spa_questions_options_id',
    'statuses_id',
    'users_id',
    'descripiton',
    'remark',
    'text_answer',
    'is_visible',
];

use SoftDeletes;
protected $dates = ['deleted_at'];
/**
 * Relationships      $table->string('text_answer')->nullable(); // YYYY-MM


*/

public function clientConcent()
{
    return $this->belongsTo(client_concent::class, 'client_concents_id');
}

// public function status()
// {
//   return $this->belongsTo(Status::class, 'statuses_id');
// }

public function user()
{
    return $this->belongsTo(User::class, 'users_id');
}

// Match the exact columns from your database snapshot
    public function medicalQuestionEntry(): BelongsTo
    {
        // 🌟 DB column is 'concet_spa_questions_id'
        return $this->belongsTo(DN_medical_question_entry::class, 'concet_spa_questions_id', 'id');
    }

    public function medicalQuestionOption(): BelongsTo
    {
        // 🌟 DB column is 'concet_spa_questions_options_id'
        return $this->belongsTo(DN_medical_question_option::class, 'concet_spa_questions_options_id', 'id');
    }

}
