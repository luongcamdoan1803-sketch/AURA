<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $table = 'contact_messages';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'contacted_at',
    ];

    protected $casts = [
        'contacted_at' => 'datetime',
    ];

    public const SUBJECTS = [
        'tu-van'   => 'Tư vấn chọn hoa',
        'dat-hoa'  => 'Đặt hoa theo yêu cầu',
        'don-hang' => 'Hỏi về đơn hàng',
        'khac'     => 'Nội dung khác',
    ];

    public function getSubjectLabelAttribute(): string
    {
        return self::SUBJECTS[$this->subject] ?? 'Chưa chọn';
    }
}