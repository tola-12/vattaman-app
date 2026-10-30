<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'display_name', 'description'];

    // ទំនាក់ទំនង៖ Role មួយមាន Permissions ច្រើន
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

    // ទំនាក់ទំនង៖ Role មួយត្រូវបានប្រើដោយ Users ច្រើន
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
