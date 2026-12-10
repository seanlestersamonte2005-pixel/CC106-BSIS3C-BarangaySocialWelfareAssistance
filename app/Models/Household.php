<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Household extends Model
{
    protected $fillable = ['household_number','household_head','address','contact_number','members_count'];
    public function beneficiaries() { return $this->hasMany(Beneficiary::class); }
}
