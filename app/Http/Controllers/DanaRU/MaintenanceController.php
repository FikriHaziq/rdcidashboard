<?php

namespace App\Http\Controllers\DanaRU;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DanaRU\DruMainFund;
use App\Models\DanaRU\DruDistFund;
use App\Models\DanaRU\DruProject;
use App\Models\DanaRU\DruDistributionPlanForm;
use App\Models\DanaRU\DruKpiTemplate;
use App\Models\DanaRU\DruKpi;
use App\Models\DanaRU\DruKpiPic;
use App\Models\DanaRU\DruExpensesRecord;
use App\Models\User;
use App\Models\Parameter;
use App\Models\Status;
use App\Models\MasterList\MasterlistDruYear;
use App\Http\Controllers\DatatableController;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Validator;

class MaintenanceController extends Controller
{
    public function tabungIndukIndex(Request $request){
        if ($request->ajax()) {
            return DatatableController::mainFund();
        }
        return view('dana-ru.maintenance.main-fund.index');
    }

    public function tabungIndukCreate(){
        return view('dana-ru.maintenance.main-fund.create');
    }

    public function tabungIndukStore(Request $request){
        $request->validate([
            'program_id' => 'required',
            'bpki_id' => 'required',
            'code' => 'required|unique:dru_main_funds,code',
            'name' => 'required',
            'status' => 'required',
        ],
        [
            'program_id.required' => 'Sila pilih program utama.',
            'bpki_id.required' => 'Sila pilih jenis perbelanjaan.',
            'code.required' => 'Sila masukkan kod.',
            'code.unique' => 'Kod ini telah didaftar.',
            'name.required' => 'Sila masukkan deskripsi.',
            'status.required' => 'Sila pilih status.',
        ]);
        $main_fund = new DruMainFund;
        $main_fund->program_id = $request->program_id;
        $main_fund->bpki_id = $request->bpki_id;
        $main_fund->code = $request->code;
        $main_fund->name = $request->name;
        $main_fund->apply_to_all = 1;
        $main_fund->is_draft = $request->submit_btn;
        $main_fund->status = $request->status;
        $main_fund->save();
        session()->flash('success', "Tabung Induk telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.tabung-induk');
    }

    public function tabungIndukEdit($id){
        $main_fund = DruMainFund::findOrFail($id);
        return view('dana-ru.maintenance.main-fund.edit', compact('main_fund'));
    }

    public function tabungIndukUpdate($id, Request $request){
        $request->validate([
            'program_id' => 'required',
            'bpki_id' => 'required',
            'code' => 'required|unique:dru_main_funds,code,'.$id,
            'name' => 'required',
            'status' => 'required',
        ],
        [
            'program_id.required' => 'Sila pilih program utama.',
            'bpki_id.required' => 'Sila pilih jenis perbelanjaan.',
            'code.required' => 'Sila masukkan kod.',
            'code.unique' => 'Kod ini telah didaftar.',
            'name.required' => 'Sila masukkan deskripsi.',
            'status.required' => 'Sila pilih status.',
        ]);
        $main_fund = DruMainFund::findOrFail($id);
        $main_fund->program_id = $request->program_id;
        $main_fund->bpki_id = $request->bpki_id;
        $main_fund->code = $request->code;
        $main_fund->name = $request->name;
        $main_fund->apply_to_all = 1;
        $main_fund->is_draft = $request->submit_btn;
        $main_fund->status = $request->status;
        $main_fund->save();
        session()->flash('success', "Tabung Induk telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.tabung-induk');
    }

    public function tabungIndukDelete($id){
        $main_fund = DruMainFund::findOrFail($id);
        // Still used: tabung agihan link by code (dru_dist_funds.tabung_induk), projek by id (dru_projects.main_fund_id)
        $in_use = DruDistFund::where('tabung_induk', $main_fund->code)->exists()
            || DruProject::where('main_fund_id', $main_fund->id)->exists();
        if ($in_use) {
            session()->flash('error', "Tabung induk ini masih digunakan oleh tabung agihan/projek; tidak boleh dipadam.");
            return redirect()->route('dana-ru.maintenance.tabung-induk');
        }
        $main_fund->delete();
        session()->flash('success', "Tabung Induk telah berjaya dipadam.");
        return redirect()->route('dana-ru.maintenance.tabung-induk');
    }

    public function tabungIndukActivateAll(){
        DruMainFund::whereIsDraft(1)->whereNotNull('program_id')
        ->chunkById(100, function ($chunks) {
            foreach ($chunks as $chunk) {
                DruMainFund::where('id', $chunk->id)
                    ->update(['is_draft' => 0]);
            }
        });
        session()->flash('success', "Semua tabung induk draf telah berjaya diaktifkan.");
        return back();
    }

    public function projectIndex(Request $request, $year = null){
        $yearData = MasterlistDruYear::select('year')->distinct()->first();
        $yearOptions = [];
        for ($i=$yearData->year; $i <= date('Y'); $i++) { 
            array_push($yearOptions, $i);
        }
        if(!$year) $year = $yearOptions[count($yearOptions)-1] ?? date('Y');
        if ($request->ajax()) {
            return DatatableController::project($year);
        }
        return view('dana-ru.maintenance.project.index', compact('year', 'yearOptions'));
    }

    public function projectCreate($year = null){
        $yearData = MasterlistDruYear::select('year')->distinct()->first();
        $yearOptions = [];
        for ($i=$yearData->year; $i <= date('Y'); $i++) { 
            array_push($yearOptions, $i);
        }
        if(!$year) $year = $yearOptions[count($yearOptions)-1] ?? date('Y');
        return view('dana-ru.maintenance.project.create', compact('year', 'yearOptions'));
    }

    public function projectStore(Request $request){
        $request->validate([
            'code' => 'required',
            'code_2' => 'required',
            'title' => 'required',
            'status' => 'required',
        ],
        [
            'code.required' => 'Sila masukkan kod projek.',
            'code_2.required' => 'Sila masukkan kod subprojek.',
            'title.required' => 'Sila nama projek.',
            'status.required' => 'Sila pilih status.',
        ]);
        $check_project = DruProject::where('year', $request->year)->where('code', $request->code)->where('code_2', $request->code_2)->where('status', 'active')->first();
        if($check_project){
            session()->flash('error', "Projek ini telah berdaftar.");
            return redirect()->back()->withInput($request->input());
        }
        $main_fund_code = getMainFundByFormula($request->code, $request->code_2);

        $main_fund = DruMainFund::whereCode($main_fund_code)->whereStatus('active')->first();
        if(!$main_fund){
            $main_fund = new DruMainFund;
            $main_fund->apply_to_all = 1; 
            $main_fund->is_draft = 1; 
            $main_fund->code = $main_fund_code; 
            $main_fund->save();
        }
        $project = new DruProject;
        $project->program_id = $main_fund->program_id ?? null;
        $project->main_fund_id = $main_fund->id;
        $project->code = $request->code;
        $project->year = $request->year;
        $project->code_2 = $request->code_2;
        $project->title = $request->title;
        $project->is_fixed_subproject = 'Y';
        $project->type = 'single';
        $project->is_draft = $request->submit_btn;
        $project->status = $request->status;
        $project->save();
        session()->flash('success', "Projek telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.project', $request->year);
    }

    public function projectEdit($id){
        $project = DruProject::find($id);
        return view('dana-ru.maintenance.project.edit', compact('project'));
    }

    public function projectUpdate($id, Request $request){
        $request->validate([
            'code' => 'required',
            'code_2' => 'required',
            'title' => 'required',
            'status' => 'required',
        ],
        [
            'code.required' => 'Sila masukkan kod projek.',
            'code_2.required' => 'Sila masukkan kod subprojek.',
            'title.required' => 'Sila nama projek.',
            'status.required' => 'Sila pilih status.',
        ]);
        $check_project = DruProject::where('year', $request->year)->where('code', $request->code)->where('id', '!=', $id)->where('code_2', $request->code_2)->where('status', 'active')->first();
        if($check_project){
            session()->flash('error', "Projek ini telah berdaftar.");
            return redirect()->back()->withInput($request->input());
        }
        $main_fund_code = getMainFundByFormula($request->code, $request->code_2);

        $main_fund = DruMainFund::whereCode($main_fund_code)->whereStatus('active')->first();
        if(!$main_fund){
            $main_fund = new DruMainFund;
            $main_fund->apply_to_all = 1; 
            $main_fund->is_draft = 1; 
            $main_fund->code = $main_fund_code; 
            $main_fund->save();
        }
        $project = DruProject::find($id);
        $project->program_id = $main_fund->program_id ?? null;
        $project->main_fund_id = $main_fund->id;
        $project->code = $request->code;
        $project->year = $request->year;
        $project->code_2 = $request->code_2;
        $project->title = $request->title;
        $project->is_fixed_subproject = 'Y';
        $project->type = 'single';
        $project->is_draft = $request->submit_btn;
        $project->status = $request->status;
        $project->save();
        session()->flash('success', "Projek telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.project', $request->year);
    }

    public function projectDelete($id){
        $main_fund = DruProject::find($id);
        $year = $main_fund->year;
        $main_fund->delete();
        session()->flash('success', "Tabung Induk telah berjaya dipadam.");
        return redirect()->route('dana-ru.maintenance.project', $year);
    }

    public function projectActivateAll($year){
        DruProject::from('dru_projects as dp')
        ->select('dp.id as dp_id')
        ->leftJoin('dru_main_funds AS dmf', 'dmf.id', '=', 'dp.main_fund_id')
        ->where('dp.is_draft', 1)->whereNotNull('dmf.program_id')->where('dmf.is_draft', 0)->where('dp.year', $year)
        ->chunkById(100, function ($chunks) {
            foreach ($chunks as $chunk) {
                DruProject::where('id', $chunk->dp_id)
                    ->update(['is_draft' => 0]);
            }
        }, 'dp_id');
        session()->flash('success', "Data is successfully activated");
        return back();
    }

    public function projectDuplicate($from_year, $to_year){
        DruProject::where('year',$from_year)
        ->chunkById(100, function ($chunks) use ($to_year){
            foreach ($chunks as $chunk) {
                DruProject::updateOrCreate(
                    ['year' => $to_year, 'code' => $chunk->code, 'code_2' => $chunk->code_2],
                    [
                        'year' => $to_year, 
                        'title' => $chunk->title, 
                        'code' => $chunk->code, 
                        'code_2' => $chunk->code_2,
                        'program_id' => $chunk->program_id,
                        'is_fixed_subproject' => $chunk->is_fixed_subproject,
                        'type' => $chunk->type,
                        'main_fund_id' => $chunk->main_fund_id,
                        'status' => $chunk->status,
                        'is_draft' => $chunk->is_draft,
                    ]
                ); 
            }
        });
        session()->flash('success', "Data is successfully activated");
        return redirect()->route('dana-ru.maintenance.project', $to_year);
    }

    public function tabungAgihanIndex(Request $request){
        if ($request->ajax()) {
            return DatatableController::distFund();
        }
        return view('dana-ru.maintenance.dist-fund.index');
    }

    public function tabungAgihanCreate(){
        return view('dana-ru.maintenance.dist-fund.create');
    }

    public function tabungAgihanStore(Request $request){
        // dd($request->all());
        $request->validate([
            'faculty_code' => 'required',
            'code' => 'required',
            'code_2' => [
                'required',
                Rule::unique(DruDistFund::class)->where(function ($query) use ($request) {
                    return $query->where('faculty_code', $request->faculty_code)
                                ->where('code', $request->code);
                }),
            ],
            'title' => 'required',
            'status' => 'required',
        ],
        [
            'faculty_code.required' => 'Sila masukkan kod.',
            'code.required' => 'Sila masukkan kod projek.',
            'code_2.required' => 'Sila masukkan kod subprojek.',
            'code_2.unique' => 'Tabung ini telah didaftar.',
            'title.required' => 'Sila masukkan deskripsi.',
            'status.required' => 'Sila pilih status.',
        ]);
        $tabung_induk = getMainFundByFormula($request->code, $request->code_2);
        $main_fund = self::registeredMainFundOrFail($tabung_induk);
        $dist_fund = new DruDistFund;
        $dist_fund->title = $request->title;
        $dist_fund->faculty_code = $request->faculty_code;
        $dist_fund->code = $request->code;
        $dist_fund->code_2 = $request->code_2;
        $dist_fund->program_id = $main_fund->program_id;
        $dist_fund->bpki_id = $main_fund->bpki_id;
        $dist_fund->tabung_induk = $tabung_induk;
        $dist_fund->is_draft = $request->submit_btn;
        $dist_fund->status = $request->status;
        $dist_fund->save();
        session()->flash('success', "Tabung agihan telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.tabung-agihan');
    }

    // The tabung induk a tabung agihan code maps to must be registered; otherwise send the user back with an error under the code field
    private static function registeredMainFundOrFail($tabung_induk){
        $main_fund = $tabung_induk !== '' && $tabung_induk !== null ? DruMainFund::where('code', $tabung_induk)->first() : null;
        if (!$main_fund) {
            throw ValidationException::withMessages([
                'code' => $tabung_induk !== '' && $tabung_induk !== null
                    ? "Tabung induk {$tabung_induk} belum didaftarkan. Sila daftar di Maintenance → Tabung Induk dahulu."
                    : "Kod projek ini tidak memetakan kepada mana-mana tabung induk. Sila semak kod projek dan subprojek.",
            ]);
        }
        return $main_fund;
    }

    public function tabungAgihanEdit($id){
        $dist_fund = DruDistFund::findOrFail($id);
        return view('dana-ru.maintenance.dist-fund.edit', compact('dist_fund'));
    }

    public function tabungAgihanUpdate($id, Request $request){
        $request->validate([
            'faculty_code' => 'required',
            'code' => 'required',
            'code_2' => [
                'required',
                Rule::unique(DruDistFund::class)
                ->ignore($id)->where(function ($query) use ($request) {
                    return $query->where('faculty_code', $request->faculty_code)
                                ->where('code', $request->code);
                }),
            ],
            'title' => 'required',
            'status' => 'required',
        ],
        [
            'faculty_code.required' => 'Sila masukkan kod.',
            'code.required' => 'Sila masukkan kod projek.',
            'code_2.required' => 'Sila masukkan kod subprojek.',
            'code_2.unique' => 'Tabung ini telah didaftar.',
            'title.required' => 'Sila masukkan deskripsi.',
            'status.required' => 'Sila pilih status.',
        ]);

        $tabung_induk = getMainFundByFormula($request->code, $request->code_2);
        $main_fund = self::registeredMainFundOrFail($tabung_induk);
        $dist_fund = DruDistFund::findOrFail($id);
        $dist_fund->title = $request->title;
        $dist_fund->faculty_code = $request->faculty_code;
        $dist_fund->code = $request->code;
        $dist_fund->code_2 = $request->code_2;
        $dist_fund->program_id = $main_fund->program_id;
        $dist_fund->bpki_id = $main_fund->bpki_id;
        $dist_fund->tabung_induk = $tabung_induk;
        $dist_fund->is_draft = $request->submit_btn;
        $dist_fund->status = $request->status;
        $dist_fund->save();
        session()->flash('success', "Tabung Agihan telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.tabung-agihan');
    }

    public function tabungAgihanDelete($id){
        $dist_fund = DruDistFund::findOrFail($id);
        // Still used by cadangan agihan forms: project_id (the form's tabung agihan) or project_id_transfer (agihan semula target)
        $in_use = DruDistributionPlanForm::where('project_id', $dist_fund->id)
            ->orWhere('project_id_transfer', $dist_fund->id)->exists();
        if ($in_use) {
            session()->flash('error', "Tabung agihan ini masih digunakan dalam cadangan agihan; tidak boleh dipadam.");
            return redirect()->route('dana-ru.maintenance.tabung-agihan');
        }
        $dist_fund->delete();
        session()->flash('success', "Tabung Agihan telah berjaya dipadam.");
        return redirect()->route('dana-ru.maintenance.tabung-agihan');
    }

    public function tabungAgihanActivateAll(){
        DruDistFund::from('dru_dist_funds as ddf')
        ->select(['ddf.id'])
        ->join('parameters AS f', function ($join){
            $join->on('f.original_code', '=', 'ddf.faculty_code');
        })
        ->join('dru_main_funds AS dmf', function ($join){
            $join->on('dmf.code', '=', 'ddf.tabung_induk');
        })
        ->where('ddf.is_draft', 1)
        // chunk on ddf.id: a bare "id" is ambiguous with the joined parameters/dru_main_funds tables
        ->chunkById(100, function ($chunks) {
            foreach ($chunks as $chunk) {
                DruDistFund::where('id', $chunk->id)
                    ->update(['is_draft' => 0]);
            }
        }, 'ddf.id', 'id');
        session()->flash('success', "Semua tabung agihan draf telah berjaya diaktifkan.");
        return back();
    }
    
    // A KPI template (Asas Agihan or KPI) is in use while any cadangan agihan KPI row (dru_kpis: asas agihan and KPI lines,
    // dru_kpi_pics: PIC KPI lines) or laporan perbelanjaan record (dru_expenses_records) points at it
    private static function kpiTemplateInUse($id){
        return DruKpi::where('kpi_template_id', $id)->exists()
            || DruKpiPic::where('kpi_template_id', $id)->exists()
            || DruExpensesRecord::where('kpi_template_id', $id)->exists();
    }

    public function asasAgihanIndex(Request $request){
        if ($request->ajax()) {
            return DatatableController::mainKpi();
        }
        return view('dana-ru.maintenance.main-kpi.index');
    }

    public function asasAgihanCreate(){
        return view('dana-ru.maintenance.main-kpi.create');
    }

    public function asasAgihanStore(Request $request){
        $request->validate([
            'title' => 'required',
            'active' => 'required|in:Y,N',
        ],
        [
            'title.required' => 'Sila isi tajuk.',
            'active.required' => 'Sila pilih status.',
            'active.in' => 'Status tidak sah.',
        ]);
        $main_kpi = new DruKpiTemplate;
        $main_kpi->title = $request->title;
        $main_kpi->type = "main";
        $main_kpi->display_level = "all";
        $main_kpi->active = $request->active;
        $main_kpi->save();
        session()->flash('success', "Asas agihan telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.asas-agihan');
    }

    public function asasAgihanEdit($id){
        $main_kpi = DruKpiTemplate::where('type', 'main')->findOrFail($id);
        return view('dana-ru.maintenance.main-kpi.edit', compact('main_kpi'));
    }

    public function asasAgihanUpdate($id, Request $request){
        $request->validate([
            'title' => 'required',
            'active' => 'required|in:Y,N',
        ],
        [
            'title.required' => 'Sila isi tajuk.',
            'active.required' => 'Sila pilih status.',
            'active.in' => 'Status tidak sah.',
        ]);
        $main_kpi = DruKpiTemplate::where('type', 'main')->findOrFail($id);
        $main_kpi->title = $request->title;
        $main_kpi->active = $request->active;
        $main_kpi->updated_at = now();
        $main_kpi->save();
        session()->flash('success', "Asas Agihan telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.asas-agihan');
    }

    public function asasAgihanDelete($id){
        $main_kpi = DruKpiTemplate::where('type', 'main')->findOrFail($id);
        if (self::kpiTemplateInUse($main_kpi->id)) {
            session()->flash('error', "Asas agihan ini masih digunakan dalam cadangan agihan atau laporan perbelanjaan; tidak boleh dipadam. Tukar status kepada Not Active jika tidak mahu digunakan lagi.");
            return redirect()->route('dana-ru.maintenance.asas-agihan');
        }
        $main_kpi->delete();
        session()->flash('success', "Asas Agihan telah berjaya dipadam.");
        return redirect()->route('dana-ru.maintenance.asas-agihan');
    }

    public function kpiIndex(Request $request){
        if ($request->ajax()) {
            return DatatableController::kpi();
        }
        return view('dana-ru.maintenance.kpi.index');
    }

    public function kpiCreate(){
        return view('dana-ru.maintenance.kpi.create');
    }

    public function kpiStore(Request $request){
        $request->validate([
            'title' => 'required',
            'active' => 'required|in:Y,N',
        ],
        [
            'title.required' => 'Sila isi tajuk.',
            'active.required' => 'Sila pilih status.',
            'active.in' => 'Status tidak sah.',
        ]);
        $kpi = new DruKpiTemplate;
        $kpi->title = $request->title;
        $kpi->type = "kpi";
        $kpi->display_level = "all";
        $kpi->active = $request->active;
        $kpi->save();
        session()->flash('success', "KPI telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.kpi');
    }

    public function kpiEdit($id){
        $kpi = DruKpiTemplate::where('type', 'kpi')->findOrFail($id);
        return view('dana-ru.maintenance.kpi.edit', compact('kpi'));
    }

    public function kpiUpdate($id, Request $request){
        $request->validate([
            'title' => 'required',
            'active' => 'required|in:Y,N',
        ],
        [
            'title.required' => 'Sila isi tajuk.',
            'active.required' => 'Sila pilih status.',
            'active.in' => 'Status tidak sah.',
        ]);
        $kpi = DruKpiTemplate::where('type', 'kpi')->findOrFail($id);
        $kpi->title = $request->title;
        $kpi->active = $request->active;
        $kpi->updated_at = now();
        $kpi->save();
        session()->flash('success', "KPI telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.kpi');
    }

    public function kpiDelete($id){
        $kpi = DruKpiTemplate::where('type', 'kpi')->findOrFail($id);
        if (self::kpiTemplateInUse($kpi->id)) {
            session()->flash('error', "KPI ini masih digunakan dalam cadangan agihan atau laporan perbelanjaan; tidak boleh dipadam. Tukar status kepada Not Active jika tidak mahu digunakan lagi.");
            return redirect()->route('dana-ru.maintenance.kpi');
        }
        $kpi->delete();
        session()->flash('success', "KPI telah berjaya dipadam.");
        return redirect()->route('dana-ru.maintenance.kpi');
    }

    public function facultyIndex(Request $request){
        if ($request->ajax()) {
            return DatatableController::faculty();
        }
        return view('dana-ru.maintenance.faculty.index');
    }

    public function facultyCreate($original_code = null, $short = null){
        return view('dana-ru.maintenance.faculty.create', compact('original_code', 'short'));
    }

    public function facultyStore(Request $request){
        $request->validate([
            'code' => 'required|unique:parameters,code',
            'original_code' => 'required',
            'parameter_name' => 'required',
            'description_1' => 'required',
            'active' => 'required',
        ],
        [
            'code.required' => 'Sila masukkan kod.',
            'code.unique' => 'Fakulti ini telah berdaftar.',
            'original_code.required' => 'Sila masukkan kod asal.',
            'parameter_name.required' => 'Sila masukkan nama singkatan fakulti.',
            'description_1.required' => 'Sila masukkan kod nama penuh fakulti.',
            'active.required' => 'Sila pilih status.',
        ]);
        $faculty = new Parameter;
        $faculty->group_id = $request->parent_id ? 2 : 1;
        $faculty->code = $request->code;
        $faculty->original_code = $request->original_code;
        $faculty->parameter_name = $request->parameter_name;
        $faculty->parent_id = $request->parent_id;
        $faculty->description_1 = $request->description_1;
        $faculty->active = $request->active;
        $faculty->save();
        session()->flash('success', "Fakulti telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.faculty');
    }

    public function facultyEdit($id){
        $faculty = Parameter::findOrFail($id);
        return view('dana-ru.maintenance.faculty.edit', compact('faculty'));
    }

    public function facultyUpdate($id, Request $request){
        $request->validate([
            'code' => 'required|unique:parameters,code,'.$id,
            'original_code' => 'required',
            'parameter_name' => 'required',
            'description_1' => 'required',
            'active' => 'required',
            'parent_id' => ['nullable', Rule::notIn([(string) $id])],
        ],
        [
            'code.required' => 'Sila masukkan kod.',
            'code.unique' => 'Fakulti ini telah berdaftar.',
            'original_code.required' => 'Sila masukkan kod asal.',
            'parameter_name.required' => 'Sila masukkan nama singkatan fakulti.',
            'description_1.required' => 'Sila masukkan kod nama penuh fakulti.',
            'active.required' => 'Sila pilih status.',
            'parent_id.not_in' => 'Fakulti tidak boleh menjadi induk kepada dirinya sendiri.',
        ]);
        $faculty = Parameter::findOrFail($id);
        $faculty->group_id = $request->parent_id ? 2 : 1;
        $faculty->code = $request->code;
        $faculty->original_code = $request->original_code;
        $faculty->parameter_name = $request->parameter_name;
        $faculty->parent_id = $request->parent_id;
        $faculty->description_1 = $request->description_1;
        $faculty->active = $request->active;
        $faculty->save();
        session()->flash('success', "Fakulti telah berjaya disimpan.");
        return redirect()->route('dana-ru.maintenance.faculty');
    }

    public function facultyDelete($id){
        $faculty = Parameter::findOrFail($id);
        if (Parameter::where('parent_id', $faculty->id)->where('group_id', 2)->exists()) {
            session()->flash('error', "Fakulti ini masih mempunyai sub-fakulti; padam atau pindahkan sub-fakulti dahulu.");
            return redirect()->route('dana-ru.maintenance.faculty');
        }
        $faculty->delete();
        session()->flash('success', "Fakulti telah berjaya dipadam.");
        return redirect()->route('dana-ru.maintenance.faculty');
    }

    public function userIndex(Request $request){
        if ($request->ajax()) {
            return DatatableController::userList();
        }
        return view('dana-ru.maintenance.user.index');
    }

    public function UserEdit($id){
        $user = User::findOrFail($id);
        $role_radis_label = null;
        if($user){
            $data = json_decode($user->role_radis ?? '[]');
            if(count($data) > 0) $role_radis_label = $data[0];
        }
        return view('dana-ru.maintenance.user.edit', compact('user', 'role_radis_label'));
    }

    public function UserUpdate($id, Request $request){
        $request->validate([
            'role' => 'required|in:super_admin,admin,faculty',
            'status' => 'required|in:verified,pending',
        ],
        [
            'role.required' => 'Sila pilih role.',
            'role.in' => 'Role tidak sah.',
            'status.required' => 'Sila pilih status.',
            'status.in' => 'Status tidak sah.',
        ]);
        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->status = $request->status;
        $user->save();
        session()->flash('success', "User telah berjaya dikemaskini.");
        return redirect()->route('dana-ru.maintenance.user');
    }

    public function verificationLabelIndex(){
        $cadangan_agihan = (object)[
            "level1" => Status::whereModuleId(1)->whereSort(2)->first()->next_level_desc ?? null,
            "level2" => Status::whereModuleId(1)->whereSort(5)->first()->next_level_desc ?? null
        ];
        $laporan_perbelanjaan = (object)[
            "level1" => Status::whereModuleId(2)->whereSort(2)->first()->next_level_desc ?? null
        ];
        // dd($cadangan_agihan, $laporan_perbelanjaan);
        return view('dana-ru.maintenance.verification-label.index', compact('cadangan_agihan', 'laporan_perbelanjaan'));
    }

    private const FORM_TYPES = ['cadangan_agihan', 'laporan_perbelanjaan'];

    // Errors go to the bag named after a valid form type (the page shows them under that form's fields).
    // An invalid type, or an error the fields can't show (type, sort, counts), also goes to the 'error' flash that alert.blade.php shows.
    private static function backWithFormErrors($validator, Request $request){
        $bag = in_array($request->type, self::FORM_TYPES, true) ? $request->type : 'default';
        $redirect = redirect()->back()->withErrors($validator, $bag)->withInput();
        $errors = $validator->errors();
        foreach (['type', 'sort', 'name', 'label'] as $field) {
            if ($errors->has($field)) return $redirect->with('error', $errors->first($field));
        }
        foreach ($errors->keys() as $key) {
            if (str_starts_with($key, 'sort.')) return $redirect->with('error', $errors->first($key));
        }
        return $redirect;
    }

    public function verificationLabelUpdate(Request $request){
        $validator = Validator::make($request->all(), [
            'level1' => 'required',
            'level2' => 'required_if:type,cadangan_agihan',
            'type' => 'required|in:'.implode(',', self::FORM_TYPES),
        ],
        [
            'level1.required' => 'Sila masukkan label level 1.',
            'level2.required_if' => 'Sila masukkan label level 2.',
            'type.required' => 'Sila pilih jenis.',
            'type.in' => 'Jenis tidak sah.',
        ]);

        if ($validator->fails()) {
            return self::backWithFormErrors($validator, $request);
        }
        if($request->type == 'cadangan_agihan'){
            $submit_status = Status::whereModuleId(1)->whereIn('sort', [2,3])->get();
            if($submit_status){
                foreach($submit_status as $status){
                    $status->next_level_desc = $request->level1;
                    $status->save();
                }
            }
            $verified_status = Status::whereModuleId(1)->whereSort(5)->first();
            if($verified_status){
                $verified_status->next_level_desc = $request->level2;
                $verified_status->save();
            }
        } else {
            $submit_status = Status::whereModuleId(2)->whereIn('sort', [2,3])->get();
            if($submit_status){
                foreach($submit_status as $status){
                    $status->next_level_desc = $request->level1;
                    $status->save();
                }
            }
        }
        session()->flash('success', "Label pengesahan telah berjaya dikemaskini.");
        return redirect()->route('dana-ru.maintenance.verification-label');
    }

    public function statusIndex(){
        $cadangan_agihan = Status::whereModuleId(1)->where('sort', '!=', 1)->orderBy('sort')->get();
        $laporan_perbelanjaan = Status::whereModuleId(2)->where('sort', '!=', 1)->orderBy('sort')->get();

        return view('dana-ru.maintenance.status.index', compact('cadangan_agihan', 'laporan_perbelanjaan'));
    }

    public function statusUpdate(Request $request){
        // dd($request->all());
        $sort_count = is_array($request->sort) ? count($request->sort) : 0;
        $validator = Validator::make($request->all(), [
            'sort' => 'required|array|min:1',
            'sort.*' => 'required|integer',
            'name' => 'required|array|size:'.$sort_count,
            'label' => 'required|array|size:'.$sort_count,
            'name.*' => 'required',
            'label.*' => 'required',
            'type' => 'required|in:'.implode(',', self::FORM_TYPES),
        ],
        [
            'sort.required' => 'Tiada status untuk dikemaskini.',
            'sort.array' => 'Tiada status untuk dikemaskini.',
            'sort.min' => 'Tiada status untuk dikemaskini.',
            'sort.*.required' => 'Status tidak sah.',
            'sort.*.integer' => 'Status tidak sah.',
            'name.required' => 'Sila masukkan nama status.',
            'name.array' => 'Sila masukkan nama status.',
            'name.size' => 'Bilangan nama status tidak sepadan dengan senarai status.',
            'label.required' => 'Sila masukkan label status.',
            'label.array' => 'Sila masukkan label status.',
            'label.size' => 'Bilangan label status tidak sepadan dengan senarai status.',
            'name.*.required' => 'Sila masukkan nama status.',
            'label.*.required' => 'Sila masukkan label status.',
            'type.required' => 'Sila pilih jenis.',
            'type.in' => 'Jenis tidak sah.',
        ]);

        if ($validator->fails()) {
            return self::backWithFormErrors($validator, $request);
        }
        if($request->type == 'cadangan_agihan'){
            foreach (array_values($request->sort) as $key => $item) {
                if ((int) $item === 1) continue; // sort 1 (Draft) is not on the page and is never changed
                $status = Status::whereModuleId(1)->whereSort($item)->first();
                if($status){
                    $status->name = array_values($request->name)[$key];
                    $status->description = array_values($request->label)[$key];
                    $status->save();
                }
            }
        } else {
            foreach (array_values($request->sort) as $key => $item) {
                if ((int) $item === 1) continue; // sort 1 (Draft) is not on the page and is never changed
                $status = Status::whereModuleId(2)->whereSort($item)->first();
                if($status){
                    $status->name = array_values($request->name)[$key];
                    $status->description = array_values($request->label)[$key];
                    $status->save();
                }
            }
        }
        session()->flash('success', "Status telah berjaya dikemaskini.");
        return redirect()->route('dana-ru.maintenance.status');
    }
}
