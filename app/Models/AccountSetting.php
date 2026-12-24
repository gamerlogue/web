<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * An app setting shared by the devices of a user. The value is JSON text the server never reads;
 * null marks a deleted setting. The revision is the user's, at the write that last touched the key.
 */
class AccountSetting extends Model
{
    protected $fillable = ['user_id', 'key', 'value', 'revision'];

    /**
     * @return array{revision: 'integer'}
     */
    protected function casts(): array
    {
        return ['revision' => 'integer'];
    }
}
