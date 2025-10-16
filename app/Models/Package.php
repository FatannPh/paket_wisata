<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Package extends Model
{
    protected $fillable = [
        'destination_id','title','slug','excerpt','description','price','duration_days'
    ];

    // 1) Pastikan event model aktif
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($m) {
            if (empty($m->slug)) {
                $m->slug = Str::slug($m->title) . '-' . Str::random(5);
            }
        });
    }

    // 2) Mutator: kalau title di-set & slug masih kosong, set slug
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        if (empty($this->attributes['slug'])) {
            $this->attributes['slug'] = Str::slug($value) . '-' . Str::random(5);
        }
    }

    public function destination(){ return $this->belongsTo(Destination::class); }
    public function images(){ return $this->hasMany(PackageImage::class); }
    public function coverImage(){ return $this->hasOne(PackageImage::class)->ofMany('id','min'); }
    public function reviews(){ return $this->hasMany(Review::class); }
}
