<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Rules\DateRangeRule;
use Illuminate\View\View;
 
class UserController extends Controller
{    
     /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): View
    {
        return view('form');
    }
 
     /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
                'start_date' => ['required', 'date','after_or_equal:today'],
                'end_date'   => ['required','date',new DateRangeRule(5,20),
                ],

                
            ]);       
             
        return back()->with('success', 'User created successfully.');
    }
}