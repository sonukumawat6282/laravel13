<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FileUploadController extends Controller
{
    public function upload(Request $request)
    {
       
         $file = $request->file('img');
         $fileName = time() . '.' . $file->extension();
         $file->move(public_path('uploads'), $fileName);
    }
}
