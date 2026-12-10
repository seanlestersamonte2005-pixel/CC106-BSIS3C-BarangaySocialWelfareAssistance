<?php
namespace App\Http\Controllers;
use App\Models\Beneficiary;
use App\Models\Household;
use App\Models\AssistanceRecord;
class ReportController extends Controller
{
    public function index() { $types=['Financial','Medical','Burial','Educational','In-kind']; $summary=[]; foreach($types as $type) $summary[$type]=AssistanceRecord::where('assistance_type',$type)->count(); return view('reports.index',['beneficiaryCount'=>Beneficiary::count(),'householdCount'=>Household::count(),'assistanceCount'=>AssistanceRecord::count(),'summary'=>$summary,'recent'=>AssistanceRecord::with('beneficiary')->latest()->take(10)->get()]); }
}
