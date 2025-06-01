<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;
    protected $table = 'tbl_slider'; // Khớp với bảng thật
    protected $primaryKey = 'slider_id';
    public $timestamps = true;

}
