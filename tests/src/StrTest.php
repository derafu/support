<?php

declare(strict_types=1);

/**
 * Derafu: Support - Essential PHP Utilities.
 *
 * Copyright (c) 2025 Esteban De La Fuente Rubio / Derafu <https://www.derafu.dev>
 * Licensed under the MIT License.
 * See LICENSE file for more details.
 */

namespace Derafu\TestsSupport;

use Derafu\Support\Encoding;
use Derafu\Support\Str;
use Derafu\Translation\Exception\Core\TranslatableRuntimeException;
use Derafu\Translation\Exception\Logic\TranslatableInvalidArgumentException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use stdClass;
use Stringable;
use ValueError;

#[CoversClass(Str::class)]
#[CoversClass(Encoding::class)]
class StrTest extends TestCase
{
    #[Test]
    #[DataProvider('provideWordWrapData')]
    public function shouldWrapWords(
        string $input,
        int $width,
        string $break,
        bool $cut,
        string $expected
    ): void {
        $result = Str::wordWrap($input, $width, $break, $cut);
        $this->assertSame($expected, $result);
    }

    /**
     * @return array<array-key, array<int, mixed>>
     */
    public static function provideWordWrapData(): array
    {
        return [
            'simple wrap' => [
                'The quick brown fox jumps over the lazy dog',
                20,
                "\n",
                false,
                "The quick brown fox\njumps over the lazy\ndog",
            ],
            'long string without spaces' => [
                'aaaaabbbbbcccccdddddeeeeefffffggggghhhhhiiiiijjjjj',
                10,
                "\n",
                true,
                "aaaaabbbbb\ncccccddddd\neeeeefffff\nggggghhhhh\niiiiijjjjj",
            ],
            'with long word' => [
                'The quick brown supercalifragilisticexpialidocious fox',
                20,
                "\n",
                true,
                "The quick brown\nsupercalifragilistic\nexpialidocious fox",
            ],
            'no cut long word' => [
                'The quick brown supercalifragilisticexpialidocious fox',
                20,
                "\n",
                false,
                "The quick brown\nsupercalifragilisticexpialidocious\nfox",
            ],
            'custom break' => [
                'The quick brown fox jumps over the lazy dog',
                20,
                "<br>",
                false,
                "The quick brown fox<br>jumps over the lazy<br>dog",
            ],
            'existing breaks' => [
                "Line one\nLine two that is longer\nLine three",
                20,
                "\n",
                false,
                "Line one\nLine two that is\nlonger\nLine three",
            ],
            'short text' => [
                'Short text',
                20,
                "\n",
                false,
                'Short text',
            ],
            'utf8 text' => [
                'El rápido zorro marrón salta sobre el perro perezoso',
                20,
                "\n",
                false,
                "El rápido zorro\nmarrón salta sobre\nel perro perezoso",
            ],
        ];
    }

    #[Test]
    #[DataProvider('provideStudlyCaseData')]
    public function shouldConvertToStudlyCase(string $input, string $expected): void
    {
        $result = Str::studly($input);
        $this->assertSame($expected, $result);
    }

    /**
     * @return array<array-key, array<int, mixed>>
     */
    public static function provideStudlyCaseData(): array
    {
        return [
            'simple string' => [
                'hello world',
                'HelloWorld',
            ],
            'snake case' => [
                'hello_world',
                'HelloWorld',
            ],
            'kebab case' => [
                'hello-world',
                'HelloWorld',
            ],
            'camel case' => [
                'helloWorld',
                'HelloWorld',
            ],
            'multiple words' => [
                'hello_beautiful_world',
                'HelloBeautifulWorld',
            ],
            'already studly' => [
                'HelloWorld',
                'HelloWorld',
            ],
            'single word' => [
                'hello',
                'Hello',
            ],
            'with numbers' => [
                'hello_world_123',
                'HelloWorld123',
            ],
            'mixed delimiters' => [
                'hello-world_someCase',
                'HelloWorldSomeCase',
            ],
        ];
    }

