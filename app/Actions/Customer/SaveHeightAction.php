<?php

/**
 * Class SaveHeight
 * Author: Kashif Bhatti
 * 22/09/2025
 */

namespace App\Actions\Customer;

use App\Models\ProfileQuestion;
use App\Models\User;

class SaveHeightAction
{
    public function handle(int $height, User $user): bool
    {
        $question = ProfileQuestion::whereSlug('height')->first();
        $question->profileAnswers()->updateOrCreate(
            ['user_id' => $user->id],
            ['answer' => $height],
        );

        (new ProfileCheckAction($user));

        return true;
    }
}
