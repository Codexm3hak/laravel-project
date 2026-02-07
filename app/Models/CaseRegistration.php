<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'case_type',
        'case_details',
        'lawyer_id',
        'document_path',
        'status',
    ];

    /**
     * Get the client (user) who registered the case.
     */
    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the lawyer assigned to the case.
     */
    public function lawyer()
    {
        return $this->belongsTo(User::class, 'lawyer_id');
    }
}
