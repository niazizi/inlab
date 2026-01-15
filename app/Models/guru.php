<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class guru extends Model
{
    protected $fillable = ['name','photo','subject_name'];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}