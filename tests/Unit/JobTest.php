<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class JobTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_belongs_to_an_employer()
    {
        $employer = \App\Models\Employer::factory()->create();
        $job = \App\Models\Job::factory()->create(['employer_id' => $employer->id]);
        
        $this->assertTrue($job->employer->is($employer));
    }

    public function test_it_can_have_tags()
    {
        $job = \App\Models\Job::factory()->create();

        $job->tag('Frontend');

        $this->assertCount(1, $job->tags);
    }
}