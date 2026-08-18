<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Mail\TestMail;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    //
    public function index(Request $request)
    {
        Mail::to('nandoliyaakash990@gmail.com')->send(new TestMail([
            'name'=>"Akash",
            'title' => 'Welcome',
            'body' => 'Good morning !',
            'file' => $request->file('document'),
        ]));
    }
}
