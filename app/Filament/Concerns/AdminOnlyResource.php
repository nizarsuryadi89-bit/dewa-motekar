<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

trait AdminOnlyResource
{
    protected static function currentUserIsAdmin(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canAccess(): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canViewAny(): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canView(Model $record): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canCreate(): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canEdit(Model $record): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canDelete(Model $record): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canDeleteAny(): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canForceDelete(Model $record): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canForceDeleteAny(): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canRestore(Model $record): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canRestoreAny(): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canReplicate(Model $record): bool
    {
        return static::currentUserIsAdmin();
    }

    public static function canReorder(): bool
    {
        return static::currentUserIsAdmin();
    }
}
