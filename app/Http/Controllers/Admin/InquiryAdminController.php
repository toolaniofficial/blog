<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\InquiryReplyMail;

class InquiryAdminController extends Controller
{
    /**
     * List inquiries (paginated).
     */
    public function index()
    {
        $inquiries = Inquiry::latest()->paginate(10);
        return view('admin.inquiries.index', compact('inquiries'));
    }

    /**
     * Show a single inquiry (optional — add route if you want to use it).
     */
    public function show(Inquiry $inquiry)
    {
        return view('admin.inquiries.show', compact('inquiry'));
    }

    /**
     * Delete an inquiry.
     */
    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')
                         ->with('success', 'Inquiry deleted.');
    }

    // Show reply form
    public function replyForm(Inquiry $inquiry)
    {
        return view('admin.inquiries.reply', compact('inquiry'));
    }

    // Send the reply
    public function sendReply(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            Mail::to($inquiry->email)->send(new InquiryReplyMail($inquiry, $request->subject, $request->message));

            return redirect()
                ->route('admin.inquiries.show', $inquiry)
                ->with('success', 'Reply sent successfully!');
        } catch (\Exception $e) {
            Log::error('Email sending failed: '.$e->getMessage());

            return redirect()
                ->route('admin.inquiries.show', $inquiry)
                ->with('error', 'Failed to send the reply. Please try again.');
        }
    }
}
