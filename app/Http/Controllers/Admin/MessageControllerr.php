<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\SupportReplyMail;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MessageControllerr extends Controller
{

    public function store(Request $request)
    {
        $message=ContactUs::find($request->message_id);
       $cantact= ContactUs::create([
            'user_id'=>$message->user_id,
            "message"=>$request->reply,
            "email"=>$message->email,
            'salon_id'=>$message->salon_id,
        ]);
        $title='Glowing';
        $description='Support Reply  sucessfully';
        if(!is_null($cantact->user_id)){
            notifyByFirebase($title,$description,(array)$cantact->user->fcm_token);
        }

        Mail::to($message->email)->send(new SupportReplyMail($request->reply));


        return back();
    }
    public function destroy($id){
        ContactUs::find($id)->delete();
        return back();
    }

}
