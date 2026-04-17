<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Contact;

class PortofolioController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $skills = Skill::all();
        $experiences = Experience::all();
        $projects = Project::all();
        $contacts = Contact::all();

        return view('portofolio.index', compact(
            'profile',
            'skills',
            'experiences',
            'projects',
            'contacts'
        ));
    }
}