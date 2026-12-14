<?php

namespace Tests\Unit;

use App\Domain\CourseContent;
use App\Domain\QuizModule;
use App\Domain\QuizQuestion;
use App\Domain\VideoModule;
use PHPUnit\Framework\TestCase;

class CourseContentTest extends TestCase
{
    public function test_abstract_class_cannot_be_instantiated(): void
    {
        $this->assertTrue((new \ReflectionClass(CourseContent::class))->isAbstract());
        $this->expectException(\Error::class);
        new CourseContent('x', 1);
    }

    public function test_children_inherit_from_parent(): void
    {
        $this->assertInstanceOf(CourseContent::class, new VideoModule('V', 1, 'https://youtu.be/dQw4w9WgXcQ', 10));
        $this->assertInstanceOf(CourseContent::class, new QuizModule('Q', 2));
    }

    public function test_polymorphism_same_method_different_behaviour(): void
    {
        $video = new VideoModule('V', 1, 'https://youtu.be/dQw4w9WgXcQ', 90);
        $quiz = new QuizModule('Q', 2, 70, [
            new QuizQuestion('?', ['a' => '1', 'b' => '2', 'c' => '3', 'd' => '4'], 'a', 1, 1),
        ]);

        $this->assertSame('video', $video->type());
        $this->assertSame('quiz', $quiz->type());
        $this->assertSame(90, $video->estimatedMinutes());
        $this->assertSame(2, $quiz->estimatedMinutes());
        $this->assertTrue($video->isCompleted());          // video: cukup ditandai selesai
        $this->assertFalse($quiz->isCompleted(50));        // kuis: butuh nilai >= passing score
        $this->assertTrue($quiz->isCompleted(70));
        $this->assertStringContainsString('1 jam 30 menit', $video->summary()); // trait FormatsDuration
    }

    public function test_encapsulation_setter_validates(): void
    {
        $video = new VideoModule('V', 1, 'https://youtu.be/dQw4w9WgXcQ', 10);
        $this->expectException(\InvalidArgumentException::class);
        $video->setTitle('   ');
    }

    public function test_video_embed_url(): void
    {
        $video = new VideoModule('V', 1, 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 10);
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ', $video->embedUrl());
    }

    public function test_quiz_evaluate_counts_points(): void
    {
        $q1 = new QuizQuestion('1', ['a' => 'x', 'b' => 'y', 'c' => 'z', 'd' => 'w'], 'a', 2, 10);
        $q2 = new QuizQuestion('2', ['a' => 'x', 'b' => 'y', 'c' => 'z', 'd' => 'w'], 'b', 3, 11);
        $quiz = new QuizModule('Q', 1, 70, [$q1, $q2]);

        $this->assertSame(5, $quiz->totalPoints());
        $this->assertSame(2.0, $quiz->evaluate([10 => 'a', 11 => 'c']));
        $this->assertSame(5.0, $quiz->evaluate([10 => 'a', 11 => 'B']));
    }

    public function test_static_instance_counter(): void
    {
        $before = CourseContent::instanceCount();
        new QuizModule('Q', 1);
        $this->assertSame($before + 1, CourseContent::instanceCount());
    }
}
