<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Http\Requests\WebsiteContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    /**
     * Store a new contact message
     */
    public function store(WebsiteContactRequest $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        try {
            ContactMessage::create([
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'message' => $request->message,
                'status' => 'new',
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً'
                ]);
            }

            return redirect()->back()->with('success', 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'عذراً، حدث خطأ أثناء إرسال الرسالة. يرجى المحاولة مرة أخرى'
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'عذراً، حدث خطأ أثناء إرسال الرسالة. يرجى المحاولة مرة أخرى')
                ->withInput();
        }
    }
}
