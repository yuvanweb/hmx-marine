<?php

namespace Tests\Unit;

use App\Rules\ImoNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ImoNumberTest extends TestCase
{
    public static function numbers(): array
    {
        return [
            'valid 9074729' => ['9074729', true],
            'valid 9176187' => ['9176187', true],
            'bad check digit' => ['9074728', false],
            'too short' => ['907472', false],
            'letters' => ['90747A9', false],
        ];
    }

    #[DataProvider('numbers')]
    public function test_check_digit(string $imo, bool $valid): void
    {
        $this->assertSame($valid, ImoNumber::isValid($imo));
    }

    public function test_normalize_strips_prefix_and_spaces(): void
    {
        $this->assertSame('9074729', ImoNumber::normalize('IMO 907 4729'));
        $this->assertSame('9074729', ImoNumber::normalize(' imo9074729 '));
        $this->assertNull(ImoNumber::normalize('   '));
    }
}
