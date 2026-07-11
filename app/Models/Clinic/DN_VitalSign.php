<?php

namespace App\Models\Clinic;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;
use Carbon\Carbon;
use App\Models\{employe,actions};

class DN_VitalSign extends Model
{
    use HasFactory;

    protected $table = 'dn_vital_signs';

    protected $fillable = [
        'vital_sign_id', 'appointment_id', 'blood_pressure', 'pulse',
        'blood_sugar_level', 'random_blood_sugar', 'weight', 'temperature',
        'encoded_by', 'expires_on', 'remark', 'status', 'temp_status','doctor_id'
    ];

protected $casts = [
    'expires_on' => 'date:Y-m-d',
    'created_at' => 'datetime:Y-m-d H:i:s',
];

    /**
     * The "booted" method handles logic automatically when the model is called.
     */
    protected static function booted()
{
    static::retrieved(function ($vitalSign) {
        $voidStatus = config('dn_constants.void_vital_sign_status'); // 6
        $expiredStatus = config('dn_constants.expired_vital_sign_status'); // 4
        // Ensure we have a date to compare
        if (!$vitalSign->expires_on) return;
        /**
         * Logic: If today's date is strictly AFTER the expires_on date.
         * Example: If expires_on is 2026-02-21, it becomes expired on 2026-02-22.
         */
        $isPastExpiration = Carbon::today()->gt($vitalSign->expires_on->startOfDay());
        if (
            $vitalSign->status != $voidStatus &&
            $vitalSign->status != $expiredStatus &&
            $isPastExpiration
        ) {
            $vitalSign->status = $expiredStatus;
            // We use updateQuietly() to change the status without
            // triggering other model events or changing 'updated_at'
            $vitalSign->updateQuietly(['status' => $expiredStatus]);
        }
    });
}

    public static function formatID($idVal) {
        return str_pad($idVal, 6, '0', STR_PAD_LEFT);
    }

    public function appointment(): BelongsTo {
        return $this->belongsTo(DN_Appointment::class, 'appointment_id');
    }

    public function actions() {
        return $this->hasMany(\App\Models\actions::class, 'pageid')
            ->where('pagename', 'vital_sign')
            ->join('users', 'actions.user_id', '=', 'users.id')
            ->orderBy('actions.id', 'desc')
            ->select(['actions.*', 'users.FullName as user']);
    }

    public function encoder(): BelongsTo {
        return $this->belongsTo(User::class, 'encoded_by', 'id');
    }

    public function doctor() {
        return $this->belongsTo(employe::class, 'doctor_id', 'id');
    }
}
