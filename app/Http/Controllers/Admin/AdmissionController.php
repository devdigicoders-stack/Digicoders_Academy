<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Admission;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdmissionController extends Controller
{
    /**
     * Display a listing of admissions with search, filters, & pagination.
     */
    public function index(Request $request)
    {
        $query = Admission::query();

        // 1. Search keyword (Name, Email)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 2. Mobile Filter (Phone, Guardian Mobile)
        if ($request->filled('mobile')) {
            $mobile = trim($request->mobile);
            $query->where(function ($q) use ($mobile) {
                $q->where('phone', 'like', "%{$mobile}%")
                    ->orWhere('guardian_mobile', 'like', "%{$mobile}%");
            });
        }

        // 3. Admission Mode / Branch Filter
        if ($request->filled('mode')) {
            $query->where('mode', $request->mode);
        }

        // 4. Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 5. Date From & Date To Filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Statistics for summary badges
        $stats = [
            'total' => Admission::count(),
            'new' => Admission::where('status', 'new')->count(),
            'contacted' => Admission::where('status', 'contacted')->count(),
            'follow_up' => Admission::where('status', 'follow_up')->count(),
            'enrolled' => Admission::where('status', 'enrolled')->count(),
            'online' => Admission::where('mode', 'Online')->count(),
            'lucknow' => Admission::where('mode', 'Lucknow')->count(),
            'kanpur' => Admission::where('mode', 'Kanpur')->count(),
            'gorakhpur' => Admission::where('mode', 'Gorakhpur')->count(),
        ];

        $admissions = $query->latest()->paginate(15)->withQueryString();

        return view('admin.admissions.index', compact('admissions', 'stats'));
    }

    /**
     * Store a newly created admission from Public Form.
     */
    public function store(Request $request)
    {
        $validated = $this->validateAdmission($request);

        $validated['source'] = 'Online Admission Form';
        $validated['status'] = 'new';

        $admission = Admission::create($validated);

        NotificationService::notifyAdmission($admission->name, $admission->course_name ?? 'Course');

        // Send Instant Rich HTML Email Notification to Admin
        $recipientEmail = env('ADMIN_OTP_EMAIL') ?: (Admin::first()?->email ?: 'admin@digicoders.in');
        $mailData = [
            'name' => $admission->name,
            'father_name' => $admission->father_name,
            'course_name' => $admission->course_name,
            'mode' => $admission->mode,
            'phone' => $admission->phone,
            'guardian_mobile' => $admission->guardian_mobile,
            'email' => $admission->email,
            'dob' => $admission->dob,
            'gender' => $admission->gender,
            'qualification' => $admission->qualification,
            'address' => $admission->address,
            'requestTime' => Carbon::now()->format('M d, Y h:i A'),
            'adminUrl' => route('admin.admissions.index'),
        ];

        try {
            Mail::send('emails.admission-enquiry', $mailData, function ($message) use ($recipientEmail, $admission) {
                $message->to($recipientEmail)
                    ->subject("🎓 New Admission: {$admission->name} ({$admission->course_name}) - DigiCoders Academy");
            });
        } catch (\Throwable $e) {
            // Silently handle mailer error in local dev
        }

        return redirect()->back()->with('success', 'Congratulations! Your admission form has been submitted successfully. Our admission team will contact you shortly.');
    }

    /**
     * Store a newly created admission from Admin Panel.
     */
    public function adminStore(Request $request)
    {
        $validated = $this->validateAdmission($request);

        $validated['source'] = 'Admin Dashboard';
        $validated['status'] = 'new';

        $admission = Admission::create($validated);

        NotificationService::notifyAdmission($admission->name, $admission->course_name ?? 'Course');

        return redirect()->route('admin.admissions.index')->with('success', 'Student admission recorded successfully.');
    }

    /**
     * Display the specified admission JSON for view modal.
     */
    public function show(Admission $admission)
    {
        return response()->json($admission);
    }

    /**
     * Update the specified admission record from Admin Panel.
     */
    public function update(Request $request, Admission $admission)
    {
        $validated = $this->validateAdmission($request);

        if ($request->has('status')) {
            $validated['status'] = $request->status;
        }

        $admission->update($validated);

        return redirect()->route('admin.admissions.index')->with('success', 'Admission details updated successfully!');
    }

    /**
     * Update status of an admission.
     */
    public function updateStatus(Request $request, Admission $admission)
    {
        $request->validate([
            'status' => 'required|string|in:new,contacted,follow_up,enrolled,rejected',
        ]);

        $admission->update(['status' => $request->status]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Status updated successfully!']);
        }

        return redirect()->back()->with('success', 'Admission status updated to '.strtoupper($request->status).'!');
    }

    /**
     * Remove the specified admission record.
     */
    public function destroy(Admission $admission)
    {
        $admission->delete();

        return redirect()->route('admin.admissions.index')->with('success', 'Admission record deleted successfully!');
    }

    /**
     * Helper validation method for admission fields.
     */
    private function validateAdmission(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email' => 'nullable|email|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string|max:20',
            'address' => 'required|string',
            'qualification' => 'required|string|max:100',
            'course_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'guardian_mobile' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'mode' => 'required|string|max:50',
        ], [
            'phone.regex' => 'Mobile number must start with 6, 7, 8, or 9 and be exactly 10 digits.',
            'guardian_mobile.regex' => 'Guardian mobile number must start with 6, 7, 8, or 9 and be exactly 10 digits.',
        ]);
    }
}
