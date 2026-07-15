<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;

class Base extends Model
{
    use HasFactory, Notifiable, HasApiTokens;

    public bool $isAddress = false;

    public $isBulk_import = false;
    public $isBulk_export = false;

    public $moduleLabel = null;

    public bool $isBulkDelete = false;
    public bool $isBulkUprow = false;
}
