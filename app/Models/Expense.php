<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Expense extends Model { protected $fillable=['title','expense_type','amount','expense_date','notes','user_id']; protected $casts=['expense_date'=>'date']; }
