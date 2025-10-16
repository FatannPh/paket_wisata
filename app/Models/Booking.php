<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Booking extends Model
{
    protected $fillable = [
        'user_id','package_id','travel_date','people','note','total','status',
        'proof_image' // <— tambahkan ini
    ];

    public function user(){ return $this->belongsTo(User::class); }
    public function package(){ return $this->belongsTo(Package::class); }

    // Helper: ambil URL publik bukti
    public function getProofUrlAttribute()
    {
        return $this->proof_image ? Storage::url($this->proof_image) : null;
    }
}
