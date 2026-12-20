<?php

namespace Tests\Unit;

use App\Models\Review;
use App\Models\User;
use App\Policies\ReviewPolicy;
use PHPUnit\Framework\TestCase;

class ReviewPolicyTest extends TestCase
{
    public function test_only_author_can_modify_a_review(): void
    {
        $user = new User;
        $user->id = 1;
        $review = new Review(['user_id' => 1]);
        $policy = new ReviewPolicy;
        $this->assertTrue($policy->update($user, $review));
        $user->id = 2;
        $this->assertFalse($policy->delete($user, $review));
    }
}
