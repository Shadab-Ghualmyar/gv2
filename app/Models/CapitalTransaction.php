<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CapitalTransaction extends Model { protected $fillable=['type','amount','transaction_date','description','reference_type','reference_id','user_id']; protected $casts=['transaction_date'=>'date']; }
