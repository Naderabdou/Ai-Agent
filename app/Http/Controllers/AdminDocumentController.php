<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminDocumentRequest;
use Illuminate\Support\Facades\DB;
use Laravel\Ai\Files\Document;
use Laravel\Ai\Stores;

class AdminDocumentController extends Controller
{
    public function index()
    {
        $documents = DB::table('legal_documents')->latest()->get();
        return view('admin.documents', compact('documents'));
    }

    public function store(AdminDocumentRequest $request)
    {
        $stored = Document::fromUpload($request->file('file'))->put();
        $store = Stores::get(env('LEGAL_STORE_ID'));
        $document = $store->add(Document::fromId($stored->id));

        DB::table('legal_documents')->insert([
            'name'          => $request->file('file')->getClientOriginalName(),
            'file_id'       => $stored->id,
            'store_file_id' => $document->id,
            'size'          => $request->file('file')->getSize(),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return back()->with('success', 'تم رفع الملف بنجاح');
    }

    public function destroy($id)
    {
        $doc = DB::table('legal_documents')->find($id);
        if (!$doc) abort(404);

        $store = Stores::get(env('LEGAL_STORE_ID'));
        $store->remove($doc->file_id, deleteFile: true);

        DB::table('legal_documents')->delete($id);

        return back()->with('success', 'تم حذف الملف');
    }
}
