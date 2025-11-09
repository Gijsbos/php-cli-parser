<?php
declare(strict_types=1);

use CommandLineParser\CommandLineParser;
use PHPUnit\Framework\TestCase;

final class CommandLineParserTest extends TestCase 
{
    public function testParse()
    {
        // Create parser
        $parser = new CommandLineParser();

        // Command
        $input = "install module1 -a --output page.html";

        // Parse
        $command = $parser->parse($input);

        // Get array
        $result = (array) $command;
        $expectedResult = [
            "args" => [
                "install",
                "module1",
            ],
            "flags" => [
                "a" => ""
            ],
            "options" => [
                "output" => "page.html",
            ],
            "input" => $input
        ];

        // Check result
        $this->assertEquals($expectedResult, $result);
    }
}