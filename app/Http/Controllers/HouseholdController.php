<?php
namespace App\Http\Controllers;
use App\Models\Household;
use Illuminate\Http\Request;
class HouseholdController extends Controller
{
    public function index(Request $request) { $q=Household::withCount('beneficiaries')->latest(); if($request->filled('search')) $q->where('household_head','like','%'.$request->search.'%')->orWhere('household_number','like','%'.$request->search.'%'); return view('households.index',['items'=>$q->paginate(10)->withQueryString()]); }
    public function create() { return view('households.form',['item'=>new Household()]); }
    public function store(Request $r) { Household::create($this->validated($r)); return redirect()->route('households.index')->with('success','Household added successfully.'); }
    public function edit(Household $household) { return view('households.form',['item'=>$household]); }
    public function update(Request $r,Household $household) { $household->update($this->validated($r)); return redirect()->route('households.index')->with('success','Household updated successfully.'); }
    public function destroy(Household $household) { $household->delete(); return back()->with('success','Household deleted.'); }
    private function validated(Request $r): array { return $r->validate(['household_number'=>'required|string|max:50|unique:households,household_number,'.($r->route('household')?->id ?? 'NULL'),'household_head'=>'required|string|max:150','address'=>'required|string|max:255','contact_number'=>'nullable|string|max:30','members_count'=>'required|integer|min:1']); }
}
