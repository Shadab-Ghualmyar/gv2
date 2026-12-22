<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Customer extends Model { protected $fillable=['name','phone','description']; public function sales(){return $this->hasMany(Sale::class);} public function payments(){return $this->hasMany(Payment::class);} public function borrows(){return $this->hasMany(Borrow::class);} }
