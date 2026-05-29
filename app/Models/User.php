<?php

namespace App\Models;

use App\Actions\Customer\FetchImagesAction;
use App\Enums\UserStatusEnum;
use App\Services\MemberPhotoService;
//use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Laratrust\Contracts\LaratrustUser;
use Laratrust\Traits\HasRolesAndPermissions;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser, LaratrustUser, HasName
{
    use HasFactory;
    use Notifiable;
    use HasRolesAndPermissions;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_logged_in_at' => 'datetime',
            'password' => 'hashed',
            'dob' => 'date',
            'sex' => 'boolean',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
            'newsletter_email' => 'boolean',
            'newsletter_sms' => 'boolean',
            'newsletter_push' => 'boolean',
            'status' => UserStatusEnum::class,
            'message_created_at' => 'datetime',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    // Gate access to the panel
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasRole(['super-admin', 'owner', 'admin']);
    }

    public function getFilamentName(): string
    {
        $full = trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
        return $full !== '' ? $full : ($this->email ?? 'User ' . $this->getKey());
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(Image::class);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(Image::class)
            ->whereIsApproved(true)
            ->ofMany('sort_order', 'min');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function profileAnswers(): HasMany
    {
        return $this->hasMany(ProfileAnswer::class);
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_user_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'recipient_user_id');
    }

    public function notifications(): MorphMany
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * Get the members that this user has viewed.
     */
    public function views(): BelongsToMany
    {
        return $this->belongsToMany(__CLASS__, 'views', 'user_id', 'member_id')
            ->withTimestamps()
            ->withPivot(['read_at', 'email_sent_at']);
    }

    /**
     * Get the members who have viewed this user.
     */
    public function viewedMe(): BelongsToMany
    {
        return $this->belongsToMany(__CLASS__, 'views', 'member_id', 'user_id')
            ->withTimestamps()
            ->withPivot(['read_at', 'email_sent_at']);
    }

    /**
     * Get the members that this user has liked.
     */
    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(__CLASS__, 'likes', 'user_id', 'member_id')
            ->withTimestamps()
            ->withPivot(['read_at', 'email_sent_at']);
    }

    /**
     * Get the members who have liked this user.
     */
    public function likesMe(): BelongsToMany
    {
        return $this->belongsToMany(__CLASS__, 'likes', 'member_id', 'user_id')
            ->withTimestamps()
            ->withPivot(['read_at', 'email_sent_at']);
    }

    /**
     * Get the members that this user has blocked.
     */
    public function blocks(): BelongsToMany
    {
        return $this->belongsToMany(__CLASS__, 'blocks', 'user_id', 'member_id')
            ->withTimestamps();
    }

    /**
     * Get the members who have blocked this user.
     */
    public function blockedMe(): BelongsToMany
    {
        return $this->belongsToMany(__CLASS__, 'blocks', 'member_id', 'user_id')
            ->withTimestamps();
    }

    /**
     * Get the members that this user has declined.
     */
    public function declines(): BelongsToMany
    {
        return $this->belongsToMany(__CLASS__, 'declines', 'user_id', 'member_id')
            ->withTimestamps();
    }

    /**
     * Get the members who have declined this user.
     */
    public function declinedMe(): BelongsToMany
    {
        return $this->belongsToMany(__CLASS__, 'declines', 'member_id', 'user_id')
            ->withTimestamps();
    }

    /**
     * Check if this user has liked a specific member.
     */
    public function hasLiked(User $member): bool
    {
        return $this->likes()->where('member_id', $member->id)->exists();
    }

    /**
     * Check if this user has been liked by a specific member.
     */
    public function isLikedBy(User $member): bool
    {
        return $this->likesMe()->where('user_id', $member->id)->exists();
    }

    /**
     * Check if this user has blocked a specific member.
     */
    public function hasBlocked(User $member): bool
    {
        return $this->blocks()->where('member_id', $member->id)->exists();
    }

    /**
     * Check if this user has been blocked by a specific member.
     */
    public function isBlockedBy(User $member): bool
    {
        return $this->blockedMe()->where('user_id', $member->id)->exists();
    }

    /**
     * Check if this user has declined a specific member.
     */
    public function hasDeclined(User $member): bool
    {
        return $this->declines()->where('member_id', $member->id)->exists();
    }

    /**
     * Check if this user has been declined by a specific member.
     */
    public function isDeclinedBy(User $member): bool
    {
        return $this->declinedMe()->where('user_id', $member->id)->exists();
    }

    public function getIsDummyAttribute(): bool
    {
        return (bool)($this->profile?->is_dummy ?? false);
    }

    public function getIsVerifiedAttribute(): bool
    {
        return (bool)($this->profile?->is_verified ?? false);
    }

    public function getIsSubscribedAttribute(): bool
    {
        return (bool)($this->profile?->is_subscribed ?? false);
    }

    public function getIsActiveAttribute(): bool
    {
        return (bool)($this->profile?->is_active ?? false);
    }

    public function scopeNear(Builder $query, float $lat, float $lon, float $miles = 30, bool $isMiles = true): Builder
    {
        $dLat = $miles / 69;
        $dLon = $miles / (69 * max(cos(deg2rad($lat)), 1e-6));

        if (!$isMiles) {
            $miles *= 0.621371;
        }

        $haversine = '(3959 * 2 * ASIN(SQRT(
        POWER(SIN(RADIANS(profiles.latitude  - ?) / 2), 2) +
        COS(RADIANS(?)) * COS(RADIANS(profiles.latitude)) *
        POWER(SIN(RADIANS(profiles.longitude - ?) / 2), 2)
        )))';

        return $query
            ->join('profiles', 'profiles.user_id', '=', 'users.id')
            ->select('users.*')
            ->whereNotNull('profiles.latitude')
            ->whereNotNull('profiles.longitude')
            ->whereBetween('profiles.latitude', [$lat - $dLat, $lat + $dLat])
            ->whereBetween('profiles.longitude', [$lon - $dLon, $lon + $dLon])
            ->selectRaw("$haversine AS distance", [$lat, $lat, $lon])
            ->having('distance', '<=', $miles)
            ->orderBy('distance')
            ->orderBy('profiles.profile_score', 'desc');
    }

    public function getIsProfileButtonAvailable(MemberPhotoService $memberPhotoService): bool
    {
        $question = ProfileQuestion::whereSlug('my-description')
            ->with('profileAnswers', function ($query) {
                $query->where('user_id', $this->id);
            })
            ->select('id', 'name')->first();

        $hasDescription = $question->profileAnswers->first()?->answer !== null;

        $images = $memberPhotoService->fetchImages(new FetchImagesAction($this->id));
        $uploadedImagesCount = $images[1] ?? 0;
        return $hasDescription && $uploadedImagesCount > 0;
    }

    public function scopeReciprocalLikes($query, $userId = null): Builder
    {
        $userId = $userId ?? auth()->id();

        return $query->join('likes as l1', function ($join) use ($userId) {
            // User has liked them (user_id = current user, member_id = them)
            $join->on('l1.member_id', '=', 'users.id')
                ->where('l1.user_id', '=', $userId);
        })
            // They have liked user back (user_id = them, member_id = current user)
            ->join('likes as l2', function ($join) use ($userId) {
                $join->on('l2.user_id', '=', 'users.id')
                    ->where('l2.member_id', '=', $userId);
            })
            ->select('users.*', 'l2.created_at')
            ->orderBy('l2.created_at', 'desc')
            ->distinct();
    }

    public function scopeBlocked($query, $userId = null): Builder
    {
        $userId = $userId ?? auth()->id();

        return $query->whereNotIn('users.id', function ($q) use ($userId) {
            $q->select('member_id')
                ->from('blocks')
                ->where('user_id', $userId); // Exclude users I have blocked
        })
            ->whereNotIn('users.id', function ($q) use ($userId) {
                $q->select('user_id')
                    ->from('blocks')
                    ->where('member_id', $userId); // they initiated a block against me
            });
    }

    public function getTranslatedStatus(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        $key = $this->status->value;

        static $cache = [];
        $cacheKey = $locale.'|user|'.$key;

        if (array_key_exists($cacheKey, $cache)) {
            return $cache[$cacheKey];
        }

        $line = LanguageLineCustom::query()
            ->where('group', 'user')
            ->where('key', $key)
            ->first();

        // Prefer explicit translation API from Spatie’s translatable
        $translated = $line?->getTranslation('text', $locale, useFallbackLocale: true);

        // Fallbacks if missing: enum label (human readable) or the raw key
        if (!$translated) {
            // Human-readable label provided by your enum
            $translated = $this->status->getLabel() ?? $key;
        }

        // Save to cache and return
        return $cache[$cacheKey] = $translated;
    }

    public function getTranslatedStatuses(?string $locale = null): array
    {
        $locale = $locale ?? app()->getLocale();

        $statuses = [];

        $lines = Cache::remember('user.statuses', now()->addWeek(), function () {
            return LanguageLineCustom::query()
                ->where('group', 'user')
                ->get();
        });

        foreach ($lines as $line) {
            $translated = $line?->getTranslation('text', $locale);
            $statuses[$line->key] = $translated;
        }

        return $statuses;
    }

    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            $images = $user->images;
            foreach ($images as $image) {
                $media = $image->getFirstMedia('profile_images');
                if ($media !== null) {
                    $media->delete(); //delete from s3 or local
                }
                MemberPhotoService::deleteConversions($image->id);
            }
        });
    }

    /**
     * When a Role is assigned to a User, the permissions attached
     * to the Role have to be synced. This method will fetch
     * the Users' roles and sync the permissions attached
     * to the User.
     */
    public function syncUserPermissions(): void
    {
        $roles = $this->roles()->with('permissions')->get();
        $permissionIds = $roles->flatMap->permissions->pluck('id')->toArray();

        $this->syncPermissions($permissionIds);
    }

    public static function boot() {
        parent::boot();

        static::roleAdded(function($user, $role, $team) {
            $user->syncUserPermissions();
        });
        static::roleSynced(function($user, $changes, $team) {
            $user->syncUserPermissions();
        });
    }
}
