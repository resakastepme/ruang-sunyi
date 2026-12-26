<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Satu kunjungan ke halaman depan (dicatat oleh middleware RecordVisitor).
 */
class Visitor extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'ip',
        'page',
        'location',
    ];
}
