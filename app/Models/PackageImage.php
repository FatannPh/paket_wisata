<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageImage extends Model
{
    protected $fillable = ['package_id','url'];
    public function package(){ return $this->belongsTo(Package::class); }
}