    #[Test]
    #[DataProvider('provideCamelCaseData')]
    public function shouldConvertToCamelCase(string $input, string $expected): void
    {
        $result = Str::camel($input);
        $this->assertSame($expected, $result);
    }

    /**
     * @return array<array-key, array<int, mixed>>
     */
    public static function provideCamelCaseData(): array
    {
        return [
            'simple string' => [
                'hello world',
                'helloWorld',
            ],
            'snake case' => [
                'hello_world',
                'helloWorld',
            ],
            'kebab case' => [
                'hello-world',
                'helloWorld',
            ],
            'mixed case' => [
                'HelloWorld',
                'helloWorld',
            ],
            'multiple words' => [
                'hello_beautiful_world',
                'helloBeautifulWorld',
            ],
            'already camel' => [
                'helloWorld',
                'helloWorld',
            ],
            'single word' => [
                'hello',
                'hello',
            ],
            'with numbers' => [
                'hello_world_123',
                'helloWorld123',
            ],
        ];
    }

    #[Test]
    #[DataProvider('provideSnakeCaseData')]
    public function shouldConvertToSnakeCase(
        string $input,
        string $expected,
        string $delimiter
    ): void {
        $result = Str::snake($input, $delimiter);
        $this->assertSame($expected, $result);
    }

    /**
     * @return array<array-key, array<int, mixed>>
     */
    public static function provideSnakeCaseData(): array
    {
        return [
            'simple string' => [
                'hello world',
                'hello_world',
                '_',
            ],
            'camel case' => [
                'helloWorld',
                'hello_world',
                '_',
            ],
            'studly case' => [
                'HelloWorld',
                'hello_world',
                '_',
            ],
            'kebab case' => [
                'hello-world',
                'hello_world',
                '_',
            ],
            'multiple words' => [
                'helloBeautifulWorld',
                'hello_beautiful_world',
                '_',
            ],
            'already snake' => [
                'hello_world',
                'hello_world',
                '_',
            ],
            'single word' => [
                'hello',
                'hello',
                '_',
            ],
            'with numbers' => [
                'helloWorld123',
                'hello_world123',
                '_',
            ],
            'custom delimiter' => [
                'helloWorld',
                'hello-world',
                '-',
            ],
        ];
    }

