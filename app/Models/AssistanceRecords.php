<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AssistanceRecord extends Model
{
    protected $fillable = ['beneficiary_id','assistance_type','description','amount','date_received','status'];
    protected $casts = ['date_received' => 'date'];
    public function beneficiary() { return $this->belongsTo(Beneficiary::class); }
}
