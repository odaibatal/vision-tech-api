<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:subscribers,email',
            'name' => 'nullable|string|max:255',
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني غير صالح',
            'email.unique' => 'هذا البريد الإلكتروني مشترك بالفعل',
        ]);

        try {
            $subscriber = Subscriber::create([
                'email' => $validated['email'],
                'name' => $validated['name'] ?? null,
                'is_active' => true,
                'subscribed_at' => now(),
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'message' => 'شكراً لاشتراكك! ستصلك أحدث الأخبار التقنية أسبوعياً.',
                'success' => true,
            ], 201);

        } catch (\Exception $e) {
            Log::error('Newsletter subscription error: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'حدث خطأ أثناء الاشتراك، يرجى المحاولة مرة أخرى',
                'success' => false,
            ], 500);
        }
    }

    public function unsubscribe($email)
    {
        $subscriber = Subscriber::where('email', $email)->first();

        if (!$subscriber) {
            return response()->json([
                'message' => 'البريد الإلكتروني غير موجود',
                'success' => false,
            ], 404);
        }

        $subscriber->update(['is_active' => false]);

        return response()->json([
            'message' => 'تم إلغاء الاشتراك بنجاح',
            'success' => true,
        ]);
    }

    public function index()
    {
        $subscribers = Subscriber::latest()->paginate(20);
        
        return response()->json($subscribers);
    }
}
