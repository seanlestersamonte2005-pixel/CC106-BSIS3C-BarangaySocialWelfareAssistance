<?php
namespace App\Http\Controllers;
use App\Models\Beneficiary;
use App\Models\Household;
use Illuminate\Http\Request;
class BeneficiaryController extends Controller
{
    public function index(Request $request) {
        $q = Beneficiary::with('household')->latest();
        if ($request->filled('search')) $q->where(function($s) use ($request) { $s->where('first_name','like','%'.$request->search.'%')->orWhere('last_name','like','%'.$request->search.'%'); });
        return view('beneficiaries.index',['items'=>$q->paginate(10)->withQueryString()]);
    }
    public function create() { return view('beneficiaries.form',['item'=>new Beneficiary(),'households'=>Household::orderBy('household_number')->get()]); }
    public function store(Request $request) { $data=$this->validated($request); Beneficiary::create($data); return redirect()->route('beneficiaries.index')->with('success','Beneficiary added successfully.'); }
    public function edit(Beneficiary $beneficiary) { return view('beneficiaries.form',['item'=>$beneficiary,'households'=>Household::orderBy('household_number')->get()]); }
    public function update(Request $request,Beneficiary $beneficiary) { $beneficiary->update($this->validated($request)); return redirect()->route('beneficiaries.index')->with('success','Beneficiary updated successfully.'); }
    public function destroy(Beneficiary $beneficiary) { $beneficiary->delete(); return back()->with('success','Beneficiary deleted.'); }
    private function validated(Request $r): array { return $r->validate(['first_name'=>'required|string|max:100','middle_name'=>'nullable|string|max:100','last_name'=>'required|string|max:100','sex'=>'required|in:Male,Female','birth_date'=>'nullable|date','address'=>'required|string|max:255','contact_number'=>'nullable|string|max:30','household_id'=>'nullable|exists:households,id']); }
}
