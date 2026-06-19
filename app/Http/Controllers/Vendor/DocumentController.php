<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorDocument;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = auth()->user()->vendor->documents;
        $documentTypes = ['id_proof', 'address_proof', 'tax_certificate', 'business_license', 'bank_statement', 'other'];
        return view('vendor.documents.index', compact('documents', 'documentTypes'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:id_proof,address_proof,tax_certificate,business_license,bank_statement,other',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'notes' => 'nullable|string|max:500',
        ]);

        $path = $request->file('file')->store('vendor-documents/' . auth()->id(), 'public');

        VendorDocument::create([
            'vendor_id' => auth()->user()->vendor->id,
            'type' => $request->type,
            'file_path' => $path,
            'status' => false,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Document uploaded successfully');
    }

    public function delete($id)
    {
        $document = VendorDocument::where('vendor_id', auth()->user()->vendor->id)->findOrFail($id);
        $document->delete();
        return back()->with('success', 'Document deleted successfully');
    }
}
