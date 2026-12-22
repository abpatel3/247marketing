<?php

namespace App\Models;

use App\Models\Concerns\HasEncryptedRouteKey;
use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    use HasEncryptedRouteKey;
    protected $fillable = [
        'topic',
        'name',
        'phone',
        'email',
        'message',
        'status',
        'ip_address',
        'crm_status',
        'crm_response',
    ];
}
