<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\Accreditation;
use App\Models\EventProposal;
use App\Models\FinancialReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OsadsController extends Controller
{
    private function currentOrg()
    {
        return Organization::firstOrCreate(
            ['name' => 'Sample Student Organization'],
            ['acronym' => 'SSO']
        );
    }

    // Figure 1: Login Page
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
        }
        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // Figure 2: Dashboard
    public function dashboard()
    {
        $org = $this->currentOrg();

        $all = collect()
            ->merge(Accreditation::where('organization_id', $org->id)->get()->map(fn($i) => [
                'document' => 'Annual Accreditation',
                'date' => $i->created_at,
                'status' => $i->status,
            ]))
            ->merge(EventProposal::where('organization_id', $org->id)->get()->map(fn($i) => [
                'document' => $i->title,
                'date' => $i->created_at,
                'status' => $i->status,
            ]))
            ->merge(FinancialReport::where('organization_id', $org->id)->get()->map(fn($i) => [
                'document' => 'Financial Report: ' . $i->activity_name,
                'date' => $i->created_at,
                'status' => $i->status,
            ]))
            ->sortByDesc('date');

        $counts = [
            'pending'  => $all->where('status', 'Pending')->count(),
            'revision' => $all->where('status', 'For Revision')->count(),
            'approved' => $all->where('status', 'Approved')->count(),
        ];

        return view('osads.dashboard', [
            'org' => $org,
            'counts' => $counts,
            'recentSubmissions' => $all->take(5),
        ]);
    }

    // Figure 3: Accreditation
    public function accreditation()
    {
        return view('osads.accreditation', ['org' => $this->currentOrg()]);
    }

    public function storeAccreditation(Request $request)
    {
        $org = $this->currentOrg();
        $request->validate([
            'academic_year' => 'required|string',
            'constitution'  => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'officers'      => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'action_plan'   => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        Accreditation::create([
            'organization_id'   => $org->id,
            'academic_year'     => $request->academic_year,
            'constitution_path' => $request->file('constitution')?->store('accreditations', 'public'),
            'officers_path'     => $request->file('officers')?->store('accreditations', 'public'),
            'action_plan_path'  => $request->file('action_plan')?->store('accreditations', 'public'),
            'status'            => 'Pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Accreditation application submitted.');
    }

    // Figure 4: Events
    public function events()
    {
        return view('osads.events', ['org' => $this->currentOrg()]);
    }

    public function storeEvent(Request $request)
    {
        $org = $this->currentOrg();
        $request->validate([
            'title'         => 'required|string|max:255',
            'proposed_date' => 'required|date',
            'venue'         => 'required|string|max:255',
            'objectives'    => 'required|string',
            'document'      => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        EventProposal::create([
            'organization_id' => $org->id,
            'title'           => $request->title,
            'proposed_date'   => $request->proposed_date,
            'venue'           => $request->venue,
            'objectives'      => $request->objectives,
            'document_path'   => $request->file('document')?->store('events', 'public'),
            'status'          => 'Pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Event proposal submitted.');
    }

    // Figure 5: Financial
    public function financial()
    {
        return view('osads.financial', ['org' => $this->currentOrg()]);
    }

    public function storeFinancial(Request $request)
    {
        $org = $this->currentOrg();
        $request->validate([
            'activity_name'  => 'required|string|max:255',
            'funds_received' => 'required|numeric|min:0',
            'expenses'       => 'required|numeric|min:0',
            'receipt'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        FinancialReport::create([
            'organization_id'   => $org->id,
            'activity_name'     => $request->activity_name,
            'funds_received'    => $request->funds_received,
            'expenses'          => $request->expenses,
            'remaining_balance' => $request->funds_received - $request->expenses,
            'receipt_path'      => $request->file('receipt')?->store('financials', 'public'),
            'status'            => 'Pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Financial report submitted.');
    }

    // Figure 6: Records & Reports
    public function records(Request $request)
    {
        $org = $this->currentOrg();
        $search = $request->input('q');

        $chartData = [
            'accreditation' => Accreditation::count(),
            'events'        => EventProposal::count(),
            'financial'     => FinancialReport::count(),
        ];

        $records = collect()
            ->merge(Accreditation::with('organization')->get()->map(fn($i) => [
                'document' => 'Accreditation Form',
                'org'      => $i->organization->name,
                'status'   => $i->status,
                'date'     => $i->created_at,
            ]))
            ->merge(EventProposal::with('organization')->get()->map(fn($i) => [
                'document' => 'Event Proposal: ' . $i->title,
                'org'      => $i->organization->name,
                'status'   => $i->status,
                'date'     => $i->created_at,
            ]))
            ->merge(FinancialReport::with('organization')->get()->map(fn($i) => [
                'document' => 'Financial Report: ' . $i->activity_name,
                'org'      => $i->organization->name,
                'status'   => $i->status,
                'date'     => $i->created_at,
            ]))
            ->when($search, fn($c) => $c->filter(fn($r) => str_contains(strtolower($r['document']), strtolower($search))))
            ->sortByDesc('date');

        return view('osads.records', compact('org', 'chartData', 'records', 'search'));
    }
}