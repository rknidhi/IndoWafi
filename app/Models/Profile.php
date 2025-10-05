<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'current_designation', 'organization', 'brief_introduction',
        'professional_summary', 'work_philosophy', 'hobbies_interests', 'future_goals',
        'contact_info', 'is_published', 'profile_slug'
    ];

    protected $casts = [
        'contact_info' => 'array',
        'is_published' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photos()
    {
        return $this->hasMany(ProfilePhoto::class);
    }

    public function skills()
    {
        return $this->hasMany(CoreSkill::class);
    }

    public function experiences()
    {
        return $this->hasMany(ProfessionalExperience::class);
    }

    public function education()
    {
        return $this->hasMany(EducationQualification::class);
    }

    public function achievements()
    {
        return $this->hasMany(Achievement::class);
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function sectionHeadings()
    {
        return $this->hasMany(SectionHeading::class);
    }

    public function socialLinks()
    {
        return $this->hasMany(SocialLink::class);
    }

    public function signaturePhoto()
    {
        return $this->hasOne(ProfilePhoto::class)->where('type', 'signature');
    }

    public function shoulderPhoto()
    {
        return $this->hasOne(ProfilePhoto::class)->where('type', 'shoulder_photo');
    }

    public function individualPhotos()
    {
        return $this->hasMany(ProfilePhoto::class)->where('type', 'individual');
    }

    public function portfolioPhotos()
    {
        return $this->hasMany(ProfilePhoto::class)->where('type', 'portfolio');
    }

    public function primaryAddress()
    {
        return $this->hasOne(Address::class)->where('is_primary', true);
    }

    public function officeAddresses()
    {
        return $this->hasMany(Address::class)->where('type', 'office');
    }

    public function homeAddress()
    {
        return $this->hasOne(Address::class)->where('type', 'home');
    }

    public function activeSocialLinks()
    {
        return $this->socialLinks()->where('is_active', true)->orderBy('sort_order');
    }

    public function publishedSections()
    {
        return $this->sectionHeadings()
            ->where('is_published', true)
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function initializeDefaultSections()
    {
        $defaultSections = SectionHeading::getDefaultSections();
        
        foreach ($defaultSections as $section) {
            $this->sectionHeadings()->create($section);
        }
    }

    public function getSectionByKey($key)
    {
        return $this->sectionHeadings()->where('section_key', $key)->first();
    }

    public function hasPublishedContent(): bool
    {
        return $this->publishedSections()
            ->get()
            ->filter(fn($section) => $section->hasContent())
            ->isNotEmpty();
    }
}