<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(15);
        return view('admin.messages.index', compact('messages'));
    }

    public function show(ContactMessage $message)
    {
        // Auto-mark as read when opened (if still "new")
        if ($message->status === ContactMessage::STATUS_NEW) {
            $message->update([
                'status'  => ContactMessage::STATUS_READ,
                'is_read' => true,
            ]);
        }
        return view('admin.messages.show', compact('message'));
    }

    /**
     * Update the status of a message (new → read → completed, etc.)
     */
    public function updateStatus(Request $request, ContactMessage $message)
    {
        $request->validate([
            'status' => 'required|in:new,read,completed',
        ]);

        $message->update([
            'status'  => $request->status,
            'is_read' => $request->status !== ContactMessage::STATUS_NEW,
        ]);

        return back()->with('success', 'تم تحديث حالة الرسالة بنجاح.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')
            ->with('success', 'تم حذف الرسالة بنجاح.');
    }
}
