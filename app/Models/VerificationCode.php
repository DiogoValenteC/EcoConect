<?php 


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerificationCode extends Model
{
    protected $fillable = ['user_id','code_hash','expires_at','attempts','last_sent_at'];
    protected $casts = ['expires_at' => 'datetime','last_sent_at' => 'datetime'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
