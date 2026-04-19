<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    public const BUSINESS_TYPES = ['自社', '受託', 'SES'];

    public const PREFERENCE_GROUPS = [
        'first' => '第一希望群',
        'second' => '第二希望群',
        'third' => '第三希望群',
    ];

    public const SELECTION_STATUSES = [
        'エントリー予定',
        'エントリー済み',
        'Webテスト受験済み',
        '一次面接',
        '二次面接',
        '最終面接',
        '内定',
        '辞退',
        '不合格',
        '保留',
    ];

    protected $fillable = [
        'name',
        'description',
        'business_type',
        'preference_group',
        'url',
        'deadline',
        'selection_status',
        'motivation',
        'memo',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
        ];
    }

    public function interviewQuestions(): HasMany
    {
        return $this->hasMany(InterviewQuestion::class);
    }

    public function getPreferenceGroupLabelAttribute(): string
    {
        return self::PREFERENCE_GROUPS[$this->preference_group] ?? $this->preference_group;
    }

    public function getDeadlineStatusAttribute(): string
    {
        if (! $this->deadline) {
            return 'none';
        }

        if ($this->deadline->isPast() && ! $this->deadline->isToday()) {
            return 'expired';
        }

        if (now()->startOfDay()->diffInDays($this->deadline, false) <= 7) {
            return 'soon';
        }

        return 'normal';
    }
}
