<?php

namespace App\Http\Controllers\DanaRU;

use App\Http\Controllers\Controller;
use App\Models\ApprovalApp;
use App\Models\DruLog;
use App\Models\DanaRU\DruDistributionPlan;
use App\Models\DanaRU\DruDistributionPlanForm;
use Illuminate\Http\Request;

/**
 * Read-only "View Log" data for Dana RU timeline rows.
 *
 * A timeline row is an approval_apps record:
 *  - module_id 1: app_id = dru_distribution_plans.id      (Cadangan Agihan timeline)
 *  - module_id 2: app_id = dru_distribution_plan_forms.id (Senarai Agihan / Kewangan Program timeline)
 * The form contents at that step are the dru_logs snapshots stored for that row.
 */
class LogController extends Controller
{
    /** Form fields returned from a snapshot (no NRIC, no emails). */
    private const FORM_TEXT_FIELDS = [
        'mrun', 'bpki', 'ptj', 'project_title', 'chargeline', 'amount',
        'output', 'outcome', 'notes', 'commitment', 'pic_submission_term',
    ];

    /** Snapshot fields built with GROUP_CONCAT(... SEPARATOR "<br>"), returned as plain-text lists. */
    private const FORM_LIST_FIELDS = [
        'member_name', 'main_kpi_details', 'kpi_details', 'pic_kpi_details',
    ];

    public function show(Request $request, $approval_app_id)
    {
        $approval = ApprovalApp::find((int) $approval_app_id);
        if (!$approval || !in_array((int) $approval->module_id, [1, 2], true)) {
            return response()->json(['message' => 'Log tidak dijumpai.'], 404);
        }

        [$plan, $plan_form] = $this->resolveSubject($approval);
        if (!$plan) {
            return response()->json(['message' => 'Log tidak dijumpai.'], 404);
        }

        if (!$this->canView($approval, $plan_form)) {
            return response()->json(['message' => 'Anda tiada kebenaran untuk melihat log ini.'], 403);
        }

        // 1. Exact snapshot(s) stored against this row.
        $source = 'exact';
        $snapshot_row = $approval;
        $logs = DruLog::where('approval_app_id', $approval->id)->orderBy('id', 'desc')->get();

        // 2. Otherwise the nearest earlier row (same module/app, index <= this row) that has a snapshot.
        if ($logs->isEmpty()) {
            $source = 'nearest_previous';
            $snapshot_row = ApprovalApp::where('module_id', $approval->module_id)
                ->where('app_id', $approval->app_id)
                ->where('index', '<=', $approval->index)
                ->where('id', '!=', $approval->id)
                ->whereExists(function ($q) {
                    $q->selectRaw('1')->from('dru_logs')->whereColumn('dru_logs.approval_app_id', 'approval_apps.id');
                })
                ->orderBy('index', 'desc')->orderBy('id', 'desc')
                ->first();
            $logs = $snapshot_row
                ? DruLog::where('approval_app_id', $snapshot_row->id)->orderBy('id', 'desc')->get()
                : collect();
        }

        if ($logs->isEmpty()) {
            $source = 'none';
            $snapshot_row = null;
        }

        // Optional ?log_id= picks one entry of the history; default is the newest.
        $selected = $logs->first();
        if ($request->filled('log_id')) {
            $selected = $logs->firstWhere('id', (int) $request->query('log_id'));
            if (!$selected) {
                return response()->json(['message' => 'Log tidak dijumpai.'], 404);
            }
        }

        return response()->json([
            'approval' => $this->approvalData($approval),
            'snapshot_source' => $source,
            'snapshot_approval_id' => $snapshot_row->id ?? null,
            'snapshot' => $selected ? $this->snapshotData($selected, $approval) : null,
            'previous_submission' => $selected && $snapshot_row
                ? $this->previousSubmission($selected, $snapshot_row, $approval)
                : null,
            'history' => $logs->map(fn ($log) => [
                'log_id' => $log->id,
                'type' => $log->type,
                'category' => $log->category,
                'created_at' => optional($log->created_at)->toIso8601String(),
            ])->values(),
        ]);
    }

    /** @return array{0: ?DruDistributionPlan, 1: ?DruDistributionPlanForm} */
    private function resolveSubject(ApprovalApp $approval): array
    {
        if ((int) $approval->module_id === 1) {
            return [DruDistributionPlan::find($approval->app_id), null];
        }
        $plan_form = DruDistributionPlanForm::find($approval->app_id);
        return [$plan_form?->distribution_plan, $plan_form];
    }

    /**
     * Same rules the app already uses to show these timelines:
     *  - super_admin: everything.
     *  - module 1 (plan): Cadangan Agihan access (dru_bca) or its approvers (dru_pca_1, dru_pca_2).
     *  - module 2 (plan form): the form's PIC (leader email = logged-in email), as in Senarai Agihan.
     */
    private function canView(ApprovalApp $approval, ?DruDistributionPlanForm $plan_form): bool
    {
        $user = user();
        if (!$user || !isset($user->id)) {
            return false;
        }
        if (($user->role ?? null) === 'super_admin') {
            return true;
        }
        if ((int) $approval->module_id === 1) {
            foreach (['dru_bca', 'dru_pca_1', 'dru_pca_2'] as $code) {
                if (getAccessControl($code)) {
                    return true;
                }
            }
            return false;
        }
        $pic_email = $plan_form?->pic?->email;
        return $pic_email && !empty($user->email) && strcasecmp(trim($pic_email), trim($user->email)) === 0;
    }

