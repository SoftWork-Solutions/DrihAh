<?php

namespace App\Models;

use App\Services\PostmarkMailService;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Auth\Notifications\VerifyEmail as VerifyEmailNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Models\Role as SpatieRole;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    private const DEFAULT_ROLE = 'atendente_low_trust';

    use HasRoles {
        assignRole as protected assignRoleFromSpatie;
        syncRoles as protected syncRolesFromSpatie;
    }

    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    private const ROLE_LEVELS = [
        'super-admin' => 100,
        'admin' => 90,
        'financeiro-atendente' => 50,
        'financeiro' => 45,
        'atendente' => 40,
        'atendente_low_trust' => 30,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (self $user): void {
            if ($user->roles()->exists()) {
                return;
            }

            SpatieRole::firstOrCreate([
                'name' => self::DEFAULT_ROLE,
                'guard_name' => 'web',
            ]);

            $user->assignRole(self::DEFAULT_ROLE);
        });
    }

    /**
     * Evita que um usuario atribua papeis de nivel igual ou superior ao seu.
     * Exemplo: admin nao pode atribuir admin/super-admin.
     */
    public function assignRole(...$roles)
    {
        $this->ensureRolesCanBeAssignedByCurrentUser($roles);

        return $this->assignRoleFromSpatie(...$roles);
    }

    /**
     * Evita sincronizacao de papeis com nivel igual ou superior ao usuario logado.
     */
    public function syncRoles(...$roles)
    {
        $this->ensureRolesCanBeAssignedByCurrentUser($roles);

        return $this->syncRolesFromSpatie(...$roles);
    }

    public function sendEmailVerificationNotification(): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $this->getKey(),
                'hash' => sha1($this->getEmailForVerification()),
            ]
        );

        try {
            app(PostmarkMailService::class)->sendVerificationEmail(
                (string) $this->getEmailForVerification(),
                (string) $this->name,
                $verificationUrl
            );

            return;
        } catch (\Throwable) {
            $this->notify(new VerifyEmailNotification());
        }
    }

    public function sendPasswordResetNotification($token): void
    {
        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ], false));

        try {
            app(PostmarkMailService::class)->sendPasswordResetEmail(
                (string) $this->getEmailForPasswordReset(),
                (string) $this->name,
                $resetUrl
            );

            return;
        } catch (\Throwable) {
            $this->notify(new ResetPasswordNotification($token));
        }
    }

    private function ensureRolesCanBeAssignedByCurrentUser(array $roles): void
    {
        if (! Auth::check()) {
            return;
        }

        /** @var self $actor */
        $actor = Auth::user();

        if ($actor->hasRole('super-admin')) {
            return;
        }

        $actorLevel = $actor->highestRoleLevel();

        foreach ($this->normalizeRoleNames($roles) as $roleName) {
            $targetLevel = self::ROLE_LEVELS[$roleName] ?? 0;

            if ($targetLevel >= $actorLevel) {
                throw new AuthorizationException('Voce nao pode atribuir papeis de nivel igual ou superior ao seu.');
            }
        }
    }

    private function highestRoleLevel(): int
    {
        return $this->getRoleNames()
            ->map(fn(string $roleName) => self::ROLE_LEVELS[$roleName] ?? 0)
            ->max() ?? 0;
    }

    public static function defaultRoleName(): string
    {
        return self::DEFAULT_ROLE;
    }

    /**
     * @param array<int, mixed> $roles
     * @return array<int, string>
     */
    private function normalizeRoleNames(array $roles): array
    {
        return collect(Arr::flatten($roles))
            ->map(function ($role): ?string {
                if ($role instanceof SpatieRole) {
                    return $role->name;
                }

                if (is_string($role) && $role !== '') {
                    return $role;
                }

                return null;
            })
            ->filter()
            ->values()
            ->all();
    }
}
