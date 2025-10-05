<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionHeading extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'section_key',
        'title',
        'description',
        'icon',
        'color',
        'sort_order',
        'is_published',
        'is_active',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_active' => 'boolean',
    ];

    const BASIC_INFO = 'basic_info';
    const PROFESSIONAL_SUMMARY = 'professional_summary';
    const CORE_SKILLS = 'core_skills';
    const PROFESSIONAL_EXPERIENCE = 'professional_experience';
    const EDUCATION_QUALIFICATIONS = 'education_qualifications';
    const ACHIEVEMENTS = 'achievements';
    const WORK_PHILOSOPHY = 'work_philosophy';
    const HOBBIES_INTERESTS = 'hobbies_interests';
    const FUTURE_GOALS = 'future_goals';
    const CONTACT_INFO = 'contact_info';
    const ADDRESSES = 'addresses';
    const PHOTO_GALLERY = 'photo_gallery';
    const SOCIAL_LINKS = 'social_links';

    public static function getDefaultSections(): array
    {
        return [
            [
                'section_key' => self::BASIC_INFO,
                'title' => 'Basic Information',
                'description' => 'Personal and professional basic details',
                'icon' => 'user',
                'color' => '#3B82F6',
                'sort_order' => 1,
            ],
            [
                'section_key' => self::PROFESSIONAL_SUMMARY,
                'title' => 'Professional Summary',
                'description' => 'Overview of professional career and expertise',
                'icon' => 'briefcase',
                'color' => '#10B981',
                'sort_order' => 2,
            ],
            [
                'section_key' => self::CORE_SKILLS,
                'title' => 'Core Skills & Expertise',
                'description' => 'Technical and professional competencies',
                'icon' => 'cog',
                'color' => '#8B5CF6',
                'sort_order' => 3,
            ],
            [
                'section_key' => self::PROFESSIONAL_EXPERIENCE,
                'title' => 'Professional Experience',
                'description' => 'Work history and career progression',
                'icon' => 'building',
                'color' => '#F59E0B',
                'sort_order' => 4,
            ],
            [
                'section_key' => self::EDUCATION_QUALIFICATIONS,
                'title' => 'Education & Qualifications',
                'description' => 'Academic background and certifications',
                'icon' => 'academic-cap',
                'color' => '#EF4444',
                'sort_order' => 5,
            ],
            [
                'section_key' => self::ACHIEVEMENTS,
                'title' => 'Achievements & Recognitions',
                'description' => 'Awards, honors and professional accomplishments',
                'icon' => 'trophy',
                'color' => '#EC4899',
                'sort_order' => 6,
            ],
            [
                'section_key' => self::WORK_PHILOSOPHY,
                'title' => 'Work Philosophy',
                'description' => 'Personal beliefs and work ethics',
                'icon' => 'light-bulb',
                'color' => '#06B6D4',
                'sort_order' => 7,
            ],
            [
                'section_key' => self::HOBBIES_INTERESTS,
                'title' => 'Hobbies & Interests',
                'description' => 'Personal interests and activities',
                'icon' => 'heart',
                'color' => '#84CC16',
                'sort_order' => 8,
            ],
            [
                'section_key' => self::FUTURE_GOALS,
                'title' => 'Future Goals & Aspirations',
                'description' => 'Career objectives and future plans',
                'icon' => 'target',
                'color' => '#F97316',
                'sort_order' => 9,
            ],
            [
                'section_key' => self::CONTACT_INFO,
                'title' => 'Contact Information',
                'description' => 'Ways to get in touch',
                'icon' => 'phone',
                'color' => '#6366F1',
                'sort_order' => 10,
            ],
            [
                'section_key' => self::ADDRESSES,
                'title' => 'Addresses',
                'description' => 'Office and contact addresses',
                'icon' => 'map-pin',
                'color' => '#14B8A6',
                'sort_order' => 11,
            ],
            [
                'section_key' => self::PHOTO_GALLERY,
                'title' => 'Photo Gallery',
                'description' => 'Professional photos and portfolio',
                'icon' => 'camera',
                'color' => '#8B5CF6',
                'sort_order' => 12,
            ],
            [
                'section_key' => self::SOCIAL_LINKS,
                'title' => 'Social Links',
                'description' => 'Connect with me on social media',
                'icon' => 'share',
                'color' => '#8B5CF6',
                'sort_order' => 13,
            ],
        ];
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByKey($query, $key)
    {
        return $query->where('section_key', $key);
    }

    public function hasContent(): bool
    {
        return match($this->section_key) {
            self::BASIC_INFO => !empty($this->profile->brief_introduction),
            self::PROFESSIONAL_SUMMARY => !empty($this->profile->professional_summary),
            self::CORE_SKILLS => $this->profile->skills()->exists(),
            self::PROFESSIONAL_EXPERIENCE => $this->profile->experiences()->exists(),
            self::EDUCATION_QUALIFICATIONS => $this->profile->education()->exists(),
            self::ACHIEVEMENTS => $this->profile->achievements()->exists(),
            self::WORK_PHILOSOPHY => !empty($this->profile->work_philosophy),
            self::HOBBIES_INTERESTS => !empty($this->profile->hobbies_interests),
            self::FUTURE_GOALS => !empty($this->profile->future_goals),
            self::CONTACT_INFO => !empty($this->profile->contact_info),
            self::ADDRESSES => $this->profile->addresses()->exists(),
            self::PHOTO_GALLERY => $this->profile->photos()->exists(),
            self::SOCIAL_LINKS => $this->profile->socialLinks()->active()->exists(),
            default => false,
        };
    }

    public function getContentCountAttribute(): int
    {
        return match($this->section_key) {
            self::CORE_SKILLS => $this->profile->skills()->count(),
            self::PROFESSIONAL_EXPERIENCE => $this->profile->experiences()->count(),
            self::EDUCATION_QUALIFICATIONS => $this->profile->education()->count(),
            self::ACHIEVEMENTS => $this->profile->achievements()->count(),
            self::ADDRESSES => $this->profile->addresses()->count(),
            self::PHOTO_GALLERY => $this->profile->photos()->count(),
            self::SOCIAL_LINKS => $this->profile->socialLinks()->active()->count(),
            default => $this->hasContent() ? 1 : 0,
        };
    }
}