    /**
     * For a SUBMIT snapshot: the SUBMIT snapshot of the closest earlier approval row
     * (same module_id/app_id, lower index), for comparing forms by id. Otherwise null.
     */
    private function previousSubmission(DruLog $selected, ApprovalApp $snapshot_row, ApprovalApp $approval): ?array
    {
        if (strtoupper((string) $selected->type) !== 'SUBMIT') {
            return null;
        }

        $previous = DruLog::from('dru_logs as log')
            ->join('approval_apps as app', 'app.id', '=', 'log.approval_app_id')
            ->where('app.module_id', $snapshot_row->module_id)
            ->where('app.app_id', $snapshot_row->app_id)
            ->where('app.index', '<', $snapshot_row->index)
            ->where('log.type', 'SUBMIT')
            ->orderBy('app.index', 'desc')
            ->orderBy('log.id', 'desc')
            ->select('log.*', 'app.index as approval_index', 'app.created_at as approval_created_at')
            ->first();

        if (!$previous) {
            return null;
        }

        return [
            'approval_id' => (int) $previous->approval_app_id,
            'index' => (int) $previous->approval_index,
            'approval_created_at' => $previous->approval_created_at
                ? \Illuminate\Support\Carbon::parse($previous->approval_created_at)->toIso8601String()
                : null,
            'snapshot' => $this->snapshotData($previous, $approval),
        ];
    }

    private function approvalData(ApprovalApp $approval): array
    {
        $status = $approval->getStatus;
        return [
            'id' => $approval->id,
            'index' => (int) $approval->index,
            'module_id' => (int) $approval->module_id,
            'app_id' => (int) $approval->app_id,
            'status_id' => is_numeric($approval->status) ? (int) $approval->status : $approval->status,
            'status_label' => $status ? strtoupper($status->description ?? $status->name) : null,
            'comment' => $approval->comment,
            'by' => $approval->user ? strtoupper($approval->user->name) : null,
            'created_at' => optional($approval->created_at)->toIso8601String(),
            'files' => $approval->files->map(fn ($file) => [
                'id' => $file->id,
                'filename' => $file->filename,
                'download_url' => route('dana-ru.cadangan-agihan.file.download', $file->id, false),
            ])->values(),
        ];
    }

    private function snapshotData(DruLog $log, ApprovalApp $approval): array
    {
        $data = json_decode($log->data, true) ?: [];
        $targeted = $log->targeted_data ? (json_decode($log->targeted_data, true) ?: []) : [];
        $plan = $data['dru_distribution_plan'] ?? [];
        $forms = collect($data['dru_distribution_plan_form'] ?? []);

        $focus = $targeted['plan_form_id'] ?? null;
        if ((int) $approval->module_id === 2) {
            // Module 2 rows belong to one plan form: never return the plan's other forms.
            $focus = (int) $approval->app_id;
            $forms = $forms->filter(fn ($form) => (int) ($form['id'] ?? 0) === $focus);
        }

        return [
            'log_id' => $log->id,
            'type' => $log->type,
            'category' => $log->category,
            'created_at' => optional($log->created_at)->toIso8601String(),
            'plan' => [
                'id' => $plan['id'] ?? null,
                'year' => $plan['year'] ?? null,
                'amount' => $plan['amount'] ?? null,
                'status' => $plan['status'] ?? null,
            ],
            'focus_plan_form_id' => $focus !== null ? (int) $focus : null,
            'forms' => $forms->map(fn ($form) => $this->formData($form))->values(),
            'kpi_pics' => isset($targeted['kpi_pics']) && is_array($targeted['kpi_pics'])
                ? collect($targeted['kpi_pics'])->map(fn ($kpi) => [
                    'kpi_template_id' => $kpi['kpi_template_id'] ?? null,
                    'count' => $kpi['count'] ?? null,
                    'amount' => $kpi['amount'] ?? null,
                    'total' => $kpi['total'] ?? null,
                ])->values()
                : null,
        ];
    }

    private function formData(array $form): array
    {
        $out = ['id' => isset($form['id']) ? (int) $form['id'] : null, 'pic_name' => $form['pic_name'] ?? null];
        foreach (self::FORM_TEXT_FIELDS as $field) {
            $out[$field] = $form[$field] ?? null;
        }
        foreach (self::FORM_LIST_FIELDS as $field) {
            $out[$field] = $this->splitList($form[$field] ?? null);
        }
        return $out;
    }

    /** "- a<br>- b" (GROUP_CONCAT output) -> ["a", "b"], plain text. */
    private function splitList(?string $value): array
    {
        if ($value === null || $value === '') {
            return [];
        }
        return collect(preg_split('/<br\s*\/?>/i', $value))
            ->map(fn ($item) => trim(preg_replace('/^-\s+/', '', strip_tags($item))))
            ->filter(fn ($item) => $item !== '')
            ->values()
            ->all();
    }
}
