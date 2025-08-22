<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    public function visiteur()
{
    return $this->belongsTo(Visiteur::class);
}

public function site()
{
    return $this->belongsTo(Site::class);
}
protected $fillable = [
    'visiteur_id',
    'site_id',
    'nombre_personnes',
    'date_reservation',
];

}
