<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    // Show contact form
    public function index()
    {
        return view('contact');
    }

    // Handle form submission
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $contact = Contact::create($validated);

        return redirect()->route('contact.index')
                         ->with('success', 'Thank you! Your message has been sent.');
    }

    // Show all contacts in admin panel
    public function indexAdmin()
    {
        $contacts = Contact::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.contacts.index', compact('contacts'));
    }

    // Show single contact details
    public function show(Contact $contact)
    {
        return view('admin.contacts.show', compact('contact'));
    }

    // Delete a contact
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Contact deleted successfully!');
    }
}
