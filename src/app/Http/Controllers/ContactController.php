<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
class ContactController extends Controller
{
    public function index()
    {
        return view('index');
    } 

    public function confirm(ContactRequest $request)
    {
        $contact = $request->only([
            'last_name', 
            'first_name', 
            'gender', 
            'email', 
            'tel1', 
            'tel2', 
            'tel3', 
            'address', 
            'building', 
            'category_id', 
            'detail'
            ]);
        return view('confirm', ['contact' => $contact]); 
    }

    public function store(ContactRequest $request)
    {
        $contact = $request->only([
            'last_name', 
            'first_name', 
            'gender', 
            'email', 
            'address', 
            'building', 
            'category_id', 
            'detail'
            ]);
            $contact['tel'] = $request->tel1 . $request->tel2 . $request->tel3;
        Contact::create($contact);
        return view('thanks');
    }
}

