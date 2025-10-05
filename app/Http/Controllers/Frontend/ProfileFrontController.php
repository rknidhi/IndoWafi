<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Profile;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProfileFrontController extends Controller
{
    /**
     * Get complete profile data with all relationships
     */
    public function getCompleteProfile($identifier)
    {
        // Check if identifier is slug or ID
        if (is_numeric($identifier)) {
            $profile = Profile::find($identifier);
        } else {
            $profile = Profile::where('profile_slug', $identifier)->first();
        }

        if (!$profile) {
            return response()->json([
                'message' => 'Profile not found'
            ], 404);
        }

        // Check if profile is published
        if (!$profile->is_published && !$this->isOwner($profile)) {
            return response()->json([
                'message' => 'Profile is not published'
            ], 403);
        }

        // Use caching for public profiles
        $cacheKey = "complete_profile_{$profile->id}";
        $data = Cache::remember($cacheKey, 3600, function () use ($profile) {
            return $this->loadProfileData($profile);
        });
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get multiple profiles with basic data
     */
    public function getProfilesList(Request $request)
    {
        $query = Profile::with(['user', 'photos', 'publishedSections'])
            ->where('is_published', true);

        // Apply filters
        $query = $this->applyFilters($query, $request);

        // Apply sorting
        $query = $this->applySorting($query, $request);

        $profiles = $query->paginate($request->get('per_page', 12));

        return response()->json([
            'success' => true,
            'data' => $profiles->items(),
            'meta' => [
                'current_page' => $profiles->currentPage(),
                'last_page' => $profiles->lastPage(),
                'per_page' => $profiles->perPage(),
                'total' => $profiles->total(),
            ]
        ]);
    }

    /**
     * Get profile statistics and analytics
     */
    public function getProfileStats($profileId)
    {
        $profile = Profile::findOrFail($profileId);

        if (!$this->isOwner($profile)) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $stats = $this->calculateProfileStats($profile);

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Search across all profile data
     */
    public function searchProfiles(Request $request)
    {
        $searchTerm = $request->get('q');
        
        if (!$searchTerm) {
            return response()->json([
                'success' => false,
                'message' => 'Search term is required'
            ], 422);
        }

        $results = $this->performSearch($searchTerm);

        return response()->json([
            'success' => true,
            'data' => $results
        ]);
    }

    /**
     * Get dashboard data for authenticated user
     */
    public function getDashboardData(Request $request)
    {
        $user = $request->user();
        
        if (!$user->profile) {
            return response()->json([
                'success' => false,
                'message' => 'No profile found for user'
            ], 404);
        }

        $dashboardData = $this->loadDashboardData($user);

        return response()->json([
            'success' => true,
            'data' => $dashboardData
        ]);
    }

    /**
     * Load complete profile data with all relationships
     */
    protected function loadProfileData(Profile $profile)
    {
        return [
            'profile' => $profile->load([
                'user' => function($query) {
                    $query->select('id', 'name', 'email', 'created_at');
                }
            ]),
            
            'photos' => [
                'all' => $profile->photos()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get(),
                'by_type' => $profile->photos()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->get()
                    ->groupBy('type'),
                'primary' => $profile->photos()
                    ->where('is_primary', true)
                    ->where('is_active', true)
                    ->first(),
            ],
            
            'skills' => $profile->skills()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get()
                ->groupBy('skill_type'),
            
            'experiences' => $profile->experiences()
                ->orderBy('start_date', 'desc')
                ->orderBy('sort_order')
                ->get(),
            
            'education' => $profile->education()
                ->orderBy('graduation_year', 'desc')
                ->orderBy('sort_order')
                ->get(),
            
            'achievements' => $profile->achievements()
                ->orderBy('date_received', 'desc')
                ->orderBy('sort_order')
                ->get(),
            
            'addresses' => [
                'all' => $profile->addresses()
                    ->where('is_active', true)
                    ->orderBy('is_primary', 'desc')
                    ->orderBy('sort_order')
                    ->get(),
                'by_type' => $profile->addresses()
                    ->where('is_active', true)
                    ->orderBy('is_primary', 'desc')
                    ->orderBy('sort_order')
                    ->get()
                    ->groupBy('type'),
                'primary' => $profile->primaryAddress,
            ],
            
            'social_links' => $profile->socialLinks()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            
            'sections' => [
                'all' => $profile->sectionHeadings()
                    ->orderBy('sort_order')
                    ->get(),
                'published' => $profile->publishedSections()
                    ->get(),
                'with_content' => $profile->sectionHeadings()
                    ->orderBy('sort_order')
                    ->get()
                    ->map(function ($section) {
                        return [
                            ...$section->toArray(),
                            'has_content' => $section->hasContent(),
                            'content_count' => $section->content_count,
                        ];
                    }),
            ],
            
            'plan' => $profile->user->activePlan?->load('plan'),
            
            'statistics' => $this->calculatePublicStats($profile),
        ];
    }

    /**
     * Load dashboard data for authenticated user
     */
    protected function loadDashboardData(User $user)
    {
        $profile = $user->profile;

        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at,
            ],
            
            'profile' => $profile,
            
            'plan' => [
                'current' => $user->activePlan?->load('plan'),
                'history' => $user->userPlans()
                    ->with('plan')
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get(),
                'features' => \App\Helpers\PlanHelper::getUserPlanFeatures($user),
            ],
            
            'content_summary' => [
                'photos' => [
                    'total' => $profile->photos()->count(),
                    'by_type' => $profile->photos()
                        ->selectRaw('type, COUNT(*) as count')
                        ->groupBy('type')
                        ->get()
                        ->pluck('count', 'type'),
                ],
                'skills' => $profile->skills()->count(),
                'experiences' => $profile->experiences()->count(),
                'education' => $profile->education()->count(),
                'achievements' => $profile->achievements()->count(),
                'addresses' => $profile->addresses()->count(),
                'social_links' => $profile->socialLinks()->count(),
            ],
            
            'section_status' => $profile->sectionHeadings()
                ->orderBy('sort_order')
                ->get()
                ->map(function ($section) {
                    return [
                        'id' => $section->id,
                        'title' => $section->title,
                        'is_published' => $section->is_published,
                        'has_content' => $section->hasContent(),
                        'content_count' => $section->content_count,
                    ];
                }),
            
            'recent_activity' => $this->getRecentActivity($profile),
            
            'analytics' => $this->calculateDashboardStats($profile),
        ];
    }

    /**
     * Calculate public profile statistics
     */
    protected function calculatePublicStats(Profile $profile)
    {
        return [
            'total_photos' => $profile->photos()->where('is_active', true)->count(),
            'total_skills' => $profile->skills()->count(),
            'total_experiences' => $profile->experiences()->count(),
            'total_education' => $profile->education()->count(),
            'total_achievements' => $profile->achievements()->count(),
            'social_clicks' => $profile->socialLinks()->sum('click_count'),
            'published_sections' => $profile->publishedSections()->count(),
            'profile_views' => 0, // You can implement view tracking
        ];
    }

    /**
     * Calculate dashboard statistics
     */
    protected function calculateDashboardStats(Profile $profile)
    {
        return [
            'completion_percentage' => $this->calculateCompletionPercentage($profile),
            'published_items' => [
                'sections' => $profile->sectionHeadings()->where('is_published', true)->count(),
                'photos' => $profile->photos()->where('is_active', true)->count(),
            ],
            'social_engagement' => [
                'total_clicks' => $profile->socialLinks()->sum('click_count'),
                'most_clicked' => $profile->socialLinks()
                    ->orderBy('click_count', 'desc')
                    ->limit(3)
                    ->get(),
            ],
            'content_distribution' => $this->getContentDistribution($profile),
        ];
    }

    /**
     * Calculate profile completion percentage
     */
    protected function calculateCompletionPercentage(Profile $profile)
    {
        $totalFields = 0;
        $completedFields = 0;

        // Basic info
        $basicFields = ['current_designation', 'organization', 'brief_introduction', 'professional_summary'];
        $totalFields += count($basicFields);
        $completedFields += collect($basicFields)->filter(fn($field) => !empty($profile->$field))->count();

        // Optional sections
        $optionalFields = ['work_philosophy', 'hobbies_interests', 'future_goals'];
        $totalFields += count($optionalFields);
        $completedFields += collect($optionalFields)->filter(fn($field) => !empty($profile->$field))->count();

        // Contact info
        if (!empty($profile->contact_info)) {
            $completedFields += 1;
        }
        $totalFields += 1;

        // Count items in each section
        $sections = [
            'photos' => $profile->photos()->count(),
            'skills' => $profile->skills()->count(),
            'experiences' => $profile->experiences()->count(),
            'education' => $profile->education()->count(),
            'achievements' => $profile->achievements()->count(),
            'addresses' => $profile->addresses()->count(),
            'social_links' => $profile->socialLinks()->count(),
        ];

        foreach ($sections as $count) {
            $totalFields += 1;
            if ($count > 0) {
                $completedFields += 1;
            }
        }

        return $totalFields > 0 ? round(($completedFields / $totalFields) * 100, 2) : 0;
    }

    /**
     * Get content distribution across sections
     */
    protected function getContentDistribution(Profile $profile)
    {
        return [
            'skills_by_type' => $profile->skills()
                ->selectRaw('skill_type, COUNT(*) as count')
                ->groupBy('skill_type')
                ->get()
                ->pluck('count', 'skill_type'),
            
            'photos_by_type' => $profile->photos()
                ->selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->get()
                ->pluck('count', 'type'),
            
            'achievements_by_type' => $profile->achievements()
                ->selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->get()
                ->pluck('count', 'type'),
        ];
    }

    /**
     * Get recent activity
     */
    protected function getRecentActivity(Profile $profile)
    {
        $activities = collect();

        // Get recent photos
        $recentPhotos = $profile->photos()
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($photo) {
                return [
                    'type' => 'photo',
                    'action' => 'uploaded',
                    'item' => $photo->file_name,
                    'date' => $photo->created_at,
                ];
            });

        // Get recent updates
        $recentUpdates = $profile->sectionHeadings()
            ->where('updated_at', '>', now()->subDays(7))
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($section) {
                return [
                    'type' => 'section',
                    'action' => 'updated',
                    'item' => $section->title,
                    'date' => $section->updated_at,
                ];
            });

        return $activities->merge($recentPhotos)->merge($recentUpdates)
            ->sortByDesc('date')
            ->values()
            ->take(10);
    }

    /**
     * Apply filters to query
     */
    protected function applyFilters($query, Request $request)
    {
        // Filter by organization
        if ($request->has('organization')) {
            $query->where('organization', 'like', '%' . $request->organization . '%');
        }

        // Filter by designation
        if ($request->has('designation')) {
            $query->where('current_designation', 'like', '%' . $request->designation . '%');
        }

        // Filter by skills (if you have a skills search)
        if ($request->has('skills')) {
            $skills = explode(',', $request->skills);
            $query->whereHas('skills', function ($q) use ($skills) {
                $q->whereIn('skill_name', $skills);
            });
        }

        return $query;
    }

    /**
     * Apply sorting to query
     */
    protected function applySorting($query, Request $request)
    {
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSorts = ['created_at', 'updated_at', 'current_designation', 'organization'];
        
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        return $query;
    }

    /**
     * Perform search across profile data
     */
    protected function performSearch($searchTerm)
    {
        return Profile::where('is_published', true)
            ->where(function ($query) use ($searchTerm) {
                $query->where('current_designation', 'like', "%{$searchTerm}%")
                    ->orWhere('organization', 'like', "%{$searchTerm}%")
                    ->orWhere('brief_introduction', 'like', "%{$searchTerm}%")
                    ->orWhere('professional_summary', 'like', "%{$searchTerm}%")
                    ->orWhereHas('skills', function ($q) use ($searchTerm) {
                        $q->where('skill_name', 'like', "%{$searchTerm}%");
                    })
                    ->orWhereHas('experiences', function ($q) use ($searchTerm) {
                        $q->where('job_title', 'like', "%{$searchTerm}%")
                          ->orWhere('company', 'like', "%{$searchTerm}%");
                    })
                    ->orWhereHas('education', function ($q) use ($searchTerm) {
                        $q->where('degree', 'like', "%{$searchTerm}%")
                          ->orWhere('institution', 'like', "%{$searchTerm}%");
                    });
            })
            ->with(['user', 'photos'])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
    }

    /**
     * Check if current user is profile owner
     */
    protected function isOwner(Profile $profile)
    {
        return auth()->check() && auth()->id() === $profile->user_id;
    }

    /**
     * Extendable method for custom data loading
     * Override this in child controllers to add custom data
     */
    protected function extendProfileData(Profile $profile, array $data)
    {
        // This method can be overridden to add custom data
        return $data;
    }

    /**
     * Extendable method for custom dashboard data
     * Override this in child controllers to add custom data
     */
    protected function extendDashboardData(User $user, array $data)
    {
        // This method can be overridden to add custom data
        return $data;
    }
}