<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TermAndCondition;

class TermsAndConditionsController extends Controller
{
    public function index(Request $request)
    {
        // Always use single fixed record (id = 1)
        $term = TermAndCondition::first();

        if ($request->isMethod('post')) {
            if ($term) {
                // Update existing record
                $term->update([
                    'content' => $request->content,
                ]);
            } else {
                // Create initial record
                TermAndCondition::create([
                    'id' => 1,
                    'content' => $request->content,
                    'status' => 1,
                ]);
            }

            return redirect()->back()->with('success', 'Terms & Conditions updated successfully!');
        }

        return view('terms_and_conditions.terms_and_conditions', compact('term'));
    }
}
