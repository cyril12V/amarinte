<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    protected $fillable = [
        'biography',
        'question_1',
        'answer_1',
        'question_2',
        'answer_2',
        'question_3',
        'answer_3',
    ];

    /**
     * Get the singleton instance
     */
    public static function getContent()
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'biography' => '',
                'question_1' => '',
                'answer_1' => '',
                'question_2' => '',
                'answer_2' => '',
                'question_3' => '',
                'answer_3' => '',
            ]
        );
    }
}
