<?php
// app/Models/PreferredTime.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreferredTime extends Model
{
    use HasFactory;

    protected $fillable = ['from', 'to','to_label','from_label'];
}
