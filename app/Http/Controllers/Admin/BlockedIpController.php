<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlockedIp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class BlockedIpController extends Controller
{
    public function __construct()
    {
        // Protect all methods with a permission
        $this->middleware('can:gerer-ips-bloquees');
    }

    /**
     * Display a listing of the blocked IPs.
     */
    public function index(): View
    {
        $blockedIps = BlockedIp::latest()->paginate(20);
        return view('admin.security.blocked-ips.index', compact('blockedIps'));
    }

    /**
     * Show the form for creating a new blocked IP.
     */
    public function create(): View
    {
        return view('admin.security.blocked-ips.create');
    }

    /**
     * Store a newly created blocked IP in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ip_address' => ['required', 'ip', 'unique:blocked_ips,ip_address'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        BlockedIp::create($validated);

        // Important: Clear the cache so the middleware gets the updated list
        Cache::forget('blocked_ips_list');

        return redirect()->route('admin.blocked-ips.index')
                         ->with('success', 'IP address has been successfully blocked.');
    }

    /**
     * Remove the specified blocked IP from storage.
     */
    public function destroy(BlockedIp $blockedIp): RedirectResponse
    {
        $blockedIp->delete();

        // Important: Clear the cache so the middleware gets the updated list
        Cache::forget('blocked_ips_list');

        return redirect()->route('admin.blocked-ips.index')
                         ->with('success', 'IP address has been successfully unblocked.');
    }
}