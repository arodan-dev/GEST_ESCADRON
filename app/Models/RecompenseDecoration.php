<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecompenseDecoration extends Model
{
    use HasFactory;
    protected $table = 'recompenses_decorations'; // table exacte
    protected $fillable = ['personnel_id','libelle_recompense_decoration','motif','date', 'pdf_file'];
    public function personnel() { return $this->belongsTo(Personnel::class); }
}
