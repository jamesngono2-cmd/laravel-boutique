<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('vitrine.contact');
    }
    public function store(ContactRequest $request)
    {
        dd($request->all());
        return view('vitrine.contact');
    }
}
