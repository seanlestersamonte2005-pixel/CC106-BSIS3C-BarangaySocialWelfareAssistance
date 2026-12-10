<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Beneficiary extends Model
{
    protected $fillable = ['first_name','middle_name','last_name','sex','birth_date','address','contact_number','household_id'];
    public function household() { return $this->belongsTo(Household::class); }
    public function assistanceRecords() { return $this->hasMany(AssistanceRecord::class); }
}