    #[Test]
    public function shouldGenerateValidUuid4(): void
    {
        $uuid = Str::uuid4();

        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/',
            $uuid
        );
    }

    /**
     * @param array<array-key, mixed> $data
     */
    #[Test]
    #[DataProvider('providePlaceholderData')]
    public function shouldFormat(
        string $template,
        array $data,
        string $expected
    ): void {
        $result = Str::format($template, $data, 'mustache|sql');
        $this->assertSame($expected, $result);
    }

    #[Test]
    public function shouldWriteTheValuesThatHaveTextAndLeaveTheOthers(): void
    {
        $text = new class () implements Stringable {
            public function __toString(): string
            {
                return 'S';
            }
        };

        $this->assertSame(
            '1|[]|S|{{ none }}|{{ nothing }}|{{ list }}|2',
            Str::format(
                '{{ yes }}|[{{ no }}]|{{ text }}|{{ none }}|{{ nothing }}|{{ list }}|{{ nested.key }}',
                [
                    'yes' => true,
                    'no' => false,
                    'text' => $text,
                    'none' => null,
                    'list' => [],
                    'nested' => ['key' => 2],
                    'unused' => new stdClass(),
                ]
            )
        );
    }

    #[Test]
    public function shouldRejectAPlaceholderWhoseValueHasNoText(): void
    {
        $this->expectException(TranslatableInvalidArgumentException::class);
        $this->expectExceptionMessage('The value of "object" can not be written as text, stdClass given.');

        Str::format('{{ object }}', ['object' => new stdClass()]);
    }

    /**
     * @return array<array-key, array<int, mixed>>
     */
    public static function providePlaceholderData(): array
    {
        return [
            'simple replacement' => [
                'Hello :name!',
                ['name' => 'John'],
                'Hello John!',
            ],
            'multiple replacements' => [
                'Hello :name, you are :age years old',
                ['name' => 'John', 'age' => 25],
                'Hello John, you are 25 years old',
            ],
            'nested replacements' => [
                'Hello {{user.name}}!',
                ['user' => ['name' => 'John']],
                'Hello John!',
            ],
            'no replacements needed' => [
                'Hello World!',
                [],
                'Hello World!',
            ],
            'replacement with numbers' => [
                'Count: :count',
                ['count' => 42],
                'Count: 42',
            ],
        ];
    }

    #[Test]
    #[DataProvider('provideSlugData')]
    public function shouldSlugStrings(
        string $input,
        string $expected
    ): void {
        $result = Str::slug($input);
        $this->assertSame($expected, $result);
    }

    /**
     * @return array<array-key, array<int, mixed>>
     */
    public static function provideSlugData(): array
    {
        return [
            'simple text' => [
                'Hello World',
                'hello-world',
            ],
            'accented characters' => [
                'áéíóúñ',
                'aeioun',
            ],
            'special characters' => [
                'Hello & World!',
                'hello-and-world',
            ],
            'multiple spaces' => [
                'Hello    World',
                'hello-world',
            ],
            'multiple hyphens' => [
                'hello---world',
                'hello-world',
            ],
        ];
    }

    /**
     * @param array<array-key, mixed> $expected
     */
    #[Test]
    #[DataProvider('provideExtractData')]
    public function shouldExtractSubstrings(
        string $text,
        string $start,
        string $end,
        int $offset,
        ?array $expected
    ): void {
        $result = Str::extract($text, $start, $end, $offset);
        $this->assertSame($expected, $result);
    }

    /**
     * @return array<array-key, array<int, mixed>>
     */
    public static function provideExtractData(): array
    {
        return [
            'simple extraction' => [
                'Hello [world] there',
                '[',
                ']',
                0,
                [
                    'string' => 'world',
                    'start' => 7,
                    'end' => 11,
                    'length' => 5,
                ],
            ],
            'not found' => [
                'Hello world',
                '[',
                ']',
                0,
                null,
            ],
            'with offset' => [
                'one [two] three [four]',
                '[',
                ']',
                10,
                [
                    'string' => 'four',
                    'start' => 17,
                    'end' => 20,
                    'length' => 4,
                ],
            ],
        ];
    }

    #[Test]
    #[DataProvider('provideEncodingData')]
    public function shouldHandleUtf8Encoding(
        string $latinString,     // String en ISO-8859-1.
        string $utf8String       // El mismo string en UTF-8.
    ): void {
        // Probar utf8encode (ISO-8859-1 -> UTF-8).
        $encoded = Str::utf8encode($latinString);
        $this->assertSame($utf8String, $encoded);
        $this->assertTrue(mb_check_encoding($encoded, 'UTF-8'));

        // Probar utf8decode (UTF-8 -> ISO-8859-1).
        $decoded = Str::utf8decode($utf8String);
        $this->assertSame($latinString, $decoded);
        $this->assertTrue(mb_check_encoding($decoded, 'ISO-8859-1'));
    }

    /**
     * @return array<array-key, array<int, mixed>>
     */
    public static function provideEncodingData(): array
    {
        return [
            'simple ascii' => ['Hello', 'Hello'],   // ASCII puro no cambia.
            'empty string' => ['', ''],             // String vacío no cambia.
            'spanish chars' => [
                "El ni\xf1o cumpli\xf3 15 a\xf1os", // ISO-8859-1
                "El niño cumplió 15 años",           // UTF-8
            ],
            'accented chars' => [
                "cr\xe8me br\xfbl\xe9e",            // ISO-8859-1
                "crème brûlée",                      // UTF-8
            ],
            'special chars' => [
                "\xa1Hola Se\xf1or!",               // ISO-8859-1
                "¡Hola Señor!",                      // UTF-8
            ],
            'mixed content' => [
                "Caf\xe9 $5.00 \xa1Oferta!",        // ISO-8859-1
                "Café $5.00 ¡Oferta!",               // UTF-8
            ],
        ];
    }

    #[Test]
    public function shouldNotConvertAgainATextThatIsAlreadyUtf8(): void
    {
        $this->assertSame('El niño cumplió 15 años', Str::utf8encode('El niño cumplió 15 años'));
    }

    public function testStrUtf2IsoInvalidEncoding(): void
    {
        // Secuencia UTF-8 inválida.
        $invalidUtf8String = "\x80\x81\x82";

        $result = Str::utf8decode($invalidUtf8String);

        // El resultado debe ser el string origial pues no puede ser convertido.
        $this->assertSame($invalidUtf8String, $result);
    }

    public function testStrIso2UtfInvalidEncoding(): void
    {
        // Secuencia ISO-8859-1 inválida.
        $invalidIsoString = "\xFF\xFE\xFD";

        // A pesar de ser un string con secuencia inválida, la función
        // mb_convert_encoding() (usada en Str::utf8decode()) hará un "mejor"
        // esfuerzo y entregará el siguiente string.
        $expectedString = 'ÿþý';

        $result = Str::utf8encode($invalidIsoString);

        $this->assertSame($expectedString, $result);
    }

    #[Test]
    #[DataProvider('provideRandomData')]
    public function shouldGenerateRandomStrings(
        int $length,
        bool $useUppercase,
        bool $useNumbers,
        bool $useSpecial,
        string $pattern
    ): void {
        $result = Str::random($length, $useUppercase, $useNumbers, $useSpecial);

        $this->assertSame($length, strlen($result));
        $this->assertMatchesRegularExpression($pattern, $result);
    }

    /**
     * @return array<array-key, array<int, mixed>>
     */
    public static function provideRandomData(): array
    {
        return [
            'lowercase only' => [
                10,
                false,
                false,
                false,
                '/^[a-z]{10}$/',
            ],
            'with uppercase' => [
                8,
                true,
                false,
                false,
                '/^[a-zA-Z]{8}$/',
            ],
            'with numbers' => [
                12,
                true,
                true,
                false,
                '/^[a-zA-Z0-9]{12}$/',
            ],
            'with special chars' => [
                15,
                true,
                true,
                true,
                '/^[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{}|;:,.<>?]{15}$/',
            ],
        ];
    }

    // -------------------------------------------------------------------------
    // pad(), extract() and splitParameters()
    // -------------------------------------------------------------------------

    /**
     * @return array<string, array{string, int, string, int, string}>
     */
    public static function providePadData(): array
    {
        return [
            'right by default' => ['ab', 5, '-', STR_PAD_RIGHT, 'ab---'],
            'left' => ['ab', 5, '-', STR_PAD_LEFT, '---ab'],
            'both, even' => ['ab', 6, '-', STR_PAD_BOTH, '--ab--'],
            'both, odd gives the extra one to the right' => ['ab', 5, '-', STR_PAD_BOTH, '-ab--'],
            'multibyte counts characters' => ['ñu', 4, '*', STR_PAD_LEFT, '**ñu'],
            'already long enough' => ['abcd', 3, '-', STR_PAD_RIGHT, 'abcd'],
            'same length' => ['abc', 3, '-', STR_PAD_LEFT, 'abc'],
            'a pad of two characters to the right' => ['x', 5, 'ab', STR_PAD_RIGHT, 'xabab'],
            'a pad of two characters to the left' => ['x', 5, 'ab', STR_PAD_LEFT, 'ababx'],
            'a pad of two characters on both sides' => ['x', 6, 'ab', STR_PAD_BOTH, 'abxaba'],
            'a multibyte pad on both sides' => ['ñu', 6, '·', STR_PAD_BOTH, '··ñu··'],
        ];
    }

    #[Test]
    #[DataProvider('providePadData')]
    public function shouldPad(string $string, int $length, string $padStr, int $padType, string $expected): void
    {
        $this->assertSame($expected, Str::pad($string, $length, $padStr, $padType));
        $this->assertSame($expected, Str::pad($string, $length, $padStr, $padType, 'UTF-8'));
    }

    #[Test]
    public function shouldPadWithSpacesToTheRightByDefault(): void
    {
        $this->assertSame('ab   ', Str::pad('ab', 5));
    }

    /**
     * @return array<string, array{string, int, string|null, string}>
     */
    public static function provideInvalidPadData(): array
    {
        return [
            'an empty pad' => ['', STR_PAD_RIGHT, null, 'mb_str_pad(): Argument #3 ($pad_string) must not be empty'],
            'a pad type that does not exist' => ['-', 9, null, 'mb_str_pad(): Argument #4 ($pad_type) must be STR_PAD_LEFT, STR_PAD_RIGHT, or STR_PAD_BOTH'],
            'an encoding that does not exist' => ['-', STR_PAD_RIGHT, 'NOPE', 'mb_str_pad(): Argument #5 ($encoding) must be a valid encoding, "NOPE" given'],
        ];
    }

    #[Test]
    #[DataProvider('provideInvalidPadData')]
    public function shouldNotPadWithAnInvalidArgument(string $padStr, int $padType, ?string $encoding, string $error): void
    {
        try {
            Str::pad('x', 5, $padStr, $padType, $encoding);
            $this->fail('The text was padded.');
        } catch (TranslatableInvalidArgumentException $e) {
            $this->assertSame('The text can not be padded: ' . $error, $e->getMessage());
            $this->assertSame(0, $e->getCode());
            $this->assertInstanceOf(ValueError::class, $e->getPrevious());
        }
    }

    #[Test]
    public function shouldExtractTheTextBetweenTwoDelimiters(): void
    {
        $this->assertSame(
            ['string' => 'name', 'start' => 3, 'end' => 8, 'length' => 6],
            Str::extract('a [ name ] b [ other ]', '[', ']')
        );
        $this->assertSame(
            ['string' => 'other', 'start' => 14, 'end' => 20, 'length' => 7],
            Str::extract('a [ name ] b [ other ]', '[', ']', 5)
        );
    }

    #[Test]
    public function shouldNotExtractWhenADelimiterIsNotThere(): void
    {
        $this->assertNull(Str::extract('a b', '[', ']'));
        $this->assertNull(Str::extract('a [ b', '[', ']'));
        $this->assertNull(Str::extract('a [ b ]', '[', ']', 4));
    }

    #[Test]
    public function shouldSplitParametersKeepingTheEscapedDelimiters(): void
    {
        $this->assertSame(['a', 'b,c', 'd'], Str::splitParameters('a, b\\,c ,d'));
        $this->assertSame(['a', 'b;c', 'd'], Str::splitParameters('a;b\\;c;d', ';'));
        $this->assertSame(['only'], Str::splitParameters(' only '));
    }

    #[Test]
    public function shouldCutTheLongWordsByDefault(): void
    {
        $this->assertSame("abcd\nefgh\nij", Str::wordWrap('abcdefghij', 4));
    }

    #[Test]
    public function shouldFormatWithStylesSeparatedBySpaces(): void
    {
        $this->assertSame('a b', Str::format('{{ x }} :y', ['x' => 'a', 'y' => 'b'], 'mustache | sql'));
    }

    #[Test]
    public function shouldIgnoreTheSpacesAroundTheKeyOfAPythonPlaceholder(): void
    {
        $this->assertSame('a', Str::format('%( x )s', ['x' => 'a'], 'python'));
    }

    #[Test]
    public function shouldConvertAnUppercaseTextToStudlyCase(): void
    {
        $this->assertSame('HelloWorld', Str::studly('HELLO_WORLD'));
    }

    #[Test]
    public function shouldSlugAnUppercaseAccentedText(): void
    {
        $this->assertSame('arbol-unico', Str::slug('ÁRBOL ÚNICO'));
    }

    #[Test]
    public function shouldNotStartOrEndASlugWithTheSeparator(): void
    {
        $this->assertSame('hello-world', Str::slug('_hello world_'));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideSpecialSeparatorData(): array
    {
        return [
            'a dot' => ['.', 'hello.world'],
            'a plus' => ['+', 'hello+world'],
            'a slash' => ['/', 'hello/world'],
        ];
    }

    #[Test]
    #[DataProvider('provideSpecialSeparatorData')]
    public function shouldSlugWithASeparatorThatIsSpecialInARegularExpression(string $separator, string $expected): void
    {
        $this->assertSame($expected, Str::slug('Hello,  World!', $separator));
    }

    #[Test]
    public function shouldExtractFromTheStartByDefault(): void
    {
        $this->assertSame(
            ['string' => 'a', 'start' => 1, 'end' => 1, 'length' => 1],
            Str::extract('[a]', '[', ']')
        );
    }

    #[Test]
    public function shouldSplitParametersWithADelimiterThatIsSpecialInARegularExpression(): void
    {
        $this->assertSame(['a', 'b|c', 'd'], Str::splitParameters('a|b\\|c|d', '|'));
        $this->assertSame(['a\\nb', 'c'], Str::splitParameters('a\\nb.c', '.'));
    }

    #[Test]
    public function shouldKeepTheRandomBitsOfTheUuid(): void
    {
        // Byte 6 keeps 4 random bits under the version, and byte 8 keeps 6
        // random bits under the variant. Each one is 0 and 1 in some of 200
        // UUIDs (that it is not is a chance of 1 in 2^199).
        $seen = ['version' => [], 'variant' => []];
        for ($i = 0; $i < 200; $i++) {
            $uuid = Str::uuid4();
            $this->assertMatchesRegularExpression(
                '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/',
                $uuid
            );
            $hex = str_replace('-', '', $uuid);
            $version = (int) hexdec(substr($hex, 12, 2));
            $variant = (int) hexdec(substr($hex, 16, 2));
            for ($bit = 0; $bit < 4; $bit++) {
                $seen['version'][$bit][($version >> $bit) & 1] = true;
            }
            for ($bit = 0; $bit < 6; $bit++) {
                $seen['variant'][$bit][($variant >> $bit) & 1] = true;
            }
        }

        foreach ($seen as $byte => $bits) {
            foreach ($bits as $bit => $values) {
                $this->assertCount(2, $values, sprintf('Bit %d of the %s byte is always the same.', $bit, $byte));
            }
        }
    }

    #[Test]
    public function shouldGenerateARandomStringOfTwelveLettersAndNumbersByDefault(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $result = Str::random();
            $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]{12}$/', $result);
            $this->assertMatchesRegularExpression('/[a-z]/', $result);
            $this->assertMatchesRegularExpression('/[A-Z]/', $result);
            $this->assertMatchesRegularExpression('/[0-9]/', $result);
        }
    }

    #[Test]
    public function shouldGenerateARandomStringOfOneCharacter(): void
    {
        $this->assertMatchesRegularExpression('/^[a-z]$/', Str::random(1, false, false, false));
    }

    #[Test]
    public function shouldHaveOneCharacterOfEachSetInARandomString(): void
    {
        for ($i = 0; $i < 200; $i++) {
            $result = Str::random(4, true, true, true);
            $this->assertMatchesRegularExpression('/[a-z]/', $result);
            $this->assertMatchesRegularExpression('/[A-Z]/', $result);
            $this->assertMatchesRegularExpression('/[0-9]/', $result);
            $this->assertMatchesRegularExpression('/[^a-zA-Z0-9]/', $result);
        }
    }

    /**
     * @return array<string, array{bool, bool, bool, string}>
     */
    public static function provideRandomSetData(): array
    {
        return [
            'lowercase' => [false, false, false, 'abcdefghijklmnopqrstuvwxyz'],
            'uppercase' => [true, false, false, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'],
            'numbers' => [false, true, false, '0123456789'],
            'special' => [false, false, true, '!@#$%^&*()_+-=[]{}|;:,.<>?'],
        ];
    }

    #[Test]
    #[DataProvider('provideRandomSetData')]
    public function shouldUseEveryCharacterOfTheSetForItsRequiredCharacter(
        bool $useUppercase,
        bool $useNumbers,
        bool $useSpecial,
        string $set
    ): void {
        // With a length of one (lowercase) or two (a lowercase letter and the
        // other set), the character of the set is the required one. In 3000
        // strings each character of the set is there (that it is not is a
        // chance of less than 1 in 10^50).
        $seen = [];
        $length = $set === 'abcdefghijklmnopqrstuvwxyz' ? 1 : 2;
        for ($i = 0; $i < 3000; $i++) {
            $result = Str::random($length, $useUppercase, $useNumbers, $useSpecial);
            foreach (str_split($result) as $char) {
                if (str_contains($set, $char)) {
                    $seen[$char] = true;
                }
            }
        }
        ksort($seen, SORT_STRING);
        $expected = array_fill_keys(str_split($set), true);
        ksort($expected, SORT_STRING);

        $this->assertSame($expected, $seen);
    }

    #[Test]
    public function shouldFillARandomStringWithEveryCharacterOfTheSets(): void
    {
        // A character that is twice in a string is there at least once as a
        // filler, because the required ones are one of each set. In 3000
        // strings each character is twice in some of them (that it is not is
        // a chance of less than 1 in 10^40).
        $sets = 'abcdefghijklmnopqrstuvwxyz'
            . 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
            . '0123456789'
            . '!@#$%^&*()_+-=[]{}|;:,.<>?';
        $twice = [];
        $firstIsNotLowercase = false;
        for ($i = 0; $i < 3000; $i++) {
            $result = Str::random(30, true, true, true);
            // The digits are integer keys of the array, so they are cast back.
            foreach (array_count_values(str_split($result)) as $char => $count) {
                if ($count >= 2) {
                    $twice[(string) $char] = true;
                }
            }
            $firstIsNotLowercase = $firstIsNotLowercase || !ctype_lower($result[0]);
        }
        ksort($twice, SORT_STRING);
        $expected = array_fill_keys(str_split($sets), true);
        ksort($expected, SORT_STRING);

        $this->assertSame($expected, $twice);
        // The required characters are shuffled with the others.
        $this->assertTrue($firstIsNotLowercase);
    }

    // -------------------------------------------------------------------------
    // Regular expression errors
    // -------------------------------------------------------------------------

    /**
     * @return array<string, array{string, list<mixed>}>
     */
    public static function providePatternFailuresData(): array
    {
        return [
            'studly' => ['studly', [str_repeat('aB', 50)]],
            'camel' => ['camel', [str_repeat('aB', 50)]],
            'snake' => ['snake', [str_repeat('aB', 50)]],
            'slug' => ['slug', [str_repeat('a-b', 50)]],
            'format' => ['format', [str_repeat('{{ a }}', 50), ['a' => 1]]],
        ];
    }

    /**
     * @param list<mixed> $arguments
     */
    #[Test]
    #[DataProvider('providePatternFailuresData')]
    #[RunInSeparateProcess]
    public function shouldReportTheRegularExpressionThatFails(string $method, array $arguments): void
    {
        // With the limit of backtracking at one, any text that is not tiny fails.
        // The expression must not be compiled yet (a compiled one keeps the way
        // it was compiled), so the test runs in its own process.
        ini_set('pcre.jit', '0');
        ini_set('pcre.backtrack_limit', '1');

        $this->expectException(TranslatableRuntimeException::class);
        $this->expectExceptionMessage('Regular expression error: Backtrack limit exhausted.');

        Str::$method(...$arguments);
    }
}
