<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimulationController extends Controller
{
    public function index()
    {
        return view('simulation.index');
    }

    public function submit(Request $request)
    {
        // Validate the form input
        $request->validate([
            'phishing_email' => 'required',
        ]);

        // Determine which email the user selected
        $selectedEmail = $request->input('phishing_email');
        $correctAnswer = 'email1'; // The first email is the phishing one

        // Prepare feedback based on user selection
        if ($selectedEmail == $correctAnswer) {
            $feedback = 'Correct! The first email is a phishing attempt.';
        } else {
            $feedback = 'Incorrect! Be cautious of emails that seem too good to be true.';
        }

        // Pass the feedback to the view
        return redirect()->route('simulation')->with('feedback', $feedback);
    }
}
