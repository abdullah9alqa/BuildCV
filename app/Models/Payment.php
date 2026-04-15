<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $session_uuid
 * @property string $email
 * @property string|null $stripe_id
 * @property string $status
 * @property string|null $pdf_path
 */
final class Payment extends Model
{
    protected $fillable = [
        'session_uuid',
        'email',
        'stripe_id',
        'amount',
        'status',
        'pdf_path',
    ];
}
