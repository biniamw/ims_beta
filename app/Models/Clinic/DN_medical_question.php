<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// Group import matching your exact file casing
use App\Models\{Category, actions, Service, status, User};

class DN_medical_question extends Model
{
    use HasFactory;

    protected $table = 'dn_medical_questions';

    protected $fillable = [
        'title', 'description', 'remark', 'statuses_id',
        'service_type', 'users_id', 'categories_id', 'services_id', 'language'
    ];

    // Relationships

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public static function actions($id)
    {
        // Using lowercase actions::class to match your import
        return actions::where('pageid', '=', $id)
            ->where('pagename', 'like', '%spa_settings%')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->get(['actions.*', 'users.FullName as user']);
    }

    public function status()
    {
        // Using lowercase status::class to match your import
        return $this->belongsTo(status::class, 'statuses_id');
    }

    public function service()
    {
        // Using uppercase Service::class to match your import
        return $this->belongsTo(Service::class, 'services_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'categories_id');
    }

    public function entries()
    {
        return $this->hasMany(DN_medical_question_entry::class, 'concet_spas_id');
    }

    public function questionEntries()
    {
        return $this->hasMany(DN_medical_question_entry::class, 'concet_spas_id');
    }

    public function patientAnswers()
    {
        return $this->hasMany(DN_patient_medical_question::class, 'medical_question_id');
    }
}
