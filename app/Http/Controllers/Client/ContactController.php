<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{

    public function index()
    {
        return view('client.contact');
    }

    public function submit(Request $request): \Illuminate\Http\RedirectResponse
    {
        if ($request->filled('confirm_fax')) {
            // Có thể return success giả vờ để Bot tưởng là gửi được rồi
            return redirect()->back()->with('success', 'Gửi thành công!');
        }
        // 1. Validate dữ liệu (Bắt buộc nhập)
        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email',
            'title'   => 'required',
            'content' => 'required',
        ], [
            'name.required'    => 'Vui lòng nhập họ tên.',
            'email.required'   => 'Vui lòng nhập email.',
            'email.email'      => 'Email không đúng định dạng.',
            'title.required'   => 'Vui lòng nhập tiêu đề.',
            'content.required' => 'Vui lòng nhập nội dung.',
        ]);

        // 2. Lưu vào Database
        Contact::create($request->all());

        // 4. Thông báo thành công và quay lại
        return redirect()->back()->with('success', 'Cảm ơn bạn! Chúng tôi đã nhận được tin nhắn và sẽ phản hồi sớm.');
    }

}
