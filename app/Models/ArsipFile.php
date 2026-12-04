<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArsipFile extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function arsip()
    {
        return $this->belongsTo(Arsip::class);
    }

    public static function deteksiJenis($file)
    {
        $ext = strtolower($file->getClientOriginalExtension());
        
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            return 'foto';
        } elseif (in_array($ext, ['mp4', 'avi', 'mkv', 'mov', 'webm'])) {
            return 'video';
        } else {
            return 'dokumen';
        }
    }
}