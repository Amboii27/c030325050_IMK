<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with(['participant', 'schedule.training', 'schedule.instructor'])
            ->latest('registered_at')
            ->paginate(15);

        return view('admin.registrations.index', compact('registrations'));
    }
}
