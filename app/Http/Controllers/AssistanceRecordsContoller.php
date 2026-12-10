<?php
namespace App\Http\Controllers;
use App\Models\AssistanceRecord;
use App\Models\Beneficiary;
use Illuminate\Http\Request;
class AssistanceRecordController extends Controller
{
    public function index(Request $request) { $q=AssistanceRecord::with('beneficiary')->latest(); if($request->filled('search')) $q->where('assistance_type','like','%'.$request->search.'%')->orWhereHas('beneficiary',fn($b)=>$b->where('first_name','like','%'.$request->search.'%')->orWhere('last_name','like','%'.$request->search.'%')); return view('assistance.index',['items'=>$q->paginate(10)->withQueryString()]); }
    public function create() { return view('assistance.form',['item'=>new AssistanceRecord(),'beneficiaries'=>Beneficiary::orderBy('last_name')->get()]); }
    public function store(Request $r) { AssistanceRecord::create($this->validated($r)); return redirect()->route('assistance-records.index')->with('success','Assistance record added.'); }
    public function edit(AssistanceRecord $assistance_record) { return view('assistance.form',['item'=>$assistance_record,'beneficiaries'=>Beneficiary::orderBy('last_name')->get()]); }
    public function update(Request $r,AssistanceRecord $assistance_record) { $assistance_record->update($this->validated($r)); return redirect()->route('assistance-records.index')->with('success','Assistance record updated.'); }
    public function destroy(AssistanceRecord $assistance_record) { $assistance_record->delete(); return back()->with('success','Assistance record deleted.'); }
    private function validated(Request $r): array { return $r->validate(['beneficiary_id'=>'required|exists:beneficiaries,id','assistance_type'=>'required|in:Financial,Medical,Burial,Educational,In-kind','description'=>'nullable|string|max:1000','amount'=>'nullable|numeric|min:0','date_received'=>'required|date','status'=>'required|in:Pending,Approved,Released,Rejected']); }
}
